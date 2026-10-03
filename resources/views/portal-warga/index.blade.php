<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Warga - Sistem RT 02 Digital</title>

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
        <!-- Sidebar Khusus Warga -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area (Full Screen Width) -->
            <main class="content-area p-5 w-full">
                <div class="w-full pb-24 lg:pb-12">
                    


                    <!-- Executive Resident Hero Banner (Senada Tema Admin Navy #2a2185 & Indigo-Slate) -->
                    <div class="bg-gradient-to-r from-[#2a2185] via-indigo-900 to-slate-900 rounded-xl p-4 sm:p-7 text-white shadow-xl shadow-[#2a2185]/20 mb-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 sm:gap-6 relative overflow-hidden border border-indigo-900/40">
                        @php
                            $hour = \Carbon\Carbon::now('Asia/Jakarta')->hour;
                            $greeting = match(true) {
                                $hour >= 4 && $hour < 11 => 'Selamat Pagi',
                                $hour >= 11 && $hour < 15 => 'Selamat Siang',
                                $hour >= 15 && $hour < 18 => 'Selamat Sore',
                                default => 'Selamat Malam',
                            };
                        @endphp
                        <div class="relative z-10 space-y-1.5 sm:space-y-2">
                            <!-- Top Tag / Pill -->
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2.5 py-0.5 sm:py-1 bg-white/15 backdrop-blur-md text-white border border-white/20 rounded-md sm:rounded-lg text-[9px] sm:text-[9.5px] font-black uppercase tracking-wider shadow-sm flex items-center gap-1.5">
                                    <i class="fas fa-circle text-emerald-400 text-[6.5px] animate-pulse"></i> SMART RESIDENCE DIGITAL
                                </span>
                                <span class="text-[10px] sm:text-xs text-indigo-200 font-semibold flex items-center gap-1">
                                    <i class="fas fa-map-marker-alt text-amber-300"></i> RT 02 / RW 09
                                </span>
                            </div>

                            <!-- Greeting Title -->
                            <h1 class="text-lg sm:text-2xl lg:text-3xl font-black text-white uppercase tracking-tight">
                                {{ $greeting }}, {{ $warga->name ?? $user->name }}
                            </h1>

                            <!-- Deskripsi: Ringkas di Mobile, Lengkap di Layar Lebih Besar -->
                            <p class="text-xs sm:text-sm text-indigo-100/90 font-normal leading-relaxed max-w-2xl">
                                <span class="sm:hidden">Portal layanan mandiri warga untuk iuran, surat pengantar, pengumuman, dan komunikasi RT.</span>
                                <span class="hidden sm:inline">Selamat datang di portal pelayanan mandiri RT. Anda dapat mengecek status tagihan iuran keluarga, membaca pengumuman warga, mengajukan surat pengantar resmi, dan berkomunikasi langsung dengan pengurus RT.</span>
                            </p>

                            <!-- Mini KK Badge Strip (Ringkas & Rapi di Mobile - Tanpa NIK) -->
                            <div class="pt-1 flex items-center gap-1.5 sm:gap-3 text-[10.5px] sm:text-xs font-semibold text-indigo-100 flex-wrap">
                                <span class="px-2 py-0.5 sm:px-2.5 sm:py-1 bg-white/10 backdrop-blur-md rounded-md sm:rounded-lg border border-white/15 flex items-center gap-1.5">
                                    <i class="fas fa-home text-amber-300"></i> {{ $kk->house_number ?? 'Rumah Warga' }}
                                </span>
                                <span class="px-2 py-0.5 sm:px-2.5 sm:py-1 bg-white/10 backdrop-blur-md rounded-md sm:rounded-lg border border-white/15 flex items-center gap-1.5">
                                    <i class="fas fa-user-check text-emerald-300"></i> {{ $kk->residence_status ?? 'Warga Tetap' }}
                                </span>
                            </div>
                        </div>

                        <!-- CTA Actions (Responsif di HP) -->
                        <div class="flex items-center gap-2 sm:gap-3 relative z-10 flex-wrap lg:flex-col lg:items-end pt-1 lg:pt-0">
                            <a href="{{ route('portal-warga.tagihan') }}" class="w-full sm:w-auto px-4 sm:px-5 py-2.5 sm:py-3 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 rounded-xl sm:rounded-2xl font-black text-xs uppercase tracking-wider shadow-lg shadow-amber-500/25 transition-all flex items-center justify-center gap-2 active:scale-95">
                                <i class="fas fa-receipt text-sm"></i> Cek & Bayar Tagihan
                            </a>
                            <div class="flex items-center gap-2 w-full sm:w-auto">
                                <a href="{{ url('/surat') }}" class="flex-1 sm:flex-none px-3 sm:px-4 py-2 sm:py-2.5 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-xl font-bold text-xs text-white border border-white/20 transition-all flex items-center justify-center gap-1.5" title="Layanan Surat Pengantar">
                                    <i class="fas fa-file-signature text-indigo-300"></i> Surat
                                </a>
                                <a href="{{ route('bagan-pengurus') }}" class="flex-1 sm:flex-none px-3 sm:px-4 py-2 sm:py-2.5 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-xl font-bold text-xs text-white border border-white/20 transition-all flex items-center justify-center gap-1.5" title="Bagan Struktur Pengurus RT">
                                    <i class="fas fa-sitemap text-amber-300"></i> Pengurus
                                </a>
                                <a href="{{ route('portal-warga.profil') }}" class="flex-1 sm:flex-none px-3 sm:px-4 py-2 sm:py-2.5 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-xl font-bold text-xs text-white border border-white/20 transition-all flex items-center justify-center gap-1.5" title="Buka Profil Saya">
                                    <i class="fas fa-id-card text-emerald-300"></i> Profil
                                </a>
                            </div>
                        </div>

                        <!-- Background Ambient Orbs (Navy-Indigo Theme) -->
                        <div class="absolute -right-16 -bottom-16 w-56 h-56 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="absolute -left-16 -top-16 w-48 h-48 bg-[#2a2185]/30 rounded-full blur-2xl pointer-events-none"></div>
                    </div>

                    <!-- 4 Metric Cards Khusus Warga (2 Kolom Rapi di Mobile, 4 Kolom di Desktop) -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 mb-5">
                        
                        <!-- Metric 1: Tagihan Menunggu Pembayaran -->
                        <div class="p-3 sm:p-5 bg-white dark:bg-slate-900 rounded-xl sm:rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between group hover:border-amber-400 transition-all">
                            <div class="flex items-start justify-between gap-1 mb-1">
                                <p class="text-[9px] sm:text-[10.5px] font-bold text-slate-400 uppercase tracking-wider leading-tight">Yang Belum Dibayar</p>
                                <div class="w-7 h-7 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-amber-50 dark:bg-amber-950/40 text-amber-600 flex items-center justify-center text-xs sm:text-base shrink-0">
                                    <i class="fas fa-receipt"></i>
                                </div>
                            </div>
                            <div>
                                <h2 class="text-sm sm:text-lg font-black text-slate-800 dark:text-white truncate">
                                    @if($countBelumLunas > 0)
                                        <span class="text-rose-600 font-mono">Rp {{ number_format($totalTagihanNominal, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-emerald-600">Tidak Ada Tagihan</span>
                                    @endif
                                </h2>
                                <span class="text-[9px] sm:text-[10px] font-bold {{ $countBelumLunas > 0 ? 'text-amber-600' : 'text-emerald-600' }} flex items-center gap-1 mt-0.5 truncate">
                                    <i class="fas {{ $countBelumLunas > 0 ? 'fa-clock' : 'fa-check-circle' }} text-[8.5px]"></i>
                                    {{ $countBelumLunas > 0 ? $countBelumLunas . ' Belum Lunas' : 'Semua Lunas' }}
                                </span>
                            </div>
                        </div>

                        <!-- Metric 2: Iuran Lunas -->
                        <div class="p-3 sm:p-5 bg-white dark:bg-slate-900 rounded-xl sm:rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between group hover:border-emerald-400 transition-all">
                            <div class="flex items-start justify-between gap-1 mb-1">
                                <p class="text-[9px] sm:text-[10.5px] font-bold text-slate-400 uppercase tracking-wider leading-tight">Status Iuran KK</p>
                                <div class="w-7 h-7 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 flex items-center justify-center text-xs sm:text-base shrink-0">
                                    <i class="fas fa-circle-check"></i>
                                </div>
                            </div>
                            <div>
                                <h2 class="text-sm sm:text-lg font-black text-emerald-600 truncate">
                                    {{ $countLunas }} Lunas
                                </h2>
                                <span class="text-[9px] sm:text-[10px] font-bold text-emerald-600 flex items-center gap-1 mt-0.5 truncate">
                                    <i class="fas fa-check-double text-[8.5px]"></i> Terverifikasi
                                </span>
                            </div>
                        </div>

                        <!-- Metric 3: Pengumuman RT -->
                        <div class="p-3 sm:p-5 bg-white dark:bg-slate-900 rounded-xl sm:rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between group hover:border-indigo-400 transition-all">
                            <div class="flex items-start justify-between gap-1 mb-1">
                                <p class="text-[9px] sm:text-[10.5px] font-bold text-slate-400 uppercase tracking-wider leading-tight">Pengumuman RT</p>
                                <div class="w-7 h-7 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-xs sm:text-base shrink-0">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                            </div>
                            <div>
                                <h2 class="text-sm sm:text-lg font-black text-slate-800 dark:text-white truncate">
                                    {{ count($pengumumans) }} Info Aktif
                                </h2>
                                <a href="{{ route('portal-warga.pengumuman') }}" class="text-[9px] sm:text-[10px] font-bold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1 mt-0.5 truncate">
                                    <span>Lihat Agenda</span> &rarr;
                                </a>
                            </div>
                        </div>

                        <!-- Metric 4: Surat Pengantar -->
                        <div class="p-3 sm:p-5 bg-white dark:bg-slate-900 rounded-xl sm:rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between group hover:border-cyan-400 transition-all">
                            <div class="flex items-start justify-between gap-1 mb-1">
                                <p class="text-[9px] sm:text-[10.5px] font-bold text-slate-400 uppercase tracking-wider leading-tight">Layanan Surat</p>
                                <div class="w-7 h-7 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-cyan-50 dark:bg-cyan-950/40 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-xs sm:text-base shrink-0">
                                    <i class="fas fa-file-signature"></i>
                                </div>
                            </div>
                            <div>
                                <h2 class="text-sm sm:text-lg font-black text-slate-800 dark:text-white truncate">
                                    {{ count($recentSurat) }} Diajukan
                                </h2>
                                <a href="{{ url('/surat') }}" class="text-[9px] sm:text-[10px] font-bold text-cyan-600 dark:text-cyan-400 hover:underline flex items-center gap-1 mt-0.5 truncate">
                                    <span>Cek Status</span> &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Main Grid Section (2 Columns) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        
                        <!-- Left Column: Tagihan Iuran & Pengumuman Komunitas (8 cols) -->
                        <div class="lg:col-span-8 space-y-6">
                            
                            <!-- Section 1: Ringkasan Tagihan Iuran Warga -->
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-6">
                                <div class="flex items-center justify-between pb-3 sm:pb-4 mb-3 sm:mb-4 border-b border-slate-100 gap-2">
                                    <div>
                                        <h3 class="text-xs sm:text-sm font-black text-slate-800 uppercase tracking-wider flex items-center gap-1.5 sm:gap-2">
                                            <i class="fas fa-receipt text-[#2a2185] text-sm sm:text-base"></i> Tagihan Iuran Keluarga Saya
                                        </h3>
                                        <p class="text-[10px] sm:text-[11px] text-slate-400 font-medium">Kewajiban iuran bulanan untuk operasional RT 02</p>
                                    </div>
                                    <a href="{{ route('portal-warga.tagihan') }}" class="px-2.5 py-1 sm:px-3 sm:py-1.5 bg-indigo-50 hover:bg-indigo-100 text-[#2a2185] rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-bold transition-colors flex items-center gap-1 shrink-0">
                                        <span>Rincian</span> <i class="fas fa-arrow-right text-[9px] sm:text-[10px]"></i>
                                    </a>
                                </div>

                                @if($countBelumLunas > 0)
                                    <!-- Alert Tunggakan -->
                                    <div class="mb-3 sm:mb-4 p-3 sm:p-4 rounded-xl bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3">
                                        <div class="flex items-start gap-2.5 sm:gap-3">
                                            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-amber-500 text-white flex items-center justify-center text-xs sm:text-sm shrink-0 mt-0.5 sm:mt-0">
                                                <i class="fas fa-exclamation"></i>
                                            </div>
                                            <div>
                                                <h4 class="text-xs font-black text-amber-900">Perhatian: {{ $countBelumLunas }} Tagihan Belum Dibayar</h4>
                                                <p class="text-[10.5px] sm:text-[11px] text-amber-700 leading-tight mt-0.5">Total nominal: <strong>Rp {{ number_format($totalTagihanNominal, 0, ',', '.') }}</strong></p>
                                            </div>
                                        </div>
                                        <a href="{{ route('portal-warga.tagihan') }}" class="w-full sm:w-auto px-3 py-1.5 sm:px-4 sm:py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-black uppercase tracking-wider shrink-0 text-center shadow-md shadow-amber-500/20 transition-all">
                                            Bayar Sekarang
                                        </a>
                                    </div>
                                @else
                                    <!-- Status Bersih -->
                                    <div class="mb-3 sm:mb-4 p-3 sm:p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 flex items-center gap-2.5 sm:gap-3">
                                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs sm:text-sm shrink-0">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-xs font-black text-emerald-900">Terima Kasih! Seluruh Tagihan Lunas</h4>
                                            <p class="text-[10px] sm:text-[11px] text-emerald-700 leading-tight mt-0.5">Partisipasi Anda sangat berarti bagi kenyamanan & keamanan lingkungan.</p>
                                        </div>
                                    </div>
                                @endif

                                <!-- List of Unpaid / Pending Bills -->
                                <div class="divide-y divide-slate-100">
                                    @forelse($tagihanList as $item)
                                        @php
                                            $iuran = $item['iuran'];
                                            $status = $item['status'];
                                        @endphp
                                        <div class="py-2.5 sm:py-3.5 flex items-center justify-between gap-2.5 sm:gap-4">
                                            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl {{ $status === 'Pending' ? 'bg-blue-50 text-blue-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center text-xs sm:text-base shrink-0">
                                                    <i class="fas {{ $status === 'Pending' ? 'fa-clock' : 'fa-hourglass-start' }}"></i>
                                                </div>
                                                <div class="min-w-0">
                                                    <h4 class="text-xs font-black text-slate-800 truncate capitalize">{{ $iuran->title }}</h4>
                                                    <p class="text-[10px] sm:text-[10.5px] text-slate-400 font-medium truncate mt-0.5">Tipe: {{ $iuran->type }} • Periode {{ date('F Y') }}</p>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                                                <div class="text-right">
                                                    <p class="text-xs font-black text-slate-800 font-mono">Rp {{ number_format($item['amount'], 0, ',', '.') }}</p>
                                                    <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded text-[8.5px] sm:text-[9.5px] font-black uppercase tracking-wider {{ $status === 'Pending' ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800' }}">
                                                        {{ $status === 'Pending' ? 'MENUNGGU VERIFIKASI' : 'BELUM BAYAR' }}
                                                    </span>
                                                </div>
                                                @if($status === 'Belum Lunas')
                                                    <a href="{{ route('portal-warga.tagihan') }}" class="px-2.5 py-1 sm:px-3 sm:py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[11px] sm:text-xs font-bold transition-all shadow-sm">
                                                        Bayar
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="py-6 text-center text-slate-400">
                                            <i class="fas fa-check-circle text-emerald-500 text-2xl mb-1.5"></i>
                                            <p class="text-xs font-medium text-slate-600">Semua tagihan iuran keluarga Anda telah lunas.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>


                            <!-- Section 2: Pengumuman & Agenda RT Terkini -->
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-6">
                                <div class="flex items-center justify-between pb-3 sm:pb-4 mb-3 sm:mb-4 border-b border-slate-100 gap-2">
                                    <div>
                                        <h3 class="text-xs sm:text-sm font-black text-slate-800 uppercase tracking-wider flex items-center gap-1.5 sm:gap-2">
                                            <i class="fas fa-bullhorn text-amber-500 text-sm sm:text-base"></i> Pengumuman & Agenda
                                        </h3>
                                        <p class="text-[10px] sm:text-[11px] text-slate-400 font-medium">Informasi resmi kegiatan gotong royong & pengurus</p>
                                    </div>
                                    <a href="{{ route('portal-warga.pengumuman') }}" class="px-2.5 py-1 sm:px-3 sm:py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-bold transition-colors flex items-center gap-1 shrink-0">
                                        <span>Semua</span> <i class="fas fa-arrow-right text-[9px] sm:text-[10px]"></i>
                                    </a>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-4">
                                    @forelse($pengumumans as $p)
                                        @php
                                            $category = $p->category ?? 'Informasi';
                                            $gradient = match($category) {
                                                'Penting' => 'from-rose-500 to-red-600',
                                                'Kerja Bakti' => 'from-emerald-500 to-teal-600',
                                                'Rapat' => 'from-indigo-600 to-violet-700',
                                                default => 'from-amber-500 to-orange-500',
                                            };
                                            $icon = match($category) {
                                                'Penting' => 'fa-exclamation-triangle',
                                                'Kerja Bakti' => 'fa-tools',
                                                'Rapat' => 'fa-users',
                                                default => 'fa-bullhorn',
                                            };
                                            $formattedDate = $p->event_date ? \Carbon\Carbon::parse($p->event_date)->translatedFormat('d M Y • H:i') . ' WIB' : 'Pengumuman Umum';
                                        @endphp
                                        <div class="bg-white rounded-2xl border border-slate-200/90 hover:border-indigo-400 hover:shadow-lg transition-all flex flex-col justify-between overflow-hidden group shadow-sm">
                                            <div>
                                                <!-- Top Category Header Banner -->
                                                <div class="px-3.5 sm:px-4 py-2 sm:py-2.5 bg-gradient-to-r {{ $gradient }} text-white flex items-center justify-between">
                                                    <div class="flex items-center gap-1.5">
                                                        <i class="fas {{ $icon }} text-[10px] sm:text-xs"></i>
                                                        <span class="text-[9px] sm:text-[9.5px] font-black tracking-widest uppercase">{{ strtoupper($category) }}</span>
                                                    </div>
                                                    @if($p->is_pinned)
                                                        <span class="px-2 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[8px] font-black uppercase tracking-wider shadow-sm flex items-center gap-1">
                                                            <i class="fas fa-thumbtack text-[7.5px]"></i> PINNED
                                                        </span>
                                                    @endif
                                                </div>

                                                <!-- Content Body -->
                                                <div class="p-3.5 sm:p-4 space-y-2">
                                                    <h4 class="text-xs sm:text-sm font-black text-slate-800 uppercase tracking-tight leading-snug group-hover:text-indigo-600 transition-colors line-clamp-2">
                                                        {{ $p->title }}
                                                    </h4>

                                                    @if(!empty($p->content))
                                                        <p class="text-[11px] sm:text-xs text-slate-500 font-normal leading-relaxed line-clamp-2 sm:line-clamp-3">
                                                            {{ $p->content }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Card Bottom Metadata & Action -->
                                            <div class="px-3.5 sm:px-4 pb-3.5 sm:pb-4 pt-1 space-y-2.5">
                                                <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-100 space-y-1 text-[10.5px] font-semibold text-slate-700">
                                                    <div class="flex items-center gap-1.5 truncate">
                                                        <i class="far fa-calendar-alt text-indigo-600 text-[11px] shrink-0"></i>
                                                        <span class="truncate">{{ $formattedDate }}</span>
                                                    </div>
                                                    @if($p->location)
                                                        <div class="flex items-center gap-1.5 truncate text-slate-600">
                                                            <i class="fas fa-map-marker-alt text-rose-500 text-[11px] shrink-0"></i>
                                                            <span class="truncate">{{ $p->location }}</span>
                                                        </div>
                                                    @endif
                                                </div>

                                                <button type="button"
                                                        data-title="{{ $p->title }}"
                                                        data-category="{{ $category }}"
                                                        data-date="{{ $formattedDate }}"
                                                        data-location="{{ $p->location }}"
                                                        data-content="{{ $p->content }}"
                                                        onclick="showPengumumanDetail(this)"
                                                        class="w-full py-2 px-3 bg-slate-100 hover:bg-indigo-600 text-slate-700 hover:text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5 shadow-sm active:scale-98">
                                                    <i class="fas fa-eye text-xs"></i> <span>Lihat Poster Siaran</span>
                                                </button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-span-full py-8 text-center text-slate-400 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                                            <i class="fas fa-bullhorn text-2xl mb-1.5 text-slate-300"></i>
                                            <p class="text-xs font-medium">Belum ada pengumuman yang diterbitkan saat ini.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                        </div>

                        <!-- Right Column: Profil Keluarga & Layanan Cepat (4 cols) -->
                        <div class="lg:col-span-4 space-y-6">
                            
                            <!-- Card 1: Data Kartu Keluarga Terdaftar (Modern Mobile App Style) -->
                            <div class="bg-white rounded-xl border border-slate-200/90 shadow-sm overflow-hidden group hover:border-emerald-300 transition-all">
                                
                                <!-- Card Header with Gradient Strip -->
                                <div class="p-4 sm:p-5 bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white relative overflow-hidden">
                                    <div class="relative z-10 flex items-center justify-between">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-9 h-9 rounded-xl bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 flex items-center justify-center text-sm shadow-inner">
                                                <i class="fas fa-people-roof"></i>
                                            </div>
                                            <div>
                                                <h3 class="text-xs font-black uppercase tracking-wider text-white">Keluarga Saya</h3>
                                                <p class="text-[10px] text-indigo-200/80 font-medium">RT 02 / RW 09 Cluster</p>
                                            </div>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 flex items-center gap-1.5 shadow-sm">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                            {{ $kk->residence_status ?? 'Warga Tetap' }}
                                        </span>
                                    </div>

                                    <!-- Ambient Background Accent -->
                                    <div class="absolute -right-8 -bottom-8 w-28 h-28 bg-emerald-500/10 rounded-full blur-xl pointer-events-none"></div>
                                </div>

                                <div class="p-4 sm:p-5 space-y-3.5">
                                    <!-- Kepala Keluarga Profile Highlight -->
                                    <div class="p-3 sm:p-3.5 bg-gradient-to-br from-slate-50 to-indigo-50/40 rounded-2xl border border-slate-100 flex items-center gap-3">
                                        @php
                                            $kepalaName = $kk->kepalaKeluarga?->name ?? $warga?->name ?? 'Warga RT 02';
                                            $initials = collect(explode(' ', $kepalaName))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                                        @endphp
                                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white font-black text-xs sm:text-sm flex items-center justify-center shadow-md shadow-emerald-600/20 shrink-0">
                                            {{ $initials }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <span class="text-[8.5px] sm:text-[9px] font-extrabold uppercase tracking-wider text-emerald-700 bg-emerald-100/70 px-2 py-0.5 rounded-md inline-block mb-0.5">Kepala Keluarga</span>
                                            <h4 class="text-xs sm:text-sm font-black text-slate-900 truncate">{{ $kepalaName }}</h4>
                                        </div>
                                    </div>

                                    <!-- Address / House Location Box -->
                                    <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100/80 space-y-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[9.5px] font-bold text-slate-400 uppercase tracking-wider">Unit / Alamat Rumah</span>
                                            <span class="px-2 py-0.5 bg-rose-50 text-rose-600 border border-rose-200/80 rounded-md text-[9px] font-black flex items-center gap-1">
                                                <i class="fas fa-home text-[8px]"></i> {{ $kk->house_number ?? 'Blok B2 No. 08' }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-600 font-medium leading-tight pt-0.5 flex items-start gap-1.5">
                                            <i class="fas fa-location-dot text-rose-500 text-xs shrink-0 mt-0.5"></i>
                                            <span>{{ $kk->address ?? 'Jalan Mawar RT 02 / RW 09' }}</span>
                                        </p>
                                    </div>

                                    <!-- Family Members List (Mobile List UI) -->
                                    <div class="space-y-2">
                                        <div class="flex items-center justify-between px-1">
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                                                <i class="fas fa-users-viewfinder text-indigo-500"></i> Anggota Keluarga
                                            </span>
                                            <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded-full text-[9px] font-black border border-indigo-100">
                                                {{ $kk && $kk->wargas ? $kk->wargas->count() : 1 }} Jiwa
                                            </span>
                                        </div>

                                        <div class="space-y-1.5">
                                            @if($kk && $kk->wargas && $kk->wargas->count() > 0)
                                                @foreach($kk->wargas as $member)
                                                    @php
                                                        $rel = strtolower($member->relation ?? 'anggota');
                                                        $relBadge = match(true) {
                                                            str_contains($rel, 'kepala') => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                            str_contains($rel, 'istri') => 'bg-rose-50 text-rose-700 border-rose-200',
                                                            str_contains($rel, 'anak') => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                                                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                                                        };
                                                        $relIcon = match(true) {
                                                            str_contains($rel, 'kepala') => 'fa-user-tie',
                                                            str_contains($rel, 'istri') => 'fa-female',
                                                            str_contains($rel, 'anak') => 'fa-child-reaching',
                                                            default => 'fa-user',
                                                        };
                                                    @endphp
                                                    <div class="p-2 sm:p-2.5 bg-white hover:bg-slate-50 rounded-xl border border-slate-100 flex items-center justify-between gap-2 transition-all">
                                                        <div class="flex items-center gap-2 min-w-0">
                                                            <div class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center text-xs shrink-0">
                                                                <i class="fas {{ $relIcon }}"></i>
                                                            </div>
                                                            <div class="min-w-0">
                                                                <p class="text-[11px] sm:text-[11.5px] font-black text-slate-800 truncate leading-tight">{{ $member->name }}</p>
                                                            </div>
                                                        </div>
                                                        <span class="px-2 py-0.5 rounded-md text-[8.5px] sm:text-[9px] font-bold uppercase border {{ $relBadge }} shrink-0">
                                                            {{ $member->relation ?? 'Warga' }}
                                                        </span>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="p-2.5 bg-white rounded-xl border border-slate-100 flex items-center justify-between text-xs">
                                                    <span class="font-bold text-slate-700">{{ $warga->name ?? 'Kepala Keluarga' }}</span>
                                                    <span class="px-2 py-0.5 rounded-md text-[9px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Kepala Keluarga</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 2: Pintasan Pelayanan Mandiri -->
                            <div class="bg-gradient-to-br from-[#2a2185] to-[#1e1766] text-white rounded-2xl shadow-sm p-4 sm:p-5 space-y-3">
                                <h3 class="text-xs font-black uppercase tracking-wider text-indigo-200 flex items-center gap-2">
                                    <i class="fas fa-bolt text-amber-300"></i> Layanan Cepat Warga
                                </h3>

                                <div class="space-y-2 pt-1">
                                    <a href="{{ url('/surat/create') }}" class="w-full p-3 bg-white/10 hover:bg-white/20 rounded-xl font-bold text-xs text-white transition-all flex items-center justify-between">
                                        <span class="flex items-center gap-2">
                                            <i class="fas fa-file-signature text-amber-300"></i> Buat Surat Pengantar
                                        </span>
                                        <i class="fas fa-chevron-right text-[10px] text-emerald-200"></i>
                                    </a>

                                    <a href="{{ route('portal-warga.tagihan') }}" class="w-full p-3 bg-white/10 hover:bg-white/20 rounded-xl font-bold text-xs text-white transition-all flex items-center justify-between">
                                        <span class="flex items-center gap-2">
                                            <i class="fas fa-wallet text-emerald-300"></i> Cek Riwayat Pembayaran
                                        </span>
                                        <i class="fas fa-chevron-right text-[10px] text-emerald-200"></i>
                                    </a>

                                    <a href="{{ route('pesan.create') }}" class="w-full p-3 bg-white/10 hover:bg-white/20 rounded-xl font-bold text-xs text-white transition-all flex items-center justify-between">
                                        <span class="flex items-center gap-2">
                                            <i class="fas fa-comment-dots text-cyan-300"></i> Kirim Aspirasi / Keluhan
                                        </span>
                                        <i class="fas fa-chevron-right text-[10px] text-emerald-200"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Card 3: Kontak Cepat & Pos Keamanan RT -->
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-3">
                                <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                    <i class="fas fa-phone-volume text-emerald-600"></i> Kontak Penting RT 02
                                </h3>

                                <div class="space-y-2.5 text-xs">
                                    @php
                                        $ketuaName = $ketuaRt?->warga?->name ?? 'Belum ditentukan';
                                        $ketuaPhone = $ketuaRt?->warga?->phone ?? '-';
                                        $satpamName = $kontakKeamanan?->warga?->name ?? 'Siaga 24 Jam';
                                        $satpamPhone = $kontakKeamanan?->warga?->phone ?? '-';
                                    @endphp

                                    <div class="flex items-center justify-between p-2.5 bg-slate-50 rounded-xl">
                                        <div>
                                            <p class="font-extrabold text-slate-800">{{ $ketuaRt->position ?? 'Ketua RT 02' }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $ketuaName }}</p>
                                        </div>
                                        @if($ketuaPhone && $ketuaPhone !== '-')
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', (str_starts_with($ketuaPhone, '0') ? '62' . substr($ketuaPhone, 1) : $ketuaPhone)) }}" target="_blank" class="px-2.5 py-1 bg-emerald-100 hover:bg-emerald-200 text-emerald-800 rounded-lg text-[10px] font-mono font-bold transition-colors flex items-center gap-1">
                                                <i class="fab fa-whatsapp text-xs"></i> {{ $ketuaPhone }}
                                            </a>
                                        @else
                                            <span class="px-2.5 py-1 bg-slate-100 text-slate-500 rounded-lg text-[10px] font-mono font-bold">
                                                {{ $ketuaPhone }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-between p-2.5 bg-slate-50 rounded-xl">
                                        <div>
                                            <p class="font-extrabold text-slate-800">{{ $kontakKeamanan ? ($kontakKeamanan->position ?? 'Pos Keamanan') : 'Pos Satpam Ronda' }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $satpamName }}</p>
                                        </div>
                                        @if($satpamPhone && $satpamPhone !== '-')
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', (str_starts_with($satpamPhone, '0') ? '62' . substr($satpamPhone, 1) : $satpamPhone)) }}" target="_blank" class="px-2.5 py-1 bg-blue-100 hover:bg-blue-200 text-blue-800 rounded-lg text-[10px] font-mono font-bold transition-colors flex items-center gap-1">
                                                <i class="fab fa-whatsapp text-xs"></i> {{ $satpamPhone }}
                                            </a>
                                        @else
                                            <span class="px-2.5 py-1 bg-slate-100 text-slate-500 rounded-lg text-[10px] font-mono font-bold">
                                                {{ $satpamPhone }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

        </div>
    </div>

    <!-- Mobile Bottom Navigation Bar -->
    @include('layouts.bottom-nav')

    <!-- SweetAlert2 CDN & Announcement Poster Modal Script -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function showPengumumanDetail(btn) {
            const title = btn.getAttribute('data-title') || 'Pengumuman RT';
            const category = btn.getAttribute('data-category') || 'Informasi';
            const date = btn.getAttribute('data-date') || 'Pengumuman Umum';
            const location = btn.getAttribute('data-location') || '';
            const content = btn.getAttribute('data-content') || '';

            let bannerGradient = 'from-amber-400 via-amber-500 to-yellow-500';
            let pillColor = 'bg-slate-900 text-white font-black';
            let badgeBg = 'bg-amber-100/80 text-amber-900 border-amber-300';
            let icon = 'fa-bullhorn';

            if (category === 'Penting') {
                bannerGradient = 'from-rose-500 via-red-500 to-rose-600';
                pillColor = 'bg-rose-700 text-white';
                badgeBg = 'bg-white/20 text-white border-white/30';
                icon = 'fa-exclamation-triangle';
            } else if (category === 'Kerja Bakti') {
                bannerGradient = 'from-emerald-500 via-teal-500 to-emerald-600';
                pillColor = 'bg-amber-400 text-slate-950 font-black';
                badgeBg = 'bg-white/20 text-white border-white/30';
                icon = 'fa-tools';
            } else if (category === 'Rapat') {
                bannerGradient = 'from-indigo-600 via-violet-600 to-purple-700';
                pillColor = 'bg-emerald-500 text-white';
                badgeBg = 'bg-white/20 text-white border-white/30';
                icon = 'fa-users';
            }

            Swal.fire({
                padding: 0,
                width: '650px',
                showConfirmButton: true,
                confirmButtonColor: '#0f172a',
                confirmButtonText: '<i class="fas fa-check-circle"></i> Selesai Membaca',
                customClass: {
                    popup: 'rounded-xl shadow-2xl overflow-hidden border-0 font-sans'
                },
                html: `
                    <!-- OFFICIAL POSTER BANNER MODAL -->
                    <div class="bg-gradient-to-br ${bannerGradient} p-5 sm:p-8 text-slate-900 relative min-h-[400px] flex flex-col justify-between">
                        
                        <!-- Top Header Strip & Badges -->
                        <div class="relative z-10">
                            <div class="flex items-center justify-between gap-2 pb-3 mb-3 sm:mb-4 border-b border-black/10">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-900 animate-pulse"></span>
                                    <span class="text-[9.5px] sm:text-[10px] font-black uppercase tracking-widest text-slate-900">RUKUN TETANGGA 02 / RW 09</span>
                                </div>
                                <span class="px-3 py-1 rounded-full ${badgeBg} border text-[9px] sm:text-[9.5px] font-black uppercase tracking-wider backdrop-blur-md shadow-sm">
                                    <i class="fas ${icon}"></i> ${category.toUpperCase()}
                                </span>
                            </div>

                            <!-- Dual Megaphone Banner Title -->
                            <div class="relative py-2 flex items-center justify-between">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-white/30 backdrop-blur-md flex items-center justify-center text-slate-900 shadow-sm shrink-0 -rotate-12">
                                    <i class="fas fa-bullhorn text-xl sm:text-2xl"></i>
                                </div>

                                <div class="text-center px-3 sm:px-4 flex-1">
                                    <h1 class="text-xl sm:text-3xl font-black uppercase tracking-wider text-slate-900 drop-shadow-sm leading-none">
                                        PENGUMUMAN
                                    </h1>
                                    <p class="text-[9px] sm:text-[10px] font-extrabold uppercase tracking-widest text-slate-800/80 mt-1">SIARAN RESMI WARGA RT 02</p>
                                </div>

                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-white/30 backdrop-blur-md flex items-center justify-center text-slate-900 shadow-sm shrink-0 rotate-12">
                                    <i class="fas fa-bell text-xl sm:text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Inner White Poster Content Box -->
                        <div class="my-3 sm:my-4 relative z-10 bg-white rounded-xl p-5 sm:p-6 shadow-xl border border-slate-100 text-center space-y-3 sm:space-y-4">
                            <!-- Announcement Title -->
                            <h2 class="text-sm sm:text-lg font-black text-slate-900 uppercase tracking-tight leading-snug">
                                ${title}
                            </h2>

                            <!-- Content Description -->
                            ${content ? `
                                <div class="text-xs sm:text-sm text-slate-700 font-medium leading-relaxed max-h-52 overflow-y-auto whitespace-pre-line text-center px-1 sm:px-2">
                                    ${content}
                                </div>
                            ` : ''}

                            <!-- Event Date Schedule Green Pill Badge -->
                            <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-2">
                                <div class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full ${pillColor} shadow-md text-[11px] sm:text-xs font-black uppercase tracking-wider">
                                    <i class="far fa-calendar-alt"></i> ${date}
                                </div>
                                ${location ? `
                                    <div class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-full bg-rose-50 text-rose-600 border border-rose-200 text-[11px] sm:text-xs font-bold uppercase shadow-sm">
                                        <i class="fas fa-map-marker-alt text-rose-500"></i> ${location}
                                    </div>
                                ` : ''}
                            </div>
                        </div>

                        <!-- Footer Publisher & WA Button -->
                        <div class="relative z-10 flex flex-col sm:flex-row items-center justify-between gap-2.5 text-xs text-slate-900 font-bold border-t border-black/10 pt-3">
                            <span class="text-[10px] sm:text-[10.5px] uppercase tracking-wider text-center sm:text-left">Diterbitkan Oleh: <strong>Pengurus RT 02 / RW 09</strong></span>
                            <button onclick="window.open('https://wa.me/?text=' + encodeURIComponent('*PENGUMUMAN RT 02*\n\nAgenda: *' + title + '*\nWaktu: ' + date + '\n\n- Pengurus RT 02'), '_blank')" class="w-full sm:w-auto px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-extrabold text-[11px] flex items-center justify-center gap-1.5 shadow-md transition-all">
                                <i class="fab fa-whatsapp text-sm"></i> Share WA
                            </button>
                        </div>

                    </div>
                `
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
</body>
</html>
