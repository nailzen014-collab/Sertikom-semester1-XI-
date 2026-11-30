<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FasilitasRequest;
use App\Models\Fasilitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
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
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('fasilitas', 'public');
        }

        Fasilitas::create($data);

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
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            if ($fasilitas->gambar) {
                Storage::disk('public')->delete($fasilitas->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('fasilitas', 'public');
        }

        $fasilitas->update($data);

        return redirect()->route('admin.fasilitas.index')
            ->with('message', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas): RedirectResponse
    {
        if ($fasilitas->tiketPaket()->exists()) {
            return redirect()->route('admin.fasilitas.index')
                ->with('error', 'Fasilitas masih dipakai paket. Lepaskan dari paket terlebih dahulu.');
        }

        if ($fasilitas->gambar) {
            Storage::disk('public')->delete($fasilitas->gambar);
        }

        $fasilitas->delete();

        return redirect()->route('admin.fasilitas.index')
            ->with('message', 'Fasilitas berhasil dihapus.');
    }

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
