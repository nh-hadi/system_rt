<?php

namespace App\Http\Controllers;

use App\Models\LoginActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class LogKeamananController extends Controller
{
    /**
     * Tampilkan halaman daftar log audit aktivitas keamanan login
     */
    public function index(Request $request)
    {
        $this->ensureTableExists();

        $query = LoginActivity::latest('attempted_at');

        // Filter berdasarkan status jika dipilih
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian berdasarkan email, IP, atau keterangan
        if ($request->filled('q')) {
            $keyword = '%' . $request->q . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('email', 'like', $keyword)
                  ->orWhere('ip_address', 'like', $keyword)
                  ->orWhere('failure_reason', 'like', $keyword)
                  ->orWhere('device_info', 'like', $keyword);
            });
        }

        $logs = $query->paginate(15)->withQueryString();

        // Metrik Ringkasan Keamanan
        $totalAttempts = LoginActivity::count();
        $totalSuccess = LoginActivity::where('status', 'SUCCESS')->count();
        $totalFailed = LoginActivity::where('status', 'FAILED_CREDENTIALS')->count();
        $totalBlocked = LoginActivity::whereIn('status', ['RATE_LIMITED', 'BOT_DETECTED', 'CAPTCHA_FAILED'])->count();

        $successRate = $totalAttempts > 0 ? round(($totalSuccess / $totalAttempts) * 100, 1) : 100;

        return view('log-keamanan.index', compact(
            'logs',
            'totalAttempts',
            'totalSuccess',
            'totalFailed',
            'totalBlocked',
            'successRate'
        ));
    }

    /**
     * Hapus riwayat log (Bersihkan audit log lama) - Khusus Super Administrator
     */
    public function clear()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Akses Ditolak: Hanya Super Administrator yang memiliki wewenang untuk membersihkan riwayat log audit keamanan.');
        }

        $this->ensureTableExists();

        LoginActivity::truncate();

        // Catat aktivitas pembersihan log oleh user saat ini
        LoginActivity::create([
            'user_id' => auth()->id(),
            'email' => auth()->user()?->email,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'status' => 'SUCCESS',
            'failure_reason' => 'Log keamanan dibersihkan oleh Administrator',
            'device_info' => 'Admin Console',
            'attempted_at' => now(),
        ]);

        return redirect()->route('log-keamanan.index')
            ->with('success', 'Riwayat log keamanan berhasil dibersihkan.');
    }

    /**
     * Pastikan tabel database tersedia
     */
    protected function ensureTableExists(): void
    {
        if (!Schema::hasTable('login_activities')) {
            Schema::create('login_activities', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('email')->nullable()->index();
                $table->string('ip_address', 45)->nullable()->index();
                $table->text('user_agent')->nullable();
                $table->string('status', 50)->default('FAILED_CREDENTIALS')->index();
                $table->string('failure_reason')->nullable();
                $table->string('device_info')->nullable();
                $table->timestamp('attempted_at')->useCurrent()->index();
                $table->timestamps();
            });
        }
    }
}
