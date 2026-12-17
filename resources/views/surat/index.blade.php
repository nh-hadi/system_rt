<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ !empty($isModeWarga) ? 'Layanan Surat Mandiri Warga' : 'Layanan & Verifikasi Surat Pengantar RT' }} - Sistem RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .active-filter {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25) !important;
            border-color: transparent !important;
        }
        .active-filter span.dot {
            background-color: #ffffff !important;
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 min-h-screen text-slate-800 dark:text-slate-100 font-sans antialiased">
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area (Full Screen Width) -->
            <main class="content-area p-3 sm:p-5 w-full">
                <div class="w-full pb-20 md:pb-12 space-y-3.5 sm:space-y-5">
                    
                    <!-- ================= 1. HERO BANNER (EXECUTIVE DESIGN SYSTEM) ================= -->
                    <div class="bg-gradient-to-br from-indigo-700 via-indigo-800 to-purple-900 rounded-2xl p-4 sm:p-6 text-white shadow-xl relative overflow-hidden" style="box-shadow:0 15px 40px -10px rgba(79,70,229,0.35)">
                        <!-- Decorative ambient glows -->
                        <div class="absolute -top-12 -right-12 w-56 h-56 bg-indigo-400/20 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="absolute -bottom-12 -left-12 w-56 h-56 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="absolute inset-0 opacity-[0.03]" style="background-image:repeating-linear-gradient(0deg,white 0,white 1px,transparent 1px,transparent 40px),repeating-linear-gradient(90deg,white 0,white 1px,transparent 1px,transparent 40px)"></div>

                        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <!-- Left Section: Badges & Titles -->
                            <div class="space-y-1.5">
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-white text-[11px] font-bold uppercase tracking-wider">
                                    <i class="fas fa-file-signature text-amber-300"></i>
                                    <span>{{ !empty($isModeWarga) ? 'Layanan Mandiri Warga' : 'Administrasi Pengurus RT' }}</span>
                                    <span class="text-white/40">•</span>
                                    <span class="text-indigo-200 font-semibold normal-case">
                                        {{ $selectedMonth === 'all' ? 'Semua Periode' : ($monthsList[$selectedMonth] ?? $selectedMonth) . ' ' . $selectedYear }}
                                    </span>
                                </div>
                                <h1 class="text-lg sm:text-2xl font-black tracking-tight text-white flex items-center gap-2">
                                    <span>{{ !empty($isModeWarga) ? 'Surat Pengantar Saya & Keluarga' : 'Layanan & Verifikasi Surat Pengantar' }}</span>
                                </h1>
                                <p class="text-xs sm:text-sm text-indigo-100/90 font-medium max-w-xl">
                                    {{ !empty($isModeWarga) 
                                        ? 'Ajukan dan pantau surat pengantar RT untuk Anda dan keluarga.' 
                                        : 'Kelola permohonan dan penerbitan surat pengantar warga RT.' }}
                                </p>
                            </div>

                            <!-- Right Section: Primary Action Button -->
                            <div class="flex items-center gap-2.5 shrink-0 w-full sm:w-auto">
                                @if(empty($isModeWarga))
                                    <a href="{{ route('pengaturan.index', ['tab' => 'surat']) }}" title="Pengaturan Daftar Surat" class="px-3.5 py-2.5 sm:py-3 bg-white/15 hover:bg-white/25 text-white rounded-xl border border-white/20 flex items-center justify-center transition-all active:scale-95 shrink-0">
                                        <i class="fas fa-cog text-sm"></i>
                                    </a>
                                @endif
                                <a href="{{ url('/surat/create') }}" class="flex-1 sm:flex-initial sm:w-auto px-5 py-2.5 sm:py-3 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 font-black text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-amber-500/25 flex items-center justify-center gap-2 transition-all active:scale-95 cursor-pointer">
                                    <i class="fas fa-plus-circle text-sm"></i>
                                    <span>{{ !empty($isModeWarga) ? 'Ajukan Surat Baru' : 'Buat Surat Warga' }}</span>
                                </a>
                            </div>
                        </div>

                        <!-- Mini Stats Row Embedded in Hero Banner -->
                        <div class="grid grid-cols-3 gap-1.5 sm:gap-3.5 mt-3 sm:mt-5 pt-3 sm:pt-4 border-t border-white/10">
                            <!-- Total Pengajuan -->
                            <div class="bg-white/10 backdrop-blur-md rounded-xl p-2 sm:p-3.5 border border-white/10 flex flex-col sm:flex-row items-center sm:items-center text-center sm:text-left gap-1 sm:gap-3">
                                <div class="w-7 h-7 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-indigo-500/30 text-amber-300 flex items-center justify-center text-xs sm:text-base font-bold shrink-0">
                                    <i class="fas fa-folder-open"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[9.5px] sm:text-[11px] font-bold text-indigo-200 uppercase tracking-tight sm:tracking-wider leading-tight">Total Surat</p>
                                    <h4 class="text-xs sm:text-lg font-black text-white leading-tight mt-0.5">{{ $totalSurat }} <span class="text-[9.5px] sm:text-xs font-normal text-indigo-200">Surat</span></h4>
                                </div>
                            </div>

                            <!-- Disetujui -->
                            <div class="bg-white/10 backdrop-blur-md rounded-xl p-2 sm:p-3.5 border border-white/10 flex flex-col sm:flex-row items-center sm:items-center text-center sm:text-left gap-1 sm:gap-3">
                                <div class="w-7 h-7 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-emerald-500/30 text-emerald-300 flex items-center justify-center text-xs sm:text-base font-bold shrink-0">
                                    <i class="fas fa-check-double"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[9.5px] sm:text-[11px] font-bold text-emerald-200 uppercase tracking-tight sm:tracking-wider leading-tight">Disetujui</p>
                                    <h4 class="text-xs sm:text-lg font-black text-white leading-tight mt-0.5">{{ $totalDisetujui }} <span class="text-[9.5px] sm:text-xs font-normal text-emerald-200">Surat</span></h4>
                                </div>
                            </div>

                            <!-- Menunggu -->
                            <div class="bg-white/10 backdrop-blur-md rounded-xl p-2 sm:p-3.5 border border-white/10 flex flex-col sm:flex-row items-center sm:items-center text-center sm:text-left gap-1 sm:gap-3">
                                <div class="w-7 h-7 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-amber-500/30 text-amber-300 flex items-center justify-center text-xs sm:text-base font-bold shrink-0">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[9.5px] sm:text-[11px] font-bold text-amber-200 uppercase tracking-tight sm:tracking-wider leading-tight">Menunggu</p>
                                    <h4 class="text-xs sm:text-lg font-black text-white leading-tight mt-0.5">{{ $totalMenunggu }} <span class="text-[9.5px] sm:text-xs font-normal text-amber-200">Surat</span></h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ================= 2. SEARCH & FILTER TOOLBAR ================= -->
                    <div class="bg-white dark:bg-slate-900 rounded-2xl p-3 sm:p-4 border border-slate-200 dark:border-slate-800 shadow-sm space-y-3">
                        
                        <!-- Top Controls: Search Input + Month & Year Selects -->
                        <div class="flex flex-col md:flex-row items-stretch md:items-center gap-2.5">
                            
                            <!-- Search Box -->
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fas fa-search text-xs"></i>
                                </div>
                                <input type="text" id="search-surat" onkeyup="searchSuratTable()" placeholder="Cari nama pemohon, jenis surat, NIK, keperluan..." 
                                    class="w-full h-10 pl-9 pr-9 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-800 dark:text-slate-100 placeholder:text-slate-400 outline-none focus:border-indigo-600 focus:bg-white dark:focus:bg-slate-800 transition-all">
                                <button type="button" id="btn-clear-search" onclick="clearSuratSearch()" class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-xs cursor-pointer">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            </div>

                            <!-- Month & Year Select Form -->
                            <form method="GET" action="{{ route('surat.index') }}" class="flex items-center gap-2 shrink-0 flex-wrap">
                                <div class="relative">
                                    <select name="type" onchange="this.form.submit()" class="h-10 pl-3 pr-8 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-800 dark:text-slate-200 outline-none focus:border-indigo-600 cursor-pointer appearance-none">
                                        <option value="all" {{ empty($selectedType) || $selectedType === 'all' ? 'selected' : '' }}>Semua Jenis Surat</option>
                                        @foreach($availableTypes ?? [] as $tName)
                                            <option value="{{ $tName }}" {{ ($selectedType ?? '') === $tName ? 'selected' : '' }}>
                                                {{ $tName }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                        <i class="fas fa-chevron-down text-[10px]"></i>
                                    </div>
                                </div>
                                <div class="relative">
                                    <select name="month" onchange="this.form.submit()" class="h-10 pl-3 pr-8 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-800 dark:text-slate-200 outline-none focus:border-indigo-600 cursor-pointer appearance-none">
                                        <option value="all" {{ $selectedMonth === 'all' ? 'selected' : '' }}>Semua Bulan</option>
                                        @foreach($monthsList as $mCode => $mName)
                                            <option value="{{ $mCode }}" {{ $selectedMonth == $mCode ? 'selected' : '' }}>
                                                {{ $mName }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                        <i class="fas fa-chevron-down text-[10px]"></i>
                                    </div>
                                </div>

                                <div class="relative">
                                    <select name="year" onchange="this.form.submit()" class="h-10 pl-3 pr-8 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-800 dark:text-slate-200 outline-none focus:border-indigo-600 cursor-pointer appearance-none">
                                        @foreach($yearsList as $yr)
                                            <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                        <i class="fas fa-chevron-down text-[10px]"></i>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Status Filter Category Pills (Horizontally Scrollable on Mobile) -->
                        <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto no-scrollbar pb-0.5 pt-0.5">
                            <button type="button" onclick="filterSuratCategory('all', this)" class="btn-surat-filter active-filter shrink-0 px-3.5 py-1.5 rounded-lg text-xs font-black uppercase tracking-wider border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 transition-all flex items-center gap-1.5 active:scale-95 cursor-pointer">
                                <i class="fas fa-list-check text-[10px]"></i>
                                <span>Semua ({{ $totalSurat }})</span>
                            </button>
                            <button type="button" onclick="filterSuratCategory('disetujui', this)" class="btn-surat-filter shrink-0 px-3.5 py-1.5 rounded-lg text-xs font-black uppercase tracking-wider border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 transition-all flex items-center gap-1.5 active:scale-95 cursor-pointer">
                                <span class="dot w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>Disetujui ({{ $totalDisetujui }})</span>
                            </button>
                            <button type="button" onclick="filterSuratCategory('menunggu', this)" class="btn-surat-filter shrink-0 px-3.5 py-1.5 rounded-lg text-xs font-black uppercase tracking-wider border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 transition-all flex items-center gap-1.5 active:scale-95 cursor-pointer">
                                <span class="dot w-2 h-2 rounded-full bg-amber-500"></span>
                                <span>Menunggu ({{ $totalMenunggu }})</span>
                            </button>
                            @php $totalDitolak = $surats->where('status', 'Ditolak')->count(); @endphp
                            @if($totalDitolak > 0)
                                <button type="button" onclick="filterSuratCategory('ditolak', this)" class="btn-surat-filter shrink-0 px-3.5 py-1.5 rounded-lg text-xs font-black uppercase tracking-wider border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 transition-all flex items-center gap-1.5 active:scale-95 cursor-pointer">
                                    <span class="dot w-2 h-2 rounded-full bg-rose-500"></span>
                                    <span>Ditolak ({{ $totalDitolak }})</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- ================= 3. DATA TABLE (DESKTOP) & SMART CARDS (MOBILE) ================= -->
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                        
                        <!-- Desktop Table View -->
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs" id="table-surat">
                                <thead>
                                    <tr class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider bg-slate-50 dark:bg-slate-800/80 border-b border-slate-100 dark:border-slate-800">
                                        <th class="py-3 px-4 w-12 text-center">No</th>
                                        <th class="py-3 px-4">Pemohon & Alamat</th>
                                        <th class="py-3 px-4">Jenis Surat</th>
                                        <th class="py-3 px-4">Keperluan & No. Surat</th>
                                        <th class="py-3 px-4">Tanggal Pengajuan</th>
                                        <th class="py-3 px-4 text-center">Status</th>
                                        <th class="py-3 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-medium text-slate-700 dark:text-slate-300">
                                    @forelse($surats as $index => $surat)
                                        @php
                                            $wargaObj = $surat->warga;
                                            $cleanPhone = $wargaObj?->phone ? preg_replace('/[^0-9]/', '', $wargaObj->phone) : null;
                                            if ($cleanPhone && str_starts_with($cleanPhone, '0')) {
                                                $cleanPhone = '62' . substr($cleanPhone, 1);
                                            }
                                            $alamatLengkap = ($wargaObj?->blok ? 'Blok ' . $wargaObj->blok : '') . ($wargaObj?->nomor_rumah ? ' No. ' . $wargaObj->nomor_rumah : '');
                                        @endphp
                                        <tr class="status-row status-{{ strtolower($surat->status) }} hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                            <!-- No -->
                                            <td class="py-3.5 px-4 text-center text-slate-400 font-mono font-bold">
                                                {{ $index + 1 }}
                                            </td>

                                            <!-- Pemohon & Alamat -->
                                            <td class="py-3.5 px-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-purple-600 text-white font-black flex items-center justify-center text-xs uppercase shrink-0 shadow-sm">
                                                        {{ substr($wargaObj?->name ?? 'W', 0, 2) }}
                                                    </div>
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-1.5">
                                                            <h4 class="font-bold text-slate-900 dark:text-white text-xs truncate">{{ $wargaObj?->name ?? 'Warga' }}</h4>
                                                            @if($cleanPhone)
                                                                <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20Bpk/Ibu%20{{ urlencode($wargaObj?->name ?? 'Warga') }},%20terkait%20pengajuan%20surat%20{{ urlencode($surat->type) }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 text-xs shrink-0" title="Kirim Pesan WhatsApp">
                                                                    <i class="fab fa-whatsapp"></i>
                                                                </a>
                                                            @endif
                                                        </div>
                                                        <div class="text-[11px] text-slate-400 dark:text-slate-500 font-medium flex items-center gap-1.5 mt-0.5">
                                                            <span class="font-mono">NIK: {{ $wargaObj?->nik ?? '-' }}</span>
                                                            @if($alamatLengkap)
                                                                <span>•</span>
                                                                <span>{{ $alamatLengkap }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <!-- Jenis Surat -->
                                            <td class="py-3.5 px-4">
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-indigo-50 dark:bg-indigo-950/70 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800 rounded-lg text-xs font-bold whitespace-nowrap">
                                                    <i class="fas fa-file-lines text-[11px] text-indigo-500"></i>
                                                    {{ $surat->type }}
                                                </span>
                                            </td>

                                            <!-- Keperluan -->
                                            <td class="py-3.5 px-4 max-w-xs">
                                                @if($surat->status == 'Disetujui' || $surat->status == 'Selesai')
                                                    <div class="flex items-center gap-1 text-[11px] font-mono font-bold text-emerald-700 dark:text-emerald-400 mb-0.5">
                                                        <i class="fas fa-shield-halved text-[10px]"></i>
                                                        <span>No: {{ $surat->letter_number ?? '-' }}</span>
                                                    </div>
                                                @endif
                                                <p class="font-medium text-slate-800 dark:text-slate-200 text-xs truncate" title="{{ $surat->reason }}">
                                                    {{ $surat->reason }}
                                                </p>
                                                @if($surat->status == 'Ditolak' && $surat->rejection_reason)
                                                    <p class="text-[10.5px] text-rose-500 font-medium italic mt-0.5 truncate">
                                                        Alasan: {{ $surat->rejection_reason }}
                                                    </p>
                                                @endif
                                            </td>

                                            <!-- Tanggal -->
                                            <td class="py-3.5 px-4 whitespace-nowrap">
                                                <span class="font-mono text-slate-700 dark:text-slate-300 text-xs font-semibold block">
                                                    {{ $surat->created_at?->format('d M Y') }}
                                                </span>
                                                <span class="text-[10px] text-slate-400">
                                                    {{ $surat->created_at?->diffForHumans() }}
                                                </span>
                                            </td>

                                            <!-- Status -->
                                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                                @if($surat->status == 'Disetujui' || $surat->status == 'Selesai')
                                                    <span class="px-2.5 py-1 bg-emerald-100 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800 rounded-full text-[10px] font-black uppercase tracking-wider inline-flex items-center gap-1">
                                                        <i class="fas fa-check-circle text-[10px]"></i> Disetujui
                                                    </span>
                                                @elseif($surat->status == 'Ditolak')
                                                    <span class="px-2.5 py-1 bg-rose-100 dark:bg-rose-950/80 text-rose-800 dark:text-rose-300 border border-rose-300 dark:border-rose-800 rounded-full text-[10px] font-black uppercase tracking-wider inline-flex items-center gap-1">
                                                        <i class="fas fa-times-circle text-[10px]"></i> Ditolak
                                                    </span>
                                                @else
                                                    <span class="px-2.5 py-1 bg-amber-100 dark:bg-amber-950/80 text-amber-800 dark:text-amber-300 border border-amber-300 dark:border-amber-800 rounded-full text-[10px] font-black uppercase tracking-wider inline-flex items-center gap-1">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-pulse"></span>
                                                        Menunggu
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- Aksi -->
                                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                                <div class="flex items-center justify-end gap-1.5">
                                                    <!-- Detail Button -->
                                                    <button type="button" data-surat-detail-id="{{ $surat->id }}" onclick="bukaDetailSurat({{ json_encode([
                                                        'id' => $surat->id,
                                                        'type' => $surat->type,
                                                        'name' => $wargaObj?->name ?? 'Warga',
                                                        'nik' => $wargaObj?->nik ?? '-',
                                                        'phone' => $wargaObj?->phone ?? '-',
                                                        'clean_phone' => $cleanPhone,
                                                        'alamat' => $alamatLengkap ?: 'RT 02 / RW 01',
                                                        'reason' => $surat->reason,
                                                        'status' => $surat->status,
                                                        'letter_number' => $surat->letter_number,
                                                        'date' => $surat->created_at?->format('d F Y'),
                                                        'rejection_reason' => $surat->rejection_reason,
                                                        'print_url' => route('surat.print', $surat->id),
                                                        'is_pengurus' => empty($isModeWarga)
                                                    ]) }})" class="p-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-lg text-xs font-bold transition-all cursor-pointer" title="Lihat Detail Lengkap">
                                                        <i class="fas fa-eye"></i>
                                                    </button>

                                                    @if(in_array($surat->status, ['Menunggu', 'Pending']))
                                                        @if(!empty($isModeWarga))
                                                            <span class="text-[11px] font-bold text-amber-600 dark:text-amber-400 inline-flex items-center gap-1 px-2 py-1 bg-amber-50 dark:bg-amber-950/50 rounded-lg border border-amber-200/60">
                                                                <i class="fas fa-hourglass-half text-[10px]"></i> Antrean RT
                                                            </span>

                                                            <!-- Tombol Batalkan Pengajuan oleh Warga -->
                                                            <form id="form-cancel-{{ $surat->id }}" action="{{ route('surat.cancel', $surat->id) }}" method="POST" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" onclick="konfirmasiBatalSurat({{ $surat->id }}, '{{ addslashes($surat->type) }}')" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800/60 rounded-lg text-xs font-bold transition-all cursor-pointer inline-flex items-center gap-1 active:scale-95" title="Batalkan Permohonan Surat Ini">
                                                                    <i class="fas fa-trash-alt text-[10px]"></i> Batalkan
                                                                </button>
                                                            </form>
                                                        @else
                                                            <form id="form-approve-{{ $surat->id }}" action="{{ route('surat.approve', $surat->id) }}" method="POST" class="inline">
                                                                @csrf
                                                                <button type="button" onclick="konfirmasiSetujui({{ $surat->id }}, '{{ addslashes($wargaObj?->name ?? 'Warga') }}', '{{ addslashes($surat->type) }}')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white rounded-lg text-xs font-black uppercase tracking-wider transition-all inline-flex items-center gap-1 shadow-sm cursor-pointer">
                                                                    <i class="fas fa-check text-[11px]"></i> Setujui
                                                                </button>
                                                            </form>
                                                            <form id="form-reject-{{ $surat->id }}" action="{{ route('surat.reject', $surat->id) }}" method="POST" class="inline">
                                                                @csrf
                                                                <input type="hidden" name="rejection_reason" id="reject-reason-{{ $surat->id }}" value="Persyaratan berkas belum lengkap">
                                                                <button type="button" onclick="konfirmasiTolak({{ $surat->id }}, '{{ addslashes($wargaObj?->name ?? 'Warga') }}', '{{ addslashes($surat->type) }}')" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-lg text-xs font-bold transition-all cursor-pointer">
                                                                    Tolak
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @elseif($surat->status == 'Disetujui' || $surat->status == 'Selesai')
                                                        <button type="button" onclick="cetakSuratLangsung({{ $surat->id }}, '{{ route('surat.print', $surat->id) }}')" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white rounded-lg text-xs font-black uppercase tracking-wider transition-all inline-flex items-center gap-1.5 shadow-sm cursor-pointer" title="Cetak / Simpan PDF Tanpa Pindah Tab">
                                                            <i class="fas fa-print text-[11px]"></i> Cetak PDF
                                                        </button>
                                                    @endif
                                                    @if(!$isModeWarga)
                                                        <a href="{{ route('surat.edit', $surat->id) }}" class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg text-xs font-black uppercase tracking-wider transition-all inline-flex items-center gap-1 shadow-sm" title="Edit Isi Surat Resmi">
                                                            <i class="fas fa-edit text-[11px]"></i> Edit
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="py-12 text-center text-slate-400">
                                                <div class="flex flex-col items-center justify-center space-y-2">
                                                    <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 text-xl">
                                                        <i class="fas fa-file-circle-xmark"></i>
                                                    </div>
                                                    <p class="font-bold text-slate-700 dark:text-slate-300 text-sm">Belum Ada Pengajuan Surat</p>
                                                    <p class="text-xs text-slate-400 max-w-sm">Tidak ada permohonan surat pengantar yang terdaftar pada periode ini.</p>
                                                    <a href="{{ url('/surat/create') }}" class="mt-1 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition-all">
                                                        + Ajukan Surat Sekarang
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile Card List View (No Wasted Space, Fast Responsive) -->
                        <div class="block md:hidden divide-y divide-slate-100 dark:divide-slate-800" id="cards-surat">
                            @forelse($surats as $surat)
                                @php
                                    $wargaObj = $surat->warga;
                                    $cleanPhone = $wargaObj?->phone ? preg_replace('/[^0-9]/', '', $wargaObj->phone) : null;
                                    if ($cleanPhone && str_starts_with($cleanPhone, '0')) {
                                        $cleanPhone = '62' . substr($cleanPhone, 1);
                                    }
                                    $alamatLengkap = ($wargaObj?->blok ? 'Blok ' . $wargaObj->blok : '') . ($wargaObj?->nomor_rumah ? ' No. ' . $wargaObj->nomor_rumah : '');
                                @endphp
                                <div class="status-card status-{{ strtolower($surat->status) }} p-3.5 hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors space-y-2.5">
                                    <!-- Header Row -->
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-indigo-600 to-purple-600 text-white font-bold flex items-center justify-center text-xs uppercase shrink-0 shadow-sm">
                                                {{ substr($wargaObj?->name ?? 'W', 0, 2) }}
                                            </div>
                                            <div class="min-w-0">
                                                <h4 class="font-bold text-slate-900 dark:text-white text-xs truncate">{{ $wargaObj?->name ?? 'Warga' }}</h4>
                                                <div class="text-[10px] text-slate-400 font-mono flex items-center gap-1.5 truncate">
                                                    <span>{{ $wargaObj?->nik ?? '-' }}</span>
                                                    @if($alamatLengkap)
                                                        <span>• {{ $alamatLengkap }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="shrink-0">
                                            @if($surat->status == 'Disetujui' || $surat->status == 'Selesai')
                                                <span class="px-2 py-0.5 bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 text-[10px] font-black uppercase rounded-full inline-flex items-center gap-1">
                                                    <i class="fas fa-check-circle text-[9px]"></i> Disetujui
                                                </span>
                                            @elseif($surat->status == 'Ditolak')
                                                <span class="px-2 py-0.5 bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300 text-[10px] font-black uppercase rounded-full inline-flex items-center gap-1">
                                                    <i class="fas fa-times-circle text-[9px]"></i> Ditolak
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300 text-[10px] font-black uppercase rounded-full inline-flex items-center gap-1">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-pulse"></span> Menunggu
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Jenis & Keperluan Box -->
                                    <div class="bg-slate-50 dark:bg-slate-800/70 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800 space-y-1">
                                        <div class="flex items-center justify-between gap-1">
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-indigo-600 dark:text-indigo-400">
                                                <i class="fas fa-file-lines text-[10px]"></i>
                                                {{ $surat->type }}
                                            </span>
                                            @if($surat->letter_number)
                                                <span class="text-[10px] font-mono text-emerald-600 font-bold">
                                                    {{ $surat->letter_number }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">
                                            <span class="text-[10px] text-slate-400 font-bold uppercase">Keperluan:</span> {{ $surat->reason }}
                                        </p>
                                    </div>

                                    <!-- Bottom Actions Row -->
                                    <div class="flex items-center justify-between text-xs pt-0.5">
                                        <div class="flex items-center gap-2">
                                            <span class="text-slate-400 font-mono text-[10.5px]">
                                                <i class="far fa-clock text-[9px] mr-0.5"></i> {{ $surat->created_at?->format('d M Y') }}
                                            </span>
                                            @if($cleanPhone)
                                                <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 text-sm" title="WhatsApp">
                                                    <i class="fab fa-whatsapp"></i>
                                                </a>
                                            @endif
                                        </div>

                                        <div class="flex items-center gap-1.5">
                                            <!-- Detail Button -->
                                            <button type="button" data-surat-detail-id="{{ $surat->id }}" onclick="bukaDetailSurat({{ json_encode([
                                                'id' => $surat->id,
                                                'type' => $surat->type,
                                                'name' => $wargaObj?->name ?? 'Warga',
                                                'nik' => $wargaObj?->nik ?? '-',
                                                'phone' => $wargaObj?->phone ?? '-',
                                                'clean_phone' => $cleanPhone,
                                                'alamat' => $alamatLengkap ?: 'RT 02 / RW 01',
                                                'reason' => $surat->reason,
                                                'status' => $surat->status,
                                                'letter_number' => $surat->letter_number,
                                                'date' => $surat->created_at?->format('d F Y'),
                                                'rejection_reason' => $surat->rejection_reason,
                                                'print_url' => route('surat.print', $surat->id),
                                                'is_pengurus' => empty($isModeWarga)
                                            ]) }})" class="p-1.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-lg text-xs font-semibold cursor-pointer">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            @if(in_array($surat->status, ['Menunggu', 'Pending']))
                                                @if(!empty($isModeWarga))
                                                    <form id="form-cancel-mobile-{{ $surat->id }}" action="{{ route('surat.cancel', $surat->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" onclick="konfirmasiBatalSurat({{ $surat->id }}, '{{ addslashes($surat->type) }}', true)" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800/60 rounded-lg text-[10.5px] font-bold cursor-pointer inline-flex items-center gap-1 active:scale-95" title="Batalkan Permohonan">
                                                            <i class="fas fa-trash-alt text-[9px]"></i> Batalkan
                                                        </button>
                                                    </form>
                                                @else
                                                    <button type="button" onclick="konfirmasiSetujui({{ $surat->id }}, '{{ addslashes($wargaObj?->name ?? 'Warga') }}', '{{ addslashes($surat->type) }}')" class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[10.5px] font-black uppercase tracking-wider cursor-pointer">
                                                        Setujui
                                                    </button>
                                                    <button type="button" onclick="konfirmasiTolak({{ $surat->id }}, '{{ addslashes($wargaObj?->name ?? 'Warga') }}', '{{ addslashes($surat->type) }}')" class="px-2.5 py-1.5 bg-rose-50 text-rose-600 border border-rose-200 rounded-lg text-[10.5px] font-bold cursor-pointer">
                                                        Tolak
                                                    </button>
                                                @endif
                                            @elseif($surat->status == 'Disetujui' || $surat->status == 'Selesai')
                                                <button type="button" onclick="cetakSuratLangsung({{ $surat->id }}, '{{ route('surat.print', $surat->id) }}')" class="px-2.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white rounded-lg text-[10.5px] font-black uppercase inline-flex items-center gap-1 shadow-sm cursor-pointer" title="Cetak / Simpan PDF">
                                                    <i class="fas fa-print text-[10px]"></i> Cetak
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="py-10 px-4 text-center">
                                    <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 text-xl mb-2">
                                        <i class="fas fa-file-circle-xmark"></i>
                                    </div>
                                    <p class="font-bold text-slate-700 dark:text-slate-300 text-xs">Belum Ada Pengajuan Surat</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Tidak ada riwayat surat pengantar pada periode ini.</p>
                                    <a href="{{ url('/surat/create') }}" class="inline-flex items-center gap-1.5 mt-3 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition-all">
                                        <i class="fas fa-plus text-[10px]"></i> Ajukan Surat Sekarang
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation -->
    @include('layouts.bottom-nav')

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function bukaDetailSurat(data) {
            let statusBadge = '';
            if (data.status === 'Disetujui' || data.status === 'Selesai') {
                statusBadge = '<span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 rounded-full text-[10px] font-black uppercase"><i class="fas fa-check-circle mr-1"></i> Disetujui</span>';
            } else if (data.status === 'Ditolak') {
                statusBadge = '<span class="px-2.5 py-0.5 bg-rose-100 text-rose-800 rounded-full text-[10px] font-black uppercase"><i class="fas fa-times-circle mr-1"></i> Ditolak</span>';
            } else {
                statusBadge = '<span class="px-2.5 py-0.5 bg-amber-100 text-amber-800 rounded-full text-[10px] font-black uppercase"><i class="fas fa-clock mr-1"></i> Menunggu Verifikasi</span>';
            }

            let waBtn = '';
            if (data.clean_phone) {
                waBtn = `
                    <a href="https://wa.me/${data.clean_phone}?text=Halo%20Bpk/Ibu%20${encodeURIComponent(data.name)},%20terkait%20pengajuan%20surat%20${encodeURIComponent(data.type)}" target="_blank" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs inline-flex items-center gap-1.5 transition-all">
                        <i class="fab fa-whatsapp text-sm"></i> Chat WhatsApp
                    </a>
                `;
            }

            let printBtn = '';
            if (data.status === 'Disetujui' || data.status === 'Selesai') {
                printBtn = `
                    <button type="button" onclick="Swal.close(); setTimeout(() => cetakSuratLangsung(${data.id}, '${data.print_url}'), 150);" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-xs inline-flex items-center gap-1.5 shadow-sm transition-all cursor-pointer">
                        <i class="fas fa-print"></i> Cetak PDF Resmi
                    </button>
                `;
            }

            let cancelBtn = '';
            if (!data.is_pengurus && (data.status === 'Menunggu' || data.status === 'Pending')) {
                cancelBtn = `
                    <button type="button" onclick="Swal.close(); konfirmasiBatalSurat(${data.id}, '${data.type.replace(/'/g, "\\'")}')" class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-xl font-bold text-xs inline-flex items-center gap-1.5 transition-all cursor-pointer">
                        <i class="fas fa-trash-alt"></i> Batalkan Pengajuan
                    </button>
                `;
            }

            Swal.fire({
                title: false,
                html: `
                    <div class="text-left font-sans space-y-3.5 pt-1">
                        <!-- Modal Header -->
                        <div class="flex items-start justify-between gap-2 pb-3 border-b border-slate-100">
                            <div class="min-w-0">
                                <span class="text-[10px] font-black text-indigo-600 uppercase tracking-wider block">DETAIL PERMOHONAN SURAT</span>
                                <h3 class="font-extrabold text-slate-900 text-sm sm:text-base font-heading truncate">${data.type}</h3>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                ${statusBadge}
                                <button type="button" onclick="Swal.close()" class="w-7 h-7 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center text-xs transition-colors cursor-pointer" title="Tutup">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Data Pemohon -->
                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-200/80 space-y-2">
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Nama Pemohon:</span>
                                    <strong class="text-slate-800">${data.name}</strong>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase block">NIK:</span>
                                    <span class="font-mono text-slate-700 font-semibold">${data.nik}</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Alamat / Blok:</span>
                                    <span class="text-slate-700 font-semibold">${data.alamat}</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase block">No. WhatsApp:</span>
                                    <span class="font-mono text-slate-700 font-semibold">${data.phone}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Keperluan -->
                        <div class="space-y-1">
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Keperluan / Keterangan:</span>
                            <div class="p-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 font-medium leading-relaxed">
                                ${data.reason}
                            </div>
                        </div>

                        ${data.letter_number ? `
                            <div class="p-2.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs flex items-center justify-between">
                                <span class="text-[10px] font-bold text-emerald-800 uppercase">Nomor Surat Resmi:</span>
                                <span class="font-mono font-bold text-emerald-900">${data.letter_number}</span>
                            </div>
                        ` : ''}

                        ${data.rejection_reason ? `
                            <div class="p-2.5 bg-rose-50 border border-rose-200 rounded-xl text-xs">
                                <span class="text-[10px] font-bold text-rose-800 uppercase block">Alasan Penolakan:</span>
                                <p class="text-rose-900 font-semibold mt-0.5">${data.rejection_reason}</p>
                            </div>
                        ` : ''}

                        <div class="text-[11px] text-slate-400 text-right font-mono">
                            Diajukan pada: ${data.date}
                        </div>

                        <!-- Footer Actions -->
                        <div class="flex flex-wrap items-center justify-end gap-1.5 sm:gap-2 pt-2 border-t border-slate-100">
                            ${cancelBtn}
                            ${waBtn}
                            ${printBtn}
                        </div>
                    </div>
                `,
                showConfirmButton: false,
                width: 'min(94vw, 480px)',
                customClass: {
                    popup: '!rounded-2xl !p-3 sm:!p-5 shadow-2xl overflow-hidden',
                    htmlContainer: '!m-0 !p-0 !overflow-x-hidden'
                }
            });
        }

        // Fungsi Cetak Langsung Tanpa Pindah Tab (Popup Loading Elegan & Anti-Freeze)
        function cetakSuratLangsung(id, printUrl) {
            Swal.fire({
                html: `
                    <div class="text-center font-sans space-y-2.5 py-2">
                        <div class="w-10 h-10 mx-auto rounded-xl bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-lg border border-indigo-100 dark:border-indigo-800">
                            <i class="fas fa-spinner fa-spin"></i>
                        </div>
                        <h4 class="font-black text-slate-800 dark:text-white text-xs">Menyiapkan Dokumen PDF...</h4>
                        <p class="text-[10.5px] text-slate-400">Jendela cetak dokumen akan segera terbuka</p>
                    </div>
                `,
                showConfirmButton: false,
                allowOutsideClick: true,
                timer: 3500,
                customClass: {
                    popup: '!rounded-2xl !p-3.5 !max-w-[260px] shadow-2xl border border-slate-100 dark:border-slate-800',
                    htmlContainer: '!m-0 !p-0'
                }
            });

            // Cek apakah mobile browser
            const isMobile = /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || window.innerWidth <= 640;

            if (isMobile) {
                // Di HP: langsung buka halaman surat dengan auto_print=1 agar dialog cetak HP langsung muncul otomatis
                const finalUrl = printUrl + (printUrl.includes('?') ? '&' : '?') + 'auto_print=1';
                setTimeout(() => {
                    window.location.href = finalUrl;
                }, 300);
                return;
            }

            // Di Desktop: picu print dialog langsung di tab ini via hidden iframe
            let iframe = document.getElementById('iframe-print-surat');
            if (!iframe) {
                iframe = document.createElement('iframe');
                iframe.id = 'iframe-print-surat';
                iframe.style.position = 'fixed';
                iframe.style.right = '0';
                iframe.style.bottom = '0';
                iframe.style.width = '0';
                iframe.style.height = '0';
                iframe.style.border = 'none';
                iframe.style.visibility = 'hidden';
                document.body.appendChild(iframe);
            }

            iframe.src = printUrl;
            iframe.onload = function () {
                setTimeout(function () {
                    Swal.close();
                    try {
                        iframe.contentWindow.focus();
                        iframe.contentWindow.print();
                    } catch (e) {
                        window.location.href = printUrl + (printUrl.includes('?') ? '&' : '?') + 'auto_print=1';
                    }
                }, 350);
            };
        }

        function konfirmasiSetujui(id, name, type) {
            Swal.fire({
                title: 'Setujui Permohonan Surat?',
                html: `
                    <div class="text-left space-y-2.5 font-sans text-xs text-slate-600">
                        <p>Anda akan menyetujui dan menerbitkan nomor surat resmi untuk:</p>
                        <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200">
                            <p class="text-[10px] font-bold text-emerald-600 uppercase">Pemohon</p>
                            <p class="font-black text-slate-800 uppercase text-sm">${name}</p>
                            <p class="text-[11px] text-emerald-800 font-bold mt-1">${type}</p>
                        </div>
                        <p class="text-[11px] text-slate-500 italic">Nomor surat resmi akan otomatis digenerate dan warga akan menerima notifikasi.</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-check-circle"></i> Ya, Setujui & Terbitkan',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((res) => {
                if (res.isConfirmed) {
                    document.getElementById('form-approve-' + id).submit();
                }
            });
        }

        function konfirmasiTolak(id, name, type) {
            Swal.fire({
                title: 'Tolak Permohonan Surat?',
                html: `
                    <div class="text-left space-y-3 font-sans text-xs text-slate-600">
                        <p>Permohonan <strong>${type}</strong> atas nama <strong>${name}</strong> akan ditolak.</p>
                        <div>
                            <label class="font-bold text-slate-700 block mb-1">Alasan Penolakan:</label>
                            <input type="text" id="input-reject-reason" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold outline-none focus:border-rose-500" placeholder="Contoh: Persyaratan berkas belum lengkap" value="Persyaratan berkas belum lengkap">
                        </div>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-times-circle"></i> Tolak Surat',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((res) => {
                if (res.isConfirmed) {
                    const reason = document.getElementById('input-reject-reason').value;
                    if (reason) {
                        document.getElementById('reject-reason-' + id).value = reason;
                    }
                    document.getElementById('form-reject-' + id).submit();
                }
            });
        }

        // Konfirmasi Pembatalan Surat oleh Warga Pemohon
        function konfirmasiBatalSurat(id, type, isMobile = false) {
            Swal.fire({
                html: `
                    <div class="text-left font-sans space-y-2.5">
                        <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100 dark:border-slate-800">
                            <div class="w-8 h-8 rounded-xl bg-rose-50 dark:bg-rose-950 text-rose-600 dark:text-rose-400 flex items-center justify-center text-sm shrink-0 border border-rose-100 dark:border-rose-800">
                                <i class="fas fa-trash-alt"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-slate-900 dark:text-white text-sm">Batalkan Permohonan?</h3>
                                <p class="text-[10px] text-slate-400">Pengajuan yang dibatalkan akan dihapus</p>
                            </div>
                        </div>
                        <div class="p-2.5 bg-slate-50 dark:bg-slate-800/70 rounded-xl border border-slate-200/80 dark:border-slate-700/80 text-xs text-slate-700 dark:text-slate-300 leading-snug">
                            Anda yakin ingin membatalkan permohonan <strong class="text-slate-900 dark:text-white">${type}</strong> ini?
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-1">
                            <button type="button" onclick="Swal.close()" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-xs rounded-xl transition-all cursor-pointer">
                                Kembali
                            </button>
                            <button type="button" onclick="eksekusiBatalSurat(${id}, ${isMobile})" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl transition-all shadow-sm cursor-pointer inline-flex items-center gap-1">
                                <i class="fas fa-trash-alt text-[10px]"></i> Ya, Batalkan
                            </button>
                        </div>
                    </div>
                `,
                showConfirmButton: false,
                showCancelButton: false,
                customClass: {
                    popup: '!rounded-2xl !p-3.5 sm:!p-4 !max-w-xs shadow-2xl',
                    htmlContainer: '!m-0 !p-0'
                }
            });
        }

        function eksekusiBatalSurat(id, isMobile = false) {
            const formId = isMobile ? 'form-cancel-mobile-' + id : 'form-cancel-' + id;
            const form = document.getElementById(formId) || document.getElementById('form-cancel-' + id);
            if (form) {
                form.submit();
            }
        }

        function filterSuratCategory(category, btnElement) {
            document.querySelectorAll('.btn-surat-filter').forEach(btn => {
                btn.classList.remove('active-filter');
            });
            if (btnElement) {
                btnElement.classList.add('active-filter');
            }

            const rows = document.querySelectorAll('.status-row, .status-card');
            if (category === 'all') {
                rows.forEach(r => r.classList.remove('hidden'));
            } else if (category === 'disetujui') {
                rows.forEach(r => (r.classList.contains('status-disetujui') || r.classList.contains('status-selesai')) ? r.classList.remove('hidden') : r.classList.add('hidden'));
            } else if (category === 'menunggu') {
                rows.forEach(r => (r.classList.contains('status-menunggu') || r.classList.contains('status-pending')) ? r.classList.remove('hidden') : r.classList.add('hidden'));
            } else if (category === 'ditolak') {
                rows.forEach(r => r.classList.contains('status-ditolak') ? r.classList.remove('hidden') : r.classList.add('hidden'));
            }
        }

        function searchSuratTable() {
            const input = document.getElementById('search-surat');
            const clearBtn = document.getElementById('btn-clear-search');
            const filter = input.value.toLowerCase();
            
            if (filter.length > 0) {
                clearBtn.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
            }

            const rows = document.querySelectorAll('#table-surat tbody tr, #cards-surat .status-card');
            rows.forEach(r => {
                const text = r.innerText.toLowerCase();
                r.style.display = text.includes(filter) ? '' : 'none';
            });
        }

        function clearSuratSearch() {
            const input = document.getElementById('search-surat');
            input.value = '';
            searchSuratTable();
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
        document.addEventListener('DOMContentLoaded', function() {
            const detailId = new URLSearchParams(window.location.search).get('detail');
            if (detailId) {
                const btn = document.querySelector(`[data-surat-detail-id="${detailId}"]`);
                if (btn) setTimeout(() => btn.click(), 120);
            }
        });
    </script>
    @include('layouts.auto-reload')
</body>
</html>
