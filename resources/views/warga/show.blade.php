<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kartu Keluarga - {{ $kk->kepalaKeluarga?->name ?? 'Warga' }} - Sistem RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                screens: {
                    'xs': '380px',
                    'sm': '640px',
                    'md': '768px',
                    'lg': '1024px',
                    'xl': '1280px',
                    '2xl': '1536px',
                },
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Outfit"', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            50: '#f0f4ff',
                            100: '#e0e9fe',
                            600: '#3a31a5',
                            700: '#2a2185',
                            800: '#1e176b',
                            900: '#140f4d',
                        }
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
        @media print {
            .no-print { display: none !important; }
            .wrapper { display: block !important; }
            #content { width: 100% !important; margin: 0 !important; }
            .content-area { padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 min-h-screen text-slate-800 dark:text-slate-100 font-sans antialiased selection:bg-indigo-500 selection:text-white">
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="no-print">
            @include('layouts.sidebar')
        </div>

        <!-- Page Content -->
        <div id="content" class="w-full">
            <!-- Topbar -->
            <div class="no-print">
                @include('layouts.topbar')
            </div>

            <!-- Main Content Area (Full Screen Width) -->
            <main class="content-area p-3 xs:p-4 sm:p-6 w-full">
                <div class="w-full pb-16 space-y-4 sm:space-y-6">
                    
@php
    // 1. RT & RW
    $rtRaw = $kk->rt ?: ($kk->kepalaKeluarga?->rt ?: null);
    $rwRaw = $kk->rw ?: ($kk->kepalaKeluarga?->rw ?: null);

    if (!empty($rtRaw)) {
        $rtVal = 'RT ' . str_pad(preg_replace('/\D/', '', $rtRaw), 2, '0', STR_PAD_LEFT);
    } elseif (!empty($kk->rt_rw)) {
        $parts = explode('/', $kk->rt_rw);
        $rtDigits = preg_replace('/\D/', '', $parts[0] ?? '');
        $rtVal = !empty($rtDigits) ? 'RT ' . str_pad($rtDigits, 2, '0', STR_PAD_LEFT) : 'RT 02';
    } else {
        $rtVal = 'RT 02';
    }

    if (!empty($rwRaw)) {
        $rwVal = 'RW ' . str_pad(preg_replace('/\D/', '', $rwRaw), 2, '0', STR_PAD_LEFT);
    } elseif (!empty($kk->rt_rw)) {
        $parts = explode('/', $kk->rt_rw);
        $rwDigits = preg_replace('/\D/', '', $parts[1] ?? '');
        $rwVal = !empty($rwDigits) ? 'RW ' . str_pad($rwDigits, 2, '0', STR_PAD_LEFT) : 'RW 09';
    } else {
        $rwVal = 'RW 09';
    }

    // 2. Blok (Murni kode blok: misal E4, E14)
    $blokVal = $kk->blok ?: ($kk->kepalaKeluarga?->blok ?: null);
    if (!empty($blokVal)) {
        $blokVal = preg_replace('/^Blok\s+/i', '', trim($blokVal));
        if (strtolower($blokVal) === 'no' || strtolower($blokVal) === 'nomor') {
            $blokVal = '-';
        }
    } else {
        if (!empty($kk->house_number)) {
            if (preg_match('/^(?:no\.?|nomor)\s*[0-9A-Za-z\.\/\-]+$/i', $kk->house_number)) {
                $blokVal = '-';
            } elseif (preg_match('/^(?:blok\s+)?([A-Za-z0-9\/\-]+)\s*(?:No\.?|Nomor|\s)?\s*([0-9A-Za-z\-]+)?$/i', $kk->house_number, $m)) {
                $b = preg_replace('/^Blok\s+/i', '', trim($m[1]));
                $blokVal = (strtolower($b) === 'no' || strtolower($b) === 'nomor') ? '-' : $b;
            } else {
                $blokVal = '-';
            }
        } else {
            $blokVal = '-';
        }
    }

    // Ekstraksi jika blokVal masih mengandung 'No. xx'
    if ($blokVal !== '-') {
        if (preg_match('/^([A-Za-z0-9\-]+)(?:\s+(?:No\.?|Nomor)?\s*([0-9A-Za-z\-]+))?$/i', $blokVal, $mBlok)) {
            $blokVal = $mBlok[1];
        }
    }

    // 3. Nomor Rumah (Murni nomor: misal No. 35)
    $nomorRaw = $kk->nomor_rumah ?: ($kk->kepalaKeluarga?->nomor_rumah ?: null);
    if (!empty($nomorRaw)) {
        $cleanNo = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($nomorRaw));
        $nomorVal = !empty($cleanNo) ? 'No. ' . $cleanNo : '-';
    } else {
        if (!empty($kk->house_number)) {
            if (preg_match('/^(?:no\.?|nomor)\s*([0-9A-Za-z\.\/\-]+)$/i', $kk->house_number, $m)) {
                $nomorVal = 'No. ' . trim($m[1]);
            } elseif (preg_match('/^(?:blok\s+)?[A-Za-z0-9\/\-]+\s*(?:No\.?|Nomor|\s|\/)\s*([0-9A-Za-z\-]+)$/i', $kk->house_number, $m)) {
                $nomorVal = 'No. ' . trim($m[1]);
            } else {
                $nomorVal = '-';
            }
        } else {
            $nomorVal = '-';
        }
    }

    // 4. Alamat Lengkap Bersih
    $displayAddress = $kk->address;
    if (!empty($displayAddress)) {
        if (preg_match('/^Blok\/Rumah\s*(.*)$/i', $displayAddress, $addrMatches)) {
            $rem = trim($addrMatches[1]);
            $displayAddress = 'Cluster Orchid E, ' . $rem . ', ' . $rtVal . ' / ' . $rwVal;
        }
    } else {
        $displayAddress = 'Cluster Orchid E' . ($blokVal != '-' ? ', ' . $blokVal : '') . ($nomorVal != '-' ? ' ' . $nomorVal : '') . ', ' . $rtVal . ' / ' . $rwVal;
    }
@endphp

                    <!-- ================= COMPACT UNIFIED HEADER & SUMMARY PANEL ================= -->
                    <div class="bg-gradient-to-br from-[#1e176b] via-[#2a2185] to-slate-900 rounded-xl p-4 sm:p-5 shadow-lg border border-indigo-700/50 text-white relative overflow-hidden space-y-3.5">
                        
                        <!-- Subtle Glow Accent -->
                        <div class="absolute -top-20 -right-20 w-60 h-60 bg-indigo-500/15 rounded-full blur-2xl pointer-events-none"></div>

                        <!-- 1. TOP BAR: Back Button + Title & NIK + Action Buttons -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-white/10 gap-3 relative z-10">
                            
                            <!-- Left: Back Button + Title & NIK Kepala Keluarga -->
                            <div class="flex items-center gap-2.5 min-w-0">
                                <a href="{{ route('warga.index') }}" class="w-9 h-9 bg-white/15 hover:bg-white/25 active:scale-95 text-white rounded-lg flex items-center justify-center transition-all border border-white/20 shadow-xs shrink-0 no-print" title="Kembali ke Daftar Warga">
                                    <i class="fas fa-arrow-left text-xs sm:text-sm"></i>
                                </a>

                                <div class="min-w-0">
                                    <div class="flex items-center gap-2.5 flex-wrap">
                                        <h1 class="text-base sm:text-lg font-bold text-white uppercase tracking-tight font-heading leading-tight truncate">
                                            Detail Keluarga {{ $kk->kepalaKeluarga?->name ?? 'Warga' }}
                                        </h1>
                                        <div class="inline-flex items-center gap-1.5 bg-white/10 px-2.5 py-1 rounded-md border border-white/10 text-xs sm:text-sm">
                                            <span class="text-indigo-200 font-semibold text-xs sm:text-sm">NIK Kepala:</span>
                                            <span class="font-mono font-bold text-emerald-300 text-xs sm:text-sm tracking-wider">{{ $kk->kepalaKeluarga?->nik ?? '-' }}</span>
                                            @if($kk->kepalaKeluarga?->nik)
                                                <button type="button" onclick="copyText('{{ $kk->kepalaKeluarga->nik }}', 'NIK Kepala Keluarga')" class="text-white/70 hover:text-white p-0.5 ml-0.5 transition-colors cursor-pointer" title="Salin NIK">
                                                    <i class="fas fa-copy text-xs"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Action Buttons -->
                            <div class="flex items-center gap-2 relative z-10 shrink-0 no-print">
                                <a href="{{ route('warga.kartu-iuran-pdf', $kk->id) }}" class="px-3.5 py-2 bg-white/15 hover:bg-white/25 active:scale-95 text-white rounded-lg font-bold text-xs sm:text-sm uppercase tracking-wider backdrop-blur-md border border-white/20 shadow-xs transition-all flex items-center justify-center gap-1.5 cursor-pointer" title="Lihat & Unduh Kartu Iuran PDF">
                                    <i class="fas fa-file-pdf text-rose-300 text-xs sm:text-sm"></i>
                                    <span>Kartu Iuran</span>
                                </a>
                                <a href="{{ route('warga.add-member', $kk->id) }}" class="px-4 py-2 bg-amber-400 hover:bg-amber-300 active:scale-95 text-slate-950 rounded-lg font-bold text-xs sm:text-sm uppercase tracking-wider shadow-sm transition-all flex items-center justify-center gap-1.5">
                                    <i class="fas fa-user-plus text-xs sm:text-sm"></i>
                                    <span>+ Anggota</span>
                                </a>
                                @php
                                    $headOfFamily = $kk->kepalaKeluarga ?? $kk->wargas->firstWhere('is_head_of_family', true) ?? $kk->wargas->first();
                                @endphp
                                @if($headOfFamily)
                                    <button type="button" onclick="openMoveOutModal()"
                                        class="px-4 py-2 bg-white/15 hover:bg-white/25 active:scale-95 text-white rounded-lg font-bold text-xs sm:text-sm uppercase tracking-wider backdrop-blur-md border border-white/20 shadow-xs transition-all flex items-center justify-center gap-1.5"
                                        title="Warga Pindah / Akhiri Sewa">
                                        <i class="fas fa-right-from-bracket text-rose-300 text-xs sm:text-sm"></i>
                                        <span>Warga Pindah</span>
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- 2. MIDDLE ROW (7 METRIC COMPACT) -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2 sm:gap-2.5 relative z-10">
                            
                            <!-- 1. RT -->
                            <div class="p-2.5 sm:p-3 bg-white/10 backdrop-blur-md rounded-lg border border-white/15 shadow-xs">
                                <span class="text-[11px] sm:text-xs font-bold text-indigo-200 uppercase tracking-wider block">RT</span>
                                <p class="font-black text-amber-300 text-sm sm:text-base mt-0.5 flex items-center gap-1.5 truncate">
                                    <i class="fas fa-building-user text-indigo-300 text-xs"></i>
                                    <span>{{ $rtVal }}</span>
                                </p>
                            </div>

                            <!-- 2. RW -->
                            <div class="p-2.5 sm:p-3 bg-white/10 backdrop-blur-md rounded-lg border border-white/15 shadow-xs">
                                <span class="text-[11px] sm:text-xs font-bold text-emerald-200 uppercase tracking-wider block">RW</span>
                                <p class="font-black text-emerald-300 text-sm sm:text-base mt-0.5 flex items-center gap-1.5 truncate">
                                    <i class="fas fa-sitemap text-emerald-300 text-xs"></i>
                                    <span>{{ $rwVal }}</span>
                                </p>
                            </div>

                            <!-- 3. BLOK -->
                            <div class="p-2.5 sm:p-3 bg-white/10 backdrop-blur-md rounded-lg border border-white/15 shadow-xs">
                                <span class="text-[11px] sm:text-xs font-bold text-sky-200 uppercase tracking-wider block">Blok</span>
                                <p class="font-black text-white text-sm sm:text-base mt-0.5 flex items-center gap-1.5 truncate" title="{{ $blokVal }}">
                                    <i class="fas fa-cubes text-sky-300 text-xs"></i>
                                    <span class="truncate">{{ $blokVal }}</span>
                                </p>
                            </div>

                            <!-- 4. NO. RUMAH -->
                            <div class="p-2.5 sm:p-3 bg-white/10 backdrop-blur-md rounded-lg border border-white/15 shadow-xs">
                                <span class="text-[11px] sm:text-xs font-bold text-amber-200 uppercase tracking-wider block">No. Rumah</span>
                                <p class="font-black text-white text-sm sm:text-base mt-0.5 flex items-center gap-1.5 truncate" title="{{ $nomorVal }}">
                                    <i class="fas fa-door-open text-amber-300 text-xs"></i>
                                    <span class="truncate">{{ $nomorVal }}</span>
                                </p>
                            </div>

                            <!-- 5. STATUS KEPEMILIKAN -->
                            <div class="p-2.5 sm:p-3 bg-white/10 backdrop-blur-md rounded-lg border border-white/15 shadow-xs">
                                <span class="text-[11px] sm:text-xs font-bold text-violet-200 uppercase tracking-wider block">Kepemilikan</span>
                                <p class="font-bold text-white text-xs sm:text-sm truncate mt-0.5 flex items-center gap-1.5">
                                    <i class="fas fa-key text-violet-300 text-xs"></i>
                                    <span class="truncate">{{ $kk->residence_status == 'Tetap' ? 'Milik Sendiri' : 'Kontrak' }}</span>
                                </p>
                            </div>

                            <!-- 6. KATEGORI WARGA -->
                            <div class="p-2.5 sm:p-3 bg-white/10 backdrop-blur-md rounded-lg border border-white/15 shadow-xs">
                                <span class="text-[11px] sm:text-xs font-bold text-teal-200 uppercase tracking-wider block">Kategori Warga</span>
                                <p class="font-bold text-white text-xs sm:text-sm truncate mt-0.5 flex items-center gap-1.5">
                                    <i class="fas fa-user-tag text-teal-300 text-xs"></i>
                                    <span class="truncate">{{ $kk->status_ekonomi ?? 'Regular' }}</span>
                                </p>
                            </div>

                            <!-- 7. TOTAL JIWA -->
                            <div class="col-span-2 sm:col-span-1 p-2.5 sm:p-3 bg-white/10 backdrop-blur-md rounded-lg border border-white/15 shadow-xs">
                                <span class="text-[11px] sm:text-xs font-bold text-pink-200 uppercase tracking-wider block">Total Jiwa</span>
                                <p class="font-black text-white text-sm sm:text-base mt-0.5 flex items-center gap-1.5">
                                    <i class="fas fa-users text-pink-300 text-xs"></i>
                                    <span><b class="text-amber-300 font-mono">{{ $kk->wargas->count() }}</b> Jiwa</span>
                                </p>
                            </div>

                        </div>

                        <!-- 3. BOTTOM ROW: Alamat Lengkap Sesuai Data RT -->
                        <div class="p-2.5 sm:p-3 bg-white/5 rounded-lg border border-white/10 flex items-center gap-2.5 relative z-10 text-xs sm:text-sm">
                            <span class="w-6 h-6 rounded bg-white/10 flex items-center justify-center text-amber-300 text-xs shrink-0">
                                <i class="fas fa-location-dot"></i>
                            </span>
                            <div class="min-w-0 flex-1 truncate">
                                <span class="text-indigo-200 font-semibold mr-1.5">Alamat:</span>
                                <span class="font-medium text-white">{{ $displayAddress }}</span>
                            </div>
                        </div>

                    </div>


                    <!-- ================= KARTU BIODATA ANGGOTA KELUARGA (ACCORDION TOGGLE) ================= -->
                    <div class="space-y-3.5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2 font-heading">
                                <i class="fas fa-address-card text-indigo-600 dark:text-indigo-400"></i> Kartu Biodata Anggota Keluarga ({{ $kk->wargas->count() }} Jiwa)
                            </h3>
                            <a href="{{ route('warga.add-member', $kk->id) }}" class="text-xs sm:text-sm font-extrabold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1.5">
                                <i class="fas fa-plus-circle text-xs sm:text-sm"></i> Tambah Anggota
                            </a>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3.5">
                            @foreach($kk->wargas as $warga)
                                <div class="bg-white dark:bg-slate-900 rounded-xl p-3.5 sm:p-4 border {{ $warga->is_head_of_family ? 'border-amber-300 dark:border-amber-600 shadow-sm ring-1 ring-amber-400/20' : 'border-slate-200 dark:border-slate-800 shadow-xs' }} relative overflow-hidden flex flex-col justify-between hover:border-indigo-300 dark:hover:border-indigo-700 transition-all">
                                    
                                    <div>
                                        <!-- Top Profile Bar with Triangle Toggle -->
                                        <div class="flex items-center justify-between gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-800">
                                            <div class="flex items-center gap-3 min-w-0 flex-1 cursor-pointer" onclick="toggleCardInfo({{ $warga->id }})" title="Klik untuk buka / tutup info">
                                                @if($warga->photo)
                                                    <img src="{{ asset('storage/' . $warga->photo) }}" class="w-11 h-11 rounded-lg object-cover border border-slate-200 dark:border-slate-700 shadow-2xs shrink-0" alt="{{ $warga->name }}">
                                                @else
                                                    <div class="w-11 h-11 rounded-lg {{ $warga->is_head_of_family ? 'bg-[#2a2185] dark:bg-indigo-600 text-white' : ($warga->gender == 'P' ? 'bg-rose-500 text-white' : 'bg-indigo-500 text-white') }} flex items-center justify-center font-bold text-base shadow-sm shrink-0">
                                                        <i class="fas {{ $warga->is_head_of_family ? 'fa-user-tie text-lg' : ($warga->gender == 'P' ? 'fa-user-nurse text-lg' : 'fa-user text-lg') }}"></i>
                                                    </div>
                                                @endif
                                                <div class="min-w-0 flex-1">
                                                    <span class="px-2 py-0.5 rounded-md text-[11px] sm:text-xs font-bold uppercase tracking-wider inline-block {{ $warga->is_head_of_family ? 'bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300 border border-amber-300' : ($warga->relation == 'Istri' ? 'bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300 border border-rose-300' : ($warga->relation == 'Anak' ? 'bg-sky-100 dark:bg-sky-950 text-sky-800 dark:text-sky-300 border border-sky-300' : 'bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 border border-slate-300')) }}">
                                                        {{ $warga->relation }}
                                                    </span>
                                                    <h4 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white uppercase mt-0.5 leading-snug font-heading truncate">{{ $warga->name }}</h4>
                                                </div>
                                            </div>

                                            <!-- Action Buttons & Triangle Icon -->
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <a href="{{ route('warga.edit', $warga->id) }}" class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-950/60 flex items-center justify-center text-xs sm:text-sm transition-colors border border-slate-200 dark:border-slate-700" title="Edit Data Warga">
                                                    <i class="fas fa-pen text-xs"></i>
                                                </a>
                                                @if(!$warga->is_head_of_family)
                                                    <form id="form-del-warga-{{ $warga->id }}" action="{{ route('warga.destroy', $warga->id) }}" method="POST" class="m-0 inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" onclick="confirmDeleteMember({{ $warga->id }}, '{{ addslashes($warga->name) }}')" class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/60 flex items-center justify-center text-xs sm:text-sm transition-colors border border-slate-200 dark:border-slate-700 cursor-pointer" title="Hapus Anggota">
                                                            <i class="fas fa-trash-alt text-xs"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                <button type="button" onclick="toggleCardInfo({{ $warga->id }})" class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-100 flex items-center justify-center text-sm transition-colors border border-indigo-200 dark:border-indigo-800 cursor-pointer" title="Buka / Tutup Detail">
                                                    <i class="fas fa-caret-down text-indigo-600 dark:text-indigo-400 text-sm transition-transform duration-200" id="icon-toggle-{{ $warga->id }}" style="transform: rotate(180deg);"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Detailed Grid Attributes (Bisa Buka / Tutup via Segitiga) -->
                                        <div id="info-detail-{{ $warga->id }}" class="space-y-2.5 text-xs sm:text-sm pt-2.5 transition-all">
                                            <!-- NIK -->
                                            <div class="p-2 sm:p-2.5 bg-slate-50 dark:bg-slate-800/80 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-between">
                                                <div>
                                                    <span class="text-[11px] sm:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">NIK KTP</span>
                                                    <span class="font-mono font-bold text-xs sm:text-sm text-slate-900 dark:text-white">{{ $warga->nik }}</span>
                                                </div>
                                                <button type="button" onclick="copyText('{{ $warga->nik }}', 'NIK')" class="text-slate-400 hover:text-indigo-600 p-1 transition-colors cursor-pointer" title="Salin NIK">
                                                    <i class="fas fa-copy text-xs"></i>
                                                </button>
                                            </div>

                                            <!-- TTL & Usia -->
                                            <div class="grid grid-cols-2 gap-2">
                                                <div class="p-2 sm:p-2.5 bg-slate-50 dark:bg-slate-800/80 rounded-lg border border-slate-200 dark:border-slate-700">
                                                    <span class="text-[11px] sm:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Tempat, Tgl Lahir</span>
                                                    <span class="font-bold text-slate-900 dark:text-white text-xs sm:text-sm block truncate mt-0.5">
                                                        {{ $warga->birthplace ? $warga->birthplace . ', ' : '' }}{{ $warga->birthdate ? $warga->birthdate->format('d/m/Y') : '-' }}
                                                    </span>
                                                </div>
                                                <div class="p-2 sm:p-2.5 bg-slate-50 dark:bg-slate-800/80 rounded-lg border border-slate-200 dark:border-slate-700">
                                                    <span class="text-[11px] sm:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Usia</span>
                                                    <span class="font-bold text-indigo-600 dark:text-indigo-400 text-xs sm:text-sm block mt-0.5">
                                                        {{ $warga->birthdate ? $warga->birthdate->age . ' Tahun' : '-' }}
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- JK & Agama -->
                                            <div class="grid grid-cols-2 gap-2">
                                                <div class="p-2 sm:p-2.5 bg-slate-50 dark:bg-slate-800/80 rounded-lg border border-slate-200 dark:border-slate-700">
                                                    <span class="text-[11px] sm:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Jenis Kelamin</span>
                                                    <span class="font-bold text-slate-900 dark:text-white text-xs sm:text-sm block mt-0.5">
                                                        <i class="fas {{ $warga->gender == 'L' ? 'fa-mars text-blue-500' : 'fa-venus text-rose-500' }} mr-1"></i>
                                                        {{ $warga->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                                    </span>
                                                </div>
                                                <div class="p-2 sm:p-2.5 bg-slate-50 dark:bg-slate-800/80 rounded-lg border border-slate-200 dark:border-slate-700">
                                                    <span class="text-[11px] sm:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Agama</span>
                                                    <span class="font-bold text-slate-900 dark:text-white text-xs sm:text-sm block truncate mt-0.5">
                                                        {{ $warga->religion ?? 'Islam' }}
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Pekerjaan -->
                                            <div class="p-2 sm:p-2.5 bg-slate-50 dark:bg-slate-800/80 rounded-lg border border-slate-200 dark:border-slate-700">
                                                <span class="text-[11px] sm:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Pekerjaan</span>
                                                <span class="font-bold text-slate-900 dark:text-white text-xs sm:text-sm block truncate mt-0.5">
                                                    <i class="fas fa-briefcase text-slate-400 mr-1"></i>
                                                    {{ $warga->job ?: 'Belum Bekerja / Pelajar' }}
                                                </span>
                                            </div>

                                            <!-- WhatsApp -->
                                            <div class="p-2 sm:p-2.5 bg-slate-50 dark:bg-slate-800/80 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-between">
                                                <div>
                                                    <span class="text-[11px] sm:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Kontak WhatsApp</span>
                                                    @if($warga->phone)
                                                        <a href="https://wa.me/{{ $warga->wa_number }}" target="_blank" class="font-bold text-emerald-600 dark:text-emerald-400 text-xs sm:text-sm block hover:underline mt-0.5" title="Buka WhatsApp">
                                                            <i class="fab fa-whatsapp mr-1 text-sm text-emerald-500"></i> {{ $warga->formatted_phone ?: $warga->phone }}
                                                        </a>
                                                    @else
                                                        <span class="text-slate-400 font-medium text-xs sm:text-sm mt-0.5 block">-</span>
                                                    @endif
                                                </div>
                                                @if($warga->phone)
                                                    <a href="https://wa.me/{{ $warga->wa_number }}" target="_blank" class="px-2.5 py-1 bg-emerald-500 hover:bg-emerald-600 text-white rounded-md text-xs font-bold uppercase tracking-wider shadow-2xs flex items-center gap-1">
                                                        <i class="fab fa-whatsapp text-xs"></i> Chat WA
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>


                    <!-- ================= PANEL STATUS & TUNGGAKAN IURAN KK ================= -->
                    <div class="bg-white dark:bg-slate-900 rounded-xl p-4 sm:p-6 shadow-sm border border-slate-200 dark:border-slate-800 no-print">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3.5 mb-3.5 border-b border-slate-200 dark:border-slate-800 gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-600 text-white flex items-center justify-center font-black text-base shadow-sm shrink-0">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white uppercase tracking-wider font-heading">
                                        Status &amp; Riwayat Iuran Keluarga
                                    </h3>
                                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 font-medium">
                                        Rekapitulasi tagihan iuran kas RT untuk Keluarga {{ $kk->kepalaKeluarga?->name ?? '' }}
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                @if($totalTunggakan > 0)
                                    <span class="px-3.5 py-1.5 bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 rounded-xl text-xs sm:text-sm font-black uppercase tracking-wider border border-rose-200 dark:border-rose-800 flex items-center gap-1.5 shadow-2xs">
                                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                                        Tunggakan: Rp {{ number_format($totalTunggakan, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="px-3.5 py-1.5 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 rounded-xl text-xs sm:text-sm font-black uppercase tracking-wider border border-emerald-200 dark:border-emerald-800 flex items-center gap-1.5 shadow-2xs">
                                        <i class="fas fa-circle-check text-xs sm:text-sm"></i> Semua Iuran Lunas 100%
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Grid Summary & Unpaid List -->
                        <div class="space-y-3">
                            @if(count($tunggakanList) > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach($tunggakanList as $t)
                                        @php
                                            $iuran = $t['iuran'];
                                            $isPending = $t['status'] === 'Pending';
                                            $isDitolak = $t['status'] === 'Ditolak';
                                        @endphp
                                        <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border-2 {{ $isPending ? 'border-amber-300 dark:border-amber-700 bg-amber-50/40 dark:bg-amber-950/20' : ($isDitolak ? 'border-orange-300 dark:border-orange-700 bg-orange-50/40 dark:bg-orange-950/20' : 'border-rose-300 dark:border-rose-700 bg-rose-50/40 dark:bg-rose-950/20') }} flex items-center justify-between gap-3 shadow-2xs">
                                            <div class="space-y-1 min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <span class="px-2 py-0.5 rounded-lg text-[11px] sm:text-xs font-black uppercase {{ $isPending ? 'bg-amber-100 dark:bg-amber-900 text-amber-800 dark:text-amber-300' : ($isDitolak ? 'bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-300' : 'bg-rose-100 dark:bg-rose-900 text-rose-800 dark:text-rose-300') }}">
                                                        {{ $isPending ? 'MENUNGGU VERIFIKASI' : ($isDitolak ? 'STRUK DITOLAK' : 'BELUM LUNAS') }}
                                                    </span>
                                                    <span class="text-[11px] sm:text-xs text-slate-500 font-bold uppercase tracking-wider">
                                                        Periode {{ $t['period_label'] ?? $iuran->type }}
                                                        @if(!empty($t['months']) && $t['months'] > 1)
                                                            &bull; {{ $t['months'] }} bulan
                                                        @endif
                                                    </span>
                                                </div>
                                                <h4 class="text-sm sm:text-base font-black text-slate-900 dark:text-white uppercase truncate">{{ $iuran->title }}</h4>
                                                <p class="text-sm sm:text-base font-mono font-black text-rose-600 dark:text-rose-400">Rp {{ number_format($iuran->amount, 0, ',', '.') }}</p>
                                            </div>

                                            <div class="shrink-0">
                                                <a href="{{ route('iuran.show', $iuran->id) }}" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs sm:text-sm font-black uppercase tracking-wider transition-all flex items-center gap-1.5 shadow-sm active:scale-95">
                                                    <i class="fas fa-hand-holding-dollar text-xs sm:text-sm"></i> Catat Bayar
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="p-4 bg-emerald-50/80 dark:bg-emerald-950/30 rounded-2xl border-2 border-emerald-200 dark:border-emerald-800 text-center flex items-center justify-center gap-2.5 text-xs sm:text-sm font-bold text-emerald-800 dark:text-emerald-300 shadow-2xs">
                                    <i class="fas fa-shield-heart text-emerald-600 dark:text-emerald-400 text-base"></i>
                                    <span>Bebas Tunggakan Iuran! Seluruh kewajiban pembayaran iuran RT Keluarga {{ $kk->kepalaKeluarga?->name }} telah lunas 100%.</span>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Copy to clipboard helper with toast
        function copyText(text, label) {
            if (!text) return;
            navigator.clipboard.writeText(text).then(() => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: `${label} berhasil disalin!`,
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    customClass: {
                        popup: 'rounded-xl text-xs font-bold'
                    }
                });
            }).catch(() => {
                alert(`${label}: ` + text);
            });
        }

        // Delete Member confirmation
        function confirmDeleteMember(id, name) {
            Swal.fire({
                title: 'Hapus Anggota Keluarga?',
                text: `Apakah Anda yakin ingin menghapus data "${name}" dari Kartu Keluarga ini?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash-alt mr-1"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-xl p-4 sm:p-6 shadow-2xl border border-slate-200 dark:border-slate-800'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-del-warga-' + id).submit();
                }
            });
        }

        // Buka / Tutup Info Lengkap Biodata Card via Segitiga
        function toggleCardInfo(id) {
            const detail = document.getElementById('info-detail-' + id);
            const icon = document.getElementById('icon-toggle-' + id);
            if (!detail) return;
            if (detail.classList.contains('hidden')) {
                detail.classList.remove('hidden');
                if (icon) icon.style.transform = 'rotate(180deg)';
            } else {
                detail.classList.add('hidden');
                if (icon) icon.style.transform = 'rotate(0deg)';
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

    {{-- Form & dialog Warga Pindah / Akhiri Sewa --}}
    @if($headOfFamily ?? false)
        <form id="form-move-out" action="{{ route('warga.end-residency', $headOfFamily->id) }}" method="POST" class="hidden">
            @csrf
            <input type="hidden" name="end_date" id="move_out_end_date">
        </form>

        <script>
            /**
             * Dialog konfirmasi pindah: minta tanggal keluar, lalu submit form ke endResidency.
             */
            function openMoveOutModal() {
                const today = new Date().toISOString().slice(0, 10);

                Swal.fire({
                    icon: 'warning',
                    title: 'Warga Pindah / Akhiri Sewa?',
                    html: `
                        <p class="text-xs text-slate-600 text-left mb-2">
                            Warga akan ditandai <strong>NON-AKTIF</strong>, hunian aktif ditutup,
                            login unit dimatikan, dan tagihan periode ke depan kembali ke 50% atas nama pemilik.
                            Riwayat tagihan tetap tersimpan.
                        </p>
                        <label class="block text-[11px] font-bold text-slate-700 text-left mb-1">Tanggal Keluar</label>
                        <input type="date" id="swal-end-date" value="${today}" class="swal2-input" style="font-size:0.8rem;height:2.2rem;margin:0;">
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Proses Pindah',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#e11d48',
                    cancelButtonColor: '#64748b',
                    preConfirm: () => {
                        const value = document.getElementById('swal-end-date').value;
                        if (!value) {
                            Swal.showValidationMessage('Tanggal keluar wajib diisi.');
                            return false;
                        }
                        return value;
                    }
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    document.getElementById('move_out_end_date').value = result.value;
                    document.getElementById('form-move-out').submit();
                });
            }
        </script>
    @endif

    @include('layouts.auto-reload')
</body>
</html>
