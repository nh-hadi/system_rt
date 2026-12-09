<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Iuran;
use App\Models\KartuKeluarga;
use App\Models\PembayaranIuran;
use App\Models\RiwayatKas;
use App\Models\User;
use App\Services\IuranAllocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IuranController extends Controller
{
    /**
     * Tampilkan kelola program iuran & dana warga
     */
    public function index(Request $request)
    {
        if (Auth::check() && Auth::user()->isWarga()) {
            return redirect()->route('portal-warga.tagihan');
        }

        $search = $request->query('search');
        $selectedMonth = $request->query('month', (string) date('n'));
        $selectedYear = (int) $request->query('year', date('Y'));

        $iurans = Iuran::withCount('pembayaranIurans')
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        if ($selectedMonth !== 'all') {
            $selectedMonth = (string) max(1, min(12, (int) $selectedMonth));
        }

        $verifiedQuery = PembayaranIuran::whereIn('status', ['Lunas', 'Cicilan']);
        IuranAllocationService::applyPeriodFilter($verifiedQuery, $selectedMonth, $selectedYear);

        $lunasQuery = PembayaranIuran::where('status', 'Lunas');
        IuranAllocationService::applyPeriodFilter($lunasQuery, $selectedMonth, $selectedYear);

        $totalTerkumpul = (clone $verifiedQuery)->sum('amount_paid');
        $totalKk = KartuKeluarga::count();
        $totalLunasKk = (clone $lunasQuery)->distinct('kartu_keluarga_id')->count('kartu_keluarga_id');
        $totalBelumLunas = max(0, $totalKk - $totalLunasKk);

        return view('iuran.index', compact('iurans', 'totalTerkumpul', 'totalKk', 'totalLunasKk', 'totalBelumLunas', 'selectedMonth', 'selectedYear'));
    }

    /**
     * Form buat program iuran baru
     */
    public function create()
    {
        $kartuKeluargas = KartuKeluarga::with('kepalaKeluarga')->get();
        return view('iuran.create', compact('kartuKeluargas'));
    }

    /**
     * Simpan program iuran baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:Bulanan,Mingguan,Harian,Insidental',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Iuran::create([
            'title' => $request->title,
            'type' => $request->type,
            'amount' => $request->amount,
            'description' => $request->description,
            'status' => 'Aktif',
        ]);

        return redirect()->route('iuran.index')->with('success', 'Program iuran baru berhasil dipublikasikan.');
    }

    /**
     * Detail program iuran & riwayat pembayaran KK
     */
    public function show(Request $request, $id)
    {
        $iuran = Iuran::with(['pembayaranIurans.kartuKeluarga.kepalaKeluarga'])->findOrFail($id);
        $kartuKeluargas = KartuKeluarga::with('kepalaKeluarga')->get();
        $totalKk = $kartuKeluargas->count();

        $selectedMonth = $request->query('month', 'all');
        if ($selectedMonth !== 'all') {
            $selectedMonth = (string) max(1, min(12, (int) $selectedMonth));
        }
        $selectedYear = (int) $request->query('year', date('Y'));

        $applyPeriodFilter = function ($query) use ($selectedMonth, $selectedYear) {
            if ($selectedMonth !== 'all') {
                $m = (int) $selectedMonth;
                $monthPairs = [
                    1 => ['Januari', 'January'], 2 => ['Februari', 'February'], 3 => ['Maret', 'March'],
                    4 => ['April', 'April'], 5 => ['Mei', 'May'], 6 => ['Juni', 'June'],
                    7 => ['Juli', 'July'], 8 => ['Agustus', 'August'], 9 => ['September', 'September'],
                    10 => ['Oktober', 'October'], 11 => ['November', 'November'], 12 => ['Desember', 'December'],
                ];
                [$idMonth, $enMonth] = $monthPairs[$m];
                $query->where(function ($q) use ($idMonth, $enMonth, $selectedYear, $m) {
                    $q->where(function ($pm) use ($idMonth, $enMonth, $selectedYear) {
                        $pm->where('period_month', 'like', "%{$idMonth}%{$selectedYear}%")
                           ->orWhere('period_month', 'like', "%{$enMonth}%{$selectedYear}%");
                    })->orWhere(function ($dt) use ($m, $selectedYear) {
                        $dt->where(function ($empty) {
                            $empty->whereNull('period_month')->orWhere('period_month', '');
                        })->whereRaw('MONTH(COALESCE(payment_date, created_at)) = ? AND YEAR(COALESCE(payment_date, created_at)) = ?', [$m, $selectedYear]);
                    });
                });
            } else {
                $query->where(function ($q) use ($selectedYear) {
                    $q->where('period_month', 'like', "%{$selectedYear}%")
                      ->orWhere(function ($dt) use ($selectedYear) {
                          $dt->where(function ($empty) {
                              $empty->whereNull('period_month')->orWhere('period_month', '');
                          })->whereRaw('YEAR(COALESCE(payment_date, created_at)) = ?', [$selectedYear]);
                      });
                });
            }
        };

        $verifiedQuery = PembayaranIuran::where('iuran_id', $id)->whereIn('status', ['Lunas', 'Cicilan']);
        IuranAllocationService::applyPeriodFilter($verifiedQuery, $selectedMonth, $selectedYear);

        $lunasQuery = PembayaranIuran::where('iuran_id', $id)->where('status', 'Lunas');
        IuranAllocationService::applyPeriodFilter($lunasQuery, $selectedMonth, $selectedYear);

        $pendingQuery = PembayaranIuran::where('iuran_id', $id)->where('status', 'Pending');
        IuranAllocationService::applyPeriodFilter($pendingQuery, $selectedMonth, $selectedYear);

        $totalTerkumpul = (float) (clone $verifiedQuery)->sum('amount_paid');
        $lunasKkIds = (clone $lunasQuery)->distinct()->pluck('kartu_keluarga_id')->filter()->toArray();
        $pendingKkIds = (clone $pendingQuery)->distinct()->pluck('kartu_keluarga_id')->filter()->diff($lunasKkIds)->toArray();

        $countLunas = count($lunasKkIds);
        $countPending = count($pendingKkIds);
        $countBelum = max(0, $totalKk - $countLunas - $countPending);

        // Ambil pembayaran aktif per KK untuk periode terpilih (Pending tidak difilter bulan agar tetap terlihat butuh konfirmasi)
        $pembayarans = PembayaranIuran::where('iuran_id', $id)
            ->where('status', '!=', 'Ditolak')
            ->orderByRaw("CASE WHEN status = 'Pending' THEN 3 WHEN status = 'Cicilan' THEN 2 WHEN status = 'Lunas' THEN 1 ELSE 0 END ASC")
            ->get()
            ->keyBy('kartu_keluarga_id');

        // Hitung ringkasan status 12 bulan untuk seluruh KK pada tahun terpilih (termasuk Cicilan)
        $tarif = (float) ($iuran->amount ?? 0);
        $yearVerifiedPayments = PembayaranIuran::where('iuran_id', $id)
            ->whereIn('status', ['Lunas', 'Cicilan'])
            ->orderBy('payment_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $kkMonthSummary = [];
        foreach ($kartuKeluargas as $kkItem) {
            $kkMonthSummary[$kkItem->id] = [];
            for ($m = 1; $m <= 12; $m++) {
                $kkMonthSummary[$kkItem->id][$m] = [
                    'paid' => 0.0,
                    'remaining' => $tarif,
                    'status' => 'Tunggak',
                    'latest_payment_id' => null,
                    'latest_payment_date' => null,
                    'latest_payment_method' => null,
                ];
            }
        }

        foreach ($yearVerifiedPayments as $yp) {
            $parsed = IuranAllocationService::parsePeriod((string) $yp->period_month, $yp->payment_date?->format('Y-m-d'));
            if ($parsed['year'] !== $selectedYear || !$parsed['month']) {
                continue;
            }
            $kkId = (int) $yp->kartu_keluarga_id;
            $m = $parsed['month'];
            if (!isset($kkMonthSummary[$kkId][$m])) {
                continue;
            }
            $kkMonthSummary[$kkId][$m]['paid'] += (float) $yp->amount_paid;
            $kkMonthSummary[$kkId][$m]['latest_payment_id'] = $yp->id;
            $kkMonthSummary[$kkId][$m]['latest_payment_date'] = $yp->payment_date?->format('Y-m-d');
            $kkMonthSummary[$kkId][$m]['latest_payment_method'] = $yp->payment_method;
        }

        foreach ($kkMonthSummary as $kkId => $monthsArr) {
            foreach ($monthsArr as $m => $info) {
                $paid = $info['paid'];
                if ($tarif <= 0 && $paid > 0) {
                    $kkMonthSummary[$kkId][$m]['status'] = 'Lunas';
                    $kkMonthSummary[$kkId][$m]['remaining'] = 0.0;
                } elseif ($paid >= $tarif && $tarif > 0) {
                    $kkMonthSummary[$kkId][$m]['status'] = 'Lunas';
                    $kkMonthSummary[$kkId][$m]['remaining'] = 0.0;
                } elseif ($paid > 0) {
                    $kkMonthSummary[$kkId][$m]['status'] = 'Cicilan';
                    $kkMonthSummary[$kkId][$m]['remaining'] = max(0.0, $tarif - $paid);
                }
            }
        }

        return view('iuran.show', compact(
            'iuran',
            'kartuKeluargas',
            'pembayarans',
            'kkMonthSummary',
            'totalKk',
            'countLunas',
            'countPending',
            'countBelum',
            'totalTerkumpul',
            'selectedMonth',
            'selectedYear'
        ));
    }

    /**
     * Simpan transaksi pembayaran iuran (Mendukung Multi-Bulan Sekaligus / Bayar Tunggakan)
     */
    public function storePayment(Request $request, $id)
    {
        $iuran = Iuran::findOrFail($id);

        $request->validate([
            'kartu_keluarga_id' => 'required|exists:kartu_keluargas,id',
            'amount_paid' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:Cash,Transfer,QRIS',
            'proof_file' => 'nullable|image|max:2048',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof_file')) {
            $proofPath = $request->file('proof_file')->store('iuran-proofs', 'public');
        }

        $kk = KartuKeluarga::with('kepalaKeluarga')->findOrFail($request->kartu_keluarga_id);
        $user = Auth::user();

        // Format alokasi terstruktur (allocations_json atau array allocations)
        $allocations = [];
        if ($request->filled('allocations_json')) {
            $decoded = json_decode((string) $request->input('allocations_json'), true);
            if (is_array($decoded)) {
                $allocations = $decoded;
            }
        } elseif (is_array($request->input('allocations'))) {
            $allocations = $request->input('allocations');
        }

        // Fallback untuk submission multi-bulan / bulan tunggal standar
        if (empty($allocations)) {
            $periods = [];
            if ($request->has('period_months') && is_array($request->period_months)) {
                $periods = array_values(array_filter($request->period_months));
            } elseif ($request->filled('period_month')) {
                $raw = (string) $request->period_month;
                $periods = str_contains($raw, ',') ? array_map('trim', explode(',', $raw)) : [$raw];
            }
            if (empty($periods)) {
                $periods = [date('F Y')];
            }

            $tarif = (float) ($iuran->amount ?? 0);
            $sisaUang = (float) $request->amount_paid;
            $lastIndex = count($periods) - 1;
            foreach ($periods as $idx => $pLabel) {
                if ($sisaUang <= 0) {
                    break;
                }
                if ($idx === $lastIndex || $tarif <= 0) {
                    $allocAmt = $sisaUang;
                } else {
                    $parsed = IuranAllocationService::parsePeriod((string) $pLabel, $request->payment_date);
                    $summary = ($parsed['year'])
                        ? IuranAllocationService::getMonthlySummaryForKk($iuran->id, $kk->id, $tarif, $parsed['year'])
                        : [];
                    $sisaTagihanBulan = ($parsed['month'] && isset($summary[$parsed['month']]))
                        ? (float) $summary[$parsed['month']]['remaining']
                        : $tarif;
                    $allocAmt = min($sisaUang, max(0.0, $sisaTagihanBulan > 0 ? $sisaTagihanBulan : $tarif));
                }
                if ($allocAmt > 0) {
                    $allocations[] = ['period' => $pLabel, 'amount' => $allocAmt];
                    $sisaUang -= $allocAmt;
                }
            }
        }

        if (empty($allocations)) {
            return redirect()->route('iuran.show', $iuran->id)
                ->with('error', 'Nominal atau bulan alokasi pembayaran tidak valid.');
        }

        try {
            $res = IuranAllocationService::applyAllocations($iuran, $kk, $allocations, [
                'payment_date' => $request->payment_date,
                'payment_method' => $request->payment_method,
                'proof_file' => $proofPath,
                'note' => $request->input('note'),
                'verified_by' => $user?->id,
            ]);
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('iuran.show', $iuran->id)->with('error', $e->getMessage());
        }

        return redirect()->route('iuran.show', $iuran->id)
            ->with('success', "Pembayaran sebesar Rp " . number_format($res['total_amount'], 0, ',', '.') . " berhasil dipetakan ({$res['summary_label']}) dan dicatat ke kas RT.");
    }

    /**
     * Ambil data JSON status 12 bulan & detail pembayaran Pending untuk modal alokasi pengurus.
     */
    public function getAllocationData(Request $request, $id)
    {
        $pembayaran = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga', 'warga'])->findOrFail($id);
        $year = $request->query('year') ? (int) $request->query('year') : null;

        return response()->json(IuranAllocationService::buildAllocationModalPayload($pembayaran, $year));
    }

    /**
     * Verifikasi & petakan alokasi pembayaran iuran warga (Pending -> Lunas / Cicilan)
     */
    public function verifyPayment(Request $request, $id)
    {
        $pembayaran = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga'])->findOrFail($id);
        $user = Auth::user();
        $iuran = $pembayaran->iuran;
        $kk = $pembayaran->kartuKeluarga;

        if (!$iuran || !$kk) {
            return redirect()->back()->with('error', 'Data program iuran atau KK tidak lengkap.');
        }

        $allocations = [];
        if ($request->filled('allocations_json')) {
            $decoded = json_decode((string) $request->input('allocations_json'), true);
            if (is_array($decoded)) {
                $allocations = $decoded;
            }
        } elseif (is_array($request->input('allocations'))) {
            $allocations = $request->input('allocations');
        }

        if (empty($allocations)) {
            $allocations = [[
                'period' => $pembayaran->period_month ?: date('F Y'),
                'amount' => (float) $pembayaran->amount_paid,
            ]];
        }

        $totalAllocated = array_sum(array_map(fn($a) => round((float) ($a['amount'] ?? 0), 2), $allocations));
        $expectedTotal = round((float) $request->input('total_received', $pembayaran->amount_paid), 2);
        if ($totalAllocated <= 0 || abs($totalAllocated - $expectedTotal) > 1) {
            return redirect()->back()->with('error', 'Total alokasi ke bulan-bulan harus sama dengan total dana diterima (Rp ' . number_format($expectedTotal, 0, ',', '.') . ').');
        }

        try {
            $res = IuranAllocationService::applyAllocations($iuran, $kk, $allocations, [
                'payment_date' => $request->input('payment_date', $pembayaran->payment_date?->format('Y-m-d') ?? date('Y-m-d')),
                'payment_method' => $pembayaran->payment_method,
                'proof_file' => $pembayaran->proof_file,
                'note' => $request->input('catatan'),
                'verified_by' => $user?->id,
            ], $pembayaran);
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', "Setoran Rp " . number_format($res['total_amount'], 0, ',', '.') . " berhasil diverifikasi & dialokasikan ({$res['summary_label']}).");
    }

    /**
     * Tolak pembayaran iuran warga langsung dari Manajemen Iuran
     */
    public function rejectPayment(Request $request, $id)
    {
        return app(NotifikasiController::class)->tolakPembayaran($request, $id);
    }

    /**
     * Hapus program iuran
     */
    public function destroy($id)
    {
        $iuran = Iuran::findOrFail($id);
        DB::transaction(function () use ($iuran) {
            $paymentIds = $iuran->pembayaranIurans()->pluck('id');
            if ($paymentIds->isNotEmpty()) {
                RiwayatKas::whereIn('iuran_payment_id', $paymentIds)->delete();
            }
            $iuran->pembayaranIurans()->delete();
            $iuran->delete();
        });

        return redirect()->route('iuran.index')->with('success', 'Program iuran dan riwayat kas terkait berhasil dihapus.');
    }
}
