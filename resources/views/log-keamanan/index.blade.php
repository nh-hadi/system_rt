<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Keamanan & Audit Login - Sistem RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
</head>
<body class="bg-slate-50 dark:bg-slate-950 min-h-screen text-slate-800 dark:text-slate-100 transition-colors">
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area -->
            <main class="content-area p-4 sm:p-6 w-full">
                <div class="w-full pb-12">
                    
                    <!-- Executive Security Shield Banner -->
                    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-2xl p-6 text-white shadow-xl mb-6 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden border border-slate-800">
                        <div class="relative z-10">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="px-2.5 py-0.5 bg-indigo-500/20 text-indigo-300 rounded-md text-[9px] font-black uppercase tracking-wider border border-indigo-400/30 backdrop-blur-md">
                                    AUDIT KEAMANAN CYBER RT
                                </span>
                                <span class="text-xs text-slate-300 font-semibold">• Pertahanan Berlapis (Defense-in-Depth)</span>
                            </div>
                            <h1 class="text-2xl font-black text-white uppercase tracking-tight flex items-center gap-2.5">
                                <i class="fas fa-shield-halved text-indigo-400"></i> Log Aktivitas Masuk & Audit Akses
                            </h1>
                            <p class="text-xs text-slate-300 font-medium mt-1">Pemantauan real-time setiap percobaan login, pencegahan bot, dan pelacakan alamat IP.</p>
                        </div>

                        <div class="flex items-center gap-3 relative z-10">
                            @if ($logs->count() > 0)
                                <button type="button" onclick="confirmClearLogs()" class="px-4 py-2.5 bg-rose-600/20 hover:bg-rose-600/30 text-rose-300 border border-rose-500/30 rounded-xl font-bold text-xs uppercase tracking-wider transition-all flex items-center gap-2 active:scale-95">
                                    <i class="fas fa-trash-can text-xs"></i> Bersihkan Log
                                </button>
                            @endif
                            <a href="{{ route('log-keamanan.index') }}" class="px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-xl font-bold text-xs uppercase tracking-wider transition-all flex items-center gap-2">
                                <i class="fas fa-rotate text-xs"></i> Segarkan Data
                            </a>
                        </div>

                        <!-- Ambient Glow -->
                        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
                    </div>



                    <!-- 4 Security Summary KPI Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <!-- Total Percobaan -->
                        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/90 dark:border-slate-800 shadow-sm flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Percobaan</span>
                                <span class="text-2xl font-black text-slate-800 dark:text-white mt-1 block">{{ number_format($totalAttempts) }}</span>
                                <span class="text-[10px] text-slate-500 mt-0.5 block">Seluruh upaya autentikasi</span>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-600/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-xl border border-indigo-100 dark:border-indigo-500/20">
                                <i class="fas fa-fingerprint"></i>
                            </div>
                        </div>

                        <!-- Login Berhasil -->
                        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/90 dark:border-slate-800 shadow-sm flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider block">Login Berhasil</span>
                                <span class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1 block">{{ number_format($totalSuccess) }}</span>
                                <span class="text-[10px] text-slate-500 mt-0.5 block">Tingkat sukses: {{ $successRate }}%</span>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-600/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl border border-emerald-100 dark:border-emerald-500/20">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>

                        <!-- Kredensial Salah -->
                        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/90 dark:border-slate-800 shadow-sm flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider block">Kredensial Salah</span>
                                <span class="text-2xl font-black text-amber-600 dark:text-amber-400 mt-1 block">{{ number_format($totalFailed) }}</span>
                                <span class="text-[10px] text-slate-500 mt-0.5 block">Sandi atau email keliru</span>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-600/20 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl border border-amber-100 dark:border-amber-500/20">
                                <i class="fas fa-key"></i>
                            </div>
                        </div>

                        <!-- Ancaman Diblokir -->
                        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/90 dark:border-slate-800 shadow-sm flex items-center justify-between">
                            <div>
                                <span class="text-[11px] font-bold text-rose-600 dark:text-rose-400 uppercase tracking-wider block">Ancaman Diblokir</span>
                                <span class="text-2xl font-black text-rose-600 dark:text-rose-400 mt-1 block">{{ number_format($totalBlocked) }}</span>
                                <span class="text-[10px] text-slate-500 mt-0.5 block">Bot / Brute force tertangkap</span>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-600/20 text-rose-600 dark:text-rose-400 flex items-center justify-center text-xl border border-rose-100 dark:border-rose-500/20">
                                <i class="fas fa-ban"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Search & Filter Controls -->
                    <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 border border-slate-200/90 dark:border-slate-800 shadow-sm mb-6">
                        <form method="GET" action="{{ route('log-keamanan.index') }}" class="flex flex-col md:flex-row items-center gap-3">
                            <!-- Search Query Input -->
                            <div class="relative flex-1 w-full">
                                <i class="fas fa-search absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                                <input 
                                    type="text" 
                                    name="q" 
                                    value="{{ request('q') }}" 
                                    placeholder="Cari berdasarkan alamat email, IP, atau perangkat..." 
                                    class="w-full pl-9 pr-4 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl text-xs sm:text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                >
                            </div>

                            <!-- Filter by Status -->
                            <div class="w-full md:w-56">
                                <select 
                                    name="status" 
                                    onchange="this.form.submit()" 
                                    class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                >
                                    <option value="">Semua Status Keamanan</option>
                                    <option value="SUCCESS" {{ request('status') == 'SUCCESS' ? 'selected' : '' }}>✅ Berhasil (SUCCESS)</option>
                                    <option value="FAILED_CREDENTIALS" {{ request('status') == 'FAILED_CREDENTIALS' ? 'selected' : '' }}>⚠️ Kredensial Salah</option>
                                    <option value="RATE_LIMITED" {{ request('status') == 'RATE_LIMITED' ? 'selected' : '' }}>🛑 Terkunci (Rate Limited)</option>
                                    <option value="BOT_DETECTED" {{ request('status') == 'BOT_DETECTED' ? 'selected' : '' }}>🤖 Bot Trap Terdeteksi</option>
                                    <option value="CAPTCHA_FAILED" {{ request('status') == 'CAPTCHA_FAILED' ? 'selected' : '' }}>🔢 Captcha Salah</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full md:w-auto px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition-all shrink-0">
                                <i class="fas fa-filter mr-1"></i> Terapkan
                            </button>

                            @if(request('q') || request('status'))
                                <a href="{{ route('log-keamanan.index') }}" class="w-full md:w-auto px-3 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-xl text-xs font-bold transition-all text-center shrink-0">
                                    Reset
                                </a>
                            @endif
                        </form>
                    </div>

                    <!-- Security Log Table -->
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        <th class="py-3 px-4">Waktu (WIB)</th>
                                        <th class="py-3 px-4">Email / Akun</th>
                                        <th class="py-3 px-4">Status</th>
                                        <th class="py-3 px-4">Alamat IP</th>
                                        <th class="py-3 px-4">Perangkat & Browser</th>
                                        <th class="py-3 px-4">Keterangan Audit</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60 text-xs">
                                    @forelse ($logs as $log)
                                        <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30 transition-colors">
                                            <!-- Waktu -->
                                            <td class="py-3.5 px-4 whitespace-nowrap font-mono text-slate-600 dark:text-slate-400">
                                                <i class="far fa-clock text-slate-400 mr-1 text-[11px]"></i>
                                                {{ $log->attempted_at ? $log->attempted_at->format('d M Y, H:i:s') : '-' }}
                                            </td>

                                            <!-- Email -->
                                            <td class="py-3.5 px-4 font-bold text-slate-800 dark:text-white">
                                                {{ $log->email ?: '(Anonim)' }}
                                            </td>

                                            <!-- Status Badge -->
                                            <td class="py-3.5 px-4 whitespace-nowrap">
                                                @if ($log->status === 'SUCCESS')
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                        BERHASIL
                                                    </span>
                                                @elseif ($log->status === 'FAILED_CREDENTIALS')
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-500/20">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                        SANDI SALAH
                                                    </span>
                                                @elseif ($log->status === 'RATE_LIMITED')
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-500/20">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                        RATE LIMITED
                                                    </span>
                                                @elseif ($log->status === 'BOT_DETECTED')
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-purple-50 dark:bg-purple-500/15 text-purple-700 dark:text-purple-400 border border-purple-200 dark:border-purple-500/20">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                                        BOT TRAP
                                                    </span>
                                                @elseif ($log->status === 'CAPTCHA_FAILED')
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-orange-50 dark:bg-orange-500/15 text-orange-700 dark:text-orange-400 border border-orange-200 dark:border-orange-500/20">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                                                        CAPTCHA SALAH
                                                    </span>
                                                @else
                                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                                        {{ $log->status }}
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- IP Address -->
                                            <td class="py-3.5 px-4 font-mono text-slate-600 dark:text-slate-400 whitespace-nowrap">
                                                {{ $log->ip_address == '::1' ? '127.0.0.1 (Localhost)' : $log->ip_address }}
                                            </td>

                                            <!-- Device -->
                                            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300">
                                                <span class="px-2 py-0.5 bg-slate-100 dark:bg-slate-800 rounded-md text-[11px] font-medium">
                                                    {{ $log->device_info ?: 'Unknown' }}
                                                </span>
                                            </td>

                                            <!-- Reason / Description -->
                                            <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400 text-xs">
                                                {{ $log->failure_reason ?: '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-12 text-slate-400">
                                                <div class="w-14 h-14 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center text-xl mx-auto mb-3">
                                                    <i class="fas fa-shield-cat"></i>
                                                </div>
                                                <span class="font-bold text-sm block text-slate-600 dark:text-slate-300">Belum Ada Catatan Log Keamanan</span>
                                                <span class="text-xs text-slate-400 mt-1 block">Seluruh percobaan login yang masuk akan otomatis tercatat di sini.</span>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination Links -->
                        @if ($logs->hasPages())
                            <div class="p-4 border-t border-slate-200 dark:border-slate-800">
                                {{ $logs->links() }}
                            </div>
                        @endif
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Log -->
    <div id="clearLogModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4 hidden">
        <div class="bg-white dark:bg-slate-900 max-w-md w-full rounded-2xl p-6 relative border border-slate-200 dark:border-slate-800 shadow-2xl">
            <div class="w-12 h-12 rounded-2xl bg-rose-100 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 flex items-center justify-center text-xl mb-4 border border-rose-200 dark:border-rose-900/40">
                <i class="fas fa-triangle-exclamation"></i>
            </div>
            <h3 class="text-lg font-black text-slate-900 dark:text-white">Bersihkan Riwayat Log Keamanan?</h3>
            <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                Tindakan ini akan menghapus seluruh rekaman audit login terdahulu. Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" onclick="closeClearModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-bold transition-all">
                    Batal
                </button>
                <form action="{{ route('log-keamanan.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition-all">
                        Ya, Bersihkan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function confirmClearLogs() {
            document.getElementById('clearLogModal').classList.remove('hidden');
        }
        function closeClearModal() {
            document.getElementById('clearLogModal').classList.add('hidden');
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
</body>
</html>
