<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel kartu_keluarga.
     */
    public function up(): void
    {
        Schema::create('kartu_keluargas', function (Blueprint $table) {
            $table->id();
            
            // Nomor Kartu Keluarga 16 digit (Dapat dienkripsi di aplikasi)
            $table->text('no_kk')->comment('Nomor KK (16 digit)');
            
            // Status Tempat Tinggal (Tetap = Rumah Sendiri, Kontrak = Sewa)
            $table->enum('residence_status', ['Tetap', 'Kontrak'])->default('Tetap')->comment('Status rumah');
            
            // Nomor Rumah / Blok
            $table->string('house_number', 50)->nullable()->comment('Nomor rumah / blok');
            
            // Alamat Lengkap & Keterangan Domisili
            $table->text('address')->nullable()->comment('Alamat jalan & domisili');
            
            // Wilayah RT/RW
            $table->string('rt_rw', 20)->default('RT 02 / RW 09')->comment('Wilayah RT/RW');
            
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('kartu_keluargas');
    }
};
