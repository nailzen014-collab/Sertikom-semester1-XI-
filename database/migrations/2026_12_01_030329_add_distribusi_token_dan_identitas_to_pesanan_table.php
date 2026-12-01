<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->string('distribusi_token')->nullable()->after('jumlah_tiket');
            $table->string('identitas_mode')->nullable()->after('distribusi_token');
            $table->json('pengunjung')->nullable()->after('identitas_mode');
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn(['distribusi_token', 'identitas_mode', 'pengunjung']);
        });
    }
};
