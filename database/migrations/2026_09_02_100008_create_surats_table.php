<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel surats.
     */
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            
            // Nomor Resmi Surat Pengantar RT (diberikan saat disetujui, contoh: 001/RT.01/IX/2026)
            $table->string('letter_number', 100)->nullable()->comment('Nomor resmi surat pengantar');
            
            // Relasi Warga Pemohon Surat
            $table->foreignId('warga_id')->constrained('wargas')->onDelete('cascade')->comment('FK ke tabel wargas pemohon');
            
            // Jenis Pengajuan Surat Pengantar
            $table->enum('type', [
                'Surat Pengantar KTP / KK',
                'Surat Keterangan Domisili',
                'Surat Pengantar SKCK',
                'Surat Keterangan Usaha (SKU)',
                'Lainnya'
            ])->comment('Jenis layanan surat');
            
            // Keperluan / Alasan Pembuatan Surat
            $table->text('reason')->comment('Keperluan / alasan pengajuan surat');
            
            // Tanggal Pengajuan Surat oleh Warga
            $table->date('request_date')->comment('Tanggal pengajuan surat');
            
            // Status Permohonan Surat
            $table->enum('status', ['Menunggu', 'Disetujui', 'Ditolak', 'Selesai'])->default('Menunggu')->comment('Status persetujuan surat');
            
            // Catatan Penolakan (Jika status Ditolak)
            $table->text('rejection_reason')->nullable()->comment('Alasan jika permohonan ditolak');
            
            // Pengurus yang Menyetujui / Memverifikasi
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null')->comment('FK ke users penandatangan');
            
            // Path File PDF Surat Terbit
            $table->string('pdf_path')->nullable()->comment('Path file cetak PDF surat');
            
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
