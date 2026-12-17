<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://rt.nurhadi.cloud">
    <title>Portal Mandiri Warga RT 02 / RW 09 - Cluster Orchid E Harvest City</title>
    <meta name="description" content="Portal resmi layanan mandiri warga Cluster Orchid E, RT 02, RT 04, RT 05 / RW 09 Harvest City. Layanan pendataan kependudukan, transparansi kas iuran, dan surat pengantar online.">
    <meta property="og:title" content="Portal Mandiri Warga RT 02 / RW 09 - Cluster Orchid E">
    <meta property="og:description" content="Layanan mandiri warga RT 02, RT 04, RT 05 / RW 09 Cluster Orchid E Harvest City.">
    <meta property="og:url" content="https://rt.nurhadi.cloud">
    <meta property="og:type" content="website">

    <!-- Google Fonts & Font Awesome 6 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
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
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#312e81',
                        },
                        accent: {
                            50: '#ecfdf5',
                            500: '#10b981',
                            600: '#059669',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        html, body {
            min-height: 100vh;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
            overflow-x: hidden;
        }

        @media (min-width: 1024px) {
            body {
                min-height: 100vh;
                height: 100vh;
                overflow-y: auto;
            }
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
            
            <!-- Left Column: Android App-Style Hero Header -->
            <div class="lg:col-span-5 flex flex-col justify-center text-center lg:text-left p-4 xs:p-5 sm:p-6 lg:p-6 xl:p-7 bg-gradient-to-br from-[#2a2185] via-[#312e81] to-[#1e176b] text-white relative overflow-hidden space-y-3 lg:space-y-3.5">
                <!-- Inner ambient glow -->
                <div class="absolute -top-12 -right-12 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-12 -left-12 w-48 h-48 bg-indigo-400/20 rounded-full blur-2xl pointer-events-none"></div>

                <div class="space-y-2.5 sm:space-y-3 relative z-10">
                    <!-- Logo & Cluster Tag -->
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

                    <!-- Centered Title / Slogan (WAJIB 1 BARIS TANPA KEPOTONG) -->
                    <div class="pt-0.5 text-center lg:text-left">
                        <h1 class="text-[13.5px] xs:text-[15.5px] sm:text-lg lg:text-[15.5px] xl:text-[17px] font-black tracking-tight font-heading leading-tight text-white whitespace-nowrap">
                            Portal Mandiri &amp; <span class="text-indigo-200">Layanan Warga Terpadu</span>
                        </h1>
                        <p class="text-[11px] xs:text-xs sm:text-xs lg:text-[12px] text-indigo-100/90 mt-1 font-medium leading-snug">
                            Sistem Informasi Lingkungan RT 02, RT 04, RT 05 / RW 09
                        </p>
                    </div>

                    <!-- Highlight Card (Original Box) -->
                    <div class="hidden lg:block p-3 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 shadow-sm text-left">
                        <p class="text-[11px] text-indigo-50 leading-relaxed font-medium">
                            Platform digital untuk mempermudah <strong class="text-white font-bold underline decoration-indigo-300">pendataan warga</strong>, <strong class="text-white font-bold underline decoration-indigo-300">transparansi kas iuran</strong>, dan <strong class="text-white font-bold underline decoration-indigo-300">layanan surat pengantar</strong> secara cepat dan terpercaya.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Login Form -->
            <div class="lg:col-span-7 p-3.5 xs:p-5 sm:p-6 lg:p-6 xl:p-7 flex flex-col justify-center relative z-10 bg-white dark:bg-slate-900">
                <div class="mb-2 xs:mb-2.5 sm:mb-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-1.5 h-5 xs:h-6 sm:h-7 bg-[#2a2185] dark:bg-indigo-400 rounded-full shrink-0"></div>
                            <div>
                                <h2 class="text-base xs:text-[19px] sm:text-xl font-black tracking-tight text-slate-900 dark:text-white font-heading uppercase leading-none">
                                    MASUK AKUN
                                </h2>
                                <p class="text-[8.5px] xs:text-[10px] sm:text-[10px] font-extrabold tracking-[0.15em] text-[#2a2185] dark:text-indigo-400 uppercase mt-0.5">
                                    PORTAL WARGA &amp; PENGURUS
                                </p>
                            </div>
                        </div>
                        <span class="text-[8.5px] xs:text-[9.5px] font-bold px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hidden sm:inline-block">
                            v2.4
                        </span>
                    </div>

                    <p class="text-[10px] xs:text-[11.5px] text-slate-500 dark:text-slate-400 mt-1 leading-normal">
                        Masukkan email dan kata sandi akun Cluster Orchid E Anda untuk melanjutkan.
                    </p>
                </div>

                <!-- Notifications (Compact & Never Overheight) -->
                @if (session('info'))
                    <div id="alert-info-logout" class="mb-2 py-1.5 px-2.5 rounded-lg bg-sky-50 dark:bg-sky-500/10 border border-sky-200 dark:border-sky-500/25 text-sky-800 dark:text-sky-300 text-[10px] xs:text-[11.5px] flex items-center justify-between gap-1.5 transition-all">
                        <div class="flex items-center gap-1.5 truncate">
                            <i class="fas fa-circle-check text-sky-600 dark:text-sky-400 text-xs shrink-0"></i>
                            <span class="truncate">{{ session('info') }}</span>
                        </div>
                        <button type="button" onclick="document.getElementById('alert-info-logout')?.remove()" class="text-sky-600 hover:text-sky-800 dark:text-sky-400 text-xs shrink-0 p-0.5" title="Tutup">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if (session('security_error'))
                    <div class="mb-2 p-2.5 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-300 text-xs xs:text-sm flex items-start gap-2">
                        <i class="fas fa-triangle-exclamation text-rose-600 text-xs mt-0.5 shrink-0"></i>
                        <div>
                            <span>{{ session('security_error') }}</span>
                            @if (session('lockout_seconds'))
                                <span class="font-bold text-amber-700 block mt-0.5">Kunci terbuka dalam: <span id="countdown">{{ session('lockout_seconds') }}</span>s</span>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($errors->any() && !session('security_error'))
                    <div class="mb-2 p-2.5 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-300 text-xs xs:text-sm flex items-center gap-2">
                        <i class="fas fa-circle-exclamation text-rose-600 text-xs shrink-0"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Caps Lock Warning -->
                <div id="caps-lock-warning" class="hidden mb-2 p-2 rounded-xl bg-amber-50 dark:bg-amber-500/15 border border-amber-200 dark:border-amber-500/30 text-amber-800 dark:text-amber-300 text-[11px] xs:text-xs flex items-center gap-1.5 font-semibold">
                    <i class="fas fa-arrow-up-a-z text-amber-600 text-xs"></i>
                    <span><strong>Perhatian:</strong> Tombol <em>Caps Lock</em> keyboard Anda sedang aktif!</span>
                </div>

                <!-- Form -->
                <form id="login-form" action="{{ route('login.post') }}" method="POST" class="space-y-2.5 xs:space-y-3" autocomplete="on">
                    @csrf

                    <!-- Honeypot Anti-Bot Field -->
                    <div style="display:none !important; position:absolute; left:-9999px; opacity:0; pointer-events:none;" aria-hidden="true">
                        <label for="website_rt_check">Jangan isi kolom ini</label>
                        <input type="text" name="website_rt_check" id="website_rt_check" tabindex="-1" autocomplete="off">
                    </div>

                    <!-- Email Input -->
                    <div class="space-y-0.5 xs:space-y-1">
                        <label for="email" class="block text-[10px] xs:text-[11.5px] font-bold text-slate-700 dark:text-slate-200">
                            Email / Username Hunian
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-envelope text-xs xs:text-[13px]"></i>
                            </div>
                            <input 
                                type="text" 
                                id="email" 
                                name="email" 
                                value="{{ old('email') }}" 
                                required 
                                autofocus
                                autocomplete="username"
                                placeholder="nama@gmail.com atau E4/01"
                                class="w-full pl-9 xs:pl-9.5 pr-3 py-1.5 xs:py-2.5 bg-slate-50 dark:bg-slate-800/90 border @error('email') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-xl text-slate-900 dark:text-white placeholder-slate-400 text-[11px] xs:text-[13px] focus:bg-white focus:outline-none input-glow transition-all font-medium"
                            >
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div class="space-y-0.5 xs:space-y-1">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-[10px] xs:text-[11.5px] font-bold text-slate-700 dark:text-slate-200">
                                Kata Sandi
                            </label>
                            <a href="javascript:void(0)" onclick="showSecurityHelpModal()" class="text-[9.5px] xs:text-[10.5px] font-bold text-[#2a2185] dark:text-indigo-400 hover:underline">
                                Lupa sandi?
                            </a>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-key text-xs xs:text-[13px]"></i>
                            </div>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                required 
                                autocomplete="current-password"
                                placeholder="••••••••••••"
                                class="w-full pl-9 xs:pl-9.5 pr-9 py-1.5 xs:py-2.5 bg-slate-50 dark:bg-slate-800/90 border @error('password') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-xl text-slate-900 dark:text-white placeholder-slate-400 text-[11px] xs:text-[13px] focus:bg-white focus:outline-none input-glow transition-all font-medium"
                            >
                            <button 
                                type="button" 
                                id="toggle-password" 
                                onclick="togglePasswordVisibility()" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 text-xs transition-colors"
                                title="Tampilkan / Sembunyikan Kata Sandi"
                            >
                                <i class="fas fa-eye" id="toggle-password-icon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Math Captcha -->
                    <div class="p-1.5 xs:p-2 sm:p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/60 space-y-1 xs:space-y-1.5">
                        <div class="flex items-center justify-between text-[9.5px] xs:text-[11px] sm:text-[11px]">
                            <span class="font-bold text-slate-700 dark:text-slate-200 flex items-center gap-1.5">
                                <i class="fas fa-robot text-[#2a2185] dark:text-indigo-400 text-xs"></i> Verifikasi Anti-Bot
                            </span>
                            <button 
                                type="button" 
                                id="btn-refresh-captcha" 
                                onclick="refreshCaptchaQuestion()" 
                                class="text-[9.5px] xs:text-[10.5px] font-bold text-[#2a2185] dark:text-indigo-400 hover:underline flex items-center gap-1"
                                title="Ganti Soal"
                            >
                                <i class="fas fa-rotate text-[10px]" id="refresh-icon"></i> Ganti Soal
                            </button>
                        </div>
                        <div class="grid grid-cols-12 gap-2 items-center">
                            <div class="col-span-5 bg-white dark:bg-slate-900 border border-[#2a2185]/20 dark:border-indigo-500/30 rounded-lg px-2 py-1 xs:py-1.5 text-center shadow-sm">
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
                                    placeholder="Ketik hasil angka" 
                                    autocomplete="off"
                                    class="w-full px-2.5 py-1 xs:py-1.5 bg-white dark:bg-slate-900/90 border @error('captcha') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror rounded-lg text-slate-900 dark:text-white text-xs xs:text-sm placeholder-slate-400 focus:outline-none input-glow font-bold text-center"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="pt-0">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input 
                                type="checkbox" 
                                name="remember" 
                                id="remember" 
                                value="1"
                                checked
                                class="w-3.5 h-3.5 xs:w-4 xs:h-4 rounded border-slate-300 dark:border-slate-700 text-[#2a2185] focus:ring-[#2a2185] transition"
                            >
                            <span class="text-[10px] xs:text-[11.5px] text-slate-600 dark:text-slate-300 font-medium">Ingat perangkat ini</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        id="btn-submit-login" 
                        class="w-full py-2 xs:py-2.5 sm:py-3 px-3 xs:px-4 bg-gradient-to-r from-[#2a2185] via-indigo-900 to-[#1e176b] hover:from-[#221a6e] hover:to-[#171154] text-white font-bold rounded-xl shadow-lg shadow-[#2a2185]/25 active:scale-[0.99] transition-all flex items-center justify-center gap-2 text-[11px] xs:text-[13px] uppercase tracking-wider font-heading cursor-pointer"
                    >
                        <span id="btn-submit-text">Masuk Secara Aman</span>
                        <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1" id="btn-submit-icon"></i>
                        <i class="fas fa-circle-notch fa-spin hidden" id="btn-submit-spinner"></i>
                    </button>
                </form>

                <div class="mt-2 xs:mt-2.5 pt-1.5 xs:pt-2 border-t border-slate-200/80 dark:border-slate-800 text-center text-[10px] xs:text-[11.5px] text-slate-500 dark:text-slate-400">
                    Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-[#2a2185] dark:text-indigo-400 hover:underline">Daftar Akun Warga</a>
                </div>

            </div>

        </div>
    </main>

    <!-- ================= BOTTOM COMPACT FOOTER ================= -->
    <footer class="w-full border-t border-slate-200/80 dark:border-white/5 py-1.5 px-4 text-center text-[10px] sm:text-[11px] text-slate-500 dark:text-slate-400 z-20 shrink-0">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <div>
                © {{ date('Y') }} Sistem Informasi Orcid E
            </div>
            <div class="flex items-center gap-3">
                <a href="javascript:void(0)" onclick="showSecurityPolicyModal()" class="hover:text-slate-800 dark:hover:text-slate-200 transition-colors">Kebijakan Privasi</a>
                <span>•</span>
                <a href="javascript:void(0)" onclick="showSecurityHelpModal()" class="hover:text-slate-800 dark:hover:text-slate-200 transition-colors">Bantuan</a>
                <span>•</span>
                <span class="text-emerald-600 dark:text-emerald-400 font-semibold"><i class="fas fa-circle text-[6px]"></i> Online</span>
            </div>
        </div>
    </footer>

    <!-- Security Help Modal -->
    <div id="securityHelpModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto hidden">
        <div class="bg-white dark:bg-slate-900 max-w-md w-full rounded-2xl p-5 relative border border-slate-200 dark:border-slate-700 shadow-2xl my-auto">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-600/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-lg mb-3 border border-indigo-200 dark:border-indigo-500/30">
                <i class="fas fa-key"></i>
            </div>
            <h3 class="text-base font-black text-slate-900 dark:text-white font-heading">Bantuan Akses & Pemulihan Akun</h3>
            <p class="text-xs text-slate-600 dark:text-slate-300 mt-1.5 leading-relaxed">
                Demi keamanan ketat data kependudukan, reset kata sandi mandiri dinonaktifkan untuk mencegah pengambilalihan akun secara ilegal.
            </p>
            <div class="mt-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 text-xs text-slate-700 dark:text-slate-300 space-y-1">
                <p class="font-bold">Langkah Pemulihan:</p>
                <ol class="list-decimal list-inside space-y-0.5 text-slate-600 dark:text-slate-400">
                    <li>Hubungi Pengurus RT (Sekretaris / Ketua RT 02).</li>
                    <li>Sebutkan NIK atau Nama Kepala Keluarga untuk verifikasi.</li>
                    <li>Pengurus akan menerbitkan akses baru setelah verifikasi resmi.</li>
                </ol>
            </div>
            <button type="button" onclick="closeSecurityHelpModal()" class="mt-4 w-full py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-900 dark:text-white rounded-xl text-xs font-bold transition-all">
                Tutup Bantuan
            </button>
        </div>
    </div>

    <!-- Security Policy Modal -->
    <div id="securityPolicyModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto hidden">
        <div class="bg-white dark:bg-slate-900 max-w-lg w-full rounded-2xl p-5 relative border border-slate-200 dark:border-slate-700 shadow-2xl my-auto">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-600/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-lg mb-3 border border-emerald-200 dark:border-emerald-500/30">
                <i class="fas fa-shield-halved"></i>
            </div>
            <h3 class="text-base font-black text-slate-900 dark:text-white font-heading">Protokol Keamanan Sistem RT</h3>
            <div class="mt-2.5 space-y-2 text-xs text-slate-600 dark:text-slate-300 max-h-60 overflow-y-auto pr-2 leading-relaxed">
                <p>1. <strong>Perlindungan Data Warga:</strong> NIK, KK, dan data finansial tersimpan aman sesuai UU Perlindungan Data Pribadi (UU PDP).</p>
                <p>2. <strong>Pencegahan Siber:</strong> Rate Limiting (maks 5x percobaan gagal), Honeypot Trap, dan Captcha Matematika Dinamis.</p>
                <p>3. <strong>Enkripsi & Sesi:</strong> Hashing Bcrypt dan regenerasi sesi otomatis saat login (Anti-Session Fixation).</p>
                <p>4. <strong>Audit Trail:</strong> Seluruh upaya autentikasi dicatat pada sistem audit keamanan.</p>
            </div>
            <button type="button" onclick="closeSecurityPolicyModal()" class="mt-4 w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition-all">
                Saya Mengerti
            </button>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Theme Management: Light Mode is DEFAULT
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

        function toggleThemeMode() {
            const isDark = document.documentElement.classList.contains('dark');
            const icon = document.getElementById('theme-toggle-icon');
            
            if (isDark) {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
                localStorage.setItem('sistem_rt_theme', 'light');
                if (icon) icon.className = 'fas fa-moon text-slate-600 text-xs';
            } else {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
                localStorage.setItem('sistem_rt_theme', 'dark');
                if (icon) icon.className = 'fas fa-sun text-amber-400 text-xs';
            }
        }

        applyInitialTheme();

        // Real-time Clock
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
            const el = document.getElementById('current-time');
            if (el) el.innerText = timeStr;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Show/Hide Password
        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('password');
            const icon = document.getElementById('toggle-password-icon');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                pwdInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Caps Lock Detection
        const passwordInput = document.getElementById('password');
        const capsWarning = document.getElementById('caps-lock-warning');

        if (passwordInput && capsWarning) {
            ['keydown', 'keyup'].forEach(eventType => {
                passwordInput.addEventListener(eventType, function(event) {
                    if (event.getModifierState && event.getModifierState('CapsLock')) {
                        capsWarning.classList.remove('hidden');
                    } else {
                        capsWarning.classList.add('hidden');
                    }
                });
            });
        }

        // Dynamic Captcha Refresh via AJAX
        function refreshCaptchaQuestion() {
            const refreshIcon = document.getElementById('refresh-icon');
            const captchaQuestion = document.getElementById('captcha-question');
            const captchaInput = document.getElementById('captcha');

            if (refreshIcon) refreshIcon.classList.add('fa-spin');

            fetch("{{ route('captcha.refresh') }}", {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success' && data.question) {
                    if (captchaQuestion) captchaQuestion.innerText = data.question;
                    if (captchaInput) {
                        captchaInput.value = '';
                        captchaInput.focus();
                    }
                }
            })
            .catch(err => console.error('Gagal memperbarui captcha:', err))
            .finally(() => {
                if (refreshIcon) {
                    setTimeout(() => refreshIcon.classList.remove('fa-spin'), 400);
                }
            });
        }

        // Lockout Countdown Timer
        const countdownEl = document.getElementById('countdown');
        if (countdownEl) {
            let remaining = parseInt(countdownEl.innerText, 10);
            const timer = setInterval(() => {
                remaining--;
                if (remaining <= 0) {
                    clearInterval(timer);
                    location.reload();
                } else {
                    countdownEl.innerText = remaining;
                }
            }, 1000);
        }

        // Form Submit Loading State
        const loginForm = document.getElementById('login-form');
        if (loginForm) {
            loginForm.addEventListener('submit', function() {
                const btn = document.getElementById('btn-submit-login');
                const btnText = document.getElementById('btn-submit-text');
                const btnIcon = document.getElementById('btn-submit-icon');
                const btnSpinner = document.getElementById('btn-submit-spinner');

                if (btn) {
                    btn.disabled = true;
                    btn.classList.add('opacity-80', 'cursor-not-allowed');
                }
                if (btnText) btnText.innerText = 'Memverifikasi...';
                if (btnIcon) btnIcon.classList.add('hidden');
                if (btnSpinner) btnSpinner.classList.remove('hidden');
            });
        }

        // Modals
        function showSecurityHelpModal() {
            document.getElementById('securityHelpModal').classList.remove('hidden');
        }
        function closeSecurityHelpModal() {
            document.getElementById('securityHelpModal').classList.add('hidden');
        }
        function showSecurityPolicyModal() {
            document.getElementById('securityPolicyModal').classList.remove('hidden');
        }
        function closeSecurityPolicyModal() {
            document.getElementById('securityPolicyModal').classList.add('hidden');
        }
    </script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('account_pending') || session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const pendingName = @json(session('pending_name') ?? 'Warga');
                const pendingEmail = @json(session('pending_email') ?? '');
                const pendingHouse = @json(session('pending_house') ?? '');

                Swal.fire({
                    icon: 'info',
                    iconColor: '#f59e0b',
                    title: '<span class="font-heading font-black text-lg sm:text-xl text-slate-900 dark:text-white uppercase tracking-tight">Akun Sedang Ditinjau</span>',
                    html: `
                        <div class="text-left font-sans text-xs sm:text-sm space-y-3 p-1">
                            <div class="p-3.5 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/70 rounded-xl text-amber-900 dark:text-amber-200">
                                <div class="flex items-center gap-2 font-bold mb-1.5 text-xs sm:text-sm text-amber-800 dark:text-amber-300">
                                    <i class="fas fa-clock-rotate-left text-amber-600 dark:text-amber-400"></i>
                                    <span>Menunggu Verifikasi Pengurus RT</span>
                                </div>
                                <p class="text-[11.5px] sm:text-xs leading-relaxed text-amber-900/90 dark:text-amber-200/90">
                                    Pendaftaran akun atas nama <b>${pendingName}</b> ${pendingEmail ? '(' + pendingEmail + ')' : ''} ${pendingHouse ? 'untuk <b>' + pendingHouse + '</b>' : ''} telah kami terima dan saat ini <b>sedang dalam proses peninjauan oleh Pengurus RT</b>.
                                </p>
                            </div>

                            <div class="bg-slate-50 dark:bg-slate-800/70 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 space-y-2">
                                <p class="text-[11.5px] font-bold text-slate-800 dark:text-slate-100 flex items-center gap-1.5">
                                    <i class="fas fa-bullhorn text-indigo-500"></i> Silakan hubungi Pengurus RT untuk aktivasi:
                                </p>
                                <div class="p-2.5 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700/80 text-[11px] space-y-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-500 dark:text-slate-400">Wilayah:</span>
                                        <span class="font-bold text-slate-800 dark:text-slate-200">RT 02, RT 04, RT 05 / RW 09</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-500 dark:text-slate-400">WhatsApp Hotline:</span>
                                        <span class="font-black text-emerald-600 dark:text-emerald-400 font-mono">0812-3456-7890</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonColor: '#25D366',
                    cancelButtonColor: '#4f46e5',
                    confirmButtonText: '<i class="fab fa-whatsapp text-sm"></i> Hubungi Pengurus via WA',
                    cancelButtonText: '<i class="fas fa-check"></i> Mengerti & Tutup',
                    customClass: {
                        popup: 'rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900',
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const waMsg = encodeURIComponent(`Halo Pengurus RT, saya baru saja mendaftar akun di Portal Sistem RT atas nama ${pendingName} (${pendingEmail}). Mohon bantuannya untuk memverifikasi dan mengaktifkan akun saya. Terima kasih.`);
                        window.open('https://wa.me/6281234567890?text=' + waMsg, '_blank');
                    }
                });
            });
        </script>
    @endif
</body>
</html>
