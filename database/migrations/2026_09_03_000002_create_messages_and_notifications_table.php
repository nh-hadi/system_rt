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
        if (!Schema::hasTable('messages')) {
            Schema::create('messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('recipient_id')->nullable()->constrained('users')->nullOnDelete();
                $table->enum('recipient_role', ['Individu', 'Semua Warga', 'Semua Pengurus'])->default('Individu')->index();
                $table->enum('category', ['Aspirasi', 'Keluhan', 'Pertanyaan', 'Iuran', 'Administrasi', 'Umum'])->default('Umum')->index();
                $table->string('subject');
                $table->text('body');
                $table->boolean('is_read')->default(false)->index();
                $table->timestamp('read_at')->nullable();
                $table->foreignId('parent_id')->nullable()->constrained('messages')->cascadeOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('app_notifications')) {
            Schema::create('app_notifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
                $table->enum('target_role', ['Admin', 'Pengurus', 'Warga', 'Semua'])->nullable()->index();
                $table->string('type', 50)->default('pesan')->index();
                $table->string('title');
                $table->text('message');
                $table->string('icon', 100)->default('fas fa-bell');
                $table->string('action_url')->nullable();
                $table->boolean('is_read')->default(false)->index();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_notifications');
        Schema::dropIfExists('messages');
    }
};
