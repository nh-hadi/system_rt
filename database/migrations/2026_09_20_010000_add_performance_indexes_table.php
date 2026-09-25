<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for performance indexes.
     */
    public function up(): void
    {
        Schema::table('riwayat_kas', function (Blueprint $table) {
            $table->index(['type', 'transaction_date'], 'idx_kas_type_date');
        });

        Schema::table('pembayaran_iurans', function (Blueprint $table) {
            $table->index(['status', 'period_month'], 'idx_pem_status_period');
        });

        Schema::table('kartu_keluargas', function (Blueprint $table) {
            $table->index('house_number', 'idx_kk_house_number');
            $table->index('rt_rw', 'idx_kk_rt_rw');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_kas', function (Blueprint $table) {
            $table->dropIndex('idx_kas_type_date');
        });

        Schema::table('pembayaran_iurans', function (Blueprint $table) {
            $table->dropIndex('idx_pem_status_period');
        });

        Schema::table('kartu_keluargas', function (Blueprint $table) {
            $table->dropIndex('idx_kk_house_number');
            $table->dropIndex('idx_kk_rt_rw');
        });
    }
};
