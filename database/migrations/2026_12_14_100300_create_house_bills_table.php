<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kewajiban iuran per rumah & per periode sebagai turunan dari hunian.
     * Disimpan terpisah dari pembayaran_iurans (uang masuk) agar tarif hunian
     * (100% terhuni, 50% kosong / non reguler) bisa dibalik tanpa merusak riwayat bayar.
     */
    public function up(): void
    {
        if (Schema::hasTable('house_bills')) {
            return;
        }

        Schema::create('house_bills', function (Blueprint $table) {
            $table->id();

            $table->foreignId('house_id')->constrained('houses')->cascadeOnDelete();
            $table->foreignId('iuran_id')->constrained('iurans')->cascadeOnDelete();
            $table->foreignId('payer_id')->nullable()->constrained('wargas')->nullOnDelete()
                ->comment('Penanggung jawab periode ini (penyewa aktif atau pemilik)');

            $table->unsignedSmallInteger('period_year');
            $table->unsignedTinyInteger('period_month');

            $table->decimal('base_amount', 12, 2)->comment('Tarif dasar program iuran saat periode dibuat');
            $table->decimal('rate_percent', 5, 2)->default(100)->comment('100 = tarif penuh, 50 = kosong / non reguler');
            $table->decimal('amount', 12, 2)->comment('base_amount x rate_percent / 100');
            $table->enum('status', ['BELUM_LUNAS', 'LUNAS', 'BEBAS'])->default('BELUM_LUNAS');

            $table->timestamps();

            $table->unique(['house_id', 'iuran_id', 'period_year', 'period_month'], 'house_bills_period_unique');
            $table->index(['house_id', 'period_year', 'period_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('house_bills');
    }
};
