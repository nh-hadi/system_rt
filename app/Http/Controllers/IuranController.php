<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Iuran;
use App\Models\IuranYear;
use App\Models\KartuKeluarga;
use App\Models\PembayaranIuran;
use App\Models\RiwayatKas;
use App\Models\User;
use App\Services\IuranAllocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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

        $iurans = Iuran::with('iuranYear')
            ->withCount('pembayaranIurans')
            ->where(function ($q) use ($selectedYear) {
                $q->whereHas('iuranYear', fn ($yq) => $yq->where('year', $selectedYear))
                    ->orWhereNull('iuran_year_id');
            })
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

        IuranYear::ensureDefaults();
        $iuranYears = IuranYear::orderBy('year')->get();
        $availableYears = $iuranYears->pluck('year')->toArray();
        if (!in_array($selectedYear, $availableYears, true)) {
            $availableYears[] = $selectedYear;
            sort($availableYears);
        }

        return view('iuran.index', compact('iurans', 'totalTerkumpul', 'totalKk', 'totalLunasKk', 'totalBelumLunas', 'selectedMonth', 'selectedYear', 'availableYears', 'iuranYears'));
    }

    /**
     * Form buat program iuran baru
     */
    public function create()
    {
        IuranYear::ensureDefaults();
        $iuranYears = IuranYear::orderBy('year')->get();
        $kartuKeluargas = KartuKeluarga::with('kepalaKeluarga')->get();
        return view('iuran.create', compact('kartuKeluargas', 'iuranYears'));
    }

    /**
     * Tambah tahun anggaran iuran baru
     */
    public function storeYear(Request $request)
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:2000|max:2099|unique:iuran_years,year',
            'notes' => 'nullable|string|max:255',
        ], [
            'year.unique' => 'Tahun anggaran tersebut sudah terdaftar.',
        ]);

        IuranYear::create([
            'year' => (int) $validated['year'],
            'is_closed' => false,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Tahun anggaran ' . $validated['year'] . ' berhasil ditambahkan.');
    }

    /**
     * Toggle status Tutup Buku / Aktif pada tahun anggaran
     */
    public function toggleYearClose($id)
    {
        $iuranYear = IuranYear::findOrFail($id);
        $iuranYear->update(['is_closed' => !$iuranYear->is_closed]);

        $statusLabel = $iuranYear->is_closed ? 'ditutup (Tutup Buku)' : 'dibuka kembali (Aktif)';
        return back()->with('success', 'Tahun anggaran ' . $iuranYear->year . ' berhasil ' . $statusLabel . '.');
    }

    /**
     * Hapus tahun anggaran iuran
     */
    public function destroyYear($id)
    {
        $iuranYear = IuranYear::findOrFail($id);
        $year = $iuranYear->year;
        $iuranYear->delete();

        return back()->with('success', 'Tahun anggaran ' . $year . ' berhasil dihapus.');
    }

    /**
     * Atur nominal tarif iuran khusus untuk tahun tertentu
     */
    public function updateYearRate(Request $request, $id)
    {
        $iuran = Iuran::findOrFail($id);

        $validated = $request->validate([
            'year' => 'required|integer|min:2000|max:' . ((int) date('Y') + 5),
            'amount' => 'required|numeric|min:0',
        ]);

        $yearlyAmounts = is_array($iuran->yearly_amounts) ? $iuran->yearly_amounts : [];
        $yearlyAmounts[(string) $validated['year']] = (float) $validated['amount'];

        $iuran->update([
            'yearly_amounts' => $yearlyAmounts,
        ]);

        return back()->with('success', 'Tarif iuran tahun ' . $validated['year'] . ' berhasil diperbarui menjadi Rp ' . number_format((float) $validated['amount'], 0, ',', '.'));
    }

    /**
     * Simpan program iuran baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'iuran_year_id' => 'required|exists:iuran_years,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:Bulanan,Mingguan,Harian,Insidental',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Iuran::create([
            'iuran_year_id' => $request->iuran_year_id,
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
        $iuran = Iuran::with(['iuranYear', 'pembayaranIurans.kartuKeluarga.kepalaKeluarga'])->findOrFail($id);
        $kartuKeluargas = KartuKeluarga::with('kepalaKeluarga')->get();
        $totalKk = $kartuKeluargas->count();

        $selectedMonth = $request->query('month', 'all');
        if ($selectedMonth !== 'all') {
            $selectedMonth = (string) max(1, min(12, (int) $selectedMonth));
        }
        $selectedYear = (int) ($iuran->iuranYear?->year ?? $request->query('year', date('Y')));

        $kartuKeluargas = $kartuKeluargas->filter(function ($kkItem) use ($selectedYear) {
            $start = $kkItem->billingStart();
            return !$start || $start->year <= $selectedYear;
        })->values();
        $totalKk = $kartuKeluargas->count();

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

        // KK yang belum wajib iuran pada periode terpilih tidak dihitung sebagai penunggak
        $billedKkCount = $kartuKeluargas->filter(function ($kkItem) use ($selectedMonth, $selectedYear) {
            $start = $kkItem->billingStart();
            if (!$start) {
                return true;
            }
            if ($selectedMonth !== 'all') {
                return $kkItem->isBilledFrom($selectedYear, (int) $selectedMonth);
            }

            return $kkItem->isBilledFrom($selectedYear, 12);
        })->count();

        $countBelum = max(0, $billedKkCount - $countLunas - $countPending);
        // Ambil pembayaran aktif per KK untuk periode terpilih (Pending tidak difilter bulan agar tetap terlihat butuh konfirmasi)
        $pembayarans = PembayaranIuran::where('iuran_id', $id)
            ->where('status', '!=', 'Ditolak')
            ->orderByRaw("CASE WHEN status = 'Pending' THEN 3 WHEN status = 'Cicilan' THEN 2 WHEN status = 'Lunas' THEN 1 ELSE 0 END ASC")
            ->get()
            ->keyBy('kartu_keluarga_id');

        $tarif = $iuran->getAmountForYear($selectedYear);

        $kkMonthSummary = [];
        $kkPreviousYearArrears = [];
        $billingFloorYear = (int) ($iuran->iuranYear?->year ?? $selectedYear);
        foreach ($kartuKeluargas as $kkItem) {
            $kkMonthSummary[$kkItem->id] = IuranAllocationService::getMonthlySummaryForKk(
                (int) $id,
                (int) $kkItem->id,
                $tarif,
                $selectedYear,
                $kkItem
            );

            $startYear = $kkItem->billingStart()?->year ?? $billingFloorYear;
            $unpaidPrevYears = [];
            for ($py = max($startYear, $billingFloorYear); $py < $selectedYear; $py++) {
                $pySummary = IuranAllocationService::getMonthlySummaryForKk((int) $id, (int) $kkItem->id, $iuran->getAmountForYear($py), $py, $kkItem);
                $hasUnpaid = collect($pySummary)->contains(fn ($mInfo) => in_array($mInfo['status'] ?? '', ['Tunggak', 'Cicilan'], true));
                if ($hasUnpaid) {
                    $unpaidPrevYears[] = $py;
                }
            }
            $kkPreviousYearArrears[$kkItem->id] = $unpaidPrevYears;
        }

        // Rentang tahun anggaran yang terdaftar
        IuranYear::ensureDefaults();
        $availableYears = IuranYear::orderBy('year')->pluck('year')->toArray();
        if (!in_array($selectedYear, $availableYears, true)) {
            $availableYears[] = $selectedYear;
            sort($availableYears);
        }

        return view('iuran.show', compact(
            'iuran',
            'kartuKeluargas',
            'pembayarans',
            'kkMonthSummary',
            'kkPreviousYearArrears',
            'totalKk',
            'countLunas',
            'countPending',
            'countBelum',
            'totalTerkumpul',
            'selectedMonth',
            'selectedYear',
            'availableYears'
        ));
    }

    /**
     * Atur awal kewajiban iuran (bulan mulai tagihan) untuk satu Kartu Keluarga.
     */
    public function updateBillingStart(Request $request, $id)
    {
        $request->validate([
            'kartu_keluarga_id' => 'required|exists:kartu_keluargas,id',
            'billing_start_date' => 'nullable|date',
        ], [
            'billing_start_date.date' => 'Format bulan mulai tagihan tidak valid.',
        ]);

        $kk = KartuKeluarga::findOrFail($request->kartu_keluarga_id);
        $start = $request->filled('billing_start_date')
            ? Carbon::parse($request->billing_start_date)->startOfMonth()->toDateString()
            : null;

        $kk->update(['billing_start_date' => $start]);

        $label = $kk->fresh()->billing_start_label;

        return redirect()->route('iuran.show', $id)->with(
            'success',
            $label
                ? "Kewajiban iuran KK ini kini dihitung mulai {$label}."
                : 'Batas mulai tagihan KK ini dihapus; kembali mengikuti periode awal program iuran.'
        );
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
            'proof_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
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

            $tarif = $iuran->getAmountForYear($selectedYear);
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
                        ? IuranAllocationService::getMonthlySummaryForKk($iuran->id, $kk->id, $tarif, $parsed['year'], $kk)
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
     * Perbarui data transaksi pembayaran iuran oleh Administrator
     */
    public function updatePayment(Request $request, $id)
    {
        $pembayaran = PembayaranIuran::findOrFail($id);

        $validated = $request->validate([
            'period_month' => 'required|string|max:50',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:Cash,Transfer,QRIS',
            'amount_paid' => 'required|numeric|min:0',
            'status' => 'required|in:Lunas,Cicilan',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($pembayaran, $validated) {
            $oldAmount = (float) $pembayaran->amount_paid;
            $newAmount = (float) $validated['amount_paid'];

            $pembayaran->update([
                'period_month' => trim($validated['period_month']),
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'amount_paid' => $newAmount,
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? $pembayaran->notes,
            ]);

            // Sinkronkan mutasi kas terkait jika ada
            $kas = RiwayatKas::where('iuran_payment_id', $pembayaran->id)->first();
            if (!$kas && !empty($pembayaran->proof_file)) {
                $siblingIds = PembayaranIuran::where('kartu_keluarga_id', $pembayaran->kartu_keluarga_id)
                    ->where('proof_file', $pembayaran->proof_file)
                    ->pluck('id');
                if ($siblingIds->isNotEmpty()) {
                    $kas = RiwayatKas::whereIn('iuran_payment_id', $siblingIds)->first();
                }
            }

            if ($kas) {
                $updatedKasAmount = max(0, (float) $kas->amount - $oldAmount + $newAmount);
                $kas->update([
                    'amount' => $updatedKasAmount,
                    'transaction_date' => $validated['payment_date'],
                ]);
            }
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Data pembayaran berhasil diperbarui.',
            ]);
        }

        return redirect()->back()->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    /**
     * Hapus satu transaksi pembayaran iuran oleh Administrator
     */
    public function destroyPayment(Request $request, $id)
    {
        $pembayaran = PembayaranIuran::findOrFail($id);

        DB::transaction(function () use ($pembayaran) {
            $kas = RiwayatKas::where('iuran_payment_id', $pembayaran->id)->first();

            if ($kas) {
                $nextSibling = null;
                if (!empty($pembayaran->proof_file)) {
                    $nextSibling = PembayaranIuran::where('kartu_keluarga_id', $pembayaran->kartu_keluarga_id)
                        ->where('proof_file', $pembayaran->proof_file)
                        ->where('id', '!=', $pembayaran->id)
                        ->orderBy('id')
                        ->first();
                }

                if ($nextSibling) {
                    $kas->update([
                        'iuran_payment_id' => $nextSibling->id,
                        'amount' => max(0, (float) $kas->amount - (float) $pembayaran->amount_paid),
                    ]);
                } else {
                    $kas->delete();
                }
            } elseif (!empty($pembayaran->proof_file)) {
                $siblingIds = PembayaranIuran::where('kartu_keluarga_id', $pembayaran->kartu_keluarga_id)
                    ->where('proof_file', $pembayaran->proof_file)
                    ->where('id', '!=', $pembayaran->id)
                    ->pluck('id');
                if ($siblingIds->isNotEmpty()) {
                    $siblingKas = RiwayatKas::whereIn('iuran_payment_id', $siblingIds)->first();
                    if ($siblingKas) {
                        $siblingKas->update([
                            'amount' => max(0, (float) $siblingKas->amount - (float) $pembayaran->amount_paid),
                        ]);
                    }
                }
            }

            $pembayaran->delete();
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi pembayaran berhasil dihapus.',
            ]);
        }

        return redirect()->back()->with('success', 'Transaksi pembayaran berhasil dihapus.');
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
