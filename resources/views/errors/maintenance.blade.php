<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Sedang Maintenance - Sistem RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        @keyframes gear-rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .gear-spin {
            animation: gear-rotate 10s linear infinite;
        }
    </style>
</head>
<body class="bg-slate-100 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white dark:bg-slate-900 rounded-xl p-6 sm:p-8 shadow-2xl border border-slate-200 dark:border-slate-800 text-center space-y-5">
        
        <!-- Icon Wrench / Gear Animation -->
        <div class="relative w-20 h-20 mx-auto flex items-center justify-center">
            <div class="w-20 h-20 rounded-2xl bg-amber-50 dark:bg-amber-950/50 text-amber-500 dark:text-amber-400 flex items-center justify-center text-3xl border border-amber-200 dark:border-amber-800/60 shadow-lg shadow-amber-500/10">
                <i class="fas fa-wrench"></i>
            </div>
            <div class="absolute -bottom-1 -right-1 w-8 h-8 rounded-xl bg-[#2a2185] text-amber-300 flex items-center justify-center text-xs shadow-md border-2 border-white dark:border-slate-900 gear-spin">
                <i class="fas fa-gear"></i>
            </div>
        </div>

        <div>
            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-amber-100 text-amber-900 dark:bg-amber-900/60 dark:text-amber-300">
                STATUS • DALAM PEMELIHARAAN
            </span>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white mt-3">
                {{ $menuInfo['name'] ?? 'Modul Ini' }} Sedang Maintenance
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-2 leading-relaxed">
                Fitur ini sedang dalam perbaikan berkala atau peningkatan performa oleh Administrator RT. Akses sementara dibatasi hingga pemeliharaan selesai.
            </p>
        </div>

        <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-200/80 dark:border-slate-700/60 text-left text-xs space-y-1.5">
            <div class="flex items-center justify-between text-slate-600 dark:text-slate-300 font-semibold">
                <span>Modul Sistem:</span>
                <span class="font-black text-amber-600 dark:text-amber-400 flex items-center gap-1.5">
                    <i class="{{ $menuInfo['icon'] ?? 'fas fa-box' }}"></i>
                    {{ $menuInfo['name'] ?? 'Sistem RT' }}
                </span>
            </div>
            <div class="flex items-center justify-between text-slate-600 dark:text-slate-300 font-semibold">
                <span>Status Pemeliharaan:</span>
                <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 font-bold text-[10px]">Aktif Maintenance</span>
            </div>
            <div class="text-[11px] text-slate-400 dark:text-slate-400 pt-1.5 border-t border-slate-200/60 dark:border-slate-700/60">
                <i class="fas fa-circle-info mr-1 text-indigo-500"></i> Silakan coba kembali dalam beberapa saat. Menu lainnya tetap dapat digunakan normal.
            </div>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row items-center gap-2.5">
            <button type="button" onclick="window.history.back()" class="w-full sm:flex-1 py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition-all">
                <i class="fas fa-arrow-left mr-1.5"></i> Halaman Sebelumnya
            </button>
            <a href="{{ Auth::check() && Auth::user()->isWarga() ? route('portal-warga.index') : url('/') }}" class="w-full sm:flex-1 py-2.5 px-4 rounded-xl bg-[#2a2185] hover:bg-indigo-950 text-white text-xs font-black shadow-md transition-all text-center">
                <i class="fas fa-home mr-1.5"></i> Dashboard
            </a>
        </div>

    </div>

</body>
</html>
