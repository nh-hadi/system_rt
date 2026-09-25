<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel pembayaran_iurans.
     */
    public function up(): void
    {
        Schema::create('pembayaran_iurans', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Master Iuran
            $table->foreignId('iuran_id')->constrained('iurans')->onDelete('cascade')->comment('FK ke tabel iurans');
            
            // Relasi ke Kartu Keluarga Pemilik Beban
            $table->foreignId('kartu_keluarga_id')->constrained('kartu_keluargas')->onDelete('cascade')->comment('FK ke tabel kartu_keluargas');
            
            // Relasi ke Warga/Kepala Keluarga yang Membayar (Nullable jika dibayar atas nama KK)
            $table->foreignId('warga_id')->nullable()->constrained('wargas')->onDelete('set null')->comment('FK ke tabel wargas pembayar');
            
            // Jumlah Nominal Dibayarkan
            $table->decimal('amount_paid', 12, 2)->comment('Jumlah nominal dibayar');
            
            // Periode Bulan/Tahun Pembayaran (misal: "September 2026")
            $table->string('period_month', 20)->comment('Periode pembayaran');
            
            // Tanggal Bayar
            $table->date('payment_date')->comment('Tanggal transaksi bayar');
            
            // Metode Pembayaran
            $table->enum('payment_method', ['Cash', 'Transfer', 'QRIS'])->default('Cash')->comment('Metode pembayaran');
            
            // Path File Bukti Transfer (Opsional)
            $table->string('proof_file')->nullable()->comment('File bukti transfer');
            
            // Status Verifikasi Pembayaran
            $table->enum('status', ['Lunas', 'Pending', 'Belum Lunas', 'Ditolak'])->default('Lunas')->comment('Status verifikasi');
            
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_iurans');
    }
};
