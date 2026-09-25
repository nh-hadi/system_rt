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
        if (!Schema::hasTable('master_rts')) {
            Schema::create('master_rts', function (Blueprint $table) {
                $table->id();
                $table->string('nama_rt', 50)->unique();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('master_rws')) {
            Schema::create('master_rws', function (Blueprint $table) {
                $table->id();
                $table->string('nama_rw', 50)->unique();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_rts');
        Schema::dropIfExists('master_rws');
    }
};
