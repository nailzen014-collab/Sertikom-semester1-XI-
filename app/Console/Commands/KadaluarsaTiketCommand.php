<?php

namespace App\Console\Commands;

use App\Models\Tiket;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class KadaluarsaTiketCommand extends Command
{
    protected $signature = 'tiket:kadaluarsa';

    protected $description = 'Tandai tiket aktif yang tanggal kunjungannya sudah lewat sebagai kedaluwarsa.';

    public function handle(): int
    {
        $jumlah = DB::transaction(function (): int {
            return Tiket::query()
                ->where('status', Tiket::STATUS_AKTIF)
                ->whereHas('pesanan', function ($query): void {
                    $query->where('tanggal_kunjungan', '<', now()->startOfDay());
                })
                ->update(['status' => Tiket::STATUS_KEDALUWARSA]);
        });

        $this->info("$jumlah tiket ditandai kedaluwarsa.");

        return self::SUCCESS;
    }
}
