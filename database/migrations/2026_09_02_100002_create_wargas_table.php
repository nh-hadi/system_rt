<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel wargas.
     */
    public function up(): void
    {
        Schema::create('wargas', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Kartu Keluarga
            $table->foreignId('kartu_keluarga_id')->constrained('kartu_keluargas')->onDelete('cascade')->comment('FK ke tabel kartu_keluargas');
            
            // NIK KTP 16 Digit (Sensitif - Dienkripsi di level aplikasi Model)
            $table->text('nik')->comment('NIK KTP (Dienkripsi)');
            
            // Nama Lengkap Beserta Gelar
            $table->string('name')->comment('Nama lengkap warga');
            
            // Jenis Kelamin
            $table->enum('gender', ['L', 'P'])->comment('L = Laki-laki, P = Perempuan');
            
            // Tanggal Lahir
            $table->date('birthdate')->nullable()->comment('Tanggal lahir');
            
            // Agama
            $table->string('religion', 50)->nullable()->comment('Agama');
            
            // Pekerjaan Utama
            $table->string('job', 100)->nullable()->comment('Pekerjaan');
            
            // Telepon / WA (Dienkripsi)
            $table->text('phone')->nullable()->comment('No Telepon/WA (Dienkripsi)');
            
            // Hubungan dalam Keluarga
            $table->enum('relation', ['Kepala Keluarga', 'Istri', 'Anak', 'Orang Tua', 'Lainnya'])->default('Kepala Keluarga')->comment('Hubungan keluarga');
            
            // Path Foto Formal (Pasfoto 3x4/4x6)
            $table->string('photo')->nullable()->comment('Path pasfoto warga');
            
            // Penanda Kepala Keluarga
            $table->boolean('is_head_of_family')->default(false)->comment('Apakah Kepala Keluarga?');
            
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('wargas');
    }
};
