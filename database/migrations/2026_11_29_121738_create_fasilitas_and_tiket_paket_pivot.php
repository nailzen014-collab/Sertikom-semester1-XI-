<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('fasilitas_tiket_paket', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fasilitas_id')->constrained('fasilitas')->cascadeOnDelete();
            $table->foreignId('tiket_paket_id')->constrained('tiket_paket')->cascadeOnDelete();
            $table->unique(['fasilitas_id', 'tiket_paket_id']);
            $table->timestamps();
        });

        $this->pindahkanFasilitasTeks();

        Schema::table('tiket_paket', function (Blueprint $table) {
            $table->dropColumn('fasilitas');
        });
    }

    public function down(): void
    {
        Schema::table('tiket_paket', function (Blueprint $table) {
            $table->text('fasilitas')->nullable();
        });

        $this->kembalikanFasilitasTeks();

        Schema::dropIfExists('fasilitas_tiket_paket');
        Schema::dropIfExists('fasilitas');
    }

    private function pindahkanFasilitasTeks(): void
    {
        DB::table('tiket_paket')
            ->whereNotNull('fasilitas')
            ->orderBy('id')
            ->each(function (object $paket): void {
                $namaFasilitas = collect(explode(',', $paket->fasilitas))
                    ->map(fn (string $nama): string => trim($nama))
                    ->filter()
                    ->unique()
                    ->values();

                foreach ($namaFasilitas as $nama) {
                    $fasilitasId = DB::table('fasilitas')->where('nama', $nama)->value('id');

                    if ($fasilitasId === null) {
                        $fasilitasId = DB::table('fasilitas')->insertGetId([
                            'nama' => $nama,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    DB::table('fasilitas_tiket_paket')->insertOrIgnore([
                        'fasilitas_id' => $fasilitasId,
                        'tiket_paket_id' => $paket->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    private function kembalikanFasilitasTeks(): void
    {
        DB::table('tiket_paket')->orderBy('id')->each(function (object $paket): void {
            $nama = DB::table('fasilitas_tiket_paket')
                ->join('fasilitas', 'fasilitas.id', '=', 'fasilitas_tiket_paket.fasilitas_id')
                ->where('fasilitas_tiket_paket.tiket_paket_id', $paket->id)
                ->orderBy('fasilitas.nama')
                ->pluck('fasilitas.nama')
                ->implode(', ');

            DB::table('tiket_paket')->where('id', $paket->id)->update([
                'fasilitas' => $nama !== '' ? $nama : null,
            ]);
        });
    }
};
