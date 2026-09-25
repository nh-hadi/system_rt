<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tagihan & Riwayat Iuran - Sistem RT 02 Digital</title>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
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
            <main class="content-area p-5 w-full">
                <div class="w-full pb-24 lg:pb-12">
                    
                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between text-xs font-bold shadow-sm">
                            <span class="flex items-center gap-2">
                                <i class="fas fa-check-circle text-emerald-600 text-sm"></i> {{ session('success') }}
                            </span>
                            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between text-xs font-bold shadow-sm">
                            <span class="flex items-center gap-2">
                                <i class="fas fa-exclamation-circle text-rose-600 text-sm"></i> {{ session('error') }}
                            </span>
                            <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold shadow-sm space-y-1">
                            <div class="flex items-center gap-2 mb-1">
                                <i class="fas fa-exclamation-triangle text-rose-600 text-sm"></i>
                                <span>Terdapat kesalahan saat pengiriman form:</span>
                            </div>
                            <ul class="list-disc list-inside font-medium text-[11px] text-rose-700 pl-2">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Header Banner Tagihan (Senada Tema Admin Navy #2a2185) -->
                    <div class="bg-gradient-to-r from-[#2a2185] via-indigo-900 to-slate-900 rounded-2xl sm:rounded-3xl p-4 sm:p-7 text-white shadow-xl shadow-[#2a2185]/20 mb-4 sm:mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4 sm:gap-6 relative overflow-hidden border border-indigo-900/40">
                        <div class="relative z-10 space-y-1.5 sm:space-y-2">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2.5 py-0.5 bg-indigo-400 text-slate-950 rounded-md text-[9px] font-black uppercase tracking-wider">
                                    KEUANGAN & IURAN
                                </span>
                                @if($kk)
                                    <span class="text-[10.5px] sm:text-xs text-indigo-200 font-semibold">• KK: {{ $kk->house_number ?? 'Rumah Warga' }}</span>
                                @else
                                    <span class="text-[10.5px] sm:text-xs text-amber-300 font-semibold">• Akun Administrator</span>
                                @endif
                            </div>
                            <h1 class="text-xl sm:text-3xl font-black text-white uppercase tracking-tight flex items-center gap-2">
                                <i class="fas fa-receipt text-amber-300 text-lg sm:text-2xl"></i> Tagihan & Riwayat Iuran
                            </h1>
                            <p class="text-xs sm:text-sm text-indigo-100/90 font-normal leading-relaxed max-w-2xl hidden sm:block">
                                Pantau status kewajiban iuran bulanan keluarga Anda secara transparan. Konfirmasi pembayaran mandiri dapat dilakukan dengan melampirkan foto bukti transfer atau QRIS.
                            </p>
                        </div>

                        @if($kk)
                            <div class="flex items-center gap-2 sm:gap-3 relative z-10 flex-wrap">
                                <a href="{{ route('warga.kartu-iuran-pdf', $kk->id) }}" target="_blank" class="flex-1 sm:flex-none px-3.5 py-2.5 bg-white/10 hover:bg-white/20 border border-white/20 text-white rounded-xl font-bold text-xs uppercase tracking-wider backdrop-blur-md shadow-sm transition-all flex items-center justify-center gap-1.5 active:scale-95 text-center">
                                    <i class="fas fa-id-card text-amber-300"></i> <span class="hidden sm:inline">Cetak</span> Kartu PDF
                                </a>
                                <button type="button" onclick="openPaymentModal()" class="flex-1 sm:flex-none px-4 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 rounded-xl font-black text-xs uppercase tracking-wider shadow-lg shadow-amber-500/25 transition-all flex items-center justify-center gap-1.5 active:scale-95 text-center">
                                    <i class="fas fa-plus-circle"></i> + Bayar Iuran
                                </button>
                            </div>
                        @endif

                        <!-- Ambient Glow -->
                        <div class="absolute -right-16 -bottom-16 w-56 h-56 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
                    </div>

                    @if(!$kk)
                        <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 flex items-start sm:items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-amber-500 text-slate-950 font-black text-sm flex items-center justify-center shrink-0 shadow-sm">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-black uppercase tracking-wider">Akun Khusus Super Administrator</h4>
                                <p class="text-[11px] text-amber-800 font-medium">
                                    Akun administrator sistem ini tidak terikat dengan data Kartu Keluarga warga sehingga tidak memiliki tagihan atau riwayat iuran pribadi. Untuk mengelola dan memverifikasi iuran seluruh warga, silakan gunakan menu <b>Keuangan & Iuran</b>.
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- 3 Financial Stat Cards (3-Kolom Compact di Mobile - Hemat Ruang) -->
                    <div class="grid grid-cols-3 gap-2 sm:gap-4 mb-4 sm:mb-6">
                        
                        <!-- Card 1: Tagihan Belum Dibayar -->
                        <div class="p-2.5 sm:p-4 bg-white dark:bg-slate-900 rounded-xl sm:rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                            <div class="flex items-center justify-between gap-1 mb-1">
                                <p class="text-[8.5px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-tight truncate">Belum Bayar</p>
                                <div class="w-5 h-5 sm:w-8 sm:h-8 rounded-md sm:rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-[10px] sm:text-sm shrink-0">
                                    <i class="fas fa-hourglass-start"></i>
                                </div>
                            </div>
                            <div>
                                <h2 class="text-xs sm:text-xl font-black text-rose-600 font-mono truncate">
                                    Rp {{ number_format($totalNominalBelumBayar, 0, ',', '.') }}
                                </h2>
                                <span class="text-[8px] sm:text-[9.5px] font-bold text-slate-400 mt-0.5 block truncate">
                                    Kewajiban aktif
                                </span>
                            </div>
                        </div>

                        <!-- Card 2: Menunggu Verifikasi (Pending) -->
                        <div class="p-2.5 sm:p-4 bg-white dark:bg-slate-900 rounded-xl sm:rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                            <div class="flex items-center justify-between gap-1 mb-1">
                                <p class="text-[8.5px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-tight truncate">Menunggu</p>
                                <div class="w-5 h-5 sm:w-8 sm:h-8 rounded-md sm:rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-[10px] sm:text-sm shrink-0">
                                    <i class="fas fa-clock-rotate-left"></i>
                                </div>
                            </div>
                            <div>
                                <h2 class="text-xs sm:text-xl font-black text-blue-600 font-mono truncate">
                                    Rp {{ number_format($totalNominalPending, 0, ',', '.') }}
                                </h2>
                                <span class="text-[8px] sm:text-[9.5px] font-bold text-blue-600 mt-0.5 block truncate">
                                    Ditinjau RT
                                </span>
                            </div>
                        </div>

                        <!-- Card 3: Total Terbayar Tahun Ini -->
                        <div class="p-2.5 sm:p-4 bg-white dark:bg-slate-900 rounded-xl sm:rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                            <div class="flex items-center justify-between gap-1 mb-1">
                                <p class="text-[8.5px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-tight truncate">Lunas ({{ date('Y') }})</p>
                                <div class="w-5 h-5 sm:w-8 sm:h-8 rounded-md sm:rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-[10px] sm:text-sm shrink-0">
                                    <i class="fas fa-circle-check"></i>
                                </div>
                            </div>
                            <div>
                                <h2 class="text-xs sm:text-xl font-black text-emerald-600 font-mono truncate">
                                    Rp {{ number_format($totalNominalLunasTahunIni, 0, ',', '.') }}
                                </h2>
                                <span class="text-[8px] sm:text-[9.5px] font-bold text-emerald-600 mt-0.5 block truncate">
                                    Tercatat sah
                                </span>
                            </div>
                        </div>

                    </div>


                    @php
                        $unpaidBills = collect($activeBills)->where('status', '!=', 'Lunas');
                    @endphp

                    <!-- Segmented Tabs: Tagihan Aktif vs Riwayat Pembayaran -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
                        <div class="flex border-b border-slate-200 bg-slate-50/70 p-1.5 sm:p-2 gap-1.5 sm:gap-2">
                            <button type="button" onclick="switchTab('tagihan-aktif')" id="tab-btn-tagihan" class="tab-btn flex-1 py-2 sm:py-2.5 px-3 rounded-xl font-black text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-1.5 sm:gap-2 bg-[#2a2185] text-white shadow-sm">
                                <i class="fas fa-file-invoice-dollar text-xs sm:text-sm"></i>
                                <span class="text-[11px] sm:text-xs">Belum Dibayar</span>
                                <span class="px-1.5 py-0.5 rounded-full text-[8.5px] sm:text-[9px] {{ $unpaidBills->count() > 0 ? 'bg-rose-500 text-white' : 'bg-white/20 text-white' }} font-bold">
                                    {{ $unpaidBills->count() }}
                                </span>
                            </button>

                            <button type="button" onclick="switchTab('riwayat-bayar')" id="tab-btn-riwayat" class="tab-btn flex-1 py-2 sm:py-2.5 px-3 rounded-xl font-black text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-1.5 sm:gap-2 text-slate-600 hover:bg-slate-100">
                                <i class="fas fa-history text-xs sm:text-sm"></i>
                                <span class="text-[11px] sm:text-xs">Riwayat Pembayaran</span>
                                <span class="px-1.5 py-0.5 rounded-full text-[8.5px] sm:text-[9px] bg-slate-200 text-slate-700 font-bold">
                                    {{ count($allPayments) }}
                                </span>
                            </button>
                        </div>


                        <!-- TAB 1 CONTENT: Tagihan Aktif (Hanya yang Belum Dibayar & Pending) -->
                        <div id="tab-content-tagihan" class="p-3.5 sm:p-6 space-y-4 sm:space-y-6">
                            
                            <!-- Grid Program Tagihan -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-6">
                                @forelse($unpaidBills as $bill)
                                    @php
                                        $iuran = $bill['iuran'];
                                        $status = $bill['status'];
                                        $pem = $bill['payment'];
                                    @endphp
                                    <div class="rounded-2xl border {{ $status === 'Pending' ? 'border-blue-200 bg-blue-50/20' : ($status === 'Ditolak' ? 'border-amber-300 bg-amber-50/30' : 'border-rose-200 bg-white shadow-sm') }} p-3.5 sm:p-5 flex flex-col justify-between transition-all hover:shadow-md">
                                        <div>
                                            <!-- Top Status & Category -->
                                            <div class="flex items-center justify-between gap-2 mb-2">
                                                <span class="px-2 py-0.5 rounded-md text-[8.5px] sm:text-[9px] font-black uppercase tracking-wider {{ $status === 'Pending' ? 'bg-blue-100 text-blue-800' : ($status === 'Ditolak' ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-rose-100 text-rose-800') }}">
                                                    {{ $status === 'Pending' ? 'MENUNGGU VERIFIKASI' : ($status === 'Ditolak' ? 'STRUK DITOLAK' : 'BELUM DIBAYAR') }}
                                                </span>
                                                <span class="text-[9.5px] sm:text-[10px] font-bold text-slate-400">
                                                    {{ $iuran->type == 'Insidental' ? 'Sekali Bayar' : $iuran->type }}
                                                </span>
                                            </div>

                                            <h3 class="text-xs sm:text-sm font-black text-slate-800 mb-1 leading-snug">
                                                {{ $iuran->title }}
                                            </h3>
                                            <p class="text-[11px] sm:text-xs text-slate-500 font-medium line-clamp-2 leading-relaxed mb-3">
                                                {{ $iuran->description ?? 'Iuran operasional dan pemeliharaan lingkungan Cluster Orchid E.' }}
                                            </p>
                                        </div>

                                        <div class="pt-3 border-t border-slate-200/60 space-y-2.5">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[10px] sm:text-[10.5px] font-bold text-slate-400 uppercase">Nominal:</span>
                                                <span class="text-sm sm:text-base font-black text-slate-800 font-mono">
                                                    Rp {{ number_format($iuran->amount, 0, ',', '.') }}
                                                </span>
                                            </div>

                                            @if($status === 'Belum Lunas' || $status === 'Ditolak')
                                                <button type="button" onclick="openPaymentModal({{ $iuran->id }}, '{{ addslashes($iuran->title) }}', {{ $iuran->amount }}, '{{ date('F Y') }}')" class="w-full py-2 sm:py-2.5 {{ $status === 'Ditolak' ? 'bg-amber-500 hover:bg-amber-600' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white rounded-xl font-bold text-xs uppercase tracking-wider shadow-sm transition-all flex items-center justify-center gap-1.5 active:scale-95">
                                                    <i class="fas {{ $status === 'Ditolak' ? 'fa-redo-alt' : 'fa-wallet' }}"></i> {{ $status === 'Ditolak' ? 'Upload Ulang Bukti Bayar' : 'Bayar Sekarang' }}
                                                </button>
                                            @elseif($status === 'Pending')
                                                <div class="p-2 sm:p-2.5 bg-blue-50 rounded-xl text-center space-y-0.5">
                                                    <span class="text-[10px] sm:text-[10.5px] font-bold text-blue-700 block flex items-center justify-center gap-1">
                                                        <i class="fas fa-spinner fa-spin text-xs"></i> Sedang diverifikasi RT
                                                    </span>
                                                    <span class="text-[9px] text-slate-400 block truncate">
                                                        Metode: {{ $pem->payment_method ?? 'Transfer' }} • {{ date('d M Y', strtotime($pem->payment_date ?? now())) }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-span-full py-10 text-center text-slate-400 {{ !$kk ? 'bg-slate-50 border border-slate-200' : 'bg-emerald-50/40 border border-emerald-200/80' }} rounded-2xl">
                                        <div class="w-12 h-12 rounded-full {{ !$kk ? 'bg-slate-100 text-slate-500' : 'bg-emerald-100 text-emerald-600' }} flex items-center justify-center mx-auto text-xl mb-2">
                                            <i class="fas {{ !$kk ? 'fa-receipt' : 'fa-check-circle' }}"></i>
                                        </div>
                                        <h4 class="text-xs sm:text-sm font-black {{ !$kk ? 'text-slate-800' : 'text-emerald-900' }}">
                                            {{ !$kk ? 'Tidak Ada Tagihan Iuran' : 'Seluruh Tagihan Telah Lunas!' }}
                                        </h4>
                                        <p class="text-[11px] {{ !$kk ? 'text-slate-500' : 'text-emerald-700' }} mt-0.5 max-w-md mx-auto">
                                            {{ !$kk ? 'Akun Administrator ini tidak memiliki kewajiban iuran pribadi. Untuk mengelola data iuran seluruh warga, silakan gunakan menu Keuangan & Iuran.' : 'Tidak ada tunggakan iuran untuk keluarga Anda. Riwayat pembayaran lengkap dan kuitansi sah dapat diakses melalui tab Riwayat Pembayaran di atas.' }}
                                        </p>
                                    </div>
                                @endforelse
                            </div>

                            <!-- Payment Information Banner & Official Bank Accounts (Compact di Mobile) -->
                            <div class="mt-6 p-4 sm:p-6 rounded-2xl bg-gradient-to-r from-[#2a2185] via-indigo-950 to-slate-900 text-white shadow-md space-y-3 sm:space-y-4 border border-indigo-900/40">
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <div>
                                        <h4 class="text-xs sm:text-sm font-black text-amber-300 uppercase tracking-wider flex items-center gap-2">
                                            <i class="fas fa-building-columns"></i> Rekening Resmi RT 02 / RW 09
                                        </h4>
                                        <p class="text-[10.5px] sm:text-xs text-indigo-100/80 mt-0.5">Ketuk nomor rekening untuk menyalin otomatis</p>
                                    </div>
                                    <span class="px-2.5 py-0.5 bg-white/10 rounded-full text-[9px] font-bold text-indigo-200 border border-white/20">
                                        Verifikasi 1x24 Jam
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 sm:gap-4 pt-1">
                                    @forelse($bankAccounts as $acc)
                                        <div class="p-3 sm:p-4 bg-white/10 backdrop-blur-md rounded-xl border border-white/15 space-y-1 hover:border-amber-400/50 transition-all cursor-pointer group active:scale-98" onclick="navigator.clipboard.writeText('{{ $acc['acc_number'] }}'); if(window.Swal){ Swal.fire({toast:true, position:'top-end', icon:'success', title:'No. Rekening disalin!', showConfirmButton:false, timer:1500}); } else { alert('Nomor rekening disalin!'); }">
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs font-black text-amber-300 uppercase">{{ $acc['bank'] }}</span>
                                                <span class="px-1.5 py-0.2 bg-white/20 rounded text-[8.5px] font-mono font-bold">{{ $acc['badge'] }}</span>
                                            </div>
                                            <p class="text-xs sm:text-sm font-mono font-extrabold text-white tracking-wider flex items-center justify-between pt-0.5">
                                                <span>{{ $acc['acc_number'] }}</span>
                                                <i class="far fa-copy text-xs text-amber-300 group-hover:scale-110 transition-transform"></i>
                                            </p>
                                            <p class="text-[9.5px] sm:text-[10px] text-slate-300">a.n. {{ $acc['acc_name'] }}</p>
                                        </div>
                                    @empty
                                    @endforelse

                                    @foreach($qrisMethods as $qris)
                                        <div class="p-3 sm:p-4 bg-white/10 backdrop-blur-md rounded-xl border border-indigo-400/30 space-y-1 hover:border-indigo-400/60 transition-colors">
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs font-black text-indigo-300 uppercase">{{ $qris->name }}</span>
                                                <span class="px-1.5 py-0.2 bg-indigo-500/40 text-indigo-200 rounded text-[8.5px] font-bold">QRIS</span>
                                            </div>
                                            <p class="text-[11.5px] sm:text-xs font-mono font-bold text-white tracking-wider pt-0.5 truncate">
                                                {{ $qris->account_number ?: 'Scan QRIS Resmi RT' }}
                                            </p>
                                            <p class="text-[9.5px] sm:text-[10px] text-slate-300">a.n. {{ $qris->account_name ?: 'Kas RT 02' }}</p>
                                            @if($qris->qr_image)
                                                <div class="pt-0.5">
                                                    <a href="{{ asset('storage/' . $qris->qr_image) }}" target="_blank" class="inline-flex items-center gap-1 text-[9.5px] font-bold text-indigo-200 bg-white/15 px-2 py-0.5 rounded-lg hover:bg-white/25 transition-colors">
                                                        <i class="fas fa-qrcode"></i> Lihat QRIS
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>


                        <!-- TAB 2 CONTENT: Riwayat Pembayaran KK -->
                        <div id="tab-content-riwayat" class="hidden p-3.5 sm:p-6">
                            
                            <!-- Mobile Card List View (Khusus Layanan HP) -->
                            <div class="block md:hidden space-y-2.5">
                                @forelse($allPayments as $pem)
                                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2.5 shadow-sm">
                                        <div class="flex items-center justify-between">
                                            <span class="font-mono font-bold text-[10.5px] text-slate-900">
                                                KWT-RT02-{{ str_pad($pem->id, 5, '0', STR_PAD_LEFT) }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded-md text-[8.5px] font-black uppercase {{ $pem->status === 'Lunas' ? 'bg-emerald-100 text-emerald-800' : ($pem->status === 'Pending' ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800') }}">
                                                {{ $pem->status }}
                                            </span>
                                        </div>

                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <h4 class="text-xs font-black text-slate-800">{{ $pem->iuran->title ?? 'Iuran RT' }}</h4>
                                                <p class="text-[10px] text-slate-400 font-medium">Periode: {{ $pem->period_month }} • {{ $pem->payment_date ? date('d M Y', strtotime($pem->payment_date)) : '-' }}</p>
                                            </div>
                                            <div class="text-right shrink-0">
                                                <p class="text-xs font-black font-mono text-slate-900">Rp {{ number_format($pem->amount_paid, 0, ',', '.') }}</p>
                                                <span class="text-[9.5px] text-slate-500 font-semibold">{{ $pem->payment_method }}</span>
                                            </div>
                                        </div>

                                        <div class="pt-2 border-t border-slate-200 flex items-center justify-end gap-2">
                                            @if($pem->status === 'Lunas')
                                                <button type="button" 
                                                    data-receipt-no="KWT-RT02-{{ str_pad($pem->id, 5, '0', STR_PAD_LEFT) }}"
                                                    data-title="{{ $pem->iuran?->title ?? 'Iuran RT' }}"
                                                    data-amount="Rp {{ number_format($pem->amount_paid, 0, ',', '.') }}"
                                                    data-payer="{{ $pem->warga?->name ?? ($pem->kartuKeluarga?->kepalaKeluarga?->name ?? ($pem->kartuKeluarga?->wargas?->first()?->name ?? ($warga->name ?? 'Warga RT 02'))) }}"
                                                    data-house="{{ $pem->kartuKeluarga?->house_number ? 'Blok ' . $pem->kartuKeluarga->house_number : ($kk->house_number ? 'Blok ' . $kk->house_number : 'Cluster Orchid E') }}"
                                                    data-period="{{ $pem->period_month }}"
                                                    data-date="{{ $pem->payment_date ? date('d F Y', strtotime($pem->payment_date)) : date('d F Y') }}"
                                                    data-method="{{ $pem->payment_method }}"
                                                    data-status="{{ $pem->status }}"
                                                    onclick="openReceiptModalFromData(this)" 
                                                    class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition-all shadow-sm flex items-center gap-1">
                                                    <i class="fas fa-print text-[10px]"></i> Kuitansi
                                                </button>
                                            @endif
                                            @if($pem->proof_file)
                                                <a href="{{ asset('storage/' . $pem->proof_file) }}" target="_blank" class="px-2.5 py-1 bg-white border border-slate-200 text-slate-600 rounded-lg text-xs font-bold transition-colors">
                                                    <i class="fas fa-image"></i> Bukti
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-center py-8 text-xs text-slate-400">Belum ada riwayat pembayaran.</p>
                                @endforelse
                            </div>

                            <!-- Desktop Table View -->
                            <div class="hidden md:block overflow-x-auto rounded-xl border border-slate-200">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-extrabold uppercase text-[10px] tracking-wider">
                                            <th class="p-3.5">No. Kuitansi</th>
                                            <th class="p-3.5">Program Iuran</th>
                                            <th class="p-3.5">Periode</th>
                                            <th class="p-3.5">Tanggal Bayar</th>
                                            <th class="p-3.5">Nominal</th>
                                            <th class="p-3.5">Metode</th>
                                            <th class="p-3.5">Status</th>
                                            <th class="p-3.5 text-center">Aksi / Kuitansi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                        @forelse($allPayments as $pem)
                                            <tr class="hover:bg-slate-50/70 transition-colors">
                                                <td class="p-3.5 font-mono font-bold text-slate-900">
                                                    KWT-RT02-{{ str_pad($pem->id, 5, '0', STR_PAD_LEFT) }}
                                                </td>
                                                <td class="p-3.5 font-bold text-slate-800">
                                                    {{ $pem->iuran->title ?? 'Iuran RT' }}
                                                </td>
                                                <td class="p-3.5">
                                                    <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded text-[10.5px] font-semibold">
                                                        {{ $pem->period_month }}
                                                    </span>
                                                </td>
                                                <td class="p-3.5">
                                                    {{ $pem->payment_date ? date('d M Y', strtotime($pem->payment_date)) : '-' }}
                                                </td>
                                                <td class="p-3.5 font-mono font-black text-slate-900">
                                                    Rp {{ number_format($pem->amount_paid, 0, ',', '.') }}
                                                </td>
                                                <td class="p-3.5">
                                                    <span class="inline-flex items-center gap-1 font-bold text-slate-600">
                                                        <i class="fas {{ $pem->payment_method === 'QRIS' ? 'fa-qrcode text-indigo-500' : ($pem->payment_method === 'Transfer' ? 'fa-money-bill-transfer text-emerald-500' : 'fa-money-bill-wave text-amber-500') }}"></i>
                                                        {{ $pem->payment_method }}
                                                    </span>
                                                </td>
                                                <td class="p-3.5">
                                                    <span class="px-2.5 py-1 rounded-full text-[9.5px] font-black uppercase {{ $pem->status === 'Lunas' ? 'bg-emerald-100 text-emerald-800' : ($pem->status === 'Pending' ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800') }}">
                                                        {{ $pem->status }}
                                                    </span>
                                                </td>
                                                <td class="p-3.5 text-center">
                                                    <div class="flex items-center justify-center gap-1.5">
                                                        @if($pem->status === 'Lunas')
                                                            <button type="button" 
                                                                data-receipt-no="KWT-RT02-{{ str_pad($pem->id, 5, '0', STR_PAD_LEFT) }}"
                                                                data-title="{{ $pem->iuran?->title ?? 'Iuran RT' }}"
                                                                data-amount="Rp {{ number_format($pem->amount_paid, 0, ',', '.') }}"
                                                                data-payer="{{ $pem->warga?->name ?? ($pem->kartuKeluarga?->kepalaKeluarga?->name ?? ($pem->kartuKeluarga?->wargas?->first()?->name ?? ($warga->name ?? 'Warga RT 02'))) }}"
                                                                data-house="{{ $pem->kartuKeluarga?->house_number ? 'Blok ' . $pem->kartuKeluarga->house_number : ($kk->house_number ? 'Blok ' . $kk->house_number : 'Cluster Orchid E') }}"
                                                                data-period="{{ $pem->period_month }}"
                                                                data-date="{{ $pem->payment_date ? date('d F Y', strtotime($pem->payment_date)) : date('d F Y') }}"
                                                                data-method="{{ $pem->payment_method }}"
                                                                data-status="{{ $pem->status }}"
                                                                onclick="openReceiptModalFromData(this)" 
                                                                class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition-all shadow-sm flex items-center gap-1" title="Lihat & Cetak Kuitansi Resmi">
                                                                <i class="fas fa-print text-[10px]"></i> Kuitansi
                                                            </button>
                                                        @endif
                                                        @if($pem->proof_file)
                                                            <a href="{{ asset('storage/' . $pem->proof_file) }}" target="_blank" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-xs font-bold transition-colors" title="Lihat Bukti Transfer">
                                                                <i class="fas fa-image"></i> Bukti
                                                            </a>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-8 text-slate-400 text-xs">
                                                    Belum ada riwayat pembayaran yang tercatat untuk Kartu Keluarga ini.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>

                    </div>

                </div>
            </main>
        </div>
    </div>


    <!-- ================= MODAL KONFIRMASI PEMBAYARAN IURAN ================= -->
    <div id="payment-modal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden my-8 animate-fadeIn">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-emerald-800 to-teal-800 text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center text-sm">
                        <i class="fas fa-wallet text-amber-300"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black uppercase tracking-wider">Konfirmasi Pembayaran Iuran</h3>
                        <p class="text-[10px] text-emerald-200">Kirimkan bukti bayar agar segera diverifikasi oleh Bendahara RT</p>
                    </div>
                </div>
                <button type="button" onclick="closePaymentModal()" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Modal Form (Langsung Tampilkan Program & Tanggal Otomatis) -->
            <form action="{{ route('portal-warga.tagihan.bayar') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                
                <!-- Hidden Fields (Semua Otomatis Terisi) -->
                <input type="hidden" name="iuran_id" id="modal-iuran-id" value="">
                <input type="hidden" name="amount_paid" id="modal-amount" value="">
                <input type="hidden" name="period_month" id="modal-period" value="{{ date('F Y') }}">
                <input type="hidden" name="payment_date" id="modal-payment-date" value="{{ date('Y-m-d') }}">

                <!-- Panel Informasi Iuran yang Sedang Dibayar (Langsung Tampil Tanpa Dropdown) -->
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center justify-between gap-3">
                    <div class="space-y-0.5 min-w-0">
                        <span class="text-[9.5px] font-black text-emerald-800 uppercase tracking-wider block flex items-center gap-1.5">
                            <i class="fas fa-check-circle text-emerald-600"></i> Program Iuran yang Dibayar:
                        </span>
                        <h4 class="text-sm font-black text-slate-900 leading-snug truncate" id="modal-display-title">
                            Iuran Lingkungan RT
                        </h4>
                        <p class="text-[11px] text-emerald-700 font-medium">
                            Periode: <strong id="modal-display-period">{{ date('F Y') }}</strong> • Tanggal: <strong id="modal-display-date">{{ date('d F Y') }}</strong> <span class="text-[9.5px] text-emerald-600 font-normal">(Otomatis Hari Ini)</span>
                        </p>
                    </div>

                    <div class="text-right shrink-0">
                        <span class="text-[9px] font-bold text-slate-400 uppercase block">Total Bayar</span>
                        <span class="text-base sm:text-lg font-black text-emerald-900 font-mono" id="modal-display-amount">Rp 0</span>
                    </div>
                </div>

                <!-- Pilihan Metode Pembayaran (Visual & Langsung Klik) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2">Pilih Metode Pembayaran <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="Transfer" checked class="hidden peer" onchange="toggleMethodGuide('Transfer')">
                            <div class="p-3 text-center rounded-xl border-2 border-slate-200 peer-checked:border-emerald-600 peer-checked:bg-emerald-50 transition-all">
                                <i class="fas fa-money-bill-transfer text-base text-emerald-600 mb-1"></i>
                                <p class="text-[11px] font-black text-slate-800">Transfer</p>
                                <span class="text-[9px] text-slate-400">BCA/Mandiri/BRI</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="QRIS" class="hidden peer" onchange="toggleMethodGuide('QRIS')">
                            <div class="p-3 text-center rounded-xl border-2 border-slate-200 peer-checked:border-emerald-600 peer-checked:bg-emerald-50 transition-all">
                                <i class="fas fa-qrcode text-base text-indigo-600 mb-1"></i>
                                <p class="text-[11px] font-black text-slate-800">QRIS RT</p>
                                <span class="text-[9px] text-slate-400">Semua e-Wallet</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="Cash" class="hidden peer" onchange="toggleMethodGuide('Cash')">
                            <div class="p-3 text-center rounded-xl border-2 border-slate-200 peer-checked:border-emerald-600 peer-checked:bg-emerald-50 transition-all">
                                <i class="fas fa-hand-holding-dollar text-base text-amber-600 mb-1"></i>
                                <p class="text-[11px] font-black text-slate-800">Tunai / Cash</p>
                                <span class="text-[9px] text-slate-400">Ke Bendahara</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Panduan Pembayaran Berdasarkan Metode Terpilih -->
                <div id="guide-transfer" class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 text-xs space-y-2.5">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Rekening Resmi RT 02 (Klik untuk Menyalin):</span>
                    <div class="space-y-1.5 font-mono text-[11px] max-h-48 overflow-y-auto pr-1">
                        @forelse($paymentMethods->where('category', 'Bank') as $bank)
                            <div class="flex items-center justify-between p-2.5 bg-white rounded-lg border border-slate-200 cursor-pointer hover:border-emerald-500 hover:shadow-sm transition-all" onclick="navigator.clipboard.writeText('{{ $bank->account_number }}'); alert('No. Rekening {{ $bank->name }} ({{ $bank->account_number }}) disalin!');" title="Klik untuk salin">
                                <div>
                                    <span class="font-bold text-slate-800 block text-xs">{{ $bank->name }}</span>
                                    <span class="font-bold text-emerald-700 tracking-wider">{{ $bank->account_number }}</span>
                                    <span class="text-[10px] text-slate-400 block font-sans">a.n. {{ $bank->account_name }}</span>
                                </div>
                                <span class="text-[10px] text-emerald-700 bg-emerald-50 px-2 py-1 rounded-md flex items-center gap-1 font-sans font-bold"><i class="far fa-copy"></i> Salin</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic font-sans">Belum ada daftar rekening bank yang aktif.</p>
                        @endforelse
                    </div>
                </div>

                <div id="guide-qris" class="hidden p-3.5 bg-indigo-50/70 rounded-xl border border-indigo-200 text-xs text-indigo-900 space-y-2.5">
                    <p class="font-bold flex items-center gap-1.5">
                        <i class="fas fa-qrcode text-indigo-600"></i> Pembayaran QRIS Resmi RT 02
                    </p>
                    @forelse($qrisMethods as $qris)
                        <div class="p-2.5 bg-white rounded-lg border border-indigo-100 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs text-indigo-950">{{ $qris->name }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $qris->account_number }}</span>
                            </div>
                            @if($qris->qr_image)
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('storage/' . $qris->qr_image) }}" alt="QRIS RT" class="w-20 h-20 object-contain rounded-lg border border-slate-200 bg-white p-1">
                                    <div class="text-[10.5px] space-y-1">
                                        <p class="text-slate-600 font-medium">a.n. <strong>{{ $qris->account_name }}</strong></p>
                                        <a href="{{ asset('storage/' . $qris->qr_image) }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] font-bold text-indigo-600 hover:text-indigo-800">
                                            <i class="fas fa-arrow-up-right-from-square"></i> Buka Gambar QR Penuh
                                        </a>
                                    </div>
                                </div>
                            @endif
                            <p class="text-[10.5px] text-slate-600 leading-relaxed">
                                {{ $qris->instructions ?? 'Scan kode QRIS menggunakan GoPay, OVO, DANA, BCA, Mandiri, BRI, atau mobile banking lainnya, lalu lampirkan bukti bayar.' }}
                            </p>
                        </div>
                    @empty
                        <p class="text-[11px] text-indigo-700 leading-relaxed">
                            Gunakan aplikasi perbankan atau e-Wallet untuk scan kode QRIS RT, lalu unggah tangkapan layar bukti transfer di bawah.
                        </p>
                    @endforelse
                </div>

                <div id="guide-cash" class="hidden p-3.5 bg-amber-50/70 rounded-xl border border-amber-200 text-xs text-amber-900 space-y-2">
                    <p class="font-bold flex items-center gap-1.5">
                        <i class="fas fa-hand-holding-dollar text-amber-600"></i> Pembayaran Tunai ke Pengurus / Bendahara RT
                    </p>
                    @forelse($cashMethods as $cash)
                        <div class="p-2.5 bg-white rounded-lg border border-amber-100 space-y-1">
                            <p class="font-bold text-xs text-amber-950">{{ $cash->name }}</p>
                            <p class="text-[11px] text-slate-600">Penerima / Lokasi: <strong>{{ $cash->account_name ?? 'Bendahara RT 02' }}</strong> ({{ $cash->account_number ?? 'Pos Ronda/Sekretariat' }})</p>
                            <p class="text-[10.5px] text-slate-500">{{ $cash->instructions ?? 'Serahkan uang tunai langsung lalu kirimkan formulir konfirmasi ini.' }}</p>
                        </div>
                    @empty
                        <p class="text-[11px] text-amber-700 leading-relaxed">
                            Serahkan uang tunai langsung kepada Bendahara RT di sekretariat atau saat kunjungan, lalu kirim konfirmasi ini agar pembayaran dicatat dalam sistem.
                        </p>
                    @endforelse
                </div>

                <!-- Upload Bukti Struk / Transfer -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center justify-between">
                        <span>Upload Bukti Transfer / Struk <span class="text-rose-600 font-bold">*</span></span>
                        <span class="text-[10px] text-rose-500 font-bold uppercase tracking-wider">Wajib Diunggah</span>
                    </label>
                    <input type="file" name="proof_file" id="proof_file_input" accept="image/jpeg,image/png,image/jpg,image/webp" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 outline-none cursor-pointer">
                    
                    <!-- Compression Status & Preview -->
                    <div id="compression-preview-box" class="hidden mt-2 p-2.5 bg-emerald-50/80 border border-emerald-200 rounded-xl flex items-center gap-3">
                        <img id="compression-thumb" src="" alt="Preview Bukti" class="w-12 h-12 rounded-lg object-cover border border-emerald-300 shrink-0 bg-white shadow-xs">
                        <div class="space-y-0.5 min-w-0">
                            <span class="text-[10px] font-black text-emerald-800 uppercase flex items-center gap-1">
                                <i class="fas fa-bolt text-amber-500"></i> Otomatis Dikompresi
                            </span>
                            <p class="text-[11px] text-slate-600 font-medium" id="compression-stats">
                                Menghitung ukuran...
                            </p>
                        </div>
                    </div>

                    <p class="text-[10px] text-slate-400 mt-1 flex items-center gap-1">
                        <i class="fas fa-info-circle text-slate-400"></i> Foto kamera HP berukuran besar akan otomatis dikompres agar hemat kuota & cepat terkirim.
                    </p>
                </div>

                <!-- Catatan Tambahan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="note" placeholder="Contoh: Transfer via m-BCA a.n Budi" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:border-emerald-600 outline-none">
                </div>

                <!-- Action Buttons -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" onclick="closePaymentModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider shadow-md shadow-emerald-600/25 transition-all flex items-center gap-2 active:scale-95">
                        <i class="fas fa-paper-plane"></i> Kirim Konfirmasi
                    </button>
                </div>
            </form>

        </div>
    </div>


    <!-- ================= MODAL KUITANSI RESMI DIGITAL RT 02 ================= -->
    <div id="receipt-modal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden my-8 animate-fadeIn printable-area">
            
            <!-- Top Controls (Hidden on print) -->
            <div class="px-6 py-3 bg-slate-800 text-white flex items-center justify-between no-print">
                <span class="text-xs font-black tracking-wider uppercase flex items-center gap-1.5">
                    <i class="fas fa-certificate text-amber-400"></i> Kuitansi Resmi RT 02 Digital
                </span>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="window.print()" class="px-3 py-1 bg-amber-400 hover:bg-amber-300 text-slate-950 rounded-lg text-xs font-bold transition-all flex items-center gap-1">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                    <button type="button" onclick="closeReceiptModal()" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <!-- Receipt Paper Body -->
            <div class="p-8 space-y-6 bg-white text-slate-800" id="receipt-content">
                <!-- Header Kop Kuitansi Resmi -->
                <div class="flex items-center justify-between pb-3 border-b-2 border-slate-900 gap-3">
                    <img src="{{ asset('img/Logo_Kabupaten_Bekasi.jpg') }}" alt="Logo Pemda" class="w-14 h-14 object-contain">
                    <div class="text-center flex-1">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">RUKUN TETANGGA</h3>
                        <h2 class="text-sm font-black uppercase text-slate-950">RT 02 RW 09 CLUSTER ORCHID E</h2>
                        <p class="text-[9.5px] text-slate-600 font-medium leading-tight">HARVEST CITY, DESA CIKARAGEMAN, KEC. SETU, BEKASI - 17320</p>
                    </div>
                    <img src="{{ asset('img/harvest_city.jpg') }}" alt="Logo Harvest City" class="w-14 h-14 object-contain">
                </div>

                <!-- Receipt Title & Number -->
                <div class="flex items-center justify-between text-xs pb-2 border-b border-dashed border-slate-300">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase">NO. BUKTI KAS</span>
                        <p class="font-mono font-black text-slate-900 text-sm" id="rec-no">KWT-RT02-00001</p>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">TANGGAL PEMBAYARAN</span>
                        <p class="font-bold text-slate-900" id="rec-date">-</p>
                    </div>
                </div>

                <!-- Receipt Attributes -->
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Telah Diterima Dari:</span>
                        <span class="font-black text-slate-900" id="rec-payer">-</span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Alamat / No. Rumah:</span>
                        <span class="font-bold text-slate-800" id="rec-house">-</span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Untuk Pembayaran:</span>
                        <span class="font-black text-emerald-800 text-right" id="rec-title">-</span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Periode Iuran:</span>
                        <span class="font-bold text-slate-800" id="rec-period">-</span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Metode Transaksi:</span>
                        <span class="font-bold text-slate-800" id="rec-method">-</span>
                    </div>
                </div>

                <!-- Amount Box -->
                <div class="p-4 bg-emerald-50 rounded-2xl border-2 border-emerald-600 text-center space-y-1">
                    <span class="text-[10px] font-black uppercase text-emerald-800 tracking-wider">JUMLAH DITERIMA LUNAS</span>
                    <h1 class="text-2xl font-black text-emerald-900 font-mono" id="rec-amount">Rp 0</h1>
                    <span class="text-[10px] font-bold text-emerald-700 uppercase" id="rec-status">STATUS: SAH / LUNAS</span>
                </div>

                <!-- Footer Signatures & Digital Stamp -->
                <div class="pt-4 flex items-center justify-between text-xs">
                    <div class="text-center space-y-1">
                        <span class="text-[10px] text-slate-400">Verifikasi QR Digital:</span>
                        <div class="w-16 h-16 mx-auto bg-slate-100 rounded-lg p-1 border border-slate-200 flex items-center justify-center">
                            <i class="fas fa-qrcode text-3xl text-emerald-800"></i>
                        </div>
                        <span class="text-[8.5px] text-slate-400 font-mono">RT05-DIGITAL-VERIFIED</span>
                    </div>

                    <div class="text-center space-y-1">
                        <span class="text-[10.5px] font-bold text-slate-500">Bendahara RT 05</span>
                        <div class="py-2">
                            <span class="inline-block px-3 py-1 bg-emerald-100/80 text-emerald-800 font-black text-[10px] rounded-lg border border-emerald-300 transform -rotate-3">
                                [STEMPEL DIGITAL RT 05]
                            </span>
                        </div>
                        <p class="font-black text-slate-800 underline">Dani Budi S.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!-- Page Scripts -->
    <script>
        function switchTab(tabId) {
            const tabTagihan = document.getElementById('tab-content-tagihan');
            const tabRiwayat = document.getElementById('tab-content-riwayat');
            const btnTagihan = document.getElementById('tab-btn-tagihan');
            const btnRiwayat = document.getElementById('tab-btn-riwayat');

            if (tabId === 'tagihan-aktif') {
                tabTagihan.classList.remove('hidden');
                tabRiwayat.classList.add('hidden');
                btnTagihan.className = 'tab-btn flex-1 py-3 px-4 rounded-xl font-black text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 bg-emerald-700 text-white shadow-sm';
                btnRiwayat.className = 'tab-btn flex-1 py-3 px-4 rounded-xl font-black text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 text-slate-600 hover:bg-slate-100';
            } else {
                tabTagihan.classList.add('hidden');
                tabRiwayat.classList.remove('hidden');
                btnRiwayat.className = 'tab-btn flex-1 py-3 px-4 rounded-xl font-black text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 bg-emerald-700 text-white shadow-sm';
                btnTagihan.className = 'tab-btn flex-1 py-3 px-4 rounded-xl font-black text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 text-slate-600 hover:bg-slate-100';
            }
        }

        function openPaymentModal(iuranId = null, title = '', amount = null, period = '') {
            const modal = document.getElementById('payment-modal');

            // Fallback default jika dibuka dari tombol header tanpa parameter
            if (!iuranId) {
                const firstBill = @json(collect($activeBills)->firstWhere('status', 'Belum Lunas') ?? collect($activeBills)->first());
                if (firstBill && firstBill.iuran) {
                    iuranId = firstBill.iuran.id;
                    title = firstBill.iuran.title;
                    amount = firstBill.iuran.amount;
                }
            }

            period = period || "{{ date('F Y') }}";

            // Tampilkan info program iuran langsung tanpa dropdown
            document.getElementById('modal-display-title').innerText = title || 'Iuran Lingkungan RT';
            document.getElementById('modal-display-amount').innerText = 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
            document.getElementById('modal-display-period').innerText = period;
            document.getElementById('modal-display-date').innerText = "{{ date('d F Y') }}";

            // Set hidden inputs
            document.getElementById('modal-iuran-id').value = iuranId || 1;
            document.getElementById('modal-amount').value = amount || 0;
            document.getElementById('modal-period').value = period;
            document.getElementById('modal-payment-date').value = "{{ date('Y-m-d') }}";

            // Reset radio button ke Transfer & tampilkan panduan Transfer
            const transferRadio = document.querySelector('input[name="payment_method"][value="Transfer"]');
            if (transferRadio) transferRadio.checked = true;
            toggleMethodGuide('Transfer');

            modal.classList.remove('hidden');
        }

        function closePaymentModal() {
            document.getElementById('payment-modal').classList.add('hidden');
        }

        function toggleMethodGuide(method) {
            const guideTransfer = document.getElementById('guide-transfer');
            const guideQris = document.getElementById('guide-qris');
            const guideCash = document.getElementById('guide-cash');

            if (guideTransfer) guideTransfer.classList.add('hidden');
            if (guideQris) guideQris.classList.add('hidden');
            if (guideCash) guideCash.classList.add('hidden');

            if (method === 'Transfer' && guideTransfer) {
                guideTransfer.classList.remove('hidden');
            } else if (method === 'QRIS' && guideQris) {
                guideQris.classList.remove('hidden');
            } else if (method === 'Cash' && guideCash) {
                guideCash.classList.remove('hidden');
            }
        }

        function openReceiptModalFromData(el) {
            if (!el) return;
            document.getElementById('rec-no').innerText = el.dataset.receiptNo || 'KWT-RT02-00001';
            document.getElementById('rec-date').innerText = el.dataset.date || '-';
            document.getElementById('rec-payer').innerText = el.dataset.payer || 'Warga RT 02';
            document.getElementById('rec-house').innerText = el.dataset.house || '-';
            document.getElementById('rec-title').innerText = el.dataset.title || 'Iuran RT';
            document.getElementById('rec-period').innerText = el.dataset.period || '-';
            document.getElementById('rec-method').innerText = el.dataset.method || 'Transfer';
            document.getElementById('rec-amount').innerText = el.dataset.amount || 'Rp 0';
            document.getElementById('rec-status').innerText = 'STATUS: ' + (el.dataset.status || 'LUNAS').toUpperCase();

            document.getElementById('receipt-modal').classList.remove('hidden');
        }

        function showReceiptModal(paymentId) {
            if (!paymentId) return;

            const url = "{{ url('/portal-warga/kuitansi') }}/" + paymentId;

            fetch(url)
                .then(res => {
                    if (!res.ok) {
                        throw new Error('HTTP status ' + res.status);
                    }
                    return res.json();
                })
                .then(data => {
                    if (data && data.status === 'success') {
                        document.getElementById('rec-no').innerText = data.receipt_no;
                        document.getElementById('rec-date').innerText = data.payment_date;
                        document.getElementById('rec-payer').innerText = data.payer_name;
                        document.getElementById('rec-house').innerText = data.house_number;
                        document.getElementById('rec-title').innerText = data.title;
                        document.getElementById('rec-period').innerText = data.period_month;
                        document.getElementById('rec-method').innerText = data.payment_method;
                        document.getElementById('rec-amount').innerText = data.amount_formatted;
                        document.getElementById('rec-status').innerText = 'STATUS: ' + data.status.toUpperCase();

                        document.getElementById('receipt-modal').classList.remove('hidden');
                    } else {
                        alert((data && data.error) ? data.error : 'Gagal memuat kuitansi.');
                    }
                })
                .catch(err => {
                    console.error('Error fetching receipt:', err);
                    alert('Gagal memuat kuitansi dari server.');
                });
        }

        function closeReceiptModal() {
            document.getElementById('receipt-modal').classList.add('hidden');
        }

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePaymentModal();
                closeReceiptModal();
            }
        });

        // Client-side Instant Image Compressor (Canvas HTML5)
        const proofFileInput = document.getElementById('proof_file_input');
        const previewBox = document.getElementById('compression-preview-box');
        const previewThumb = document.getElementById('compression-thumb');
        const statsEl = document.getElementById('compression-stats');

        if (proofFileInput) {
            proofFileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (!file || !file.type.startsWith('image/')) {
                    if (previewBox) previewBox.classList.add('hidden');
                    return;
                }

                const origSizeKb = (file.size / 1024).toFixed(1);
                const origSizeMb = (file.size / (1024 * 1024)).toFixed(2);
                const displayOrig = file.size > 1024 * 1024 ? `${origSizeMb} MB` : `${origSizeKb} KB`;

                if (statsEl) {
                    statsEl.innerHTML = `<span class="text-indigo-600"><i class="fas fa-spinner fa-spin"></i> Mengompres foto... (${displayOrig})</span>`;
                }
                if (previewBox) previewBox.classList.remove('hidden');

                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = new Image();
                    img.onload = function() {
                        const maxDim = 1280;
                        let width = img.width;
                        let height = img.height;

                        if (width > maxDim || height > maxDim) {
                            if (width > height) {
                                height = Math.round((height * maxDim) / width);
                                width = maxDim;
                            } else {
                                width = Math.round((width * maxDim) / height);
                                height = maxDim;
                            }
                        }

                        const canvas = document.createElement('canvas');
                        canvas.width = width;
                        canvas.height = height;
                        const ctx = canvas.getContext('2d');

                        // Latar putih jika PNG transparan
                        ctx.fillStyle = '#FFFFFF';
                        ctx.fillRect(0, 0, width, height);
                        ctx.drawImage(img, 0, 0, width, height);

                        canvas.toBlob(function(blob) {
                            if (!blob) return;

                            const compSizeKb = (blob.size / 1024).toFixed(1);
                            const compSizeMb = (blob.size / (1024 * 1024)).toFixed(2);
                            const displayComp = blob.size > 1024 * 1024 ? `${compSizeMb} MB` : `${compSizeKb} KB`;
                            const savedPercent = Math.max(0, Math.round(((file.size - blob.size) / file.size) * 100));

                            // Pasang gambar terkompresi ke file input via DataTransfer
                            const compressedFile = new File([blob], file.name.replace(/\.[^/.]+$/, "") + ".jpg", {
                                type: 'image/jpeg',
                                lastModified: Date.now()
                            });

                            const dataTransfer = new DataTransfer();
                            dataTransfer.items.add(compressedFile);
                            proofFileInput.files = dataTransfer.files;

                            if (previewThumb) {
                                previewThumb.src = canvas.toDataURL('image/jpeg', 0.8);
                            }
                            if (statsEl) {
                                statsEl.innerHTML = `<strong>${displayOrig}</strong> ➔ <strong class="text-emerald-700 font-mono">${displayComp}</strong> <span class="px-1.5 py-0.2 bg-emerald-100 text-emerald-800 rounded font-bold text-[9.5px]">Hemat ${savedPercent}%</span>`;
                            }
                        }, 'image/jpeg', 0.78);
                    };
                    img.src = event.target.result;
                };
                reader.readAsDataURL(file);
            });
        }
    </script>

    <!-- Mobile Bottom Navigation Bar -->
    @include('layouts.bottom-nav')
</body>
</html>
