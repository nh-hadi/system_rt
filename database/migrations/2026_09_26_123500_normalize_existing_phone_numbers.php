<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Warga;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        try {
            foreach (Warga::cursor() as $warga) {
                if (!empty($warga->phone)) {
                    $normalized = Warga::formatIndonesianPhone($warga->phone);
                    if ($normalized !== $warga->phone) {
                        $warga->phone = $normalized;
                        $warga->saveQuietly();
                    }
                }
            }
        } catch (\Throwable $e) {
            // Continue
        }

        try {
            foreach (User::cursor() as $user) {
                if (!empty($user->phone)) {
                    $normalized = Warga::formatIndonesianPhone($user->phone);
                    if ($normalized !== $user->phone) {
                        $user->phone = $normalized;
                        $user->saveQuietly();
                    }
                }
            }
        } catch (\Throwable $e) {
            // Continue
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op
    }
};
