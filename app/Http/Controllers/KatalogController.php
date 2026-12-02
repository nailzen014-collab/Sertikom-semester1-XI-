<?php

namespace App\Http\Controllers;

use App\Models\TiketPaket;
use App\Services\HitungHargaService;
use App\Services\KuotaService;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function show(TiketPaket $tiketPaket, HitungHargaService $harga, KuotaService $kuota): View
    {
        abort_unless($tiketPaket->status_aktif, 404);

        $tiketPaket->load('fasilitas');

        $sisa = $kuota->sisa($tiketPaket, today());

        return view('katalog.show', [
            'tiket' => $tiketPaket,
            'diskon' => $harga->diskonTerbaik($tiketPaket, 1, today()),
            'sisa' => $sisa,
            'status' => $tiketPaket->statusPenjualan($sisa),
        ]);
    }
}
