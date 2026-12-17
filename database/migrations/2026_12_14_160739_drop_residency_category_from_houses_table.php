<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('houses', 'residency_category')) {
            Schema::table('houses', function (Blueprint $table) {
                $table->dropColumn('residency_category');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('houses', 'residency_category')) {
            Schema::table('houses', function (Blueprint $table) {
                $table->string('residency_category', 30)->default('REGULER')->after('rental_status');
            });
        }
    }
};
