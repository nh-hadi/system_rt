<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Dibatasi | Sistem RT</title>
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
    </style>
</head>
<body class="bg-slate-100 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white dark:bg-slate-900 rounded-xl p-6 sm:p-8 shadow-2xl border border-slate-200 dark:border-slate-800 text-center space-y-5">
        
        <!-- Icon Shield Alert -->
        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-rose-50 dark:bg-rose-950/50 text-rose-500 dark:text-rose-400 flex items-center justify-center text-3xl sm:text-4xl mx-auto border border-rose-200 dark:border-rose-800/60 shadow-lg shadow-rose-500/10 animate-pulse">
            <i class="fas fa-shield-halved"></i>
        </div>

        <div>
            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-rose-100 text-rose-800 dark:bg-rose-900/60 dark:text-rose-300">
                HTTP 403 • AKSES TERBATAS
            </span>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white mt-3">
                Izin Menu Tidak Tersedia
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-2 leading-relaxed">
                {{ $exception->getMessage() ?: 'Akun / role Anda saat ini tidak memiliki izin hak akses untuk membuka halaman ini.' }}
            </p>
        </div>

        <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-200/80 dark:border-slate-700/60 text-left text-xs space-y-1">
            <div class="flex items-center justify-between text-slate-600 dark:text-slate-300 font-semibold">
                <span>Role Akun Anda:</span>
                <span class="font-black text-indigo-600 dark:text-indigo-400">{{ Auth::user()->role ?? 'Tamu' }}</span>
            </div>
            <div class="text-[11px] text-slate-400 dark:text-slate-400 pt-1 border-t border-slate-200/60 dark:border-slate-700/60">
                <i class="fas fa-info-circle mr-1 text-amber-500"></i> Hubungi <b>Ketua RT / Administrator</b> jika Anda memerlukan akses ke fitur ini.
            </div>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row items-center gap-2.5">
            <button type="button" onclick="window.history.back()" class="w-full sm:flex-1 py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition-all">
                <i class="fas fa-arrow-left mr-1.5"></i> Kembali
            </button>
            <a href="{{ Auth::check() && Auth::user()->isWarga() ? route('portal-warga.index') : url('/') }}" class="w-full sm:flex-1 py-2.5 px-4 rounded-xl bg-[#2a2185] hover:bg-indigo-950 text-white text-xs font-black shadow-md transition-all text-center">
                <i class="fas fa-home mr-1.5"></i> Dashboard
            </a>
        </div>

    </div>

</body>
</html>
