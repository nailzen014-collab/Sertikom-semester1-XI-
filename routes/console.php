<?php

use App\Console\Commands\KadaluarsaTiketCommand;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Setiap hari tengah malam: tandai tiket aktif yang tanggal kunjungannya sudah lewat.
Schedule::command(KadaluarsaTiketCommand::class)->dailyAt('00:05');
