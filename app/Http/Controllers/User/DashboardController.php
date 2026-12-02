<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\TiketPaket;
use App\Services\KuotaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $base = Pesanan::where('user_id', $user->id);

        $perluDitindaklanjuti = $base->whereIn('status', [
            Pesanan::STATUS_MENUNGGU_PERSETUJUAN,
            Pesanan::STATUS_MENUNGGU_PEMBAYARAN,
            Pesanan::STATUS_DITOLAK,
        ])->with('tiketPaket')
            ->orderByDesc('created_at')
            ->get()
            ->sortBy(fn ($p) => match ($p->status) {
                Pesanan::STATUS_MENUNGGU_PEMBAYARAN => 0,
                Pesanan::STATUS_MENUNGGU_PERSETUJUAN => 1,
                Pesanan::STATUS_DITOLAK => 2,
                default => 3,
            }, SORT_REGULAR)
            ->values();

        $kunjunganBerikutnya = $base->where('status', Pesanan::STATUS_LUNAS)
            ->where('tanggal_kunjungan', '>=', now()->toDateString())
            ->with('tiketPaket')
            ->orderBy('tanggal_kunjungan')
            ->orderBy('created_at')
            ->first();

        $pesananUmumBulanIni = $base->where('kategori', TiketPaket::KATEGORI_UMUM)
            ->dibuatBulanIni()
            ->count();

        $pesananTerbaru = $base->with('tiketPaket')->latest()->take(3)->get();

        $totalPesanan = (clone $base)->count();
        $tiketTerbit = Tiket::whereHas('pesanan', fn ($query) => $query
            ->where('user_id', $user->id)
            ->where('status', Pesanan::STATUS_LUNAS))
            ->count();

        return view('user.dashboard', [
            'page' => 'dashboard',
            'pageTitle' => 'Akun Pengunjung - The Nice Park',
            'totalPesanan' => $totalPesanan,
            'pesananMenunggu' => $perluDitindaklanjuti->count(),
            'tiketTerbit' => $tiketTerbit,
            'kunjunganBerikutnya' => $kunjunganBerikutnya,
            'perluDitindaklanjuti' => $perluDitindaklanjuti,
            'pesananUmumBulanIni' => $pesananUmumBulanIni,
            'pesananTerbaru' => $pesananTerbaru,
            'resetKuotaUmum' => Pesanan::resetKuotaUmum(),
            'batasPesananUmum' => Pesanan::BATAS_PESANAN_UMUM_PER_AKUN,
        ]);
    }

    public function booking(Request $request, KuotaService $kuota): View
    {
        $user = $request->user();
        $rombonganDraft = $request->session()->get('pengajuan_rombongan_draft');

        $hariIni = today();
        $ketersediaan = TiketPaket::aktif()
            ->get()
            ->mapWithKeys(function (TiketPaket $tiket) use ($kuota, $hariIni): array {
                $sisa = $kuota->sisa($tiket, $hariIni);

                return [
                    $tiket->id => [
                        'sisa' => $sisa,
                        'status' => $tiket->statusPenjualan($sisa),
                    ],
                ];
            });

        return view('user.dashboard', [
            'page' => 'booking',
            'pageTitle' => 'Pilih Tiket - The Nice Park',
            'pesananUmum' => $user->pesanan()->where('kategori', TiketPaket::KATEGORI_UMUM)->dibuatBulanIni()->count(),
            'paketUmum' => TiketPaket::aktif()
                ->kategori(TiketPaket::KATEGORI_UMUM)
                ->orderBy('nama')
                ->get(),
            'paketRombongan' => TiketPaket::aktif()
                ->kategori(TiketPaket::KATEGORI_ROMBONGAN)
                ->orderBy('nama')
                ->get(),
            'ketersediaan' => $ketersediaan,
            'rombonganDraft' => $rombonganDraft,
            'rombonganDraftPaket' => $rombonganDraft
                ? TiketPaket::findOrFail($rombonganDraft['tiket_paket_id'])
                : null,
        ]);
    }
}
