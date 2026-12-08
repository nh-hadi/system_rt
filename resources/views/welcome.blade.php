<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Analytics - Sistem RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

            <!-- Main Content Area (Full Screen Width) -->
            <main class="content-area p-2.5 sm:p-6 w-full">
                <div class="w-full pb-24 md:pb-12 space-y-3 sm:space-y-6">
                    
                    <!-- Modern Executive Welcome Hero Banner -->
                    <div class="bg-gradient-to-br from-slate-950 via-indigo-950 to-blue-950 rounded-xl p-3.5 sm:p-7 text-white shadow-xl shadow-indigo-950/20 relative overflow-hidden border border-indigo-900/50">
                        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-3 sm:gap-5">
                            <div>
                                <div class="flex items-center gap-2 mb-1 sm:mb-2 flex-wrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 sm:px-3 sm:py-1 bg-amber-400/90 text-slate-950 rounded-full text-[9px] sm:text-[10px] font-black uppercase tracking-wider shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-950 animate-ping"></span>
                                        {{ Auth::user()->isPengurus() || Auth::user()->isAdmin() ? 'PANEL EKSEKUTIF PENGURUS RT' : 'PORTAL LAYANAN WARGA' }}
                                    </span>
                                    <span class="text-[10px] sm:text-xs text-indigo-200/90 font-medium flex items-center gap-1">
                                        <i class="fas fa-satellite-dish text-emerald-400 text-[10px]"></i> RT 02 / RW 09 Online
                                    </span>
                                </div>
                                <h1 class="text-base sm:text-2xl lg:text-3xl font-black text-white tracking-tight flex items-center gap-2">
                                    Selamat Datang, {{ Auth::user()->name }} <span class="inline-block animate-wave origin-bottom-right">👋</span>
                                </h1>
                                <p class="hidden sm:block text-xs text-indigo-200/80 font-normal mt-1.5 max-w-2xl leading-relaxed">
                                    {{ Auth::user()->isPengurus() || Auth::user()->isAdmin()
                                        ? 'Pusat komando dan monitoring real-time keuangan kas, kependudukan, serta pelayanan administrasi RT 02.' 
                                        : 'Akses cepat pelayanan mandiri warga, pengecekan riwayat iuran, serta pengajuan surat pengantar resmi.' }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 relative z-10 flex-wrap w-full md:w-auto">
                                @if (Auth::user()->isPengurus() || Auth::user()->isAdmin())
                                    @if(Auth::user()->canAccessMenu('warga'))
                                        <a href="{{ url('/warga/create') }}" class="flex-1 md:flex-none px-3 py-2 sm:px-4 sm:py-2.5 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-xl font-bold text-[11px] sm:text-xs text-white border border-white/15 shadow-sm transition-all flex items-center justify-center gap-1.5 active:scale-95">
                                            <i class="fas fa-user-plus text-amber-300"></i> + Warga
                                        </a>
                                    @endif
                                    @if(Auth::user()->canAccessMenu('iuran'))
                                        <a href="{{ url('/iuran/create') }}" class="flex-1 md:flex-none px-3 py-2 sm:px-4 sm:py-2.5 bg-gradient-to-r from-amber-400 via-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 rounded-xl font-black text-[11px] sm:text-xs uppercase tracking-wider shadow-lg shadow-amber-500/25 transition-all flex items-center justify-center gap-1.5 active:scale-95">
                                            <i class="fas fa-plus-circle"></i> + Iuran Baru
                                        </a>
                                    @endif
                                    @if(Auth::user()->canAccessMenu('log_keamanan'))
                                        <a href="{{ route('log-keamanan.index') }}" class="hidden sm:inline-flex px-3.5 py-2.5 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-xl font-bold text-xs text-white border border-white/15 transition-all items-center gap-1.5" title="Audit Keamanan">
                                            <i class="fas fa-shield-halved text-emerald-300"></i> Log
                                        </a>
                                    @endif
                                 @else
                                    @if(Auth::user()->canAccessMenu('surat'))
                                        <a href="{{ url('/surat') }}" class="flex-1 md:flex-none px-4 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 rounded-xl font-black text-xs uppercase tracking-wider shadow-lg shadow-amber-500/25 transition-all flex items-center justify-center gap-1.5 active:scale-95">
                                            <i class="fas fa-file-signature"></i> Surat
                                        </a>
                                    @endif
                                    @if(Auth::user()->canAccessMenu('pesan'))
                                        <a href="{{ route('pesan.create') }}" class="flex-1 md:flex-none px-4 py-2.5 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-xl font-bold text-xs text-white border border-white/15 transition-all flex items-center justify-center gap-1.5 active:scale-95">
                                            <i class="fas fa-comment-dots text-amber-300"></i> Aspirasi
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </div>

                        <!-- Modern Mesh Background Glows -->
                        <div class="absolute -right-16 -bottom-16 w-60 h-60 bg-indigo-500/25 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="absolute -left-16 -top-16 w-60 h-60 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
                    </div>

                    <!-- 4 Ultra-Modern Metric Cards (2x2 on Mobile, 4 Cols on Desktop) -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
                        
                        <!-- Metric 1: Total Warga -->
                        <div class="p-3 sm:p-5 bg-gradient-to-br from-white to-slate-50/80 border border-slate-200/80 hover:border-indigo-300 shadow-sm hover:shadow-md rounded-xl flex flex-col justify-between group transition-all duration-300">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-[9px] sm:text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Kependudukan</p>
                                    <h2 class="text-base sm:text-2xl font-black text-slate-800 mt-1">{{ $totalWarga }} <span class="text-xs font-bold text-slate-400">Jiwa</span></h2>
                                </div>
                                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-indigo-50 border border-indigo-100/80 text-indigo-600 flex items-center justify-center text-sm sm:text-base shrink-0 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-xs">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-[9px] sm:text-[10px] font-bold text-emerald-600 flex items-center gap-1">
                                    <i class="fas fa-check-circle text-[10px]"></i> {{ $totalKk }} Kepala Keluarga
                                </span>
                            </div>
                        </div>

                        <!-- Metric 2: Pengurus RT -->
                        <div class="p-4 sm:p-5 bg-gradient-to-br from-white to-slate-50/80 border border-slate-200/80 hover:border-blue-300 shadow-sm hover:shadow-md rounded-xl flex flex-col justify-between group transition-all duration-300">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-[9px] sm:text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Pengurus Aktif</p>
                                    <h2 class="text-base sm:text-2xl font-black text-slate-800 mt-1">{{ $totalPengurus }} <span class="text-xs font-bold text-slate-400">Personil</span></h2>
                                </div>
                                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-blue-50 border border-blue-100/80 text-blue-600 flex items-center justify-center text-sm sm:text-base shrink-0 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all shadow-xs">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-[9px] sm:text-[10px] font-bold text-blue-600 flex items-center gap-1">
                                    <i class="fas fa-shield-halved text-[10px]"></i> Aparatur RT 02
                                </span>
                            </div>
                        </div>

                        <!-- Metric 3: Saldo Kas RT -->
                        <div class="p-4 sm:p-5 bg-gradient-to-br from-white to-slate-50/80 border border-slate-200/80 hover:border-emerald-300 shadow-sm hover:shadow-md rounded-xl flex flex-col justify-between group transition-all duration-300">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-[9px] sm:text-[10px] font-extrabold text-slate-400 uppercase tracking-wider truncate">Saldo Kas RT</p>
                                    <h2 class="text-sm sm:text-xl font-black text-emerald-600 mt-1 font-mono truncate">Rp {{ number_format($saldoKas ?? 0, 0, ',', '.') }}</h2>
                                </div>
                                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-emerald-50 border border-emerald-100/80 text-emerald-600 flex items-center justify-center text-sm sm:text-base shrink-0 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all shadow-xs">
                                    <i class="fas fa-wallet"></i>
                                </div>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-[9px] sm:text-[10px] font-bold text-emerald-600 flex items-center gap-1 truncate">
                                    <i class="fas fa-arrow-trend-up text-[10px]"></i> Kas Real-Time
                                </span>
                            </div>
                        </div>

                        <!-- Metric 4: Pelunasan Iuran -->
                        <div class="p-4 sm:p-5 bg-gradient-to-br from-white to-slate-50/80 border border-slate-200/80 hover:border-violet-300 shadow-sm hover:shadow-md rounded-xl flex flex-col justify-between group transition-all duration-300">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-[9px] sm:text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Kepatuhan Iuran</p>
                                    <h2 class="text-base sm:text-2xl font-black text-indigo-600 mt-1">{{ $totalKk > 0 ? round(($totalLunasKk / $totalKk) * 100) : 0 }}%</h2>
                                </div>
                                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-violet-50 border border-violet-100/80 text-violet-600 flex items-center justify-center text-sm sm:text-base shrink-0 group-hover:scale-110 group-hover:bg-violet-600 group-hover:text-white transition-all shadow-xs">
                                    <i class="fas fa-chart-pie"></i>
                                </div>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-[9px] sm:text-[10px] font-bold text-indigo-600 flex items-center gap-1 truncate">
                                    <i class="fas fa-check-double text-[10px]"></i> {{ $totalLunasKk }}/{{ $totalKk }} KK Lunas
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- ANALYTICS CHARTS GRID (FULL POWERFUL GRAPH SECTION) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6">
                        
                        <!-- Graph 1: Trend Kas RT (Line & Bar Chart - 8 Cols) -->
                        <div class="lg:col-span-8 bg-white p-4 sm:p-6 rounded-xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between pb-3.5 mb-3 border-b border-slate-100 gap-2">
                                    <div>
                                        <h3 class="text-xs sm:text-sm font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                            <i class="fas fa-chart-line text-indigo-600"></i> Trend Arus Kas ({{ date('Y') }})
                                        </h3>
                                        <p class="text-[9.5px] sm:text-[10px] text-slate-400 font-medium">Perbandingan Pemasukan Iuran vs Pengeluaran Lingkungan</p>
                                    </div>
                                    <span class="px-2.5 sm:px-3 py-1 {{ ($saldoKas ?? 0) >= 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }} border rounded-lg text-[9px] sm:text-[10px] font-black uppercase whitespace-nowrap shadow-2xs">
                                        SURPLUS: Rp {{ number_format($saldoKas ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>
                                
                                <div class="w-full h-64 sm:h-[320px]">
                                    <canvas id="chartKasTrend"></canvas>
                                </div>
                            </div>

                            <!-- Bottom Summary Strip to Fill Entire Panel -->
                            <div class="mt-3 sm:mt-4 pt-3 border-t border-slate-100 grid grid-cols-3 gap-2 text-center">
                                <div class="p-2 sm:p-2.5 bg-emerald-50/70 rounded-xl border border-emerald-100/80">
                                    <p class="text-[8px] sm:text-[8.5px] font-extrabold text-emerald-600 uppercase tracking-wider truncate">Rata-rata Masuk</p>
                                    <p class="text-[10.5px] sm:text-xs font-black text-emerald-700 font-mono mt-0.5 truncate">Rp {{ number_format($avgPemasukan ?? 0, 0, ',', '.') }}</p>
                                </div>
                                <div class="p-2 sm:p-2.5 bg-rose-50/70 rounded-xl border border-rose-100/80">
                                    <p class="text-[8px] sm:text-[8.5px] font-extrabold text-rose-600 uppercase tracking-wider truncate">Rata-rata Keluar</p>
                                    <p class="text-[10.5px] sm:text-xs font-black text-rose-700 font-mono mt-0.5 truncate">Rp {{ number_format($avgPengeluaran ?? 0, 0, ',', '.') }}</p>
                                </div>
                                <div class="p-2 sm:p-2.5 bg-indigo-50/70 rounded-xl border border-indigo-100/80">
                                    <p class="text-[8px] sm:text-[8.5px] font-extrabold text-indigo-600 uppercase tracking-wider truncate">Total Kas {{ date('Y') }}</p>
                                    <p class="text-[10.5px] sm:text-xs font-black text-indigo-700 font-mono mt-0.5 truncate">{{ ($saldoKas ?? 0) >= 0 ? '+' : '' }} Rp {{ number_format($saldoKas ?? 0, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>


                        <!-- Graph 2: Donut Status Iuran & Pie Status Rumah (4 Cols) -->
                        <div class="lg:col-span-4 space-y-4 sm:space-y-6">
                            
                            <!-- Donut Chart: Status Iuran Warga -->
                            <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200/80 shadow-sm">
                                <div class="pb-2.5 mb-2.5 border-b border-slate-100 flex items-center justify-between">
                                    <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                        <i class="fas fa-chart-pie text-indigo-600"></i> Status Iuran KK
                                    </h3>
                                    <span class="text-[9px] font-bold text-slate-400">Tahun Ini</span>
                                </div>
                                <div class="w-full h-48 sm:h-52 flex items-center justify-center">
                                    <canvas id="chartStatusIuran"></canvas>
                                </div>
                            </div>

                            <!-- Panel Demografi Kepemilikan Tempat Tinggal -->
                            <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200/80 shadow-sm">
                                <div class="flex items-center justify-between pb-2.5 mb-3 border-b border-slate-100">
                                    <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                        <i class="fas fa-home text-indigo-600"></i> Status Hunian
                                    </h3>
                                    <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded-lg text-[9px] sm:text-[9.5px] font-black uppercase">
                                        {{ $totalKk ?? 0 }} KK
                                    </span>
                                </div>

                                <div class="space-y-3">
                                    <!-- Rumah Tetap -->
                                    <div class="p-3 bg-indigo-50/50 rounded-xl border border-indigo-100/60 space-y-2">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <div class="w-6 h-6 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-[10px]">
                                                    <i class="fas fa-home"></i>
                                                </div>
                                                <span class="text-[11px] sm:text-xs font-extrabold text-slate-800">Milik Sendiri</span>
                                            </div>
                                            <span class="text-[11px] sm:text-xs font-black text-indigo-600 font-mono">
                                                {{ $totalKkTetap ?? 0 }} KK <span class="text-[9px] text-slate-400 font-normal">({{ $totalKk > 0 ? round(($totalKkTetap / $totalKk) * 100) : 0 }}%)</span>
                                            </span>
                                        </div>
                                        <div class="w-full bg-slate-200/80 rounded-full h-2 overflow-hidden">
                                            <div class="bg-indigo-600 h-2 rounded-full transition-all duration-500" style="width: {{ $totalKk > 0 ? round(($totalKkTetap / $totalKk) * 100) : 0 }}%"></div>
                                        </div>
                                    </div>

                                    <!-- Kontrak / Sewa -->
                                    <div class="p-3 bg-amber-50/50 rounded-xl border border-amber-100/60 space-y-2">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <div class="w-6 h-6 rounded-lg bg-amber-500 text-white flex items-center justify-center text-[10px]">
                                                    <i class="fas fa-key"></i>
                                                </div>
                                                <span class="text-[11px] sm:text-xs font-extrabold text-slate-800">Kontrak / Sewa</span>
                                            </div>
                                            <span class="text-[11px] sm:text-xs font-black text-amber-600 font-mono">
                                                {{ $totalKkKontrak ?? 0 }} KK <span class="text-[9px] text-slate-400 font-normal">({{ $totalKk > 0 ? round(($totalKkKontrak / $totalKk) * 100) : 0 }}%)</span>
                                            </span>
                                        </div>
                                        <div class="w-full bg-slate-200/80 rounded-full h-2 overflow-hidden">
                                            <div class="bg-amber-500 h-2 rounded-full transition-all duration-500" style="width: {{ $totalKk > 0 ? round(($totalKkKontrak / $totalKk) * 100) : 0 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- RECENT TRANSACTIONS & QUICK ACTION TABLE -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6">
                        
                        <!-- Recent Kas Transactions (7 Cols) -->
                        <div class="lg:col-span-7 bg-white rounded-xl p-4 sm:p-5 border border-slate-200/80 shadow-sm">
                            <div class="flex items-center justify-between pb-3 mb-3 sm:mb-4 border-b border-slate-100">
                                <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                    <i class="fas fa-history text-indigo-600"></i> Mutasi Kas Terkini
                                </h3>
                                <a href="{{ url('/riwayat-kas') }}" class="text-[10px] font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1">Lihat Semua <i class="fas fa-arrow-right text-[8px]"></i></a>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead>
                                        <tr class="text-[9px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                                            <th class="pb-2">Tanggal</th>
                                            <th class="pb-2">Uraian Transaksi</th>
                                            <th class="pb-2">Jenis</th>
                                            <th class="pb-2 text-right">Nominal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                        @forelse($recentKas as $kas)
                                            <tr class="hover:bg-slate-50/80 transition-colors">
                                                <td class="py-2.5 font-mono text-[10px] text-slate-500">{{ $kas->transaction_date?->format('d M') }}</td>
                                                <td class="py-2.5 font-bold text-slate-800 text-[11px] sm:text-xs">{{ $kas->description }}</td>
                                                <td class="py-2.5">
                                                    @if($kas->type == 'Pemasukan')
                                                        <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-md text-[8px] font-black uppercase">MASUK</span>
                                                    @else
                                                        <span class="px-2 py-0.5 bg-rose-50 text-rose-700 border border-rose-200 rounded-md text-[8px] font-black uppercase">KELUAR</span>
                                                    @endif
                                                </td>
                                                <td class="py-2.5 text-right font-bold {{ $kas->type == 'Pemasukan' ? 'text-emerald-600' : 'text-rose-600' }} font-mono text-[11px] sm:text-xs">
                                                    {{ $kas->type == 'Pemasukan' ? '+' : '-' }} Rp {{ number_format($kas->amount, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="py-4 text-center text-slate-400 font-bold text-xs">Belum ada transaksi kas tercatat</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Pending Struk Verification List (5 Cols) -->
                        <div class="lg:col-span-5 bg-white rounded-xl p-4 sm:p-5 border border-slate-200/80 shadow-sm">
                            <div class="flex items-center justify-between pb-3 mb-3 sm:mb-4 border-b border-slate-100">
                                <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                    <i class="fas fa-receipt text-blue-600"></i> Verifikasi Pembayaran
                                </h3>
                                <a href="{{ url('/iuran') }}" class="text-[10px] font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1">Kelola Iuran <i class="fas fa-arrow-right text-[8px]"></i></a>
                            </div>

                            <div class="space-y-2.5 sm:space-y-3">
                                @forelse($pendingPayments as $p)
                                    <div class="p-3 bg-slate-50/80 hover:bg-blue-50/50 rounded-xl border border-slate-100 hover:border-blue-200 flex items-center justify-between gap-2 transition-colors">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-xs">
                                                <i class="fas fa-receipt"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <h4 class="text-xs font-bold text-slate-800 uppercase truncate">{{ $p->kartuKeluarga?->kepalaKeluarga?->name ?? 'Warga RT' }}</h4>
                                                <p class="text-[9px] text-slate-500 font-semibold truncate">{{ $p->iuran?->title ?? 'Iuran RT' }} • Rp {{ number_format($p->amount_paid, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                        <a href="{{ route('iuran.show', $p->iuran_id) }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-[10px] font-black shadow-xs whitespace-nowrap active:scale-95 transition-all">
                                            Cek Struk
                                        </a>
                                    </div>
                                @empty
                                    <div class="p-5 text-center text-slate-400 font-bold text-xs bg-slate-50 rounded-xl border border-slate-100">
                                        <i class="fas fa-check-circle text-emerald-500 text-xl mb-1.5 block"></i>
                                        Semua struk pembayaran telah diverifikasi
                                    </div>
                                @endforelse
                            </div>
                        </div>

                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation -->
    @include('layouts.bottom-nav')

    <!-- Chart.js Script Initialization -->
    <script>
        // Graph 1: Arus Kas Trend Chart (Line Chart)
        const ctxKas = document.getElementById('chartKasTrend').getContext('2d');
        new Chart(ctxKas, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [
                    {
                        label: 'Pemasukan Kas (Rp)',
                        data: {!! json_encode($pemasukanMonthly ?? array_fill(0, 12, 0)) !!},
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3
                    },
                    {
                        label: 'Pengeluaran Kas (Rp)',
                        data: {!! json_encode($pengeluaranMonthly ?? array_fill(0, 12, 0)) !!},
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.05)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 2,
                        borderDash: [4, 4]
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', labels: { font: { family: 'Plus Jakarta Sans', weight: 'bold', size: 11 } } }
                },
                scales: {
                    y: {
                        grid: {
                            color: 'rgba(226, 232, 240, 0.6)',
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                if (value === 0) return 'Rp 0';
                                if (Math.abs(value) >= 1000000) return 'Rp ' + (value / 1000000).toLocaleString('id-ID') + ' jt';
                                if (Math.abs(value) >= 1000) return 'Rp ' + (value / 1000).toLocaleString('id-ID') + ' rb';
                                return 'Rp ' + value;
                            },
                            font: { family: 'Plus Jakarta Sans', size: 10 }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: { font: { family: 'Plus Jakarta Sans', size: 10 } }
                    }
                }
            }
        });

        // Graph 2: Donut Status Iuran
        const ctxIuran = document.getElementById('chartStatusIuran').getContext('2d');
        new Chart(ctxIuran, {
            type: 'doughnut',
            data: {
                labels: ['LUNAS ({{ $pctLunas }}%)', 'MENUNGGU ({{ $pctPending }}%)', 'BELUM BAYAR ({{ $pctBelum }}%)'],
                datasets: [{
                    data: [{{ $totalLunasIuran ?? 0 }}, {{ $totalPendingIuran ?? 0 }}, {{ $totalBelumBayarIuran ?? 0 }}],
                    backgroundColor: ['#10b981', '#3b82f6', '#f59e0b'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 10,
                            padding: 10,
                            font: { family: 'Plus Jakarta Sans', weight: 'bold', size: 9 }
                        }
                    }
                },
                cutout: '65%'
            }
        });
    </script>

    @include('layouts.auto-reload')
</body>
</html>