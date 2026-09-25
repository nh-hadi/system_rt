<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Notifikasi & Verifikasi - Sistem RT</title>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    <style>
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .bg-navy-main { background-color: #2a2185; }
        .bg-navy-hover:hover { background-color: #1e176b; }
        .text-navy-main { color: #2a2185; }
        .border-navy-main { border-color: #2a2185; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 min-h-screen text-slate-800 dark:text-slate-100 transition-colors">
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full min-h-screen flex flex-col">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area (Full Screen & Nyambung Tema Sidebar #2a2185) -->
            <main class="content-area p-3 sm:p-4 lg:p-5 w-full flex-1">
                <div class="w-full pb-16">
                    
                    <!-- Header Ringkas & Clean (Senada Tema Admin #2a2185) -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <div>
                            <h1 class="text-lg sm:text-xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
                                <span class="w-7 h-7 rounded-md bg-[#2a2185]/10 dark:bg-[#2a2185]/30 text-[#2a2185] dark:text-indigo-300 flex items-center justify-center text-xs border border-[#2a2185]/20 shadow-sm">
                                    <i class="fas fa-bell"></i>
                                </span>
                                <span>Pusat Notifikasi</span>
                            </h1>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                Pantau aktivitas sistem, konfirmasi setoran iuran, dan persetujuan akun warga.
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            @if ($totalUnread > 0)
                                <form action="{{ route('notifikasi.mark-all') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-[#2a2185]/10 hover:bg-[#2a2185]/20 dark:bg-[#2a2185]/30 text-[#2a2185] dark:text-indigo-300 rounded-md font-bold text-xs transition-all flex items-center gap-1.5 border border-[#2a2185]/20 shadow-sm">
                                        <i class="fas fa-check-double text-xs"></i> Tandai Semua Dibaca
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <!-- Floating Toast Alert Melayang -->
                    @if (session('success') || session('error') || session('warning'))
                        <div id="floating-toast" class="fixed top-5 right-5 z-[9999] max-w-sm sm:max-w-md w-full animate-in fade-in slide-in-from-top-4 duration-300 transition-all">
                            <div class="bg-slate-900/95 text-white backdrop-blur-md rounded-lg p-3 shadow-xl border border-[#2a2185]/40 flex items-start justify-between gap-3">
                                <div class="flex items-start gap-2.5">
                                    @if (session('error'))
                                        <div class="w-7 h-7 rounded-md bg-rose-500/20 text-rose-400 flex items-center justify-center text-sm shrink-0 border border-rose-500/30">
                                            <i class="fas fa-times-circle"></i>
                                        </div>
                                    @elseif (session('warning'))
                                        <div class="w-7 h-7 rounded-md bg-amber-500/20 text-amber-400 flex items-center justify-center text-sm shrink-0 border border-amber-500/30">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                    @else
                                        <div class="w-7 h-7 rounded-md bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-sm shrink-0 border border-emerald-500/30">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="text-[10px] font-black uppercase tracking-wider text-indigo-300">Pemberitahuan Sistem</h4>
                                        <p class="text-xs font-bold text-slate-100 mt-0.5 leading-snug">
                                            {{ session('success') ?? (session('error') ?? session('warning')) }}
                                        </p>
                                    </div>
                                </div>
                                <button onclick="dismissToast()" class="w-5 h-5 rounded text-slate-400 hover:text-white hover:bg-slate-800 flex items-center justify-center text-xs transition-colors shrink-0">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <script>
                            function dismissToast() {
                                const toast = document.getElementById('floating-toast');
                                if (toast) {
                                    toast.style.opacity = '0';
                                    toast.style.transform = 'translateY(-10px)';
                                    setTimeout(() => toast.remove(), 300);
                                }
                            }
                            setTimeout(() => {
                                dismissToast();
                            }, 4000);
                        </script>
                    @endif

                    <!-- ========================================================================= -->
                    <!-- 2 PANEL UTAMA: 1. PERLU TINDAKAN (DEFAULT) | 2. RIWAYAT & SELESAI -->
                    <!-- ========================================================================= -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 mb-4 bg-slate-200/70 dark:bg-slate-900 p-1.5 rounded-xl border border-slate-200 dark:border-slate-800">
                        <!-- Panel 1: Perlu Tindakan / Antrean -->
                        <a href="{{ route('notifikasi.index', ['filter' => 'pending']) }}" 
                           class="flex-1 py-2.5 px-4 rounded-lg font-bold text-xs sm:text-sm transition-all flex items-center justify-center gap-2.5 {{ in_array($filter, ['pending', 'akun_baru', 'iuran', 'unread']) ? 'bg-[#2a2185] text-white shadow-md shadow-[#2a2185]/20' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                            <i class="fas fa-bolt-lightning text-amber-300"></i>
                            <span>Perlu Tindakan / Belum Selesai</span>
                            @if($totalPerluTindakan > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ in_array($filter, ['pending', 'akun_baru', 'iuran', 'unread']) ? 'bg-amber-400 text-slate-950' : 'bg-rose-500 text-white' }} animate-pulse">
                                    {{ $totalPerluTindakan }}
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300">0</span>
                            @endif
                        </a>

                        <!-- Panel 2: Riwayat Aktivitas & Selesai -->
                        <a href="{{ route('notifikasi.index', ['filter' => 'riwayat']) }}" 
                           class="flex-1 py-2.5 px-4 rounded-lg font-bold text-xs sm:text-sm transition-all flex items-center justify-center gap-2.5 {{ in_array($filter, ['riwayat', 'semua']) ? 'bg-[#2a2185] text-white shadow-md shadow-[#2a2185]/20' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                            <i class="fas fa-clock-rotate-left text-indigo-300"></i>
                            <span>Riwayat & Notifikasi Selesai</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ in_array($filter, ['riwayat', 'semua']) ? 'bg-white/20 text-white' : 'bg-slate-300 dark:bg-slate-800 text-slate-700 dark:text-slate-300' }}">
                                {{ $totalAll }}
                            </span>
                        </a>
                    </div>

                    <!-- ========================================================================= -->
                    <!-- PANEL 1 CONTENT: PERLU TINDAKAN (filter = pending, akun_baru, iuran, unread) -->
                    <!-- ========================================================================= -->
                    @if (in_array($filter, ['pending', 'akun_baru', 'iuran', 'unread']))
                        <!-- Sub-Filter Pills -->
                        <div class="flex flex-wrap items-center gap-2 mb-4">
                            <a href="{{ route('notifikasi.index', ['filter' => 'pending']) }}" 
                               class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 border {{ $filter === 'pending' ? 'bg-slate-900 text-white border-slate-900 dark:bg-white dark:text-slate-900 shadow-sm' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border-slate-200 dark:border-slate-800 hover:border-slate-400' }}">
                                <i class="fas fa-layer-group"></i> Semua Antrean ({{ $totalPerluTindakan }})
                            </a>

                            <a href="{{ route('notifikasi.index', ['filter' => 'akun_baru']) }}" 
                               class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 border {{ $filter === 'akun_baru' ? 'bg-[#2a2185] text-white border-[#2a2185] shadow-sm' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border-slate-200 dark:border-slate-800 hover:border-[#2a2185]/50' }}">
                                <i class="fas fa-user-plus text-indigo-400"></i> Pendaftaran Akun ({{ $totalPendingUser }})
                            </a>

                            <a href="{{ route('notifikasi.index', ['filter' => 'iuran']) }}" 
                               class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 border {{ $filter === 'iuran' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border-slate-200 dark:border-slate-800 hover:border-emerald-500' }}">
                                <i class="fas fa-wallet text-emerald-500"></i> Setoran Iuran ({{ $totalPendingIuran }})
                            </a>

                            <a href="{{ route('notifikasi.index', ['filter' => 'unread']) }}" 
                               class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 border {{ $filter === 'unread' ? 'bg-rose-600 text-white border-rose-600 shadow-sm' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border-slate-200 dark:border-slate-800 hover:border-rose-500' }}">
                                <i class="fas fa-envelope-open-text text-rose-500"></i> Pesan Belum Dibaca ({{ $totalUnread }})
                            </a>
                        </div>

                        <!-- 1. SEKSI PENDAFTARAN AKUN WARGA BARU -->
                        @if ($filter === 'pending' || $filter === 'akun_baru')
                            @if ($newUsers->count() > 0)
                                <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden mb-5 w-full">
                                    <div class="p-3.5 sm:p-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3 bg-gradient-to-r from-[#2a2185]/10 via-[#2a2185]/5 to-transparent dark:from-[#2a2185]/20">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-[#2a2185] text-white flex items-center justify-center text-xs shadow-sm">
                                                <i class="fas fa-user-shield"></i>
                                            </div>
                                            <div>
                                                <h2 class="text-xs sm:text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">
                                                    Pendaftaran & Verifikasi Akun Warga Baru
                                                </h2>
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Verifikasi identitas warga untuk memberikan akses resmi ke Portal RT.
                                                </p>
                                            </div>
                                        </div>
                                        <span class="px-2.5 py-1 bg-[#2a2185]/15 text-[#2a2185] dark:text-indigo-300 font-black text-[11px] rounded-lg border border-[#2a2185]/20">
                                            {{ $newUsers instanceof \Illuminate\Pagination\LengthAwarePaginator ? $newUsers->total() : $newUsers->count() }} Menunggu
                                        </span>
                                    </div>

                                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                                        @foreach ($newUsers as $u)
                                            <div class="p-3.5 sm:p-4 transition-all hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
                                                    <!-- Info Akun Warga -->
                                                    <div class="flex items-start gap-3">
                                                        <div class="w-10 h-10 rounded-xl bg-[#2a2185]/10 dark:bg-[#2a2185]/30 text-[#2a2185] dark:text-indigo-300 flex items-center justify-center text-xs font-black shrink-0 border border-[#2a2185]/20 shadow-sm">
                                                            {{ strtoupper(substr($u->name, 0, 2)) }}
                                                        </div>
                                                        <div>
                                                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                                                <span class="px-2 py-0.5 rounded text-[9.5px] font-black uppercase bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-300 inline-flex items-center gap-1">
                                                                    <i class="fas fa-clock"></i> MENUNGGU PERSETUJUAN
                                                                </span>
                                                                <span class="text-[11px] text-slate-400 font-mono">
                                                                    Mendaftar: {{ $u->created_at ? $u->created_at->translatedFormat('d M Y, H:i') : '-' }}
                                                                </span>
                                                            </div>

                                                            <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                                                {{ $u->name }}
                                                                <span class="text-xs font-normal text-slate-400 font-mono">({{ $u->email }})</span>
                                                            </h3>

                                                            <div class="flex flex-wrap items-center gap-y-1 gap-x-3 text-[11px] text-slate-500 dark:text-slate-400 mt-1.5">
                                                                <span><i class="fas fa-home text-[#2a2185] dark:text-indigo-400 mr-1"></i> Blok: <strong>{{ $u->house_number ?? ($u->warga?->kartuKeluarga?->house_number ?? '-') }}</strong></span>
                                                                <span><i class="fas fa-id-card text-[#2a2185] dark:text-indigo-400 mr-1"></i> NIK: <strong class="font-mono text-[#2a2185] dark:text-indigo-300">{{ $u->nik ?? ($u->warga?->nik ?? '-') }}</strong></span>
                                                                <span><i class="fab fa-whatsapp text-emerald-500 mr-1"></i> {{ $u->phone ?? ($u->warga?->phone ?? '-') }}</span>
                                                                @if($u->warga)
                                                                    <span class="text-emerald-600 dark:text-emerald-400 font-bold"><i class="fas fa-check-circle"></i> Sensus Cocok</span>
                                                                @else
                                                                    <span class="text-amber-600 dark:text-amber-400 font-bold"><i class="fas fa-user-tag"></i> Warga Baru</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Tombol Aksi Detail & Konfirmasi -->
                                                    <div class="flex flex-wrap items-center gap-2 lg:justify-end shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100 dark:border-slate-800">
                                                        <!-- Tombol Lihat Data Lengkap (Modal Responsif Diperbesar) -->
                                                        <button onclick="previewAkunWarga('{{ addslashes($u->name) }}', '{{ addslashes($u->email) }}', '{{ addslashes($u->nik ?? ($u->warga?->nik ?? '')) }}', '{{ addslashes($u->phone ?? ($u->warga?->phone ?? '')) }}', '{{ addslashes($u->house_number ?? ($u->warga?->kartuKeluarga?->house_number ?? '')) }}', '{{ addslashes($u->warga?->kartuKeluarga?->residence_status ?? 'Warga Tetap') }}', '{{ addslashes($u->warga?->birthdate ? $u->warga->birthdate->translatedFormat('d F Y') : '-') }}', '{{ addslashes($u->status ?? 'Pending') }}', {{ $u->warga ? 'true' : 'false' }})" 
                                                                class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-[#2a2185]/10 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 hover:text-[#2a2185] dark:text-slate-200 text-xs font-bold transition-all flex items-center gap-1.5 border border-slate-200 dark:border-slate-700 shadow-sm">
                                                            <i class="fas fa-id-badge text-[#2a2185] dark:text-indigo-400"></i> Rincian Data
                                                        </button>

                                                        <!-- Tombol Tolak & Hapus -->
                                                        <button onclick="openTolakModal('{{ route('notifikasi.tolak-akun', $u->id) }}', 'akun', '{{ addslashes($u->name) }}')" 
                                                                class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/30 dark:hover:bg-rose-900/50 text-rose-600 dark:text-rose-300 text-xs font-bold transition-all flex items-center gap-1 border border-rose-200 dark:border-rose-800/40">
                                                            <i class="fas fa-times"></i> Tolak
                                                        </button>

                                                        <!-- Tombol Konfirmasi Akun (Navy #2a2185) -->
                                                        <form id="form-verif-akun-{{ $u->id }}" action="{{ route('notifikasi.verifikasi-akun', $u->id) }}" method="POST">
                                                            @csrf
                                                            <button type="button" onclick="confirmVerifikasiAkun('form-verif-akun-{{ $u->id }}', '{{ addslashes($u->name) }}', '{{ addslashes($u->house_number ?? ($u->warga?->kartuKeluarga?->house_number ?? '')) }}')" class="px-3.5 py-1.5 rounded-lg bg-[#2a2185] hover:bg-[#1e176b] text-white text-xs font-bold transition-all flex items-center gap-1 shadow-sm">
                                                                <i class="fas fa-user-check"></i> Konfirmasi Akun
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if ($newUsers instanceof \Illuminate\Pagination\LengthAwarePaginator && $newUsers->hasPages())
                                        <div class="p-3 border-t border-slate-100 dark:border-slate-800">
                                            {{ $newUsers->links() }}
                                        </div>
                                    @endif
                                </div>
                            @elseif ($filter === 'akun_baru')
                                <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-8 text-center mb-5">
                                    <div class="w-12 h-12 rounded-xl bg-[#2a2185]/10 text-[#2a2185] dark:text-indigo-300 flex items-center justify-center text-xl mx-auto mb-3">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200">Tidak Ada Pendaftaran Akun yang Tertunda</h4>
                                    <p class="text-xs text-slate-400 mt-1">Seluruh permohonan pendaftaran akun warga telah diproses.</p>
                                </div>
                            @endif
                        @endif

                        <!-- 2. SEKSI KONFIRMASI PEMBAYARAN IURAN WARGA -->
                        @if ($filter === 'pending' || $filter === 'iuran')
                            @if ($pendingPayments->count() > 0)
                                <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden mb-5 w-full">
                                    <div class="p-3.5 sm:p-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3 bg-gradient-to-r from-emerald-500/10 via-emerald-500/5 to-transparent dark:from-emerald-950/30">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs shadow-sm">
                                                <i class="fas fa-receipt"></i>
                                            </div>
                                            <div>
                                                <h2 class="text-xs sm:text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">
                                                    Antrean Konfirmasi Setoran Iuran Warga
                                                </h2>
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Verifikasi bukti transfer sebelum nominal dibukukan ke Kas RT.
                                                </p>
                                            </div>
                                        </div>
                                        <span class="px-2.5 py-1 bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-black text-[11px] rounded-lg border border-emerald-300 dark:border-emerald-800">
                                            {{ $pendingPayments instanceof \Illuminate\Pagination\LengthAwarePaginator ? $pendingPayments->total() : $pendingPayments->count() }} Menunggu
                                        </span>
                                    </div>

                                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                                        @foreach ($pendingPayments as $pem)
                                            <div class="p-3.5 sm:p-4 transition-all hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
                                                    <!-- Info Pembayaran -->
                                                    <div class="flex items-start gap-3">
                                                        <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-300 flex items-center justify-center text-base shrink-0 shadow-sm border border-emerald-200 dark:border-emerald-800">
                                                            <i class="fas fa-money-bill-wave"></i>
                                                        </div>
                                                        <div>
                                                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                                                <span class="px-2 py-0.5 rounded text-[9.5px] font-black uppercase bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-300 inline-flex items-center gap-1">
                                                                    <i class="fas fa-clock"></i> PENDING VERIFIKASI
                                                                </span>
                                                                <span class="text-[11px] font-bold text-slate-400 font-mono">
                                                                    {{ $pem->payment_date ? \Carbon\Carbon::parse($pem->payment_date)->translatedFormat('d M Y') : '-' }}
                                                                </span>
                                                            </div>

                                                            <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">
                                                                {{ $pem->kartuKeluarga?->kepalaKeluarga?->name ?? ($pem->warga?->name ?? 'Warga RT') }}
                                                            </h3>

                                                            <div class="flex flex-wrap items-center gap-y-1 gap-x-3 text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                                                                <span><i class="fas fa-home text-[#2a2185] dark:text-indigo-400 mr-1"></i> Blok: <strong>{{ $pem->kartuKeluarga?->house_number ?? '-' }}</strong></span>
                                                                <span><i class="fas fa-layer-group text-[#2a2185] dark:text-indigo-400 mr-1"></i> {{ $pem->iuran?->title ?? 'Iuran RT' }}</span>
                                                                <span><i class="fas fa-calendar-alt text-amber-500 mr-1"></i> Periode: <strong>{{ $pem->period_month }}</strong></span>
                                                                <span><i class="fas fa-credit-card text-emerald-500 mr-1"></i> {{ $pem->payment_method ?? 'Transfer' }}</span>
                                                            </div>

                                                            <div class="mt-2 flex items-center gap-2">
                                                                <span class="text-[11px] font-bold text-slate-400 uppercase">Nominal Setoran:</span>
                                                                <span class="text-sm sm:text-base font-black text-emerald-600 dark:text-emerald-400 font-mono bg-emerald-50 dark:bg-emerald-950/40 px-2.5 py-0.5 rounded-lg border border-emerald-200/80 dark:border-emerald-800/60">
                                                                    Rp {{ number_format($pem->amount_paid, 0, ',', '.') }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Tombol Aksi Bukti & Konfirmasi -->
                                                    <div class="flex flex-wrap items-center gap-2 lg:justify-end shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100 dark:border-slate-800">
                                                        @if ($pem->proof_file)
                                                            <button onclick="previewBukti('{{ asset('storage/' . $pem->proof_file) }}', 'Bukti Transfer - {{ $pem->kartuKeluarga?->kepalaKeluarga?->name }}')" 
                                                                    class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-[#2a2185]/10 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 hover:text-[#2a2185] dark:text-slate-200 text-xs font-bold transition-all flex items-center gap-1.5 border border-slate-200 dark:border-slate-700 shadow-sm">
                                                                <i class="fas fa-image text-[#2a2185] dark:text-indigo-400"></i> Lihat Bukti
                                                            </button>
                                                        @else
                                                            <span class="text-[11px] text-slate-400 italic px-2 py-1">Tanpa lampiran</span>
                                                        @endif

                                                        <!-- Tombol Tolak -->
                                                        <button onclick="openTolakModal('{{ route('notifikasi.tolak-pembayaran', $pem->id) }}', 'pembayaran', '{{ $pem->kartuKeluarga?->kepalaKeluarga?->name }} ({{ $pem->iuran?->title }})')" 
                                                                class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/30 dark:hover:bg-rose-900/50 text-rose-600 dark:text-rose-300 text-xs font-bold transition-all flex items-center gap-1 border border-rose-200 dark:border-rose-800/40">
                                                            <i class="fas fa-times"></i> Tolak
                                                        </button>

                                                        <!-- Tombol Konfirmasi -->
                                                        <form id="form-verif-iuran-{{ $pem->id }}" action="{{ route('notifikasi.verifikasi-pembayaran', $pem->id) }}" method="POST">
                                                            @csrf
                                                            <button type="button" onclick="confirmVerifikasiPembayaran('form-verif-iuran-{{ $pem->id }}', '{{ addslashes($pem->kartuKeluarga?->kepalaKeluarga?->name ?? 'Warga') }}', 'Rp {{ number_format($pem->amount_paid, 0, ',', '.') }}', '{{ addslashes($pem->iuran?->title ?? 'Iuran') }}')" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all flex items-center gap-1 shadow-sm">
                                                                <i class="fas fa-check-double"></i> Konfirmasi Bayar
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if ($pendingPayments instanceof \Illuminate\Pagination\LengthAwarePaginator && $pendingPayments->hasPages())
                                        <div class="p-3 border-t border-slate-100 dark:border-slate-800">
                                            {{ $pendingPayments->links() }}
                                        </div>
                                    @endif
                                </div>
                            @elseif ($filter === 'iuran')
                                <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-8 text-center mb-5">
                                    <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-500 flex items-center justify-center text-xl mx-auto mb-3">
                                        <i class="fas fa-check-double"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200">Semua Pembayaran Telah Selesai Dikonfirmasi</h4>
                                    <p class="text-xs text-slate-400 mt-1">Tidak ada setoran iuran warga yang tertunda saat ini.</p>
                                </div>
                            @endif
                        @endif

                        <!-- 3. SEKSI NOTIFIKASI/PESAN SISTEM BELUM DIBACA -->
                        @if ($filter === 'pending' || $filter === 'unread')
                            @php
                                $unreadItems = ($filter === 'unread') ? $notifications : $unreadNotifs;
                            @endphp
                            @if ($unreadItems->count() > 0)
                                <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden mb-5 w-full">
                                    <div class="p-3.5 sm:p-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3 bg-gradient-to-r from-rose-500/10 via-rose-500/5 to-transparent dark:from-rose-950/30">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-rose-600 text-white flex items-center justify-center text-xs shadow-sm">
                                                <i class="fas fa-envelope-open-text"></i>
                                            </div>
                                            <div>
                                                <h2 class="text-xs sm:text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">
                                                    Pemberitahuan Sistem Belum Dibaca
                                                </h2>
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Pesan, permohonan surat, dan peringatan sistem terbaru.
                                                </p>
                                            </div>
                                        </div>
                                        <span class="px-2.5 py-1 bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 font-black text-[11px] rounded-lg border border-rose-300 dark:border-rose-800">
                                            {{ $unreadItems instanceof \Illuminate\Pagination\LengthAwarePaginator ? $unreadItems->total() : $unreadItems->count() }} Belum Dibaca
                                        </span>
                                    </div>

                                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                                        @foreach ($unreadItems as $notif)
                                            <div class="p-3.5 sm:p-4 transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40 bg-rose-50/20 dark:bg-rose-950/10">
                                                <div class="flex items-start justify-between gap-3">
                                                    <div class="flex items-start gap-3 min-w-0">
                                                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs shrink-0 shadow-sm
                                                            @if($notif->type === 'pesan') bg-[#2a2185]/10 text-[#2a2185] dark:bg-indigo-900/40 dark:text-indigo-300
                                                            @elseif($notif->type === 'iuran') bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300
                                                            @elseif($notif->type === 'akun_baru') bg-[#3a31a5]/10 text-[#3a31a5] dark:bg-indigo-900/40 dark:text-indigo-300
                                                            @elseif($notif->type === 'surat') bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300
                                                            @else bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 @endif">
                                                            <i class="{{ $notif->icon ?: 'fas fa-bell' }}"></i>
                                                        </div>

                                                        <div class="min-w-0 flex-1">
                                                            <div class="flex items-center gap-2 mb-1">
                                                                <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">
                                                                    {{ $notif->title }}
                                                                </h3>
                                                                <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0 animate-ping"></span>
                                                            </div>
                                                            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                                                                {{ $notif->message }}
                                                            </p>
                                                            <span class="text-[10px] text-slate-400 font-mono mt-1.5 block">
                                                                <i class="far fa-clock text-[10px] mr-1"></i> {{ $notif->created_at ? $notif->created_at->diffForHumans() : '' }}
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div class="flex items-center gap-1.5 shrink-0">
                                                        @if ($notif->action_url)
                                                            <a href="{{ route('notifikasi.read', $notif->id) }}" class="px-3 py-1.5 bg-[#2a2185] text-white text-xs font-bold rounded-lg transition-all flex items-center gap-1 shadow-sm">
                                                                <span>Buka</span>
                                                                <i class="fas fa-arrow-right text-[10px]"></i>
                                                            </a>
                                                        @else
                                                            <a href="{{ route('notifikasi.read', $notif->id) }}" class="px-2.5 py-1.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-emerald-600 text-xs font-bold rounded-lg transition-colors" title="Tandai Sudah Dibaca">
                                                                <i class="fas fa-check"></i>
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if ($unreadItems instanceof \Illuminate\Pagination\LengthAwarePaginator && $unreadItems->hasPages())
                                        <div class="p-3 border-t border-slate-100 dark:border-slate-800">
                                            {{ $unreadItems->links() }}
                                        </div>
                                    @endif
                                </div>
                            @elseif ($filter === 'unread')
                                <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-8 text-center mb-5">
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center text-xl mx-auto mb-3">
                                        <i class="fas fa-envelope-open"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200">Tidak Ada Pesan Baru</h4>
                                    <p class="text-xs text-slate-400 mt-1">Semua notifikasi sistem telah Anda baca.</p>
                                </div>
                            @endif
                        @endif

                        <!-- Empty State Jika filter pending dan benar-benar tidak ada antrean -->
                        @if ($filter === 'pending' && $totalPerluTindakan === 0)
                            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-10 text-center shadow-sm mb-6">
                                <div class="w-16 h-16 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-500 dark:text-emerald-400 flex items-center justify-center text-3xl mx-auto mb-4 border border-emerald-100 dark:border-emerald-900/60 shadow-inner">
                                    <i class="fas fa-circle-check"></i>
                                </div>
                                <h3 class="text-base sm:text-lg font-black text-slate-900 dark:text-white">Semua Beres! Tidak Ada Antrean</h3>
                                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1.5 max-w-md mx-auto">
                                    Tidak ada pendaftaran akun, konfirmasi setoran iuran, atau notifikasi baru yang memerlukan tindakan saat ini.
                                </p>
                                <div class="mt-5">
                                    <a href="{{ route('notifikasi.index', ['filter' => 'riwayat']) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold rounded-xl transition-all">
                                        <i class="fas fa-clock-rotate-left"></i> Lihat Riwayat Notifikasi Selesai
                                    </a>
                                </div>
                            </div>
                        @endif

                    <!-- ========================================================================= -->
                    <!-- PANEL 2 CONTENT: RIWAYAT & NOTIFIKASI SELESAI (filter = riwayat, semua) -->
                    <!-- ========================================================================= -->
                    @else
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden mb-6 w-full">
                            <!-- Header Panel Riwayat -->
                            <div class="p-3.5 sm:p-4 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gradient-to-r from-[#2a2185]/10 via-slate-50 to-transparent dark:from-[#2a2185]/20 dark:via-slate-900">
                                <div>
                                    <h2 class="text-xs sm:text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight flex items-center gap-2">
                                        <i class="fas fa-history text-[#2a2185] dark:text-indigo-400"></i> Riwayat Lengkap & Notifikasi Sistem
                                    </h2>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                        Rekam jejak seluruh persetujuan akun, konfirmasi setoran, penolakan, pengumuman, dan surat resmi RT.
                                    </p>
                                </div>
                                <span class="px-2.5 py-1 bg-[#2a2185]/10 dark:bg-[#2a2185]/30 text-[#2a2185] dark:text-indigo-300 font-black text-[11px] rounded-lg border border-[#2a2185]/20">
                                    {{ $notifications->total() }} Total Riwayat
                                </span>
                            </div>

                            <!-- List Riwayat dengan Penanda Status Jelas -->
                            <div class="divide-y divide-slate-100 dark:divide-slate-800/70">
                                @forelse ($notifications as $notif)
                                    @php
                                        $fullText = strtolower($notif->title . ' ' . $notif->message);
                                        $isApproved = preg_match('/(dikonfirmasi|disetujui|aktif|lunas|berhasil)/i', $fullText);
                                        $isRejected = preg_match('/(ditolak|dibatalkan|gagal|hapus)/i', $fullText);
                                        $isPending  = preg_match('/(menunggu|pending|verifikasi)/i', $fullText);
                                    @endphp
                                    <div class="p-3.5 sm:p-4 transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40 {{ !$notif->is_read ? 'bg-[#2a2185]/5 dark:bg-[#2a2185]/15' : '' }}">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="flex items-start gap-3 min-w-0 flex-1">
                                                <!-- Icon Sesuai Tipe / Status -->
                                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-sm shrink-0 shadow-sm
                                                    @if($isApproved) bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-300/60 dark:border-emerald-800/50
                                                    @elseif($isRejected) bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-300/60 dark:border-rose-800/50
                                                    @elseif($isPending) bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-300/60 dark:border-amber-800/50
                                                    @else bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200 dark:border-slate-700 @endif">
                                                    @if($isApproved)
                                                        <i class="fas fa-circle-check"></i>
                                                    @elseif($isRejected)
                                                        <i class="fas fa-circle-xmark"></i>
                                                    @elseif($isPending)
                                                        <i class="fas fa-clock"></i>
                                                    @else
                                                        <i class="{{ $notif->icon ?: 'fas fa-bell' }}"></i>
                                                    @endif
                                                </div>

                                                <div class="min-w-0 flex-1">
                                                    <!-- Baris Label Status Penanda -->
                                                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                                        <!-- Penanda Status Spesifik -->
                                                        @if($isApproved)
                                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800">
                                                                <i class="fas fa-check-circle text-[10px]"></i> DIKONFIRMASI / SELESAI
                                                            </span>
                                                        @elseif($isRejected)
                                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-300 dark:border-rose-800">
                                                                <i class="fas fa-times-circle text-[10px]"></i> DITOLAK
                                                            </span>
                                                        @elseif($isPending)
                                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-300 dark:border-amber-800">
                                                                <i class="fas fa-clock text-[10px]"></i> PERLU TINDAKAN
                                                            </span>
                                                        @else
                                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                                                <i class="fas fa-info-circle text-[10px]"></i> INFORMASI SISTEM
                                                            </span>
                                                        @endif

                                                        <!-- Penanda Baca -->
                                                        @if(!$notif->is_read)
                                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9.5px] font-black uppercase tracking-wider bg-rose-500 text-white">
                                                                BARU
                                                            </span>
                                                        @endif

                                                        <!-- Kategori Tipe -->
                                                        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
                                                            • {{ strtoupper($notif->type ?: 'Umum') }}
                                                        </span>
                                                    </div>

                                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">
                                                        {{ $notif->title }}
                                                    </h3>
                                                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed mt-0.5">
                                                        {{ $notif->message }}
                                                    </p>
                                                    <span class="text-[10px] text-slate-400 font-mono mt-1.5 block">
                                                        <i class="far fa-clock text-[10px] mr-1"></i> {{ $notif->created_at ? $notif->created_at->diffForHumans() : '' }}
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Actions -->
                                            <div class="flex items-center gap-1.5 shrink-0 pt-1">
                                                @if ($notif->action_url)
                                                    <a href="{{ route('notifikasi.read', $notif->id) }}" class="px-2.5 py-1.5 bg-[#2a2185]/10 hover:bg-[#2a2185]/20 dark:bg-[#2a2185]/30 text-[#2a2185] dark:text-indigo-300 text-xs font-bold rounded-lg transition-all flex items-center gap-1 border border-[#2a2185]/20 shadow-sm">
                                                        <span>Lihat</span>
                                                        <i class="fas fa-arrow-right text-[10px]"></i>
                                                    </a>
                                                @elseif (!$notif->is_read)
                                                    <a href="{{ route('notifikasi.read', $notif->id) }}" class="p-1.5 text-slate-400 hover:text-[#2a2185] text-xs" title="Tandai Sudah Dibaca">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                @endif

                                                <form id="form-del-notif-{{ $notif->id }}" action="{{ route('notifikasi.destroy', $notif->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick="confirmHapusNotif('form-del-notif-{{ $notif->id }}')" class="p-1.5 text-slate-400 hover:text-rose-600 text-xs transition-colors rounded-lg hover:bg-rose-50 dark:hover:bg-rose-950/30" title="Hapus Dari Riwayat">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-12 px-4">
                                        <div class="w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center text-xl mx-auto mb-3">
                                            <i class="fas fa-history"></i>
                                        </div>
                                        <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300">Belum Ada Riwayat Notifikasi</h4>
                                        <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                                            Seluruh riwayat aktivitas sistem, konfirmasi, dan penolakan yang telah selesai akan tercatat di sini.
                                        </p>
                                    </div>
                                @endforelse
                            </div>

                            <!-- Pagination Riwayat -->
                            @if ($notifications->hasPages())
                                <div class="p-3.5 border-t border-slate-200 dark:border-slate-800">
                                    {{ $notifications->links() }}
                                </div>
                            @endif
                        </div>
                    @endif

                </div>
            </main>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL 1: PREVIEW BUKTI TRANSFER PEMBAYARAN IURAN -->
    <!-- ========================================================================= -->
    <div id="buktiModal" class="fixed inset-0 z-50 hidden bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-900 rounded-lg max-w-lg w-full overflow-hidden shadow-2xl border border-slate-200 dark:border-slate-800 animate-in fade-in zoom-in-95 duration-150">
            <div class="p-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <h3 id="buktiModalTitle" class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">Bukti Transfer Pembayaran</h3>
                <button onclick="closeBuktiModal()" class="w-6 h-6 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-500 hover:text-slate-900 flex items-center justify-center text-xs">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-3 flex items-center justify-center bg-slate-950">
                <img id="buktiModalImage" src="" alt="Bukti Transfer" class="max-h-[70vh] max-w-full object-contain rounded-md">
            </div>
            <div class="p-3 bg-slate-50 dark:bg-slate-800/50 flex justify-end">
                <button onclick="closeBuktiModal()" class="px-3 py-1.5 bg-slate-200 dark:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs font-bold rounded-md">
                    Tutup Preview
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL 2: DETAIL LENGKAP AKUN WARGA -->
    <!-- ========================================================================= -->
    <div id="akunModal" class="fixed inset-0 z-50 hidden bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-2xl w-full my-auto overflow-hidden shadow-2xl border border-slate-200 dark:border-slate-800 animate-in fade-in zoom-in-95 duration-150">
            <!-- Header Modal -->
            <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-gradient-to-r from-[#2a2185]/10 via-[#2a2185]/5 to-transparent dark:from-[#2a2185]/30 dark:via-[#2a2185]/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#2a2185] text-white flex items-center justify-center text-base shadow-md shadow-[#2a2185]/20">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-black text-slate-900 dark:text-white">Rincian Data Warga</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Verifikasi kelengkapan dan kecocokan data warga</p>
                    </div>
                </div>
                <button onclick="closeAkunModal()" class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 hover:text-slate-900 dark:hover:text-white flex items-center justify-center text-sm transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Body Modal -->
            <div class="p-4 sm:p-6 space-y-4 max-h-[75vh] overflow-y-auto custom-scrollbar">
                <!-- Status Sinkronisasi Sensus & Status Akun -->
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Koneksi Sensus RT:</span>
                        <span id="modalSensusBadge" class="px-2.5 py-1 rounded-lg text-xs font-bold inline-flex items-center gap-1.5"></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Status Akun:</span>
                        <span id="modalStatusBadge" class="px-2.5 py-1 rounded-lg text-[11px] font-black uppercase tracking-wide"></span>
                    </div>
                </div>

                <!-- Grid Rincian Data -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <!-- Nama Lengkap -->
                    <div class="p-3 rounded-xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800">
                        <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider block mb-1">Nama Lengkap</span>
                        <strong id="modalNama" class="text-sm sm:text-base font-bold text-slate-900 dark:text-white block break-words"></strong>
                    </div>

                    <!-- Email -->
                    <div class="p-3 rounded-xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800">
                        <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider block mb-1">Alamat Email</span>
                        <strong id="modalEmail" class="text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 font-mono block break-all"></strong>
                    </div>

                    <!-- NIK -->
                    <div class="p-3 rounded-xl bg-indigo-50/50 dark:bg-indigo-950/30 border border-indigo-100/80 dark:border-indigo-900/40">
                        <span class="text-[11px] font-bold text-indigo-500 dark:text-indigo-400 uppercase tracking-wider block mb-1">Nomor Induk Kependudukan (NIK)</span>
                        <strong id="modalNik" class="text-sm sm:text-base font-mono font-black text-[#2a2185] dark:text-indigo-300 tracking-wide block break-all"></strong>
                    </div>

                    <!-- Blok / No Rumah -->
                    <div class="p-3 rounded-xl bg-indigo-50/50 dark:bg-indigo-950/30 border border-indigo-100/80 dark:border-indigo-900/40">
                        <span class="text-[11px] font-bold text-indigo-500 dark:text-indigo-400 uppercase tracking-wider block mb-1">No. Rumah / Blok</span>
                        <strong id="modalBlok" class="text-sm sm:text-base font-black text-[#2a2185] dark:text-indigo-300 block"></strong>
                    </div>

                    <!-- No WhatsApp / Telepon -->
                    <div class="p-3 rounded-xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800">
                        <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider block mb-1">No. Telepon / WhatsApp</span>
                        <strong id="modalPhone" class="text-xs sm:text-sm font-mono font-bold text-emerald-600 dark:text-emerald-400 block"></strong>
                    </div>

                    <!-- Status Tempat Tinggal -->
                    <div class="p-3 rounded-xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800">
                        <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider block mb-1">Status Tempat Tinggal</span>
                        <strong id="modalStatusTinggal" class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200 block"></strong>
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="p-3 rounded-xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800 sm:col-span-2">
                        <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider block mb-1">Tempat / Tanggal Lahir</span>
                        <strong id="modalTtl" class="text-xs sm:text-sm font-medium text-slate-800 dark:text-slate-200 block"></strong>
                    </div>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="p-4 sm:p-5 bg-slate-50 dark:bg-slate-800/60 border-t border-slate-100 dark:border-slate-800 flex justify-end">
                <button onclick="closeAkunModal()" class="w-full sm:w-auto px-5 py-2.5 bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-800 dark:text-slate-200 text-xs sm:text-sm font-bold rounded-xl transition-all shadow-sm">
                    Tutup Rincian
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL 3: PENOLAKAN DENGAN ALASAN -->
    <!-- ========================================================================= -->
    <div id="tolakModal" class="fixed inset-0 z-50 hidden bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-900 rounded-lg max-w-md w-full overflow-hidden shadow-2xl border border-slate-200 dark:border-slate-800 animate-in fade-in zoom-in-95 duration-150">
            <form id="tolakForm" method="POST" action="">
                @csrf
                <div class="p-3.5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-rose-50/50 dark:bg-rose-950/30">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-md bg-rose-100 dark:bg-rose-900/40 text-rose-600 flex items-center justify-center text-xs">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div>
                            <h3 id="tolakModalTitle" class="text-xs sm:text-sm font-bold text-rose-900 dark:text-rose-200">Konfirmasi Penolakan</h3>
                            <p id="tolakTargetName" class="text-[10px] text-rose-600 dark:text-rose-400 font-bold truncate max-w-[240px]"></p>
                        </div>
                    </div>
                    <button type="button" onclick="closeTolakModal()" class="w-6 h-6 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-500 hover:text-slate-900 flex items-center justify-center text-xs">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-4">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
                        Catatan / Alasan Penolakan:
                    </label>
                    <textarea name="alasan" rows="3" class="w-full px-3 py-2 rounded-md text-xs border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-rose-500" placeholder="Contoh: NIK atau identitas tidak terdaftar di lingkungan RT..."></textarea>
                    <p class="text-[10px] text-slate-400 mt-1" id="tolakModalInfo">
                        Menolak pendaftaran akan langsung menghapus data akun ini dari sistem.
                    </p>
                </div>
                <div class="p-3 bg-slate-50 dark:bg-slate-800/50 flex justify-end gap-2">
                    <button type="button" onclick="closeTolakModal()" class="px-3 py-1.5 bg-slate-200 dark:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs font-bold rounded-md">
                        Batal
                    </button>
                    <button type="submit" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-md transition-all shadow-sm">
                        Tolak Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JS Helper Functions -->
    <script>
        // Modal Preview Bukti Bayar
        function previewBukti(url, title) {
            document.getElementById('buktiModalImage').src = url;
            document.getElementById('buktiModalTitle').innerText = title;
            document.getElementById('buktiModal').classList.remove('hidden');
        }
        function closeBuktiModal() {
            document.getElementById('buktiModal').classList.add('hidden');
        }

        // Modal Preview Akun Warga
        function previewAkunWarga(nama, email, nik, phone, blok, statusTinggal, ttl, statusAkun, isMatched) {
            document.getElementById('modalNama').innerText = nama || '-';
            document.getElementById('modalEmail').innerText = email || '-';
            document.getElementById('modalNik').innerText = (nik && nik !== '-') ? nik : 'Belum Diisi';
            document.getElementById('modalPhone').innerText = (phone && phone !== '-') ? phone : 'Belum Diisi';
            
            let displayBlok = blok || '';
            if (displayBlok && !displayBlok.toLowerCase().startsWith('blok')) {
                displayBlok = 'Blok ' + displayBlok;
            }
            document.getElementById('modalBlok').innerText = (displayBlok && displayBlok !== '-') ? displayBlok : 'Belum Diatur';
            document.getElementById('modalStatusTinggal').innerText = (statusTinggal && statusTinggal !== '-') ? statusTinggal : 'Warga Tetap';
            document.getElementById('modalTtl').innerText = (ttl && ttl !== '-' && ttl !== '-, -') ? ttl : '-';

            // Sensus match badge
            const sensusBadge = document.getElementById('modalSensusBadge');
            if (isMatched) {
                sensusBadge.className = 'px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800 inline-flex items-center gap-1.5';
                sensusBadge.innerHTML = '<i class="fas fa-check-circle text-emerald-600 dark:text-emerald-400"></i> Cocok Data Sensus';
            } else {
                sensusBadge.className = 'px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-300 dark:border-amber-800 inline-flex items-center gap-1.5';
                sensusBadge.innerHTML = '<i class="fas fa-user-clock text-amber-600 dark:text-amber-400"></i> Pendaftar Baru (Belum Tersinkron)';
            }

            const badge = document.getElementById('modalStatusBadge');
            badge.innerText = statusAkun || 'PENDING';
            if (statusAkun === 'Aktif') {
                badge.className = 'px-2.5 py-1 rounded-lg text-[11px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800';
            } else if (statusAkun === 'Ditolak') {
                badge.className = 'px-2.5 py-1 rounded-lg text-[11px] font-black uppercase tracking-wider bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-300 dark:border-rose-800';
            } else {
                badge.className = 'px-2.5 py-1 rounded-lg text-[11px] font-black uppercase tracking-wider bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-300 dark:border-amber-800';
            }

            document.getElementById('akunModal').classList.remove('hidden');
        }
        function closeAkunModal() {
            document.getElementById('akunModal').classList.add('hidden');
        }

        // Modal Tolak
        function openTolakModal(actionUrl, type, targetName) {
            document.getElementById('tolakForm').action = actionUrl;
            document.getElementById('tolakTargetName').innerText = targetName;
            const infoEl = document.getElementById('tolakModalInfo');
            if (type === 'pembayaran') {
                document.getElementById('tolakModalTitle').innerText = 'Tolak Pembayaran Iuran';
                if (infoEl) infoEl.innerText = 'Alasan penolakan ini akan dikirimkan sebagai notifikasi resmi kepada warga bersangkutan.';
            } else {
                document.getElementById('tolakModalTitle').innerText = 'Tolak & Hapus Pendaftaran Akun';
                if (infoEl) infoEl.innerText = 'Menolak pendaftaran akan langsung menghapus data akun warga ini dari database sistem.';
            }
            document.getElementById('tolakModal').classList.remove('hidden');
        }
        function closeTolakModal() {
            document.getElementById('tolakModal').classList.add('hidden');
        }

        // SweetAlert2 - Konfirmasi & Aktifkan Akun Warga
        function confirmVerifikasiAkun(formId, namaWarga, blok) {
            let blokText = blok ? `<div class="inline-flex items-center gap-1.5 px-3 py-1 mt-2 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/50 text-[#2a2185] dark:text-indigo-300 border border-indigo-200/60 dark:border-indigo-800/40"><i class="fas fa-home"></i> Blok/Rumah: <strong>${blok}</strong></div>` : '';
            
            Swal.fire({
                title: '<span class="text-base sm:text-lg font-black text-slate-900 dark:text-white">Aktivasi Akun Warga</span>',
                html: `
                    <div class="text-center py-1">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-indigo-50 dark:bg-indigo-950/60 text-[#2a2185] dark:text-indigo-300 flex items-center justify-center text-2xl mx-auto mb-3 shadow-inner border border-indigo-100 dark:border-indigo-900/50">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mb-1">Konfirmasi dan aktifkan akun warga atas nama:</p>
                        <p class="text-base sm:text-lg font-black text-[#2a2185] dark:text-indigo-400 tracking-tight">${namaWarga}</p>
                        ${blokText}
                        <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-3 bg-slate-50 dark:bg-slate-800/60 p-2.5 rounded-xl border border-slate-200/70 dark:border-slate-700/60 text-left flex items-start gap-2">
                            <i class="fas fa-shield-alt text-[#2a2185] dark:text-indigo-400 mt-0.5 text-xs shrink-0"></i>
                            <span>Setelah disetujui, akun warga akan aktif dan dapat langsung digunakan untuk login serta mengakses layanan RT.</span>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#2a2185',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-check-circle mr-1.5"></i> Ya, Aktifkan Akun',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-800 dark:bg-slate-900 p-4 sm:p-6',
                    confirmButton: 'px-4 py-2.5 rounded-xl font-bold text-xs shadow-md shadow-indigo-900/20',
                    cancelButton: 'px-4 py-2.5 rounded-xl font-bold text-xs'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mengaktifkan akun warga...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        },
                        showConfirmButton: false,
                        customClass: { popup: 'rounded-2xl dark:bg-slate-900 dark:text-white' }
                    });
                    document.getElementById(formId).submit();
                }
            });
        }

        // SweetAlert2 - Konfirmasi Verifikasi Pembayaran Iuran
        function confirmVerifikasiPembayaran(formId, namaWarga, nominal, judulIuran) {
            Swal.fire({
                title: '<span class="text-base sm:text-lg font-black text-slate-900 dark:text-white">Verifikasi Pembayaran</span>',
                html: `
                    <div class="text-center py-1">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-2xl mx-auto mb-3 shadow-inner border border-emerald-100 dark:border-emerald-900/50">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mb-1">Konfirmasi penerimaan pembayaran dari:</p>
                        <p class="text-base font-extrabold text-slate-900 dark:text-white">${namaWarga}</p>
                        <div class="my-3 p-3 rounded-xl bg-emerald-50/80 dark:bg-emerald-950/40 border border-emerald-200/80 dark:border-emerald-800/60 text-left">
                            <div class="flex justify-between text-xs text-slate-600 dark:text-slate-300 mb-1">
                                <span>Tagihan:</span>
                                <span class="font-bold text-slate-800 dark:text-white">${judulIuran}</span>
                            </div>
                            <div class="flex justify-between text-xs text-slate-600 dark:text-slate-300">
                                <span>Nominal:</span>
                                <span class="font-black text-emerald-600 dark:text-emerald-400 font-mono text-sm">${nominal}</span>
                            </div>
                        </div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-800/60 p-2 rounded-lg border border-slate-200/60 dark:border-slate-700/60 text-left flex items-start gap-1.5">
                            <i class="fas fa-wallet text-emerald-600 dark:text-emerald-400 mt-0.5 text-xs shrink-0"></i>
                            <span>Status pembayaran akan menjadi LUNAS dan saldo otomatis masuk ke Kas RT.</span>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-check-double mr-1.5"></i> Konfirmasi & Masuk Kas',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-800 dark:bg-slate-900 p-4 sm:p-6',
                    confirmButton: 'px-4 py-2.5 rounded-xl font-bold text-xs shadow-md shadow-emerald-900/20',
                    cancelButton: 'px-4 py-2.5 rounded-xl font-bold text-xs'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Membukukan ke Kas RT...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        },
                        showConfirmButton: false,
                        customClass: { popup: 'rounded-2xl dark:bg-slate-900 dark:text-white' }
                    });
                    document.getElementById(formId).submit();
                }
            });
        }

        // SweetAlert2 - Hapus Notifikasi
        function confirmHapusNotif(formId) {
            Swal.fire({
                title: 'Hapus Notifikasi?',
                text: 'Pemberitahuan ini akan dihapus dari riwayat.',
                icon: 'warning',
                iconColor: '#f43f5e',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl p-4 sm:p-6 dark:bg-slate-900 dark:text-white',
                    confirmButton: 'px-4 py-2 rounded-xl font-bold text-xs',
                    cancelButton: 'px-4 py-2 rounded-xl font-bold text-xs'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeBuktiModal();
                closeAkunModal();
                closeTolakModal();
            }
        });
    </script>
</body>
</html>
