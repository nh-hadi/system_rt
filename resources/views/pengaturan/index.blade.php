<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem - Sistem RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    <style>
        .input-glow:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2), 0 4px 12px -2px rgba(99, 102, 241, 0.12);
            border-color: #6366f1;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen selection:bg-indigo-500 selection:text-white transition-colors duration-200">
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area -->
            <main class="content-area p-3 xs:p-4 sm:p-6 w-full">
                <div class="w-full pb-16 space-y-4 sm:space-y-6">
                    


                    <!-- ================= HEADER HERO BANNER ================= -->
                    <div class="bg-gradient-to-br from-[#2a2185] via-indigo-900 to-[#1e176b] rounded-xl p-5 xs:p-6 sm:p-8 text-white shadow-xl shadow-indigo-950/25 relative overflow-hidden border border-indigo-700/50">
                        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4 sm:gap-6">
                            <div class="space-y-2">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="px-3 py-1 bg-white/20 text-emerald-300 rounded-full text-xs font-black uppercase tracking-wider border border-white/25 backdrop-blur-md inline-flex items-center gap-1.5 shadow-xs">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                        ADMINISTRASI & KONFIGURASI
                                    </span>
                                    <span class="text-xs sm:text-sm text-indigo-100 font-extrabold tracking-wide">
                                        RT 02, RT 04, RT 05 • RW 09
                                    </span>
                                </div>
                                <p class="text-sm sm:text-base md:text-lg text-white font-semibold max-w-2xl leading-relaxed">
                                    Kelola rekening kas, RT &amp; blok naungan, RW induk, serta identitas resmi Cluster Orchid E.
                                </p>
                            </div>

                            <!-- Action Buttons on Header (HANYA DEXTOP, DISEMBUNYIKAN DI MOBILE) -->
                            <div class="hidden md:flex items-center gap-2.5 flex-wrap pt-1 md:pt-0 shrink-0">
                                <button 
                                    type="button" 
                                    onclick="switchSettingTab('wilayah')" 
                                    class="px-4 py-2.5 bg-white/20 hover:bg-white/30 active:scale-95 text-white rounded-xl font-extrabold text-xs uppercase tracking-wider backdrop-blur-md transition-all border border-white/30 shadow-sm flex items-center justify-center gap-2 cursor-pointer"
                                >
                                    <i class="fas fa-map-location-dot text-xs text-emerald-300"></i>
                                    <span>Kelola Wilayah</span>
                                </button>
                                <button 
                                    type="button" 
                                    onclick="openCreateMethodModal()" 
                                    class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 active:scale-95 text-white rounded-xl font-extrabold text-xs uppercase tracking-wider shadow-lg shadow-emerald-500/25 transition-all flex items-center justify-center gap-2 cursor-pointer"
                                >
                                    <i class="fas fa-plus-circle text-sm"></i>
                                    <span>+ Rekening / QRIS</span>
                                </button>
                            </div>
                        </div>

                        <!-- Mini Stats Overview Bar -->
                        <div class="relative z-10 grid grid-cols-3 sm:grid-cols-4 gap-2.5 pt-4 mt-5 border-t border-white/20 text-white">
                            <div class="bg-white/15 backdrop-blur-md rounded-xl p-2.5 sm:p-3 text-center border border-white/10">
                                <span class="text-xs sm:text-sm text-indigo-100 block font-extrabold uppercase">Rekening</span>
                                <span class="text-base sm:text-xl font-black text-white font-mono">{{ count($paymentMethods) }}</span>
                            </div>
                            <div class="bg-white/15 backdrop-blur-md rounded-xl p-2.5 sm:p-3 text-center border border-white/10">
                                <span class="text-xs sm:text-sm text-indigo-100 block font-extrabold uppercase">RT</span>
                                <span class="text-base sm:text-xl font-black text-white font-mono">{{ count($masterRts) }}</span>
                            </div>
                            <div class="bg-white/15 backdrop-blur-md rounded-xl p-2.5 sm:p-3 text-center border border-white/10">
                                <span class="text-xs sm:text-sm text-indigo-100 block font-extrabold uppercase">RW</span>
                                <span class="text-base sm:text-xl font-black text-white font-mono">{{ count($masterRws) }}</span>
                            </div>
                            <div class="hidden sm:block bg-white/15 backdrop-blur-md rounded-xl p-2.5 sm:p-3 text-center border border-white/10">
                                <span class="text-xs sm:text-sm text-indigo-100 block font-extrabold uppercase">Status Portal</span>
                                <span class="text-xs sm:text-sm font-black text-emerald-300 font-mono uppercase">Aktif</span>
                            </div>
                        </div>

                        <!-- Ambient Glow -->
                        <div class="absolute -right-16 -bottom-16 w-56 h-56 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="absolute -left-16 -top-16 w-48 h-48 bg-indigo-400/10 rounded-full blur-2xl pointer-events-none"></div>
                    </div>


                    <!-- ================= SEGMENTED MODERN TAB NAVIGATION ================= -->
                    <div class="bg-slate-200/90 dark:bg-slate-800 p-1.5 rounded-2xl flex items-center gap-1.5 overflow-x-auto no-scrollbar border border-slate-300 dark:border-slate-700 shadow-xs">
                        <!-- Tab 1: Rekening & Bank -->
                        <button 
                            type="button" 
                            onclick="switchSettingTab('bank')" 
                            id="tab-btn-bank" 
                            class="flex-1 py-2.5 xs:py-3 px-3 xs:px-4 rounded-xl font-extrabold text-xs sm:text-sm uppercase tracking-wider transition-all flex items-center justify-center gap-2 bg-white dark:bg-slate-900 text-[#2a2185] dark:text-indigo-400 shadow-sm shrink-0 active:scale-98"
                        >
                            <i class="fas fa-building-columns text-sm shrink-0"></i>
                            <span class="whitespace-nowrap">Rekening Kas</span>
                            <span id="tab-badge-bank" class="px-2 py-0.5 rounded-full text-xs bg-indigo-100 dark:bg-indigo-950 text-indigo-800 dark:text-indigo-200 font-mono font-black">
                                {{ count($paymentMethods) }}
                            </span>
                        </button>

                        <!-- Tab 2: Wilayah RT, Blok & RW -->
                        <button 
                            type="button" 
                            onclick="switchSettingTab('wilayah')" 
                            id="tab-btn-wilayah" 
                            class="flex-1 py-2.5 xs:py-3 px-3 xs:px-4 rounded-xl font-extrabold text-xs sm:text-sm uppercase tracking-wider transition-all flex items-center justify-center gap-2 text-slate-800 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-white shrink-0 active:scale-98"
                        >
                            <i class="fas fa-map-location-dot text-sm shrink-0"></i>
                            <span class="whitespace-nowrap">Wilayah RT</span>
                            <span id="tab-badge-wilayah" class="px-2 py-0.5 rounded-full text-xs bg-slate-300/80 dark:bg-slate-700 text-slate-800 dark:text-slate-200 font-mono font-black">
                                {{ count($masterRts) }}
                            </span>
                        </button>

                        <!-- Tab 3: Profil RT -->
                        <button 
                            type="button" 
                            onclick="switchSettingTab('profil')" 
                            id="tab-btn-profil" 
                            class="flex-1 py-2.5 xs:py-3 px-3 xs:px-4 rounded-xl font-extrabold text-xs sm:text-sm uppercase tracking-wider transition-all flex items-center justify-center gap-2 text-slate-800 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-white shrink-0 active:scale-98"
                        >
                            <i class="fas fa-id-badge text-sm shrink-0"></i>
                            <span class="whitespace-nowrap">Profil RT</span>
                        </button>

                        <!-- Tab 4: Daftar Surat -->
                        <button 
                            type="button" 
                            onclick="switchSettingTab('surat')" 
                            id="tab-btn-surat" 
                            class="flex-1 py-2.5 xs:py-3 px-3 xs:px-4 rounded-xl font-extrabold text-xs sm:text-sm uppercase tracking-wider transition-all flex items-center justify-center gap-2 text-slate-800 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-white shrink-0 active:scale-98"
                        >
                            <i class="fas fa-file-signature text-sm shrink-0"></i>
                            <span class="whitespace-nowrap">Daftar Surat</span>
                            <span id="tab-badge-surat" class="px-2 py-0.5 rounded-full text-xs bg-slate-300/80 dark:bg-slate-700 text-slate-800 dark:text-slate-200 font-mono font-black">
                                {{ $suratTemplates->count() }}
                            </span>
                        </button>
                    </div>

                    @include('pengaturan.partials.surat-templates')


                    <!-- ================= TAB 1: DAFTAR METODE PEMBAYARAN KAS RT ================= -->
                    <div id="tab-content-bank" class="space-y-4">
                        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                            <!-- Card Header -->
                            <div class="p-4 sm:p-6 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white dark:bg-slate-900">
                                <div>
                                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2.5 font-heading">
                                        <i class="fas fa-building-columns text-indigo-600 dark:text-indigo-400"></i>
                                        Daftar Rekening Kas &amp; Pembayaran Iuran
                                    </h3>
                                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-1 font-medium">
                                        Metode yang aktif akan otomatis muncul pada formulir pembayaran iuran portal warga.
                                    </p>
                                </div>
                                <button 
                                    type="button" 
                                    onclick="openCreateMethodModal()" 
                                    class="w-full sm:w-auto px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold rounded-xl text-xs sm:text-sm uppercase tracking-wider flex items-center justify-center gap-2 shadow-md shadow-indigo-600/20 active:scale-95 transition-all shrink-0 cursor-pointer"
                                >
                                    <i class="fas fa-plus-circle"></i> Tambah Bank / QRIS
                                </button>
                            </div>

                            <!-- ================= MOBILE VIEW (CARDS) ================= -->
                            <div class="block md:hidden p-3.5 sm:p-4 space-y-4">
                                @forelse($paymentMethods as $m)
                                    @php
                                        $categoryBadge = match($m->category) {
                                            'Bank' => 'bg-blue-100 dark:bg-blue-500/20 text-blue-900 dark:text-blue-200 border-blue-300 dark:border-blue-500/30',
                                            'QRIS' => 'bg-indigo-100 dark:bg-indigo-500/20 text-indigo-900 dark:text-indigo-200 border-indigo-300 dark:border-indigo-500/30',
                                            'E-Wallet' => 'bg-cyan-100 dark:bg-cyan-500/20 text-cyan-900 dark:text-cyan-200 border-cyan-300 dark:border-cyan-500/30',
                                            default => 'bg-amber-100 dark:bg-amber-500/20 text-amber-900 dark:text-amber-200 border-amber-300 dark:border-amber-500/30',
                                        };
                                        $catIcon = match($m->category) {
                                            'Bank' => 'fa-building-columns text-blue-600 dark:text-blue-400',
                                            'QRIS' => 'fa-qrcode text-indigo-600 dark:text-indigo-400',
                                            'E-Wallet' => 'fa-mobile-screen-button text-cyan-600 dark:text-cyan-400',
                                            default => 'fa-hand-holding-dollar text-amber-600 dark:text-amber-400',
                                        };
                                    @endphp
                                    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border-2 border-slate-200 dark:border-slate-700 shadow-sm space-y-3.5">
                                        <!-- Header Card -->
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-black uppercase border {{ $categoryBadge }}">
                                                <i class="fas {{ $catIcon }}"></i> {{ $m->category }}
                                            </span>
                                            
                                            <!-- Toggle Status Button -->
                                            <form action="{{ route('pengaturan.metode.toggle', $m->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" title="Klik untuk ubah status aktif" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase transition-all shadow-xs cursor-pointer {{ $m->is_active ? 'bg-emerald-100 text-emerald-900 dark:bg-emerald-500/20 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-500/30' : 'bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300 border border-slate-300 dark:border-slate-600' }}">
                                                    <i class="fas {{ $m->is_active ? 'fa-check-circle text-emerald-600 dark:text-emerald-400' : 'fa-circle-xmark text-slate-500' }}"></i>
                                                    <span>{{ $m->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Bank Name & Account Number -->
                                        <div class="space-y-1.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <h4 class="font-black text-base xs:text-lg text-slate-900 dark:text-white">{{ $m->name }}</h4>
                                                @if($m->code)
                                                    <span class="text-xs font-mono font-black text-slate-800 dark:text-slate-100 uppercase bg-slate-200 dark:bg-slate-700 px-2 py-0.5 rounded-md shrink-0">
                                                        {{ $m->code }}
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="flex items-center justify-between gap-2 p-2.5 bg-slate-50 dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700">
                                                <span class="font-mono font-black text-sm xs:text-base text-slate-900 dark:text-white tracking-wider">
                                                    {{ $m->account_number ?? '-' }}
                                                </span>
                                                @if($m->account_number)
                                                    <button 
                                                        type="button" 
                                                        onclick="copyTextToClipboard('{{ $m->account_number }}', 'Nomor rekening')" 
                                                        class="py-1 px-2.5 rounded-lg bg-indigo-100 hover:bg-indigo-200 dark:bg-indigo-950/80 text-xs font-black text-indigo-800 dark:text-indigo-200 flex items-center gap-1.5 transition-colors cursor-pointer shrink-0"
                                                    >
                                                        <i class="fas fa-copy text-xs"></i> Salin
                                                    </button>
                                                @endif
                                            </div>

                                            <p class="text-xs xs:text-sm text-slate-700 dark:text-slate-300 font-bold">
                                                Atas Nama: <span class="font-black text-slate-900 dark:text-white">{{ $m->account_name ?? '-' }}</span>
                                            </p>

                                            @if($m->instructions)
                                                <div class="p-2 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 text-xs text-slate-700 dark:text-slate-300 font-medium leading-relaxed">
                                                    <i class="fas fa-info-circle text-indigo-500 mr-1"></i> {{ $m->instructions }}
                                                </div>
                                            @endif
                                        </div>

                                        <!-- QRIS Preview Button -->
                                        @if($m->qr_image)
                                            <div class="pt-1">
                                                <button 
                                                    type="button" 
                                                    onclick="previewQrModal('{{ asset('storage/' . $m->qr_image) }}', '{{ addslashes($m->name) }}')" 
                                                    class="w-full py-2.5 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/60 dark:hover:bg-indigo-900/60 text-indigo-800 dark:text-indigo-200 rounded-xl text-xs sm:text-sm font-black transition-colors flex items-center justify-center gap-2 border border-indigo-200 dark:border-indigo-800 cursor-pointer shadow-xs"
                                                >
                                                    <i class="fas fa-qrcode text-base"></i> Lihat Barcode QRIS
                                                </button>
                                            </div>
                                        @endif

                                        <!-- Action Buttons -->
                                        <div class="pt-2 border-t border-slate-200 dark:border-slate-700 flex items-center justify-end gap-2.5">
                                            <button 
                                                type="button" 
                                                data-id="{{ $m->id }}"
                                                data-category="{{ $m->category }}"
                                                data-name="{{ $m->name }}"
                                                data-code="{{ $m->code }}"
                                                data-account_number="{{ $m->account_number }}"
                                                data-account_name="{{ $m->account_name }}"
                                                data-instructions="{{ $m->instructions }}"
                                                data-order_num="{{ $m->order_num }}"
                                                data-is_active="{{ $m->is_active ? '1' : '0' }}"
                                                onclick="openEditMethodModal(this)" 
                                                class="flex-1 py-2 px-3 rounded-xl bg-slate-100 hover:bg-indigo-100 dark:bg-slate-700/80 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 hover:text-indigo-700 dark:hover:text-white text-xs sm:text-sm font-black transition-colors flex items-center justify-center gap-1.5 cursor-pointer shadow-xs"
                                            >
                                                <i class="fas fa-pen text-xs"></i> Edit
                                            </button>

                                            <form id="form-delete-method-mob-{{ $m->id }}" action="{{ route('pengaturan.metode.destroy', $m->id) }}" method="POST" class="inline flex-1">
                                                @csrf
                                                @method('DELETE')
                                                <button 
                                                    type="button" 
                                                    onclick="confirmDeleteMethod({{ $m->id }}, '{{ addslashes($m->name) }}', 'mob')" 
                                                    class="w-full py-2 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/40 dark:hover:bg-rose-950/70 text-rose-700 dark:text-rose-300 text-xs sm:text-sm font-black transition-colors flex items-center justify-center gap-1.5 cursor-pointer shadow-xs border border-rose-200 dark:border-rose-900/60"
                                                >
                                                    <i class="fas fa-trash-alt text-xs"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="py-10 text-center text-slate-500 dark:text-slate-400 text-sm">
                                        <i class="fas fa-building-columns text-3xl mb-2.5 block text-slate-400"></i>
                                        Belum ada rekening atau metode pembayaran kas yang dikonfigurasi.
                                    </div>
                                @endforelse
                            </div>

                            <!-- ================= DESKTOP VIEW (TABLE) ================= -->
                            <div class="hidden md:block overflow-x-auto">
                                <table class="w-full text-left border-collapse text-xs sm:text-sm">
                                    <thead>
                                        <tr class="bg-slate-100/90 dark:bg-slate-800/90 border-b border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 font-black uppercase text-xs tracking-wider">
                                            <th class="p-4">Kategori</th>
                                            <th class="p-4">Nama Bank / Metode</th>
                                            <th class="p-4">Nomor Rekening / ID</th>
                                            <th class="p-4">Atas Nama</th>
                                            <th class="p-4">QR / Barcode</th>
                                            <th class="p-4">Status</th>
                                            <th class="p-4 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800 font-medium text-slate-800 dark:text-slate-200">
                                        @forelse($paymentMethods as $m)
                                            @php
                                                $categoryBadge = match($m->category) {
                                                    'Bank' => 'bg-blue-100 dark:bg-blue-500/20 text-blue-900 dark:text-blue-200 border-blue-300 dark:border-blue-500/30',
                                                    'QRIS' => 'bg-indigo-100 dark:bg-indigo-500/20 text-indigo-900 dark:text-indigo-200 border-indigo-300 dark:border-indigo-500/30',
                                                    'E-Wallet' => 'bg-cyan-100 dark:bg-cyan-500/20 text-cyan-900 dark:text-cyan-200 border-cyan-300 dark:border-cyan-500/30',
                                                    default => 'bg-amber-100 dark:bg-amber-500/20 text-amber-900 dark:text-amber-200 border-amber-300 dark:border-amber-500/30',
                                                };
                                                $catIcon = match($m->category) {
                                                    'Bank' => 'fa-building-columns text-blue-600 dark:text-blue-400',
                                                    'QRIS' => 'fa-qrcode text-indigo-600 dark:text-indigo-400',
                                                    'E-Wallet' => 'fa-mobile-screen-button text-cyan-600 dark:text-cyan-400',
                                                    default => 'fa-hand-holding-dollar text-amber-600 dark:text-amber-400',
                                                };
                                            @endphp
                                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                                <td class="p-4">
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-black uppercase border {{ $categoryBadge }}">
                                                        <i class="fas {{ $catIcon }}"></i> {{ $m->category }}
                                                    </span>
                                                </td>
                                                <td class="p-4">
                                                    <span class="font-black text-slate-900 dark:text-white block text-sm">{{ $m->name }}</span>
                                                    @if($m->code)
                                                        <span class="text-xs font-mono font-bold text-slate-500 dark:text-slate-400 uppercase">Kode: {{ $m->code }}</span>
                                                    @endif
                                                </td>
                                                <td class="p-4 font-mono font-black text-slate-900 dark:text-white text-sm">
                                                    {{ $m->account_number ?? '-' }}
                                                </td>
                                                <td class="p-4 font-extrabold text-slate-800 dark:text-slate-200">
                                                    {{ $m->account_name ?? '-' }}
                                                </td>
                                                <td class="p-4">
                                                    @if($m->qr_image)
                                                        <button 
                                                            type="button" 
                                                            onclick="previewQrModal('{{ asset('storage/' . $m->qr_image) }}', '{{ addslashes($m->name) }}')"
                                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/60 dark:hover:bg-indigo-900/60 text-indigo-800 dark:text-indigo-200 rounded-lg text-xs font-black transition-colors cursor-pointer border border-indigo-200 dark:border-indigo-800"
                                                            title="Lihat Barcode QRIS"
                                                        >
                                                            <i class="fas fa-qrcode"></i> Lihat QR
                                                        </button>
                                                    @else
                                                        <span class="text-slate-400 font-bold">-</span>
                                                    @endif
                                                </td>
                                                <td class="p-4">
                                                    <form action="{{ route('pengaturan.metode.toggle', $m->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" title="Klik untuk ubah status" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-black uppercase transition-all cursor-pointer shadow-xs {{ $m->is_active ? 'bg-emerald-100 text-emerald-900 dark:bg-emerald-500/20 dark:text-emerald-300 hover:bg-emerald-200 border border-emerald-300 dark:border-emerald-500/30' : 'bg-slate-200 text-slate-700 dark:bg-slate-800 dark:text-slate-300 hover:bg-slate-300 border border-slate-300 dark:border-slate-700' }}">
                                                            <i class="fas {{ $m->is_active ? 'fa-check-circle text-emerald-600 dark:text-emerald-400' : 'fa-circle-xmark text-slate-500' }}"></i>
                                                            <span>{{ $m->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="p-4 text-center">
                                                    <div class="flex items-center justify-center gap-2">
                                                        <button type="button" 
                                                                data-id="{{ $m->id }}"
                                                                data-category="{{ $m->category }}"
                                                                data-name="{{ $m->name }}"
                                                                data-code="{{ $m->code }}"
                                                                data-account_number="{{ $m->account_number }}"
                                                                data-account_name="{{ $m->account_name }}"
                                                                data-instructions="{{ $m->instructions }}"
                                                                data-order_num="{{ $m->order_num }}"
                                                                data-is_active="{{ $m->is_active ? '1' : '0' }}"
                                                                onclick="openEditMethodModal(this)"
                                                                class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-indigo-50 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-indigo-400 flex items-center justify-center text-xs transition-colors cursor-pointer border border-slate-200 dark:border-slate-700 shadow-xs" title="Edit Metode">
                                                            <i class="fas fa-pen"></i>
                                                        </button>

                                                        <form id="form-delete-method-{{ $m->id }}" action="{{ route('pengaturan.metode.destroy', $m->id) }}" method="POST" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" onclick="confirmDeleteMethod({{ $m->id }}, '{{ addslashes($m->name) }}')" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-rose-50 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 hover:text-rose-600 dark:hover:text-rose-400 flex items-center justify-center text-xs transition-colors cursor-pointer border border-slate-200 dark:border-slate-700 shadow-xs" title="Hapus Metode">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-8 text-slate-400 dark:text-slate-500 text-xs">
                                                    Belum ada rekening atau metode pembayaran kas yang dikonfigurasi.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <!-- ================= TAB 2: DAFTAR RT, BLOK & RW ================= -->
                    <div id="tab-content-wilayah" class="hidden space-y-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6">
                            
                            <!-- CARD 1: DAFTAR RT & BLOK -->
                            <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-6 border border-slate-200 dark:border-slate-800 shadow-sm space-y-4">
                                <div class="flex items-center justify-between pb-3.5 border-b border-slate-200 dark:border-slate-800">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-950/80 text-indigo-700 dark:text-indigo-300 flex items-center justify-center text-base font-bold border border-indigo-200 dark:border-indigo-800 shrink-0">
                                            <i class="fas fa-building-user"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white uppercase tracking-wider font-heading">RT &amp; Blok Rumah</h4>
                                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 font-medium mt-0.5">Kelola RT beserta blok perumahan yang dinaungi</p>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 rounded-xl bg-indigo-50 dark:bg-indigo-950/80 text-indigo-800 dark:text-indigo-200 font-mono font-black text-xs sm:text-sm border border-indigo-200 dark:border-indigo-800">
                                        {{ count($masterRts) }} RT
                                    </span>
                                </div>

                                <!-- Form Tambah RT -->
                                <form action="{{ route('pengaturan.master-rt.store') }}" method="POST" class="flex flex-col xs:flex-row gap-2.5">
                                    @csrf
                                    <div class="relative flex-1">
                                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                            <i class="fas fa-building-user text-sm"></i>
                                        </div>
                                        <input 
                                            type="text" 
                                            name="nama_rt" 
                                            placeholder="Ketik RT baru (contoh: RT 06)..." 
                                            required 
                                            class="w-full pl-10 pr-3.5 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white placeholder:text-slate-500 outline-none focus:bg-white dark:focus:bg-slate-900 input-glow transition-all"
                                        >
                                    </div>
                                    <button type="submit" class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold rounded-xl text-xs sm:text-sm uppercase tracking-wider flex items-center justify-center gap-2 shadow-sm active:scale-95 transition-all shrink-0 cursor-pointer">
                                        <i class="fas fa-plus-circle text-sm"></i> Tambah RT
                                    </button>
                                </form>

                                <!-- List RT & Blok -->
                                <div class="pt-2 space-y-3.5">
                                    <p class="text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider">Daftar RT &amp; Blok Terdaftar:</p>
                                    
                                    @forelse($masterRts as $rt)
                                        <div class="p-4 bg-white dark:bg-slate-800/90 border-2 border-slate-200 dark:border-slate-700 rounded-2xl space-y-3.5 shadow-sm hover:border-indigo-300 dark:hover:border-indigo-700 transition-all">
                                            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-2.5">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="px-3 py-1.5 rounded-xl bg-[#2a2185] dark:bg-indigo-600 text-white font-black text-xs sm:text-sm tracking-wide shadow-2xs">{{ $rt->nama_rt }}</span>
                                                    <span class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 font-bold">({{ count($rt->bloks) }} Blok naungan)</span>
                                                </div>
                                                <form id="form-delete-rt-{{ $rt->id }}" action="{{ route('pengaturan.master-rt.destroy', $rt->id) }}" method="POST" class="inline shrink-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick="confirmDeleteRt({{ $rt->id }}, '{{ addslashes($rt->nama_rt) }}')" class="text-rose-600 hover:text-rose-700 dark:text-rose-400 text-xs sm:text-sm font-extrabold flex items-center gap-1.5 cursor-pointer p-1 transition-colors" title="Hapus {{ $rt->nama_rt }}">
                                                        <i class="fas fa-trash-alt text-xs"></i> Hapus RT
                                                    </button>
                                                </form>
                                            </div>

                                            <!-- List Blok & Turunan No Rumah di RT ini -->
                                            <div class="space-y-2.5">
                                                @forelse($rt->bloks as $blk)
                                                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700/80 space-y-2.5">
                                                        <div class="flex items-center justify-between gap-2">
                                                            <div class="flex items-center gap-2">
                                                                <span class="px-2.5 py-1 rounded-lg bg-slate-200/80 dark:bg-slate-800 text-xs sm:text-sm font-black text-slate-900 dark:text-white">
                                                                    Blok {{ $blk->nama_blok }}
                                                                </span>
                                                                <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                                                                    {{ $blk->rumahs->count() }} No. Rumah
                                                                </span>
                                                            </div>
                                                            <form action="{{ route('pengaturan.master-blok.destroy', $blk->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus Blok {{ addslashes($blk->nama_blok) }} beserta seluruh nomor rumahnya?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 text-sm font-black leading-none cursor-pointer px-1.5 py-0.5" title="Hapus blok">&times;</button>
                                                            </form>
                                                        </div>

                                                        <!-- Daftar No Rumah -->
                                                        <div class="flex flex-wrap gap-1.5 items-center">
                                                            @forelse($blk->rumahs->sortBy('nomor_rumah', SORT_NATURAL | SORT_FLAG_CASE) as $rmh)
                                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-xs font-bold text-slate-800 dark:text-slate-200 shadow-2xs">
                                                                    <span>No. {{ $rmh->nomor_rumah }}</span>
                                                                    <form action="{{ route('pengaturan.master-rumah.destroy', $rmh->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus No. {{ addslashes($rmh->nomor_rumah) }}?')">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 text-xs font-black leading-none cursor-pointer" title="Hapus nomor rumah">&times;</button>
                                                                    </form>
                                                                </span>
                                                            @empty
                                                                <span class="text-xs text-slate-500 dark:text-slate-400 italic">Belum ada nomor rumah di Blok {{ $blk->nama_blok }}.</span>
                                                            @endforelse
                                                        </div>

                                                        <!-- Inline Form Tambah No Rumah ke Blok ini -->
                                                        <form action="{{ route('pengaturan.master-rumah.store') }}" method="POST" class="flex gap-2">
                                                            @csrf
                                                            <input type="hidden" name="master_blok_id" value="{{ $blk->id }}">
                                                            <input 
                                                                type="text" 
                                                                name="nomor_rumah" 
                                                                placeholder="Masukkan no. rumah (bisa banyak, pisah koma: 01, 02, 03, 12A)..." 
                                                                required 
                                                                class="flex-1 px-3 py-1.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs text-slate-900 dark:text-white placeholder:text-slate-500 focus:outline-none input-glow font-medium"
                                                            >
                                                            <button type="submit" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-extrabold shrink-0 shadow-2xs active:scale-95 transition-all cursor-pointer">
                                                                Simpan
                                                            </button>
                                                        </form>
                                                    </div>
                                                @empty
                                                    <span class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 italic">Belum ada blok di {{ $rt->nama_rt }}. Tambahkan di bawah.</span>
                                                @endforelse
                                            </div>

                                            <!-- Inline Form Tambah Blok ke RT ini -->
                                            <form action="{{ route('pengaturan.master-blok.store') }}" method="POST" class="flex gap-2 pt-1">
                                                @csrf
                                                <input type="hidden" name="master_rt_id" value="{{ $rt->id }}">
                                                <input 
                                                    type="text" 
                                                    name="nama_blok" 
                                                    placeholder="Tambah blok di {{ $rt->nama_rt }} (misal: E1 / E13)..." 
                                                    required 
                                                    class="flex-1 px-3.5 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm text-slate-900 dark:text-white placeholder:text-slate-500 focus:outline-none input-glow font-medium"
                                                >
                                                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 dark:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl text-xs sm:text-sm font-black shrink-0 shadow-2xs active:scale-95 transition-all cursor-pointer">
                                                    + Blok
                                                </button>
                                            </form>
                                        </div>
                                    @empty
                                        <div class="py-8 text-center text-slate-500 dark:text-slate-400 text-sm bg-slate-50 dark:bg-slate-800/40 rounded-xl border border-slate-200 dark:border-slate-800">
                                            Belum ada data RT. Ketik nama RT di atas lalu klik Tambah RT.
                                        </div>
                                    @endforelse
                                </div>
                            </div>


                            <!-- CARD 2: DAFTAR RW (RUKUN WARGA) -->
                            <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-6 border border-slate-200 dark:border-slate-800 shadow-sm space-y-4">
                                <div class="flex items-center justify-between pb-3.5 border-b border-slate-200 dark:border-slate-800">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-950/80 text-indigo-700 dark:text-indigo-300 flex items-center justify-center text-base font-bold border border-indigo-200 dark:border-indigo-800 shrink-0">
                                            <i class="fas fa-sitemap"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white uppercase tracking-wider font-heading">Daftar RW</h4>
                                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 font-medium mt-0.5">Rukun Warga induk naungan lingkungan</p>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 rounded-xl bg-indigo-50 dark:bg-indigo-950/80 text-indigo-800 dark:text-indigo-200 font-mono font-black text-xs sm:text-sm border border-indigo-200 dark:border-indigo-800">
                                        {{ count($masterRws) }} RW
                                    </span>
                                </div>

                                <!-- Form Tambah RW -->
                                <form action="{{ route('pengaturan.master-rw.store') }}" method="POST" class="flex flex-col xs:flex-row gap-2.5">
                                    @csrf
                                    <div class="relative flex-1">
                                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                            <i class="fas fa-sitemap text-sm"></i>
                                        </div>
                                        <input 
                                            type="text" 
                                            name="nama_rw" 
                                            placeholder="Ketik RW baru (contoh: RW 09)..." 
                                            required 
                                            class="w-full pl-10 pr-3.5 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white placeholder:text-slate-500 outline-none focus:bg-white dark:focus:bg-slate-900 input-glow transition-all"
                                        >
                                    </div>
                                    <button type="submit" class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold rounded-xl text-xs sm:text-sm uppercase tracking-wider flex items-center justify-center gap-2 shadow-sm active:scale-95 transition-all shrink-0 cursor-pointer">
                                        <i class="fas fa-plus-circle text-sm"></i> Tambah RW
                                    </button>
                                </form>

                                <!-- Grid List RW -->
                                <div class="pt-2">
                                    <p class="text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider mb-3">Daftar RW Terdaftar Saat Ini:</p>
                                    <div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-3 gap-3">
                                        @forelse($masterRws as $rw)
                                            <div class="p-3.5 bg-white dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl flex items-center justify-between shadow-2xs hover:border-indigo-300 dark:hover:border-indigo-700 transition-all group">
                                                <div class="flex items-center gap-2.5 min-w-0">
                                                    <div class="w-8 h-8 rounded-lg bg-[#2a2185] dark:bg-indigo-600 text-white font-black text-xs flex items-center justify-center shrink-0">
                                                        <i class="fas fa-check text-xs"></i>
                                                    </div>
                                                    <span class="font-black text-xs sm:text-sm text-slate-900 dark:text-white truncate">{{ $rw->nama_rw }}</span>
                                                </div>
                                                <form id="form-delete-rw-{{ $rw->id }}" action="{{ route('pengaturan.master-rw.destroy', $rw->id) }}" method="POST" class="inline shrink-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick="confirmDeleteRw({{ $rw->id }}, '{{ addslashes($rw->nama_rw) }}')" class="w-7 h-7 rounded-lg hover:bg-rose-100 dark:hover:bg-rose-950/60 text-slate-500 hover:text-rose-600 dark:hover:text-rose-400 flex items-center justify-center text-xs transition-colors cursor-pointer" title="Hapus {{ $rw->nama_rw }}">
                                                        <i class="fas fa-trash-alt text-xs"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @empty
                                            <div class="col-span-full py-8 text-center text-slate-500 dark:text-slate-400 text-sm bg-slate-50 dark:bg-slate-800/40 rounded-xl border border-slate-200 dark:border-slate-800">
                                                Belum ada data RW. Ketik nama RW di atas lalu klik Tambah RW.
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>


                    <!-- ================= TAB 3: PROFIL & IDENTITAS RT ================= -->
                    <div id="tab-content-profil" class="hidden">
                        <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-7 border border-slate-200 dark:border-slate-800 shadow-sm">
                            <div class="pb-4 mb-5 border-b border-slate-200 dark:border-slate-800">
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2.5 font-heading">
                                    <i class="fas fa-id-badge text-indigo-600 dark:text-indigo-400 text-base"></i>
                                    Profil &amp; Identitas Resmi Lingkungan RT
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 font-medium mt-1">
                                    Informasi domisili dan identitas rukun tetangga untuk keperluan kop surat resmi, portal warga, dan tanda terima iuran.
                                </p>
                            </div>

                            <form action="{{ route('pengaturan.profil-rt.update') }}" method="POST" class="w-full space-y-5">
                                @csrf

                                <div>
                                    <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">
                                        Alamat Balai Warga / Kantor Sekretariat RT <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                            <i class="fas fa-location-dot text-sm"></i>
                                        </div>
                                        <input 
                                            type="text" 
                                            name="address" 
                                            value="{{ old('address', $appSetting->address ?? 'Jl. Orchid E Raya, Cluster Orchid E, RT 02 / RW 09') }}" 
                                            class="w-full pl-10 pr-3.5 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none"
                                            required
                                        >
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                                    <div>
                                        <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Kelurahan / Desa</label>
                                        <input 
                                            type="text" 
                                            name="kelurahan" 
                                            value="{{ old('kelurahan', $appSetting->kelurahan ?? 'Cikahuripan') }}" 
                                            class="w-full px-3.5 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none"
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Kecamatan</label>
                                        <input 
                                            type="text" 
                                            name="kecamatan" 
                                            value="{{ old('kecamatan', $appSetting->kecamatan ?? 'Klapanunggal') }}" 
                                            class="w-full px-3.5 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none"
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Kota / Kabupaten</label>
                                        <input 
                                            type="text" 
                                            name="kota_kabupaten" 
                                            value="{{ old('kota_kabupaten', $appSetting->kota_kabupaten ?? 'Kabupaten Bogor') }}" 
                                            class="w-full px-3.5 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none"
                                        >
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Catatan / Slogan Resmi RT</label>
                                    <textarea 
                                        name="notes" 
                                        rows="2" 
                                        class="w-full px-3.5 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-medium text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none"
                                    >{{ old('notes', $appSetting->notes ?? 'Rukun Tetangga 02 / RW 09 - Guyub, Aman, Bersih, dan Terkoneksi Digital') }}</textarea>
                                </div>

                                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end">
                                    <button 
                                        type="submit" 
                                        class="w-full sm:w-auto px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs sm:text-sm font-extrabold uppercase tracking-wider shadow-md shadow-indigo-600/20 transition-all flex items-center justify-center gap-2 active:scale-95 cursor-pointer"
                                    >
                                        <i class="fas fa-save text-sm"></i> Simpan Informasi RT
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>


    <!-- ================= MODAL TAMBAH METODE PEMBAYARAN ================= -->
    <div id="modal-create-method" class="fixed inset-0 z-[9999] hidden flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 overflow-y-auto" onclick="if(event.target === this) closeCreateMethodModal()">
        <div class="bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200/90 dark:border-slate-800 w-full max-w-lg overflow-hidden my-auto animate-in fade-in zoom-in-95 duration-200">
            
            <div class="px-6 py-4.5 bg-gradient-to-r from-[#2a2185] via-indigo-900 to-[#1e176b] text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center text-base text-emerald-300">
                        <i class="fas fa-building-columns"></i>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-black uppercase tracking-wider font-heading">Tambah Rekening / QRIS</h3>
                        <p class="text-xs text-indigo-100 font-medium mt-0.5">Tambahkan rekening atau QRIS resmi kas RT</p>
                    </div>
                </div>
                <button type="button" onclick="closeCreateMethodModal()" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/25 text-white flex items-center justify-center text-xs transition-colors cursor-pointer">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('pengaturan.metode.store') }}" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-4">
                @csrf

                <div class="grid grid-cols-1 xs:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                        <select name="category" required class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none">
                            <option value="Bank">Bank Transfer</option>
                            <option value="QRIS">QRIS RT</option>
                            <option value="E-Wallet">E-Wallet (GoPay/OVO/DANA)</option>
                            <option value="Tunai">Tunai / Cash</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Kode Singkat (Badge)</label>
                        <input type="text" name="code" placeholder="Misal: BCA / BRI / QRIS" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white uppercase focus:bg-white dark:focus:bg-slate-900 input-glow outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Nama Bank / Provider <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" placeholder="Contoh: Bank Central Asia (BCA)" required class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none">
                </div>

                <div class="grid grid-cols-1 xs:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Nomor Rekening / No. HP</label>
                        <input type="text" name="account_number" placeholder="Contoh: 8210-9988-771" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-black font-mono text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none">
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Atas Nama Rekening</label>
                        <input type="text" name="account_name" placeholder="Contoh: KAS RT 02 RW 09" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Upload Barcode QRIS / Logo <span class="text-slate-500 font-normal">(Opsional)</span></label>
                    <input type="file" name="qr_image" accept="image/*" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm text-slate-700 dark:text-slate-300 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 outline-none">
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Petunjuk Pembayaran / Catatan</label>
                    <input type="text" name="instructions" placeholder="Contoh: Sertakan keterangan transfer Iuran_[Nama/NoRumah]" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-medium text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none">
                </div>

                <div class="flex items-center gap-2.5 pt-1">
                    <input type="checkbox" name="is_active" id="create-is-active" value="1" checked class="w-4 h-4 rounded text-indigo-600 focus:ring-0">
                    <label for="create-is-active" class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200 cursor-pointer">
                        Aktifkan metode ini agar langsung tampil di Portal Warga
                    </label>
                </div>

                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeCreateMethodModal()" class="px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs sm:text-sm font-extrabold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-extrabold uppercase tracking-wider shadow-sm transition-all flex items-center gap-2 active:scale-95 cursor-pointer">
                        <i class="fas fa-plus-circle text-sm"></i> Tambahkan
                    </button>
                </div>
            </form>
        </div>
    </div>


    <!-- ================= MODAL EDIT METODE PEMBAYARAN ================= -->
    <div id="modal-edit-method" class="fixed inset-0 z-[9999] hidden flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 overflow-y-auto" onclick="if(event.target === this) closeEditMethodModal()">
        <div class="bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200/90 dark:border-slate-800 w-full max-w-lg overflow-hidden my-auto animate-in fade-in zoom-in-95 duration-200">
            
            <div class="px-6 py-4.5 bg-gradient-to-r from-[#2a2185] via-indigo-900 to-[#1e176b] text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center text-base text-cyan-300">
                        <i class="fas fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-black uppercase tracking-wider font-heading">Edit Rekening / Metode Pembayaran</h3>
                        <p class="text-xs text-indigo-100 font-medium mt-0.5">Perbarui rincian bank atau QRIS kas RT</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditMethodModal()" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/25 text-white flex items-center justify-center text-xs transition-colors cursor-pointer">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="form-edit-method" action="" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 xs:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                        <select name="category" id="edit-category" required class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none">
                            <option value="Bank">Bank Transfer</option>
                            <option value="QRIS">QRIS RT</option>
                            <option value="E-Wallet">E-Wallet (GoPay/OVO/DANA)</option>
                            <option value="Tunai">Tunai / Cash</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Kode Singkat (Badge)</label>
                        <input type="text" name="code" id="edit-code" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white uppercase focus:bg-white dark:focus:bg-slate-900 input-glow outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Nama Bank / Provider <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="edit-name" required class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none">
                </div>

                <div class="grid grid-cols-1 xs:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Nomor Rekening / No. HP</label>
                        <input type="text" name="account_number" id="edit-account_number" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-black font-mono text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none">
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Atas Nama Rekening</label>
                        <input type="text" name="account_name" id="edit-account_name" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-bold text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Ganti Barcode QRIS / Logo <span class="text-slate-500 font-normal">(Opsional)</span></label>
                    <input type="file" name="qr_image" accept="image/*" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm text-slate-700 dark:text-slate-300 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 outline-none">
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-black text-slate-800 dark:text-slate-200 mb-1.5">Petunjuk Pembayaran / Catatan</label>
                    <input type="text" name="instructions" id="edit-instructions" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm font-medium text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 input-glow outline-none">
                </div>

                <div class="flex items-center gap-2.5 pt-1">
                    <input type="checkbox" name="is_active" id="edit-is_active" value="1" class="w-4 h-4 rounded text-indigo-600 focus:ring-0">
                    <label for="edit-is_active" class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200 cursor-pointer">
                        Status Aktif (Tampil di Portal Warga)
                    </label>
                </div>

                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeEditMethodModal()" class="px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs sm:text-sm font-extrabold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-extrabold uppercase tracking-wider shadow-sm transition-all flex items-center gap-2 active:scale-95 cursor-pointer">
                        <i class="fas fa-save text-sm"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>


    <!-- ================= MODAL PREVIEW QRIS (SEAMLESS IN-PAGE PREVIEW) ================= -->
    <div id="modal-preview-qr" class="fixed inset-0 z-[99999] hidden flex items-center justify-center bg-slate-950/70 backdrop-blur-md p-4 overflow-y-auto" onclick="if(event.target === this) closeQrModal()">
        <div class="bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 max-w-sm w-full p-6 text-center my-auto animate-in fade-in zoom-in-95 duration-200 relative">
            <button type="button" onclick="closeQrModal()" class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs flex items-center justify-center transition-colors cursor-pointer">
                <i class="fas fa-times"></i>
            </button>
            <h4 class="text-base sm:text-lg font-black text-slate-900 dark:text-white font-heading" id="modal-qr-title">Barcode QRIS RT</h4>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-1 font-medium">Pindai dengan aplikasi Mobile Banking atau e-Wallet</p>
            <div class="mt-4 p-3.5 bg-white rounded-xl border-2 border-slate-200 shadow-inner flex items-center justify-center">
                <img id="modal-qr-img" src="" alt="Barcode QRIS" class="max-h-64 object-contain rounded-lg">
            </div>
            <a id="modal-qr-download" href="" target="_blank" download class="mt-4 w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-extrabold rounded-xl flex items-center justify-center gap-2 shadow-sm transition-all cursor-pointer">
                <i class="fas fa-download text-sm"></i> Unduh Barcode
            </a>
        </div>
    </div>


    <!-- ================= SCRIPTS ================= -->
    <script>
        function switchSettingTab(tab) {
            const tabBank = document.getElementById('tab-content-bank');
            const tabWilayah = document.getElementById('tab-content-wilayah');
            const tabProfil = document.getElementById('tab-content-profil');
            const tabSurat = document.getElementById('tab-content-surat');
            const btnBank = document.getElementById('tab-btn-bank');
            const btnWilayah = document.getElementById('tab-btn-wilayah');
            const btnProfil = document.getElementById('tab-btn-profil');
            const btnSurat = document.getElementById('tab-btn-surat');
            const badgeBank = document.getElementById('tab-badge-bank');
            const badgeWilayah = document.getElementById('tab-badge-wilayah');
            const badgeSurat = document.getElementById('tab-badge-surat');

            // Hide all tabs
            tabBank.classList.add('hidden');
            tabWilayah.classList.add('hidden');
            tabProfil.classList.add('hidden');
            if (tabSurat) tabSurat.classList.add('hidden');

            const activeBtnClasses = 'bg-white dark:bg-slate-900 text-[#2a2185] dark:text-indigo-400 shadow-sm';
            const inactiveBtnClasses = 'text-slate-800 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-white';

            const baseClasses = 'flex-1 py-2.5 xs:py-3 px-3 xs:px-4 rounded-xl font-extrabold text-xs sm:text-sm uppercase tracking-wider transition-all flex items-center justify-center gap-2 shrink-0 active:scale-98';

            btnBank.className = `${baseClasses} ${inactiveBtnClasses}`;
            btnWilayah.className = `${baseClasses} ${inactiveBtnClasses}`;
            btnProfil.className = `${baseClasses} ${inactiveBtnClasses}`;
            if (btnSurat) btnSurat.className = `${baseClasses} ${inactiveBtnClasses}`;

            if (badgeBank) badgeBank.className = 'px-2 py-0.5 rounded-full text-xs bg-slate-300/80 dark:bg-slate-700 text-slate-800 dark:text-slate-200 font-mono font-black';
            if (badgeWilayah) badgeWilayah.className = 'px-2 py-0.5 rounded-full text-xs bg-slate-300/80 dark:bg-slate-700 text-slate-800 dark:text-slate-200 font-mono font-black';
            if (badgeSurat) badgeSurat.className = 'px-2 py-0.5 rounded-full text-xs bg-slate-300/80 dark:bg-slate-700 text-slate-800 dark:text-slate-200 font-mono font-black';

            if (tab === 'bank') {
                tabBank.classList.remove('hidden');
                btnBank.className = `${baseClasses} ${activeBtnClasses}`;
                if (badgeBank) badgeBank.className = 'px-2 py-0.5 rounded-full text-xs bg-indigo-100 dark:bg-indigo-950 text-indigo-800 dark:text-indigo-200 font-mono font-black';
            } else if (tab === 'wilayah') {
                tabWilayah.classList.remove('hidden');
                btnWilayah.className = `${baseClasses} ${activeBtnClasses}`;
                if (badgeWilayah) badgeWilayah.className = 'px-2 py-0.5 rounded-full text-xs bg-indigo-100 dark:bg-indigo-950 text-indigo-800 dark:text-indigo-200 font-mono font-black';
            } else if (tab === 'profil') {
                tabProfil.classList.remove('hidden');
                btnProfil.className = `${baseClasses} ${activeBtnClasses}`;
            } else if (tab === 'surat' && tabSurat) {
                tabSurat.classList.remove('hidden');
                btnSurat.className = `${baseClasses} ${activeBtnClasses}`;
                if (badgeSurat) badgeSurat.className = 'px-2 py-0.5 rounded-full text-xs bg-indigo-100 dark:bg-indigo-950 text-indigo-800 dark:text-indigo-200 font-mono font-black';
            }

            // Sync URL parameter silently
            const url = new URL(window.location);
            url.searchParams.set('tab', tab);
            window.history.replaceState({}, '', url);
        }

        // Methods Modals
        function openSuratTemplateModal(tpl = null) {
            const modal = document.getElementById('modal-surat-template');
            const form = document.getElementById('form-surat-template');
            const methodInput = document.getElementById('surat-form-method');
            const titleEl = document.getElementById('modal-surat-title');

            if (tpl) {
                titleEl.textContent = 'Edit Template Surat: ' + tpl.name;
                form.action = '/pengaturan/surat-template/' + tpl.id;
                methodInput.value = 'PUT';
                document.getElementById('tpl-name').value = tpl.name || '';
                document.getElementById('tpl-code').value = tpl.code || '';
                document.getElementById('tpl-title').value = tpl.title || '';
                document.getElementById('tpl-kop').value = tpl.kop_header || '';
                document.getElementById('tpl-opening').value = tpl.opening_text || '';
                document.getElementById('tpl-body').value = tpl.body_text || '';
                document.getElementById('tpl-closing').value = tpl.closing_text || '';
                document.getElementById('tpl-city').value = tpl.city_name || 'Bekasi';
                document.getElementById('tpl-show-pemohon').checked = !!tpl.show_pemohon_ttd;
                document.getElementById('tpl-show-rt').checked = !!tpl.show_rt_ttd;
                document.getElementById('tpl-show-rw').checked = !!tpl.show_rw_ttd;

                const fields = Array.isArray(tpl.visible_fields) ? tpl.visible_fields : [];
                document.querySelectorAll('.tpl-field-checkbox').forEach(cb => {
                    cb.checked = fields.includes(cb.value);
                });
            } else {
                titleEl.textContent = 'Tambah Jenis Surat';
                form.action = "{{ route('pengaturan.surat-template.store') }}";
                methodInput.value = 'POST';
                form.reset();
                document.getElementById('tpl-city').value = 'Bekasi';
                document.getElementById('tpl-show-pemohon').checked = true;
                document.getElementById('tpl-show-rt').checked = true;
                document.getElementById('tpl-show-rw').checked = true;
                document.querySelectorAll('.tpl-field-checkbox').forEach(cb => {
                    cb.checked = cb.value !== 'keperluan';
                });
            }

            modal.classList.remove('hidden');
        }

        function closeSuratTemplateModal() {
            document.getElementById('modal-surat-template').classList.add('hidden');
        }

        function openCreateMethodModal() {
            document.getElementById('modal-create-method').classList.remove('hidden');
        }

        function closeCreateMethodModal() {
            document.getElementById('modal-create-method').classList.add('hidden');
        }

        function openEditMethodModal(btn) {
            const form = document.getElementById('form-edit-method');
            form.action = `/pengaturan/metode/${btn.dataset.id}`;

            document.getElementById('edit-category').value = btn.dataset.category || 'Bank';
            document.getElementById('edit-name').value = btn.dataset.name || '';
            document.getElementById('edit-code').value = btn.dataset.code || '';
            document.getElementById('edit-account_number').value = btn.dataset.account_number || '';
            document.getElementById('edit-account_name').value = btn.dataset.account_name || '';
            document.getElementById('edit-instructions').value = btn.dataset.instructions || '';
            document.getElementById('edit-is_active').checked = btn.dataset.is_active === '1';

            document.getElementById('modal-edit-method').classList.remove('hidden');
        }

        function closeEditMethodModal() {
            document.getElementById('modal-edit-method').classList.add('hidden');
        }

        // QR Preview Modal
        function previewQrModal(imgUrl, title) {
            document.getElementById('modal-qr-img').src = imgUrl;
            document.getElementById('modal-qr-download').href = imgUrl;
            document.getElementById('modal-qr-title').innerText = title;
            document.getElementById('modal-preview-qr').classList.remove('hidden');
        }

        function closeQrModal() {
            document.getElementById('modal-preview-qr').classList.add('hidden');
        }

        // Copy Text Helper
        function copyTextToClipboard(text, label) {
            if (!text || text === '-') return;
            navigator.clipboard.writeText(text).then(() => {
                if (window.Swal) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: `${label || 'Teks'} berhasil disalin!`,
                        showConfirmButton: false,
                        timer: 1800,
                        timerProgressBar: true
                    });
                } else {
                    alert(`${label || 'Teks'} berhasil disalin!`);
                }
            }).catch(() => {
                prompt('Salin teks manual:', text);
            });
        }

        // Check URL Query Param on load
        document.addEventListener('DOMContentLoaded', function() {
            const params = new URLSearchParams(window.location.search);
            const tab = params.get('tab');
            if (tab && ['bank', 'wilayah', 'profil'].includes(tab)) {
                switchSettingTab(tab);
            }
        });

        // Close modals on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeCreateMethodModal();
                closeEditMethodModal();
                closeQrModal();
            }
        });

        // SweetAlert2 Delete Confirmations
        function confirmDeleteRt(id, name) {
            Swal.fire({
                title: 'Hapus RT?',
                text: `Apakah Anda yakin ingin menghapus ${name} beserta blok di dalamnya?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash-alt mr-1"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800 dark:bg-slate-900 dark:text-white'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-delete-rt-' + id).submit();
                }
            });
        }

        function confirmDeleteRw(id, name) {
            Swal.fire({
                title: 'Hapus RW?',
                text: `Apakah Anda yakin ingin menghapus ${name} dari daftar pilihan?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash-alt mr-1"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800 dark:bg-slate-900 dark:text-white'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-delete-rw-' + id).submit();
                }
            });
        }

        function confirmDeleteMethod(id, name, prefix = '') {
            const formId = prefix ? `form-delete-method-${prefix}-${id}` : `form-delete-method-${id}`;
            Swal.fire({
                title: 'Hapus Rekening / Metode?',
                text: `Apakah Anda yakin ingin menghapus "${name}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash-alt mr-1"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800 dark:bg-slate-900 dark:text-white'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById(formId) || document.getElementById(`form-delete-method-${id}`);
                    if (form) form.submit();
                }
            });
        }
    </script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success') || session('error') || $errors->any())
        <script>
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
        </script>
    @endif
    @include('layouts.auto-reload')
</body>
</html>
