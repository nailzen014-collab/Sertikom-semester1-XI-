<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tiket_paket', function (Blueprint $table) {
            $table->date('tanggal_mulai_penjualan')->nullable()->after('kuota_harian');
            $table->date('tanggal_berakhir_penjualan')->nullable()->after('tanggal_mulai_penjualan');
        });
    }

    public function down(): void
    {
        Schema::table('tiket_paket', function (Blueprint $table) {
            $table->dropColumn(['tanggal_mulai_penjualan', 'tanggal_berakhir_penjualan']);
        });
    }
};
