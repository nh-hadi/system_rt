<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://rt.nurhadi.cloud/register">
    <title>Pendaftaran Akun Warga RT 02, RT 04, RT 05 - Cluster Orchid E</title>
    <meta name="description" content="Pendaftaran akun warga mandiri lingkungan RT 02, RT 04, RT 05 / RW 09 Cluster Orchid E Harvest City.">

    <!-- Google Fonts & Font Awesome 6 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Outfit:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                screens: {
                    'xs': '380px', // Vivo Y50 (~392px) triggers 'xs:', Realme 5 (360px) stays at base
                    'sm': '640px',
                    'md': '768px',
                    'lg': '1024px',
                    'xl': '1280px',
                },
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Outfit"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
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

    <style>
        html, body {
            min-height: 100%;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Light Mode (Default) Background */
        html:not(.dark) body {
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.07) 0px, transparent 45%),
                radial-gradient(at 100% 0%, rgba(16, 185, 129, 0.06) 0px, transparent 45%),
                radial-gradient(at 50% 100%, rgba(226, 232, 240, 0.6) 0px, transparent 45%);
        }

        /* Dark Mode Background */
        html.dark body {
            background-color: #0b0f19;
            background-image: 
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.16) 0px, transparent 45%),
                radial-gradient(at 100% 0%, rgba(16, 185, 129, 0.12) 0px, transparent 45%),
                radial-gradient(at 50% 100%, rgba(30, 41, 59, 0.5) 0px, transparent 45%);
        }

        /* Subtle Background Mesh Grid */
        html:not(.dark) .mesh-grid {
            background-size: 24px 24px;
            background-image: linear-gradient(to right, rgba(0, 0, 0, 0.03) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(0, 0, 0, 0.03) 1px, transparent 1px);
        }

        html.dark .mesh-grid {
            background-size: 24px 24px;
            background-image: linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        }

        .input-glow:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2), 0 4px 12px -2px rgba(99, 102, 241, 0.12);
            border-color: #6366f1;
        }

        @keyframes pulse-slow {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.55; transform: scale(1.06); }
        }
        .animate-pulse-slow {
            animation: pulse-slow 8s infinite ease-in-out;
        }
    </style>
</head>
<body class="text-slate-800 dark:text-slate-100 mesh-grid relative flex flex-col justify-between min-h-screen selection:bg-indigo-500 selection:text-white">

    <!-- Ambient Glowing Backdrops -->
    <div class="fixed top-[-10%] left-[-5%] w-[40vw] h-[40vw] rounded-full bg-indigo-500/10 dark:bg-indigo-600/20 blur-[100px] pointer-events-none animate-pulse-slow"></div>
    <div class="fixed bottom-[-10%] right-[-5%] w-[35vw] h-[35vw] rounded-full bg-emerald-500/10 dark:bg-emerald-600/15 blur-[100px] pointer-events-none animate-pulse-slow" style="animation-delay: 4s;"></div>

    <!-- ================= TOP COMPACT HEADER / STATUS BAR ================= -->
    <header class="w-full border-b border-slate-200/80 dark:border-white/5 bg-white/80 dark:bg-slate-950/40 backdrop-blur-md py-1.5 px-3 xs:px-4 sm:px-8 z-20 shrink-0">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2 xs:gap-2.5">
                <div class="w-7 h-7 xs:w-8 xs:h-8 rounded-lg bg-white p-1 flex items-center justify-center border border-slate-200 dark:border-slate-700 shadow-sm shrink-0">
                    <img src="{{ asset('img/harvest_city.jpg') }}" alt="Harvest City" class="w-full h-full object-contain">
                </div>
                <div>
                    <span class="text-[11px] xs:text-[12.5px] sm:text-sm font-black tracking-tight text-slate-900 dark:text-white font-heading leading-none block">
                        SISTEM INFORMASI RT
                    </span>
                    <span class="text-slate-500 dark:text-slate-400 text-[8.5px] xs:text-[10px] sm:text-[10px] font-bold tracking-wider uppercase">
                        Cluster Orchid E • Harvest City
                    </span>
                </div>
            </div>

            <!-- Right Header Status & Theme Switcher -->
            <div class="flex items-center gap-2 text-xs">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-[11px] xs:text-xs font-bold text-[#2a2185] dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors px-2 xs:px-2.5 py-1 rounded-lg bg-indigo-50 dark:bg-indigo-950/50 border border-indigo-200/60 dark:border-indigo-800/60">
                    <i class="fas fa-arrow-left text-[9px] xs:text-[10px]"></i>
                    <span class="hidden sm:inline">Sudah punya akun?</span> <span>Masuk</span>
                </a>
                <button 
                    type="button" 
                    id="theme-toggle-btn" 
                    onclick="toggleThemeMode()" 
                    class="p-1 w-7 h-7 xs:w-8 xs:h-8 rounded-lg sm:rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition-all flex items-center justify-center border border-slate-200 dark:border-slate-700 shadow-sm" 
                    title="Ganti Mode Tampilan (Terang / Gelap)"
                >
                    <i class="fas fa-moon text-[11px] sm:text-xs" id="theme-toggle-icon"></i>
                </button>

                <span class="hidden md:inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800/80 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 text-[10px] font-semibold font-mono">
                    <span id="current-time">WIB</span>
                </span>
            </div>
        </div>
    </header>

    <!-- ================= MAIN CENTERED CONTAINER ================= -->
    <main class="flex-1 flex items-center justify-center px-2.5 sm:px-6 py-2 sm:py-3 z-10 w-full min-h-0 my-auto">
        <div class="w-full max-w-4xl lg:max-w-[960px] xl:max-w-5xl bg-white dark:bg-slate-900 rounded-xl shadow-2xl shadow-slate-300/60 dark:shadow-black/70 border border-slate-200/90 dark:border-slate-800 grid grid-cols-1 lg:grid-cols-12 overflow-hidden transition-all duration-300">
            
            <!-- Left Side: Brand Panel (Sama persis seperti login) -->
            <div class="lg:col-span-5 flex flex-col justify-center text-center lg:text-left p-4 xs:p-5 sm:p-6 lg:p-6 xl:p-7 bg-gradient-to-br from-[#2a2185] via-[#312e81] to-[#1e176b] text-white relative overflow-hidden space-y-3 lg:space-y-3.5">
                <!-- Inner ambient glow -->
                <div class="absolute -top-12 -right-12 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-12 -left-12 w-48 h-48 bg-indigo-400/20 rounded-full blur-2xl pointer-events-none"></div>

                <div class="space-y-2.5 sm:space-y-3 relative z-10">
                    <!-- Clean Brand Header Block -->
                    <div class="flex flex-col lg:flex-row items-center gap-3">
                        <div class="w-16 h-16 xs:w-[68px] xs:h-[68px] sm:w-16 sm:h-16 p-2 bg-white rounded-2xl shadow-xl shadow-black/20 flex items-center justify-center shrink-0 border-2 border-white/40">
                            <img src="{{ asset('img/harvest_city.jpg') }}" alt="Harvest City" class="w-full h-full object-contain rounded-xl">
                        </div>
                        <div class="text-center lg:text-left">
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/15 backdrop-blur-md text-[10px] xs:text-[11px] font-extrabold text-emerald-300 uppercase tracking-wider border border-white/20 mb-0.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
                                HARVEST CITY
                            </div>
                            <h2 class="text-base xs:text-[17.5px] sm:text-lg font-black text-white font-heading leading-tight tracking-tight uppercase">
                                CLUSTER ORCHID E
                            </h2>
                        </div>
                    </div>

                    <!-- Headline: Portal Mandiri & Layanan Warga (WAJIB 1 BARIS TANPA KEPOTONG) -->
                    <div class="pt-0.5 text-center lg:text-left">
                        <h1 class="text-[13.5px] xs:text-[15.5px] sm:text-lg lg:text-[15.5px] xl:text-[17px] font-black tracking-tight font-heading leading-tight text-white whitespace-nowrap">
                            Portal Mandiri &amp; <span class="text-indigo-200">Layanan Warga Terpadu</span>
                        </h1>
                        <p class="text-[11px] xs:text-xs sm:text-xs lg:text-[12px] text-indigo-100/90 mt-1 font-medium leading-snug">
                            Pendaftaran Akun Warga RT 02, RT 04, RT 05 / RW 09
                        </p>
                    </div>

                    <!-- Bullet Points (Hanya Tampil di Layar Desktop, disembunyikan di Mobile) -->
                    <div class="hidden lg:block p-3 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 shadow-sm space-y-2 text-left">
                        <p class="text-[11px] text-indigo-50 font-medium leading-relaxed">
                            Nikmati kemudahan layanan digital lingkungan RT 02, RT 04, RT 05:
                        </p>
                        <ul class="space-y-1.5 text-[11px] text-indigo-100">
                            <li class="flex items-center gap-2">
                                <i class="fas fa-circle-check text-emerald-300 text-xs shrink-0"></i>
                                <span>Cek tagihan &amp; bayar iuran kas online</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i class="fas fa-circle-check text-emerald-300 text-xs shrink-0"></i>
                                <span>Pengajuan surat pengantar RT praktis</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i class="fas fa-circle-check text-emerald-300 text-xs shrink-0"></i>
                                <span>Pemberitahuan &amp; pengumuman agenda RT</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Footer notice (Hanya Tampil di Desktop) -->
                <div class="hidden lg:flex pt-2.5 border-t border-white/15 items-center gap-2 text-[10px] text-indigo-100 relative z-10">
                    <span class="w-4 h-4 rounded-full bg-white/15 text-white flex items-center justify-center shrink-0 text-[9px] border border-white/20">
                        <i class="fas fa-shield-halved"></i>
                    </span>
                    <span>Data kependudukan Anda terverifikasi &amp; aman.</span>
                </div>
            </div>

            <!-- Right Column: Registration Form -->
            <div class="lg:col-span-7 p-3.5 xs:p-5 sm:p-6 lg:p-6 xl:p-7 relative z-10 flex flex-col justify-center bg-white dark:bg-slate-900">
                <div class="mb-2.5 xs:mb-3 sm:mb-3.5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-1.5 h-5 xs:h-6 sm:h-7 bg-[#2a2185] dark:bg-indigo-400 rounded-full shrink-0"></div>
                            <div>
                                <h2 class="text-base xs:text-[19px] sm:text-xl font-black tracking-tight text-slate-900 dark:text-white font-heading uppercase leading-none">
                                    DAFTAR AKUN
                                </h2>
                                <p class="text-[8.5px] xs:text-[10px] sm:text-[10px] font-extrabold tracking-[0.15em] text-[#2a2185] dark:text-indigo-400 uppercase mt-0.5">
                                    PORTAL WARGA MANDIRI
                                </p>
                            </div>
                        </div>
                        <span class="text-[8.5px] xs:text-[9.5px] font-bold px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hidden sm:inline-block">
                            REGISTRASI
                        </span>
                    </div>
                </div>

                <!-- Errors Notification -->
                @if ($errors->any())
                    <div class="mb-3.5 p-3 rounded-lg bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-300 text-xs xs:text-sm flex items-center gap-2">
                        <i class="fas fa-circle-exclamation text-rose-600 text-xs shrink-0"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Form -->
                <form id="register-form" action="{{ route('register.post') }}" method="POST" class="space-y-2.5 xs:space-y-3">
                    @csrf

                    <!-- Honeypot -->
                    <div style="display:none !important; position:absolute; left:-9999px; opacity:0; pointer-events:none;" aria-hidden="true">
                        <input type="text" name="website_rt_check" id="website_rt_check" tabindex="-1" autocomplete="off">
                    </div>

                    <!-- 1. Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-[10px] xs:text-[11.5px] sm:text-xs font-bold text-slate-700 dark:text-slate-200 mb-0.5 xs:mb-1">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-user text-xs xs:text-[13px]"></i>
                            </div>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                value="{{ old('name') }}" 
                                required 
                                autofocus
                                placeholder="Contoh: Apip Andrian"
                                class="w-full pl-9 xs:pl-9.5 pr-3 py-1.5 xs:py-2.5 bg-slate-50 dark:bg-slate-800/90 border @error('name') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-lg text-slate-900 dark:text-white placeholder-slate-400 text-[11px] xs:text-[13px] focus:bg-white focus:outline-none input-glow transition-all font-medium"
                            >
                        </div>
                    </div>

                    <!-- 2. Email & Nomor WhatsApp (2 Kolom Responsif) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 xs:gap-2.5 sm:gap-3">
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-[10px] xs:text-[11.5px] sm:text-xs font-bold text-slate-700 dark:text-slate-200 mb-0.5 xs:mb-1">
                                Email <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <i class="fas fa-envelope text-xs xs:text-[13px]"></i>
                                </div>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email') }}" 
                                    required 
                                    placeholder="nama@gmail.com"
                                    class="w-full pl-9 xs:pl-9.5 pr-3 py-1.5 xs:py-2.5 bg-slate-50 dark:bg-slate-800/90 border @error('email') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-lg text-slate-900 dark:text-white placeholder-slate-400 text-[11px] xs:text-[13px] focus:bg-white focus:outline-none input-glow transition-all font-medium"
                                >
                            </div>
                        </div>

                        <!-- Nomor WhatsApp / HP -->
                        <div>
                            <label for="phone" class="block text-[10px] xs:text-[11.5px] sm:text-xs font-bold text-slate-700 dark:text-slate-200 mb-0.5 xs:mb-1">
                                Nomor WhatsApp / HP <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-emerald-500">
                                    <i class="fab fa-whatsapp text-xs xs:text-[13px] font-bold"></i>
                                </div>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    value="{{ old('phone') }}" 
                                    required 
                                    placeholder="08xxxxxxxxxx"
                                    class="w-full pl-9 xs:pl-9.5 pr-3 py-1.5 xs:py-2.5 bg-slate-50 dark:bg-slate-800/90 border @error('phone') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-lg text-slate-900 dark:text-white placeholder-slate-400 text-[11px] xs:text-[13px] focus:bg-white focus:outline-none input-glow transition-all font-medium"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- 3. NIK KTP -->
                    <div>
                        <label for="nik" class="block text-[10px] xs:text-[11.5px] sm:text-xs font-bold text-slate-700 dark:text-slate-200 mb-0.5 xs:mb-1">
                            NIK KTP (16 Digit) <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-id-card text-xs xs:text-[13px]"></i>
                            </div>
                            <input 
                                type="text" 
                                id="nik" 
                                name="nik" 
                                value="{{ old('nik') }}" 
                                required 
                                placeholder="16 digit NIK KTP"
                                maxlength="16"
                                minlength="16"
                                pattern="[0-9]{16}"
                                inputmode="numeric"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                class="w-full pl-9 xs:pl-9.5 pr-3 py-1.5 xs:py-2.5 bg-slate-50 dark:bg-slate-800/90 border @error('nik') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-lg text-slate-900 dark:text-white placeholder-slate-400 text-[11px] xs:text-[13px] focus:bg-white focus:outline-none input-glow transition-all font-medium"
                            >
                        </div>
                    </div>

                    <!-- 4. Wilayah RT, RW, Blok & No. Rumah (1 Baris Responsif Mobile & Desktop) -->
                    <div class="grid grid-cols-4 gap-1 xs:gap-1.5 sm:gap-2">
                        <!-- Dropdown RT -->
                        <div class="min-w-0">
                            <label for="reg_rt_select" class="block text-[9px] xs:text-[10.5px] sm:text-[11px] font-bold text-slate-700 dark:text-slate-200 mb-0.5 xs:mb-1 truncate">
                                RT <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <select 
                                    id="reg_rt_select" 
                                    name="rt" 
                                    required 
                                    onchange="onRtChanged()"
                                    class="w-full pl-1 xs:pl-2 pr-3.5 xs:pr-5 py-1.5 xs:py-2.5 bg-slate-50 dark:bg-slate-800/90 border @error('rt') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-lg text-slate-900 dark:text-white text-[10px] xs:text-[11.5px] sm:text-xs focus:bg-white focus:outline-none font-medium appearance-none cursor-pointer truncate"
                                >
                                    <option value="">Pilih RT</option>
                                    @if(isset($rtList))
                                        @foreach($rtList as $r)
                                             <option value="{{ $r['nama_rt'] }}" {{ old('rt') == $r['nama_rt'] ? 'selected' : '' }}>
                                                {{ $r['nama_rt'] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-1 xs:pr-1.5 flex items-center pointer-events-none text-slate-400 text-[8px] xs:text-[9.5px]">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Dropdown RW -->
                        <div class="min-w-0">
                            <label for="reg_rw_select" class="block text-[9px] xs:text-[10.5px] sm:text-[11px] font-bold text-slate-700 dark:text-slate-200 mb-0.5 xs:mb-1 truncate">
                                RW <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <select 
                                    id="reg_rw_select" 
                                    name="rw" 
                                    required 
                                    class="w-full pl-1 xs:pl-2 pr-3.5 xs:pr-5 py-1.5 xs:py-2.5 bg-slate-50 dark:bg-slate-800/90 border @error('rw') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-lg text-slate-900 dark:text-white text-[10px] xs:text-[11.5px] sm:text-xs focus:bg-white focus:outline-none font-medium appearance-none cursor-pointer truncate"
                                >
                                    <option value="">Pilih RW</option>
                                    @if(isset($rwList) && count($rwList) > 0)
                                        @foreach($rwList as $rw)
                                            <option value="{{ $rw }}" {{ old('rw', $rwList[0] ?? '') == $rw ? 'selected' : '' }}>
                                                {{ $rw }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="RW 09" selected>RW 09</option>
                                    @endif
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-1 xs:pr-1.5 flex items-center pointer-events-none text-slate-400 text-[8px] xs:text-[9.5px]">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Dropdown Blok -->
                        <div class="min-w-0">
                            <label for="reg_blok_select" class="block text-[9px] xs:text-[10.5px] sm:text-[11px] font-bold text-slate-700 dark:text-slate-200 mb-0.5 xs:mb-1 truncate">
                                Blok <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <select 
                                    id="reg_blok_select" 
                                    name="block" 
                                    required 
                                    onchange="syncHouseNumber()"
                                    class="w-full pl-1 xs:pl-2 pr-3.5 xs:pr-5 py-1.5 xs:py-2.5 bg-slate-50 dark:bg-slate-800/90 border @error('block') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-lg text-slate-900 dark:text-white text-[10px] xs:text-[11.5px] sm:text-xs focus:bg-white focus:outline-none font-medium appearance-none cursor-pointer truncate"
                                >
                                    <option value="">Pilih Blok</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-1 xs:pr-1.5 flex items-center pointer-events-none text-slate-400 text-[8px] xs:text-[9.5px]">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                        </div>

                        <!-- No. Rumah -->
                        <div class="min-w-0">
                            <label for="reg_house_no" class="block text-[9px] xs:text-[10.5px] sm:text-[11px] font-bold text-slate-700 dark:text-slate-200 mb-0.5 xs:mb-1 truncate">
                                No. <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="reg_house_no" 
                                name="house_no" 
                                value="{{ old('house_no') }}" 
                                required 
                                oninput="syncHouseNumber()"
                                placeholder="12"
                                maxlength="20"
                                class="w-full px-1 xs:px-2 py-1.5 xs:py-2.5 bg-slate-50 dark:bg-slate-800/90 border @error('house_number') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-lg text-slate-900 dark:text-white text-[10px] xs:text-[11.5px] sm:text-xs placeholder-slate-400 focus:bg-white focus:outline-none font-medium text-center"
                            >
                        </div>
                    </div>

                    <!-- Hidden input to combine house_number automatically -->
                    <input type="hidden" id="house_number" name="house_number" value="{{ old('house_number') }}">

                    <!-- 4. Kata Sandi & Konfirmasi Sandi (2 Kolom Responsif) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 xs:gap-2.5 sm:gap-3">
                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-[10px] xs:text-[11.5px] sm:text-xs font-bold text-slate-700 dark:text-slate-200 mb-0.5 xs:mb-1">
                                Kata Sandi <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <i class="fas fa-key text-xs xs:text-[13px]"></i>
                                </div>
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    required 
                                    minlength="8"
                                    placeholder="Min. 8 karakter"
                                    class="w-full pl-9 xs:pl-9.5 pr-8 py-1.5 xs:py-2.5 bg-slate-50 dark:bg-slate-800/90 border @error('password') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-lg text-slate-900 dark:text-white placeholder-slate-400 text-[11px] xs:text-[13px] focus:bg-white focus:outline-none input-glow transition-all font-medium"
                                >
                                <button 
                                    type="button" 
                                    onclick="togglePasswordVisibility('password', 'toggle-password-icon-1')" 
                                    class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-700 text-xs transition-colors"
                                    tabindex="-1"
                                >
                                    <i class="fas fa-eye" id="toggle-password-icon-1"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Password Confirmation -->
                        <div>
                            <label for="password_confirmation" class="block text-[10px] xs:text-[11.5px] sm:text-xs font-bold text-slate-700 dark:text-slate-200 mb-0.5 xs:mb-1">
                                Ulangi Sandi <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <i class="fas fa-check-double text-xs xs:text-[13px]"></i>
                                </div>
                                <input 
                                    type="password" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    required 
                                    minlength="8"
                                    placeholder="Ulangi sandi"
                                    class="w-full pl-9 xs:pl-9.5 pr-8 py-1.5 xs:py-2.5 bg-slate-50 dark:bg-slate-800/90 border border-slate-300 dark:border-slate-700 rounded-lg text-slate-900 dark:text-white placeholder-slate-400 text-[11px] xs:text-[13px] focus:bg-white focus:outline-none input-glow transition-all font-medium"
                                >
                                <button 
                                    type="button" 
                                    onclick="togglePasswordVisibility('password_confirmation', 'toggle-password-icon-2')" 
                                    class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-700 text-xs transition-colors"
                                    tabindex="-1"
                                >
                                    <i class="fas fa-eye" id="toggle-password-icon-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Math Captcha Anti-Bot -->
                    <div class="p-1.5 xs:p-2 sm:p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/60 space-y-1 xs:space-y-1.5">
                        <div class="flex items-center justify-between text-[9.5px] xs:text-[11px] sm:text-[11px]">
                            <span class="font-bold text-slate-700 dark:text-slate-200 flex items-center gap-1.5">
                                <i class="fas fa-shield-check text-[#2a2185] dark:text-indigo-400 text-xs"></i> Verifikasi Keamanan
                            </span>
                            <button 
                                type="button" 
                                onclick="refreshCaptchaQuestion()" 
                                class="text-[9.5px] xs:text-[10.5px] font-bold text-[#2a2185] dark:text-indigo-400 hover:underline flex items-center gap-1"
                                title="Ganti Soal"
                            >
                                <i class="fas fa-rotate text-[10px]" id="refresh-icon"></i> Ganti Soal
                            </button>
                        </div>
                        <div class="grid grid-cols-12 gap-2 items-center">
                            <div class="col-span-5 bg-white dark:bg-slate-900 border border-[#2a2185]/20 dark:border-indigo-500/30 rounded-md px-2 py-1 xs:py-1.5 text-center shadow-sm">
                                <span id="captcha-question" class="font-mono text-xs xs:text-sm font-black text-[#2a2185] dark:text-indigo-300 tracking-wider">
                                    {{ $captchaQuestion }}
                                </span>
                            </div>
                            <div class="col-span-7">
                                <input 
                                    type="number" 
                                    name="captcha" 
                                    id="captcha" 
                                    required 
                                    placeholder="Hasil angka" 
                                    autocomplete="off"
                                    class="w-full px-2.5 py-1 xs:py-1.5 bg-white dark:bg-slate-900/90 border @error('captcha') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-md text-slate-900 dark:text-white text-xs xs:text-sm placeholder-slate-400 focus:outline-none input-glow font-bold text-center"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Informational Banner Verifikasi Akun RT -->
                    <div class="p-2.5 rounded-xl bg-amber-50/90 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/70 text-amber-900 dark:text-amber-200 text-[10.5px] xs:text-[11.5px] flex items-start gap-2 shadow-xs">
                        <i class="fas fa-circle-info text-amber-600 dark:text-amber-400 text-xs xs:text-sm shrink-0 mt-0.5"></i>
                        <div class="leading-relaxed">
                            <span class="font-bold">Info Verifikasi Akun:</span>
                            <span>Setelah mendaftar, akun Anda akan <b>ditinjau oleh Pengurus RT</b> untuk memvalidasi domisili &amp; nomor rumah sebelum dapat digunakan login.</span>
                        </div>
                    </div>

                    <!-- 6. Submit Button -->
                    <button 
                        type="submit" 
                        id="btn-submit-register" 
                        class="w-full py-2 xs:py-2.5 sm:py-3 px-3 xs:px-4 bg-gradient-to-r from-[#2a2185] via-indigo-900 to-[#1e176b] hover:from-[#221a6e] hover:to-[#171154] text-white font-bold rounded-xl shadow-lg shadow-[#2a2185]/25 active:scale-[0.99] transition-all flex items-center justify-center gap-2 text-[11px] xs:text-[13px] uppercase tracking-wider font-heading cursor-pointer mt-2"
                    >
                        <span id="btn-submit-text">Daftar Akun Warga Sekarang</span>
                        <i class="fas fa-arrow-right text-xs" id="btn-submit-icon"></i>
                        <i class="fas fa-circle-notch fa-spin hidden" id="btn-submit-spinner"></i>
                    </button>
                </form>

                <!-- Back to login footer -->
                <div class="mt-2 xs:mt-2.5 pt-1.5 xs:pt-2 border-t border-slate-200/80 dark:border-slate-800 text-center text-[10px] xs:text-[11.5px] text-slate-500 dark:text-slate-400">
                    Sudah memiliki akun Sistem RT? 
                    <a href="{{ route('login') }}" class="font-bold text-[#2a2185] dark:text-indigo-400 hover:underline">
                        Masuk di Sini
                    </a>
                </div>

            </div>

        </div>
    </main>

    <!-- ================= BOTTOM COMPACT FOOTER ================= -->
    <footer class="w-full border-t border-slate-200/80 dark:border-white/5 py-1.5 px-4 text-center text-[10px] sm:text-[11px] text-slate-500 dark:text-slate-400 z-20 shrink-0">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <div>
                © {{ date('Y') }} Nurhadi
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="hover:text-slate-800 dark:hover:text-slate-200 transition-colors">Portal Masuk</a>
                <span>•</span>
                <span class="text-emerald-600 dark:text-emerald-400 font-semibold"><i class="fas fa-circle text-[6px]"></i> Online</span>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Theme Management
        function applyInitialTheme() {
            const savedTheme = localStorage.getItem('sistem_rt_theme');
            const icon = document.getElementById('theme-toggle-icon');
            
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
                if (icon) icon.className = 'fas fa-sun text-amber-400 text-xs';
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
                if (icon) icon.className = 'fas fa-moon text-slate-600 text-xs';
                localStorage.setItem('sistem_rt_theme', 'light');
            }
        }

        // Real-time Clock
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
            const el = document.getElementById('current-time');
            if (el) el.innerText = timeStr;
        }
        setInterval(updateClock, 1000);
        updateClock();

        function toggleThemeMode() {
            const isDark = document.documentElement.classList.contains('dark');
            const icon = document.getElementById('theme-toggle-icon');
            
            if (isDark) {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
                if (icon) icon.className = 'fas fa-moon text-slate-600 text-xs';
                localStorage.setItem('sistem_rt_theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
                if (icon) icon.className = 'fas fa-sun text-amber-400 text-xs';
                localStorage.setItem('sistem_rt_theme', 'dark');
            }
        }

        // Toggle Password Visibility
        function togglePasswordVisibility(fieldId, iconId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);
            if (!field || !icon) return;

            if (field.type === 'password') {
                field.type = 'text';
                icon.className = 'fas fa-eye-slash text-indigo-600';
            } else {
                field.type = 'password';
                icon.className = 'fas fa-eye text-slate-400';
            }
        }

        // Refresh Captcha Question via AJAX
        function refreshCaptchaQuestion() {
            const refreshIcon = document.getElementById('refresh-icon');
            const questionEl = document.getElementById('captcha-question');
            const inputEl = document.getElementById('captcha');

            if (refreshIcon) refreshIcon.classList.add('fa-spin');

            fetch('{{ route('captcha.refresh') }}', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success' && data.question) {
                    if (questionEl) questionEl.innerText = data.question;
                    if (inputEl) {
                        inputEl.value = '';
                        inputEl.focus();
                    }
                }
            })
            .catch(err => console.error('Gagal menyegarkan captcha:', err))
            .finally(() => {
                if (refreshIcon) {
                    setTimeout(() => refreshIcon.classList.remove('fa-spin'), 300);
                }
            });
        }

        // Loading Indicator saat submit
        document.getElementById('register-form')?.addEventListener('submit', function() {
            const btn = document.getElementById('btn-submit-register');
            const text = document.getElementById('btn-submit-text');
            const icon = document.getElementById('btn-submit-icon');
            const spinner = document.getElementById('btn-submit-spinner');

            if (btn) {
                btn.disabled = true;
                btn.classList.add('opacity-80', 'cursor-not-allowed');
                if (text) text.innerText = 'Memproses Pendaftaran...';
                if (icon) icon.classList.add('hidden');
                if (spinner) spinner.classList.remove('hidden');
            }
        });

        // Data RT dan Blok murni (HANYA nama RT dan nama Blok - Bebas dari kebocoran data sensitif)
        const rtData = @json($rtList ?? []);

        function onRtChanged() {
            const rtSelect = document.getElementById('reg_rt_select');
            const blokSelect = document.getElementById('reg_blok_select');
            const selectedRt = rtSelect.value;

            if (!selectedRt) {
                blokSelect.innerHTML = '<option value="">Pilih Blok</option>';
                blokSelect.disabled = false;
                blokSelect.required = true;
                blokSelect.classList.remove('opacity-60', 'cursor-not-allowed');
                syncHouseNumber();
                return;
            }

            const found = rtData.find(item => item.nama_rt === selectedRt);
            if (found && found.bloks && found.bloks.length > 0) {
                blokSelect.innerHTML = '<option value="">Pilih Blok</option>';
                blokSelect.disabled = false;
                blokSelect.required = true;
                blokSelect.classList.remove('opacity-60', 'cursor-not-allowed');

                found.bloks.forEach(blok => {
                    const opt = document.createElement('option');
                    opt.value = blok;
                    opt.textContent = blok;
                    blokSelect.appendChild(opt);
                });
            } else {
                // RT tidak memiliki unit blok
                blokSelect.innerHTML = '<option value="">- Tanpa Blok -</option>';
                blokSelect.disabled = true;
                blokSelect.required = false;
                blokSelect.classList.add('opacity-60', 'cursor-not-allowed');
            }

            syncHouseNumber();
        }

        function syncHouseNumber() {
            const blokSelect = document.getElementById('reg_blok_select');
            const blok = (!blokSelect?.disabled && blokSelect?.value) ? blokSelect.value : '';
            const no = document.getElementById('reg_house_no')?.value.trim() || '';
            const hiddenInput = document.getElementById('house_number');

            if (hiddenInput) {
                let combined = '';
                if (blok && blok !== '-') combined += blok + ' ';
                if (no) combined += 'No. ' + no.replace(/^(no\.?|nomor)\s*/i, '');
                hiddenInput.value = combined.trim() || (no ? 'No. ' + no : '');
            }
        }

        // Inisialisasi saat load jika ada old value
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('reg_rt_select')?.value) {
                onRtChanged();
                const oldBlok = "{{ old('block') }}";
                if (oldBlok) {
                    const blokSelect = document.getElementById('reg_blok_select');
                    if (blokSelect && !blokSelect.disabled) blokSelect.value = oldBlok;
                }
                syncHouseNumber();
            }
        });

        // Initialize theme on load
        document.addEventListener('DOMContentLoaded', applyInitialTheme);
    </script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    iconColor: '#f43f5e',
                    title: '<span class="font-heading font-black text-base sm:text-lg text-slate-900 dark:text-white uppercase">Pendaftaran Belum Lengkap</span>',
                    html: `
                        <div class="text-left font-sans text-xs sm:text-sm text-slate-700 dark:text-slate-200 space-y-2 p-1">
                            <div class="p-3 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-700 dark:text-rose-300 font-semibold">
                                <i class="fas fa-circle-exclamation mr-1.5 text-rose-600"></i> {{ $errors->first() }}
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Silakan periksa kembali data isian formulir pendaftaran Anda.</p>
                        </div>
                    `,
                    confirmButtonColor: '#2a2185',
                    confirmButtonText: 'Perbaiki Isian',
                    customClass: {
                        popup: 'rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900',
                    }
                });
            });
        </script>
    @endif
</body>
</html>
