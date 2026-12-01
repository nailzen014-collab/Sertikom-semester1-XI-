<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('token_tiket', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->string('kode_token')->unique();
            $table->string('jenis')->default('individu');
            $table->unsignedSmallInteger('kuota')->default(1);
            $table->unsignedSmallInteger('terpakai')->default(0);
            $table->string('status')->default('aktif')->index();
            $table->timestamps();

            $table->index(['pesanan_id', 'jenis']);
        });

        Schema::table('tiket', function (Blueprint $table) {
            $table->foreignId('token_id')
                ->nullable()
                ->after('peserta_id')
                ->constrained('token_tiket')
                ->nullOnDelete();
            $table->string('nama_pengunjung')->nullable()->after('token_id');
        });
    }

    public function down(): void
    {
        Schema::table('tiket', function (Blueprint $table) {
            $table->dropConstrainedForeignId('token_id');
            $table->dropColumn('nama_pengunjung');
        });

        Schema::dropIfExists('token_tiket');
    }
};
