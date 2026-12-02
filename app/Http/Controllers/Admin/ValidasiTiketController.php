<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ValidasiTiketRequest;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\TokenTiket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ValidasiTiketController extends Controller
{
    public function show(): View
    {
        $token = $this->tokenDariSesi();
        $tiket = $token ? null : $this->tiketDariSesi();

        return view('admin.tiket.validasi', [
            'token' => $token,
            'tiket' => $tiket,
        ]);
    }

    public function store(ValidasiTiketRequest $request): RedirectResponse
    {
        $request->session()->forget(['token_validasi_id', 'tiket_validasi_id']);

        $kode = mb_strtoupper(trim($request->validated('kode_tiket')));

        $token = TokenTiket::with(['pesanan.user', 'pesanan.tiketPaket', 'tiket'])
            ->where('kode_token', $kode)
            ->first();

        if (! $token) {
            $tiket = Tiket::with(['pesanan.user', 'pesanan.tiketPaket', 'peserta', 'token'])
                ->where('kode_tiket', $kode)
                ->first();

            if ($tiket?->token) {
                $token = $tiket->token->load(['pesanan.user', 'pesanan.tiketPaket', 'tiket']);
            }

            if (! $token && $tiket) {
                $this->pastikanBisaDivalidasi($tiket->pesanan);

                if ($tiket->status !== Tiket::STATUS_AKTIF) {
                    throw ValidationException::withMessages([
                        'kode_tiket' => 'Tiket ini sudah pernah digunakan.',
                    ]);
                }

                $this->ingatValidasi($request, null, $tiket->id);

                return redirect()->route('admin.tiket.validasi')
                    ->with('message', 'Tiket ditemukan. Periksa data lalu konfirmasi validasi.');
            }
        }

        if (! $token) {
            $pesanan = Pesanan::where('kode_pesanan', $kode)->first();

            if ($pesanan) {
                $tokens = $pesanan->tokenTiket()->get();

                if ($tokens->count() === 1) {
                    $token = $tokens->first()->load(['pesanan.user', 'pesanan.tiketPaket', 'tiket']);
                } elseif ($tokens->count() > 1) {
                    throw ValidationException::withMessages([
                        'kode_tiket' => 'Pesanan ini memiliki beberapa token. Pindai QR token tiket yang akan divalidasi.',
                    ]);
                } else {
                    $tiket = $pesanan->tiket()
                        ->with(['pesanan.user', 'pesanan.tiketPaket', 'peserta'])
                        ->where('status', Tiket::STATUS_AKTIF)
                        ->first();

                    if (! $tiket) {
                        throw ValidationException::withMessages([
                            'kode_tiket' => 'Semua tiket pada pesanan ini sudah digunakan.',
                        ]);
                    }

                    $this->pastikanBisaDivalidasi($pesanan);

                    $this->ingatValidasi($request, null, $tiket->id);

                    return redirect()->route('admin.tiket.validasi')
                        ->with('message', 'Tiket ditemukan. Periksa data lalu konfirmasi validasi.');
                }
            }
        }

        if (! $token) {
            throw ValidationException::withMessages([
                'kode_tiket' => 'Kode token atau tiket tidak ditemukan.',
            ]);
        }

        $this->pastikanBisaDivalidasi($token->pesanan);

        if ($token->status === TokenTiket::STATUS_HABIS) {
            throw ValidationException::withMessages([
                'kode_tiket' => 'Token ini sudah habis digunakan.',
            ]);
        }

        $this->ingatValidasi($request, $token->id, null);

        return redirect()->route('admin.tiket.validasi')
            ->with('message', 'Token ditemukan. Periksa data lalu pilih jumlah tiket yang divalidasi.');
    }

    public function proses(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jumlah_validasi' => ['nullable', 'integer', 'min:1'],
            'validasi_semua' => ['nullable', 'boolean'],
        ]);

        $tokenId = session('token_validasi_id');
        $tiketId = session('tiket_validasi_id');

        if (! $tokenId && ! $tiketId) {
            return redirect()->route('admin.tiket.validasi')
                ->with('error', 'Pindai token atau kode tiket terlebih dahulu.');
        }

        if ($tokenId) {
            return $this->prosesToken((int) $tokenId, $request, $data);
        }

        return $this->prosesTiketLama((int) $tiketId, $request);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function prosesToken(int $tokenId, Request $request, array $data): RedirectResponse
    {
        $token = DB::transaction(function () use ($tokenId, $request, $data): TokenTiket {
            $token = TokenTiket::whereKey($tokenId)->lockForUpdate()->firstOrFail();
            $pesanan = Pesanan::whereKey($token->pesanan_id)->lockForUpdate()->firstOrFail();

            $this->pastikanBisaDivalidasi($pesanan);

            if ($token->status === TokenTiket::STATUS_HABIS) {
                throw ValidationException::withMessages([
                    'kode_tiket' => 'Token ini sudah habis digunakan.',
                ]);
            }

            $tiketAktif = $token->tiket()
                ->where('status', Tiket::STATUS_AKTIF)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($tiketAktif->isEmpty()) {
                throw ValidationException::withMessages([
                    'kode_tiket' => 'Tidak ada tiket aktif yang tersisa pada token ini.',
                ]);
            }

            $jumlah = $token->jenis === TokenTiket::JENIS_GRUP
                ? ($request->boolean('validasi_semua')
                    ? $tiketAktif->count()
                    : (int) ($data['jumlah_validasi'] ?? 1))
                : 1;

            if ($jumlah < 1 || $jumlah > $tiketAktif->count()) {
                throw ValidationException::withMessages([
                    'jumlah_validasi' => 'Jumlah validasi harus antara 1 dan '.$tiketAktif->count().' tiket.',
                ]);
            }

            $waktu = now();

            foreach ($tiketAktif->take($jumlah) as $tiket) {
                $tiket->update([
                    'status' => Tiket::STATUS_DIPAKAI,
                    'dipakai_pada' => $waktu,
                    'divalidasi_oleh' => $request->user()->id,
                ]);
            }

            $terpakai = $token->tiket()
                ->where('status', Tiket::STATUS_DIPAKAI)
                ->count();

            $token->update([
                'terpakai' => $terpakai,
                'status' => $terpakai >= $token->kuota
                    ? TokenTiket::STATUS_HABIS
                    : TokenTiket::STATUS_AKTIF,
            ]);

            return $token->fresh(['pesanan.user', 'pesanan.tiketPaket', 'tiket.divalidasiOleh']);
        });

        $sisa = $token->sisa();

        $this->ingatValidasi($request, $token->id, null);

        return redirect()->route('admin.tiket.validasi')
            ->with('message', $sisa > 0
                ? $token->tiket->where('status', Tiket::STATUS_DIPAKAI)->count().' tiket tervalidasi. Sisa '.$sisa.' tiket pada token ini.'
                : 'Seluruh tiket pada token ini sudah tervalidasi.');
    }

    private function prosesTiketLama(int $tiketId, Request $request): RedirectResponse
    {
        DB::transaction(function () use ($tiketId, $request): void {
            $tiket = Tiket::with('pesanan')->whereKey($tiketId)->lockForUpdate()->firstOrFail();

            $this->pastikanBisaDivalidasi($tiket->pesanan);

            if ($tiket->status !== Tiket::STATUS_AKTIF) {
                throw ValidationException::withMessages([
                    'kode_tiket' => 'Tiket ini sudah pernah digunakan.',
                ]);
            }

            $tiket->update([
                'status' => Tiket::STATUS_DIPAKAI,
                'dipakai_pada' => now(),
                'divalidasi_oleh' => $request->user()->id,
            ]);
        });

        $this->ingatValidasi($request, null, $tiketId);

        return redirect()->route('admin.tiket.validasi')
            ->with('message', 'Tiket valid. Statusnya sudah ditandai dipakai.');
    }

    private function ingatValidasi(Request $request, ?int $tokenId, ?int $tiketId): void
    {
        if ($tokenId !== null) {
            $request->session()->put('token_validasi_id', $tokenId);
            $request->session()->forget('tiket_validasi_id');
        }

        if ($tiketId !== null) {
            $request->session()->put('tiket_validasi_id', $tiketId);
            $request->session()->forget('token_validasi_id');
        }
    }

    private function tokenDariSesi(): ?TokenTiket
    {
        $id = session('token_validasi_id');

        if (! $id) {
            return null;
        }

        $token = TokenTiket::with(['pesanan.user', 'pesanan.tiketPaket', 'tiket.divalidasiOleh'])
            ->find($id);

        if (! $token) {
            session()->forget('token_validasi_id');
        }

        return $token;
    }

    private function tiketDariSesi(): ?Tiket
    {
        $id = session('tiket_validasi_id');

        if (! $id) {
            return null;
        }

        $tiket = Tiket::with(['pesanan.user', 'pesanan.tiketPaket', 'peserta', 'divalidasiOleh'])
            ->find($id);

        if (! $tiket) {
            session()->forget('tiket_validasi_id');
        }

        return $tiket;
    }

    private function pastikanBisaDivalidasi(Pesanan $pesanan): void
    {
        if ($pesanan->status !== Pesanan::STATUS_LUNAS) {
            throw ValidationException::withMessages([
                'kode_tiket' => 'Tiket belum aktif karena pembayaran belum terverifikasi.',
            ]);
        }

        if (! $pesanan->tanggal_kunjungan->isToday()) {
            throw ValidationException::withMessages([
                'kode_tiket' => 'Tiket hanya berlaku pada tanggal kunjungan yang tertera.',
            ]);
        }
    }
}
