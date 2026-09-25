<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\KartuKeluarga;
use App\Models\Pengurus;
use App\Models\Iuran;
use App\Models\PembayaranIuran;
use App\Models\RiwayatKas;
use App\Models\Pengumuman;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Beralih mode akses portal (Pengurus / Warga)
     */
    public function switchMode(Request $request, $mode)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Pengguna dengan role Warga murni tidak dapat mengakses mode Pengurus
        if ($mode === 'pengurus' && $user->isWarga()) {
            return redirect()->route('portal-warga.index')->with('error', 'Akses Ditolak: Anda tidak memiliki wewenang Pengurus RT.');
        }

        if ($mode === 'warga') {
            session(['active_portal_mode' => 'warga']);
            return redirect()->route('portal-warga.index');
        }

        // Kembali ke Mode Pengurus / Admin
        session()->forget('active_portal_mode');
        return redirect()->route('dashboard');
    }

    /**
     * Halaman Dashboard Utama Sistem RT
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Jika user adalah Warga ATAU sedang aktif dalam Mode Warga -> arahkan ke Portal Warga
        if ($user->isWarga() || session('active_portal_mode') === 'warga') {
            return redirect()->route('portal-warga.index');
        }

        // Jika Non-Admin dan tidak memiliki hak akses menu Dashboard Utama
        if (!$user->isAdmin() && !$user->canAccessMenu('dashboard')) {
            if ($user->canAccessMenu('warga')) {
                return redirect('/warga');
            }
            if ($user->canAccessMenu('pengurus')) {
                return redirect('/pengurus');
            }
            if ($user->canAccessMenu('iuran')) {
                return redirect('/iuran');
            }
            if ($user->canAccessMenu('riwayat_kas')) {
                return redirect('/riwayat-kas');
            }
            if ($user->canAccessMenu('pengumuman')) {
                return redirect('/pengumuman');
            }
            if ($user->canAccessMenu('surat')) {
                return redirect('/surat');
            }
            if ($user->canAccessMenu('pesan')) {
                return redirect()->route('pesan.index');
            }
            if ($user->canAccessMenu('notifikasi')) {
                return redirect()->route('notifikasi.index');
            }
            if ($user->canAccessMenu('portal_warga')) {
                return redirect()->route('portal-warga.index');
            }
            if ($user->canAccessMenu('profil')) {
                return redirect()->route('portal-warga.profil');
            }

            abort(403, 'Akses Ditolak: Role Anda (' . ($user->role ?? 'Pengguna') . ') tidak memiliki izin untuk membuka Dashboard Utama.');
        }

        $totalWarga = Warga::count();
        $totalKk = KartuKeluarga::count();
        $totalPengurus = Pengurus::where('status', 'Aktif')->count();

        $totalPemasukan = (float) RiwayatKas::where('type', 'Pemasukan')->sum('amount');
        $totalPengeluaran = (float) RiwayatKas::where('type', 'Pengeluaran')->sum('amount');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        // Status Tempat Tinggal
        $totalKkTetap = KartuKeluarga::where('residence_status', 'Tetap')->count();
        $totalKkKontrak = KartuKeluarga::where('residence_status', 'Kontrak')->count();

        // Status Pembayaran Iuran
        $totalActiveIurans = Iuran::where('status', 'Aktif')->count();
        $totalLunasIuran = PembayaranIuran::where('status', 'Lunas')->count();
        $totalPendingIuran = PembayaranIuran::where('status', 'Pending')->count();

        if ($totalActiveIurans > 0 && $totalKk > 0) {
            $totalExpectedPayments = $totalActiveIurans * $totalKk;
            $totalBelumBayarIuran = max(0, $totalExpectedPayments - $totalLunasIuran - $totalPendingIuran);
        } else {
            $totalBelumBayarIuran = PembayaranIuran::where('status', 'Belum Lunas')->count();
        }

        $totalAllIuranStatus = max(1, $totalLunasIuran + $totalPendingIuran + $totalBelumBayarIuran);
        $pctLunas = round(($totalLunasIuran / $totalAllIuranStatus) * 100);
        $pctPending = round(($totalPendingIuran / $totalAllIuranStatus) * 100);
        $pctBelum = round(($totalBelumBayarIuran / $totalAllIuranStatus) * 100);

        $totalLunasKk = PembayaranIuran::where('status', 'Lunas')->distinct('kartu_keluarga_id')->count();

        // 12 Months Kas Trend Data (Optimized single aggregate query)
        $currentYear = (int) date('Y');
        $pemasukanMonthly = array_fill(0, 12, 0.0);
        $pengeluaranMonthly = array_fill(0, 12, 0.0);

        $monthlyKasData = RiwayatKas::selectRaw('MONTH(transaction_date) as m, type, SUM(amount) as total')
            ->whereYear('transaction_date', $currentYear)
            ->groupBy('m', 'type')
            ->get();

        foreach ($monthlyKasData as $row) {
            $monthIdx = ((int) $row->m) - 1;
            if ($monthIdx >= 0 && $monthIdx < 12) {
                if ($row->type === 'Pemasukan') {
                    $pemasukanMonthly[$monthIdx] = (float) $row->total;
                } elseif ($row->type === 'Pengeluaran') {
                    $pengeluaranMonthly[$monthIdx] = (float) $row->total;
                }
            }
        }

        $currentMonthNum = max(1, date('n'));
        $avgPemasukan = $totalPemasukan / $currentMonthNum;
        $avgPengeluaran = $totalPengeluaran / $currentMonthNum;

        $recentKas = RiwayatKas::latest()->take(5)->get();
        $pendingPayments = PembayaranIuran::with(['kartuKeluarga.kepalaKeluarga', 'iuran'])
            ->where('status', 'Pending')
            ->latest()
            ->take(5)
            ->get();

        $recentSurat = Surat::with('warga.kartuKeluarga')->latest()->take(5)->get();
        $recentPengumuman = Pengumuman::latest()->take(5)->get();

        return view('welcome', compact(
            'totalWarga',
            'totalKk',
            'totalPengurus',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'totalKkTetap',
            'totalKkKontrak',
            'totalLunasIuran',
            'totalPendingIuran',
            'totalBelumBayarIuran',
            'pctLunas',
            'pctPending',
            'pctBelum',
            'totalLunasKk',
            'pemasukanMonthly',
            'pengeluaranMonthly',
            'avgPemasukan',
            'avgPengeluaran',
            'recentKas',
            'pendingPayments',
            'recentSurat',
            'recentPengumuman'
        ));
    }
}
