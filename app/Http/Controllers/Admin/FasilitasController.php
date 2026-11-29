<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FasilitasRequest;
use App\Models\Fasilitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function index(): View
    {
        return view('admin.fasilitas.index', [
            'fasilitas' => Fasilitas::withCount('tiketPaket')->orderBy('nama')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.fasilitas.create', [
            'fasilitas' => new Fasilitas,
        ]);
    }

    public function store(FasilitasRequest $request): RedirectResponse
    {
        Fasilitas::create($request->validated());

        return redirect()->route('admin.fasilitas.index')
            ->with('message', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Fasilitas $fasilitas): View
    {
        return view('admin.fasilitas.edit', [
            'fasilitas' => $fasilitas,
        ]);
    }

    public function update(FasilitasRequest $request, Fasilitas $fasilitas): RedirectResponse
    {
        $fasilitas->update($request->validated());

        return redirect()->route('admin.fasilitas.index')
            ->with('message', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas): RedirectResponse
    {
        if ($fasilitas->tiketPaket()->exists()) {
            return redirect()->route('admin.fasilitas.index')
                ->with('error', 'Fasilitas masih dipakai paket. Lepaskan dari paket terlebih dahulu.');
        }

        $fasilitas->delete();

        return redirect()->route('admin.fasilitas.index')
            ->with('message', 'Fasilitas berhasil dihapus.');
    }
}
