<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoLogoutInactive
{
    /**
     * Waktu batas tidak ada aktivitas sebelum otomatis logout (dalam detik).
     * 15 Menit = 900 detik (Aman untuk pengisian formulir sensus & laporan).
     */
    protected int $timeout = 900;

    /**
     * Handle an incoming request and check for user inactivity timeout.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Pengecualian Khusus: Super Admin / Administrator tidak memiliki batas waktu sesi (sesi permanen / tidak pernah berakhir)
            if ($user && method_exists($user, 'isAdmin') && $user->isAdmin()) {
                return $next($request);
            }

            $lastActivity = session('last_activity_time');

            // Cek jika waktu aktivitas terakhir sudah melebihi 5 menit (300 detik)
            if ($lastActivity && (time() - $lastActivity > $this->timeout)) {

                // Catat log keamanan jika tabel login_activities tersedia
                try {
                    if (class_exists(\App\Models\LoginActivity::class) && \Illuminate\Support\Facades\Schema::hasTable('login_activities')) {
                        \App\Models\LoginActivity::create([
                            'user_id' => $user->id,
                            'ip_address' => $request->ip(),
                            'user_agent' => $request->userAgent(),
                            'activity' => 'Auto-Logout (Sesi berakhir akibat tidak ada aktivitas selama 5 menit)',
                            'status' => 'success',
                        ]);
                    }
                } catch (\Throwable $e) {
                    // Ignore logging errors
                }

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'message' => 'Sesi berakhir karena tidak ada aktivitas selama 5 menit.',
                        'status' => 'session_timeout',
                        'redirect' => route('login'),
                    ], 401);
                }

                return redirect()->route('login')->with(
                    'security_error',
                    'Sesi Anda telah berakhir secara otomatis demi keamanan karena tidak ada aktivitas selama 5 menit. Silakan masuk kembali.'
                );
            }

            // Perbarui timestamp aktivitas terbaru
            session(['last_activity_time' => time()]);
        }

        return $next($request);
    }
}
