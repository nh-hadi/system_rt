<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel pengumumans.
     */
    public function up(): void
    {
        Schema::create('pengumumans', function (Blueprint $table) {
            $table->id();
            
            // Judul Pengumuman
            $table->string('title')->comment('Judul pengumuman');
            
            // Kategori Pengumuman
            $table->enum('category', ['Penting', 'Kerja Bakti', 'Rapat', 'Informasi'])->default('Informasi')->comment('Kategori pengumuman');
            
            // Isi Konten Pesan Pengumuman
            $table->text('content')->nullable()->comment('Isi konten pengumuman');
            
            // Waktu & Tanggal Acara (Jika ada kegiatan)
            $table->dateTime('event_date')->nullable()->comment('Tanggal & waktu acara jika ada');

            // Lokasi Tempat Kegiatan
            $table->string('location')->nullable()->comment('Lokasi tempat kegiatan');
            
            // Path File Lampiran / Banner
            $table->string('attachment')->nullable()->comment('Path lampiran/banner');
            
            // Penanda Disematkan (Pinned Top)
            $table->boolean('is_pinned')->default(false)->comment('Status pin di paling atas');
            
            // Pengurus Pembuat Pengumuman
            $table->foreignId('author_id')->nullable()->constrained('users')->onDelete('set null')->comment('FK ke users pengirim');
            
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengumumans');
    }
};
