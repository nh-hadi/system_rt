<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel riwayat_kas.
     */
    public function up(): void
    {
        Schema::create('riwayat_kas', function (Blueprint $table) {
            $table->id();
            
            // Jenis Transaksi (Pemasukan / Pengeluaran)
            $table->enum('type', ['Pemasukan', 'Pengeluaran'])->comment('Jenis transaksi kas');
            
            // Kategori Kas (Iuran Warga, Donasi, Operasional, Perbaikan, Acara RT)
            $table->string('category', 100)->comment('Kategori transaksi');
            
            // Nominal Uang
            $table->decimal('amount', 12, 2)->comment('Nominal transaksi kas');
            
            // Tanggal Transaksi Kas
            $table->date('transaction_date')->comment('Tanggal transaksi kas');
            
            // Rincian / Deskripsi Keperluan
            $table->text('description')->nullable()->comment('Deskripsi rincian transaksi');
            
            // Relasi opsional ke pembayaran iuran jika berasal dari iuran warga
            $table->foreignId('iuran_payment_id')->nullable()->constrained('pembayaran_iurans')->onDelete('set null')->comment('Relasi ke pembayaran_iurans (Opsional)');
            
            // Path Nota / Kuitansi Fisik
            $table->string('proof_file')->nullable()->comment('Path foto nota/kuitansi');
            
            // Pengurus Pembuat/Pencatat Transaksi Kas
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null')->comment('FK ke users pencatat');
            
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_kas');
    }
};
