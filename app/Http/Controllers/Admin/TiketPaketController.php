<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TiketPaketRequest;
use App\Models\Fasilitas;
use App\Models\TiketPaket;
use App\Services\KuotaService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TiketPaketController extends Controller
{
    public function index(KuotaService $kuota): View
    {
        $tiketPaket = TiketPaket::latest()->paginate(5);
        $hariIni = today();

        $statistik = $tiketPaket->getCollection()->mapWithKeys(function (TiketPaket $tiket) use ($kuota, $hariIni): array {
            $sisa = $kuota->sisa($tiket, $hariIni);
            $status = $tiket->statusPenjualan($sisa);

            return [
                $tiket->id => [
                    'terjual' => $kuota->terjual($tiket, $hariIni),
                    'sisa' => $sisa,
                    'label' => TiketPaket::STATUS_PENJUALAN[$status],
                    'badge' => match ($status) {
                        TiketPaket::STATUS_TERSEDIA => 'bg-brand-navy-50 text-brand-navy border-brand-navy/20',
                        TiketPaket::STATUS_HABIS => 'bg-status-error/10 text-status-error border-status-error/20',
                        TiketPaket::STATUS_BELUM_DIBUKA => 'bg-brand-gold/10 text-brand-gold-600 border-brand-gold/30',
                        default => 'bg-brand-gray-100 text-neutral-500 border-neutral-300/50',
                    },
                ],
            ];
        });

        return view('admin.tiket-paket.index', [
            'tiketPaket' => $tiketPaket,
            'statistik' => $statistik,
        ]);
    }

    public function create(): View
    {
        return view('admin.tiket-paket.create', [
            'tiket' => new TiketPaket,
            'semuaFasilitas' => Fasilitas::orderBy('nama')->get(),
        ]);
    }

    public function store(TiketPaketRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $tiketPaket = TiketPaket::create($this->attributes($request));
            $tiketPaket->fasilitas()->sync((array) $request->validated('fasilitas', []));
        });

        return redirect()->route('admin.tiket-paket.index')
            ->with('message', 'Tiket/paket berhasil ditambahkan.');
    }

    public function edit(TiketPaket $tiketPaket): View
    {
        return view('admin.tiket-paket.edit', [
            'tiket' => $tiketPaket->load('fasilitas'),
            'semuaFasilitas' => Fasilitas::orderBy('nama')->get(),
        ]);
    }

    public function update(TiketPaketRequest $request, TiketPaket $tiketPaket): RedirectResponse
    {
        DB::transaction(function () use ($request, $tiketPaket): void {
            $tiketPaket->update($this->attributes($request));
            $tiketPaket->fasilitas()->sync((array) $request->validated('fasilitas', []));
        });

        return redirect()->route('admin.tiket-paket.index')
            ->with('message', 'Tiket/paket berhasil diperbarui.');
    }

    public function destroy(TiketPaket $tiketPaket): RedirectResponse
    {
        try {
            $tiketPaket->delete();

            return redirect()->route('admin.tiket-paket.index')
                ->with('message', 'Tiket/paket berhasil dihapus.');
        } catch (QueryException) {
            $tiketPaket->update(['status_aktif' => false]);

            return redirect()->route('admin.tiket-paket.index')
                ->with('message', 'Tiket/paket sudah pernah dipesan sehingga dinonaktifkan agar riwayat pesanan tetap aman.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(TiketPaketRequest $request): array
    {
        $data = $request->validated();
        unset($data['fasilitas']);

        return [
            ...$data,
            'status_aktif' => $request->boolean('status_aktif'),
        ];
    }
}
