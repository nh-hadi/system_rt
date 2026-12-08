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
                    <div class="bg-[#0b63d6] rounded-lg p-4 sm:p-5 text-white shadow-sm mb-5 flex flex-col md:flex-row md:items-center justify-between gap-3.5 border border-[#0954b7]">
                        <div class="flex items-center gap-3 min-w-0">
                            <a href="{{ route('iuran.index') }}" class="w-9 h-9 bg-white/15 hover:bg-white/25 rounded-md flex items-center justify-center text-white transition-all border border-white/25 shrink-0" title="Kembali ke Daftar Iuran">
                                <i class="fas fa-arrow-left text-xs"></i>
                            </a>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="px-2 py-0.5 bg-white/20 text-white border border-white/30 rounded text-[9.5px] font-bold uppercase tracking-wider">
                                        VERIFIKASI BAYAR WARGA
                                    </span>
                                    <span class="text-xs text-blue-100 font-semibold">&bull; Periode {{ $iuran->type == 'Insidental' ? 'Sekali Bayar' : $iuran->type }}</span>
                                </div>
                                <h1 class="text-lg sm:text-2xl font-black text-white uppercase tracking-tight truncate">{{ $iuran->title }}</h1>
                                <p class="text-xs text-blue-100 font-medium mt-0.5">Nominal Tarif: Rp {{ number_format($iuran->amount, 0, ',', '.') }} per KK</p>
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
                            <select name="month" onchange="this.form.submit()" class="px-2.5 py-1.5 bg-white/15 hover:bg-white/25 text-white rounded-md text-xs font-bold border border-white/25 focus:outline-none cursor-pointer [&>option]:text-slate-800">
                                @foreach($bulanOptions as $mVal => $mLabel)
                                    <option value="{{ $mVal }}" {{ $curMonth === (string) $mVal ? 'selected' : '' }}>{{ $mLabel }}</option>
                                @endforeach
                            </select>
                            <select name="year" onchange="this.form.submit()" class="px-2.5 py-1.5 bg-white/15 hover:bg-white/25 text-white rounded-md text-xs font-bold border border-white/25 focus:outline-none cursor-pointer [&>option]:text-slate-800">
                                @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                                    <option value="{{ $y }}" {{ $curYear === $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </form>
                    </div>

                    @if($countPending > 0)
                        <!-- Pending Transfer Verification Banner Alert -->
                        <div class="bg-blue-600 rounded-lg p-3.5 text-white shadow-sm mb-5 flex flex-col sm:flex-row items-center justify-between gap-3 border border-blue-500">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-md bg-white/20 flex items-center justify-center font-bold text-base text-amber-300 shrink-0">
                                    <i class="fas fa-receipt animate-bounce"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black uppercase tracking-wider">{{ $countPending }} Bukti Transfer Menunggu Konfirmasi!</h4>
                                    <p class="text-[11px] text-blue-100 font-medium">Warga telah mengunggah struk transfer bank/QRIS. Harap segera konfirmasi.</p>
                                </div>
                            </div>
                            <button onclick="filterStatus('pending')" class="px-3.5 py-1.5 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-md font-black text-xs uppercase tracking-wider shadow-xs transition-all whitespace-nowrap cursor-pointer">
                                Tampilkan Bukti Transfer ({{ $countPending }})
                            </button>
                        </div>
                    @endif

                    <!-- Metric Summary Row (4 Compact Cards) -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 mb-5">
                        <div class="bg-white rounded-lg p-3.5 border border-slate-200 shadow-xs">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[9.5px] font-bold text-slate-400 uppercase tracking-wider">Nominal Tagihan</span>
                                <div class="w-6 h-6 rounded-md bg-blue-50 text-blue-600 flex items-center justify-center text-[11px]">
                                    <i class="fas fa-tag"></i>
                                </div>
                            </div>
                            <h3 class="text-base sm:text-lg font-black text-slate-800 font-mono">Rp {{ number_format($iuran->amount, 0, ',', '.') }}</h3>
                            <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Per Kartu Keluarga (KK)</p>
                        </div>

                        <div class="bg-white rounded-lg p-3.5 border border-emerald-200 bg-emerald-50/20 shadow-xs">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[9.5px] font-bold text-emerald-600 uppercase tracking-wider">Total Terkumpul</span>
                                <div class="w-6 h-6 rounded-md bg-emerald-100 text-emerald-700 flex items-center justify-center text-[11px]">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <h3 class="text-base sm:text-lg font-black text-emerald-700 font-mono">Rp {{ number_format($totalTerkumpul, 0, ',', '.') }}</h3>
                            <div class="w-full bg-emerald-100 rounded-full h-1 mt-1.5 overflow-hidden">
                                <div class="bg-emerald-500 h-1 rounded-full transition-all duration-500" style="width: {{ $totalKk > 0 ? round(($countLunas / $totalKk) * 100) : 0 }}%"></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg p-3.5 border border-blue-200 bg-blue-50/20 shadow-xs">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[9.5px] font-bold text-blue-600 uppercase tracking-wider">Menunggu Konfirmasi</span>
                                <div class="w-6 h-6 rounded-md bg-blue-100 text-blue-700 flex items-center justify-center text-[11px]">
                                    <i class="fas fa-file-invoice"></i>
                                </div>
                            </div>
                            <h3 class="text-base sm:text-lg font-black text-blue-700 font-mono">{{ $countPending }} Struk</h3>
                            <p class="text-[10px] text-blue-600 font-bold mt-0.5">Perlu Dikonfirmasi Pengurus</p>
                        </div>

                        <div class="bg-white rounded-lg p-3.5 border border-amber-200 bg-amber-50/20 shadow-xs">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[9.5px] font-bold text-amber-600 uppercase tracking-wider">Belum Pelunasan</span>
                                <div class="w-6 h-6 rounded-md bg-amber-100 text-amber-700 flex items-center justify-center text-[11px]">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                            <h3 class="text-base sm:text-lg font-black text-amber-700 font-mono">{{ $countBelum }} KK</h3>
                            <p class="text-[10px] text-amber-600 font-bold mt-0.5">Belum Bayar & Kirim Struk</p>
                        </div>
                    </div>

                    <!-- Search & Filter Controls -->
                    <div class="bg-white rounded-lg p-3 border border-slate-200 shadow-xs mb-5 flex flex-col md:flex-row items-center justify-between gap-3">
                        
                        <!-- Filter Tabs -->
                        <div class="flex h-8 p-0.5 bg-slate-100 rounded-md items-center w-full md:w-auto overflow-x-auto gap-1">
                            <button onclick="filterStatus('all', this)" id="btn-filter-all" class="filter-tab-btn px-2.5 h-full rounded text-[9.5px] font-black uppercase tracking-wider bg-white text-slate-800 shadow-2xs transition-all whitespace-nowrap cursor-pointer">
                                SEMUA ({{ $totalKk }})
                            </button>
                            <button onclick="filterStatus('mampu', this)" id="btn-filter-mampu" class="filter-tab-btn px-2.5 h-full rounded text-[9.5px] font-black uppercase tracking-wider text-slate-700 hover:bg-white/60 transition-all whitespace-nowrap cursor-pointer">
                                <span class="text-indigo-600 font-bold">●</span> MAMPU ({{ $kartuKeluargas->where('status_ekonomi', '!=', 'Kurang Mampu')->count() }})
                            </button>
                            <button onclick="filterStatus('kurang mampu', this)" id="btn-filter-kurang-mampu" class="filter-tab-btn px-2.5 h-full rounded text-[9.5px] font-black uppercase tracking-wider text-rose-600 hover:bg-white/60 transition-all whitespace-nowrap cursor-pointer">
                                <span class="text-rose-500 font-bold">●</span> KURANG MAMPU ({{ $kartuKeluargas->where('status_ekonomi', 'Kurang Mampu')->count() }})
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

                            // Ambil seluruh data pembayaran iuran status Lunas untuk program & tahun terpilih
                            $allPembayaranMatrix = \App\Models\PembayaranIuran::where('iuran_id', $iuran->id)
                                ->where('status', 'Lunas')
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
                                <a href="{{ route('riwayat-kas.cetak-status-warga') }}" target="_blank" class="px-2.5 sm:px-3 py-1.5 bg-[#0b63d6] hover:bg-blue-700 text-white rounded-md text-[11px] sm:text-xs font-bold transition-all shadow-xs inline-flex items-center gap-1.5 active:scale-95 whitespace-nowrap" title="Buka dan cetak rekapitulasi data IPL seluruh warga">
                                    <i class="fas fa-file-invoice text-xs"></i> Rekap Status Warga
                                </a>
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
                                            $house = trim($kk->house_number ?? '');
                                            $nomorRaw = trim($kk->nomor_rumah ?? ($kk->kepalaKeluarga?->nomor_rumah ?? ''));
                                            $blokRaw = trim($kk->blok ?? ($kk->kepalaKeluarga?->blok ?? ''));

                                            $blok = '-';
                                            $nr = '-';

                                            // 1. Ekstrak Nomor Rumah (N.R) - murni angka
                                            if (!empty($nomorRaw)) {
                                                $cleanNr = preg_replace('/^(?:no\.?|nomor)\s*/i', '', $nomorRaw);
                                                $nr = trim($cleanNr) ?: '-';
                                            } elseif (!empty($house)) {
                                                if (preg_match('/(?:no\.?|nomor)\s*([0-9A-Za-z\-]+)/i', $house, $mNr)) {
                                                    $nr = trim($mNr[1]);
                                                } elseif (preg_match('/[\/\s\-]+([0-9]+[A-Za-z]?)$/i', $house, $mNr)) {
                                                    $nr = trim($mNr[1]);
                                                }
                                            }

                                            // 2. Ekstrak Blok
                                            if (!empty($blokRaw)) {
                                                $cleanBlok = preg_replace('/^Blok\s+/i', '', $blokRaw);
                                                $blok = trim($cleanBlok) ?: '-';
                                            } elseif (!empty($house)) {
                                                $cleaned = preg_replace('/\s*(?:no\.?|nomor).*$/i', '', $house);
                                                $cleaned = preg_replace('/^Blok\s+/i', '', $cleaned);
                                                $parts = preg_split('/[\s\/\-]+/', trim($cleaned));
                                                $blok = !empty($parts[0]) ? trim($parts[0]) : trim($cleaned);
                                                if (empty($blok) || in_array(strtolower($blok), ['no', 'nomor'])) {
                                                    $blok = '-';
                                                }
                                            }
                                            $namaKepala = $kk->kepalaKeluarga?->name ?? ($kk->wargas->first()?->name ?? 'Warga');

                                            // Pembayaran KK ini di tahun berjalan
                                            $kkPem = $allPembayaranMatrix->where('kartu_keluarga_id', $kk->id);

                                            // Status pembayaran program spesifik saat ini
                                            $currentProgPem = $pembayarans->get($kk->id);
                                            $currentProgStatus = $currentProgPem ? $currentProgPem->status : 'Belum Lunas';

                                            $rowColor = $colorClasses[($matrixNo - 1) % count($colorClasses)];

                                            $monthsPaidCount = 0;
                                            $monthDates = [];
                                            foreach ($visibleMonths as $m) {
                                                $mShort = strtolower($namaBulanList[$m]);
                                                $mFull = strtolower($namaBulanFull[$m]);
                                                $mEn = $namaBulanEn[$m];

                                                $match = $kkPem->first(function($p) use ($m, $mShort, $mFull, $mEn, $currYear) {
                                                    $pm = strtolower($p->period_month ?? '');
                                                    if (str_contains($pm, $mShort) || str_contains($pm, $mFull) || str_contains($pm, $mEn)) return true;
                                                    if (empty(trim($pm)) && $p->payment_date) {
                                                        $d = \Carbon\Carbon::parse($p->payment_date);
                                                        return (int)$d->format('n') === $m && (int)$d->format('Y') === (int)$currYear;
                                                    }
                                                    return false;
                                                });

                                                if ($match) {
                                                    $monthsPaidCount++;
                                                    $pDate = $match->payment_date ? \Carbon\Carbon::parse($match->payment_date)->translatedFormat('j-M-y') : '1-okt-' . $yy;
                                                    $monthDates[$m] = strtolower($pDate);
                                                } else {
                                                    $monthDates[$m] = null;
                                                }
                                            }

                                            $isZeroPaid = ($monthsPaidCount === 0);
                                            $isFullPaid = ($curMonthFilter !== 'all') ? ($monthsPaidCount >= 1) : ($monthsPaidCount === 12);

                                            $filterData = match($currentProgStatus) {
                                                'Lunas' => 'lunas',
                                                'Pending' => 'pending',
                                                default => ($isZeroPaid ? 'belum' : 'lunas'),
                                            };
                                        @endphp
                                        <tr class="warga-row {{ $isZeroPaid ? 'baris-belum' : '' }}" data-status="{{ $filterData }}" data-ekonomi="{{ strtolower($kk->status_ekonomi ?? 'mampu') }}" data-search="{{ strtolower($namaKepala . ' ' . ($kk->kepalaKeluarga?->nik ?? '') . ' ' . $blok . ' ' . $nr . ' ' . ($kk->address ?? '') . ' ' . ($kk->status_ekonomi ?? 'mampu')) }}">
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
                                            </td>

                                            @foreach($visibleMonths as $m)
                                                @if(!empty($monthDates[$m]))
                                                    <td class="p-0.5">
                                                        <span class="inline-flex items-center gap-0.5 px-1 py-0.5 rounded font-extrabold text-[9.5px] bg-emerald-50 text-emerald-700 border border-emerald-200/80 shadow-2xs whitespace-nowrap">
                                                            <i class="fas fa-check text-[7px] text-emerald-500"></i>{{ $monthDates[$m] }}
                                                        </span>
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
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Lunas
                                                    </span>
                                                @elseif($isFullPaid)
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Lunas 12 Bln
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span> {{ $monthsPaidCount }} Bln
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- Aksi Catat Bayar / Kuitansi & Detail -->
                                            <td class="px-1 py-1">
                                                <div class="flex items-center justify-center gap-1">
                                                    <!-- Tombol Lihat Riwayat -->
                                                    <button type="button" onclick="lihatRiwayatWarga({{ $kk->id }}, '{{ addslashes($namaKepala) }}', '{{ addslashes($blok . ' ' . $nr) }}')" class="px-1.5 py-0.5 bg-slate-100 hover:bg-slate-200 active:scale-95 text-slate-700 rounded text-[9.5px] font-bold inline-flex items-center gap-0.5 border border-slate-200 shadow-2xs transition-all cursor-pointer whitespace-nowrap" title="Lihat riwayat iuran warga ini">
                                                        <i class="fas fa-eye text-[8px] text-[#0b63d6]"></i> Detail
                                                    </button>

                                                    @if($currentProgStatus === 'Pending')
                                                        @if($currentProgPem->proof_file)
                                                            <button type="button" onclick="viewProof('{{ asset('storage/' . $currentProgPem->proof_file) }}')" class="px-1.5 py-0.5 bg-indigo-50 hover:bg-indigo-100 active:scale-95 text-indigo-600 border border-indigo-200 rounded text-[9px] font-bold inline-flex items-center gap-0.5 cursor-pointer whitespace-nowrap" title="Lihat Struk">
                                                                <i class="fas fa-receipt text-[8px]"></i> Struk
                                                            </button>
                                                        @endif
                                                        <form action="{{ route('iuran.verify-payment', $currentProgPem->id) }}" method="POST" class="inline m-0">
                                                            @csrf
                                                            <button type="submit" class="px-2 py-0.5 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white rounded text-[9.5px] font-bold inline-flex items-center gap-0.5 shadow-2xs transition-all cursor-pointer whitespace-nowrap">
                                                                <i class="fas fa-check text-[8px]"></i> Verifikasi
                                                            </button>
                                                        </form>
                                                    @else
                                                        {{-- Tombol Kuitansi jika sudah ada setoran tercatat --}}
                                                        @if($currentProgStatus === 'Lunas' || $monthsPaidCount > 0)
                                                            @php
                                                                $latestPem = $kkPem->sortByDesc('payment_date')->first() ?? $currentProgPem;
                                                            @endphp
                                                            <button type="button" onclick="cetakKuitansi('{{ addslashes($namaKepala) }}', 'Rp {{ number_format($latestPem->amount_paid ?? $iuran->amount, 0, ',', '.') }}', '{{ $latestPem->payment_date ? \Carbon\Carbon::parse($latestPem->payment_date)->translatedFormat('d F Y') : date('d F Y') }}', '{{ addslashes($iuran->title) }}', '{{ addslashes($blok . ' ' . $nr) }}', '{{ addslashes($latestPem->payment_method ?? 'Cash') }}', '{{ $latestPem->id ?? 1 }}')" class="px-1.5 py-0.5 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white rounded text-[9.5px] font-bold inline-flex items-center gap-0.5 shadow-2xs transition-all cursor-pointer whitespace-nowrap" title="Cetak Kuitansi Terakhir">
                                                                <i class="fas fa-print text-[8px]"></i> Kuitansi
                                                            </button>
                                                        @endif

                                                        {{-- Tombol Catat Bayar (tetap tampil selama belum lunas 12 bulan penuh) --}}
                                                        @if(!$isFullPaid)
                                                            <button type="button" onclick="catatBayar({{ $kk->id }}, '{{ addslashes($namaKepala) }}', {{ $iuran->amount }})" class="px-2 py-0.5 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white rounded text-[9.5px] font-bold inline-flex items-center gap-0.5 shadow-2xs transition-all cursor-pointer whitespace-nowrap" title="Catat Bayar Iuran">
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
    <form id="form-catat-bayar" action="{{ route('iuran.store-payment', $iuran->id) }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="kartu_keluarga_id" id="pay-kk-id">
        <input type="hidden" name="amount_paid" id="pay-amount" value="{{ $iuran->amount }}">
        <input type="hidden" name="period_month" id="pay-period" value="{{ date('F Y') }}">
        <div id="pay-periods-container"></div>
        <input type="hidden" name="payment_date" id="pay-date" value="{{ date('Y-m-d') }}">
        <input type="hidden" name="payment_method" id="pay-method" value="Cash">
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

        const allPaymentsData = [
            @foreach($allPembayaranMatrix as $p)
                {
                    id: {{ $p->id }},
                    kk_id: {{ $p->kartu_keluarga_id }},
                    nama_iuran: @json($p->iuran?->title ?? 'Iuran Kas'),
                    periode: @json($p->period_month ?? '-'),
                    amount: {{ (float)($p->amount_paid ?? 0) }},
                    date: @json($p->payment_date ? \Carbon\Carbon::parse($p->payment_date)->translatedFormat('d M Y') : '-'),
                    method: @json($p->payment_method ?? 'Cash'),
                    status: @json($p->status ?? 'Lunas')
                },
            @endforeach
        ];

        const monthNamesIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const currentSystemYear = {{ date('Y') }};
        const defaultTarif = {{ (float)$iuran->amount }};

        // Helper untuk cek bulan apa saja yang sudah dibayar oleh suatu KK
        function getPaidMonthsForKk(kkId) {
            const userPayments = allPaymentsData.filter(p => p.kk_id === kkId && (p.status || '').toLowerCase() === 'lunas');
            const paidSet = new Set();
            userPayments.forEach(p => {
                const per = (p.periode || '').toLowerCase();
                monthNamesIndo.forEach((m, idx) => {
                    const mLower = m.toLowerCase();
                    const mShort = mLower.substring(0, 3);
                    if (per.includes(mLower) || per.includes(mShort)) {
                        paidSet.add(idx + 1);
                    }
                });
                if (p.date) {
                    // Cek juga berdasarkan tanggal bayar
                    const match = p.date.match(/(\d{1,2})\s+([a-zA-Z]+)\s+(\d{4})/);
                    if (match) {
                        const mStr = match[2].toLowerCase();
                        monthNamesIndo.forEach((m, idx) => {
                            if (m.toLowerCase().startsWith(mStr.substring(0, 3))) {
                                paidSet.add(idx + 1);
                            }
                        });
                    }
                }
            });
            return paidSet;
        }

        // Render HTML checklist 12 bulan
        function buildMonthChecklistHtml(kkId, prefix) {
            const paidMonths = getPaidMonthsForKk(kkId);
            let html = '<div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5 sm:gap-2 max-h-48 overflow-y-auto p-1.5 sm:p-2 bg-slate-50 rounded-xl border border-slate-200">';
            
            for (let m = 1; m <= 12; m++) {
                const mName = monthNamesIndo[m - 1];
                const labelPeriod = `${mName} ${currentSystemYear}`;
                const isPaid = paidMonths.has(m);

                if (isPaid) {
                    html += `
                        <label class="flex items-center gap-1 p-1.5 sm:p-2 rounded-lg bg-emerald-50/70 border border-emerald-200 cursor-not-allowed opacity-75 text-emerald-800 min-w-0">
                            <i class="fas fa-check-circle text-emerald-600 text-[11px] shrink-0"></i>
                            <span class="text-[10.5px] sm:text-[11px] font-bold line-through truncate">${mName.substring(0, 3)}</span>
                            <span class="text-[8px] bg-emerald-200 text-emerald-800 px-1 rounded font-black ml-auto shrink-0">LUNAS</span>
                        </label>
                    `;
                } else {
                    html += `
                        <label class="flex items-center gap-1 p-1.5 sm:p-2 rounded-lg bg-white border border-slate-300 hover:border-indigo-500 hover:bg-indigo-50/40 cursor-pointer transition-all shadow-sm min-w-0">
                            <input type="checkbox" name="${prefix}_months[]" value="${labelPeriod}" class="${prefix}-month-check w-3.5 h-3.5 text-indigo-600 rounded focus:ring-0 cursor-pointer shrink-0" onchange="updateMultiMonthTotal('${prefix}')">
                            <span class="text-[10.5px] sm:text-[11px] font-bold text-slate-800 truncate">${mName.substring(0, 3)}</span>
                            <span class="text-[8px] bg-rose-100 text-rose-700 px-1 rounded font-bold ml-auto shrink-0">Tunggak</span>
                        </label>
                    `;
                }
            }
            html += '</div>';
            return html;
        }

        // Hitung total bayar berdasarkan checklist yang aktif
        function updateMultiMonthTotal(prefix) {
            const checkboxes = document.querySelectorAll(`.${prefix}-month-check:checked`);
            const count = checkboxes.length;
            const amountInput = document.getElementById(`${prefix}-amount`);
            const countSpan = document.getElementById(`${prefix}-count-info`);
            
            const total = count * defaultTarif;
            if (amountInput) {
                amountInput.value = total;
            }
            if (countSpan) {
                countSpan.innerHTML = count > 0 
                    ? `<span class="text-indigo-600 font-bold">${count} Bulan</span> terpilih (Total: <span class="text-emerald-700 font-black">Rp ${total.toLocaleString('id-ID')}</span>)`
                    : `<span class="text-rose-500 font-medium">Pilih minimal 1 bulan yang akan dibayar</span>`;
            }
        }

        // Tombol aksi cepat: Pilih Semua Tunggakan / Batalkan Semua
        function toggleAllUnpaidMonths(prefix, selectAll) {
            const checkboxes = document.querySelectorAll(`.${prefix}-month-check`);
            checkboxes.forEach(cb => {
                cb.checked = selectAll;
            });
            updateMultiMonthTotal(prefix);
        }

        // Submit form dengan multi-bulan
        function submitMultiMonthForm(kkId, prefix) {
            const checkboxes = document.querySelectorAll(`.${prefix}-month-check:checked`);
            if (checkboxes.length === 0) {
                Swal.showValidationMessage('Silakan pilih minimal 1 bulan yang ingin dibayarkan!');
                return false;
            }

            const container = document.getElementById('pay-periods-container');
            container.innerHTML = '';
            
            const selectedMonths = [];
            checkboxes.forEach(cb => {
                selectedMonths.push(cb.value);
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'period_months[]';
                hiddenInput.value = cb.value;
                container.appendChild(hiddenInput);
            });

            const amountVal = document.getElementById(`${prefix}-amount`)?.value || (selectedMonths.length * defaultTarif);
            const methodVal = document.getElementById(`${prefix}-method`)?.value || 'Cash';
            const dateVal = document.getElementById(`${prefix}-date`)?.value || '{{ date('Y-m-d') }}';

            document.getElementById('pay-kk-id').value = kkId;
            document.getElementById('pay-amount').value = amountVal;
            document.getElementById('pay-method').value = methodVal;
            document.getElementById('pay-period').value = selectedMonths.join(', ');
            document.getElementById('pay-date').value = dateVal;

            document.getElementById('form-catat-bayar').submit();
            return true;
        }

        // 1. Modal Catat Pembayaran Baru (Akses Cepat dari Header)
        function bukaModalCatatGlobal() {
            let optionsHtml = allKkOptions.map(k => `<option value="${k.id}">${k.nama} (${k.alamat})</option>`).join('');
            const initialKkId = allKkOptions.length > 0 ? allKkOptions[0].id : null;

            Swal.fire({
                title: 'Catat Pembayaran Iuran',
                width: 'min(95vw, 520px)',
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

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Total Nominal Bayar (Rp) <span class="text-rose-500">*</span></label>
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
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                            <input type="date" id="swal-global-date" value="{{ date('Y-m-d') }}" class="w-full p-2.5 bg-slate-50 border border-slate-300 rounded-md text-xs font-bold text-slate-800 outline-none">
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
                updateMultiMonthTotal('swal-global');
            }
        }

        function onGlobalKkChange(kkId) {
            const wrapper = document.getElementById('swal-global-months-wrapper');
            if (wrapper) {
                wrapper.innerHTML = buildMonthChecklistHtml(parseInt(kkId), 'swal-global');
                updateMultiMonthTotal('swal-global');
            }
        }

        // 2. Modal Catat Pembayaran Per Baris (Ceklis Multi-Bulan & Tunggakan)
        function catatBayar(kkId, name, amount) {
            Swal.fire({
                title: 'Catat Pelunasan Iuran',
                width: 'min(95vw, 520px)',
                html: `
                    <div class="text-left space-y-3 font-sans w-full overflow-x-hidden">
                        <div class="p-2.5 sm:p-3 bg-emerald-50/80 rounded-md border border-emerald-200 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-[9.5px] font-bold text-emerald-600 uppercase block">Warga Pembayar</span>
                                <span class="text-xs sm:text-sm font-black text-slate-800 uppercase truncate block">${name}</span>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-[9.5px] font-bold text-slate-400 uppercase block">Tarif / Bulan</span>
                                <span class="text-xs font-black text-emerald-700">Rp ${defaultTarif.toLocaleString('id-ID')}</span>
                            </div>
                        </div>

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

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Total Nominal Bayar (Rp) <span class="text-rose-500">*</span></label>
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
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                            <input type="date" id="swal-row-date" value="{{ date('Y-m-d') }}" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-md text-xs font-bold text-slate-800 outline-none">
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

            // Otomatis centang bulan terpilih / berjalan jika belum lunas
            const currentMonthIdx = {{ ($selectedMonth ?? 'all') !== 'all' ? (int) $selectedMonth : (int) date('n') }};
            const currentCb = document.querySelector(`.swal-row-month-check[value="${monthNamesIndo[currentMonthIdx - 1]} ${currentSystemYear}"]`);
            if (currentCb) {
                currentCb.checked = true;
                updateMultiMonthTotal('swal-row');
            }
        }

        // 3. Modal Lihat Semua Data Pembayaran yang Dipilih (Per Warga)
        function lihatRiwayatWarga(kkId, name, house) {
            const userPayments = allPaymentsData.filter(p => p.kk_id === kkId);

            let rowsHtml = '';
            let totalBayar = 0;

            if (userPayments.length > 0) {
                userPayments.forEach((p, idx) => {
                    totalBayar += p.amount;
                    rowsHtml += `
                        <tr class="border-b border-slate-100">
                            <td class="py-2 px-2 text-center font-bold text-slate-500">${idx + 1}</td>
                            <td class="py-2 px-3 font-semibold text-slate-800">${p.nama_iuran}</td>
                            <td class="py-2 px-2 text-center font-medium text-slate-600">${p.periode}</td>
                            <td class="py-2 px-2 text-center text-slate-500">${p.date}</td>
                            <td class="py-2 px-2 text-center font-bold text-slate-600">${p.method}</td>
                            <td class="py-2 px-3 text-right font-black text-emerald-700">Rp ${p.amount.toLocaleString('id-ID')}</td>
                            <td class="py-2 px-2 text-center">
                                <span class="px-2 py-0.5 rounded text-[9.5px] font-black uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    ${p.status}
                                </span>
                            </td>
                        </tr>
                    `;
                });
            } else {
                rowsHtml = `
                    <tr>
                        <td colspan="7" class="py-6 text-center text-slate-400 font-semibold">
                            Belum ada riwayat pembayaran yang tercatat untuk warga ini di tahun {{ date('Y') }}.
                        </td>
                    </tr>
                `;
            }

            Swal.fire({
                title: 'Data Pembayaran Warga',
                html: `
                    <div class="text-left space-y-3 font-sans">
                        <div class="p-3 bg-blue-50/70 border border-blue-200 rounded-md flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-blue-600 uppercase block">Kepala Keluarga / Domisili</span>
                                <h4 class="text-sm font-black text-slate-900 uppercase">${name}</h4>
                                <p class="text-xs text-slate-500 font-semibold mt-0.5">${house}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] font-bold text-slate-500 uppercase block">Total Disetor ({{ date('Y') }})</span>
                                <span class="text-base font-black text-emerald-700">Rp ${totalBayar.toLocaleString('id-ID')}</span>
                            </div>
                        </div>

                        <div class="max-h-64 overflow-y-auto border border-slate-200 rounded-md">
                            <table class="w-full text-xs text-left">
                                <thead class="bg-slate-100 text-slate-600 uppercase text-[9.5px] font-bold sticky top-0 border-b border-slate-200">
                                    <tr>
                                        <th class="py-2 px-2 text-center">No</th>
                                        <th class="py-2 px-3">Program</th>
                                        <th class="py-2 px-2 text-center">Periode</th>
                                        <th class="py-2 px-2 text-center">Tgl Bayar</th>
                                        <th class="py-2 px-2 text-center">Metode</th>
                                        <th class="py-2 px-3 text-right">Nominal</th>
                                        <th class="py-2 px-2 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${rowsHtml}
                                </tbody>
                            </table>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <span class="text-[11px] text-slate-400">Total ${userPayments.length} transaksi pembayaran tercatat</span>
                            <button type="button" onclick="Swal.close(); catatBayar(${kkId}, '${name}', {{ $iuran->amount }});" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-bold inline-flex items-center gap-1 shadow-xs cursor-pointer">
                                <i class="fas fa-plus text-[10px]"></i> Catat Bayar Baru
                            </button>
                        </div>
                    </div>
                `,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#64748b',
                customClass: { popup: 'rounded-lg shadow-xl max-w-2xl' }
            });
        }

        function cetakKuitansi(name, amount, date, programTitle, houseNumber, method, paymentId) {
            if (!paymentId) {
                Swal.fire('Gagal', 'ID pembayaran tidak ditemukan.', 'error');
                return;
            }

            Swal.fire({
                title: 'Memuat Kuitansi Digital...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            fetch("{{ url('/portal-warga/kuitansi') }}/" + paymentId, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(res => res.json())
                .then(data => {
                    if (data && data.status === 'success') {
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
                                            <span class="px-2.5 py-0.5 bg-emerald-400/25 text-emerald-100 border border-emerald-300/40 text-[10px] font-bold rounded-full uppercase shrink-0">LUNAS</span>
                                        </div>
                                        <div class="mt-2.5 px-2.5 py-1 rounded-lg bg-white/10 border border-white/15 flex items-center justify-between text-[10.5px]">
                                            <span class="text-blue-100/80">No. Kuitansi</span>
                                            <span class="font-mono font-bold text-white tracking-wide">${data.receipt_no}</span>
                                        </div>
                                    </div>

                                    <div class="bg-slate-50 rounded-xl border border-slate-200/80 p-3 space-y-2 text-xs">
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Jenis Iuran</span><span class="font-bold text-slate-900 text-right">${data.title}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Periode</span><span class="font-bold text-slate-900">${data.period_month}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Warga Pembayar</span><span class="font-bold text-slate-900 text-right">${data.payer_name}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Rumah / Blok</span><span class="font-bold text-slate-900">${data.house_number}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Tanggal Bayar</span><span class="font-bold text-slate-900">${data.payment_date}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Metode Bayar</span><span class="font-bold text-slate-900">${data.payment_method}</span></div>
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
                                        <a href="{{ url('/portal-warga/kuitansi') }}/${paymentId}?print=1" target="_blank" class="flex-1 py-2.5 px-3 rounded-xl bg-[#1d54d8] hover:bg-[#13389a] active:scale-[0.98] text-white text-xs font-bold text-center flex items-center justify-center gap-1.5 shadow-sm transition-all cursor-pointer">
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
                const ekonomi = (row.getAttribute('data-ekonomi') || 'mampu').toLowerCase();
                const search = (row.getAttribute('data-search') || row.innerText).toLowerCase();

                let matchFilter = false;
                if (currentIuranFilter === 'all') {
                    matchFilter = true;
                } else if (currentIuranFilter === 'mampu') {
                    matchFilter = (ekonomi === 'mampu');
                } else if (currentIuranFilter === 'kurang mampu') {
                    matchFilter = (ekonomi === 'kurang mampu');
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

    @include('layouts.auto-reload')
</body>
</html>
