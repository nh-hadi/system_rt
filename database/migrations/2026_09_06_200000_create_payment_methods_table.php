<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('payment_methods')) {
            Schema::create('payment_methods', function (Blueprint $table) {
                $table->id();
                $table->string('category', 50)->default('Bank'); // Bank, QRIS, E-Wallet, Tunai
                $table->string('name', 100); // Bank Central Asia (BCA), QRIS RT 02, etc
                $table->string('code', 30)->nullable(); // BCA, MANDIRI, BRI, QRIS
                $table->string('account_number', 100)->nullable(); // No rekening / No HP
                $table->string('account_name', 150)->nullable(); // a.n. Kas RT 02
                $table->string('qr_image', 255)->nullable(); // Upload file barcode QRIS / Logo
                $table->text('instructions')->nullable(); // Petunjuk transfer
                $table->boolean('is_active')->default(true);
                $table->integer('order_num')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
