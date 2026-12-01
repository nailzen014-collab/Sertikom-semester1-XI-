<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\TiketPaket;
use App\Models\TokenTiket;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class TiketController extends Controller
{
    public function __construct(
        private QrCodeService $qrCode,
    ) {}

    public function show(Tiket $tiket): RedirectResponse
    {
        $tiket->load('pesanan.user');

        $this->pastikanPemilik($tiket);

        $this->pastikanSudahDibayar($tiket);

        return to_route('user.orders', ['pesanan' => $tiket->pesanan_id]);
    }

    public function pdf(Tiket $tiket): Response
    {
        $tiket->load('pesanan.user');

        $this->pastikanPemilik($tiket);

        $this->pastikanSudahDibayar($tiket);
        $tiket->load([
            'pesanan.tiketPaket',
            'pesanan.user',
            'pesanan.pesertaRombongan',
            'pesanan.pengajuanRombongan',
            'peserta',
            'token',
        ]);

        $kode = $tiket->token?->kode_token ?? $tiket->kode_tiket;

        $pdf = Pdf::loadView('tiket.pdf', [
            'tiket' => $tiket,
            'kode' => $kode,
            'qr' => $this->qrCode->dataUri($kode),
        ]);

        return $pdf->download('tiket-'.$kode.'.pdf');
    }

    public function pdfRombongan(Pesanan $pesanan): Response
    {
        abort_unless($pesanan->user_id === auth()->id(), 404);
        abort_unless($pesanan->status === Pesanan::STATUS_LUNAS, 404);
        abort_unless($pesanan->kategori === TiketPaket::KATEGORI_ROMBONGAN, 404);

        $pesanan->load(['tiketPaket', 'user', 'pesertaRombongan', 'pengajuanRombongan', 'tiket']);

        $tiketUtama = $pesanan->tiket->firstWhere('jenis', Tiket::JENIS_ROMBONGAN) ?? $pesanan->tiket->first();

        abort_unless($tiketUtama !== null, 404);

        $pdf = Pdf::loadView('tiket.pdf-rombongan', [
            'pesanan' => $pesanan,
            'tiket' => $tiketUtama,
            'qr' => $this->qrCode->dataUri($tiketUtama->kode_tiket),
        ]);

        return $pdf->download('tiket-rombongan-'.$pesanan->kode_pesanan.'.pdf');
    }

    public function pdfGrup(Pesanan $pesanan): Response
    {
        abort_unless($pesanan->user_id === auth()->id(), 404);
        abort_unless($pesanan->status === Pesanan::STATUS_LUNAS, 404);
        abort_unless($pesanan->kategori === TiketPaket::KATEGORI_UMUM, 404);

        $pesanan->load(['tiketPaket', 'user', 'tiket.token', 'tokenTiket']);

        $token = $pesanan->tokenTiket->firstWhere('jenis', TokenTiket::JENIS_GRUP);

        abort_unless($token !== null, 404);

        $pdf = Pdf::loadView('tiket.pdf-grup', [
            'pesanan' => $pesanan,
            'token' => $token,
            'qr' => $this->qrCode->dataUri($token->kode_token),
        ]);

        return $pdf->download('tiket-grup-'.$pesanan->kode_pesanan.'.pdf');
    }

    private function pastikanPemilik(Tiket $tiket): void
    {
        $this->authorize('view', $tiket->pesanan);
    }

    private function pastikanSudahDibayar(Tiket $tiket): void
    {
        abort_unless($tiket->pesanan->status === Pesanan::STATUS_LUNAS, 404);
    }
}
