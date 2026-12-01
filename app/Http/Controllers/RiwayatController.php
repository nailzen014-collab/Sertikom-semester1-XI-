<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\TiketPaket;
use App\Models\TokenTiket;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(): RedirectResponse
    {
        return to_route('user.orders');
    }

    public function orders(Request $request): View
    {
        $user = $request->user();

        $requestedStatus = $request->string('status')->toString();
        $activeStatus = array_key_exists($requestedStatus, Pesanan::STATUS) ? $requestedStatus : null;

        $statusCounts = Pesanan::query()
            ->whereBelongsTo($user)
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $statusTabs = [
            [
                'value' => null,
                'label' => 'Semua Pesanan',
                'count' => (int) $statusCounts->sum(),
            ],
            [
                'value' => Pesanan::STATUS_LUNAS,
                'label' => 'Lunas',
                'count' => (int) ($statusCounts[Pesanan::STATUS_LUNAS] ?? 0),
            ],
            [
                'value' => Pesanan::STATUS_MENUNGGU_PEMBAYARAN,
                'label' => 'Menunggu Pembayaran',
                'count' => (int) ($statusCounts[Pesanan::STATUS_MENUNGGU_PEMBAYARAN] ?? 0),
            ],
        ];

        foreach (Pesanan::STATUS as $value => $label) {
            if (in_array($value, [Pesanan::STATUS_LUNAS, Pesanan::STATUS_MENUNGGU_PEMBAYARAN], true)) {
                continue;
            }

            $count = (int) ($statusCounts[$value] ?? 0);

            if ($count > 0) {
                $statusTabs[] = [
                    'value' => $value,
                    'label' => $label,
                    'count' => $count,
                ];
            }
        }

        return view('user.dashboard', [
            'page' => 'orders',
            'pageTitle' => 'Pesanan Saya - The Nice Park',
            'pesanan' => $user->pesanan()
                ->with([
                    'tiketPaket',
                    'pembayaran',
                    'tiket.token',
                    'tokenTiket',
                    'pengajuanRombongan',
                    'pesertaRombongan',
                ])
                ->when($activeStatus, fn ($query) => $query->where('status', $activeStatus))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'statusTabs' => $statusTabs,
            'activeStatus' => $activeStatus,
        ]);
    }

    public function show(Pesanan $pesanan, QrCodeService $qrCode): View
    {
        $this->authorize('view', $pesanan);

        $pesanan->load([
            'user',
            'tiketPaket',
            'diskon',
            'pembayaran',
            'tiket.token',
            'tokenTiket',
            'pengajuanRombongan',
            'pesertaRombongan',
        ]);

        $qrTiket = collect();
        $qrGrup = null;
        $tokenGrup = null;

        if ($pesanan->status === Pesanan::STATUS_LUNAS
            && $pesanan->kategori === TiketPaket::KATEGORI_UMUM
            && $pesanan->tiket->isNotEmpty()) {
            $qrTiket = $pesanan->tiket->mapWithKeys(
                fn (Tiket $tiket): array => [
                    $tiket->id => $qrCode->dataUri($tiket->token?->kode_token ?? $tiket->kode_tiket),
                ],
            );

            $tokenGrup = $pesanan->tokenTiket->firstWhere('jenis', TokenTiket::JENIS_GRUP);

            if ($tokenGrup) {
                $qrGrup = $qrCode->dataUri($tokenGrup->kode_token);
            }
        }

        return view('user.orders.show', [
            'pesanan' => $pesanan,
            'qrTiket' => $qrTiket,
            'qrGrup' => $qrGrup,
            'tokenGrup' => $tokenGrup,
            'pageTitle' => 'Detail Pesanan - The Nice Park',
        ]);
    }
}
