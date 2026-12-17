<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Warga & Kartu Keluarga - Sistem RT</title>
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

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                <div class="w-full pb-16 space-y-4 sm:space-y-6">
                    
                    <!-- HERO & STATS BANNER (Mobile-Friendly) -->
                    <div class="bg-gradient-to-br from-indigo-700 via-indigo-800 to-purple-900 rounded-xl p-4 sm:p-6 text-white shadow-xl relative overflow-hidden">
                        <!-- Decorative glow circles -->
                        <div class="absolute -top-12 -right-12 w-48 h-48 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="absolute -bottom-12 -left-12 w-48 h-48 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>

                        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <!-- Left Title Section -->
                            <div class="space-y-1 sm:space-y-1.5">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-white text-[10px] font-black uppercase tracking-wider">
                                    <i class="fas fa-id-card text-amber-300"></i> Kependudukan Digital
                                </div>
                                <h1 class="text-lg sm:text-2xl font-black tracking-tight text-white flex items-center gap-2">
                                    <span>Data Warga & Kartu Keluarga</span>
                                </h1>
                                <p class="text-xs sm:text-sm text-indigo-100 font-medium max-w-xl">
                                    Kelola data kepala keluarga, anggota warga, status domisili, dan berkas kartu iuran RT.
                                </p>
                            </div>

                            <!-- Action Button -->
                            <div class="flex items-center gap-2 shrink-0 flex-wrap sm:flex-nowrap">
                                <a href="{{ route('warga.cetak-data') }}" target="_blank" class="w-full sm:w-auto px-4 py-2.5 sm:py-3 bg-white/15 hover:bg-white/25 border border-white/20 text-white font-black text-xs uppercase tracking-wider rounded-lg shadow-lg backdrop-blur-md flex items-center justify-center gap-2 transition-all active:scale-95">
                                    <i class="fas fa-print text-emerald-300 text-sm"></i>
                                    <span>Cetak Data Warga</span>
                                </a>
                                <a href="{{ route('warga.create') }}" class="w-full sm:w-auto px-4 py-2.5 sm:py-3 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 font-black text-xs uppercase tracking-wider rounded-lg shadow-lg shadow-amber-500/25 flex items-center justify-center gap-2 transition-all active:scale-95">
                                    <i class="fas fa-user-plus text-sm"></i>
                                    <span>Tambah KK Baru</span>
                                </a>
                            </div>
                        </div>

                        <!-- Mini Stats Row in Hero -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3 mt-4 sm:mt-6 pt-4 border-t border-white/10">
                            <div class="bg-white/10 backdrop-blur-md rounded-lg p-2.5 sm:p-3 border border-white/10 flex items-center gap-2.5">
                                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-indigo-500/30 text-white flex items-center justify-center text-xs sm:text-sm font-bold shrink-0">
                                    <i class="fas fa-home"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[9px] sm:text-[10px] font-bold text-indigo-200 uppercase tracking-wider truncate">Total Keluarga</p>
                                    <h4 class="text-xs sm:text-base font-black text-white truncate">{{ $totalKk ?? count($kartuKeluargas) }} KK</h4>
                                </div>
                            </div>

                            <div class="bg-white/10 backdrop-blur-md rounded-lg p-2.5 sm:p-3 border border-white/10 flex items-center gap-2.5">
                                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-emerald-500/30 text-emerald-300 flex items-center justify-center text-xs sm:text-sm font-bold shrink-0">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[9px] sm:text-[10px] font-bold text-emerald-200 uppercase tracking-wider truncate">Total Jiwa</p>
                                    <h4 class="text-xs sm:text-base font-black text-white truncate">{{ $totalWarga ?? 0 }} Warga</h4>
                                </div>
                            </div>

                            <div class="bg-white/10 backdrop-blur-md rounded-lg p-2.5 sm:p-3 border border-white/10 flex items-center gap-2.5">
                                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-blue-500/30 text-blue-300 flex items-center justify-center text-xs sm:text-sm font-bold shrink-0">
                                    <i class="fas fa-shield-halved"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[9px] sm:text-[10px] font-bold text-blue-200 uppercase tracking-wider truncate">Warga Regular</p>
                                    <h4 class="text-xs sm:text-base font-black text-white truncate">{{ $totalRegular ?? 0 }} KK</h4>
                                </div>
                            </div>

                            <div class="bg-white/10 backdrop-blur-md rounded-lg p-2.5 sm:p-3 border border-white/10 flex items-center gap-2.5">
                                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-rose-500/30 text-rose-300 flex items-center justify-center text-xs sm:text-sm font-bold shrink-0">
                                    <i class="fas fa-hand-holding-heart"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[9px] sm:text-[10px] font-bold text-rose-200 uppercase tracking-wider truncate">Non Reguler</p>
                                    <h4 class="text-xs sm:text-base font-black text-white truncate">{{ $totalNonReguler ?? 0 }} KK</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SEARCH & FILTER TOOLBAR (Mobile-First Sticky Control) -->
                    <div class="bg-white dark:bg-slate-900 rounded-xl p-3 sm:p-4 border border-slate-200 dark:border-slate-800 shadow-sm space-y-3">
                        
                        <!-- Search Box -->
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-search text-sm"></i>
                            </div>
                            <input type="text" id="search-warga-input" oninput="filterWargaList()" placeholder="Cari nama Kepala Keluarga, NIK, alamat, RT..." 
                                class="w-full h-11 pl-10 pr-10 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-lg text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all">
                            <button type="button" id="btn-clear-search" onclick="clearWargaSearch()" class="hidden absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-sm">
                                <i class="fas fa-times-circle"></i>
                            </button>
                        </div>

                        <!-- Quick Filter Pills (Horizontal Scrollable on Mobile) -->
                        <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto no-scrollbar pb-1 pt-0.5">
                            <button type="button" onclick="filterWargaCategory('all', this)" class="btn-warga-filter active-filter shrink-0 px-3 py-1.5 rounded-lg text-[10px] sm:text-xs font-black uppercase tracking-wider border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 transition-all flex items-center gap-1.5 active:scale-95">
                                <i class="fas fa-list-check text-[10px]"></i>
                                <span>Semua ({{ $totalKk ?? count($kartuKeluargas) }})</span>
                            </button>
                            <button type="button" onclick="filterWargaCategory('regular', this)" class="btn-warga-filter shrink-0 px-3 py-1.5 rounded-lg text-[10px] sm:text-xs font-black uppercase tracking-wider border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 transition-all flex items-center gap-1.5 active:scale-95">
                                <span class="dot w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>Regular ({{ $totalRegular ?? 0 }})</span>
                            </button>
                            <button type="button" onclick="filterWargaCategory('non reguler', this)" class="btn-warga-filter shrink-0 px-3 py-1.5 rounded-lg text-[10px] sm:text-xs font-black uppercase tracking-wider border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 transition-all flex items-center gap-1.5 active:scale-95">
                                <span class="dot w-2 h-2 rounded-full bg-rose-500"></span>
                                <span>Non Reguler ({{ $totalNonReguler ?? 0 }})</span>
                            </button>
                            <button type="button" onclick="filterWargaCategory('tetap', this)" class="btn-warga-filter shrink-0 px-3 py-1.5 rounded-lg text-[10px] sm:text-xs font-black uppercase tracking-wider border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 transition-all flex items-center gap-1.5 active:scale-95">
                                <i class="fas fa-house-chimney-user text-indigo-500 text-[10px]"></i>
                                <span>Tetap</span>
                            </button>
                            <button type="button" onclick="filterWargaCategory('kontrak', this)" class="btn-warga-filter shrink-0 px-3 py-1.5 rounded-lg text-[10px] sm:text-xs font-black uppercase tracking-wider border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 transition-all flex items-center gap-1.5 active:scale-95">
                                <i class="fas fa-building-user text-amber-500 text-[10px]"></i>
                                <span>Kontrak</span>
                            </button>
                        </div>

                        <!-- Live Counter Notice -->
                        <div class="flex items-center justify-between text-[11px] text-slate-400 font-bold px-1 pt-1 border-t border-slate-100 dark:border-slate-800">
                            <span id="filtered-count-label">Menampilkan {{ count($kartuKeluargas) }} Kartu Keluarga</span>
                            <span class="text-[10px] text-indigo-500 dark:text-indigo-400 flex items-center gap-1">
                                <i class="fas fa-sliders text-[9px]"></i> Filter Aktif
                            </span>
                        </div>
                    </div>

                    <!-- SMART FAMILY CARDS GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-3.5 sm:gap-5 items-stretch" id="warga-cards-container">
                        @forelse($kartuKeluargas as $kk)
                            @php
                                $kepala = $kk->kepalaKeluarga;
                                $isTetap = strtolower($kk->residence_status ?? 'tetap') === 'tetap';
                                $isNonReguler = strtolower($kk->status_ekonomi ?? 'regular') === 'non reguler';
                                $membersCount = $kk->wargas ? $kk->wargas->count() : 0;
                                
                                // Pisahkan RT & RW
                                $rtRaw = $kk->rt ?: ($kk->kepalaKeluarga?->rt ?: null);
                                if (!empty($rtRaw)) {
                                    $rtVal = 'RT ' . str_pad(preg_replace('/\D/', '', $rtRaw), 2, '0', STR_PAD_LEFT);
                                } elseif (!empty($kk->rt_rw)) {
                                    $parts = explode('/', $kk->rt_rw);
                                    $rtDigits = preg_replace('/\D/', '', $parts[0] ?? '');
                                    $rtVal = !empty($rtDigits) ? 'RT ' . str_pad($rtDigits, 2, '0', STR_PAD_LEFT) : 'RT 02';
                                } else {
                                    $rtVal = 'RT 02';
                                }

                                $rwRaw = $kk->rw ?: ($kk->kepalaKeluarga?->rw ?: null);
                                if (!empty($rwRaw)) {
                                    $rwVal = 'RW ' . str_pad(preg_replace('/\D/', '', $rwRaw), 2, '0', STR_PAD_LEFT);
                                } elseif (!empty($kk->rt_rw)) {
                                    $parts = explode('/', $kk->rt_rw);
                                    $rwDigits = preg_replace('/\D/', '', $parts[1] ?? '');
                                    $rwVal = !empty($rwDigits) ? 'RW ' . str_pad($rwDigits, 2, '0', STR_PAD_LEFT) : 'RW 09';
                                } else {
                                    $rwVal = 'RW 09';
                                }
                                
                                // Blok & No. Rumah
                                $blokVal = $kk->blok ?: ($kk->kepalaKeluarga?->blok ?: '');
                                if ($blokVal) {
                                    $blokVal = preg_replace('/^Blok\s+/i', '', trim($blokVal));
                                    if (strtolower($blokVal) === 'no' || strtolower($blokVal) === 'nomor') {
                                        $blokVal = '';
                                    } elseif (preg_match('/^([A-Za-z0-9\-]+)(?:\s+(?:No\.?|Nomor)?\s*([0-9A-Za-z\-]+))?$/i', $blokVal, $mBlok)) {
                                        $blokVal = $mBlok[1];
                                    }
                                }

                                $nomorVal = $kk->nomor_rumah ?: ($kk->kepalaKeluarga?->nomor_rumah ?: '');
                                if ($nomorVal) {
                                    $cleanNo = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($nomorVal));
                                    $nomorVal = !empty($cleanNo) ? 'No. ' . $cleanNo : '';
                                }

                                // Fallback jika kolom blok/nomor_rumah belum terisi
                                if (empty($blokVal) && empty($nomorVal) && !empty($kk->house_number)) {
                                    $rawHn = trim($kk->house_number);
                                    if (str_contains($rawHn, '/')) {
                                        $partsHn = explode('/', $rawHn, 2);
                                        $blokVal = preg_replace('/^Blok\s+/i', '', trim($partsHn[0]));
                                        $n = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($partsHn[1]));
                                        $nomorVal = !empty($n) ? 'No. ' . $n : '';
                                    } elseif (preg_match('/^(?:Blok\s*)?([A-Za-z0-9\-]+)\s*(?:No\.?|Nomor|\s)?\s*([0-9A-Za-z\-]+)?$/i', $rawHn, $matches)) {
                                        $blokVal = trim($matches[1]);
                                        if (!empty($matches[2])) {
                                            $nomorVal = 'No. ' . trim($matches[2]);
                                        }
                                    } else {
                                        $blokVal = $rawHn;
                                    }
                                }
                                
                                $searchString = strtolower(($kepala?->name ?? '') . ' ' . ($kepala?->nik ?? '') . ' ' . ($kk->address ?? '') . ' ' . $blokVal . ' ' . $nomorVal . ' ' . ($kk->rt_rw ?? '') . ' ' . ($kk->house_number ?? '') . ' ' . ($kk->status_ekonomi ?? '') . ' ' . ($kk->residence_status ?? ''));
                            @endphp

                            <div class="kk-card bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden group hover:-translate-y-1"
                                 data-status="{{ strtolower($kk->residence_status ?? 'tetap') }}"
                                 data-ekonomi="{{ strtolower($kk->status_ekonomi ?? 'regular') }}"
                                 data-search="{{ $searchString }}">
                                
                                <div>
                                    <!-- Card Header Bar: RT, RW, Blok, No. Rumah Dipisah-pisah -->
                                    <div class="px-3.5 sm:px-4 py-2 bg-gradient-to-r from-indigo-700 via-indigo-600 to-violet-600 dark:from-indigo-900 dark:to-slate-900 text-white flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-1.5 flex-wrap min-w-0">
                                            <span class="px-2 py-0.5 rounded-md bg-white/20 text-white text-[10px] font-black uppercase tracking-wider">
                                                {{ $rtVal }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded-md bg-white/20 text-white text-[10px] font-black uppercase tracking-wider">
                                                {{ $rwVal }}
                                            </span>
                                            @if($blokVal)
                                                <span class="px-2 py-0.5 rounded-md bg-amber-400 text-slate-950 text-[10px] font-black uppercase tracking-wider shadow-xs">
                                                    {{ $blokVal }}
                                                </span>
                                            @endif
                                            @if($nomorVal)
                                                <span class="px-2 py-0.5 rounded-md bg-emerald-400 text-slate-950 text-[10px] font-black uppercase tracking-wider shadow-xs">
                                                    {{ $nomorVal }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <span class="px-2 py-0.5 rounded-md bg-black/25 backdrop-blur-md text-white text-[9px] font-mono font-bold tracking-wider">
                                                NIK: {{ $kepala?->nik ? substr($kepala->nik, 0, 6) . '...' . substr($kepala->nik, -4) : '-' }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Card Main Body -->
                                    <div class="p-3.5 sm:p-4 space-y-3">
                                        
                                        <!-- Badges & Action Bar -->
                                        <div class="flex items-center justify-between gap-2">
                                            <!-- Status Pills -->
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider {{ $isTetap ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800' : 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800' }}">
                                                    <i class="fas {{ $isTetap ? 'fa-house-lock' : 'fa-building' }} mr-1"></i>
                                                    {{ $isTetap ? 'TETAP' : 'KONTRAK' }}
                                                </span>
                                                <span class="px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider {{ $isNonReguler ? 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800' : 'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800' }}">
                                                    <i class="fas {{ $isNonReguler ? 'fa-user-clock text-rose-500' : 'fa-check-circle text-indigo-500' }} mr-1"></i>
                                                    {{ $kk->status_ekonomi ?? 'REGULAR' }}
                                                </span>
                                            </div>

                                            <!-- Touch-Friendly Action Buttons -->
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <!-- Kartu Iuran PDF (Halaman Preview & Unduh) -->
                                                <a href="{{ route('warga.kartu-iuran-pdf', $kk->id) }}" title="Lihat & Unduh Kartu Iuran (PDF)" class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-600 hover:text-white border border-emerald-200 dark:border-emerald-800/60 flex items-center justify-center text-xs transition-all active:scale-95">
                                                    <i class="fas fa-id-card"></i>
                                                </a>
                                                <!-- Edit KK -->
                                                <a href="{{ route('warga.edit', $kepala?->id ?? $kk->id) }}" title="Edit Data Warga" class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 hover:bg-amber-600 hover:text-white border border-amber-200 dark:border-amber-800/60 flex items-center justify-center text-xs transition-all active:scale-95">
                                                    <i class="fas fa-pen"></i>
                                                </a>
                                                <!-- Hapus KK -->
                                                <form action="{{ route('warga.destroy', $kk->id) }}" method="POST" id="form-delete-{{ $kk->id }}" class="inline m-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick="confirmDeleteKK({{ $kk->id }}, '{{ addslashes($kepala?->name ?? 'Keluarga Ini') }}')" title="Hapus Kartu Keluarga" class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 hover:bg-rose-600 hover:text-white border border-rose-200 dark:border-rose-800/60 flex items-center justify-center text-xs transition-all active:scale-95">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Kepala Keluarga Info Header -->
                                        <div class="flex items-start gap-3 pt-1">
                                            @if($kepala?->photo)
                                                <img src="{{ asset('storage/' . $kepala->photo) }}" class="w-12 h-12 rounded-xl object-cover border-2 border-indigo-100 dark:border-indigo-900 shadow-sm shrink-0" alt="{{ $kepala->name }}">
                                            @else
                                                <div class="w-12 h-12 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 text-white flex items-center justify-center font-black text-sm shadow-md shadow-indigo-500/20 shrink-0">
                                                    {{ strtoupper(substr($kepala?->name ?? 'K', 0, 2)) }}
                                                </div>
                                            @endif

                                            <div class="min-w-0 flex-1">
                                                <h3 class="text-sm sm:text-base font-black text-slate-900 dark:text-white uppercase leading-tight truncate group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                                    Keluarga {{ $kepala?->name ?? 'Belum Ditentukan' }}
                                                </h3>
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold mt-1 flex items-start gap-1.5 leading-snug">
                                                    <i class="fas fa-map-marker-alt text-rose-500 text-xs shrink-0 mt-0.5"></i>
                                                    <span class="line-clamp-1">{{ $kk->address ?? 'Alamat Belum Diisi' }}</span>
                                                </p>
                                                
                                                @if($kepala?->phone)
                                                    <div class="mt-1.5">
                                                        <a href="https://wa.me/{{ $kepala->wa_number }}" target="_blank" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 text-[10px] font-bold border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 transition-colors" title="Buka WhatsApp">
                                                            <i class="fab fa-whatsapp text-emerald-500"></i>
                                                            <span>{{ $kepala->formatted_phone ?: $kepala->phone }}</span>
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Family Members Summary & Avatar Stack -->
                                        <div class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-lg border border-slate-100 dark:border-slate-800 flex items-center justify-between">
                                            <div>
                                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-wider">Anggota Keluarga</p>
                                                <p class="text-xs sm:text-sm font-black text-slate-800 dark:text-slate-100">{{ $membersCount }} Jiwa Terdaftar</p>
                                            </div>
                                            
                                            <!-- Avatar Overlap Stack -->
                                            <div class="flex -space-x-2 overflow-hidden shrink-0">
                                                @if($kk->wargas && $kk->wargas->count() > 0)
                                                    @foreach($kk->wargas->take(4) as $wargaMember)
                                                        @if($wargaMember->photo)
                                                            <img class="inline-block h-8 w-8 rounded-full ring-2 ring-white dark:ring-slate-900 object-cover" src="{{ asset('storage/' . $wargaMember->photo) }}" alt="{{ $wargaMember->name }}" title="{{ $wargaMember->name }} ({{ $wargaMember->relation }})">
                                                        @else
                                                            <div class="inline-flex h-8 w-8 items-center justify-center rounded-full ring-2 ring-white dark:ring-slate-900 bg-indigo-100 dark:bg-indigo-900/60 text-indigo-700 dark:text-indigo-300 font-bold text-[10px] uppercase" title="{{ $wargaMember->name }} ({{ $wargaMember->relation }})">
                                                                {{ substr($wargaMember->name, 0, 2) }}
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                    @if($membersCount > 4)
                                                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full ring-2 ring-white dark:ring-slate-900 bg-indigo-600 text-white font-black text-[10px]">
                                                            +{{ $membersCount - 4 }}
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="text-[10px] text-slate-400 italic">Belum ada anggota</span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Expandable Family Member List (Accordion) -->
                                        <div>
                                            <button type="button" onclick="toggleFamily({{ $kk->id }})" class="w-full py-2 px-3 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700/80 text-slate-700 dark:text-slate-300 rounded-lg font-bold text-[10px] sm:text-xs transition-colors flex items-center justify-center gap-1.5 uppercase tracking-wider">
                                                <i class="fas fa-users-viewfinder text-[10px]"></i>
                                                <span id="label-toggle-{{ $kk->id }}">Rincian Anggota ({{ $membersCount }})</span>
                                                <i id="icon-toggle-{{ $kk->id }}" class="fas fa-chevron-down text-[9px] transition-transform duration-200 ml-1"></i>
                                            </button>

                                            <!-- Expandable Dropdown Container -->
                                            <div id="family-list-{{ $kk->id }}" class="hidden mt-2.5 pt-2.5 border-t border-slate-100 dark:border-slate-800 space-y-1.5 text-xs max-h-52 overflow-y-auto no-scrollbar">
                                                @if($kk->wargas && $kk->wargas->count() > 0)
                                                    @foreach($kk->wargas as $index => $wargaMember)
                                                        <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800/80 gap-2">
                                                            <div class="flex items-center gap-2 min-w-0">
                                                                <span class="w-5 h-5 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300 text-[10px] font-bold flex items-center justify-center shrink-0">
                                                                    {{ $index + 1 }}
                                                                </span>
                                                                <div class="min-w-0">
                                                                    <p class="font-bold text-slate-800 dark:text-slate-100 truncate text-[11px]">{{ $wargaMember->name }}</p>
                                                                    <p class="text-[9px] font-mono text-slate-400 truncate">{{ $wargaMember->nik }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="shrink-0 flex items-center gap-1">
                                                                <span class="px-2 py-0.5 rounded text-[8.5px] font-black uppercase {{ $wargaMember->is_head_of_family ? 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800' : 'bg-blue-100 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800' }}">
                                                                    {{ $wargaMember->relation }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <p class="text-[11px] text-slate-400 text-center py-2 italic">Belum ada anggota keluarga terdaftar.</p>
                                                @endif
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <!-- Card Footer Actions -->
                                <div class="px-3.5 sm:px-4 py-3 bg-slate-50 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                                    <span class="inline-flex items-center gap-1.5 text-[10px] font-black text-slate-400 uppercase tracking-wider">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <span>STATUS: AKTIF</span>
                                    </span>
                                    <a href="{{ route('warga.show', $kk->id) }}" class="px-3 py-1.5 bg-indigo-50 dark:bg-indigo-950/60 hover:bg-indigo-600 dark:hover:bg-indigo-600 text-indigo-600 dark:text-indigo-300 hover:text-white dark:hover:text-white rounded-lg font-bold text-[11px] flex items-center gap-1.5 transition-all shadow-sm active:scale-95">
                                        <span>Buka Detail KK</span>
                                        <i class="fas fa-arrow-right text-[10px]"></i>
                                    </a>
                                </div>

                            </div>
                        @empty
                            <div class="col-span-full bg-white dark:bg-slate-900 rounded-xl p-8 sm:p-12 border border-slate-200 dark:border-slate-800 text-center shadow-sm">
                                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 rounded-xl flex items-center justify-center mx-auto text-2xl sm:text-3xl mb-4 border border-indigo-100 dark:border-indigo-800">
                                    <i class="fas fa-users-slash"></i>
                                </div>
                                <h3 class="text-base sm:text-lg font-black text-slate-800 dark:text-white">Belum Ada Data Kartu Keluarga</h3>
                                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 max-w-sm mx-auto">
                                    Mulai registrasi data Kepala Keluarga dan anggota warga RT untuk pengelolaan digital.
                                </p>
                                <a href="{{ route('warga.create') }}" class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-bold text-xs uppercase tracking-wider shadow-lg shadow-indigo-600/20 transition-all">
                                    <i class="fas fa-plus"></i> Tambah KK Baru
                                </a>
                            </div>
                        @endforelse
                    </div>

                    <!-- Empty Filter Search Result Notice -->
                    <div id="no-search-results" class="hidden bg-white dark:bg-slate-900 rounded-xl p-8 border border-slate-200 dark:border-slate-800 text-center shadow-sm">
                        <div class="w-12 h-12 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mx-auto text-lg mb-3">
                            <i class="fas fa-magnifying-glass"></i>
                        </div>
                        <h4 class="text-sm font-black text-slate-800 dark:text-white">Tidak Ditemukan Warga yang Cocok</h4>
                        <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian lain atau ubah kategori filter.</p>
                        <button type="button" onclick="clearWargaSearch()" class="mt-3 px-3.5 py-1.5 bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 rounded-lg text-xs font-bold hover:bg-indigo-100 transition-colors">
                            Reset Pencarian
                        </button>
                    </div>

                    <!-- Pagination Links (if paginated) -->
                    @if(method_exists($kartuKeluargas, 'links'))
                        <div class="pt-4 flex items-center justify-center">
                            {{ $kartuKeluargas->links() }}
                        </div>
                    @endif

                </div>
            </main>
        </div>
    </div>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function toggleFamily(id) {
            const list = document.getElementById(`family-list-${id}`);
            const icon = document.getElementById(`icon-toggle-${id}`);
            const label = document.getElementById(`label-toggle-${id}`);

            if (!list) return;

            if (list.classList.contains('hidden')) {
                list.classList.remove('hidden');
                if (icon) icon.classList.add('rotate-180');
            } else {
                list.classList.add('hidden');
                if (icon) icon.classList.remove('rotate-180');
            }
        }

        function confirmDeleteKK(id, name) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Konfirmasi Hapus KK',
                    text: `Apakah Anda yakin ingin menghapus data "${name}" beserta seluruh anggota keluarganya?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus KK',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-2xl shadow-xl'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const form = document.getElementById('form-delete-' + id);
                        if (form) form.submit();
                    }
                });
            } else {
                if (confirm(`Apakah Anda yakin ingin menghapus data "${name}" beserta seluruh anggota keluarganya?`)) {
                    const form = document.getElementById('form-delete-' + id);
                    if (form) form.submit();
                }
            }
        }

        let currentWargaStatus = 'all';

        function filterWargaCategory(status, btnEl) {
            currentWargaStatus = status.toLowerCase();
            
            // Remove active style from all buttons
            document.querySelectorAll('.btn-warga-filter').forEach(b => {
                b.classList.remove('active-filter');
            });
            
            // Add active style to selected button
            if (btnEl) {
                btnEl.classList.add('active-filter');
            }
            
            filterWargaList();
        }

        function clearWargaSearch() {
            const input = document.getElementById('search-warga-input');
            if (input) {
                input.value = '';
                filterWargaList();
            }
        }

        function filterWargaList() {
            const searchInput = document.getElementById('search-warga-input');
            const clearBtn = document.getElementById('btn-clear-search');
            const query = (searchInput?.value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.kk-card');
            const noResults = document.getElementById('no-search-results');
            const countLabel = document.getElementById('filtered-count-label');

            if (clearBtn) {
                if (query.length > 0) {
                    clearBtn.classList.remove('hidden');
                } else {
                    clearBtn.classList.add('hidden');
                }
            }

            let visibleCount = 0;

            cards.forEach(card => {
                const status = (card.getAttribute('data-status') || '').toLowerCase();
                const ekonomi = (card.getAttribute('data-ekonomi') || 'regular').toLowerCase();
                const text = (card.getAttribute('data-search') || '').toLowerCase();

                let matchCategory = false;
                if (currentWargaStatus === 'all') {
                    matchCategory = true;
                } else if (currentWargaStatus === 'regular') {
                    matchCategory = (ekonomi === 'regular' || ekonomi === '');
                } else if (currentWargaStatus === 'non reguler') {
                    matchCategory = (ekonomi === 'non reguler');
                } else if (currentWargaStatus === 'tetap') {
                    matchCategory = (status === 'tetap');
                } else if (currentWargaStatus === 'kontrak') {
                    matchCategory = (status === 'kontrak' || status === 'sewa');
                } else {
                    matchCategory = status.includes(currentWargaStatus);
                }

                const matchQuery = (!query || text.includes(query));

                if (matchCategory && matchQuery) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            if (countLabel) {
                countLabel.innerText = `Menampilkan ${visibleCount} Kartu Keluarga`;
            }

            if (noResults) {
                if (visibleCount === 0 && cards.length > 0) {
                    noResults.classList.remove('hidden');
                } else {
                    noResults.classList.add('hidden');
                }
            }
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
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('layouts.auto-reload')
</body>
</html>


