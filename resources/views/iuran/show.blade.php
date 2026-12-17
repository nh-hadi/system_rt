<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pembayaran & Konfirmasi Struk - Sistem RT</title>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    <style>
        .table-scroll-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            width: 100%;
            max-width: 100%;
        }
        .table-scroll-container::-webkit-scrollbar {
            height: 6px;
        }
        .table-scroll-container::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        .table-scroll-container::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }
        .table-scroll-container::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
        .table-iuran-matrix {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            min-width: 960px;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 11px;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
        }
        .table-iuran-matrix.single-month {
            min-width: 0;
        }
        .table-iuran-matrix thead th {
            background-color: #0b63d6 !important;
            color: #ffffff !important;
            padding: 7px 3px;
            font-weight: 800;
            text-align: center;
            border-bottom: 2px solid #094eb0;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            white-space: nowrap;
            font-size: 10.5px;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }
        .table-iuran-matrix thead th:last-child {
            border-right: none;
        }
        .table-iuran-matrix tbody td {
            padding: 6px 3px;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            vertical-align: middle;
            text-align: center;
            color: #1e293b;
            font-size: 10.5px;
            white-space: nowrap;
            background-color: #ffffff;
            transition: background-color 0.15s ease;
        }
        .table-iuran-matrix tbody tr:hover td {
            background-color: #f8fafc !important;
        }
        .table-iuran-matrix tbody tr.baris-belum td {
            background-color: #fee2e2 !important;
            border-bottom: 1px solid #fecaca;
            border-right: 1px solid #fecaca;
        }
        .table-iuran-matrix tbody tr.baris-belum:hover td {
            background-color: #fecdd3 !important;
        }
        .table-iuran-matrix tbody tr:last-child td {
            border-bottom: none;
        }
        .table-iuran-matrix tbody td:last-child {
            border-right: none;
        }
        .table-iuran-matrix tbody td.rata-kiri {
            text-align: left !important;
            padding-left: 8px !important;
            padding-right: 4px !important;
            font-size: 11px !important;
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">
    <div class="wrapper w-full min-w-0 max-w-full">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full flex-1 flex flex-col min-w-0 max-w-full overflow-x-hidden">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area (Full Width) -->
            <main class="content-area p-3 sm:p-5 w-full min-w-0 max-w-full overflow-x-hidden">
                <div class="w-full min-w-0 max-w-full pb-28 sm:pb-12">
                    
                    <!-- Header Banner (Solid Royal Blue - No Gradient) -->
                    <div class="bg-[#0b63d6] rounded-lg p-3 sm:p-5 text-white shadow-sm mb-3 sm:mb-5 flex flex-col md:flex-row md:items-center justify-between gap-2.5 sm:gap-3.5 border border-[#0954b7]">
                        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                            <a href="{{ route('iuran.index') }}" class="w-8 h-8 sm:w-9 sm:h-9 bg-white/15 hover:bg-white/25 rounded-md flex items-center justify-center text-white transition-all border border-white/25 shrink-0" title="Kembali ke Daftar Iuran">
                                <i class="fas fa-arrow-left text-xs"></i>
                            </a>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-0.5 sm:mb-1">
                                    <span class="px-1.5 sm:px-2 py-0.5 bg-white/20 text-white border border-white/30 rounded text-[8.5px] sm:text-[9.5px] font-bold uppercase tracking-wider">
                                        VERIFIKASI BAYAR WARGA
                                    </span>
                                    <span class="text-[10px] sm:text-xs text-blue-100 font-semibold">&bull; Periode {{ $iuran->type == 'Insidental' ? 'Sekali Bayar' : $iuran->type }}</span>
                                </div>
                                <h1 class="text-sm sm:text-2xl font-black text-white uppercase tracking-tight truncate">{{ $iuran->title }}</h1>
                                <p class="text-[10.5px] sm:text-xs text-blue-100 font-medium mt-0.5">Nominal Tarif: Rp {{ number_format($iuran->amount, 0, ',', '.') }} per KK</p>
                            </div>
                        </div>

                        <form method="GET" action="{{ route('iuran.show', $iuran->id) }}" class="flex items-center gap-2 shrink-0">
                            @php
                                $bulanOptions = [
                                    'all' => 'Semua Bulan',
                                    '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April',
                                    '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus',
                                    '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                                ];
                                $curMonth = (string) ($selectedMonth ?? 'all');
                                $curYear = (int) ($selectedYear ?? date('Y'));
                            @endphp
                            <select name="month" onchange="this.form.submit()" class="w-full md:w-auto px-2.5 py-1 sm:py-1.5 bg-white/15 hover:bg-white/25 text-white rounded-md text-[11px] sm:text-xs font-bold border border-white/25 focus:outline-none cursor-pointer [&>option]:text-slate-800">
                                @foreach($bulanOptions as $mVal => $mLabel)
                                    <option value="{{ $mVal }}" {{ $curMonth === (string) $mVal ? 'selected' : '' }}>{{ $mLabel }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    @if($countPending > 0)
                        <!-- Pending Transfer Verification Banner Alert -->
                        <div class="bg-blue-600 rounded-lg p-2.5 sm:p-3.5 text-white shadow-sm mb-3 sm:mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-3 border border-blue-500">
                            <div class="flex items-center gap-2.5 sm:gap-3">
                                <div class="w-7 h-7 sm:w-9 sm:h-9 rounded-md bg-white/20 flex items-center justify-center font-bold text-xs sm:text-base text-amber-300 shrink-0">
                                    <i class="fas fa-receipt animate-bounce"></i>
                                </div>
                                <div>
                                    <h4 class="text-[11px] sm:text-xs font-black uppercase tracking-wider">{{ $countPending }} Bukti Transfer Menunggu Konfirmasi!</h4>
                                    <p class="hidden sm:block text-[11px] text-blue-100 font-medium">Warga telah mengunggah struk transfer bank/QRIS. Harap segera konfirmasi.</p>
                                </div>
                            </div>
                            <button onclick="filterStatus('pending')" class="w-full sm:w-auto px-3 py-1.5 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-md font-black text-[11px] sm:text-xs uppercase tracking-wider shadow-xs transition-all whitespace-nowrap cursor-pointer">
                                Tampilkan Bukti Transfer ({{ $countPending }})
                            </button>
                        </div>
                    @endif

                    <!-- Metric Summary Row (4 Compact Cards) -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3.5 mb-3 sm:mb-5">
                        <div class="bg-white rounded-lg p-2.5 sm:p-3.5 border border-slate-200 shadow-xs">
                            <div class="flex items-center justify-between mb-1 sm:mb-1.5">
                                <span class="text-[8.5px] sm:text-[9.5px] font-bold text-slate-400 uppercase tracking-wider">Nominal Tagihan</span>
                                <div class="w-5 h-5 sm:w-6 sm:h-6 rounded-md bg-blue-50 text-blue-600 flex items-center justify-center text-[10px] sm:text-[11px]">
                                    <i class="fas fa-tag"></i>
                                </div>
                            </div>
                            <h3 class="text-sm sm:text-lg font-black text-slate-800 font-mono">Rp {{ number_format($iuran->amount, 0, ',', '.') }}</h3>
                            <p class="text-[9px] sm:text-[10px] text-slate-400 font-semibold mt-0.5">Per Kartu Keluarga (KK)</p>
                        </div>

                        <div class="bg-white rounded-lg p-2.5 sm:p-3.5 border border-emerald-200 bg-emerald-50/20 shadow-xs">
                            <div class="flex items-center justify-between mb-1 sm:mb-1.5">
                                <span class="text-[8.5px] sm:text-[9.5px] font-bold text-emerald-600 uppercase tracking-wider">Total Terkumpul</span>
                                <div class="w-5 h-5 sm:w-6 sm:h-6 rounded-md bg-emerald-100 text-emerald-700 flex items-center justify-center text-[10px] sm:text-[11px]">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <h3 class="text-sm sm:text-lg font-black text-emerald-700 font-mono">Rp {{ number_format($totalTerkumpul, 0, ',', '.') }}</h3>
                            <div class="w-full bg-emerald-100 rounded-full h-1 mt-1.5 overflow-hidden">
                                <div class="bg-emerald-500 h-1 rounded-full transition-all duration-500" style="width: {{ $totalKk > 0 ? round(($countLunas / $totalKk) * 100) : 0 }}%"></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg p-2.5 sm:p-3.5 border border-blue-200 bg-blue-50/20 shadow-xs">
                            <div class="flex items-center justify-between mb-1 sm:mb-1.5">
                                <span class="text-[8.5px] sm:text-[9.5px] font-bold text-blue-600 uppercase tracking-wider">Menunggu Konfirmasi</span>
                                <div class="w-5 h-5 sm:w-6 sm:h-6 rounded-md bg-blue-100 text-blue-700 flex items-center justify-center text-[10px] sm:text-[11px]">
                                    <i class="fas fa-file-invoice"></i>
                                </div>
                            </div>
                            <h3 class="text-sm sm:text-lg font-black text-blue-700 font-mono">{{ $countPending }} Struk</h3>
                            <p class="text-[9px] sm:text-[10px] text-blue-600 font-bold mt-0.5">Perlu Dikonfirmasi Pengurus</p>
                        </div>

                        <div class="bg-white rounded-lg p-2.5 sm:p-3.5 border border-amber-200 bg-amber-50/20 shadow-xs">
                            <div class="flex items-center justify-between mb-1 sm:mb-1.5">
                                <span class="text-[8.5px] sm:text-[9.5px] font-bold text-amber-600 uppercase tracking-wider">Belum Pelunasan</span>
                                <div class="w-5 h-5 sm:w-6 sm:h-6 rounded-md bg-amber-100 text-amber-700 flex items-center justify-center text-[10px] sm:text-[11px]">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                            <h3 class="text-sm sm:text-lg font-black text-amber-700 font-mono">{{ $countBelum }} KK</h3>
                            <p class="text-[9px] sm:text-[10px] text-amber-600 font-bold mt-0.5">Belum Bayar & Kirim Struk</p>
                        </div>
                    </div>

                    <!-- Search & Filter Controls -->
                    <div class="bg-white rounded-lg p-3 border border-slate-200 shadow-xs mb-5 flex flex-col md:flex-row items-center justify-between gap-3">
                        
                        <!-- Filter Tabs -->
                        <div class="flex h-8 p-0.5 bg-slate-100 rounded-md items-center w-full md:w-auto overflow-x-auto gap-1">
                            <button onclick="filterStatus('all', this)" id="btn-filter-all" class="filter-tab-btn px-2.5 h-full rounded text-[9.5px] font-black uppercase tracking-wider bg-white text-slate-800 shadow-2xs transition-all whitespace-nowrap cursor-pointer">
                                SEMUA ({{ $totalKk }})
                            </button>
                            <button onclick="filterStatus('regular', this)" id="btn-filter-regular" class="filter-tab-btn px-2.5 h-full rounded text-[9.5px] font-black uppercase tracking-wider text-slate-700 hover:bg-white/60 transition-all whitespace-nowrap cursor-pointer">
                                <span class="text-indigo-600 font-bold">●</span> REGULAR ({{ $kartuKeluargas->where('status_ekonomi', '!=', 'Non Reguler')->count() }})
                            </button>
                            <button onclick="filterStatus('non reguler', this)" id="btn-filter-non-reguler" class="filter-tab-btn px-2.5 h-full rounded text-[9.5px] font-black uppercase tracking-wider text-rose-600 hover:bg-white/60 transition-all whitespace-nowrap cursor-pointer">
                                <span class="text-rose-500 font-bold">●</span> NON REGULER ({{ $kartuKeluargas->where('status_ekonomi', 'Non Reguler')->count() }})
                            </button>
                            <button onclick="filterStatus('lunas', this)" id="btn-filter-lunas" class="filter-tab-btn px-2.5 h-full rounded text-[9.5px] font-black uppercase tracking-wider text-emerald-700 hover:bg-white/60 transition-all whitespace-nowrap cursor-pointer">
                                LUNAS ({{ $countLunas }})
                            </button>
                            <button onclick="filterStatus('belum', this)" id="btn-filter-belum" class="filter-tab-btn px-2.5 h-full rounded text-[9.5px] font-black uppercase tracking-wider text-amber-700 hover:bg-white/60 transition-all whitespace-nowrap cursor-pointer">
                                BELUM ({{ $countBelum }})
                            </button>
                            <button onclick="filterStatus('pending', this)" id="btn-filter-pending" class="filter-tab-btn px-2.5 h-full rounded text-[9.5px] font-black uppercase tracking-wider text-blue-700 hover:bg-white/60 transition-all whitespace-nowrap flex items-center gap-1.5 cursor-pointer">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                                VERIFIKASI ({{ $countPending }})
                            </button>
                        </div>

                        <!-- Search Input -->
                        <div class="relative w-full md:w-64">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                <i class="fas fa-search text-slate-400 text-xs"></i>
                            </div>
                            <input type="text" id="search-warga" onkeyup="searchWargaTable()" placeholder="Cari nama Kepala Keluarga / NIK..." class="w-full pl-8 pr-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-md text-xs font-bold outline-none focus:border-blue-600 focus:bg-white transition-all">
                        </div>
                    </div>

                    <!-- CITIZENS PAYMENT TABLE WITH PROOF CONFIRMATION -->
                    <div class="bg-white rounded-lg border border-slate-200 shadow-xs w-full min-w-0 max-w-full overflow-hidden">
                        @php
                            $currYear = (int) ($selectedYear ?? date('Y'));
                            $yy = substr((string) $currYear, -2);
                            $curMonthFilter = (string) ($selectedMonth ?? 'all');
                            $visibleMonths = $curMonthFilter !== 'all' ? [(int) $curMonthFilter] : range(1, 12);

                            // Ambil seluruh data pembayaran iuran status Lunas & Cicilan untuk program & tahun terpilih
                            $allPembayaranMatrix = \App\Models\PembayaranIuran::where('iuran_id', $iuran->id)
                                ->whereIn('status', ['Lunas', 'Cicilan'])
                                ->where(function($q) use ($currYear) {
                                    $q->whereYear('payment_date', $currYear)
                                      ->orWhere('period_month', 'like', "%$currYear%");
                                })
                                ->get();

                            $namaBulanList = [
                                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
                            ];

                            $namaBulanFull = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ];

                            $namaBulanEn = [
                                1 => 'january', 2 => 'february', 3 => 'march', 4 => 'april',
                                5 => 'may', 6 => 'june', 7 => 'july', 8 => 'august',
                                9 => 'september', 10 => 'october', 11 => 'november', 12 => 'december'
                            ];

                            $colorClasses = ['bg-kuning', 'bg-cyan', 'bg-sky', 'bg-amber', 'bg-orange', 'bg-lavender', 'bg-pink'];
                            $matrixNo = 1;
                        @endphp

                        <div class="px-3 sm:px-4 py-3 bg-slate-50/80 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                            <div class="min-w-0">
                                <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                    <i class="fas fa-users text-[#0b63d6]"></i> Rincian Status Pembayaran per Warga
                                </h3>
                                <p class="text-[11px] text-slate-500 font-semibold mt-0.5">
                                    @if($curMonthFilter !== 'all')
                                        Rekap setoran Bulan {{ $namaBulanFull[(int) $curMonthFilter] }} {{ $currYear }}
                                    @else
                                        Tampilan kalender setoran IPL 12 Bulan (Tahun {{ $currYear }})
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap shrink-0">
                                <button type="button" onclick="bukaModalCatatGlobal()" class="px-2.5 sm:px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-[11px] sm:text-xs font-bold transition-all shadow-xs inline-flex items-center gap-1.5 active:scale-95 cursor-pointer whitespace-nowrap">
                                    <i class="fas fa-plus-circle text-xs"></i> Catat Pembayaran
                                </button>
                                <button type="button" onclick="bukaModalRekapStatusWarga()" class="px-2.5 sm:px-3 py-1.5 bg-[#0b63d6] hover:bg-blue-700 text-white rounded-md text-[11px] sm:text-xs font-bold transition-all shadow-xs inline-flex items-center gap-1.5 active:scale-95 cursor-pointer whitespace-nowrap" title="Pilih tahun dan cetak rekapitulasi data IPL seluruh warga">
                                    <i class="fas fa-file-invoice text-xs"></i> Rekap Status Warga
                                </button>
                            </div>
                        </div>

                        <div class="table-scroll-container overflow-x-auto w-full max-w-full pb-2">
                            <table class="table-iuran-matrix {{ $curMonthFilter !== 'all' ? 'single-month' : '' }}" id="table-warga-iuran">
                                <thead>
                                    <tr>
                                        <th style="width: 28px;">No.</th>
                                        <th style="width: 42px;">Blok</th>
                                        <th style="width: 36px;">N.R</th>
                                        <th class="rata-kiri" style="min-width: {{ $curMonthFilter !== 'all' ? '110px' : '140px' }};">Nama</th>
                                        @foreach($visibleMonths as $m)
                                            <th style="min-width: 58px;">{{ $namaBulanList[$m] }}-{{ $yy }}</th>
                                        @endforeach
                                        <th style="width: 80px;">Ket</th>
                                        <th style="min-width: {{ $curMonthFilter !== 'all' ? '110px' : '140px' }};">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="font-medium text-slate-700">
                                    @forelse($kartuKeluargas as $kk)
                                        @php
                                            $blok = $kk->parsed_blok;
                                            $nr = $kk->parsed_nomor_rumah;
                                            $namaKepala = $kk->kepalaKeluarga?->name ?? ($kk->wargas->first()?->name ?? 'Warga');

                                            // Pembayaran KK ini di tahun berjalan
                                            $kkPem = $allPembayaranMatrix->where('kartu_keluarga_id', $kk->id);

                                            // Status pembayaran program spesifik saat ini
                                            $currentProgPem = $pembayarans->get($kk->id);
                                            $currentProgStatus = $currentProgPem ? $currentProgPem->status : 'Belum Lunas';

                                            $rowColor = $colorClasses[($matrixNo - 1) % count($colorClasses)];

                                            $monthsPaidCount = 0;
                                            $monthsCicilanCount = 0;
                                            $monthCells = [];
                                            foreach ($visibleMonths as $m) {
                                                $mInfo = $kkMonthSummary[$kk->id][$m] ?? [
                                                    'paid' => 0.0,
                                                    'remaining' => (float) $iuran->amount,
                                                    'status' => 'Tunggak',
                                                    'latest_payment_date' => null,
                                                    'latest_payment_id' => null,
                                                ];
                                                $mStatus = $mInfo['status'] ?? 'Tunggak';
                                                if ($mStatus === 'Lunas') {
                                                    $monthsPaidCount++;
                                                    $pDate = !empty($mInfo['latest_payment_date'])
                                                        ? \Carbon\Carbon::parse($mInfo['latest_payment_date'])->translatedFormat('j-M-y')
                                                        : 'lunas';
                                                    $monthCells[$m] = [
                                                        'status' => 'Lunas',
                                                        'label' => strtolower($pDate),
                                                        'paid' => $mInfo['paid'],
                                                        'remaining' => 0,
                                                    ];
                                                } elseif ($mStatus === 'Cicilan') {
                                                    $monthsCicilanCount++;
                                                    $paidK = round($mInfo['paid'] / 1000);
                                                    $monthCells[$m] = [
                                                        'status' => 'Cicilan',
                                                        'label' => 'Rp ' . number_format($paidK, 0, ',', '.') . 'rb',
                                                        'paid' => $mInfo['paid'],
                                                        'remaining' => $mInfo['remaining'],
                                                    ];
                                                } elseif ($mStatus === 'Belum Wajib') {
                                                    $monthCells[$m] = ['status' => 'Belum Wajib', 'label' => null, 'paid' => 0, 'remaining' => 0];
                                                } else {
                                                    $monthCells[$m] = ['status' => 'Tunggak', 'label' => null, 'paid' => 0, 'remaining' => (float) $iuran->amount];
                                                }
                                            }

                                            $isZeroPaid = ($monthsPaidCount === 0 && $monthsCicilanCount === 0);
                                            $billableMonths = collect($monthCells)->whereIn('status', ['Lunas', 'Cicilan', 'Tunggak'])->count();
                                            // Warga yang belum wajib iuran di tahun ini tidak dianggap menunggak
                                            $isZeroPaid = $isZeroPaid && $billableMonths > 0;
                                            $isFullPaid = ($curMonthFilter !== 'all')
                                                ? ($monthsPaidCount >= 1)
                                                : ($billableMonths > 0 && $monthsPaidCount === $billableMonths);

                                            $filterData = match($currentProgStatus) {
                                                'Pending' => 'pending',
                                                default => ($isZeroPaid ? 'belum' : 'lunas'),
                                            };
                                        @endphp
                                        <tr class="warga-row {{ $isZeroPaid ? 'baris-belum' : '' }}" data-status="{{ $filterData }}" data-ekonomi="{{ strtolower($kk->status_ekonomi ?? 'regular') }}" data-search="{{ strtolower($namaKepala . ' ' . ($kk->kepalaKeluarga?->nik ?? '') . ' ' . $blok . ' ' . $nr . ' ' . ($kk->address ?? '') . ' ' . ($kk->status_ekonomi ?? 'regular')) }}">
                                            <td class="font-extrabold {{ $isZeroPaid ? 'text-rose-600' : 'text-slate-400' }} text-xs">{{ $matrixNo++ }}</td>
                                            <td>
                                                <span class="px-1.5 py-0.5 {{ $isZeroPaid ? 'bg-rose-100 text-rose-800 border-rose-200' : 'bg-indigo-50 text-indigo-700 border-indigo-100' }} font-extrabold text-[10.5px] rounded border">
                                                    {{ $blok }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="font-mono font-bold {{ $isZeroPaid ? 'text-rose-900' : 'text-slate-700' }} text-xs">{{ $nr }}</span>
                                            </td>

                                            <td class="rata-kiri">
                                                <div class="flex items-center gap-1.5">
                                                    @if($isZeroPaid)
                                                        <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0" title="Belum pernah bayar di tahun ini"></span>
                                                        <span class="font-extrabold text-rose-950 text-xs tracking-tight truncate max-w-[130px] sm:max-w-none">{{ $namaKepala }}</span>
                                                    @else
                                                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0" title="Sudah ada setoran tercatat"></span>
                                                        <span class="font-extrabold text-slate-800 text-xs tracking-tight truncate max-w-[130px] sm:max-w-none">{{ $namaKepala }}</span>
                                                    @endif
                                                </div>
                                                <span class="text-[9px] font-bold text-slate-400 block mt-0.5">
                                                    Mulai: {{ $kk->billing_start_label ? 'Tagihan ' . $kk->billing_start_label : 'Awal program' }}
                                                </span>
                                            </td>

                                            @foreach($visibleMonths as $m)
                                                @php $cell = $monthCells[$m] ?? ['status' => 'Tunggak', 'label' => null]; @endphp
                                                @if($cell['status'] === 'Lunas')
                                                    <td class="p-0.5">
                                                        <span class="inline-flex items-center gap-0.5 px-1 py-0.5 rounded font-extrabold text-[9.5px] bg-emerald-50 text-emerald-700 border border-emerald-200/80 shadow-2xs whitespace-nowrap">
                                                            <i class="fas fa-check text-[7px] text-emerald-500"></i>{{ $cell['label'] }}
                                                        </span>
                                                    </td>
                                                @elseif($cell['status'] === 'Cicilan')
                                                    <td class="p-0.5">
                                                        <span class="inline-flex items-center gap-0.5 px-1 py-0.5 rounded font-extrabold text-[9px] bg-amber-50 text-amber-800 border border-amber-300 shadow-2xs whitespace-nowrap" title="Terbayar Rp {{ number_format($cell['paid'], 0, ',', '.') }} • Sisa Rp {{ number_format($cell['remaining'], 0, ',', '.') }}">
                                                            <i class="fas fa-clock text-[7px] text-amber-500"></i>{{ $cell['label'] }}
                                                        </span>
                                                    </td>
                                                @elseif($cell['status'] === 'Belum Wajib')
                                                    <td class="p-0.5 bg-slate-200/80" title="Belum wajib iuran pada periode ini">
                                                        <span class="inline-block px-1 py-0.5 rounded text-[8.5px] font-bold bg-slate-300/70 text-slate-600 whitespace-nowrap">Non-Wajib</span>
                                                    </td>
                                                @else
                                                    <td>
                                                        <span class="text-slate-200 font-bold text-xs">-</span>
                                                    </td>
                                                @endif
                                            @endforeach

                                            <td>
                                                @if($currentProgStatus === 'Pending')
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 shrink-0"></span> Menunggu
                                                    </span>
                                                @elseif($isZeroPaid)
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span> Belum Bayar
                                                    </span>
                                                @elseif($curMonthFilter !== 'all')
                                                    @if($monthsPaidCount >= 1)
                                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Lunas
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span> Cicilan
                                                        </span>
                                                    @endif
                                                @elseif($isFullPaid)
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Lunas 12 Bln
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span> {{ $monthsPaidCount }} Bln{{ $monthsCicilanCount > 0 ? ' +' . $monthsCicilanCount . 'c' : '' }}
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- Aksi Catat Bayar / Kuitansi & Detail -->
                                            <td class="px-1 py-1">
                                                <div class="flex items-center justify-center gap-1">
                                                    <!-- Tombol Lihat Riwayat -->
                                                    <button type="button" onclick="lihatRiwayatWarga({{ $kk->id }}, '{{ addslashes($namaKepala) }}', '{{ addslashes($blok . ' ' . $nr) }}', '{{ addslashes($kk->billing_start_label ? $kk->billing_start_label : 'Awal program') }}')" class="px-1.5 py-0.5 bg-slate-100 hover:bg-slate-200 active:scale-95 text-slate-700 rounded text-[9.5px] font-bold inline-flex items-center gap-0.5 border border-slate-200 shadow-2xs transition-all cursor-pointer whitespace-nowrap" title="Lihat riwayat iuran warga ini">
                                                        <i class="fas fa-eye text-[8px] text-[#0b63d6]"></i> Detail
                                                    </button>

                                                    @if($currentProgStatus === 'Pending')
                                                        @if($currentProgPem->proof_file)
                                                            <button type="button" onclick="viewProof('{{ asset('storage/' . $currentProgPem->proof_file) }}')" class="px-1.5 py-0.5 bg-indigo-50 hover:bg-indigo-100 active:scale-95 text-indigo-600 border border-indigo-200 rounded text-[9px] font-bold inline-flex items-center gap-0.5 cursor-pointer whitespace-nowrap" title="Lihat Struk">
                                                                <i class="fas fa-receipt text-[8px]"></i> Struk
                                                            </button>
                                                        @endif
                                                        <button type="button" onclick="openVerifikasiAlokasiModal({{ $currentProgPem->id }})" class="px-2 py-0.5 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white rounded text-[9.5px] font-bold inline-flex items-center gap-0.5 shadow-2xs transition-all cursor-pointer whitespace-nowrap" title="Konfirmasi & Petakan Bulan Pembayaran">
                                                            <i class="fas fa-check text-[8px]"></i> Verifikasi
                                                        </button>
                                                    @else
                                                        {{-- Tombol Kuitansi jika sudah ada setoran tercatat --}}
                                                        @if($currentProgStatus === 'Lunas' || $currentProgStatus === 'Cicilan' || $monthsPaidCount > 0 || $monthsCicilanCount > 0 || $kkPem->isNotEmpty())
                                                            <button type="button" onclick="bukaModalPilihKuitansi({{ $kk->id }}, '{{ addslashes($namaKepala) }}', '{{ addslashes($blok . ' ' . $nr) }}')" class="px-1.5 py-0.5 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white rounded text-[9.5px] font-bold inline-flex items-center gap-0.5 shadow-2xs transition-all cursor-pointer whitespace-nowrap" title="Pilih & Cetak Kuitansi Pembayaran">
                                                                <i class="fas fa-print text-[8px]"></i> Kuitansi
                                                            </button>
                                                        @endif

                                                        {{-- Tombol Catat Bayar (tetap tampil selama belum lunas 12 bulan penuh) --}}
                                                        @if(!$isFullPaid)
                                                            <button type="button" onclick="catatBayar({{ $kk->id }}, '{{ addslashes($namaKepala) }}', {{ $iuran->amount }}, '{{ addslashes($kk->billing_start_label ? $kk->billing_start_label : 'Awal program') }}', {{ (int) ($kk->billingStart()?->year ?? 0) }})" class="px-2 py-0.5 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white rounded text-[9.5px] font-bold inline-flex items-center gap-0.5 shadow-2xs transition-all cursor-pointer whitespace-nowrap" title="Catat Bayar Iuran">
                                                                <i class="fas fa-plus text-[8px]"></i> Bayar
                                                            </button>
                                                        @endif
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ 6 + count($visibleMonths) }}" class="py-8 text-center text-slate-400 font-bold">Belum Ada Data Kartu Keluarga</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- Hidden Form for Payment Submission -->
    <form id="form-catat-bayar" action="{{ route('iuran.store-payment', $iuran->id) }}" method="POST" enctype="multipart/form-data" class="hidden">
        @csrf
        <input type="hidden" name="kartu_keluarga_id" id="pay-kk-id">
        <input type="hidden" name="amount_paid" id="pay-amount" value="{{ $iuran->amount }}">
        <input type="hidden" name="period_month" id="pay-period" value="{{ date('F Y') }}">
        <div id="pay-periods-container"></div>
        <input type="hidden" name="allocations_json" id="pay-allocations-json">
        <input type="hidden" name="payment_date" id="pay-date" value="{{ date('Y-m-d') }}">
        <input type="hidden" name="payment_method" id="pay-method" value="Cash">
    </form>

    <!-- Hidden Form untuk Mengatur Bulan Mulai Kewajiban Iuran Warga -->
    <form id="form-mulai-tagihan" action="{{ route('iuran.billing-start', $iuran->id) }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="kartu_keluarga_id" id="billing-kk-id">
        <input type="hidden" name="billing_start_date" id="billing-start-date">
    </form>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function viewProof(imgUrl) {
            if (!imgUrl) {
                Swal.fire({
                    icon: 'info',
                    title: 'Tidak Ada Bukti',
                    text: 'Bukti transfer tidak ditemukan atau belum diunggah.',
                    confirmButtonColor: '#0b63d6',
                    customClass: { popup: 'rounded-lg shadow-lg' }
                });
                return;
            }

            Swal.fire({
                title: 'Bukti Transfer Warga',
                html: `
                    <div class="space-y-3 text-center">
                        <div class="rounded-md overflow-hidden border border-slate-200 bg-slate-900 flex items-center justify-center p-2 min-h-[220px]">
                            <img src="${imgUrl}" alt="Bukti Transfer" class="max-h-80 w-auto object-contain rounded mx-auto shadow-sm" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\\'text-amber-400 p-6 text-xs font-bold\\'><i class=\\'fas fa-exclamation-triangle text-2xl mb-2 block\\'></i>File gambar tidak dapat dimuat atau belum tersinkronisasi di storage.</div>';">
                        </div>
                        <div class="pt-1 flex items-center justify-center gap-2">
                            <a href="${imgUrl}" target="_blank" class="px-3.5 py-1.5 bg-[#0b63d6] hover:bg-blue-700 text-white rounded-md text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition-all active:scale-95">
                                <i class="fas fa-external-link-alt text-[10px]"></i> Buka Gambar Ukuran Asli
                            </a>
                        </div>
                    </div>
                `,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#64748b',
                customClass: { popup: 'rounded-lg shadow-xl max-w-md' }
            });
        }

        function verifikasiStruk(name, amount, method, time, imgUrl) {
            Swal.fire({
                title: 'Verifikasi Bukti Transfer Warga',
                html: `
                    <div class="text-left space-y-3 font-sans">
                        <div class="p-3 bg-blue-50/70 rounded-md border border-blue-200 flex items-center justify-between">
                            <div>
                                <p class="text-[9.5px] font-bold text-blue-600 uppercase">Pengirim Pembayaran</p>
                                <p class="text-sm font-black text-slate-800 uppercase">${name}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[9.5px] font-bold text-slate-400 uppercase">Nominal</p>
                                <p class="text-sm font-black text-emerald-600">${amount}</p>
                            </div>
                        </div>

                        <div class="text-xs text-slate-500 space-y-1">
                            <p><strong>Metode:</strong> ${method}</p>
                            <p><strong>Waktu Upload:</strong> ${time}</p>
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-slate-400 uppercase block">Bukti Struk Transfer (Diunggah Warga):</label>
                            <div class="rounded-md overflow-hidden border border-slate-200 max-h-56 bg-slate-900 flex items-center justify-center">
                                <img src="${imgUrl}" alt="Struk Transfer" class="max-h-56 w-auto object-contain hover:scale-105 transition-transform">
                            </div>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonColor: '#10b981',
                denyButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-check-circle"></i> Setujui & Lunas',
                denyButtonText: '<i class="fas fa-times-circle"></i> Tolak Struk',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-lg shadow-xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Disetujui!',
                        text: `Pembayaran iuran dari ${name} telah diverifikasi LUNAS.`,
                        icon: 'success',
                        confirmButtonColor: '#0b63d6',
                        customClass: { popup: 'rounded-lg shadow-xl' }
                    });
                } else if (result.isDenied) {
                    Swal.fire({
                        title: 'Struk Ditolak',
                        text: `Bukti transfer dari ${name} ditolak. Status dikembalikan ke Belum Bayar.`,
                        icon: 'error',
                        confirmButtonColor: '#ef4444',
                        customClass: { popup: 'rounded-lg shadow-xl' }
                    });
                }
            });
        }

        // Data seluruh KK dan riwayat pembayaran untuk modal interaktif
        const allKkOptions = [
            @foreach($kartuKeluargas as $kk)
                {
                    id: {{ $kk->id }},
                    nama: @json($kk->kepalaKeluarga?->name ?? ($kk->wargas->first()?->name ?? 'Warga')),
                    alamat: @json(($kk->house_number ? 'Blok ' . $kk->house_number : '') . ($kk->address ? ' - ' . $kk->address : ''))
                },
            @endforeach
        ];

        @php
            $matrixIds = $allPembayaranMatrix->pluck('id')->all();
            $matrixKkIds = $allPembayaranMatrix->pluck('kartu_keluarga_id')->unique()->values();
            $matrixDates = $allPembayaranMatrix->pluck('payment_date')->filter()->map(fn($d) => $d->format('Y-m-d'))->unique()->values();
            $matrixProofs = $allPembayaranMatrix->pluck('proof_file')->filter()->unique()->values();

            $crossYearSiblings = collect();
            if ($matrixKkIds->isNotEmpty() && ($matrixDates->isNotEmpty() || $matrixProofs->isNotEmpty())) {
                $candidates = \App\Models\PembayaranIuran::with('iuran')
                    ->whereIn('status', ['Lunas', 'Cicilan'])
                    ->whereIn('kartu_keluarga_id', $matrixKkIds)
                    ->when(!empty($matrixIds), fn($q) => $q->whereNotIn('id', $matrixIds))
                    ->where(function ($q) use ($matrixDates, $matrixProofs) {
                        if ($matrixDates->isNotEmpty()) {
                            $q->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(payment_date)'), $matrixDates);
                        }
                        if ($matrixProofs->isNotEmpty()) {
                            $q->orWhereIn('proof_file', $matrixProofs);
                        }
                    })
                    ->get();

                $currIuranTitle = mb_strtolower(trim((string) ($iuran->title ?? '')));
                $byKk = $allPembayaranMatrix->groupBy('kartu_keluarga_id');
                $crossYearSiblings = $candidates->filter(function ($c) use ($byKk, $iuran, $currIuranTitle) {
                    $peers = $byKk->get($c->kartu_keluarga_id);
                    if (!$peers) return false;
                    $cDate = $c->payment_date?->format('Y-m-d');
                    $cMethod = $c->payment_method ?? 'Cash';
                    $cTs = (int) ($c->created_at?->timestamp ?? 0);
                    $cTitle = mb_strtolower(trim((string) ($c->iuran?->title ?? '')));
                    $sameProgram = ($c->iuran_id === $iuran->id) || ($currIuranTitle !== '' && $cTitle === $currIuranTitle);
                    return $peers->contains(function ($m) use ($c, $cDate, $cMethod, $cTs, $sameProgram) {
                        if (!empty($m->proof_file) && $m->proof_file === $c->proof_file) {
                            return true;
                        }
                        return $sameProgram
                            && $m->payment_date?->format('Y-m-d') === $cDate
                            && ($m->payment_method ?? 'Cash') === $cMethod
                            && abs((int) ($m->created_at?->timestamp ?? 0) - $cTs) <= 10;
                    });
                })->values();
            }

            $allPaymentsForModal = $allPembayaranMatrix->map(fn($p) => ['model' => $p, 'in_curr_year' => true])
                ->concat($crossYearSiblings->map(fn($p) => ['model' => $p, 'in_curr_year' => false]));
        @endphp

        const allPaymentsData = [
            @foreach($allPaymentsForModal as $entry)
                @php
                    $p = $entry['model'];
                    $parsedP = \App\Services\IuranAllocationService::parsePeriod((string) $p->period_month, $p->payment_date?->format('Y-m-d'));
                @endphp
                {
                    id: {{ $p->id }},
                    kk_id: {{ $p->kartu_keluarga_id }},
                    nama_iuran: @json($p->iuran?->title ?? 'Iuran Kas'),
                    periode: @json($parsedP['canonical'] ?: ($p->period_month ?? '-')),
                    month_num: {{ (int) ($parsedP['month'] ?? 0) }},
                    year_num: {{ (int) ($parsedP['year'] ?? $currYear) }},
                    amount: {{ (float)($p->amount_paid ?? 0) }},
                    date: @json($p->payment_date ? \Carbon\Carbon::parse($p->payment_date)->translatedFormat('d M Y') : '-'),
                    date_raw: @json($p->payment_date ? $p->payment_date->format('Y-m-d') : ''),
                    created_ts: {{ (int) ($p->created_at?->timestamp ?? 0) }},
                    proof_file: @json($p->proof_file ?? ''),
                    method: @json($p->payment_method ?? 'Cash'),
                    status: @json($p->status ?? 'Lunas'),
                    notes: @json($p->notes ?? ''),
                    in_curr_year: {{ $entry['in_curr_year'] ? 'true' : 'false' }}
                },
            @endforeach
        ];

        const monthNamesIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];        const currentSystemYear = {{ (int) ($selectedYear ?? date('Y')) }};
        const kkPreviousYearArrearsMap = @json($kkPreviousYearArrears ?? []);
        const defaultTarif = {{ (float)$iuran->amount }};
        const kkMonthSummaryMap = @json($kkMonthSummary);

        // Render HTML checklist 12 bulan beserta input nominal alokasi per bulan (luas di desktop, pas di mobile)
        function buildMonthChecklistHtml(kkId, prefix) {
            const summaryByMonth = kkMonthSummaryMap[kkId] || {};
            let firstUnpaidFound = false;
            let html = '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-1.5 sm:gap-2 max-h-60 md:max-h-none overflow-y-auto p-1.5 sm:p-2.5 bg-slate-50 rounded-xl border border-slate-200">';

            for (let m = 1; m <= 12; m++) {
                const mName = monthNamesIndo[m - 1];
                const labelPeriod = `${mName} ${currentSystemYear}`;
                const info = summaryByMonth[m] || { status: 'Tunggak', paid: 0, remaining: defaultTarif };
                const status = info.status || 'Tunggak';
                const paid = Number(info.paid || 0);
                const remaining = Number(info.remaining ?? defaultTarif);

                if (status === 'Lunas') {
                    html += `
                        <label class="flex items-center justify-between gap-1.5 p-1.5 sm:p-2 rounded-lg bg-emerald-50/70 border border-emerald-200 cursor-not-allowed opacity-75 text-emerald-800 min-w-0">
                            <span class="flex items-center gap-1.5 min-w-0">
                                <i class="fas fa-check-circle text-emerald-600 text-[11px] shrink-0"></i>
                                <span class="text-[11px] font-bold line-through truncate">${mName}</span>
                            </span>
                            <span class="text-[8.5px] bg-emerald-200 text-emerald-800 px-1.5 py-0.5 rounded font-black shrink-0">LUNAS</span>
                        </label>
                    `;
                } else if (status === 'Belum Wajib') {
                    html += `
                        <label class="flex items-center justify-between gap-1.5 p-1.5 sm:p-2 rounded-lg bg-slate-100 border border-dashed border-slate-300 cursor-not-allowed opacity-70 min-w-0">
                            <span class="flex items-center gap-1.5 min-w-0">
                                <i class="fas fa-minus-circle text-slate-400 text-[11px] shrink-0"></i>
                                <span class="text-[11px] font-bold text-slate-400 truncate">${mName}</span>
                            </span>
                            <span class="text-[8.5px] bg-white text-slate-500 px-1.5 py-0.5 rounded font-black shrink-0 border border-slate-200">BELUM WAJIB</span>
                        </label>
                    `;
                } else {
                    const badge = status === 'Cicilan'
                        ? `<span class="text-[8px] bg-amber-100 text-amber-800 px-1 py-0.5 rounded font-bold shrink-0">Sisa ${Math.round(remaining / 1000)}rb</span>`
                        : `<span class="text-[8px] bg-rose-100 text-rose-700 px-1 py-0.5 rounded font-bold shrink-0">Tunggak</span>`;
                    const isFirstUnpaid = !firstUnpaidFound;
                    firstUnpaidFound = true;
                    const disabledAttr = isFirstUnpaid ? '' : 'disabled';
                    const rowOpacity = isFirstUnpaid ? '' : 'opacity-50';

                    html += `
                        <div class="${prefix}-month-row ${rowOpacity} flex items-center justify-between gap-1.5 p-1.5 sm:p-2 rounded-lg bg-white border border-slate-300 min-w-0">
                            <label class="flex items-center gap-1.5 min-w-0 flex-1 cursor-pointer">
                                <input type="checkbox" name="${prefix}_months[]" value="${labelPeriod}"
                                    data-month="${m}" data-paid="${paid}" data-remaining="${remaining}" ${disabledAttr}
                                    class="${prefix}-month-check w-3.5 h-3.5 text-emerald-600 rounded focus:ring-0 cursor-pointer shrink-0 disabled:cursor-not-allowed"
                                    onchange="onManualMonthToggle('${prefix}', this)">
                                <span class="text-[11px] font-bold text-slate-800 truncate">${mName}</span>
                                ${badge}
                            </label>
                            <div class="flex items-center gap-0.5 shrink-0">
                                <span class="text-[9px] font-bold text-slate-400">Rp</span>
                                <input type="number" min="0" step="1000" value="0" disabled
                                    data-period="${labelPeriod}"
                                    class="${prefix}-month-amt w-20 px-1.5 py-1 text-right font-mono text-[11px] font-black border border-slate-200 rounded bg-slate-100 text-slate-700 outline-none focus:border-emerald-600 focus:bg-white disabled:opacity-50"
                                    oninput="updateMultiMonthTotal('${prefix}')">
                            </div>
                        </div>
                    `;
                }
            }
            html += '</div>';
            return html;
        }

        function syncSequentialMonthCheckboxes(prefix) {
            const root = Swal.getHtmlContainer() || document;
            const checks = Array.from(root.querySelectorAll(`.${prefix}-month-check`));
            let foundFirstUnchecked = false;
            checks.forEach(cb => {
                const row = cb.closest(`.${prefix}-month-row`);
                if (cb.checked) {
                    cb.disabled = false;
                    row?.classList.remove('opacity-50');
                } else if (!foundFirstUnchecked) {
                    foundFirstUnchecked = true;
                    cb.disabled = false;
                    row?.classList.remove('opacity-50');
                } else {
                    cb.disabled = true;
                    row?.classList.add('opacity-50');
                }
            });
        }

        function onManualMonthToggle(prefix, cb) {
            const root = Swal.getHtmlContainer() || document;
            if (!cb.checked) {
                const currentMonth = Number(cb.dataset.month || 0);
                root.querySelectorAll(`.${prefix}-month-check`).forEach(other => {
                    if (Number(other.dataset.month || 0) > currentMonth && other.checked) {
                        other.checked = false;
                        const otherRow = other.closest(`.${prefix}-month-row`);
                        const otherAmt = otherRow?.querySelector(`.${prefix}-month-amt`);
                        if (otherAmt) {
                            otherAmt.disabled = true;
                            otherAmt.value = 0;
                            otherAmt.classList.add('bg-slate-100');
                        }
                    }
                });
            }
            const row = cb.closest(`.${prefix}-month-row`);
            const amtInput = row?.querySelector(`.${prefix}-month-amt`);
            if (amtInput) {
                if (cb.checked) {
                    amtInput.disabled = false;
                    amtInput.classList.remove('bg-slate-100');
                    amtInput.classList.add('bg-white');
                    if (Number(amtInput.value || 0) <= 0) {
                        amtInput.value = Math.round(Number(cb.dataset.remaining || defaultTarif));
                    }
                } else {
                    amtInput.disabled = true;
                    amtInput.value = 0;
                    amtInput.classList.add('bg-slate-100');
                    amtInput.classList.remove('bg-white');
                }
            }
            syncSequentialMonthCheckboxes(prefix);
            updateMultiMonthTotal(prefix);
        }

        // Bagi otomatis total nominal bayar yang diketik pengurus ke bulan-bulan yang belum lunas (FIFO)
        function autoDistributeManualAmount(prefix) {
            const root = document.getElementById('swal2-html-container') || document;
            const totalInput = root.querySelector(`#${prefix}-amount`);
            let remainingCash = Math.max(0, Number(totalInput?.value || 0));
            const cbs = Array.from(root.querySelectorAll(`.${prefix}-month-check`));
            if (remainingCash <= 0 || cbs.length === 0) return;

            cbs.forEach(cb => {
                const row = cb.closest(`.${prefix}-month-row`);
                const amtInput = row.querySelector(`.${prefix}-month-amt`);
                const need = Number(cb.dataset.remaining || defaultTarif || remainingCash);
                if (remainingCash > 0 && need > 0) {
                    const give = Math.min(remainingCash, need);
                    cb.checked = true;
                    amtInput.disabled = false;
                    amtInput.classList.remove('bg-slate-100');
                    amtInput.classList.add('bg-white');
                    amtInput.value = Math.round(give);
                    remainingCash -= give;
                } else {
                    cb.checked = false;
                    amtInput.disabled = true;
                    amtInput.value = 0;
                    amtInput.classList.add('bg-slate-100');
                    amtInput.classList.remove('bg-white');
                }
            });
            if (remainingCash > 0 && cbs.length > 0) {
                const checked = cbs.filter(c => c.checked);
                const lastCb = checked.length > 0 ? checked[checked.length - 1] : cbs[cbs.length - 1];
                const lastInput = lastCb.closest(`.${prefix}-month-row`).querySelector(`.${prefix}-month-amt`);
                lastInput.value = Math.round(Number(lastInput.value || 0) + remainingCash);
            }
            syncSequentialMonthCheckboxes(prefix);
            updateMultiMonthTotal(prefix);
        }

        function uncheckManualMonth(prefix, periodValue) {
            const root = document.getElementById('swal2-html-container') || document;
            const cb = Array.from(root.querySelectorAll(`.${prefix}-month-check`)).find(c => c.value === periodValue);
            if (cb) {
                cb.checked = false;
                onManualMonthToggle(prefix, cb);
            }
        }

        // Hitung total bayar berdasarkan input alokasi per bulan yang aktif & tampilkan daftar bulan terpilih
        function updateMultiMonthTotal(prefix) {
            const root = document.getElementById('swal2-html-container') || document;
            const checkboxes = root.querySelectorAll(`.${prefix}-month-check:checked`);
            const count = checkboxes.length;
            const amountInput = root.querySelector(`#${prefix}-amount`);
            const countSpan = root.querySelector(`#${prefix}-count-info`);

            let total = 0;
            const pills = [];
            checkboxes.forEach(cb => {
                const amtInput = cb.closest(`.${prefix}-month-row`)?.querySelector(`.${prefix}-month-amt`);
                const val = Math.max(0, Number(amtInput?.value || 0));
                total += val;
                const shortName = (cb.value || '').split(' ')[0] || cb.value;
                pills.push(`<button type="button" onclick="uncheckManualMonth('${prefix}', '${cb.value.replace(/'/g, "\\'")}')" class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-indigo-50 hover:bg-rose-50 text-indigo-700 hover:text-rose-700 border border-indigo-200 hover:border-rose-300 text-[9.5px] font-bold cursor-pointer" title="Klik untuk batal pilih">${shortName} (${Math.round(val / 1000)}rb) &times;</button>`);
            });

            if (amountInput) {
                amountInput.value = Math.round(total);
            }
            if (countSpan) {
                countSpan.innerHTML = count > 0
                    ? `<div class="flex flex-wrap items-center gap-1 mb-1">${pills.join('')}</div><span class="text-indigo-600 font-bold">${count} Bulan</span> dipilih (Total Alokasi: <span class="text-emerald-700 font-black">Rp ${total.toLocaleString('id-ID')}</span>)`
                    : `<span class="text-rose-500 font-medium">Pilih minimal 1 bulan atau isi Total Bayar lalu klik Auto-Bagi</span>`;
            }
        }

        // Tombol aksi cepat: Pilih Semua Tunggakan / Batalkan Semua
        function toggleAllUnpaidMonths(prefix, selectAll) {
            const root = document.getElementById('swal2-html-container') || document;
            const checkboxes = root.querySelectorAll(`.${prefix}-month-check`);
            checkboxes.forEach(cb => {
                cb.checked = selectAll;
                const row = cb.closest(`.${prefix}-month-row`);
                const amtInput = row?.querySelector(`.${prefix}-month-amt`);
                if (amtInput) {
                    if (selectAll) {
                        amtInput.disabled = false;
                        amtInput.classList.remove('bg-slate-100');
                        amtInput.classList.add('bg-white');
                        amtInput.value = Math.round(Number(cb.dataset.remaining || defaultTarif));
                    } else {
                        amtInput.disabled = true;
                        amtInput.value = 0;
                        amtInput.classList.add('bg-slate-100');
                        amtInput.classList.remove('bg-white');
                    }
                }
            });
            syncSequentialMonthCheckboxes(prefix);
            updateMultiMonthTotal(prefix);
        }

        // Submit form dengan pemetaan alokasi per bulan
        function submitMultiMonthForm(kkId, prefix) {
            const root = document.getElementById('swal2-html-container') || document;
            const checkboxes = root.querySelectorAll(`.${prefix}-month-check:checked`);
            if (checkboxes.length === 0) {
                Swal.showValidationMessage('Silakan pilih minimal 1 bulan yang ingin dibayarkan!');
                return false;
            }

            const container = document.getElementById('pay-periods-container');
            container.innerHTML = '';

            const selectedMonths = [];
            const allocations = [];
            let totalAllocated = 0;

            checkboxes.forEach(cb => {
                const amtInput = cb.closest(`.${prefix}-month-row`)?.querySelector(`.${prefix}-month-amt`);
                const amt = Math.max(0, Number(amtInput?.value || 0));
                if (amt > 0) {
                    selectedMonths.push(cb.value);
                    allocations.push({ period: cb.value, amount: amt });
                    totalAllocated += amt;

                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'period_months[]';
                    hiddenInput.value = cb.value;
                    container.appendChild(hiddenInput);
                }
            });

            if (allocations.length === 0 || totalAllocated <= 0) {
                Swal.showValidationMessage('Masukkan nominal alokasi > 0 pada bulan yang dicentang!');
                return false;
            }

            const proofInput = root.querySelector(`#${prefix}-proof`);
            if (proofInput && (!proofInput.files || proofInput.files.length === 0)) {
                Swal.showValidationMessage('Bukti pembayaran wajib diunggah!');
                return false;
            }

            const methodVal = root.querySelector(`#${prefix}-method`)?.value || 'Cash';
            const dateVal = root.querySelector(`#${prefix}-date`)?.value || '{{ date('Y-m-d') }}';

            const form = document.getElementById('form-catat-bayar');
            form.querySelectorAll('input[name="proof_file"]').forEach(el => el.remove());
            if (proofInput && proofInput.files && proofInput.files.length > 0) {
                proofInput.name = 'proof_file';
                proofInput.classList.add('hidden');
                form.appendChild(proofInput);
            }

            document.getElementById('pay-kk-id').value = kkId;
            document.getElementById('pay-amount').value = Math.round(totalAllocated);
            document.getElementById('pay-method').value = methodVal;
            document.getElementById('pay-period').value = selectedMonths.join(', ');
            document.getElementById('pay-allocations-json').value = JSON.stringify(allocations);
            document.getElementById('pay-date').value = dateVal;

            form.submit();
            return true;
        }

        // 1. Modal Catat Pembayaran Baru (Akses Cepat dari Header)
        function bukaModalCatatGlobal() {
            let optionsHtml = allKkOptions.map(k => `<option value="${k.id}">${k.nama} (${k.alamat})</option>`).join('');
            const initialKkId = allKkOptions.length > 0 ? allKkOptions[0].id : null;

            Swal.fire({
                title: 'Catat Pembayaran Iuran',
                width: 'min(95vw, 880px)',
                html: `
                    <div class="text-left space-y-3 font-sans w-full overflow-x-hidden">
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Pilih Kartu Keluarga / Warga <span class="text-rose-500">*</span></label>
                            <select id="swal-global-kk" class="w-full p-2.5 bg-slate-50 border border-slate-300 rounded-md text-xs font-bold text-slate-800 outline-none focus:border-blue-600" onchange="onGlobalKkChange(this.value)">
                                ${optionsHtml}
                            </select>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-1.5 mb-1.5">
                                <label class="text-[10px] font-bold text-slate-600 uppercase">Centang Bulan Dibayar <span class="text-rose-500">*</span></label>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="toggleAllUnpaidMonths('swal-global', true)" class="px-2 py-0.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded text-[9.5px] font-bold border border-blue-200 cursor-pointer">
                                        Pilih Semua
                                    </button>
                                    <button type="button" onclick="toggleAllUnpaidMonths('swal-global', false)" class="px-2 py-0.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded text-[9.5px] font-bold border border-slate-200 cursor-pointer">
                                        Reset
                                    </button>
                                </div>
                            </div>
                            <div id="swal-global-months-wrapper">
                                ${initialKkId ? buildMonthChecklistHtml(initialKkId, 'swal-global') : ''}
                            </div>
                            <div id="swal-global-count-info" class="text-[11px] mt-1.5 font-medium text-slate-500">
                                Centang 1 bulan atau lebih untuk melunasi tunggakan sekaligus.
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-[10px] font-bold text-slate-500 uppercase">Total Nominal Bayar (Rp) <span class="text-rose-500">*</span></label>
                                    <button type="button" onclick="autoDistributeManualAmount('swal-global')" class="text-[9.5px] font-bold text-blue-600 hover:underline cursor-pointer">Auto-Bagi</button>
                                </div>
                                <input type="number" id="swal-global-amount" value="${defaultTarif}" class="w-full p-2.5 bg-emerald-50 border border-emerald-300 rounded-md text-xs font-black text-emerald-800 outline-none">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Metode Pembayaran</label>
                                <select id="swal-global-method" class="w-full p-2.5 bg-slate-50 border border-slate-300 rounded-md text-xs font-bold text-slate-800 outline-none">
                                    <option value="Cash" selected>Cash (Tunai)</option>
                                    <option value="Transfer">Transfer Bank</option>
                                    <option value="QRIS">QRIS</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                                <input type="date" id="swal-global-date" value="{{ date('Y-m-d') }}" class="w-full p-2.5 bg-slate-50 border border-slate-300 rounded-md text-xs font-bold text-slate-800 outline-none">
                            </div>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-check-circle"></i> Simpan',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-xl shadow-xl !p-3.5 sm:!p-5 box-border overflow-x-hidden',
                    title: '!text-sm sm:!text-base !px-1',
                    htmlContainer: '!mx-0 !px-0 !overflow-x-hidden'
                },
                preConfirm: () => {
                    const selKk = document.getElementById('swal-global-kk').value;
                    return submitMultiMonthForm(selKk, 'swal-global');
                }
            });

            // Set checklist default bulan terpilih / berjalan jika belum lunas
            const currentMonthIdx = {{ ($selectedMonth ?? 'all') !== 'all' ? (int) $selectedMonth : (int) date('n') }};
            const currentCb = document.querySelector(`.swal-global-month-check[value="${monthNamesIndo[currentMonthIdx - 1]} ${currentSystemYear}"]`);
            if (currentCb) {
                currentCb.checked = true;
                onManualMonthToggle('swal-global', currentCb);
            }
        }

        function onGlobalKkChange(kkId) {
            const wrapper = document.getElementById('swal-global-months-wrapper');
            if (wrapper) {
                wrapper.innerHTML = buildMonthChecklistHtml(parseInt(kkId), 'swal-global');
                updateMultiMonthTotal('swal-global');
            }
        }

        // Atur bulan mulai kewajiban iuran (menghindari tunggakan sebelum warga menetap)
        function bukaModalMulaiTagihan(kkId, name, currentStart) {
            const monthOptions = monthNamesIndo.map((mName, idx) => {
                const val = String(idx + 1).padStart(2, '0');
                return { label: mName, value: val };
            });

            Swal.fire({
                title: 'Atur Mulai Kewajiban Iuran',
                html: `
                    <div class="text-left space-y-3 font-sans">
                        <div class="p-2.5 bg-blue-50 rounded-md border border-blue-200">
                            <span class="text-[9.5px] font-bold text-blue-600 uppercase block">Kartu Keluarga</span>
                            <span class="text-sm font-black text-slate-800 uppercase">${name}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Bulan Mulai</label>
                                <select id="mulai-bulan" class="w-full p-2.5 bg-slate-50 border border-slate-300 rounded-md text-xs font-bold text-slate-800 outline-none">
                                    ${monthOptions.map(o => `<option value="${o.value}">${o.label}</option>`).join('')}
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Tahun Mulai</label>
                                <input type="number" id="mulai-tahun" min="2000" max="{{ (int) date('Y') + 1 }}" value="{{ (int) date('Y') }}" class="w-full p-2.5 bg-slate-50 border border-slate-300 rounded-md text-xs font-bold text-slate-800 outline-none">
                            </div>
                        </div>
                        <p class="text-[10.5px] text-slate-500 leading-relaxed">
                            Bulan sebelum periode ini tidak akan dihitung sebagai tunggakan.
                        </p>
                    </div>
                `,
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonText: '<i class="fas fa-save"></i> Simpan',
                denyButtonText: '<i class="fas fa-eraser"></i> Reset',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#0b63d6',
                denyButtonColor: '#64748b',
                cancelButtonColor: '#94a3b8',
                customClass: { popup: 'rounded-xl shadow-xl' },
                didOpen: () => {
                    if (!currentStart) return;
                    const [y, m] = String(currentStart).split('-');
                    const monthSelect = document.getElementById('mulai-bulan');
                    const yearInput = document.getElementById('mulai-tahun');
                    if (monthSelect && m) monthSelect.value = m;
                    if (yearInput && y) yearInput.value = y;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const month = document.getElementById('mulai-bulan').value;
                    const year = document.getElementById('mulai-tahun').value;
                    if (!year || Number(year) < 2000) {
                        Swal.fire({ icon: 'error', title: 'Tahun tidak valid', confirmButtonColor: '#ef4444' });
                        return;
                    }
                    document.getElementById('billing-kk-id').value = kkId;
                    document.getElementById('billing-start-date').value = `${year}-${month}-01`;
                    document.getElementById('form-mulai-tagihan').submit();
                } else if (result.isDenied) {
                    document.getElementById('billing-kk-id').value = kkId;
                    document.getElementById('billing-start-date').value = '';
                    document.getElementById('form-mulai-tagihan').submit();
                }
            });
        }

        // 2. Modal Catat Pembayaran Per Baris (Ceklis Multi-Bulan & Tunggakan)
        function catatBayar(kkId, name, amount, billingStartText = 'Awal program', billingStartYear = 0) {
            const prevArrears = kkPreviousYearArrearsMap[kkId] || [];
            const hasPrevArrears = prevArrears.length > 0;
            const prevArrearsBanner = hasPrevArrears ? `
                <div class="p-2.5 bg-rose-50 border border-rose-300 rounded-md flex items-start gap-2 text-rose-800">
                    <i class="fas fa-exclamation-triangle text-rose-600 mt-0.5 shrink-0"></i>
                    <div class="text-[11px] font-bold leading-snug">
                        Tunggakan tahun sebelumnya (<strong>${prevArrears.join(', ')}</strong>) belum lunas. Segera lunaskan tunggakan tahun sebelumnya terlebih dahulu sebelum membayar tahun ${currentSystemYear}.
                    </div>
                </div>
            ` : '';
            const minYear = billingStartYear > 0 ? billingStartYear : 0;
            const yearOptionsHtml = @json($availableYears ?? [])
                .filter(y => Number(y) >= minYear)
                .map(y => `<option value="${y}" ${Number(y) === currentSystemYear ? 'selected' : ''}>${y}</option>`)
                .join('');

            Swal.fire({
                title: 'Catat Pelunasan Iuran',
                width: 'min(95vw, 880px)',
                html: `
                    <div class="text-left space-y-3 font-sans w-full overflow-x-hidden">
                        <div class="p-2.5 sm:p-3 bg-emerald-50/80 rounded-md border border-emerald-200 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-[9.5px] font-bold text-emerald-600 uppercase block">Warga Pembayar</span>
                                <span class="text-xs sm:text-sm font-black text-slate-800 uppercase truncate block">${name}</span>
                                <span class="text-[10.5px] font-bold text-indigo-700 inline-flex items-center gap-1 mt-0.5">
                                    <i class="fas fa-calendar-check text-[9.5px]"></i> Mulai Ditagih: ${billingStartText}
                                </span>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <div>
                                    <span class="text-[9.5px] font-bold text-slate-400 uppercase block">Tahun</span>
                                    <select onchange="window.location.href='{{ route('iuran.show', $iuran->id) }}?year=' + this.value" class="px-2 py-1 bg-white border border-slate-300 rounded text-xs font-black text-slate-800 outline-none cursor-pointer">
                                        ${yearOptionsHtml}
                                    </select>
                                </div>
                                <div class="text-right">
                                    <span class="text-[9.5px] font-bold text-slate-400 uppercase block">Tarif / Bulan</span>
                                    <span class="text-xs font-black text-emerald-700">Rp ${defaultTarif.toLocaleString('id-ID')}</span>
                                </div>
                            </div>
                        </div>
                        ${prevArrearsBanner}

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-1.5 mb-1.5">
                                <label class="text-[10px] font-bold text-slate-600 uppercase">Centang Bulan Dibayar <span class="text-rose-500">*</span></label>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="toggleAllUnpaidMonths('swal-row', true)" class="px-2 py-0.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded text-[9.5px] font-bold border border-blue-200 cursor-pointer">
                                        Pilih Semua
                                    </button>
                                    <button type="button" onclick="toggleAllUnpaidMonths('swal-row', false)" class="px-2 py-0.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded text-[9.5px] font-bold border border-slate-200 cursor-pointer">
                                        Reset
                                    </button>
                                </div>
                            </div>
                            <div id="swal-row-months-wrapper">
                                ${buildMonthChecklistHtml(kkId, 'swal-row')}
                            </div>
                            <div id="swal-row-count-info" class="text-[11px] mt-1.5 font-medium text-slate-500">
                                Centang 1 bulan atau lebih untuk melunasi tunggakan sekaligus.
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-[10px] font-bold text-slate-500 uppercase">Total Nominal Bayar (Rp) <span class="text-rose-500">*</span></label>
                                    <button type="button" onclick="autoDistributeManualAmount('swal-row')" class="text-[9.5px] font-bold text-blue-600 hover:underline cursor-pointer">Auto-Bagi</button>
                                </div>
                                <input type="number" id="swal-row-amount" value="${amount || defaultTarif}" class="w-full p-2.5 bg-emerald-50 border border-emerald-300 rounded-md text-xs font-black text-emerald-800 outline-none">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Metode Pembayaran</label>
                                <select id="swal-row-method" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-md text-xs font-bold text-slate-800 outline-none">
                                    <option value="Cash" selected>Cash (Tunai)</option>
                                    <option value="Transfer">Transfer Bank</option>
                                    <option value="QRIS">QRIS</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                                <input type="date" id="swal-row-date" value="{{ date('Y-m-d') }}" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-md text-xs font-bold text-slate-800 outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Upload Bukti Pembayaran (Foto / PDF) <span class="text-rose-500">*</span></label>
                            <input type="file" id="swal-row-proof" accept="image/*,.pdf" required class="w-full p-2 bg-slate-50 border border-slate-200 rounded-md text-xs font-bold text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer">
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-check-circle"></i> Simpan',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-xl shadow-xl !p-3.5 sm:!p-5 box-border overflow-x-hidden',
                    title: '!text-sm sm:!text-base !px-1',
                    htmlContainer: '!mx-0 !px-0 !overflow-x-hidden'
                },
                preConfirm: () => {
                    return submitMultiMonthForm(kkId, 'swal-row');
                }
            });

            if (hasPrevArrears) {
                document.querySelectorAll('#swal-row-months-wrapper .swal-row-month-check').forEach(cb => {
                    cb.disabled = true;
                    cb.closest('.swal-row-month-row')?.classList.add('opacity-50');
                });
            }
        }

        // 3. Modal Lihat Semua Data Pembayaran yang Dipilih (Per Warga)
        function lihatRiwayatWarga(kkId, name, house, billingStartText = 'Awal program') {
            const userPayments = allPaymentsData.filter(p => p.kk_id === kkId && p.in_curr_year);

            let rowsHtml = '';
            let totalBayar = 0;

            if (userPayments.length > 0) {
                userPayments.forEach((p, idx) => {
                    totalBayar += p.amount;
                    const isCicilan = (p.status || '').toLowerCase() === 'cicilan';
                    const badgeCls = isCicilan
                        ? 'bg-amber-50 text-amber-700 border-amber-200'
                        : 'bg-emerald-50 text-emerald-700 border-emerald-200';
                    const amtCls = isCicilan ? 'text-amber-700' : 'text-emerald-700';
                    const receiptIds = p.proof_file
                        ? allPaymentsData.filter(x => x.kk_id === kkId && x.proof_file === p.proof_file).map(x => x.id).join(',')
                        : String(p.id);

                    rowsHtml += `
                        <tr class="hover:bg-slate-50/90 transition-colors">
                            <td class="py-2.5 px-2 text-center font-bold text-slate-400 whitespace-nowrap">${idx + 1}</td>
                            <td class="py-2.5 px-2.5 font-semibold text-slate-800 max-w-[165px] truncate" title="${p.nama_iuran}">${p.nama_iuran}</td>
                            <td class="py-2.5 px-2 text-center font-semibold text-slate-700 whitespace-nowrap">${p.periode}</td>
                            <td class="py-2.5 px-2 text-center text-slate-500 whitespace-nowrap">${p.date}</td>
                            <td class="py-2.5 px-2 text-center font-semibold text-slate-600 whitespace-nowrap">${p.method}</td>
                            <td class="py-2.5 px-2.5 text-right font-black ${amtCls} whitespace-nowrap font-mono">Rp ${p.amount.toLocaleString('id-ID')}</td>
                            <td class="py-2.5 px-2 text-center whitespace-nowrap">
                                <span class="inline-block px-2 py-0.5 rounded-full text-[9.5px] font-black uppercase border whitespace-nowrap ${badgeCls}">
                                    ${p.status}
                                </span>
                            </td>
                            <td class="py-2.5 px-2 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" onclick="cetakKuitansiIds(${p.id}, '${receiptIds}')" class="px-2 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-[10px] font-bold inline-flex items-center gap-1 cursor-pointer transition-colors" title="Lihat / Cetak Kuitansi">
                                        <i class="fas fa-print text-[9px]"></i> Kuitansi
                                    </button>
                                    <button type="button" onclick="editPembayaranModal(${p.id})" class="px-2 py-1 bg-amber-500 hover:bg-amber-600 text-white rounded-md text-[10px] font-bold inline-flex items-center gap-1 cursor-pointer transition-colors" title="Edit Transaksi">
                                        <i class="fas fa-pen text-[9px]"></i> Edit
                                    </button>
                                    <button type="button" onclick="hapusPembayaran(${p.id})" class="px-2 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded-md text-[10px] font-bold inline-flex items-center gap-1 cursor-pointer transition-colors" title="Hapus Transaksi">
                                        <i class="fas fa-trash text-[9px]"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            } else {
                rowsHtml = `
                    <tr>
                        <td colspan="8" class="py-8 text-center text-slate-400 font-semibold">
                            Belum ada riwayat pembayaran yang tercatat untuk warga ini di tahun {{ $currYear }}.
                        </td>
                    </tr>
                `;
            }

            const allIdsCsv = userPayments.map(p => p.id).join(',');

            Swal.fire({
                title: 'Data Pembayaran Warga',
                width: 'min(96vw, 980px)',
                html: `
                    <div class="text-left space-y-3.5 font-sans">
                        <div class="p-3.5 bg-gradient-to-r from-blue-50 via-indigo-50/70 to-slate-50 border border-blue-200/80 rounded-xl flex flex-wrap sm:flex-nowrap items-center justify-between gap-3">
                            <div class="min-w-0">
                                <span class="text-[10px] font-extrabold text-blue-600 tracking-wider uppercase block">Kepala Keluarga / Domisili</span>
                                <h4 class="text-sm sm:text-base font-black text-slate-900 uppercase truncate">${name}</h4>
                                <div class="flex flex-wrap items-center gap-2 mt-1">
                                    <span class="text-xs text-slate-600 font-semibold">${house}</span>
                                    <span class="text-[10.5px] text-indigo-700 font-bold inline-flex items-center gap-1 bg-indigo-100/90 px-2 py-0.5 rounded-md">
                                        <i class="fas fa-calendar-check text-[9.5px]"></i> Mulai Ditagih: ${billingStartText}
                                    </span>
                                </div>
                            </div>
                            <div class="text-left sm:text-right shrink-0 bg-white/80 px-3.5 py-2 rounded-lg border border-emerald-200/70">
                                <span class="text-[10px] font-bold text-slate-500 uppercase block">Total Disetor ({{ $currYear }})</span>
                                <span class="text-base sm:text-lg font-black text-emerald-700 font-mono">Rp ${totalBayar.toLocaleString('id-ID')}</span>
                            </div>
                        </div>

                        <div class="max-h-72 overflow-y-auto overflow-x-auto border border-slate-200 rounded-xl shadow-2xs bg-white">
                            <table class="w-full text-xs text-left">
                                <thead class="bg-slate-100/95 text-slate-600 uppercase text-[9.5px] font-extrabold tracking-wide sticky top-0 border-b border-slate-200 z-10">
                                    <tr>
                                        <th class="py-2.5 px-2 text-center whitespace-nowrap">No</th>
                                        <th class="py-2.5 px-2.5 whitespace-nowrap">Program</th>
                                        <th class="py-2.5 px-2 text-center whitespace-nowrap">Periode</th>
                                        <th class="py-2.5 px-2 text-center whitespace-nowrap">Tgl Bayar</th>
                                        <th class="py-2.5 px-2 text-center whitespace-nowrap">Metode</th>
                                        <th class="py-2.5 px-2.5 text-right whitespace-nowrap">Nominal</th>
                                        <th class="py-2.5 px-2 text-center whitespace-nowrap">Status</th>
                                        <th class="py-2.5 px-2 text-center whitespace-nowrap">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    ${rowsHtml}
                                </tbody>
                            </table>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <span class="text-[11px] font-semibold text-slate-500">Total ${userPayments.length} transaksi tercatat</span>
                            <div class="flex flex-wrap items-center gap-2">
                                ${userPayments.length > 1 ? `
                                    <button type="button" onclick="bukaModalPilihKuitansi(${kkId}, '${name.replace(/'/g, "\\'")}', '${house.replace(/'/g, "\\'")}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold inline-flex items-center gap-1.5 shadow-xs cursor-pointer transition-colors">
                                        <i class="fas fa-receipt text-[10px]"></i> Kuitansi Gabungan
                                    </button>
                                ` : ''}
                                <button type="button" onclick="Swal.close(); catatBayar(${kkId}, '${name.replace(/'/g, "\\'")}', {{ $iuran->amount }});" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold inline-flex items-center gap-1.5 shadow-xs cursor-pointer transition-colors">
                                    <i class="fas fa-plus text-[10px]"></i> Catat Bayar Baru
                                </button>
                            </div>
                        </div>
                    </div>
                `,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#64748b',
                customClass: { popup: 'rounded-2xl shadow-xl !p-4 sm:!p-5' }
            });
        }

        function editPembayaranModal(paymentId) {
            const p = allPaymentsData.find(item => item.id === paymentId);
            if (!p) {
                Swal.fire('Gagal', 'Data pembayaran tidak ditemukan.', 'error');
                return;
            }

            Swal.fire({
                title: 'Edit Pembayaran Warga',
                width: 'min(95vw, 480px)',
                html: `
                    <div class="text-left font-sans space-y-3">
                        <div class="p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs">
                            <span class="font-bold text-slate-500 block text-[10px] uppercase">Program Iuran</span>
                            <span class="font-extrabold text-slate-800">${p.nama_iuran}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Periode</label>
                                <input id="edit-pay-period" type="text" value="${(p.periode || '').replace(/"/g, '&quot;')}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Tanggal Bayar</label>
                                <input id="edit-pay-date" type="date" value="${p.date_raw || ''}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Metode</label>
                                <select id="edit-pay-method" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="Cash" ${p.method === 'Cash' ? 'selected' : ''}>Cash</option>
                                    <option value="Transfer" ${p.method === 'Transfer' ? 'selected' : ''}>Transfer</option>
                                    <option value="QRIS" ${p.method === 'QRIS' ? 'selected' : ''}>QRIS</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Status</label>
                                <select id="edit-pay-status" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="Lunas" ${(p.status || '') === 'Lunas' ? 'selected' : ''}>Lunas</option>
                                    <option value="Cicilan" ${(p.status || '') === 'Cicilan' ? 'selected' : ''}>Cicilan</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Nominal (Rp)</label>
                            <input id="edit-pay-amount" type="number" min="0" step="1000" value="${p.amount}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm font-black font-mono text-emerald-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Catatan (Opsional)</label>
                            <input id="edit-pay-notes" type="text" value="${(p.notes || '').replace(/"/g, '&quot;')}" placeholder="Keterangan tambahan..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-save mr-1"></i> Simpan Perubahan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#0b63d6',
                cancelButtonColor: '#64748b',
                customClass: { popup: 'rounded-2xl shadow-xl' },
                preConfirm: () => {
                    const payload = {
                        period_month: document.getElementById('edit-pay-period')?.value?.trim(),
                        payment_date: document.getElementById('edit-pay-date')?.value,
                        payment_method: document.getElementById('edit-pay-method')?.value,
                        status: document.getElementById('edit-pay-status')?.value,
                        amount_paid: Number(document.getElementById('edit-pay-amount')?.value || 0),
                        notes: document.getElementById('edit-pay-notes')?.value?.trim() || null,
                    };
                    if (!payload.period_month || !payload.payment_date || payload.amount_paid < 0) {
                        Swal.showValidationMessage('Periode, tanggal bayar, dan nominal wajib valid.');
                        return false;
                    }
                    return fetch("{{ url('/iuran/payment') }}/" + paymentId, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(async res => {
                        const data = await res.json().catch(() => ({}));
                        if (!res.ok) throw new Error(data.message || 'Gagal memperbarui data.');
                        return data;
                    })
                    .catch(err => {
                        Swal.showValidationMessage(err.message || 'Terjadi kesalahan saat menyimpan.');
                    });
                }
            }).then(result => {
                if (result.isConfirmed) {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Data pembayaran diperbarui.', timer: 1400, showConfirmButton: false })
                        .then(() => window.location.reload());
                }
            });
        }

        function hapusPembayaran(paymentId) {
            const p = allPaymentsData.find(item => item.id === paymentId);
            if (!p) return;

            Swal.fire({
                icon: 'warning',
                title: 'Hapus Transaksi?',
                html: `<p class="text-xs text-slate-600">Transaksi <strong>${p.periode}</strong> sebesar <strong class="text-rose-600">Rp ${p.amount.toLocaleString('id-ID')}</strong> akan dihapus permanen dan disinkronkan ke Buku Kas.</p>`,
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then(result => {
                if (!result.isConfirmed) return;
                fetch("{{ url('/iuran/payment') }}/" + paymentId, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(async res => {
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) throw new Error(data.message || 'Gagal menghapus transaksi.');
                    Swal.fire({ icon: 'success', title: 'Terhapus', text: data.message || 'Transaksi dihapus.', timer: 1300, showConfirmButton: false })
                        .then(() => window.location.reload());
                })
                .catch(err => Swal.fire('Gagal', err.message || 'Terjadi kesalahan.', 'error'));
            });
        }

        // Pemilih Kuitansi Pintar: pilih per bulan atau gabungan setoran sekaligus (mis. 500rb / 3 bulan)
        const activeMonthFilterNum = {{ $curMonthFilter !== 'all' ? (int) $curMonthFilter : 0 }};

        function bukaModalPilihKuitansi(kkId, name, house) {
            const userPayments = allPaymentsData
                .filter(p => p.kk_id === kkId)
                .slice()
                .sort((a, b) => (a.year_num * 12 + a.month_num) - (b.year_num * 12 + b.month_num) || a.id - b.id);

            if (userPayments.length === 0) {
                Swal.fire('Info', 'Belum ada pembayaran tercatat untuk warga ini di tahun {{ $currYear }}.', 'info');
                return;
            }

            // Jika hanya ada 1 transaksi, langsung buka kuitansi tanpa layar pilih
            if (userPayments.length === 1) {
                cetakKuitansiIds(userPayments[0].id, String(userPayments[0].id));
                return;
            }

            // Kelompokkan transaksi yang dibayar sekaligus (proof_file sama atau tanggal, metode, dan waktu simpan berdekatan <= 10 detik)
            const batches = [];
            userPayments.forEach(p => {
                const matchBatch = batches.find(b =>
                    (p.proof_file && b.proof_file && b.proof_file === p.proof_file) ||
                    (
                        b.date_raw === p.date_raw &&
                        b.method === p.method &&
                        Math.abs(b.created_ts - p.created_ts) <= 10
                    )
                );
                if (matchBatch) {
                    matchBatch.items.push(p);
                    matchBatch.total += p.amount;
                    if (!matchBatch.proof_file && p.proof_file) matchBatch.proof_file = p.proof_file;
                } else {
                    batches.push({
                        date: p.date,
                        date_raw: p.date_raw,
                        created_ts: p.created_ts,
                        proof_file: p.proof_file || '',
                        method: p.method,
                        total: p.amount,
                        items: [p]
                    });
                }
            });

            const grandTotal = userPayments.filter(p => p.in_curr_year).reduce((s, p) => s + p.amount, 0);

            const batchCardsHtml = batches.map(b => {
                const isMulti = b.items.length > 1;
                const ids = b.items.map(i => i.id).join(',');
                const periods = b.items.map(i => i.periode).join(', ');
                const isCicilan = !isMulti && (b.items[0].status || '').toLowerCase() === 'cicilan';
                return `
                    <div class="p-2.5 ${isMulti ? 'bg-blue-50/80 border-blue-200' : 'bg-white border-slate-200'} border rounded-xl flex flex-wrap sm:flex-nowrap items-center justify-between gap-2">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="px-1.5 py-0.5 ${isMulti ? 'bg-blue-600 text-white' : 'bg-slate-700 text-white'} rounded text-[9px] font-black uppercase">Setoran ${b.items.length} Bulan</span>
                                ${!isMulti ? `<span class="px-1.5 py-0.5 rounded text-[8.5px] font-black uppercase ${isCicilan ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800'}">${b.items[0].status}</span>` : ''}
                                <span class="text-xs font-black text-emerald-700 font-mono">Rp ${b.total.toLocaleString('id-ID')}</span>
                            </div>
                            <p class="text-[11px] font-bold text-slate-800 mt-1">${periods}</p>
                            <p class="text-[10px] text-slate-500">Tgl Bayar: <strong>${b.date}</strong> &bull; ${b.method}</p>
                        </div>
                        <button type="button" onclick="cetakKuitansiIds(${b.items[0].id}, '${ids}')" class="px-2.5 py-1.5 ${isMulti ? 'bg-blue-600 hover:bg-blue-700' : 'bg-slate-800 hover:bg-slate-900'} text-white rounded-lg text-[10.5px] font-bold inline-flex items-center gap-1 shrink-0 cursor-pointer">
                            <i class="fas ${isMulti ? 'fa-receipt' : 'fa-print'} text-[9px]"></i> ${isMulti ? 'Kuitansi Gabungan' : 'Cetak Kuitansi'}
                        </button>
                    </div>
                `;
            }).join('');

            Swal.fire({
                title: 'Pilih Kuitansi Pembayaran',
                width: 'min(95vw, 560px)',
                html: `
                    <div class="text-left font-sans space-y-3 overflow-x-hidden">
                        <div class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-[9.5px] font-bold text-slate-400 uppercase block">Warga / Domisili</span>
                                <span class="text-xs sm:text-sm font-black text-slate-900 uppercase truncate block">${name} (${house})</span>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-[9.5px] font-bold text-slate-400 uppercase block">Total {{ $currYear }}</span>
                                <span class="text-xs sm:text-sm font-black text-emerald-700 font-mono">Rp ${grandTotal.toLocaleString('id-ID')}</span>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <span class="text-[10px] font-extrabold text-blue-700 uppercase tracking-wider block">Daftar Kuitansi Sesuai Setoran</span>
                            <div class="space-y-1.5 max-h-72 overflow-y-auto pr-0.5">
                                ${batchCardsHtml}
                            </div>
                        </div>
                    </div>
                `,
                showConfirmButton: false,
                showCancelButton: true,
                cancelButtonText: 'Tutup',
                cancelButtonColor: '#64748b',
                customClass: { popup: 'rounded-2xl shadow-xl !p-3.5 sm:!p-5' }
            });
        }

        function cetakKuitansi(name, amount, date, programTitle, houseNumber, method, paymentId) {
            cetakKuitansiIds(paymentId, String(paymentId || ''));
        }

        function cetakKuitansiIds(paymentId, idsCsv) {
            if (!paymentId) {
                Swal.fire('Gagal', 'ID pembayaran tidak ditemukan.', 'error');
                return;
            }

            Swal.fire({
                title: 'Memuat Kuitansi Digital...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            const queryStr = (idsCsv && idsCsv.includes(',')) ? ('?ids=' + encodeURIComponent(idsCsv)) : '';
            fetch("{{ url('/portal-warga/kuitansi') }}/" + paymentId + queryStr, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(res => res.json())
                .then(data => {
                    if (data && data.status === 'success') {
                        const isPartial = (data.payment_status || '').toLowerCase().includes('cicilan');
                        const statusCls = isPartial
                            ? 'bg-amber-400/30 text-amber-100 border-amber-300/50'
                            : 'bg-emerald-400/25 text-emerald-100 border-emerald-300/40';
                        const breakdownHtml = (Array.isArray(data.breakdown) && data.breakdown.length > 1)
                            ? `<div class="pt-2 border-t border-slate-200 space-y-1">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Rincian Cakupan Bulan:</span>
                                    ${data.breakdown.map(b => `
                                        <div class="flex justify-between items-center text-[11px] bg-white px-2 py-1 rounded border border-slate-200/70">
                                            <span class="font-semibold text-slate-700">${b.period} <span class="text-[9px] uppercase font-bold ${(b.status || '') === 'Cicilan' ? 'text-amber-600' : 'text-emerald-600'}">(${b.status})</span></span>
                                            <span class="font-mono font-bold text-slate-900">${b.amount_formatted}</span>
                                        </div>
                                    `).join('')}
                               </div>`
                            : '';

                        Swal.fire({
                            title: '',
                            html: `
                                <div class="text-left font-sans select-text">
                                    <div class="bg-gradient-to-br from-[#0c2368] via-[#13389a] to-[#1d54d8] -mx-4 -mt-4 sm:-mx-5 sm:-mt-5 px-4 py-3.5 rounded-t-2xl text-white mb-3.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <img src="{{ asset('img/harvest_city.jpg') }}" alt="Harvest City" class="w-10 h-10 rounded-xl object-cover bg-white p-0.5 shadow-sm shrink-0">
                                                <div class="min-w-0">
                                                    <h4 class="font-bold text-sm leading-tight truncate">Kuitansi Resmi Kas RT</h4>
                                                    <p class="text-[10.5px] text-blue-100/90 truncate">${data.rt_label || 'RT 02 / RW 09'} &bull; Cluster Orchid E</p>
                                                </div>
                                            </div>
                                            <span class="px-2.5 py-0.5 ${statusCls} border text-[10px] font-bold rounded-full uppercase shrink-0">${(data.payment_status || 'LUNAS').toUpperCase()}</span>
                                        </div>
                                        <div class="mt-2.5 px-2.5 py-1 rounded-lg bg-white/10 border border-white/15 flex items-center justify-between text-[10.5px]">
                                            <span class="text-blue-100/80">No. Kuitansi</span>
                                            <span class="font-mono font-bold text-white tracking-wide">${data.receipt_no}</span>
                                        </div>
                                    </div>

                                    <div class="bg-slate-50 rounded-xl border border-slate-200/80 p-3 space-y-2 text-xs">
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Jenis Iuran</span><span class="font-bold text-slate-900 text-right">${data.title}</span></div>
                                        <div class="flex justify-between items-start gap-2"><span class="text-slate-500 shrink-0">Periode</span><span class="font-bold text-slate-900 text-right">${data.period_month}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Warga Pembayar</span><span class="font-bold text-slate-900 text-right">${data.payer_name}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Rumah / Blok</span><span class="font-bold text-slate-900">${data.house_number}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Tanggal Bayar</span><span class="font-bold text-slate-900">${data.payment_date}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Metode Bayar</span><span class="font-bold text-slate-900">${data.payment_method}</span></div>
                                        ${breakdownHtml}
                                        <div class="pt-2 border-t border-slate-200 flex justify-between items-center gap-2">
                                            <span class="text-slate-500">Disetujui Oleh</span>
                                            <span class="font-bold text-[#13389a] text-right">${data.verified_by} (${data.verified_role || 'Bendahara RT'})</span>
                                        </div>
                                        <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
                                            <span class="font-bold text-slate-700">Total Diterima</span>
                                            <span class="font-black text-emerald-600 font-mono text-base">${data.amount_formatted}</span>
                                        </div>
                                    </div>

                                    <div class="mt-3.5 flex items-center gap-2">
                                        <a href="${data.print_url || ('{{ url('/portal-warga/kuitansi') }}/' + paymentId + '?print=1')}" target="_blank" class="flex-1 py-2.5 px-3 rounded-xl bg-[#1d54d8] hover:bg-[#13389a] active:scale-[0.98] text-white text-xs font-bold text-center flex items-center justify-center gap-1.5 shadow-sm transition-all cursor-pointer">
                                            <i class="fas fa-print text-xs"></i> Cetak / Simpan PDF
                                        </a>
                                        <button type="button" onclick="Swal.close();" class="py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all cursor-pointer">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            `,
                            showCloseButton: false,
                            showConfirmButton: false,
                            customClass: { popup: 'rounded-2xl shadow-2xl p-4 sm:p-5 border border-slate-200 bg-white max-w-md w-full' }
                        });
                    } else {
                        Swal.fire('Gagal', 'Kuitansi tidak ditemukan.', 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Gagal memuat kuitansi dari server.', 'error');
                });
        }

        function kirimWa(name, phone) {
            Swal.fire({
                title: 'Kirim Pengingat WhatsApp',
                text: `Kirim pesan WhatsApp pengingat iuran RT kepada ${name}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#25D366',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fab fa-whatsapp"></i> Buka WhatsApp',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-lg shadow-xl' }
            }).then((res) => {
                if (res.isConfirmed) {
                    let cleanPhone = (phone || '').replace(/[^0-9]/g, '');
                    if (cleanPhone.startsWith('0')) {
                        cleanPhone = '62' + cleanPhone.substring(1);
                    } else if (cleanPhone.startsWith('8')) {
                        cleanPhone = '62' + cleanPhone;
                    }
                    window.open(`https://wa.me/${cleanPhone}?text=Halo%20${encodeURIComponent(name)},%20mengingatkan%20iuran%20RT%20bulan%20September%20sebesar%20Rp%2050.000.%20Terima%20kasih!`, '_blank');
                }
            });
        }

        let currentIuranFilter = 'all';

        function filterStatus(status, btnEl) {
            currentIuranFilter = status.toLowerCase();
            document.querySelectorAll('.filter-tab-btn').forEach(b => {
                b.className = 'filter-tab-btn px-2.5 h-full rounded text-[9.5px] font-black uppercase tracking-wider text-slate-500 hover:bg-white/60 transition-all whitespace-nowrap cursor-pointer';
            });
            if (btnEl) {
                btnEl.className = 'filter-tab-btn px-2.5 h-full rounded text-[9.5px] font-black uppercase tracking-wider bg-white text-slate-800 shadow-2xs transition-all whitespace-nowrap cursor-pointer';
            }
            applyIuranTableFilters();
        }

        function searchWargaTable() {
            applyIuranTableFilters();
        }

        function applyIuranTableFilters() {
            const query = (document.getElementById('search-warga')?.value || '').toLowerCase();
            const rows = document.querySelectorAll('#table-warga-iuran tbody tr.warga-row');

            rows.forEach(row => {
                const status = (row.getAttribute('data-status') || '').toLowerCase();
                const ekonomi = (row.getAttribute('data-ekonomi') || 'regular').toLowerCase();
                const search = (row.getAttribute('data-search') || row.innerText).toLowerCase();

                let matchFilter = false;
                if (currentIuranFilter === 'all') {
                    matchFilter = true;
                } else if (currentIuranFilter === 'regular') {
                    matchFilter = (ekonomi === 'regular' || ekonomi === '');
                } else if (currentIuranFilter === 'non reguler') {
                    matchFilter = (ekonomi === 'non reguler');
                } else {
                    matchFilter = (status === currentIuranFilter);
                }

                const matchQuery = (!query || search.includes(query));

                if (matchFilter && matchQuery) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
        }

        function bukaModalRekapStatusWarga() {
            const defaultYear = {{ (int) $currYear }};
            const currentYear = new Date().getFullYear();
            const minYear = Math.min(2024, defaultYear, currentYear - 2);
            const maxYear = Math.max(defaultYear, currentYear + 1);
            let optionsHtml = '';
            for (let y = maxYear; y >= minYear; y--) {
                optionsHtml += `<option value="${y}" ${y === defaultYear ? 'selected' : ''}>Tahun ${y}</option>`;
            }

            Swal.fire({
                title: 'Rekap Data Iuran Warga',
                html: `
                    <div class="text-left font-sans space-y-2.5">
                        <p class="text-xs text-slate-600">Pilih tahun rekapitulasi yang ingin dicetak dalam format PDF.</p>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Tahun Rekap</label>
                            <select id="rekap-year-select" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm font-bold text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                ${optionsHtml}
                            </select>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-file-pdf mr-1"></i> Buka Rekap PDF',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#0b63d6',
                cancelButtonColor: '#64748b',
                customClass: { popup: 'rounded-2xl shadow-xl' },
                preConfirm: () => document.getElementById('rekap-year-select')?.value || defaultYear
            }).then((result) => {
                if (result.isConfirmed) {
                    const yr = encodeURIComponent(result.value);
                    window.open(`{{ route('riwayat-kas.cetak-status-warga') }}?year=${yr}`, '_blank');
                }
            });
        }

        function exportPdf() {
            Swal.fire({
                title: 'Export Laporan PDF',
                text: 'Memproses laporan rekapitulasi iuran RT dalam bentuk file PDF...',
                icon: 'info',
                confirmButtonColor: '#4f46e5'
            });
        }

        // SweetAlert2 Flash Notifications
        @if(session('success') || session('error') || $errors->any())
            document.addEventListener('DOMContentLoaded', function () {
                @if(session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: @json(session('success')),
                        confirmButtonText: 'Selesai',
                        confirmButtonColor: '#2a2185',
                        timer: 3500,
                        timerProgressBar: true
                    });
                @elseif(session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Perhatian',
                        text: @json(session('error')),
                        confirmButtonText: 'Tutup',
                        confirmButtonColor: '#e11d48'
                    });
                @elseif($errors->any())
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: @json($errors->first()),
                        confirmButtonText: 'Tutup',
                        confirmButtonColor: '#e11d48'
                    });
                @endif
            });
        @endif
    </script>

    @include('iuran.partials.verifikasi-alokasi-script')
    @include('layouts.auto-reload')
</body>
</html>
