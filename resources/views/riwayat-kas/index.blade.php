<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kas & Laporan Keuangan RT - Sistem RT</title>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
</head>
<body class="bg-slate-50 min-h-screen">
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area (Full Width) -->
            <main class="content-area p-3.5 sm:p-5 w-full">
                <div class="w-full pb-24 md:pb-12">
                    @php
                        $activeCleanParams = [];
                        if (($periodType ?? 'all') === 'daily') {
                            $activeCleanParams['period_type'] = 'daily';
                            $activeCleanParams['date'] = $filterDate;
                        } elseif (($periodType ?? '') === 'monthly') {
                            $activeCleanParams['period_type'] = 'monthly';
                            $activeCleanParams['month'] = $filterMonth;
                            $activeCleanParams['year'] = $filterYear;
                        } elseif (($periodType ?? '') === 'yearly') {
                            $activeCleanParams['period_type'] = 'yearly';
                            $activeCleanParams['year'] = $filterYear;
                        }
                        if (request('search')) {
                            $activeCleanParams['search'] = request('search');
                        }
                    @endphp
                    
                    <!-- Ultra-Modern Digital Banking Hero Card -->
                    <div class="relative bg-gradient-to-br from-[#0c1322] via-[#0f233a] to-[#064e3b] rounded-3xl p-5 sm:p-7 text-white shadow-2xl shadow-emerald-950/40 mb-4 sm:mb-6 border border-emerald-500/20 z-30">
                        <!-- Hologram Ambient Glows (Isolated in clipped layer) -->
                        <div class="absolute inset-0 rounded-3xl overflow-hidden pointer-events-none">
                            <div class="absolute -right-12 -top-12 w-56 h-56 bg-emerald-400/20 rounded-full blur-3xl pointer-events-none"></div>
                            <div class="absolute -left-12 -bottom-12 w-56 h-56 bg-teal-500/15 rounded-full blur-3xl pointer-events-none"></div>
                        </div>

                        <!-- Card Top Bar: Chip, Brand & Action -->
                        <div class="relative z-20 flex items-center justify-between gap-3 mb-5">
                            <div class="flex items-center gap-3">
                                <!-- EMV Microchip Aesthetic -->
                                <div class="w-9 h-7 rounded-lg bg-gradient-to-tr from-amber-400 to-amber-200 border border-amber-300/60 shadow-inner flex items-center justify-center relative overflow-hidden shrink-0">
                                    <div class="w-full h-px bg-amber-600/60 absolute top-2"></div>
                                    <div class="w-full h-px bg-amber-600/60 absolute bottom-2"></div>
                                    <div class="h-full w-px bg-amber-600/60 absolute left-3"></div>
                                    <div class="h-full w-px bg-amber-600/60 absolute right-3"></div>
                                </div>
                                <div>
                                    <h2 class="text-xs sm:text-sm font-black text-white tracking-wide flex items-center gap-1.5">
                                        KAS DIGITAL RT 02 <span class="text-[9px] px-1.5 py-0.5 rounded bg-emerald-400/20 text-emerald-300 border border-emerald-400/30">ONLINE</span>
                                    </h2>
                                    <span class="text-[10px] text-emerald-200/70 font-medium">Cluster Orchid E • Harvest City</span>
                                </div>
                            </div>

                            <!-- Cetak PDF Dropdown -->
                            <div class="relative z-50" id="dropdown-cetak-wrapper">
                                <button type="button" onclick="toggleDropdownCetak()" class="px-3 sm:px-4 py-1.5 sm:py-2 bg-white/15 hover:bg-white/25 border border-white/25 text-white rounded-xl font-bold text-xs uppercase tracking-wider shadow-sm transition-all flex items-center gap-1.5 active:scale-95 cursor-pointer">
                                    <i class="fas fa-print text-amber-300 text-xs"></i>
                                    <span class="inline">Cetak PDF</span>
                                    <i class="fas fa-chevron-down text-[9px] text-slate-300 ml-0.5 transition-transform" id="dropdown-cetak-chevron"></i>
                                </button>

                                <!-- Dropdown Menu Options (High z-index, crisp shadow, fully responsive on mobile & desktop) -->
                                <div id="dropdown-cetak-menu" class="hidden absolute right-0 top-full mt-2 w-72 sm:w-80 bg-slate-950 border border-slate-700 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.85)] z-[9999] overflow-hidden py-1.5 text-slate-100 ring-1 ring-white/10 animate-fadeIn">
                                    <div class="px-4 py-2 border-b border-slate-800 text-[10px] font-black uppercase text-slate-400 tracking-wider flex items-center justify-between bg-slate-900">
                                        <span>Pilihan Dokumen Cetak</span>
                                        <i class="fas fa-file-lines text-slate-500"></i>
                                    </div>

                                    <a href="{{ route('riwayat-kas.cetak-pdf', array_merge($activeCleanParams, request('type') ? ['type' => request('type')] : [])) }}" target="_blank" class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold hover:bg-white/10 transition-colors text-slate-200 hover:text-white">
                                        <div class="w-8 h-8 rounded-xl bg-rose-500/20 text-rose-300 border border-rose-500/30 flex items-center justify-center text-sm shrink-0">
                                            <i class="fas fa-file-invoice-dollar"></i>
                                        </div>
                                        <div>
                                            <span class="block leading-tight font-extrabold">1. Laporan Kas RT (Arus Kas)</span>
                                            <span class="text-[10px] font-normal text-slate-400">Format resmi Buku Kas / Mutasi Kas</span>
                                        </div>
                                    </a>

                                    <button type="button" onclick="closeDropdownCetak(); openModalCetakPendapatan();" class="w-full flex items-center gap-3 px-4 py-2.5 text-xs font-bold hover:bg-white/10 transition-colors text-slate-200 hover:text-white text-left">
                                        <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 flex items-center justify-center text-sm shrink-0">
                                            <i class="fas fa-scale-balanced"></i>
                                        </div>
                                        <div>
                                            <span class="block leading-tight font-extrabold">2. Laporan Setoran IPL (Neraca)</span>
                                            <span class="text-[10px] font-normal text-slate-400">Rincian setoran IPL harian per warga</span>
                                        </div>
                                    </button>

                                    <a href="{{ route('riwayat-kas.cetak-status-warga') }}" target="_blank" class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold hover:bg-amber-500/10 transition-colors text-slate-200 hover:text-amber-200">
                                        <div class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-300 border border-amber-500/30 flex items-center justify-center text-sm shrink-0">
                                            <i class="fas fa-table-cells"></i>
                                        </div>
                                        <div>
                                            <span class="block leading-tight font-extrabold text-amber-300">3. Rekapitulasi Iuran (12 Bulan)</span>
                                            <span class="text-[10px] font-normal text-amber-200/70">Grid A4 Landscape Jan - Des</span>
                                        </div>
                                    </a>

                                    <a href="{{ route('warga.cetak-data') }}" target="_blank" class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold hover:bg-blue-500/10 transition-colors text-slate-200 hover:text-blue-200 border-t border-slate-800">
                                        <div class="w-8 h-8 rounded-xl bg-blue-500/20 text-blue-300 border border-blue-500/30 flex items-center justify-center text-sm shrink-0">
                                            <i class="fas fa-id-card"></i>
                                        </div>
                                        <div>
                                            <span class="block leading-tight font-extrabold text-blue-300">4. Data Kependudukan & Kas Warga</span>
                                            <span class="text-[10px] font-normal text-blue-200/70">Master data warga lengkap & KPI</span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Center Balance Display (App-like with Toggle Visibility) -->
                        <div class="relative z-10 my-2">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-extrabold tracking-widest text-emerald-200/80 uppercase">Total Saldo Kas RT</span>
                                <button type="button" onclick="toggleSaldoKasVisibility()" class="text-emerald-300/80 hover:text-white transition-colors" title="Sembunyikan/Tampilkan Saldo">
                                    <i class="fas fa-eye text-xs" id="icon-eye-saldo"></i>
                                </button>
                            </div>
                            <div class="flex items-baseline gap-2 mt-1">
                                <h1 class="text-2xl sm:text-4xl font-black text-white font-mono tracking-tight" id="text-saldo-kas">
                                    Rp {{ number_format($saldoKas ?? 0, 0, ',', '.') }}
                                </h1>
                                <h1 class="text-2xl sm:text-4xl font-black text-white font-mono tracking-tight hidden" id="text-saldo-kas-hidden">
                                    Rp ••••••••
                                </h1>
                            </div>
                        </div>

                        <!-- Bottom Stats Pills: Masuk & Keluar -->
                        <div class="relative z-10 grid grid-cols-2 gap-2 sm:gap-3 mt-4 pt-4 border-t border-white/10">
                            <div class="flex items-center gap-2.5 p-2.5 sm:p-3 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition-colors">
                                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-400/20 text-emerald-300 border border-emerald-400/30 flex items-center justify-center text-xs sm:text-sm shrink-0 shadow-inner">
                                    <i class="fas fa-arrow-down-left"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[8.5px] sm:text-[9.5px] font-extrabold uppercase text-emerald-300 tracking-wider block truncate">Total Pemasukan</span>
                                    <span class="text-xs sm:text-base font-black text-white font-mono truncate block">+Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5 p-2.5 sm:p-3 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition-colors">
                                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-rose-400/20 text-rose-300 border border-rose-400/30 flex items-center justify-center text-xs sm:text-sm shrink-0 shadow-inner">
                                    <i class="fas fa-arrow-up-right"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[8.5px] sm:text-[9.5px] font-extrabold uppercase text-rose-300 tracking-wider block truncate">Total Pengeluaran</span>
                                    <span class="text-xs sm:text-base font-black text-rose-200 font-mono truncate block">-Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fintech Mobile Quick Actions (Sleek App-like Action Hub) -->
                    <div class="grid grid-cols-2 gap-3 mb-4 sm:mb-6">
                        <button onclick="openTransaksiModal('pemasukan')" class="p-3.5 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-slate-950 rounded-2xl font-black text-xs uppercase tracking-wider shadow-lg shadow-emerald-500/20 transition-all flex items-center justify-center gap-2 active:scale-95 cursor-pointer">
                            <div class="w-7 h-7 rounded-xl bg-slate-950/20 flex items-center justify-center text-slate-950 text-xs shadow-inner">
                                <i class="fas fa-plus"></i>
                            </div>
                            <span>+ Pemasukan</span>
                        </button>
                        <button onclick="openTransaksiModal('pengeluaran')" class="p-3.5 bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-500 hover:to-pink-500 text-white rounded-2xl font-black text-xs uppercase tracking-wider shadow-lg shadow-rose-600/20 transition-all flex items-center justify-center gap-2 active:scale-95 cursor-pointer">
                            <div class="w-7 h-7 rounded-xl bg-white/20 flex items-center justify-center text-white text-xs shadow-inner">
                                <i class="fas fa-minus"></i>
                            </div>
                            <span>- Pengeluaran</span>
                        </button>
                    </div>

                    <!-- Filter Rekap Periode & Search Panel -->
                    <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-slate-200/80 shadow-sm mb-4 sm:mb-6">
                        <form method="GET" action="{{ route('riwayat-kas.index') }}" id="filter-kas-form" onsubmit="prepareCleanFilterSubmit(event)">
                            <input type="hidden" name="period_type" id="input-period-type" value="{{ $periodType ?? 'all' }}">
                            @if(request('type'))
                                <input type="hidden" name="type" value="{{ request('type') }}">
                            @endif

                            <!-- Period Filter Tabs (Smooth Horizontal Scroll on Mobile) -->
                            <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100 flex-wrap">
                                <div class="w-full lg:w-auto">
                                    <span class="text-[9.5px] font-black tracking-wider text-slate-400 uppercase block mb-1.5">
                                        <i class="fas fa-calendar-alt text-indigo-500 mr-1"></i> Periode Rekap
                                    </span>
                                    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 max-w-full">
                                        <button type="button" onclick="setPeriodType('all')" id="tab-period-all" 
                                            class="period-tab-btn px-3 py-1.5 rounded-xl text-[11px] font-bold transition-all whitespace-nowrap {{ ($periodType ?? 'all') === 'all' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                            Semua
                                        </button>
                                        <button type="button" onclick="setPeriodType('daily')" id="tab-period-daily" 
                                            class="period-tab-btn px-3 py-1.5 rounded-xl text-[11px] font-bold transition-all whitespace-nowrap {{ ($periodType ?? '') === 'daily' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                            Harian
                                        </button>
                                        <button type="button" onclick="setPeriodType('monthly')" id="tab-period-monthly" 
                                            class="period-tab-btn px-3 py-1.5 rounded-xl text-[11px] font-bold transition-all whitespace-nowrap {{ ($periodType ?? '') === 'monthly' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                            Bulanan
                                        </button>
                                        <button type="button" onclick="setPeriodType('yearly')" id="tab-period-yearly" 
                                            class="period-tab-btn px-3 py-1.5 rounded-xl text-[11px] font-bold transition-all whitespace-nowrap {{ ($periodType ?? '') === 'yearly' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                            Tahunan
                                        </button>
                                    </div>
                                </div>

                                <!-- Dynamic Input Sesuai Periode -->
                                <div class="flex items-center gap-2 flex-wrap w-full lg:w-auto">
                                    <!-- Input Per Hari -->
                                    <div id="field-daily" class="{{ ($periodType ?? '') === 'daily' ? '' : 'hidden' }} flex items-center gap-1.5">
                                        <input type="date" name="date" id="input-filter-date" value="{{ $filterDate ?? date('Y-m-d') }}" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 outline-none focus:border-indigo-500 focus:bg-white">
                                    </div>

                                    <!-- Input Per Bulan -->
                                    <div id="field-monthly" class="{{ ($periodType ?? '') === 'monthly' ? '' : 'hidden' }} flex items-center gap-1.5 flex-wrap">
                                        @php
                                            $namaBulanList = [
                                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                            ];
                                        @endphp
                                        <select name="month" id="select-filter-month" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 outline-none focus:border-indigo-500">
                                            @foreach($namaBulanList as $mNum => $mName)
                                                <option value="{{ $mNum }}" {{ (int)($filterMonth ?? date('n')) === $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                                            @endforeach
                                        </select>
                                        <select name="year" id="select-year-monthly" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 outline-none focus:border-indigo-500">
                                            @foreach(($availableYears ?? [date('Y')]) as $yr)
                                                <option value="{{ $yr }}" {{ (int)($filterYear ?? date('Y')) === (int)$yr ? 'selected' : '' }}>{{ $yr }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Input Per Tahun -->
                                    <div id="field-yearly" class="{{ ($periodType ?? '') === 'yearly' ? '' : 'hidden' }} flex items-center gap-1.5">
                                        <select id="select-year-yearly" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 outline-none focus:border-indigo-500">
                                            @foreach(($availableYears ?? [date('Y')]) as $yr)
                                                <option value="{{ $yr }}" {{ (int)($filterYear ?? date('Y')) === (int)$yr ? 'selected' : '' }}>{{ $yr }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Tombol Terapkan & Reset -->
                                    <button type="submit" class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition-all flex items-center gap-1 active:scale-95 cursor-pointer">
                                        <i class="fas fa-check text-[10px]"></i> Terapkan
                                    </button>
                                    @if(($periodType ?? 'all') !== 'all' || request('type') || request('search'))
                                        <a href="{{ route('riwayat-kas.index') }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition-all" title="Reset Filter">
                                            <i class="fas fa-undo text-[10px]"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <!-- Filter Jenis Mutasi Pill & Search Input -->
                            <div class="flex flex-col md:flex-row items-center justify-between gap-3 pt-3">
                                <div class="flex h-9 p-1 bg-slate-100 rounded-xl items-center w-full md:w-auto overflow-x-auto gap-1">
                                    <a href="{{ route('riwayat-kas.index', $activeCleanParams) }}" class="px-3 h-full rounded-lg text-[10px] font-black uppercase tracking-wider {{ !request('type') ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:bg-white/50' }} flex items-center whitespace-nowrap transition-all">
                                        SEMUA ({{ count($kasList) }})
                                    </a>
                                    <a href="{{ route('riwayat-kas.index', array_merge($activeCleanParams, ['type' => 'Pemasukan'])) }}" class="px-3 h-full rounded-lg text-[10px] font-black uppercase tracking-wider {{ request('type') == 'Pemasukan' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:bg-white/50' }} flex items-center whitespace-nowrap transition-all">
                                        MASUK ({{ $kasList->where('type', 'Pemasukan')->count() }})
                                    </a>
                                    <a href="{{ route('riwayat-kas.index', array_merge($activeCleanParams, ['type' => 'Pengeluaran'])) }}" class="px-3 h-full rounded-lg text-[10px] font-black uppercase tracking-wider {{ request('type') == 'Pengeluaran' ? 'bg-white text-rose-600 shadow-sm' : 'text-slate-500 hover:bg-white/50' }} flex items-center whitespace-nowrap transition-all">
                                        KELUAR ({{ $kasList->where('type', 'Pengeluaran')->count() }})
                                    </a>
                                </div>

                                <!-- Search Input -->
                                <div class="relative w-full md:w-72">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-search text-slate-400 text-xs"></i>
                                    </div>
                                    <input type="text" name="search" value="{{ request('search') }}" id="search-kas" onkeyup="searchKasTable()" placeholder="Cari transaksi kas..." class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold outline-none focus:border-indigo-600 focus:bg-white transition-all">
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Banner Indikator Rekap Aktif -->
                    @if(($periodType ?? 'all') !== 'all')
                        <div class="bg-gradient-to-r from-indigo-50 via-teal-50 to-emerald-50 border border-indigo-200/80 rounded-2xl p-3.5 sm:p-5 mb-4 sm:mb-6 flex flex-col md:flex-row items-center justify-between gap-3 shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-bold text-sm sm:text-lg shadow-sm flex-shrink-0">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[9px] font-black uppercase tracking-wider px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded-md">
                                            Rekap Aktif
                                        </span>
                                        <strong class="text-xs text-slate-800 font-extrabold">
                                            @if($periodType === 'daily')
                                                {{ \Carbon\Carbon::parse($filterDate)->translatedFormat('d F Y') }}
                                            @elseif($periodType === 'monthly')
                                                {{ \Carbon\Carbon::create($filterYear, $filterMonth, 1)->translatedFormat('F Y') }}
                                            @elseif($periodType === 'yearly')
                                                Tahun {{ $filterYear }}
                                            @endif
                                        </strong>
                                    </div>
                                    <p class="text-[11px] text-slate-600 font-medium mt-0.5">
                                        <span class="text-emerald-600 font-bold">+Rp {{ number_format($filteredPemasukan ?? 0, 0, ',', '.') }}</span> • 
                                        <span class="text-rose-600 font-bold">-Rp {{ number_format($filteredPengeluaran ?? 0, 0, ',', '.') }}</span>
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('riwayat-kas.cetak-pdf', array_merge($activeCleanParams, request('type') ? ['type' => request('type')] : [])) }}" target="_blank" class="w-full md:w-auto px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition-all flex items-center justify-center gap-1.5 active:scale-95">
                                <i class="fas fa-print text-[11px]"></i>
                                <span>Cetak PDF</span>
                            </a>
                        </div>
                    @endif

                    <!-- DATA TABLE & MOBILE CARDS KAS -->
                    <div class="space-y-3 mb-8">
                        <!-- Section Title Bar -->
                        <div class="flex items-center justify-between px-1">
                            <div>
                                <h3 class="text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Mutasi Transaksi
                                </h3>
                                <p class="text-[10px] text-slate-400 font-medium">Riwayat uang masuk & keluar kas RT</p>
                            </div>
                            <span class="text-[10px] font-extrabold text-indigo-700 bg-indigo-50 border border-indigo-200/80 px-2.5 py-1 rounded-full shadow-xs">
                                {{ $kasList->count() }} Transaksi
                            </span>
                        </div>

                        <!-- DESKTOP TABLE VIEW (md and above) -->
                        <div class="hidden md:block bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs" id="table-kas">
                                    <thead>
                                        <tr class="text-[9.5px] font-black text-slate-400 uppercase tracking-wider bg-slate-50/80 border-b border-slate-100">
                                            <th class="py-3.5 px-6">Tanggal</th>
                                            <th class="py-3.5 px-4">Kategori Transaksi</th>
                                            <th class="py-3.5 px-4">Keterangan Rincian</th>
                                            <th class="py-3.5 px-4">Pencatat</th>
                                            <th class="py-3.5 px-4">Jenis</th>
                                            <th class="py-3.5 px-6 text-right">Nominal (Rp)</th>
                                            <th class="py-3.5 px-6 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                        @forelse($kasList as $kas)
                                            <tr class="row-kas type-{{ strtolower($kas->type) }} hover:bg-slate-50/80 transition-colors">
                                                <td class="py-3.5 px-6 font-mono text-slate-600 font-bold">
                                                    {{ $kas->transaction_date?->format('d M Y') }}
                                                </td>
                                                <td class="py-3.5 px-4">
                                                    <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 border border-indigo-200/60 rounded-lg text-[9.5px] font-bold inline-block">
                                                        {{ $kas->category }}
                                                    </span>
                                                </td>
                                                <td class="py-3.5 px-4 font-bold text-slate-800 max-w-xs truncate" title="{{ $kas->description }}">
                                                    {{ $kas->description }}
                                                </td>
                                                <td class="py-3.5 px-4 text-slate-600 font-semibold">{{ $kas->creator?->name ?? 'Pengurus RT' }}</td>
                                                <td class="py-3.5 px-4">
                                                    <span class="px-2.5 py-1 {{ $kas->type == 'Pemasukan' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : 'bg-rose-50 text-rose-700 border border-rose-200/60' }} rounded-lg font-black text-[9px] uppercase tracking-wider">
                                                        {{ $kas->type == 'Pemasukan' ? '+ PEMASUKAN' : '- PENGELUARAN' }}
                                                    </span>
                                                </td>
                                                <td class="py-3.5 px-6 text-right font-black {{ $kas->type == 'Pemasukan' ? 'text-emerald-600' : 'text-rose-600' }} font-mono text-sm">
                                                    {{ $kas->type == 'Pemasukan' ? '+' : '-' }} Rp {{ number_format($kas->amount, 0, ',', '.') }}
                                                </td>
                                                <td class="py-3.5 px-6 text-center">
                                                    <div class="flex items-center justify-center gap-1.5">
                                                        <button type="button" 
                                                                data-id="{{ $kas->id }}"
                                                                data-type="{{ $kas->type }}"
                                                                data-category="{{ $kas->category }}"
                                                                data-amount="{{ $kas->amount }}"
                                                                data-date="{{ $kas->transaction_date ? \Carbon\Carbon::parse($kas->transaction_date)->format('Y-m-d') : date('Y-m-d') }}"
                                                                data-description="{{ $kas->description }}"
                                                                onclick="showKasEdit(this)"
                                                                title="Edit Transaksi Kas" 
                                                                class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 flex items-center justify-center text-xs transition-colors">
                                                            <i class="fas fa-pen"></i>
                                                        </button>
                                                        <form id="form-delete-kas-{{ $kas->id }}" action="{{ route('riwayat-kas.destroy', $kas->id) }}" method="POST" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" onclick="confirmDeleteKas({{ $kas->id }}, '{{ addslashes($kas->category) }}')" title="Batalkan / Hapus Transaksi" class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center text-xs transition-colors">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="py-12 text-center text-slate-400">
                                                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-lg">
                                                        <i class="fas fa-inbox"></i>
                                                    </div>
                                                    <span class="font-bold text-xs text-slate-500">Belum Ada Transaksi Kas Dicatat</span>
                                                    <p class="text-[11px] text-slate-400 mt-0.5">Silakan catat pemasukan atau pengeluaran kas pertama</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- MOBILE TRANSACTION FEED (Ultra-Modern Fintech Feed) -->
                        <div class="block md:hidden space-y-2.5" id="cards-kas">
                            @forelse($kasList as $kas)
                                <div class="card-kas row-kas type-{{ strtolower($kas->type) }} bg-white rounded-2xl p-4 border border-slate-200/80 shadow-[0_2px_8px_rgba(0,0,0,0.04)] hover:border-indigo-200 transition-all duration-200">
                                    <!-- Top Row: Icon + Details + Amount -->
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-start gap-3 min-w-0">
                                            <!-- Squircle Icon -->
                                            <div class="w-11 h-11 rounded-2xl {{ $kas->type == 'Pemasukan' ? 'bg-gradient-to-tr from-emerald-500/15 to-teal-500/25 text-emerald-600 border border-emerald-300/40' : 'bg-gradient-to-tr from-rose-500/15 to-pink-500/25 text-rose-600 border border-rose-300/40' }} flex items-center justify-center text-base shrink-0 shadow-xs">
                                                <i class="{{ $kas->type == 'Pemasukan' ? 'fas fa-arrow-down-left' : 'fas fa-arrow-up-right' }}"></i>
                                            </div>

                                            <!-- Transaction Title & Category -->
                                            <div class="min-w-0">
                                                <h4 class="text-xs font-black text-slate-800 leading-tight line-clamp-1">
                                                    {{ $kas->description }}
                                                </h4>
                                                <div class="flex items-center gap-1.5 mt-1 flex-wrap">
                                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-extrabold text-[9px] border border-slate-200/60">
                                                        {{ $kas->category }}
                                                    </span>
                                                    <span class="text-[10px] text-slate-400 font-semibold">
                                                        {{ $kas->transaction_date?->format('d M Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Nominal Pill -->
                                        <div class="text-right shrink-0">
                                            <span class="inline-block px-2.5 py-1 rounded-xl font-mono text-xs font-black {{ $kas->type == 'Pemasukan' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80' : 'bg-rose-50 text-rose-700 border border-rose-200/80' }}">
                                                {{ $kas->type == 'Pemasukan' ? '+' : '-' }}Rp {{ number_format($kas->amount, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Bottom Row: Metadata & Quick Action Buttons -->
                                    <div class="flex items-center justify-between pt-2.5 mt-2.5 border-t border-slate-100 text-[10px]">
                                        <span class="text-slate-400 font-medium flex items-center gap-1">
                                            <i class="fas fa-user-circle text-slate-300 text-xs"></i>
                                            <span class="truncate max-w-[130px]">{{ $kas->creator?->name ?? 'Pengurus RT' }}</span>
                                        </span>

                                        <div class="flex items-center gap-1.5">
                                            <button type="button" 
                                                    data-id="{{ $kas->id }}"
                                                    data-type="{{ $kas->type }}"
                                                    data-category="{{ $kas->category }}"
                                                    data-amount="{{ $kas->amount }}"
                                                    data-date="{{ $kas->transaction_date ? \Carbon\Carbon::parse($kas->transaction_date)->format('Y-m-d') : date('Y-m-d') }}"
                                                    data-description="{{ $kas->description }}"
                                                    onclick="showKasEdit(this)"
                                                    class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 font-bold flex items-center gap-1 active:scale-95 transition-all">
                                                <i class="fas fa-pen text-[8.5px]"></i> Edit
                                            </button>
                                            <button type="button" 
                                                    onclick="confirmDeleteKas({{ $kas->id }}, '{{ addslashes($kas->category) }}')" 
                                                    class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 font-bold flex items-center gap-1 active:scale-95 transition-all">
                                                <i class="fas fa-trash-alt text-[8.5px]"></i> Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-white rounded-2xl p-8 text-center border border-slate-200/80">
                                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-400 flex items-center justify-center mx-auto mb-2.5 text-lg">
                                        <i class="fas fa-receipt"></i>
                                    </div>
                                    <span class="font-bold text-xs text-slate-700">Belum Ada Transaksi Kas</span>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Silakan catat pemasukan atau pengeluaran kas pertama</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- Hidden Form For Modal Post -->
    <form id="form-create-kas" action="{{ route('riwayat-kas.store') }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="type" id="input-kas-type">
        <input type="hidden" name="category" id="input-kas-category">
        <input type="hidden" name="amount" id="input-kas-amount">
        <input type="hidden" name="transaction_date" id="input-kas-date" value="{{ date('Y-m-d') }}">
        <input type="hidden" name="description" id="input-kas-description">
    </form>

    <form id="form-update-kas" action="" method="POST" class="hidden">
        @csrf
        @method('PUT')
        <input type="hidden" name="type" id="edit-kas-type">
        <input type="hidden" name="category" id="edit-kas-category">
        <input type="hidden" name="amount" id="edit-kas-amount">
        <input type="hidden" name="transaction_date" id="edit-kas-date">
        <input type="hidden" name="description" id="edit-kas-description">
    </form>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function openTransaksiModal(type) {
            const isPemasukan = type === 'pemasukan';
            const title = isPemasukan ? 'Catat Pemasukan Kas RT' : 'Catat Pengeluaran Kas RT';
            const color = isPemasukan ? '#10b981' : '#ef4444';

            Swal.fire({
                title: title,
                html: `
                    <div class="text-left space-y-3 font-sans">
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Kategori Transaksi</label>
                            <input type="text" id="swal-kategori" placeholder="Contoh: Iuran Bulanan / Honor Satpam" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Nominal (Rp)</label>
                            <input type="number" id="swal-nominal" placeholder="Contoh: 150000" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Keterangan Transaksi</label>
                            <textarea id="swal-keterangan" rows="2" placeholder="Tulis rincian pengeluaran/pemasukan..." class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 outline-none"></textarea>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: color,
                cancelButtonColor: '#64748b',
                confirmButtonText: isPemasukan ? '<i class="fas fa-plus-circle"></i> Simpan Pemasukan' : '<i class="fas fa-minus-circle"></i> Simpan Pengeluaran',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('input-kas-type').value = isPemasukan ? 'Pemasukan' : 'Pengeluaran';
                    document.getElementById('input-kas-category').value = document.getElementById('swal-kategori').value || 'Operasional';
                    document.getElementById('input-kas-amount').value = document.getElementById('swal-nominal').value || 0;
                    document.getElementById('input-kas-description').value = document.getElementById('swal-keterangan').value || '';
                    document.getElementById('form-create-kas').submit();
                }
            });
        }

        function showKasEdit(btn) {
            const data = {
                id: btn.getAttribute('data-id'),
                type: btn.getAttribute('data-type') || 'Pemasukan',
                category: btn.getAttribute('data-category') || '',
                amount: btn.getAttribute('data-amount') || '0',
                date: btn.getAttribute('data-date') || '',
                description: btn.getAttribute('data-description') || ''
            };

            Swal.fire({
                title: 'Edit Transaksi Kas RT',
                html: `
                    <div class="text-left space-y-3 font-sans">
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Jenis Transaksi</label>
                            <select id="swal-edit-type" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                                <option value="Pemasukan" ${data.type === 'Pemasukan' ? 'selected' : ''}>+ PEMASUKAN</option>
                                <option value="Pengeluaran" ${data.type === 'Pengeluaran' ? 'selected' : ''}>- PENGELUARAN</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Kategori Transaksi</label>
                            <input type="text" id="swal-edit-kategori" value="${data.category}" placeholder="Contoh: Iuran Bulanan / Honor Satpam" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Nominal (Rp)</label>
                            <input type="number" id="swal-edit-nominal" value="${parseInt(data.amount)}" placeholder="Contoh: 150000" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Tanggal Transaksi</label>
                            <input type="date" id="swal-edit-tanggal" value="${data.date}" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Keterangan Rincian</label>
                            <textarea id="swal-edit-keterangan" rows="2" placeholder="Tulis rincian transaksi..." class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 outline-none">${data.description}</textarea>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-save"></i> Simpan Perubahan',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('form-update-kas');
                    form.action = `/riwayat-kas/update/${data.id}`;
                    document.getElementById('edit-kas-type').value = document.getElementById('swal-edit-type').value;
                    document.getElementById('edit-kas-category').value = document.getElementById('swal-edit-kategori').value;
                    document.getElementById('edit-kas-amount').value = document.getElementById('swal-edit-nominal').value;
                    document.getElementById('edit-kas-date').value = document.getElementById('swal-edit-tanggal').value;
                    document.getElementById('edit-kas-description').value = document.getElementById('swal-edit-keterangan').value;
                    form.submit();
                }
            });
        }

        function confirmDeleteKas(id, title) {
            Swal.fire({
                title: 'Batalkan / Hapus Transaksi Kas?',
                text: `Transaksi "${title}" akan dibatalkan & dihapus secara permanen dari buku kas RT.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash-alt"></i> Ya, Batalkan & Hapus',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`form-delete-kas-${id}`).submit();
                }
            });
        }

        function setPeriodType(type) {
            document.getElementById('input-period-type').value = type;

            document.querySelectorAll('.period-tab-btn').forEach(btn => {
                btn.className = 'period-tab-btn px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-slate-100 text-slate-600 hover:bg-slate-200';
            });

            const activeTab = document.getElementById(`tab-period-${type}`);
            if (activeTab) {
                activeTab.className = 'period-tab-btn px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-indigo-600 text-white shadow-sm';
            }

            const fieldDaily = document.getElementById('field-daily');
            const fieldMonthly = document.getElementById('field-monthly');
            const fieldYearly = document.getElementById('field-yearly');

            fieldDaily.classList.add('hidden');
            fieldMonthly.classList.add('hidden');
            fieldYearly.classList.add('hidden');

            if (type === 'daily') {
                fieldDaily.classList.remove('hidden');
            } else if (type === 'monthly') {
                fieldMonthly.classList.remove('hidden');
            } else if (type === 'yearly') {
                fieldYearly.classList.remove('hidden');
            } else if (type === 'all') {
                window.location.href = "{{ route('riwayat-kas.index') }}";
            }
        }

        function prepareCleanFilterSubmit(event) {
            const pType = document.getElementById('input-period-type').value;
            const dateInput = document.getElementById('input-filter-date');
            const monthInput = document.getElementById('select-filter-month');
            const yearMonthly = document.getElementById('select-year-monthly');
            const yearYearly = document.getElementById('select-year-yearly');

            if (pType === 'all') {
                if (dateInput) dateInput.disabled = true;
                if (monthInput) monthInput.disabled = true;
                if (yearMonthly) yearMonthly.disabled = true;
                if (yearYearly) yearYearly.disabled = true;
                document.getElementById('input-period-type').disabled = true;
            } else if (pType === 'daily') {
                if (dateInput) dateInput.disabled = false;
                if (monthInput) monthInput.disabled = true;
                if (yearMonthly) yearMonthly.disabled = true;
                if (yearYearly) yearYearly.disabled = true;
            } else if (pType === 'monthly') {
                if (dateInput) dateInput.disabled = true;
                if (monthInput) monthInput.disabled = false;
                if (yearMonthly) {
                    yearMonthly.disabled = false;
                    yearMonthly.name = 'year';
                }
                if (yearYearly) yearYearly.disabled = true;
            } else if (pType === 'yearly') {
                if (dateInput) dateInput.disabled = true;
                if (monthInput) monthInput.disabled = true;
                if (yearMonthly) yearMonthly.disabled = true;
                if (yearYearly) {
                    yearYearly.disabled = false;
                    yearYearly.name = 'year';
                }
            }
        }

        function openModalCetakPendapatan() {
            const currentYear = {{ (int)($filterYear ?? date('Y')) }};
            const currentMonth = {{ (int)($filterMonth ?? date('n')) }};
            const years = @json($availableYears ?? [date('Y')]);

            let yearsOption = '';
            years.forEach(y => {
                yearsOption += `<option value="${y}" ${y == currentYear ? 'selected' : ''}>${y}</option>`;
            });

            const months = [
                { num: 1, name: 'Januari' }, { num: 2, name: 'Februari' }, { num: 3, name: 'Maret' },
                { num: 4, name: 'April' }, { num: 5, name: 'Mei' }, { num: 6, name: 'Juni' },
                { num: 7, name: 'Juli' }, { num: 8, name: 'Agustus' }, { num: 9, name: 'September' },
                { num: 10, name: 'Oktober' }, { num: 11, name: 'November' }, { num: 12, name: 'Desember' }
            ];

            let monthsOption = '';
            months.forEach(m => {
                monthsOption += `<option value="${m.num}" ${m.num == currentMonth ? 'selected' : ''}>${m.name}</option>`;
            });

            Swal.fire({
                title: 'Cetak Rekap Pendapatan Kas RT',
                html: `
                    <div class="text-left space-y-4 font-sans text-xs">
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1.5">Pilih Format Rekap Pendapatan</label>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="flex items-center gap-2 p-3 border border-indigo-200 bg-indigo-50/50 rounded-xl cursor-pointer hover:bg-indigo-50 transition-all">
                                    <input type="radio" name="modal-pendapatan-mode" value="monthly" checked onchange="togglePendapatanMode(this.value)" class="text-indigo-600 focus:ring-0">
                                    <div>
                                        <strong class="block text-slate-800 text-xs">Per Bulan (Bulanan)</strong>
                                        <span class="text-[10px] text-slate-500">Rincian penerimaan 1 bulan</span>
                                    </div>
                                </label>
                                <label class="flex items-center gap-2 p-3 border border-slate-200 bg-slate-50 rounded-xl cursor-pointer hover:bg-slate-100 transition-all">
                                    <input type="radio" name="modal-pendapatan-mode" value="yearly" onchange="togglePendapatanMode(this.value)" class="text-indigo-600 focus:ring-0">
                                    <div>
                                        <strong class="block text-slate-800 text-xs">Per Tahun (Tahunan)</strong>
                                        <span class="text-[10px] text-slate-500">Rekap 12 bulan & kategori</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div id="modal-field-bulan">
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Pilih Bulan</label>
                            <select id="modal-select-bulan" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 outline-none">
                                ${monthsOption}
                            </select>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Pilih Tahun Anggaran</label>
                            <select id="modal-select-tahun" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 outline-none">
                                ${yearsOption}
                            </select>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-file-pdf mr-1"></i> Buka & Cetak PDF',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl max-w-md' }
            }).then((result) => {
                if (result.isConfirmed) {
                    const mode = document.querySelector('input[name="modal-pendapatan-mode"]:checked').value;
                    const year = document.getElementById('modal-select-tahun').value;
                    let url = `{{ route('riwayat-kas.cetak-pendapatan') }}?mode=${mode}&year=${year}`;
                    if (mode === 'monthly') {
                        const month = document.getElementById('modal-select-bulan').value;
                        url += `&month=${month}`;
                    }
                    window.open(url, '_blank');
                }
            });
        }

        function toggleDropdownCetak() {
            const menu = document.getElementById('dropdown-cetak-menu');
            const chevron = document.getElementById('dropdown-cetak-chevron');
            if (menu) {
                menu.classList.toggle('hidden');
                if (chevron) {
                    chevron.style.transform = menu.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
                }
            }
        }

        function closeDropdownCetak() {
            const menu = document.getElementById('dropdown-cetak-menu');
            const chevron = document.getElementById('dropdown-cetak-chevron');
            if (menu) {
                menu.classList.add('hidden');
                if (chevron) chevron.style.transform = 'rotate(0deg)';
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('dropdown-cetak-wrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                closeDropdownCetak();
            }
        });

        function togglePendapatanMode(mode) {
            const fieldBulan = document.getElementById('modal-field-bulan');
            if (fieldBulan) {
                if (mode === 'yearly') {
                    fieldBulan.style.display = 'none';
                } else {
                    fieldBulan.style.display = 'block';
                }
            }
        }

        function openModalCetakStatusWarga() {
            let iuranOptions = '<option value="all" selected>🌟 SEMUA PROGRAM IURAN (Tampilkan Semuanya Langsung)</option>';
            @if(isset($allIurans) && count($allIurans) > 0)
                @foreach($allIurans as $i)
                    iuranOptions += `<option value="{{ $i->id }}">{{ addslashes($i->title) }} ({{ $i->type == 'Insidental' ? 'Sekali Bayar' : $i->type }})</option>`;
                @endforeach
            @endif

            Swal.fire({
                title: 'Rekap Partisipasi Pembayaran Warga',
                html: `
                    <div class="text-left space-y-3.5 font-sans text-xs">
                        <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 text-[11px] leading-relaxed">
                            <i class="fas fa-shield-halved text-amber-600 mr-1"></i>
                            <strong>Mode Privasi Rukun Warga:</strong> Dokumen rekapitulasi ini dicetak <em>tanpa menampilkan nominal rupiah</em> agar menjaga kerukunan & kenyamanan warga.
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Pilih Program Iuran</label>
                            <select id="modal-select-iuran-warga" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 outline-none focus:border-amber-500">
                                ${iuranOptions}
                            </select>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Status Pembayaran</label>
                            <select id="modal-select-status-filter" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 outline-none focus:border-amber-500">
                                <option value="all" selected>Semua Warga (Sudah & Belum Bayar)</option>
                                <option value="lunas">Hanya Warga Sudah Bayar</option>
                                <option value="belum">Hanya Warga Belum Bayar</option>
                            </select>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#d97706',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-file-pdf mr-1"></i> Buka & Cetak Rekap',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl max-w-md' }
            }).then((result) => {
                if (result.isConfirmed) {
                    const iuranId = document.getElementById('modal-select-iuran-warga').value;
                    const status = document.getElementById('modal-select-status-filter').value;
                    const url = `{{ route('riwayat-kas.cetak-status-warga') }}?iuran_id=${iuranId}&status=${status}`;
                    window.open(url, '_blank');
                }
            });
        }

        function filterJenis(type) {
            const rows = document.querySelectorAll('.row-kas');
            const btnAll = document.getElementById('btn-filter-all');
            const btnMasuk = document.getElementById('btn-filter-pemasukan');
            const btnKeluar = document.getElementById('btn-filter-pengeluaran');

            btnAll.className = 'px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider text-slate-500 hover:bg-white/50 transition-all whitespace-nowrap';
            btnMasuk.className = 'px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider text-emerald-600 hover:bg-white/50 transition-all whitespace-nowrap flex items-center gap-1';
            btnKeluar.className = 'px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider text-rose-600 hover:bg-white/50 transition-all whitespace-nowrap flex items-center gap-1';

            if (type === 'all') {
                btnAll.className = 'px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider bg-white text-slate-800 shadow-sm transition-all whitespace-nowrap';
                rows.forEach(r => r.classList.remove('hidden'));
            } else if (type === 'pemasukan') {
                btnMasuk.className = 'px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider bg-white text-emerald-600 shadow-sm transition-all whitespace-nowrap flex items-center gap-1';
                rows.forEach(r => r.classList.contains('type-pemasukan') ? r.classList.remove('hidden') : r.classList.add('hidden'));
            } else if (type === 'pengeluaran') {
                btnKeluar.className = 'px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider bg-white text-rose-600 shadow-sm transition-all whitespace-nowrap flex items-center gap-1';
                rows.forEach(r => r.classList.contains('type-pengeluaran') ? r.classList.remove('hidden') : r.classList.add('hidden'));
            }
        }

        function searchKasTable() {
            const input = document.getElementById('search-kas').value.toLowerCase();
            const rows = document.querySelectorAll('#table-kas tbody tr, #cards-kas .card-kas');
            rows.forEach(r => {
                const text = r.innerText.toLowerCase();
                r.style.display = text.includes(input) ? '' : 'none';
            });
        }

        function toggleSaldoKasVisibility() {
            const visible = document.getElementById('text-saldo-kas');
            const hidden = document.getElementById('text-saldo-kas-hidden');
            const icon = document.getElementById('icon-eye-saldo');
            if (visible && hidden && icon) {
                if (visible.classList.contains('hidden')) {
                    visible.classList.remove('hidden');
                    hidden.classList.add('hidden');
                    icon.className = 'fas fa-eye text-xs';
                } else {
                    visible.classList.add('hidden');
                    hidden.classList.remove('hidden');
                    icon.className = 'fas fa-eye-slash text-xs';
                }
            }
        }

        function exportExcel() {
            Swal.fire({
                title: 'Export Laporan Kas',
                text: 'Mengunduh rekapitulasi buku kas RT 02 format Microsoft Excel...',
                icon: 'info',
                confirmButtonColor: '#4f46e5'
            });
        }
    </script>

    <!-- Mobile Bottom Navigation -->
    @include('layouts.bottom-nav')

    @include('layouts.auto-reload')
</body>
</html>
