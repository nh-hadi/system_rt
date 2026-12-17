<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Berikan akses menu `houses` (Master Rumah) ke role yang sudah memegang data warga,
     * agar modul baru langsung terpakai tanpa perlu seeding ulang.
     */
    public function up(): void
    {
        if (!Schema::hasTable('role_permissions')) {
            return;
        }

        $roles = DB::table('role_permissions')->get(['id', 'role', 'permissions']);

        foreach ($roles as $role) {
            $permissions = json_decode((string) $role->permissions, true);
            if (!is_array($permissions)) {
                continue;
            }

            if (!in_array('warga', $permissions, true) || in_array('houses', $permissions, true)) {
                continue;
            }

            $permissions[] = 'houses';

            DB::table('role_permissions')->where('id', $role->id)->update([
                'permissions' => json_encode(array_values($permissions)),
                'updated_at' => now(),
            ]);
        }

        Cache::forget('role_permissions_matrix');
    }

    public function down(): void
    {
        if (!Schema::hasTable('role_permissions')) {
            return;
        }

        foreach (DB::table('role_permissions')->get(['id', 'permissions']) as $role) {
            $permissions = json_decode((string) $role->permissions, true);
            if (!is_array($permissions)) {
                continue;
            }

            $filtered = array_values(array_filter($permissions, fn ($value) => $value !== 'houses'));

            if ($filtered !== $permissions) {
                DB::table('role_permissions')->where('id', $role->id)->update([
                    'permissions' => json_encode($filtered),
                ]);
            }
        }

        Cache::forget('role_permissions_matrix');
    }
};
