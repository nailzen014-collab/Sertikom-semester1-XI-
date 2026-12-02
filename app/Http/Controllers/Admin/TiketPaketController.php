<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TiketPaketRequest;
use App\Models\Fasilitas;
use App\Models\TiketPaket;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TiketPaketController extends Controller
{
    public function index(): View
    {
        return view('admin.tiket-paket.index', [
            'tiketPaket' => TiketPaket::latest()->paginate(5),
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
