<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Portal Warga RT 02 Orchid E</title>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #digital-id-card, #digital-id-card * {
                visibility: visible;
            }
            #digital-id-card {
                position: absolute;
                left: 0;
                top: 0;
                width: 100% !important;
                max-width: 540px !important;
                box-shadow: none !important;
            }
        }
        
        /* ================= ULTRA LUXURY VIP DIGITAL RESIDENT CARD ================= */
        .lux-card {
            background: linear-gradient(135deg, #090b14 0%, #111428 25%, #1a1740 50%, #0d1020 75%, #05070e 100%);
            border: 1.5px solid transparent;
            background-image: 
                linear-gradient(135deg, #090b14 0%, #111428 25%, #1a1740 50%, #0d1020 75%, #05070e 100%), 
                linear-gradient(135deg, #ffd700 0%, #b8860b 20%, #fff6c5 40%, #aa7a1e 65%, #d4af37 85%, #8a6308 100%);
            background-origin: border-box;
            background-clip: padding-box, border-box;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.85), 0 0 35px -5px rgba(212, 175, 55, 0.25);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }

        .lux-card:hover {
            transform: translateY(-4px) scale(1.01);
            box-shadow: 0 30px 60px -10px rgba(0, 0, 0, 0.9), 0 0 45px 0px rgba(212, 175, 55, 0.35);
        }

        .gold-foil-text {
            background: linear-gradient(135deg, #fff3b8 0%, #ffd700 25%, #d4af37 50%, #fff7cc 75%, #aa771c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);
        }

        .silver-foil-text {
            background: linear-gradient(135deg, #ffffff 0%, #e2e8f0 35%, #94a3b8 70%, #f8fafc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }



        .gold-border-glow {
            border: 1px solid rgba(212, 175, 55, 0.45);
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.15);
        }

        .hologram-overlay {
            background: linear-gradient(115deg, transparent 20%, rgba(255, 215, 0, 0.08) 38%, rgba(255, 255, 255, 0.18) 46%, rgba(255, 215, 0, 0.08) 54%, transparent 72%);
            background-size: 200% 200%;
            animation: holoShimmer 8s ease infinite;
        }

        @keyframes holoShimmer {
            0% { background-position: 200% 0%; }
            50% { background-position: 0% 100%; }
            100% { background-position: -200% 0%; }
        }

        .guilloche-pattern {
            background-image: 
                radial-gradient(circle at 85% 15%, rgba(212, 175, 55, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 15% 85%, rgba(99, 102, 241, 0.15) 0%, transparent 40%),
                repeating-linear-gradient(45deg, rgba(255, 255, 255, 0.015) 0px, rgba(255, 255, 255, 0.015) 2px, transparent 2px, transparent 8px);
        }
    </style>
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
            <main class="content-area p-3 sm:p-5 w-full">
                <div class="w-full pb-24 lg:pb-12">
                    

                    <!-- ================= MOBILE APP PROFILE VIEW ================= -->
                    <div id="mobile-profile-home" class="md:hidden space-y-4">
                        @php
                            $nikRaw = $warga?->nik ?? ($user->nik ?? '');
                            $nikMasked = strlen($nikRaw) >= 10 ? substr($nikRaw, 0, 4) . '********' . substr($nikRaw, -4) : ($nikRaw ?: '-');
                            $blokLabel = $kk?->blok ?: ($user->blok ?: '-');
                            $nomorRumahLabel = $kk?->nomor_rumah ?: ($user->nomor_rumah ?: '');
                            $hunianLabel = 'Blok ' . $blokLabel . ($nomorRumahLabel ? ' No. ' . $nomorRumahLabel : '');
                        @endphp

                        <!-- Avatar + Nama + Blok -->
                        <div class="flex flex-col items-center text-center pt-2">
                            <div class="relative mb-3">
                                <button type="button" onclick="openPhotoModal()" class="w-24 h-24 rounded-full p-1 bg-white shadow-lg ring-2 ring-slate-200/80 overflow-hidden block">
                                    @if($warga && $warga->photo)
                                        <img src="{{ asset('storage/' . $warga->photo) }}" alt="{{ $warga->name }}" class="w-full h-full object-cover rounded-full">
                                    @else
                                        <div class="w-full h-full rounded-full bg-gradient-to-br from-[#0c2368] via-[#13389a] to-[#1d54d8] flex items-center justify-center text-white text-3xl">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    @endif
                                </button>
                                <span class="absolute bottom-0.5 right-0.5 w-6 h-6 rounded-full bg-emerald-500 border-2 border-white text-white flex items-center justify-center text-[10px] shadow">
                                    <i class="fas fa-check"></i>
                                </span>
                            </div>

                            <h1 class="text-lg font-extrabold text-slate-900 tracking-tight">
                                {{ $warga->name ?? $user->name }}
                            </h1>
                            <div class="flex items-center justify-center gap-2 mt-1 text-xs text-slate-500 font-medium">
                                <span class="flex items-center gap-1"><i class="fas fa-home text-slate-400"></i> {{ $hunianLabel }}</span>
                                <span>&bull;</span>
                                <span class="px-2 py-0.5 rounded-md bg-blue-50 text-[#1d54d8] font-bold text-[11px]">
                                    {{ $warga?->relation ?? ($user->isAdmin() ? 'Administrator' : 'Kepala Keluarga') }}
                                </span>
                            </div>
                        </div>

                        <!-- 3-Column Summary Card -->
                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm grid grid-cols-3 divide-x divide-slate-100 py-3">
                            <div class="text-center px-2">
                                <i class="fas fa-users text-[#1d54d8] text-xs mb-1 block"></i>
                                <p class="text-xs font-extrabold text-slate-900">{{ count($familyMembers) }} Jiwa</p>
                                <span class="text-[10px] text-slate-400">Anggota KK</span>
                            </div>
                            <div class="text-center px-2">
                                <i class="far fa-check-circle text-emerald-500 text-xs mb-1 block"></i>
                                <p class="text-xs font-extrabold text-slate-900">{{ ($stats['total_iuran_lunas'] ?? 0) > 0 ? 'Lunas' : 'Aktif' }}</p>
                                <span class="text-[10px] text-slate-400">Iuran {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('M') }}</span>
                            </div>
                            <div class="text-center px-2">
                                <i class="far fa-envelope text-amber-500 text-xs mb-1 block"></i>
                                <p class="text-xs font-extrabold text-slate-900">{{ $stats['total_surat'] ?? 0 }} Surat</p>
                                <span class="text-[10px] text-slate-400">Pengajuan</span>
                            </div>
                        </div>

                        <!-- DOKUMEN & TEMPAT TINGGAL -->
                        <div class="space-y-2">
                            <p class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider px-1">Dokumen & Tempat Tinggal</p>

                            <button type="button" onclick="openMobileSection('tab-biodata')" class="w-full bg-white rounded-2xl border border-slate-200/80 shadow-sm px-3.5 py-3 flex items-center justify-between gap-3 text-left active:scale-[0.99] transition-transform">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm shrink-0">
                                        <i class="fas fa-id-card"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate">Kartu Tanda Warga (KTW)</p>
                                        <p class="text-[10.5px] text-slate-400 truncate">NIK: {{ $nikMasked }} &bull; Aktif</p>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-[#1d54d8] shrink-0">Lihat &gt;</span>
                            </button>

                            <button type="button" onclick="openMobileSection('tab-edit', 'edit-group-identitas')" class="w-full bg-white rounded-2xl border border-slate-200/80 shadow-sm px-3.5 py-3 flex items-center justify-between gap-3 text-left active:scale-[0.99] transition-transform">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#1d54d8] flex items-center justify-center text-sm shrink-0">
                                        <i class="fas fa-house-user"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate">Hunian & Alamat Blok</p>
                                        <p class="text-[10.5px] text-slate-400 truncate">{{ $hunianLabel }} &bull; {{ $kk->residence_status ?? 'Tetap' }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-[#1d54d8] shrink-0">Detail &gt;</span>
                            </button>

                            <button type="button" onclick="openMobileSection('tab-keluarga')" class="w-full bg-white rounded-2xl border border-slate-200/80 shadow-sm px-3.5 py-3 flex items-center justify-between gap-3 text-left active:scale-[0.99] transition-transform">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm shrink-0">
                                        <i class="fas fa-people-roof"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate">Daftar Anggota Keluarga</p>
                                        <p class="text-[10.5px] text-slate-400 truncate">{{ count($familyMembers) }} Orang Terdaftar (Kartu Keluarga)</p>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-[#1d54d8] shrink-0">Lihat &gt;</span>
                            </button>

                            <button type="button" onclick="openMobileSection('tab-edit', 'edit-group-kontak')" class="w-full bg-white rounded-2xl border border-slate-200/80 shadow-sm px-3.5 py-3 flex items-center justify-between gap-3 text-left active:scale-[0.99] transition-transform">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm shrink-0">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate">Kontak & Data Pribadi</p>
                                        <p class="text-[10.5px] text-slate-400 truncate">{{ $warga->phone ?? ($user->phone ?? 'Belum diisi') }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-[#1d54d8] shrink-0">Kelola &gt;</span>
                            </button>
                        </div>

                        <!-- PREFERENSI & SISTEM -->
                        <div class="space-y-2">
                            <p class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider px-1">Preferensi & Sistem</p>

                            <button type="button" onclick="openMobileSection('tab-keamanan')" class="w-full bg-white rounded-2xl border border-slate-200/80 shadow-sm px-3.5 py-3 flex items-center justify-between gap-3 text-left active:scale-[0.99] transition-transform">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-sm shrink-0">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate">Ganti PIN & Kata Sandi</p>
                                        <p class="text-[10.5px] text-slate-400 truncate">Pengamanan akun digital warga</p>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-slate-400 shrink-0">&gt;</span>
                            </button>

                            <a href="{{ route('bagan-pengurus') }}" class="w-full bg-white rounded-2xl border border-slate-200/80 shadow-sm px-3.5 py-3 flex items-center justify-between gap-3 text-left active:scale-[0.99] transition-transform">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center text-sm shrink-0">
                                        <i class="fas fa-headset"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate">Kontak Pengurus RT & Satpam</p>
                                        <p class="text-[10.5px] text-slate-400 truncate">Struktur pengurus & layanan darurat</p>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-slate-400 shrink-0">&gt;</span>
                            </a>
                        </div>

                        @if(Auth::user()->isPengurus() || Auth::user()->isAdmin())
                            @php $inWargaMode = session('active_portal_mode', 'pengurus') === 'warga'; @endphp
                            <a href="{{ route('switch-mode', $inWargaMode ? 'pengurus' : 'warga') }}" class="w-full py-3 rounded-2xl {{ $inWargaMode ? 'bg-blue-50 border-blue-200 text-[#1d54d8]' : 'bg-amber-50 border-amber-200 text-amber-800' }} border font-bold text-xs flex items-center justify-center gap-2 transition-all active:scale-95">
                                <i class="fas fa-repeat"></i> {{ $inWargaMode ? 'Beralih ke Mode Pengurus' : 'Beralih ke Mode Warga' }}
                            </a>
                        @endif

                        <!-- Keluar Akun -->
                        <form action="{{ route('logout') }}" method="POST" class="pt-1">
                            @csrf
                            <button type="submit" class="w-full py-3 rounded-2xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-600 font-bold text-xs flex items-center justify-center gap-2 transition-all active:scale-95">
                                <i class="fas fa-sign-out-alt"></i> Keluar Akun
                            </button>
                        </form>
                    </div>

                    <!-- Tombol Kembali (Mobile Detail View) -->
                    <div id="mobile-profile-back" class="hidden md:hidden mb-3">
                        <button type="button" onclick="closeMobileSection()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 shadow-sm">
                            <i class="fas fa-arrow-left text-[#1d54d8]"></i> Kembali ke Profil
                        </button>
                    </div>

                    <!-- ================= HERO PROFILE BANNER (DESKTOP) ================= -->
                    <div class="hidden md:block rounded-xl bg-[#2a2185] p-5 sm:p-7 text-white shadow-lg mb-6">
                        <div class="flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left gap-4 sm:gap-5">
                            
                            <!-- Avatar -->
                            <div class="relative shrink-0">
                                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-white/10 border border-white/20 text-white flex items-center justify-center font-bold text-2xl sm:text-3xl overflow-hidden shadow-sm">
                                    @if($warga && $warga->photo)
                                        <img src="{{ asset('storage/' . $warga->photo) }}" alt="{{ $warga->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-amber-300 font-extrabold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    @endif
                                </div>
                                <button type="button" onclick="openPhotoModal()" class="absolute -bottom-1 -right-1 w-7 h-7 rounded-lg bg-amber-400 text-slate-950 flex items-center justify-center text-xs shadow hover:bg-amber-300 transition-all" title="Ubah Foto">
                                    <i class="fas fa-camera"></i>
                                </button>
                            </div>

                            <!-- Information -->
                            <div class="space-y-2 flex-1 min-w-0">
                                <div class="flex items-center justify-center sm:justify-start gap-2">
                                    <span class="text-[11px] font-bold text-amber-300/90 tracking-wider uppercase flex items-center gap-1.5">
                                        <i class="fas {{ $user->isAdmin() ? 'fa-crown text-amber-400' : ($user->isWarga() ? 'fa-id-badge text-amber-400' : 'fa-user-shield text-cyan-300') }} text-xs"></i> 
                                        {{ $user->isAdmin() ? 'Super Administrator' : ($user->isWarga() ? 'Profil Anggota Warga' : 'Profil ' . ($user->role ?? 'Pengurus')) }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-center sm:justify-start gap-2">
                                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white flex items-center gap-2">
                                        {{ $user->name }}
                                        <i class="fas fa-circle-check text-emerald-400 text-lg" title="Akun Terverifikasi"></i>
                                    </h1>
                                </div>

                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-4 gap-y-1.5 text-xs text-indigo-100/85 font-medium pt-0.5">
                                    <span class="flex items-center gap-1.5">
                                        <i class="fas fa-house-user text-amber-300"></i> No. Rumah: <strong class="text-white">{{ $kk?->house_number ?? ($user->house_number ?? '-') }}</strong>
                                    </span>
                                    <span class="text-indigo-300/50 hidden sm:inline">•</span>
                                    <span class="flex items-center gap-1.5">
                                        <i class="fas fa-map-location-dot text-amber-300"></i> RT 02 / RW 09
                                    </span>
                                    <span class="text-indigo-300/50 hidden sm:inline">•</span>
                                    <span class="flex items-center gap-1.5">
                                        <i class="fas fa-fingerprint text-amber-300"></i> NIK: <strong class="text-white font-mono">{{ $warga?->nik ? substr($warga->nik, 0, 6) . '******' . substr($warga->nik, -4) : 'Terdaftar' }}</strong>
                                    </span>
                                </div>
                            </div>

                            <!-- AI Chat Trigger Button -->
                            <div class="shrink-0 flex items-center justify-center w-full sm:w-auto">
                                <button type="button" onclick="openAiChatModal()" class="w-full sm:w-auto px-4 py-2.5 rounded-2xl bg-gradient-to-r from-violet-600 via-indigo-600 to-cyan-500 hover:from-violet-500 hover:to-cyan-400 text-white text-xs font-black shadow-lg shadow-indigo-500/25 flex items-center justify-center gap-2 active:scale-95 transition-all">
                                    <i class="fas fa-sparkles text-amber-300 animate-pulse"></i>
                                    <span>Chat AI RT</span>
                                </button>
                            </div>

                        </div>
                    </div>


                    <!-- ================= TAB NAVIGATION (DESKTOP) ================= -->
                    <div class="hidden md:flex items-center gap-2 overflow-x-auto pb-2 mb-6 border-b border-slate-200 no-scrollbar">
                        <button type="button" onclick="switchTab('tab-biodata')" id="btn-tab-biodata" class="tab-btn px-4 py-2.5 rounded-xl text-xs sm:text-sm font-black whitespace-nowrap transition-all bg-[#2a2185] text-white shadow-md">
                            <i class="fas fa-user-check mr-1.5"></i> Biodata Lengkap
                        </button>
                        <button type="button" onclick="switchTab('tab-keluarga')" id="btn-tab-keluarga" class="tab-btn px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-all bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">
                            <i class="fas fa-people-roof mr-1.5 text-indigo-600"></i> Keluarga Saya
                        </button>
                        <button type="button" onclick="switchTab('tab-edit')" id="btn-tab-edit" class="tab-btn px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-all bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">
                            <i class="fas fa-user-pen mr-1.5 text-amber-500"></i> Edit Data
                        </button>
                        <button type="button" onclick="switchTab('tab-keamanan')" id="btn-tab-keamanan" class="tab-btn px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-all bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">
                            <i class="fas fa-shield-halved mr-1.5 text-emerald-600"></i> Keamanan Akun
                        </button>
                    </div>

                    <!-- ================= TAB 1: BIODATA LENGKAP & KTW DIGITAL ================= -->
                    <div id="profile-tabs-wrapper" class="hidden md:block">
                    <div id="tab-biodata" class="tab-content">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start w-full">
                            
                            <!-- Left Column: KARTU TANDA WARGA DIGITAL (KTW VIP EDITION) -->
                            <div class="lg:col-span-5 xl:col-span-5 space-y-4">
                                <div id="ktw-section" class="md:bg-white md:rounded-xl md:p-6 md:border md:border-slate-200/80 md:shadow-sm">
                                    <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
                                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800 flex items-center gap-2">
                                            <i class="fas fa-id-card text-[#1d54d8]"></i> Kartu Digital (KTW)
                                        </h3>
                                    </div>

                                    <!-- Ultra-Luxury VIP Digital Card Container -->
                                    <div class="w-full">
                                        <div id="digital-id-card" class="lux-card text-white rounded-2xl p-5 sm:p-6 shadow-2xl relative overflow-hidden select-none">
                                            
                                            <!-- Guilloche Pattern & Holographic Sheen Layer -->
                                            <div class="absolute inset-0 guilloche-pattern opacity-80 pointer-events-none"></div>
                                            <div class="absolute inset-0 hologram-overlay pointer-events-none"></div>

                                            <!-- Giant Golden Seal Watermark -->
                                            <div class="absolute -right-10 -bottom-10 opacity-5 pointer-events-none text-amber-300">
                                                <i class="fas fa-shield-halved text-[220px]"></i>
                                            </div>

                                            <!-- Card Header Section -->
                                            <div class="relative z-10 flex items-start justify-between gap-2 pb-3.5 border-b border-amber-400/20">
                                                <div class="flex items-center gap-2.5">
                                                    <!-- Harvest City Logo Badge with Gold Trim -->
                                                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-white/95 p-1 flex items-center justify-center shrink-0 border-2 border-amber-400/80 shadow-lg shadow-amber-500/20">
                                                        <img src="{{ asset('img/harvest_city.jpg') }}" alt="Harvest City" class="w-full h-full object-contain">
                                                    </div>
                                                    <div>
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                                                            <span class="text-[8.5px] font-black tracking-[1.5px] gold-foil-text uppercase">SMART RESIDENT ID</span>
                                                        </div>
                                                        <h4 class="text-xs sm:text-sm font-black tracking-tight text-white uppercase font-heading mt-0.5">
                                                            KARTU TANDA WARGA
                                                        </h4>
                                                        <p class="text-[9.5px] sm:text-[10px] font-bold text-amber-300/90 tracking-wide">
                                                            RT 02 / RW 09 • CLUSTER ORCHID E
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="text-right flex flex-col items-end gap-1">
                                                    <!-- Contactless Wave Icon -->
                                                    <div class="text-amber-300/80 text-xs transform rotate-90" title="Contactless Resident Access">
                                                        <i class="fas fa-wifi"></i>
                                                    </div>
                                                    <div class="px-2 py-0.5 rounded-full bg-amber-400/15 border border-amber-400/50 shadow-inner flex items-center gap-1">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                                                        <span class="text-[8px] font-black text-amber-300 uppercase tracking-widest">RESMI</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Citizen Profile Details Body (Nama, No Rumah, Alamat) -->
                                            <div class="relative z-10 flex items-center gap-4 my-4">
                                                
                                                <!-- Gold Foil Framed Avatar -->
                                                <div class="w-20 h-24 sm:w-24 sm:h-28 rounded-2xl bg-slate-950/90 border-2 border-amber-400/70 p-1 shadow-xl shadow-amber-500/15 overflow-hidden flex items-center justify-center shrink-0 relative group">
                                                    @if($warga && $warga->photo)
                                                        <img src="{{ asset('storage/' . $warga->photo) }}" alt="{{ $warga->name }}" class="w-full h-full object-cover rounded-xl">
                                                    @else
                                                        <div class="w-full h-full rounded-xl bg-gradient-to-tr from-[#1e1766] to-[#2a2185] flex items-center justify-center">
                                                            <span class="text-2xl sm:text-3xl font-black gold-foil-text">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                                        </div>
                                                    @endif
                                                    <!-- Corner Hologram Sheen -->
                                                    <div class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-amber-400 text-slate-950 text-[6.5px] font-black uppercase">
                                                        VERIFIED
                                                    </div>
                                                </div>

                                                <!-- Detail Fields: Nama, No Rumah, Alamat -->
                                                <div class="flex-1 min-w-0 space-y-2 text-left">
                                                    
                                                    <div>
                                                        <span class="text-[8px] font-bold text-amber-300/70 block uppercase tracking-widest">NAMA WARGA</span>
                                                        <h2 class="text-sm sm:text-base font-black uppercase tracking-wide gold-foil-text leading-tight font-heading truncate">
                                                            {{ $user->name }}
                                                        </h2>
                                                    </div>

                                                    <div>
                                                        <span class="text-[8px] font-bold text-amber-300/70 block uppercase tracking-widest">NO. RUMAH / UNIT</span>
                                                        <span class="text-xs sm:text-sm font-black font-mono tracking-wider text-white block">
                                                            <i class="fas fa-home text-amber-300 text-[10px] mr-1"></i> {{ $kk?->house_number ?? ($user->house_number ?? 'Blok B2 No. 08') }}
                                                        </span>
                                                    </div>

                                                    <div>
                                                        <span class="text-[8px] font-bold text-amber-300/70 block uppercase tracking-widest">ALAMAT DOMISILI</span>
                                                        <span class="text-[10px] sm:text-[11px] font-medium text-slate-200 block leading-tight truncate">
                                                            <i class="fas fa-map-pin text-amber-300 text-[9px] mr-1"></i> {{ $kk?->address ?? 'Cluster Orchid E, RT 02 / RW 09' }}
                                                        </span>
                                                    </div>

                                                </div>
                                            </div>

                                            <!-- Card Security Divider Line -->
                                            <div class="relative z-10 h-px w-full bg-gradient-to-r from-transparent via-amber-400/40 to-transparent my-3"></div>

                                            <!-- Card Footer Section -->
                                            <div class="relative z-10 flex items-center justify-between text-[9px] text-indigo-200">
                                                <div>
                                                    <span class="block text-amber-200 font-bold uppercase tracking-wider text-[8.5px]">
                                                        HARVEST CITY • CLUSTER ORCHID E
                                                    </span>
                                                </div>

                                                <!-- Golden QR Code Box & Serial ID -->
                                                <div class="text-right flex items-center gap-1.5 font-mono">
                                                    <div class="w-7 h-7 rounded-lg bg-white p-0.5 flex items-center justify-center border border-amber-400 shadow-md">
                                                        <i class="fas fa-qrcode text-slate-950 text-base"></i>
                                                    </div>
                                                    <div class="text-left">
                                                        <span class="text-[7px] text-amber-300/70 block uppercase font-bold">DIGITAL ID</span>
                                                        <span class="text-[9px] font-black gold-foil-text">RT02-{{ str_pad($warga?->id ?? $user->id, 4, '0', STR_PAD_LEFT) }}</span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: DETAIL BIODATA LENGKAP -->
                            <div class="lg:col-span-7 xl:col-span-7 space-y-4">
                                <div class="md:bg-white md:rounded-xl md:p-7 md:border md:border-slate-200/80 md:shadow-sm h-full">
                                    <div class="flex items-center justify-between mb-5 pb-3.5 border-b border-slate-100">
                                        <div>
                                            <h3 class="text-base sm:text-lg font-black text-slate-800 flex items-center gap-2">
                                                <i class="fas fa-address-card text-indigo-600"></i> Rincian Data Kependudukan
                                            </h3>
                                            <p class="text-xs text-slate-500 mt-0.5">Informasi kependudukan resmi yang tercatat di database RT 02 Orchid E.</p>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold flex items-center gap-1">
                                                <i class="fas fa-circle-check text-emerald-500 text-xs"></i> Terverifikasi
                                            </span>
                                            <button type="button" onclick="switchTab('tab-edit')" class="px-3 py-1 rounded-full bg-blue-50 hover:bg-blue-100 text-[#1d54d8] border border-blue-200 text-xs font-bold flex items-center gap-1 transition-colors cursor-pointer">
                                                <i class="fas fa-pen text-[10px]"></i> Edit
                                            </button>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs sm:text-sm">
                                        
                                        <div class="p-3.5 rounded-2xl bg-white md:bg-slate-50 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-1">
                                            <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider block">Nomor Induk Kependudukan (NIK)</span>
                                            <div class="flex items-center justify-between">
                                                <span id="nik-display" class="font-mono font-black text-slate-800 text-sm">
                                                    {{ $warga?->nik ? substr($warga->nik, 0, 6) . '******' . substr($warga->nik, -4) : '-' }}
                                                </span>
                                                @if($warga?->nik)
                                                    <button type="button" onclick="toggleNikReveal('{{ $warga->nik }}')" id="btn-nik-toggle" class="text-indigo-600 hover:text-indigo-800 text-xs font-bold">
                                                        <i class="fas fa-eye mr-1"></i> Lihat
                                                    </button>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="p-3.5 rounded-2xl bg-white md:bg-slate-50 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-1">
                                            <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider block">Nama Lengkap (KTP)</span>
                                            <span class="font-black text-slate-800 text-sm block truncate">
                                                {{ $user->name }}
                                            </span>
                                        </div>

                                        <div class="p-3.5 rounded-2xl bg-white md:bg-slate-50 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-1">
                                            <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider block">No. Rumah & Blok</span>
                                            <span class="font-bold text-slate-800 block font-mono">
                                                <i class="fas fa-home text-indigo-600 mr-1"></i> {{ $kk?->house_number ?? ($user->house_number ?? '-') }}
                                            </span>
                                        </div>

                                        <div class="p-3.5 rounded-2xl bg-white md:bg-slate-50 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-1">
                                            <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider block">Tempat, Tgl Lahir & Usia</span>
                                            <span class="font-bold text-slate-800 block">
                                                @if($warga?->birthplace || $warga?->birthdate)
                                                    {{ $warga?->birthplace ? $warga->birthplace . ', ' : '' }}{{ $warga?->birthdate ? \Carbon\Carbon::parse($warga->birthdate)->isoFormat('D MMMM Y') : '' }}
                                                    @if($warga?->birthdate)
                                                        <span class="text-xs text-indigo-600 font-semibold">({{ \Carbon\Carbon::parse($warga->birthdate)->age }} Tahun)</span>
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </span>
                                        </div>

                                        <div class="p-3.5 rounded-2xl bg-white md:bg-slate-50 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-1">
                                            <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider block">Jenis Kelamin</span>
                                            <span class="font-bold text-slate-800 block">
                                                <i class="fas {{ ($warga?->gender == 'Laki-laki' || $warga?->gender == 'L') ? 'fa-mars text-blue-500' : 'fa-venus text-pink-500' }} mr-1"></i>
                                                {{ ($warga?->gender == 'L' || $warga?->gender == 'Laki-laki') ? 'Laki-laki' : (($warga?->gender == 'P' || $warga?->gender == 'Perempuan') ? 'Perempuan' : ($warga?->gender ?? 'Belum Diatur')) }}
                                            </span>
                                        </div>

                                        <div class="p-3.5 rounded-2xl bg-white md:bg-slate-50 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-1">
                                            <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider block">Agama</span>
                                            <span class="font-bold text-slate-800 block">
                                                {{ $warga?->religion ?? 'Islam' }}
                                            </span>
                                        </div>

                                        <div class="p-3.5 rounded-2xl bg-white md:bg-slate-50 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-1">
                                            <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider block">Pekerjaan</span>
                                            <span class="font-bold text-slate-800 block truncate">
                                                <i class="fas fa-briefcase text-slate-400 mr-1"></i> {{ $warga?->job ?? 'Karyawan Swasta' }}
                                            </span>
                                        </div>

                                        <div class="p-3.5 rounded-2xl bg-white md:bg-slate-50 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-1">
                                            <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider block">Hubungan Keluarga</span>
                                            <span class="font-bold text-indigo-600 block">
                                                {{ $warga?->relation ?? ($warga?->is_head_of_family ? 'Kepala Keluarga' : 'Anggota Keluarga') }}
                                            </span>
                                        </div>

                                        <div class="p-3.5 rounded-2xl bg-white md:bg-slate-50 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-1">
                                            <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider block">Status Tempat Tinggal</span>
                                            <span class="font-bold text-emerald-600 block">
                                                <i class="fas fa-shield text-emerald-500 mr-1"></i> {{ $kk?->residence_status ?? 'Warga Tetap' }}
                                            </span>
                                        </div>

                                        <div class="p-3.5 rounded-2xl bg-white md:bg-slate-50 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-1 sm:col-span-2">
                                            <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider block">Alamat Domisili Lengkap</span>
                                            <span class="font-bold text-slate-800 block leading-relaxed">
                                                {{ $kk?->address ?? 'Cluster Orchid E' }}, {{ $kk?->house_number ?? ($user->house_number ?? 'Blok B2 No. 08') }}, RT 02 / RW 09, Harvest City.
                                            </span>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ================= TAB 2: ANGGOTA KELUARGA ================= -->
                    <div id="tab-keluarga" class="tab-content space-y-6 hidden">
                        <div class="md:bg-white md:rounded-xl md:p-7 md:border md:border-slate-200/80 md:shadow-sm w-full">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-200/70">
                                <div>
                                    <h3 class="text-sm sm:text-lg font-extrabold text-slate-900 flex items-center gap-2">
                                        <i class="fas fa-people-roof text-[#1d54d8]"></i> Anggota Keluarga Saya
                                    </h3>
                                    <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Unit rumah <strong class="text-slate-800">{{ $kk?->house_number ?? ($user->house_number ?? '-') }}</strong></p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="px-2.5 py-1 rounded-xl bg-blue-50 border border-blue-100 text-[#1d54d8] text-xs font-bold">
                                        {{ $familyMembers->count() }} Jiwa
                                    </span>
                                    <button type="button" onclick="openAddMemberModal()" class="px-3.5 py-2 rounded-xl bg-[#1d54d8] hover:bg-[#13389a] text-white text-xs font-bold shadow-sm transition-all flex items-center gap-1.5 active:scale-95">
                                        <i class="fas fa-plus"></i> Tambah Anggota
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                                @forelse($familyMembers as $m)
                                    @if($m)
                                    <div class="p-3.5 sm:p-4 rounded-2xl bg-white border {{ ($m->id ?? 0) === ($warga?->id ?? 0) ? 'border-[#1d54d8]/50 ring-1 ring-[#1d54d8]/20' : 'border-slate-200/80' }} shadow-sm flex items-center gap-3.5 transition-all">
                                        <div class="w-12 h-12 rounded-full {{ ($m->is_head_of_family ?? false) ? 'bg-gradient-to-br from-[#0c2368] to-[#1d54d8] text-white' : 'bg-blue-50 text-[#1d54d8]' }} flex items-center justify-center font-bold text-base shrink-0 shadow-sm overflow-hidden">
                                            @if($m->photo)
                                                <img src="{{ asset('storage/' . $m->photo) }}" alt="{{ $m->name }}" class="w-full h-full object-cover">
                                            @else
                                                {{ strtoupper(substr($m->name ?? 'W', 0, 1)) }}
                                            @endif
                                        </div>

                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between gap-2">
                                                <h4 class="text-sm font-bold text-slate-900 truncate">
                                                    {{ $m->name ?? '-' }}
                                                </h4>
                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    @if(($m->id ?? 0) === ($warga?->id ?? 0))
                                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[#1d54d8]">
                                                            Anda
                                                        </span>
                                                    @elseif(!($m->is_head_of_family ?? false))
                                                        <form id="form-delete-member-{{ $m->id }}" action="{{ route('portal-warga.anggota.destroy', $m->id) }}" method="POST" class="inline m-0">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" onclick="confirmDeleteAnggota({{ $m->id }}, '{{ addslashes($m->name) }}')" class="w-7 h-7 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center text-xs transition-colors cursor-pointer" title="Hapus Anggota Keluarga">
                                                                <i class="fas fa-trash-can"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex flex-wrap items-center gap-1.5 my-1">
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold {{ ($m->is_head_of_family ?? false) ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-[#1d54d8]' }}">
                                                    {{ $m->relation ?? (($m->is_head_of_family ?? false) ? 'Kepala Keluarga' : 'Anggota') }}
                                                </span>
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-100 text-slate-600">
                                                    {{ (($m->gender ?? '') == 'L' || ($m->gender ?? '') == 'Laki-laki') ? 'Laki-laki' : ((($m->gender ?? '') == 'P' || ($m->gender ?? '') == 'Perempuan') ? 'Perempuan' : ($m->gender ?? '-')) }}
                                                </span>
                                                @if(!empty($m->birthdate))
                                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-100 text-slate-600">
                                                        {{ \Carbon\Carbon::parse($m->birthdate)->age }} Thn
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="text-[11px] text-slate-400 font-mono">
                                                NIK: {{ !empty($m->nik) ? substr($m->nik, 0, 6) . '******' . substr($m->nik, -4) : '-' }}
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                @empty
                                    <div class="col-span-full p-8 text-center bg-white rounded-2xl border border-slate-200/80 text-slate-400 text-xs">
                                        Belum ada data anggota keluarga lain yang terdaftar.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- ================= TAB 3: EDIT DATA PROFIL ================= -->
                    <div id="tab-edit" class="tab-content space-y-6 hidden">
                        <div class="md:bg-white md:rounded-xl md:p-7 lg:p-8 md:border md:border-slate-200/80 md:shadow-sm w-full">
                            
                            <!-- Header Form -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-100">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2.5 py-0.5 rounded-full text-[9.5px] font-black bg-amber-100 text-amber-900 border border-amber-300 uppercase tracking-wider flex items-center gap-1">
                                            <i class="fas fa-user-gear text-amber-600"></i> Portal Mandiri
                                        </span>
                                        <span class="text-xs text-slate-400 font-bold">• Sinkronisasi Data RT</span>
                                    </div>
                                    <h3 class="text-base sm:text-xl font-black text-slate-900 flex items-center gap-2">
                                        <i class="fas fa-user-pen text-amber-500"></i> Edit Data Profil Warga
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-0.5">Perbarui nomor rumah/blok, tempat tanggal lahir, kontak, dan biodata Anda secara mandiri.</p>
                                </div>
                            </div>

                            <form action="{{ route('portal-warga.profil.update') }}" method="POST" class="space-y-6">
                                @csrf

                                <!-- Group 1: Informasi Identitas & Tempat Tinggal -->
                                <div id="edit-group-identitas" class="bg-white md:bg-slate-50/60 rounded-2xl p-4 sm:p-5 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-4">
                                    <div class="flex items-center gap-2 text-xs font-black text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-200/60">
                                        <i class="fas fa-id-card text-indigo-600"></i> Identitas & Tempat Tinggal
                                    </div>
                                    
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                        <!-- Nama Lengkap -->
                                        <div class="space-y-1.5 sm:col-span-2 lg:col-span-1">
                                            <label class="text-xs font-bold text-slate-700 flex items-center justify-between">
                                                <span>Nama Lengkap (KTP) <span class="text-rose-500">*</span></span>
                                            </label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                                                    <i class="fas fa-user text-indigo-500"></i>
                                                </div>
                                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required placeholder="Nama lengkap..." class="w-full pl-10 pr-4 py-2.5 sm:py-3 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs sm:text-sm font-semibold text-slate-800 bg-white transition-all">
                                            </div>
                                        </div>

                                        <!-- Blok & Nomor Rumah (Dropdown) -->
                                        <div class="grid grid-cols-2 gap-2.5">
                                            <div class="space-y-1.5">
                                                <label class="text-xs font-bold text-slate-700 block">Blok <span class="text-rose-500">*</span></label>
                                                @php $curBlok = old('blok', $kk?->blok ?? $user->blok); @endphp
                                                <select name="blok" class="w-full px-3 py-2.5 sm:py-3 rounded-xl border border-slate-300 focus:border-[#1d54d8] focus:ring-2 focus:ring-[#1d54d8]/20 text-xs sm:text-sm font-semibold text-slate-800 bg-white transition-all">
                                                    <option value="">-- Pilih Blok --</option>
                                                    @foreach($masterBloks ?? [] as $mb)
                                                        <option value="{{ $mb->nama_blok }}" {{ strcasecmp((string)$curBlok, (string)$mb->nama_blok) === 0 ? 'selected' : '' }}>
                                                            {{ $mb->nama_blok }} ({{ $mb->masterRt?->nama_rt ?? 'RT' }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="space-y-1.5">
                                                <label class="text-xs font-bold text-slate-700 block">No. Rumah</label>
                                                @php $curNomor = old('nomor_rumah', $kk?->nomor_rumah ?? $user->nomor_rumah); @endphp
                                                <select name="nomor_rumah" class="w-full px-3 py-2.5 sm:py-3 rounded-xl border border-slate-300 focus:border-[#1d54d8] focus:ring-2 focus:ring-[#1d54d8]/20 text-xs sm:text-sm font-semibold text-slate-800 bg-white transition-all">
                                                    <option value="">-- Pilih No --</option>
                                                    @for($n = 1; $n <= 30; $n++)
                                                        @php $nStr = str_pad($n, 2, '0', STR_PAD_LEFT); @endphp
                                                        <option value="{{ $nStr }}" {{ ((string)$curNomor === $nStr || (string)$curNomor === (string)$n) ? 'selected' : '' }}>No. {{ $nStr }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Jenis Kelamin -->
                                        <div class="space-y-1.5">
                                            <label class="text-xs font-bold text-slate-700 block">Jenis Kelamin</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                                                    <i class="fas fa-venus-mars text-blue-500"></i>
                                                </div>
                                                <select name="gender" class="w-full pl-10 pr-4 py-2.5 sm:py-3 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs sm:text-sm font-semibold text-slate-800 bg-white transition-all">
                                                    <option value="Laki-laki" {{ (old('gender', $warga?->gender) == 'Laki-laki' || old('gender', $warga?->gender) == 'L') ? 'selected' : '' }}>Laki-laki</option>
                                                    <option value="Perempuan" {{ (old('gender', $warga?->gender) == 'Perempuan' || old('gender', $warga?->gender) == 'P') ? 'selected' : '' }}>Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Group 2: Kelahiran, Profesi & Agama -->
                                <div class="bg-white md:bg-slate-50/60 rounded-2xl p-4 sm:p-5 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-4">
                                    <div class="flex items-center gap-2 text-xs font-black text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-200/60">
                                        <i class="fas fa-cake-candles text-cyan-600"></i> Kelahiran & Biodata Tambahan
                                    </div>
                                    
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                        <!-- Tempat Lahir -->
                                        <div class="space-y-1.5">
                                            <label class="text-xs font-bold text-slate-700 block">Tempat Lahir</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                                                    <i class="fas fa-city text-cyan-500"></i>
                                                </div>
                                                <input type="text" name="birthplace" value="{{ old('birthplace', $warga?->birthplace) }}" placeholder="Contoh: Jakarta" class="w-full pl-10 pr-4 py-2.5 sm:py-3 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs sm:text-sm font-semibold text-slate-800 bg-white transition-all">
                                            </div>
                                        </div>

                                        <!-- Tanggal Lahir -->
                                        <div class="space-y-1.5">
                                            <label class="text-xs font-bold text-slate-700 block">Tanggal Lahir</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                                                    <i class="fas fa-calendar-alt text-rose-500"></i>
                                                </div>
                                                <input type="date" name="birthdate" value="{{ old('birthdate', $warga?->birthdate ? \Carbon\Carbon::parse($warga->birthdate)->format('Y-m-d') : '') }}" class="w-full pl-10 pr-4 py-2.5 sm:py-3 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs sm:text-sm font-semibold text-slate-800 bg-white transition-all">
                                            </div>
                                        </div>

                                        <!-- Agama -->
                                        <div class="space-y-1.5">
                                            <label class="text-xs font-bold text-slate-700 block">Agama</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                                                    <i class="fas fa-person-praying text-purple-500"></i>
                                                </div>
                                                <select name="religion" class="w-full pl-10 pr-4 py-2.5 sm:py-3 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs sm:text-sm font-semibold text-slate-800 bg-white transition-all">
                                                    @foreach(['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $rel)
                                                        <option value="{{ $rel }}" {{ (old('religion', $warga?->religion) == $rel) ? 'selected' : '' }}>{{ $rel }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Pekerjaan -->
                                        <div class="space-y-1.5">
                                            <label class="text-xs font-bold text-slate-700 block">Pekerjaan / Profesi</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                                                    <i class="fas fa-briefcase text-slate-500"></i>
                                                </div>
                                                <input type="text" name="job" value="{{ old('job', $warga?->job) }}" placeholder="Contoh: Karyawan Swasta" class="w-full pl-10 pr-4 py-2.5 sm:py-3 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs sm:text-sm font-semibold text-slate-800 bg-white transition-all">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Group 3: Kontak & Komunikasi -->
                                <div id="edit-group-kontak" class="bg-white md:bg-slate-50/60 rounded-2xl p-4 sm:p-5 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-4">
                                    <div class="flex items-center gap-2 text-xs font-black text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-200/60">
                                        <i class="fas fa-phone-volume text-emerald-600"></i> Kontak Notifikasi & WhatsApp
                                    </div>
                                    
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <!-- Nomor WhatsApp / Telepon -->
                                        <div class="space-y-1.5">
                                            <label class="text-xs font-bold text-slate-700 flex items-center justify-between">
                                                <span>Nomor WhatsApp / HP</span>
                                                <span class="text-[10px] text-emerald-600 font-bold">Untuk Notifikasi RT</span>
                                            </label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                                                    <i class="fab fa-whatsapp text-emerald-500 text-sm"></i>
                                                </div>
                                                <input type="text" name="phone" value="{{ old('phone', $user->phone ?? $warga?->phone) }}" placeholder="0812xxxxxxxx" class="w-full pl-10 pr-4 py-2.5 sm:py-3 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs sm:text-sm font-semibold text-slate-800 bg-white transition-all">
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="space-y-1.5">
                                            <label class="text-xs font-bold text-slate-700 block">Alamat Email</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                                                    <i class="fas fa-envelope text-indigo-500"></i>
                                                </div>
                                                <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="email@domain.com" class="w-full pl-10 pr-4 py-2.5 sm:py-3 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs sm:text-sm font-semibold text-slate-800 bg-white transition-all">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons (Mobile & Desktop Friendly) -->
                                <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3">
                                    <button type="reset" class="px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-bold transition-all text-center">
                                        <i class="fas fa-rotate-left mr-1"></i> Reset Form
                                    </button>
                                    <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#2a2185] to-indigo-900 hover:from-indigo-900 hover:to-[#2a2185] text-white text-xs sm:text-sm font-bold shadow-lg shadow-[#2a2185]/20 transition-all flex items-center justify-center gap-2 active:scale-95">
                                        <i class="fas fa-floppy-disk"></i> Simpan Perubahan Profil
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- ================= TAB 4: KEAMANAN & GANTI PASSWORD ================= -->
                    <div id="tab-keamanan" class="tab-content space-y-6 hidden">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start w-full">
                            
                            <!-- Left: Password Form (7 cols on Desktop) -->
                            <div class="lg:col-span-7 bg-white rounded-xl p-5 sm:p-7 border border-slate-200/80 shadow-sm">
                                <div class="mb-5 pb-3.5 border-b border-slate-100 flex items-start justify-between gap-3">
                                    <div>
                                        <h3 class="text-base sm:text-lg font-black text-slate-800 flex items-center gap-2">
                                            <i class="fas fa-lock {{ ($isPasswordLocked ?? false) ? 'text-amber-600' : 'text-emerald-600' }}"></i> Ganti Kata Sandi Akun
                                        </h3>
                                        <p class="text-xs text-slate-500 mt-0.5">Gunakan kombinasi kata sandi yang kuat (minimal 8 karakter) demi keamanan akun portal warga Anda.</p>
                                    </div>
                                    @if($isPasswordLocked ?? false)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-indigo-100 text-indigo-700 shrink-0">
                                            Sudah Diganti
                                        </span>
                                    @endif
                                </div>

                                @if($isPasswordLocked ?? false)
                                    <div class="p-4 sm:p-5 rounded-xl bg-amber-50 border border-amber-200 space-y-2.5">
                                        <div class="flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-lg bg-amber-500 text-white flex items-center justify-center text-sm shrink-0">
                                                <i class="fas fa-user-shield"></i>
                                            </div>
                                            <div class="space-y-1">
                                                <h4 class="text-sm font-black text-amber-900">Perubahan Kata Sandi Terkunci</h4>
                                                <p class="text-xs text-amber-800 leading-relaxed">
                                                    Kata sandi akun unit Anda sudah pernah diganti sebelumnya dan statusnya tercatat <strong>Sudah Diganti</strong> di sistem pengurus.
                                                </p>
                                                <p class="text-xs text-amber-800 leading-relaxed">
                                                    Untuk keamanan, warga tidak dapat mengganti kata sandi lagi secara mandiri. Jika perlu mengganti atau mereset kata sandi, silakan <strong>minta persetujuan atau hubungi langsung Pengurus RT</strong>.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="mb-4 p-3 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-800 flex items-start gap-2">
                                        <i class="fas fa-info-circle text-blue-600 mt-0.5 shrink-0"></i>
                                        <span><strong>Perhatian:</strong> Penggantian kata sandi mandiri hanya dapat dilakukan <strong>1 kali</strong>. Perubahan berikutnya wajib melalui persetujuan Pengurus RT.</span>
                                    </div>

                                    <form action="{{ route('portal-warga.profil.password') }}" method="POST" class="space-y-4">
                                        @csrf

                                        <!-- Password Saat Ini -->
                                        <div class="space-y-1">
                                            <label class="text-xs font-bold text-slate-700 block">Kata Sandi Saat Ini <span class="text-rose-500">*</span></label>
                                            <div class="relative">
                                                <input type="password" id="input-curr-pw" name="current_password" required class="w-full px-4 py-2.5 pr-10 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs sm:text-sm font-semibold text-slate-800 transition-all">
                                                <button type="button" onclick="togglePassword('input-curr-pw', this)" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 text-xs">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Password Baru -->
                                        <div class="space-y-1">
                                            <label class="text-xs font-bold text-slate-700 block">Kata Sandi Baru <span class="text-rose-500">*</span></label>
                                            <div class="relative">
                                                <input type="password" id="input-new-pw" name="password" required minlength="8" class="w-full px-4 py-2.5 pr-10 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs sm:text-sm font-semibold text-slate-800 transition-all">
                                                <button type="button" onclick="togglePassword('input-new-pw', this)" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 text-xs">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <span class="text-[10px] text-slate-400 block">Minimal 8 karakter kombinasi huruf & angka.</span>
                                        </div>

                                        <!-- Konfirmasi Password Baru -->
                                        <div class="space-y-1">
                                            <label class="text-xs font-bold text-slate-700 block">Ulangi Kata Sandi Baru <span class="text-rose-500">*</span></label>
                                            <div class="relative">
                                                <input type="password" id="input-conf-pw" name="password_confirmation" required minlength="8" class="w-full px-4 py-2.5 pr-10 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs sm:text-sm font-semibold text-slate-800 transition-all">
                                                <button type="button" onclick="togglePassword('input-conf-pw', this)" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 text-xs">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold shadow-lg shadow-emerald-600/20 transition-all flex items-center gap-2">
                                                <i class="fas fa-shield-check"></i> Perbarui Kata Sandi
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>

                            <!-- Right: Security Audit & Tips (5 cols on Desktop) -->
                            <div class="lg:col-span-5 space-y-4">
                                <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-sm space-y-3">
                                    <div class="flex items-center gap-2 text-indigo-700 font-black text-sm">
                                        <i class="fas fa-shield-halved text-base"></i> Status Keamanan Akun
                                    </div>
                                    <div class="p-3.5 rounded-2xl bg-white md:bg-slate-50 border border-slate-200/80 md:border-slate-100 shadow-sm md:shadow-none space-y-1 text-xs">
                                        <span class="font-bold text-slate-700 block">Aktivitas Sesi Terakhir:</span>
                                        <p class="text-slate-600 leading-relaxed">
                                            Login pada <strong class="text-slate-900">{{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->isoFormat('D MMMM Y, HH:mm') : date('d M Y, H:i') }} WIB</strong> melalui IP <strong class="font-mono text-slate-900">{{ $user->last_login_ip ?? '127.0.0.1' }}</strong>.
                                        </p>
                                    </div>
                                    <div class="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200/60 text-amber-900 text-xs space-y-1">
                                        <span class="font-bold flex items-center gap-1.5 text-amber-800">
                                            <i class="fas fa-lightbulb text-amber-600"></i> Tips Keamanan
                                        </span>
                                        <p class="text-[11px] text-amber-800/90 leading-relaxed">
                                            Jangan membagikan kata sandi akun Anda kepada siapapun. Pengurus RT tidak pernah meminta kata sandi Anda.
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- ================= MODAL UPLOAD FOTO PROFIL ================= -->
    <div id="photo-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 animate-scale-up">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-black text-slate-800 flex items-center gap-2">
                    <i class="fas fa-camera text-amber-500"></i> Ubah Foto Profil
                </h3>
                <button type="button" onclick="closePhotoModal()" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('portal-warga.profil.photo') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <div class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-slate-300 rounded-2xl bg-slate-50 hover:bg-slate-100/80 transition-all cursor-pointer relative" onclick="document.getElementById('file-photo-input').click()">
                    <div id="photo-preview-box" class="w-24 h-24 rounded-2xl bg-white shadow-md flex items-center justify-center overflow-hidden mb-3 border border-slate-200">
                        @if($warga && $warga->photo)
                            <img src="{{ asset('storage/' . $warga->photo) }}" id="preview-img" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-cloud-arrow-up text-3xl text-indigo-400" id="preview-icon"></i>
                            <img src="" id="preview-img" class="w-full h-full object-cover hidden">
                        @endif
                    </div>
                    <span class="text-xs font-bold text-slate-700">Klik untuk memilih file foto</span>
                    <span class="text-[10px] text-slate-400 mt-0.5">Maksimal 2 MB (JPG, PNG, WEBP)</span>
                    <input type="file" id="file-photo-input" name="photo" accept="image/*" class="hidden" onchange="previewSelectedPhoto(this)" required>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closePhotoModal()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#2a2185] hover:bg-indigo-900 text-white text-xs font-bold shadow-md shadow-[#2a2185]/20">
                        Unggah & Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL TAMBAH ANGGOTA KELUARGA ================= -->
    <div id="add-member-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        <div class="bg-white rounded-xl max-w-lg w-full p-5 sm:p-7 shadow-2xl border border-slate-100 space-y-4 my-8 animate-scale-up">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base sm:text-lg font-black text-slate-800 flex items-center gap-2">
                    <i class="fas fa-user-plus text-[#2a2185]"></i> Tambah Anggota Keluarga
                </h3>
                <button type="button" onclick="closeAddMemberModal()" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times text-base"></i>
                </button>
            </div>

            <form action="{{ route('portal-warga.anggota.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    
                    <!-- Hubungan Keluarga -->
                    <div class="space-y-1 sm:col-span-2">
                        <label class="text-xs font-bold text-slate-700 block">Hubungan Keluarga <span class="text-rose-500">*</span></label>
                        <select name="relation" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs font-semibold text-slate-800 transition-all">
                            <option value="">-- Pilih Hubungan --</option>
                            <option value="Istri">Istri</option>
                            <option value="Suami">Suami</option>
                            <option value="Anak">Anak</option>
                            <option value="Orang Tua">Orang Tua</option>
                            <option value="Mertua">Mertua</option>
                            <option value="Menantu">Menantu</option>
                            <option value="Cucu">Cucu</option>
                            <option value="Famili Lain">Famili Lain</option>
                        </select>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="space-y-1 sm:col-span-2">
                        <label class="text-xs font-bold text-slate-700 block">Nama Lengkap Sesuai KTP <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" required placeholder="Nama lengkap..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs font-semibold text-slate-800 transition-all">
                    </div>

                    <!-- NIK -->
                    <div class="space-y-1 sm:col-span-2">
                        <label class="text-xs font-bold text-slate-700 block">Nomor Induk Kependudukan (NIK) <span class="text-rose-500">*</span></label>
                        <input type="text" name="nik" required maxlength="16" minlength="16" placeholder="16 digit NIK..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs font-mono font-semibold text-slate-800 transition-all">
                        <span class="text-[10px] text-slate-400 block">Pastikan tepat 16 digit angka.</span>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Jenis Kelamin <span class="text-rose-500">*</span></label>
                        <select name="gender" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs font-semibold text-slate-800 transition-all">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <!-- Tempat Lahir -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Tempat Lahir</label>
                        <input type="text" name="birthplace" placeholder="Kota kelahiran..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs font-semibold text-slate-800 transition-all">
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Tanggal Lahir</label>
                        <input type="date" name="birthdate" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs font-semibold text-slate-800 transition-all">
                    </div>

                    <!-- Agama -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Agama</label>
                        <select name="religion" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs font-semibold text-slate-800 transition-all">
                            @foreach(['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $rel)
                                <option value="{{ $rel }}">{{ $rel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pekerjaan -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Pekerjaan</label>
                        <input type="text" name="job" placeholder="Contoh: Pelajar / Swasta" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs font-semibold text-slate-800 transition-all">
                    </div>

                    <!-- Nomor WhatsApp / HP -->
                    <div class="space-y-1 sm:col-span-2">
                        <label class="text-xs font-bold text-slate-700 block">Nomor WhatsApp / HP (Opsional)</label>
                        <input type="text" name="phone" placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs font-semibold text-slate-800 transition-all">
                    </div>

                    <!-- Foto Anggota (Opsional) -->
                    <div class="space-y-1 sm:col-span-2">
                        <label class="text-xs font-bold text-slate-700 block">Foto Anggota (Opsional)</label>
                        <input type="file" name="photo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    </div>

                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeAddMemberModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#2a2185] hover:bg-indigo-900 text-white text-xs font-bold shadow-md shadow-[#2a2185]/20 transition-all flex items-center gap-1.5">
                        <i class="fas fa-user-plus"></i> Simpan Anggota
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= AI CHAT ASSISTANT MODAL (MOBILE UI) ================= -->
    <div id="ai-chat-modal" class="fixed inset-0 z-[99998] hidden flex items-center justify-center p-3 sm:p-4 bg-slate-950/60 backdrop-blur-md transition-all">
        <div class="relative w-full max-w-[420px] bg-white rounded-2xl shadow-2xl border border-slate-200/80 overflow-hidden flex flex-col h-[580px] max-h-[90vh] animate-scale-up">
            
            <!-- Modal Header -->
            <div class="p-4 sm:p-4.5 bg-gradient-to-r from-[#1e1754] via-[#2a2185] to-indigo-900 text-white flex items-center justify-between shadow-md shrink-0">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-violet-400 via-indigo-300 to-cyan-300 flex items-center justify-center text-slate-950 font-black shadow-md">
                            <i class="fas fa-robot text-base"></i>
                        </div>
                        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-400 border-2 border-[#1e1754]"></span>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <h3 class="text-sm font-black tracking-tight text-white">Asisten AI Warga</h3>
                            <span class="px-1.5 py-0.2 rounded text-[9px] font-extrabold bg-emerald-400/20 text-emerald-300 border border-emerald-400/30">ONLINE</span>
                        </div>
                        <p class="text-[11px] text-indigo-200 font-medium">Layanan Bantuan Pintar RT 02</p>
                    </div>
                </div>
                <button type="button" onclick="closeAiChatModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Message Feed -->
            <div id="ai-chat-feed" class="flex-1 p-4 overflow-y-auto space-y-3.5 bg-slate-50 text-xs">
                
                <!-- AI Welcome Message -->
                <div class="flex items-start gap-2.5">
                    <div class="w-7 h-7 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-[11px] shrink-0 mt-0.5 shadow-sm">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="bg-white p-3 rounded-2xl rounded-tl-none border border-slate-200/80 shadow-sm text-slate-700 leading-relaxed max-w-[85%]">
                        <p class="font-semibold text-slate-900 mb-1">Halo Pak/Bu {{ $user->name }}! 👋</p>
                        <p>Saya asisten pintar RT 02. Ada yang bisa saya bantu terkait info tagihan, lapor pengaduan, jadwal ronda, atau surat pengantar?</p>
                    </div>
                </div>

                <!-- Quick Prompts -->
                <div class="pt-1">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Pertanyaan Cepat:</p>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" onclick="sendQuickPrompt('Bagaimana cara bayar iuran RT?')" class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 border border-slate-200 text-[11px] font-semibold text-slate-600 shadow-2xs transition-all">
                            💳 Cara Bayar Iuran
                        </button>
                        <button type="button" onclick="sendQuickPrompt('Bagaimana cara membuat surat pengantar?')" class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 border border-slate-200 text-[11px] font-semibold text-slate-600 shadow-2xs transition-all">
                            📄 Buat Surat Pengantar
                        </button>
                        <button type="button" onclick="sendQuickPrompt('Siapa saja pengurus RT saat ini?')" class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 border border-slate-200 text-[11px] font-semibold text-slate-600 shadow-2xs transition-all">
                            👥 Info Pengurus RT
                        </button>
                    </div>
                </div>

            </div>

            <!-- Chat Input Bar -->
            <div class="p-3 bg-white border-t border-slate-100 shrink-0">
                <form id="ai-chat-form" onsubmit="handleAiChatSubmit(event)" class="flex items-center gap-2">
                    <input type="text" id="ai-user-input" placeholder="Ketik pertanyaan seputar RT..." autocomplete="off" class="flex-1 px-3.5 py-2.5 rounded-2xl bg-slate-100 border border-slate-200 focus:bg-white focus:border-[#2a2185] focus:ring-2 focus:ring-[#2a2185]/20 text-xs font-semibold text-slate-800 transition-all outline-none">
                    <button type="submit" class="w-10 h-10 rounded-2xl bg-gradient-to-r from-[#2a2185] to-indigo-700 text-white flex items-center justify-center text-xs shadow-md hover:opacity-90 active:scale-95 transition-all shrink-0">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>

        </div>
    </div>

    <!-- Mobile Floating Navigation Dock -->
    @include('layouts.bottom-nav')

    <!-- Scripts -->
    <script>
        function openMobileSection(tabId, focusGroupId = null) {
            document.getElementById('mobile-profile-home')?.classList.add('hidden');
            document.getElementById('mobile-profile-back')?.classList.remove('hidden');
            document.getElementById('profile-tabs-wrapper')?.classList.remove('hidden');
            switchTab(tabId);
            if (focusGroupId) {
                const targetEl = document.getElementById(focusGroupId);
                if (targetEl) {
                    setTimeout(() => targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' }), 80);
                    return;
                }
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function closeMobileSection() {
            document.getElementById('mobile-profile-back')?.classList.add('hidden');
            document.getElementById('profile-tabs-wrapper')?.classList.add('hidden');
            document.getElementById('mobile-profile-home')?.classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function switchTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-[#2a2185]', 'text-white', 'shadow-md');
                btn.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
            });

            const activeContent = document.getElementById(tabId);
            const activeBtn = document.getElementById('btn-' + tabId);

            if (activeContent) activeContent.classList.remove('hidden');
            if (activeBtn) {
                activeBtn.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200');
                activeBtn.classList.add('bg-[#2a2185]', 'text-white', 'shadow-md');
            }
        }

        function openAiChatModal() {
            document.getElementById('ai-chat-modal').classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('ai-user-input').focus();
            }, 100);
        }

        function closeAiChatModal() {
            document.getElementById('ai-chat-modal').classList.add('hidden');
        }

        function sendQuickPrompt(text) {
            document.getElementById('ai-user-input').value = text;
            handleAiChatSubmit(new Event('submit'));
        }

        function handleAiChatSubmit(e) {
            e.preventDefault();
            const input = document.getElementById('ai-user-input');
            const message = input.value.trim();
            if (!message) return;

            const feed = document.getElementById('ai-chat-feed');

            // Append User Bubble
            const userHtml = `
                <div class="flex items-start justify-end gap-2.5">
                    <div class="bg-gradient-to-r from-[#2a2185] to-indigo-800 text-white p-3 rounded-2xl rounded-tr-none shadow-sm leading-relaxed max-w-[85%]">
                        <p>${escapeHtml(message)}</p>
                    </div>
                </div>
            `;
            feed.insertAdjacentHTML('beforeend', userHtml);
            input.value = '';
            feed.scrollTop = feed.scrollHeight;

            // Show Typing Indicator
            const typingId = 'typing-' + Date.now();
            const typingHtml = `
                <div id="${typingId}" class="flex items-start gap-2.5">
                    <div class="w-7 h-7 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-[11px] shrink-0 mt-0.5">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="bg-white p-3 rounded-2xl rounded-tl-none border border-slate-200 text-slate-400 text-xs flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 animate-bounce"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 animate-bounce [animation-delay:0.2s]"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 animate-bounce [animation-delay:0.4s]"></span>
                    </div>
                </div>
            `;
            feed.insertAdjacentHTML('beforeend', typingHtml);
            feed.scrollTop = feed.scrollHeight;

            // Generate Smart Answer
            setTimeout(() => {
                const typingEl = document.getElementById(typingId);
                if (typingEl) typingEl.remove();

                const answer = generateAiResponse(message);
                const aiHtml = `
                    <div class="flex items-start gap-2.5">
                        <div class="w-7 h-7 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-[11px] shrink-0 mt-0.5 shadow-sm">
                            <i class="fas fa-robot"></i>
                        </div>
                        <div class="bg-white p-3 rounded-2xl rounded-tl-none border border-slate-200/80 shadow-sm text-slate-700 leading-relaxed max-w-[85%]">
                            ${answer}
                        </div>
                    </div>
                `;
                feed.insertAdjacentHTML('beforeend', aiHtml);
                feed.scrollTop = feed.scrollHeight;
            }, 700);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.innerText = text;
            return div.innerHTML;
        }

        function generateAiResponse(q) {
            const lower = q.toLowerCase();
            if (lower.includes('iuran') || lower.includes('bayar') || lower.includes('tagihan')) {
                return `<p class="font-bold text-slate-900 mb-1">💳 Informasi Iuran Warga:</p>
                        <p>Anda dapat melihat tagihan aktif di menu <strong>Portal Warga &gt; Tagihan</strong>. Pembayaran dapat dilakukan via transfer Bank/QRIS dan upload bukti bayar di halaman tersebut.</p>`;
            } else if (lower.includes('surat') || lower.includes('pengantar')) {
                return `<p class="font-bold text-slate-900 mb-1">📄 Layanan Surat Pengantar:</p>
                        <p>Pengajuan surat pengantar dapat dilakukan melalui menu <strong>Surat Pengantar</strong>. Pengurus RT akan memverifikasi dan menandatangani surat secara digital.</p>`;
            } else if (lower.includes('pengurus') || lower.includes('ketua') || lower.includes('kontak')) {
                return `<p class="font-bold text-slate-900 mb-1">👥 Pengurus RT 02 / RW 09:</p>
                        <p>Ketua RT: <strong>Bapak Sutrisno</strong><br>Sekretaris: <strong>Ibu Ratna</strong><br>Bendahara: <strong>Bapak Hendra</strong><br>Untuk pesan langsung, gunakan menu <strong>Pesan &amp; Aspirasi</strong>.</p>`;
            } else if (lower.includes('jadwal') || lower.includes('ronda') || lower.includes('kerja bakti')) {
                return `<p class="font-bold text-slate-900 mb-1">📅 Jadwal Kegiatan Warga:</p>
                        <p>Kerja bakti rutin diadakan setiap <strong>Minggu pertama awal bulan</strong> pukul 07.00 WIB. Pantau pengumuman terbaru di menu <strong>Pengumuman</strong>.</p>`;
            } else {
                return `<p>Terima kasih atas pertanyaannya. Untuk informasi lebih lanjut atau laporan khusus, Anda juga dapat mengirimkan pesan langsung ke pengurus melalui menu <strong>Pesan Warga</strong> atau hubungi Sekretariat RT 02.</p>`;
            }
        }

        let nikRevealed = false;
        function toggleNikReveal(realNik) {
            const el = document.getElementById('nik-display');
            const btn = document.getElementById('btn-nik-toggle');
            if (!el || !realNik) return;

            if (nikRevealed) {
                el.innerText = realNik.substring(0, 6) + '******' + realNik.substring(realNik.length - 4);
                btn.innerHTML = '<i class="fas fa-eye mr-1"></i> Lihat';
                nikRevealed = false;
            } else {
                el.innerText = realNik;
                btn.innerHTML = '<i class="fas fa-eye-slash mr-1"></i> Sembunyikan';
                nikRevealed = true;
            }
        }

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash text-indigo-600';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }

        function openPhotoModal() {
            document.getElementById('photo-modal').classList.remove('hidden');
        }

        function closePhotoModal() {
            document.getElementById('photo-modal').classList.add('hidden');
        }

        function openAddMemberModal() {
            document.getElementById('add-member-modal').classList.remove('hidden');
        }

        function closeAddMemberModal() {
            document.getElementById('add-member-modal').classList.add('hidden');
        }

        function previewSelectedPhoto(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById('preview-img');
                    const icon = document.getElementById('preview-icon');
                    if (img) {
                        img.src = e.target.result;
                        img.classList.remove('hidden');
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDeleteAnggota(id, name) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus Anggota Keluarga?',
                    text: `Apakah Anda yakin ingin menghapus data anggota "${name}" dari Kartu Keluarga?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: { popup: 'rounded-2xl shadow-xl' }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const form = document.getElementById('form-delete-member-' + id);
                        if (form) form.submit();
                    }
                });
            } else {
                if (confirm(`Apakah Anda yakin ingin menghapus data anggota "${name}"?`)) {
                    const form = document.getElementById('form-delete-member-' + id);
                    if (form) form.submit();
                }
            }
        }
    </script>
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
</body>
</html>
