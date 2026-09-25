<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckMenuPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$menuKeys
     */
    public function handle(Request $request, Closure $next, ...$menuKeys): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Super Admin selalu memiliki akses penuh dan dapat membuka modul meski sedang maintenance
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Cek apakah modul sedang dalam mode Maintenance
        $systemMenus = \App\Models\RolePermission::getSystemMenus();
        foreach ($menuKeys as $key) {
            if (\App\Models\RolePermission::isMenuInMaintenance($key)) {
                $menuInfo = $systemMenus[$key] ?? ['name' => ucfirst($key), 'icon' => 'fas fa-wrench'];

                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'status' => 'maintenance',
                        'message' => 'Modul ' . ($menuInfo['name'] ?? 'ini') . ' saat ini sedang dalam pemeliharaan (maintenance) oleh Admin RT.',
                    ], 503);
                }

                return response()->view('errors.maintenance', [
                    'menuKey'  => $key,
                    'menuInfo' => $menuInfo,
                ], 503);
            }
        }

        // Cek izin akses menu berdasarkan parameter (cukup salah satu terpenuhi)
        $hasAccess = false;
        foreach ($menuKeys as $key) {
            if ($user->canAccessMenu($key)) {
                $hasAccess = true;
                break;
            }
        }

        if (!$hasAccess) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses Terbatas: Role Anda (' . ($user->role ?? 'Pengguna') . ') tidak memiliki hak akses ke modul ini.',
                ], 403);
            }

            abort(403, 'Akses Ditolak: Role Anda (' . ($user->role ?? 'Pengguna') . ') tidak diberikan hak akses untuk membuka halaman ini oleh Administrator.');
        }

        return $next($request);
    }
}
