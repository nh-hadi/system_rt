<?php

namespace App\Http\Controllers;

use App\Models\RiwayatKas;
use App\Models\KartuKeluarga;
use App\Models\Iuran;
use App\Models\PembayaranIuran;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class RiwayatKasController extends Controller
{
    /**
     * Ambil data profil RT dari app_settings
     */
    protected function getRtProfile()
    {
        if (Schema::hasTable('app_settings')) {
            return DB::table('app_settings')->first();
        }
        return null;
    }

    /**
     * Tampilkan buku kas & riwayat keuangan RT dengan filter periode (Harian, Bulanan, Tahunan)
     */
    public function index(Request $request)
    {
        $periodType = $request->query('period_type', 'all');
        $filterDate = $request->query('date', date('Y-m-d'));
        $filterMonth = (int) $request->query('month', date('n'));
        $filterYear = (int) $request->query('year', date('Y'));
        $type = $request->query('type');
        $search = $request->query('search');

        $kasQuery = RiwayatKas::with('creator');

        // Filter Periode Rekap
        if ($periodType === 'daily' && $filterDate) {
            $kasQuery->whereDate('transaction_date', $filterDate);
        } elseif ($periodType === 'monthly') {
            $kasQuery->whereYear('transaction_date', $filterYear)
                     ->whereMonth('transaction_date', $filterMonth);
        } elseif ($periodType === 'yearly') {
            $kasQuery->whereYear('transaction_date', $filterYear);
        }

        if ($type && in_array($type, ['Pemasukan', 'Pengeluaran'])) {
            $kasQuery->where('type', $type);
        }

        if ($search) {
            $kasQuery->where(function ($query) use ($search) {
                $query->where('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $kasList = $kasQuery->latest('transaction_date')->latest('id')->get();

        // Statistik Filter Periode
        $statsQuery = RiwayatKas::query();
        if ($periodType === 'daily' && $filterDate) {
            $statsQuery->whereDate('transaction_date', $filterDate);
        } elseif ($periodType === 'monthly') {
            $statsQuery->whereYear('transaction_date', $filterYear)
                       ->whereMonth('transaction_date', $filterMonth);
        } elseif ($periodType === 'yearly') {
            $statsQuery->whereYear('transaction_date', $filterYear);
        }

        $filteredPemasukan = (clone $statsQuery)->where('type', 'Pemasukan')->sum('amount');
        $filteredPengeluaran = (clone $statsQuery)->where('type', 'Pengeluaran')->sum('amount');
        $filteredSaldo = $filteredPemasukan - $filteredPengeluaran;

        // Statistik Global Seluruh Kas RT
        $totalPemasukan = RiwayatKas::where('type', 'Pemasukan')->sum('amount');
        $totalPengeluaran = RiwayatKas::where('type', 'Pengeluaran')->sum('amount');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        // Pilihan Tahun dari Database
        $availableYears = RiwayatKas::selectRaw('YEAR(transaction_date) as yr')
            ->whereNotNull('transaction_date')
            ->distinct()
            ->orderBy('yr', 'desc')
            ->pluck('yr')
            ->toArray();

        $currentYear = (int) date('Y');
        if (!in_array($currentYear, $availableYears)) {
            array_unshift($availableYears, $currentYear);
        }

        $allIurans = Iuran::orderBy('created_at', 'desc')->get();

        return view('riwayat-kas.index', compact(
            'kasList',
            'periodType',
            'filterDate',
            'filterMonth',
            'filterYear',
            'availableYears',
            'allIurans',
            'filteredPemasukan',
            'filteredPengeluaran',
            'filteredSaldo',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'type',
            'search'
        ));
    }

    /**
     * Cetak Laporan PDF Riwayat Mutasi Kas RT (Filter Harian / Bulanan / Tahunan / Semua)
     */
    public function cetakPdf(Request $request)
    {
        $periodType = $request->query('period_type', 'all');
        $filterDate = $request->query('date', date('Y-m-d'));
        $filterMonth = (int) $request->query('month', date('n'));
        $filterYear = (int) $request->query('year', date('Y'));
        $type = $request->query('type');
        $search = $request->query('search');

        $kasQuery = RiwayatKas::with(['creator', 'pembayaranIuran.iuran']);

        $periodeLabel = 'Semua Transaksi (Keseluruhan)';
        $saldoAwal = 0;

        if ($periodType === 'daily' && $filterDate) {
            $kasQuery->whereDate('transaction_date', $filterDate);
            $periodeLabel = 'Harian (' . Carbon::parse($filterDate)->translatedFormat('d F Y') . ')';

            $startOfPeriod = Carbon::parse($filterDate)->startOfDay();
            $pemasukanLalu = RiwayatKas::where('type', 'Pemasukan')->where('transaction_date', '<', $startOfPeriod)->sum('amount');
            $pengeluaranLalu = RiwayatKas::where('type', 'Pengeluaran')->where('transaction_date', '<', $startOfPeriod)->sum('amount');
            $saldoAwal = $pemasukanLalu - $pengeluaranLalu;
        } elseif ($periodType === 'monthly') {
            $kasQuery->whereYear('transaction_date', $filterYear)
                     ->whereMonth('transaction_date', $filterMonth);
            $namaBulan = Carbon::create($filterYear, $filterMonth, 1)->translatedFormat('F Y');
            $periodeLabel = 'Bulan ' . $namaBulan;

            $startOfPeriod = Carbon::create($filterYear, $filterMonth, 1)->startOfMonth();
            $pemasukanLalu = RiwayatKas::where('type', 'Pemasukan')->where('transaction_date', '<', $startOfPeriod)->sum('amount');
            $pengeluaranLalu = RiwayatKas::where('type', 'Pengeluaran')->where('transaction_date', '<', $startOfPeriod)->sum('amount');
            $saldoAwal = $pemasukanLalu - $pengeluaranLalu;
        } elseif ($periodType === 'yearly') {
            $kasQuery->whereYear('transaction_date', $filterYear);
            $periodeLabel = 'Tahun Anggaran ' . $filterYear;

            $startOfPeriod = Carbon::create($filterYear, 1, 1)->startOfYear();
            $pemasukanLalu = RiwayatKas::where('type', 'Pemasukan')->where('transaction_date', '<', $startOfPeriod)->sum('amount');
            $pengeluaranLalu = RiwayatKas::where('type', 'Pengeluaran')->where('transaction_date', '<', $startOfPeriod)->sum('amount');
            $saldoAwal = $pemasukanLalu - $pengeluaranLalu;
        }

        if ($type && in_array($type, ['Pemasukan', 'Pengeluaran'])) {
            $kasQuery->where('type', $type);
        }

        if ($search) {
            $kasQuery->where(function ($query) use ($search) {
                $query->where('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Urutkan kronologis agar alur kas terlihat runut
        $kasList = $kasQuery->orderBy('transaction_date', 'asc')->orderBy('id', 'asc')->get();

        $totalPemasukan = $kasList->where('type', 'Pemasukan')->sum('amount');
        $totalPengeluaran = $kasList->where('type', 'Pengeluaran')->sum('amount');
        $saldoPeriode = $totalPemasukan - $totalPengeluaran;

        $globalPemasukan = RiwayatKas::where('type', 'Pemasukan')->sum('amount');
        $globalPengeluaran = RiwayatKas::where('type', 'Pengeluaran')->sum('amount');
        $globalSaldo = $globalPemasukan - $globalPengeluaran;

        $rtProfile = $this->getRtProfile();

        return view('riwayat-kas.print-pdf', compact(
            'kasList',
            'periodType',
            'filterDate',
            'filterMonth',
            'filterYear',
            'periodeLabel',
            'saldoAwal',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoPeriode',
            'globalSaldo',
            'rtProfile',
            'type',
            'search'
        ));
    }

    /**
     * Cetak Laporan PDF Rekapitulasi Pendapatan Kas RT (Per Bulan & Per Tahun)
     */
    public function cetakPendapatanPdf(Request $request)
    {
        $mode = $request->query('mode', 'monthly'); // 'monthly' atau 'yearly'
        $month = (int) $request->query('month', date('n'));
        $year = (int) $request->query('year', date('Y'));

        // HANYA MENGAMBIL PEMBAYARAN IURAN TERVERIFIKASI (Lunas & Cicilan) DARI PROGRAM TERDAFTAR
        $pembayaranQuery = PembayaranIuran::with(['kartuKeluarga.kepalaKeluarga', 'kartuKeluarga.wargas', 'iuran'])
            ->whereIn('status', ['Lunas', 'Cicilan'])
            ->whereNotNull('iuran_id');

        if ($mode === 'yearly') {
            $pembayaranQuery->where(function($q) use ($year) {
                $q->whereYear('payment_date', $year)
                  ->orWhere('period_month', 'like', "%$year%");
            });
            $namaBulan = "TAHUN $year";
            $periodeLabel = "PERIODE TAHUN $year";
        } else {
            $pembayaranQuery->where(function($q) use ($year, $month) {
                $q->whereYear('payment_date', $year)->whereMonth('payment_date', $month);
            });
            $namaBulan = Carbon::create($year, $month, 1)->translatedFormat('F');
            $periodeLabel = "PERIODE BULAN " . strtoupper($namaBulan) . " $year";
        }

        $pembayaranList = $pembayaranQuery->orderBy('payment_date', 'asc')->orderBy('id', 'asc')->get();
        $totalPendapatan = $pembayaranList->sum('amount_paid');

        $rtProfile = $this->getRtProfile();

        return view('riwayat-kas.print-pendapatan', compact(
            'pembayaranList',
            'mode',
            'month',
            'year',
            'namaBulan',
            'periodeLabel',
            'totalPendapatan',
            'rtProfile'
        ));
    }


    /**
     * Cetak Laporan PDF Rekapitulasi Status Partisipasi Warga (Sudah Bayar & Belum Bayar TANPA NOMINAL)
     */
    public function cetakStatusWargaPdf(Request $request)
    {
        $iuranId = $request->query('iuran_id', 'all');
        $filterStatus = $request->query('status', 'all'); // 'all', 'lunas', 'belum'
        $statusEkonomi = $request->query('status_ekonomi', 'all'); // 'all', 'Regular', 'Non Reguler'
        $rawYear = (int) $request->query('year', date('Y'));
        $selectedYear = ($rawYear >= 2020 && $rawYear <= 2099) ? $rawYear : (int) date('Y');

        $allIurans = Iuran::orderBy('created_at', 'desc')->get();
        $isAllPrograms = ($iuranId === 'all' || empty($iuranId) || !$allIurans->contains('id', $iuranId));
        $selectedIurans = $isAllPrograms ? $allIurans : $allIurans->where('id', $iuranId);
        $activeIuran = $isAllPrograms ? null : $allIurans->firstWhere('id', $iuranId);

        // Ambil seluruh Kartu Keluarga beserta anggota dan kepala keluarga
        $kartuKeluargas = KartuKeluarga::with(['wargas', 'kepalaKeluarga'])
            ->when($statusEkonomi && $statusEkonomi !== 'all', function ($q) use ($statusEkonomi) {
                $q->where('status_ekonomi', $statusEkonomi);
            })
            ->orderBy('house_number', 'asc')
            ->get();

        $totalKk = $kartuKeluargas->count();
        $programsData = [];

        foreach ($selectedIurans as $iuran) {
            $pembayarans = PembayaranIuran::where('iuran_id', $iuran->id)->get()->keyBy('kartu_keluarga_id');
            $wargaStatusList = [];
            $countSudahBayar = 0;
            $countBelumBayar = 0;

            foreach ($kartuKeluargas as $kk) {
                $pem = $pembayarans->get($kk->id);
                $isLunas = $pem && $pem->status === 'Lunas';

                if ($isLunas) {
                    $countSudahBayar++;
                } else {
                    $countBelumBayar++;
                }

                if ($filterStatus === 'lunas' && !$isLunas) continue;
                if ($filterStatus === 'belum' && $isLunas) continue;

                $namaKepala = $kk->kepalaKeluarga?->name ?? ($kk->wargas->first()?->name ?? 'Warga');
                $nik = $kk->kepalaKeluarga?->nik ?? ($kk->wargas->first()?->nik ?? '-');

                $wargaStatusList[] = [
                    'kk' => $kk,
                    'nama' => $namaKepala,
                    'nik' => $nik,
                    'house_number' => $kk->house_number ?? '-',
                    'address' => $kk->address ?? 'Cluster Orchid E',
                    'residence_status' => $kk->residence_status ?? 'Tetap',
                    'status_ekonomi' => $kk->status_ekonomi ?? 'Regular',
                    'is_lunas' => $isLunas,
                    'payment_date' => ($isLunas && $pem->payment_date) ? Carbon::parse($pem->payment_date)->translatedFormat('d F Y') : null,
                    'payment_method' => $isLunas ? $pem->payment_method : null,
                ];
            }

            $persentasePartisipasi = $totalKk > 0 ? round(($countSudahBayar / $totalKk) * 100, 1) : 0;

            $programsData[] = [
                'iuran' => $iuran,
                'totalKk' => $totalKk,
                'countSudahBayar' => $countSudahBayar,
                'countBelumBayar' => $countBelumBayar,
                'persentasePartisipasi' => $persentasePartisipasi,
                'wargaStatusList' => $wargaStatusList,
            ];
        }

        $rtProfile = $this->getRtProfile();

        $availableYears = collect([(int) date('Y'), $selectedYear])
            ->merge(
                Iuran::pluck('title')->map(function ($t) {
                    return preg_match('/\b(20\d{2})\b/', (string) $t, $m) ? (int) $m[1] : null;
                })->filter()
            )
            ->merge(
                PembayaranIuran::selectRaw('YEAR(COALESCE(payment_date, created_at)) as yr')
                    ->distinct()
                    ->pluck('yr')
                    ->map(fn($y) => (int) $y)
                    ->filter(fn($y) => $y >= 2020 && $y <= 2099)
            )
            ->unique()
            ->sortDesc()
            ->values();

        return view('riwayat-kas.print-status-warga', compact(
            'programsData',
            'isAllPrograms',
            'activeIuran',
            'allIurans',
            'totalKk',
            'iuranId',
            'filterStatus',
            'statusEkonomi',
            'selectedYear',
            'availableYears',
            'rtProfile'
        ));
    }

    /**
     * Cetak Bukti Kas Keluar (BKK / Voucher Pengeluaran Kas RT)
     */
    public function cetakBkk($id)
    {
        $kas = RiwayatKas::with(['creator', 'pembayaranIuran.kartuKeluarga.kepalaKeluarga'])->findOrFail($id);
        $rtProfile = $this->getRtProfile();

        return view('riwayat-kas.print-bkk', compact('kas', 'rtProfile'));
    }

    /**
     * Simpan transaksi kas manual (Pemasukan / Pengeluaran)
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:Pemasukan,Pengeluaran',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string',
            'proof_file' => 'nullable|image|max:2048',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof_file')) {
            $proofPath = $request->file('proof_file')->store('kas-proofs', 'public');
        }

        RiwayatKas::create([
            'type' => $request->type,
            'category' => $request->category,
            'amount' => $request->amount,
            'transaction_date' => $request->transaction_date,
            'description' => $request->description,
            'proof_file' => $proofPath,
            'created_by' => auth()->id() ?? 1,
        ]);

        return redirect()->route('riwayat-kas.index')->with('success', 'Transaksi kas berhasil dicatat.');
    }

    /**
     * Perbarui catatan transaksi kas (melindungi integritas transaksi dari Iuran Warga)
     */
    public function update(Request $request, $id)
    {
        $kas = RiwayatKas::findOrFail($id);
        $isIuranLinked = !empty($kas->iuran_payment_id) || strtolower(trim((string) $kas->category)) === 'iuran warga';

        if ($isIuranLinked) {
            $request->validate([
                'transaction_date' => 'required|date',
                'description' => 'nullable|string',
                'proof_file' => 'nullable|image|max:2048',
            ]);

            if ($request->hasFile('proof_file')) {
                $kas->proof_file = $request->file('proof_file')->store('kas-proofs', 'public');
            }

            $oldDate = $kas->transaction_date?->format('Y-m-d');
            $newDate = $request->transaction_date;

            DB::transaction(function () use ($kas, $request, $oldDate, $newDate) {
                // Pastikan Pemasukan Iuran Warga tetap tercatat sebagai Pemasukan dan nominal tidak diubah sepihak
                $kas->update([
                    'type' => 'Pemasukan',
                    'category' => 'Iuran Warga',
                    'transaction_date' => $newDate,
                    'description' => $request->description ?? $kas->description,
                    'proof_file' => $kas->proof_file,
                ]);

                // Sinkronkan tanggal bayar ke pembayaran_iurans terkait jika tanggal berubah
                if ($kas->iuran_payment_id && $oldDate !== $newDate) {
                    $pembayaran = PembayaranIuran::find($kas->iuran_payment_id);
                    if ($pembayaran) {
                        $siblings = PembayaranIuran::where('iuran_id', $pembayaran->iuran_id)
                            ->where('kartu_keluarga_id', $pembayaran->kartu_keluarga_id)
                            ->where('payment_date', $pembayaran->payment_date)
                            ->where('payment_method', $pembayaran->payment_method)
                            ->whereIn('status', ['Lunas', 'Cicilan'])
                            ->get()
                            ->filter(fn($row) => $row->id === $pembayaran->id || abs(($row->created_at?->timestamp ?? 0) - ($pembayaran->created_at?->timestamp ?? 0)) <= 10);

                        foreach ($siblings as $item) {
                            $item->update(['payment_date' => $newDate]);
                        }
                    }
                }
            });

            return redirect()->route('riwayat-kas.index')->with('success', 'Tanggal/keterangan transaksi Iuran Warga berhasil diperbarui dan tetap terkunci sebagai Pemasukan.');
        }

        $request->validate([
            'type' => 'required|in:Pemasukan,Pengeluaran',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string',
            'proof_file' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('proof_file')) {
            $kas->proof_file = $request->file('proof_file')->store('kas-proofs', 'public');
        }

        $kas->update([
            'type' => $request->type,
            'category' => $request->category,
            'amount' => $request->amount,
            'transaction_date' => $request->transaction_date,
            'description' => $request->description,
            'proof_file' => $kas->proof_file,
        ]);

        return redirect()->route('riwayat-kas.index')->with('success', 'Transaksi kas berhasil diperbarui.');
    }

    /**
     * Hapus transaksi kas manual (transaksi dari Iuran Warga dikunci & tidak boleh dihapus demi audit kas)
     */
    public function destroy($id)
    {
        $kas = RiwayatKas::findOrFail($id);
        $isIuranLinked = !empty($kas->iuran_payment_id) || strtolower(trim((string) $kas->category)) === 'iuran warga';

        if ($isIuranLinked) {
            return redirect()->route('riwayat-kas.index')
                ->with('error', 'Transaksi pemasukan dari Iuran Warga tidak boleh dihapus demi keutuhan audit keuangan & kuitansi warga.');
        }

        $kas->delete();

        return redirect()->route('riwayat-kas.index')->with('success', 'Catatan transaksi kas manual berhasil dihapus.');
    }
}
