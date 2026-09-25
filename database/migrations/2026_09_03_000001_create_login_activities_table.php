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
        if (!Schema::hasTable('login_activities')) {
            Schema::create('login_activities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('email')->nullable()->index();
                $table->string('ip_address', 45)->nullable()->index();
                $table->text('user_agent')->nullable();
                $table->enum('status', ['SUCCESS', 'FAILED_CREDENTIALS', 'RATE_LIMITED', 'BOT_DETECTED', 'CAPTCHA_FAILED'])->default('FAILED_CREDENTIALS')->index();
                $table->string('failure_reason')->nullable();
                $table->string('device_info')->nullable();
                $table->timestamp('attempted_at')->useCurrent()->index();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('login_activities');
    }
};
