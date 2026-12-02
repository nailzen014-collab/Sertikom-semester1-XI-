<?php

namespace App\Http\Controllers;

use App\Models\Diskon;
use App\Models\Fasilitas;
use App\Models\TiketPaket;
use App\Services\KuotaService;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(KuotaService $kuota): View
    {
        $tiketPaket = TiketPaket::aktif()
            ->with('fasilitas')
            ->orderBy('harga')
            ->get()
            ->groupBy('kategori');

        $hariIni = today();
        $ketersediaan = $tiketPaket->flatten()->mapWithKeys(function (TiketPaket $tiket) use ($kuota, $hariIni): array {
            $sisa = $kuota->sisa($tiket, $hariIni);

            return [
                $tiket->id => [
                    'sisa' => $sisa,
                    'status' => $tiket->statusPenjualan($sisa),
                ],
            ];
        });

        $diskon = Diskon::berlakuPada(now())
            ->get()
            ->groupBy('tiket_paket_id');

        $fasilitas = Fasilitas::withCount('tiketPaket')
            ->orderBy('nama')
            ->get();

        return view('landing', [
            'tiketPaket' => $tiketPaket,
            'diskon' => $diskon,
            'ketersediaan' => $ketersediaan,
            'kategori' => TiketPaket::KATEGORI,
            'destinasi' => config('destinasi'),
            'fasilitas' => $fasilitas,
        ]);
    }
}
