<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function show(Fasilitas $fasilitas): View
    {
        $paket = $fasilitas->tiketPaket()
            ->aktif()
            ->orderBy('harga')
            ->get();

        return view('fasilitas.show', [
            'fasilitas' => $fasilitas,
            'paket' => $paket,
        ]);
    }
}
