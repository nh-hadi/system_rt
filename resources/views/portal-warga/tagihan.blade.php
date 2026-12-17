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
    <script>tailwind.config = { darkMode: 'class' };</script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <style>
        .no-scrollbar::-webkit-scrollbar,
        #payment-modal::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar,
        #payment-modal {
            -ms-overflow-style: none;
            scrollbar-width: none;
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
            <main class="content-area px-2.5 py-2.5 sm:p-5 w-full">
                <div class="w-full pb-24 lg:pb-12">

                    <!-- Mobile-First Blue Header + Segmented Tabs -->
                    <div class="bg-gradient-to-br from-[#0c2368] via-[#13389a] to-[#1d54d8] -mx-2.5 -mt-2.5 px-4 pt-3.5 pb-4 rounded-b-3xl sm:mx-0 sm:mt-0 sm:rounded-2xl sm:p-5 text-white shadow-lg shadow-blue-950/20 mb-3.5 sm:mb-5">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-white/15 backdrop-blur-md flex items-center justify-center text-white text-sm shrink-0 border border-white/20">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div class="min-w-0">
                                    <h1 class="text-sm sm:text-lg font-bold text-white truncate leading-tight">
                                        Iuran Warga RT {{ $kk->rt ?? (Auth::user()->rt ?? '02') }} / RW {{ $kk->rw ?? (Auth::user()->rw ?? '09') }}
                                    </h1>
                                    <p class="text-[11px] text-blue-100/85 truncate">
                                        Unit: {{ $kk ? ('Blok ' . ($kk->blok ?: ($kk->house_number ?: '-'))) : 'Administrator' }} &bull; {{ Auth::user()->name }}
                                    </p>
                                </div>
                            </div>
                            @if($kk)
                                <a href="{{ route('warga.kartu-iuran-pdf', $kk->id) }}" class="px-2.5 py-1.5 bg-white/15 hover:bg-white/25 border border-white/25 text-white rounded-xl font-semibold text-[11px] backdrop-blur-md transition-all flex items-center gap-1.5 shrink-0">
                                    <i class="fas fa-file-alt text-sky-200"></i> Kartu RT
                                </a>
                            @endif
                        </div>

                        <!-- Segmented Pill Tabs with Sliding Indicator -->
                        <div class="relative bg-white/15 p-1 rounded-full grid grid-cols-2">
                            <div id="tab-pill-indicator" class="absolute top-1 bottom-1 left-1 w-[calc(50%-0.25rem)] bg-white rounded-full shadow-sm transition-transform duration-300 ease-out pointer-events-none"></div>
                            <button type="button" onclick="switchTagihanTab('tagihan')" id="btn-tab-tagihan" class="relative z-10 py-1.5 px-3 rounded-full text-xs font-bold transition-colors duration-200" style="color: #13389a;">
                                Tagihan Saya
                            </button>
                            <button type="button" onclick="switchTagihanTab('riwayat')" id="btn-tab-riwayat" class="relative z-10 py-1.5 px-3 rounded-full text-xs font-semibold transition-colors duration-200" style="color: rgba(255,255,255,0.92);">
                                Riwayat Pembayaran
                            </button>
                        </div>
                    </div>

                    <div id="tagihan-swipe-area">
                    <!-- Blue Tagihan Berjalan Card -->
                    @php
                        $totalTagihanBerjalan = $totalNominalBelumBayar ?? 0;
                        $unpaidBills = collect($activeBills ?? [])->filter(fn($b) => ($b['status'] ?? '') !== 'Pending')->values();
                        $unpaidCount = $unpaidBills->count();
                        $rentangTunggakan = null;
                        if ($unpaidCount > 0) {
                            $firstPeriod = $unpaidBills->first()['period'] ?? '';
                            $lastPeriod = $unpaidBills->last()['period'] ?? '';
                            $rentangTunggakan = ($unpaidCount === 1 || $firstPeriod === $lastPeriod)
                                ? $firstPeriod
                                : "{$firstPeriod} s/d {$lastPeriod}";
                        }
                    @endphp
                    <div id="tagihan-berjalan-card" class="bg-gradient-to-br from-[#0e2d82] via-[#1746b8] to-[#2362eb] rounded-2xl p-4 sm:p-5 text-white shadow-lg shadow-blue-900/20 mb-4 relative overflow-hidden">
                        <div class="absolute -right-8 -top-8 w-32 h-32 bg-white/10 rounded-full pointer-events-none"></div>
                        <div class="flex items-center justify-between gap-2 mb-1.5 relative z-10">
                            <span class="text-xs font-semibold text-blue-100 flex items-center gap-1.5">
                                <i class="fas fa-receipt text-sky-300"></i> Tagihan Berjalan
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $totalTagihanBerjalan > 0 ? 'bg-rose-500/30 text-rose-100 border border-rose-300/30' : 'bg-emerald-500/30 text-emerald-100 border border-emerald-300/30' }}">
                                &bull; {{ ($totalTagihanBerjalan > 0) ? 'Belum Lunas' : 'Lunas' }}
                            </span>
                        </div>
                        <div class="text-2xl sm:text-3xl font-black tracking-tight mb-2 relative z-10 font-mono">
                            Rp {{ number_format($totalTagihanBerjalan, 0, ',', '.') }}
                        </div>
                        @if($rentangTunggakan)
                            <div class="mb-2.5 relative z-10 inline-flex flex-wrap items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-400/20 border border-amber-300/30 text-[11px] font-bold text-amber-100">
                                <i class="fas fa-exclamation-circle text-amber-300"></i>
                                <span>Belum Dibayar: {{ $rentangTunggakan }} ({{ $unpaidCount }} Bulan/Tagihan)</span>
                            </div>
                        @endif
                        <div class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white/10 border border-white/15 text-[11px] text-blue-100 relative z-10">
                            <span class="flex items-center gap-1.5"><i class="far fa-clock text-sky-300"></i> Jatuh Tempo: 10 {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('F Y') }}</span>
                            <span class="font-semibold text-white">{{ $rentangTunggakan ? $rentangTunggakan : 'Lunas s/d ' . \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('M Y') }}</span>
                        </div>
                    </div>

                    <script>
                        let currentTagihanTab = 'tagihan';
                        function switchTagihanTab(tab) {
                            currentTagihanTab = tab;
                            const btnT = document.getElementById('btn-tab-tagihan');
                            const btnR = document.getElementById('btn-tab-riwayat');
                            const pill = document.getElementById('tab-pill-indicator');
                            const cardBerjalan = document.getElementById('tagihan-berjalan-card');
                            if (tab === 'tagihan') {
                                if (pill) pill.style.transform = 'translateX(0%)';
                                btnT.style.color = '#13389a';
                                btnT.classList.add('font-bold'); btnT.classList.remove('font-semibold');
                                btnR.style.color = 'rgba(255,255,255,0.92)';
                                btnR.classList.add('font-semibold'); btnR.classList.remove('font-bold');
                                if (cardBerjalan) cardBerjalan.classList.remove('hidden');
                                if (typeof switchTab === 'function') switchTab('tagihan-aktif');
                            } else {
                                if (pill) pill.style.transform = 'translateX(100%)';
                                btnR.style.color = '#13389a';
                                btnR.classList.add('font-bold'); btnR.classList.remove('font-semibold');
                                btnT.style.color = 'rgba(255,255,255,0.92)';
                                btnT.classList.add('font-semibold'); btnT.classList.remove('font-bold');
                                if (cardBerjalan) cardBerjalan.classList.add('hidden');
                                if (typeof switchTab === 'function') switchTab('riwayat-bayar');
                            }
                        }

                        (function() {
                            const swipeArea = document.getElementById('tagihan-swipe-area');
                            if (!swipeArea) return;
                            let startX = 0, startY = 0;
                            swipeArea.addEventListener('touchstart', function(e) {
                                startX = e.changedTouches[0].screenX;
                                startY = e.changedTouches[0].screenY;
                            }, { passive: true });
                            swipeArea.addEventListener('touchend', function(e) {
                                const dx = e.changedTouches[0].screenX - startX;
                                const dy = e.changedTouches[0].screenY - startY;
                                if (Math.abs(dx) > 55 && Math.abs(dx) > Math.abs(dy) * 1.4) {
                                    if (dx < 0 && currentTagihanTab === 'tagihan') switchTagihanTab('riwayat');
                                    else if (dx > 0 && currentTagihanTab === 'riwayat') switchTagihanTab('tagihan');
                                }
                            }, { passive: true });
                        })();
                        var wargaUnpaidBills = @json(collect($activeBills ?? [])->filter(fn($b) => ($b['status'] ?? '') !== 'Pending' && ($b['status'] ?? '') !== 'Lunas')->map(fn($b) => ['period' => $b['period'] ?? '', 'amount' => (float) ($b['amount'] ?? 0)])->values());

        function previewWargaProof(input) {
            const file = input?.files?.[0];
            const placeholder = document.getElementById('upload-placeholder');
            const previewBox = document.getElementById('compression-preview-box');
            const thumb = document.getElementById('compression-thumb');
            if (!file) {
                placeholder?.classList.remove('hidden');
                previewBox?.classList.add('hidden');
                return;
            }
            if (thumb) {
                thumb.src = URL.createObjectURL(file);
            }
            placeholder?.classList.add('hidden');
            previewBox?.classList.remove('hidden');
        }

        function setWargaNominal(val) {
            const input = document.getElementById('modal-amount');
            if (!input) return;
            input.value = val;
            document.getElementById('modal-display-amount').innerText = 'Rp ' + Number(val).toLocaleString('id-ID');
            updateWargaAllocationPreview();
        }

        function adjustWargaNominal(delta) {
            const input = document.getElementById('modal-amount');
            if (!input) return;
            const nextVal = Math.max(0, Number(input.value || 0) + delta);
            setWargaNominal(nextVal);
        }

        function updateWargaAllocationPreview() {
            const previewEl = document.getElementById('modal-allocation-preview');
            if (!previewEl) return;

            let remaining = Number(document.getElementById('modal-amount')?.value || 0);
            if (remaining <= 0) {
                previewEl.innerHTML = '<span class="text-slate-400 font-semibold">Masukkan nominal untuk melihat pembagian bulan...</span>';
                return;
            }

            if (!wargaUnpaidBills.length) {
                previewEl.innerHTML = '<span class="text-emerald-700 font-bold">Semua tunggakan sudah lunas.</span>';
                return;
            }

            let html = '<div class="text-[10px] font-extrabold text-slate-600 uppercase tracking-wider mb-1">Otomatis Dibagi ke Bulan Menunggak:</div>';
            for (const bill of wargaUnpaidBills) {
                if (remaining <= 0) break;
                const due = Number(bill.amount || 0);
                if (due <= 0) continue;
                const pay = Math.min(remaining, due);
                remaining -= pay;
                const isFull = pay >= due;
                const badge = isFull
                    ? '<span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[9px] font-black uppercase">Lunas</span>'
                    : '<span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[9px] font-black uppercase">Cicilan</span>';

                html += `
                    <div class="flex items-center justify-between gap-2 py-0.5 border-b border-slate-200/70 last:border-0">
                        <span class="font-bold text-slate-700">${bill.period}</span>
                        <div class="flex items-center gap-1.5">
                            <span class="font-mono font-black text-slate-800">Rp ${pay.toLocaleString('id-ID')}</span>
                            ${badge}
                        </div>
                    </div>
                `;
            }
            if (remaining > 0) {
                html += `<div class="text-[10px] font-bold text-blue-700 pt-1">Sisa lebih bayar: Rp ${remaining.toLocaleString('id-ID')}</div>`;
            }
            previewEl.innerHTML = html;
        }
    </script>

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



                    @php
                        $unpaidBills = collect($activeBills)->where('status', '!=', 'Lunas');
                    @endphp

                    <!-- Content: Tagihan Aktif vs Riwayat Pembayaran -->
                    <div class="mb-6">


                        <!-- TAB 1 CONTENT: Tagihan Aktif (Hanya yang Belum Dibayar & Pending) -->
                        <div id="tab-content-tagihan" class="space-y-3 sm:space-y-4">
                            
                            <!-- Mobile App View: Rincian Pos Iuran (Khusus Mobile) -->
                            <div class="md:hidden space-y-3">
                                <div class="flex items-center justify-between px-0.5">
                                    <h3 class="text-xs font-bold text-slate-800">Rincian Pos Iuran</h3>
                                    <span class="text-[11px] font-medium text-slate-400">{{ $unpaidBills->count() }} Komponen</span>
                                </div>

                                @if($unpaidBills->count() > 0)
                                    @php
                                        $firstPayable = $unpaidBills->first(fn($b) => in_array($b['status'], ['Belum Lunas', 'Ditolak', 'Cicilan']));
                                        $totalPosNominal = $unpaidBills->sum(fn($b) => $b['amount'] ?? ($b['iuran']->amount ?? 0));
                                        $hasPendingOnly = !$firstPayable && $unpaidBills->contains(fn($b) => $b['status'] === 'Pending');
                                    @endphp
                                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 space-y-3">
                                        <div class="flex items-center justify-between gap-2 pb-2 border-b border-slate-100">
                                            <span class="text-xs font-bold text-slate-800">Daftar Tunggakan ({{ $unpaidBills->count() }} Tagihan)</span>
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $hasPendingOnly ? 'bg-blue-50 text-blue-600' : 'bg-rose-50 text-rose-600' }}">
                                                {{ $hasPendingOnly ? 'Menunggu Verifikasi' : 'Belum Dibayar' }}
                                            </span>
                                        </div>

                                        <div class="space-y-2.5">
                                            @foreach($unpaidBills as $bill)
                                                @php
                                                    $iuran = $bill['iuran'];
                                                    $status = $bill['status'];
                                                    $billAmount = $bill['amount'] ?? $iuran->amount;
                                                    $billPeriod = $bill['period'] ?? date('F Y');
                                                    $isPayable = in_array($status, ['Belum Lunas', 'Ditolak', 'Cicilan']);
                                                @endphp
                                                <div id="iuran-{{ $iuran->id }}-{{ \Illuminate\Support\Str::slug($billPeriod) }}" class="flex items-center justify-between gap-2.5 rounded-xl p-1.5 -mx-1.5 transition-all {{ $isPayable ? 'hover:bg-slate-50 cursor-pointer active:scale-[0.99]' : '' }}" @if($isPayable) onclick="openPaymentModal({{ $iuran->id }}, '{{ addslashes($iuran->title) }}', {{ $billAmount }}, '{{ addslashes($billPeriod) }}')" @endif>
                                                    <div class="flex items-center gap-2.5 min-w-0">
                                                        <div class="w-8 h-8 rounded-xl {{ $status === 'Pending' ? 'bg-blue-50 text-blue-600' : ($status === 'Ditolak' ? 'bg-amber-50 text-amber-600' : 'bg-rose-50 text-rose-600') }} flex items-center justify-center text-xs shrink-0">
                                                            <i class="fas {{ $status === 'Pending' ? 'fa-clock' : ($status === 'Ditolak' ? 'fa-exclamation-triangle' : 'fa-receipt') }}"></i>
                                                        </div>
                                                        <div class="min-w-0">
                                                            <div class="flex items-center gap-1.5">
                                                                <p class="text-xs font-bold text-slate-800 truncate">{{ $iuran->title }}</p>
                                                                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[9px] font-bold shrink-0">{{ $billPeriod }}</span>
                                                            </div>
                                                            <p class="text-[10px] {{ $status === 'Pending' ? 'text-blue-600 font-semibold' : ($status === 'Ditolak' ? 'text-amber-600 font-semibold' : ($status === 'Cicilan' ? 'text-indigo-600 font-semibold' : 'text-slate-400')) }} truncate">
                                                                {{ $status === 'Pending' ? 'Menunggu verifikasi RT' : ($status === 'Ditolak' ? 'Struk ditolak - ketuk untuk upload ulang' : ($status === 'Cicilan' ? 'Sisa cicilan - ketuk untuk bayar' : ($iuran->description ?? 'Ketuk untuk bayar tagihan ini'))) }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <span class="text-xs font-bold text-slate-800 font-mono shrink-0">
                                                        Rp {{ number_format($billAmount, 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                                            <div>
                                                <span class="text-[10px] text-slate-400 block">Total Tunggakan</span>
                                                <span class="text-sm font-black text-slate-900 font-mono">Rp {{ number_format($totalPosNominal, 0, ',', '.') }}</span>
                                            </div>
                                            @if($firstPayable)
                                                <button type="button" onclick="openPaymentModal({{ $firstPayable['iuran']->id }}, '{{ addslashes($firstPayable['iuran']->title) }}', {{ $firstPayable['amount'] ?? $firstPayable['iuran']->amount }}, '{{ addslashes($firstPayable['period'] ?? date('F Y')) }}')" class="px-4 py-2 bg-[#1d54d8] hover:bg-[#13389a] text-white rounded-xl font-bold text-xs shadow-sm transition-all flex items-center gap-1.5 active:scale-95 shrink-0">
                                                    <i class="fas fa-qrcode"></i> Bayar Sekarang
                                                </button>
                                            @else
                                                <span class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-xl font-bold text-[11px]">
                                                    <i class="fas fa-spinner fa-spin mr-1"></i> Diverifikasi
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 text-center">
                                        <div class="w-10 h-10 rounded-full {{ !$kk ? 'bg-slate-100 text-slate-500' : 'bg-emerald-50 text-emerald-600' }} flex items-center justify-center mx-auto text-base mb-2">
                                            <i class="fas {{ !$kk ? 'fa-receipt' : 'fa-check-circle' }}"></i>
                                        </div>
                                        <p class="text-xs font-bold text-slate-800">{{ !$kk ? 'Tidak Ada Tagihan Iuran' : 'Seluruh Tagihan Telah Lunas!' }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ !$kk ? 'Akun Administrator tidak memiliki tagihan pribadi.' : 'Tidak ada tunggakan iuran bulan ini.' }}</p>
                                    </div>
                                @endif

                                <!-- Rekening Kas RT Resmi (Mobile Card) -->
                                @if(count($bankAccounts) > 0)
                                    @php $mainBank = $bankAccounts[0]; @endphp
                                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 space-y-2.5">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-slate-800 flex items-center gap-2">
                                                <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#1d54d8] flex items-center justify-center text-xs"><i class="fas fa-university"></i></span>
                                                Rekening Kas RT Resmi
                                            </span>
                                            <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-bold">{{ $mainBank['bank'] }}</span>
                                        </div>
                                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <span class="text-[10px] text-slate-400 block">Nomor Rekening Kas</span>
                                                <span class="text-sm font-black text-slate-900 font-mono tracking-wide block">{{ $mainBank['acc_number'] }}</span>
                                                <span class="text-[10px] text-slate-500 truncate block">a.n {{ $mainBank['acc_name'] }}</span>
                                            </div>
                                            <button type="button" onclick="navigator.clipboard.writeText('{{ $mainBank['acc_number'] }}'); if(window.Swal){ Swal.fire({toast:true, position:'top-end', icon:'success', title:'No. Rekening disalin!', showConfirmButton:false, timer:1500}); } else { alert('Nomor rekening disalin!'); }" class="px-3 py-1.5 bg-white hover:bg-slate-100 border border-slate-200 text-[#1d54d8] rounded-xl text-[11px] font-bold flex items-center gap-1.5 shrink-0 active:scale-95">
                                                <i class="far fa-copy"></i> Salin
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Grid Program Tagihan (Desktop) -->
                            <div class="hidden md:grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-6">
                                @forelse($unpaidBills as $bill)
                                    @php
                                        $iuran = $bill['iuran'];
                                        $status = $bill['status'];
                                        $pem = $bill['payment'];
                                        $billAmount = $bill['amount'] ?? $iuran->amount;
                                        $billPeriod = $bill['period'] ?? date('F Y');
                                    @endphp
                                    <div class="rounded-2xl border {{ $status === 'Pending' ? 'border-blue-200 bg-blue-50/20' : ($status === 'Ditolak' ? 'border-amber-300 bg-amber-50/30' : 'border-slate-200/90 bg-white') }} p-3.5 sm:p-4 shadow-sm flex flex-col justify-between transition-all hover:shadow-md">
                                        <div>
                                            <!-- Top Status & Category -->
                                            <div class="flex items-center justify-between gap-2 mb-2">
                                                <span class="px-2.5 py-0.5 rounded-full text-[9px] font-bold {{ $status === 'Pending' ? 'bg-blue-50 text-blue-700 border border-blue-200' : ($status === 'Ditolak' ? 'bg-amber-50 text-amber-700 border border-amber-200' : ($status === 'Cicilan' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-rose-50 text-rose-600 border border-rose-200')) }}">
                                                    {{ $status === 'Pending' ? 'Menunggu Verifikasi' : ($status === 'Ditolak' ? 'Struk Ditolak' : ($status === 'Cicilan' ? 'Cicilan / Sisa' : 'Belum Dibayar')) }}
                                                </span>
                                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold">
                                                    {{ $billPeriod }}
                                                </span>
                                            </div>

                                            <h3 class="text-sm font-bold text-slate-800 mb-0.5 leading-snug">
                                                {{ $iuran->title }}
                                            </h3>
                                            <p class="text-[11px] text-slate-500 line-clamp-2 leading-relaxed mb-3">
                                                {{ $iuran->description ?? 'Iuran operasional dan pemeliharaan lingkungan Cluster Orchid E.' }}
                                            </p>
                                        </div>

                                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                                            <div>
                                                <span class="text-[10px] font-medium text-slate-400 block">{{ $status === 'Cicilan' ? 'Sisa Tagihan' : 'Total Pembayaran' }}</span>
                                                <span class="text-sm sm:text-base font-black text-slate-900 font-mono">
                                                    Rp {{ number_format($billAmount, 0, ',', '.') }}
                                                </span>
                                            </div>

                                            @if($status === 'Belum Lunas' || $status === 'Ditolak' || $status === 'Cicilan')
                                                <button type="button" onclick="openPaymentModal({{ $iuran->id }}, '{{ addslashes($iuran->title) }}', {{ $billAmount }}, '{{ addslashes($billPeriod) }}')" class="px-3.5 py-2 {{ $status === 'Ditolak' ? 'bg-amber-500 hover:bg-amber-600' : 'bg-[#1d54d8] hover:bg-[#13389a]' }} text-white rounded-xl font-bold text-xs shadow-sm transition-all flex items-center gap-1.5 active:scale-95 shrink-0">
                                                    <i class="fas {{ $status === 'Ditolak' ? 'fa-redo-alt' : 'fa-qrcode' }}"></i> {{ $status === 'Ditolak' ? 'Upload Ulang' : ($status === 'Cicilan' ? 'Bayar Sisa' : 'Bayar Sekarang') }}
                                                </button>
                                            @elseif($status === 'Pending')
                                                <div class="p-2 sm:p-2.5 bg-blue-50 rounded-xl text-center space-y-0.5">
                                                    <span class="text-[10px] sm:text-[10.5px] font-bold text-blue-700 block flex items-center justify-center gap-1">
                                                        <i class="fas fa-spinner fa-spin text-xs"></i> Sedang diverifikasi RT
                                                    </span>
                                                    <span class="text-[9px] text-slate-400 block truncate">
                                                        Metode: {{ $pem->payment_method ?? 'Transfer' }} &bull; {{ date('d M Y', strtotime($pem->payment_date ?? now())) }}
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

                            <!-- Payment Information Banner & Official Bank Accounts (Desktop) -->
                            <div class="hidden md:block mt-6 p-4 sm:p-6 rounded-2xl bg-gradient-to-r from-[#2a2185] via-indigo-950 to-slate-900 text-white shadow-md space-y-3 sm:space-y-4 border border-indigo-900/40">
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
                            @php
                                $groupedHistory = $allPayments->groupBy(function ($p) {
                                    if (!empty($p->batch_id)) {
                                        return 'batch-' . $p->batch_id;
                                    }
                                    if (!empty($p->proof_file)) {
                                        return 'proof-' . $p->iuran_id . '-' . $p->status . '-' . $p->proof_file;
                                    }
                                    return 'single-' . $p->id;
                                })->map(function ($grp) {
                                    $sorted = $grp->sortBy('id')->values();
                                    $rep = clone $sorted->first();
                                    $rep->grouped_amount = (float) $sorted->sum('amount_paid');
                                    $rep->grouped_ids = $sorted->pluck('id')->implode(',');
                                    $rep->grouped_count = $sorted->count();
                                    $rep->grouped_period = $sorted->count() > 1
                                        ? ($sorted->first()->period_month . ' s/d ' . $sorted->last()->period_month . ' (' . $sorted->count() . ' Bulan)')
                                        : $rep->display_period;
                                    return $rep;
                                })->values();
                            @endphp
                            
                            <!-- Mobile Card List View (Khusus Layanan HP) -->
                            <div class="block md:hidden space-y-2.5">
                                @forelse($groupedHistory as $pem)
                                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2.5 shadow-sm">
                                        <div class="flex items-center justify-between">
                                            <span class="font-mono font-bold text-[10.5px] text-slate-900">
                                                KWT-RT02-{{ str_pad($pem->id, 5, '0', STR_PAD_LEFT) }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded-md text-[8.5px] font-black uppercase {{ $pem->status === 'Lunas' ? 'bg-emerald-100 text-emerald-800' : ($pem->status === 'Cicilan' ? 'bg-amber-100 text-amber-800' : ($pem->status === 'Pending' ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800')) }}">
                                                {{ $pem->status }}
                                            </span>
                                        </div>

                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <h4 class="text-xs font-black text-slate-800">{{ $pem->iuran->title ?? 'Iuran RT' }}</h4>
                                                <p class="text-[10px] text-slate-400 font-medium">Periode: {{ $pem->grouped_period ?? $pem->display_period }} &bull; {{ $pem->payment_date ? date('d M Y', strtotime($pem->payment_date)) : '-' }}</p>
                                            </div>
                                            <div class="text-right shrink-0">
                                                <p class="text-xs font-black font-mono text-slate-900">Rp {{ number_format($pem->grouped_amount ?? $pem->amount_paid, 0, ',', '.') }}</p>
                                                <span class="text-[9.5px] text-slate-500 font-semibold">{{ $pem->payment_method }}</span>
                                            </div>
                                        </div>

                                        <div class="pt-2 border-t border-slate-200 flex items-center justify-end gap-2">
                                            @if(in_array($pem->status, ['Lunas', 'Cicilan']))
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
                                                    data-payment-id="{{ $pem->id }}"
                                                    data-payment-ids="{{ ($pem->grouped_count ?? 1) > 1 ? $pem->grouped_ids : '' }}"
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
                                        @forelse($groupedHistory as $pem)
                                            <tr class="hover:bg-slate-50/70 transition-colors">
                                                <td class="p-3.5 font-mono font-bold text-slate-900">
                                                    KWT-RT02-{{ str_pad($pem->id, 5, '0', STR_PAD_LEFT) }}
                                                </td>
                                                <td class="p-3.5 font-bold text-slate-800">
                                                    {{ $pem->iuran->title ?? 'Iuran RT' }}
                                                </td>
                                                <td class="p-3.5">
                                                    <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded text-[10.5px] font-semibold">
                                                        {{ $pem->grouped_period ?? $pem->display_period }}
                                                    </span>
                                                </td>
                                                <td class="p-3.5">
                                                    {{ $pem->payment_date ? date('d M Y', strtotime($pem->payment_date)) : '-' }}
                                                </td>
                                                <td class="p-3.5 font-mono font-black text-slate-900">
                                                    Rp {{ number_format($pem->grouped_amount ?? $pem->amount_paid, 0, ',', '.') }}
                                                </td>
                                                <td class="p-3.5">
                                                    <span class="inline-flex items-center gap-1 font-bold text-slate-600">
                                                        <i class="fas {{ $pem->payment_method === 'QRIS' ? 'fa-qrcode text-indigo-500' : ($pem->payment_method === 'Transfer' ? 'fa-money-bill-transfer text-emerald-500' : 'fa-money-bill-wave text-amber-500') }}"></i>
                                                        {{ $pem->payment_method }}
                                                    </span>
                                                </td>
                                                <td class="p-3.5">
                                                    <span class="px-2.5 py-1 rounded-full text-[9.5px] font-black uppercase {{ $pem->status === 'Lunas' ? 'bg-emerald-100 text-emerald-800' : ($pem->status === 'Cicilan' ? 'bg-amber-100 text-amber-800' : ($pem->status === 'Pending' ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800')) }}">
                                                        {{ $pem->status }}
                                                    </span>
                                                </td>
                                                <td class="p-3.5 text-center">
                                                    <div class="flex items-center justify-center gap-1.5">
                                                        @if(in_array($pem->status, ['Lunas', 'Cicilan']))
                                                            <button type="button" 
                                                                data-receipt-no="KWT-RT02-{{ str_pad($pem->id, 5, '0', STR_PAD_LEFT) }}"
                                                                data-title="{{ $pem->iuran?->title ?? 'Iuran RT' }}"
                                                                data-amount="Rp {{ number_format($pem->amount_paid, 0, ',', '.') }}"
                                                                data-payer="{{ $pem->warga?->name ?? ($pem->kartuKeluarga?->kepalaKeluarga?->name ?? ($pem->kartuKeluarga?->wargas?->first()?->name ?? ($warga->name ?? 'Warga RT 02'))) }}"
                                                                data-house="{{ $pem->kartuKeluarga?->house_number ? 'Blok ' . $pem->kartuKeluarga->house_number : ($kk->house_number ? 'Blok ' . $kk->house_number : 'Cluster Orchid E') }}"
                                                                data-period="{{ $pem->display_period }}"
                                                                data-date="{{ $pem->payment_date ? date('d F Y', strtotime($pem->payment_date)) : date('d F Y') }}"
                                                                data-method="{{ $pem->payment_method }}"
                                                                data-status="{{ $pem->status }}"
                                                                data-payment-id="{{ $pem->id }}"
                                                                data-payment-ids="{{ ($pem->grouped_count ?? 1) > 1 ? $pem->grouped_ids : '' }}"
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

                </div>
            </main>
        </div>
    </div>


    <!-- ================= MODAL KONFIRMASI PEMBAYARAN IURAN ================= -->
    <div id="payment-modal" class="fixed inset-0 z-[9999] hidden flex items-end sm:items-start justify-center bg-slate-900/50 backdrop-blur-xs sm:p-4 sm:py-6 overflow-y-auto">
        <div class="bg-white rounded-t-2xl sm:rounded-xl shadow-2xl border border-slate-100 w-full max-w-md overflow-hidden sm:my-6 animate-fadeIn">
            
            <!-- Modal Header -->
            <div class="px-5 py-4 bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-700 text-white flex items-center justify-between shrink-0 relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
                <div class="flex items-center gap-3 relative z-10">
                    <div class="w-10 h-10 rounded-2xl bg-white/15 backdrop-blur-md border border-white/20 flex items-center justify-center text-base shadow-inner">
                        <i class="fas fa-wallet text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold tracking-tight leading-tight">Konfirmasi Pembayaran</h3>
                        <p class="text-xs text-blue-100 font-medium mt-0.5">Kirim bukti bayar untuk diverifikasi Bendahara RT</p>
                    </div>
                </div>
                <button type="button" onclick="closePaymentModal()" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-xs transition-colors relative z-10 cursor-pointer">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('portal-warga.tagihan.bayar') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
                @csrf
                
                <input type="hidden" name="iuran_id" id="modal-iuran-id" value="">
                <input type="hidden" name="period_month" id="modal-period" value="{{ date('F Y') }}">
                <input type="hidden" name="payment_date" id="modal-payment-date" value="{{ date('Y-m-d') }}">

                <!-- Kartu Ringkasan Tagihan (Hero Summary Card) -->
                <div class="bg-gradient-to-br from-blue-50/90 to-indigo-50/70 border border-blue-200/80 rounded-2xl p-4 relative overflow-hidden">
                    <div class="flex items-center justify-between mb-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-700 bg-blue-100/80 px-2.5 py-1 rounded-full">
                            <i class="fas fa-check-circle text-blue-600"></i>
                            Tagihan yang Dibayar
                        </span>
                        <span id="modal-display-date" class="text-[11px] font-medium text-slate-500">{{ date('d M Y') }}</span>
                    </div>

                    <div class="mt-2">
                        <h4 class="font-extrabold text-slate-800 text-sm sm:text-base leading-snug" id="modal-display-title">
                            Iuran Lingkungan RT
                        </h4>
                        <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5">
                            <i class="fas fa-calendar-alt text-slate-400 shrink-0"></i>
                            <strong id="modal-display-period" class="text-slate-700 font-semibold">{{ date('F Y') }}</strong>
                        </p>
                    </div>

                    <div class="mt-3 pt-3 border-t border-blue-200/60 flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-600">Total Ditransfer</span>
                        <span class="text-lg sm:text-xl font-extrabold text-blue-700 tracking-tight" id="modal-display-amount">Rp 0</span>
                    </div>
                </div>

                <!-- Nominal Pembayaran Fleksibel (Bisa Cicilan / Multi-Bulan) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                        <span>Nominal Yang Ditransfer (Rp) <span class="text-rose-500">*</span></span>
                        <span class="text-[11px] text-slate-500 font-semibold bg-slate-100 px-2 py-0.5 rounded-md" id="modal-tarif-hint">Tarif normal: Rp 0/bln</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-3.5 text-sm font-bold text-slate-400 select-none">Rp</span>
                        <input type="number" name="amount_paid" id="modal-amount" min="1000" step="1000" required
                            oninput="document.getElementById('modal-display-amount').innerText = 'Rp ' + Number(this.value || 0).toLocaleString('id-ID'); updateWargaAllocationPreview();"
                            class="w-full pl-10 pr-20 py-2.5 bg-white border-2 border-blue-500/80 focus:border-blue-600 focus:ring-4 focus:ring-blue-500/10 rounded-2xl text-base font-extrabold font-mono text-slate-800 outline-none transition">
                        <div class="absolute right-2 flex items-center gap-1">
                            <button type="button" onclick="adjustWargaNominal(-50000)" class="w-7 h-7 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center text-xs cursor-pointer" title="Kurangi Rp 50.000">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" onclick="adjustWargaNominal(50000)" class="w-7 h-7 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center text-xs cursor-pointer" title="Tambah Rp 50.000">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div id="modal-allocation-preview" class="mt-2.5 p-3 bg-slate-50/90 border border-slate-200/80 rounded-xl text-[11px] space-y-1.5">
                        <span class="text-slate-400 font-semibold">Masukkan nominal untuk melihat pembagian bulan...</span>
                    </div>
                </div>

                @php
                    $bankList = $paymentMethods->where('category', 'Bank');
                    $activeCategories = [];
                    if ($bankList->count() > 0) $activeCategories[] = 'Transfer';
                    if ($qrisMethods->count() > 0) $activeCategories[] = 'QRIS';
                    if ($cashMethods->count() > 0) $activeCategories[] = 'Cash';
                    $totalCategories = count($activeCategories);
                    $defaultMethod = $activeCategories[0] ?? 'Transfer';
                @endphp

                @if($totalCategories <= 1)
                    <input type="hidden" name="payment_method" value="{{ $defaultMethod }}">
                @else
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Pilih Metode Pembayaran <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-{{ $totalCategories }} gap-2">
                            @if($bankList->count() > 0)
                                <label class="cursor-pointer">
                                    <input type="radio" name="payment_method" value="Transfer" {{ $defaultMethod === 'Transfer' ? 'checked' : '' }} class="hidden peer" onchange="toggleMethodGuide('Transfer')">
                                    <div class="p-2.5 text-center rounded-xl border-2 border-slate-200 peer-checked:border-[#1d54d8] peer-checked:bg-blue-50/70 transition-all">
                                        <i class="fas fa-university text-base text-[#1d54d8] mb-1"></i>
                                        <p class="text-[11px] font-bold text-slate-800">Transfer</p>
                                        <span class="text-[9px] text-slate-400 truncate block">{{ $bankList->pluck('code')->filter()->implode('/') ?: $bankList->pluck('name')->implode('/') }}</span>
                                    </div>
                                </label>
                            @endif

                            @if($qrisMethods->count() > 0)
                                <label class="cursor-pointer">
                                    <input type="radio" name="payment_method" value="QRIS" {{ $defaultMethod === 'QRIS' ? 'checked' : '' }} class="hidden peer" onchange="toggleMethodGuide('QRIS')">
                                    <div class="p-2.5 text-center rounded-xl border-2 border-slate-200 peer-checked:border-[#1d54d8] peer-checked:bg-blue-50/70 transition-all">
                                        <i class="fas fa-qrcode text-base text-[#1d54d8] mb-1"></i>
                                        <p class="text-[11px] font-bold text-slate-800">QRIS RT</p>
                                        <span class="text-[9px] text-slate-400">Semua e-Wallet</span>
                                    </div>
                                </label>
                            @endif

                            @if($cashMethods->count() > 0)
                                <label class="cursor-pointer">
                                    <input type="radio" name="payment_method" value="Cash" {{ $defaultMethod === 'Cash' ? 'checked' : '' }} class="hidden peer" onchange="toggleMethodGuide('Cash')">
                                    <div class="p-2.5 text-center rounded-xl border-2 border-slate-200 peer-checked:border-[#1d54d8] peer-checked:bg-blue-50/70 transition-all">
                                        <i class="fas fa-hand-holding-dollar text-base text-amber-600 mb-1"></i>
                                        <p class="text-[11px] font-bold text-slate-800">Tunai</p>
                                        <span class="text-[9px] text-slate-400">Ke Bendahara</span>
                                    </div>
                                </label>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Panduan Pembayaran Berdasarkan Metode Aktif -->
                <div id="guide-transfer" class="{{ $defaultMethod === 'Transfer' ? '' : 'hidden' }} p-3 bg-slate-50 rounded-xl border border-slate-200/80 text-xs space-y-2">
                    <span class="text-[10px] font-bold text-slate-500 block">Rekening Tujuan Resmi:</span>
                    <div class="space-y-1.5 max-h-44 overflow-y-auto">
                        @forelse($bankList as $bank)
                            <div class="flex items-center justify-between p-2.5 bg-white rounded-xl border border-slate-200 cursor-pointer hover:border-[#1d54d8] transition-all" onclick="navigator.clipboard.writeText('{{ $bank->account_number }}'); if(window.Swal){ Swal.fire({toast:true, position:'top-end', icon:'success', title:'No. Rekening disalin!', showConfirmButton:false, timer:1500}); } else { alert('No. Rekening disalin!'); }">
                                <div class="min-w-0">
                                    <span class="font-bold text-slate-800 block text-xs">{{ $bank->name }}</span>
                                    <span class="font-black text-[#13389a] font-mono tracking-wide text-sm">{{ $bank->account_number }}</span>
                                    <span class="text-[10px] text-slate-500 block">a.n. {{ $bank->account_name }}</span>
                                </div>
                                <span class="text-[10px] text-[#1d54d8] bg-blue-50 px-2.5 py-1 rounded-lg flex items-center gap-1 font-bold shrink-0"><i class="far fa-copy"></i> Salin</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic">Belum ada daftar rekening bank yang aktif.</p>
                        @endforelse
                    </div>
                </div>

                <div id="guide-qris" class="{{ $defaultMethod === 'QRIS' ? '' : 'hidden' }} p-3 bg-blue-50/50 rounded-xl border border-blue-200 text-xs text-slate-800 space-y-2">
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

                <div id="guide-cash" class="{{ $defaultMethod === 'Cash' ? '' : 'hidden' }} p-3.5 bg-amber-50/70 rounded-xl border border-amber-200 text-xs text-amber-900 space-y-2">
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
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-bold text-slate-700">
                            Upload Bukti Transfer / Struk <span class="text-rose-500">*</span>
                        </label>
                        <span class="text-[10px] font-extrabold tracking-wide text-rose-600 bg-rose-50 border border-rose-200/70 px-2 py-0.5 rounded-full uppercase">
                            Wajib Diunggah
                        </span>
                    </div>
                    <label for="proof_file_input" class="group relative flex flex-col items-center justify-center w-full p-4 border-2 border-dashed border-slate-300 hover:border-blue-500 bg-slate-50/60 hover:bg-blue-50/40 rounded-xl cursor-pointer transition">
                        <input type="file" name="proof_file" id="proof_file_input" accept="image/jpeg,image/png,image/jpg,image/webp" required class="sr-only" onchange="previewWargaProof(this)">
                        <div id="upload-placeholder" class="flex flex-col items-center text-center">
                            <div class="w-10 h-10 rounded-full bg-blue-100/80 text-blue-600 group-hover:scale-110 transition flex items-center justify-center mb-2">
                                <i class="fas fa-cloud-upload-alt text-base"></i>
                            </div>
                            <p class="text-xs font-bold text-slate-700">
                                <span class="text-blue-600 underline">Pilih file struk</span> atau seret ke sini
                            </p>
                            <p class="text-[11px] text-slate-400 mt-0.5">JPG, PNG, atau WEBP</p>
                        </div>
                        <div id="compression-preview-box" class="hidden w-full flex flex-col items-center gap-2">
                            <img id="compression-thumb" src="" alt="Preview Bukti" class="max-h-40 rounded-lg object-contain border border-blue-200 bg-white shadow-xs">
                            <span class="text-[11px] font-bold text-[#13389a] flex items-center gap-1.5">
                                <i class="fas fa-check-circle text-[#1d54d8]"></i> Foto bukti siap diunggah (klik untuk ganti)
                            </span>
                            <p class="hidden" id="compression-stats"></p>
                        </div>
                    </label>
                </div>

                <!-- Catatan Tambahan -->
                <div>
                    <label class="text-xs font-bold text-slate-700 block mb-1.5">
                        Catatan Tambahan <span class="text-slate-400 font-medium">(Opsional)</span>
                    </label>
                    <div class="relative">
                        <i class="fas fa-comment-alt text-xs text-slate-400 absolute left-3.5 top-3.5"></i>
                        <input type="text" name="note" placeholder="Contoh: Transfer via m-BCA a.n Budi" class="w-full pl-9 pr-4 py-2.5 bg-slate-50 focus:bg-white border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl text-xs text-slate-700 placeholder:text-slate-400 outline-none transition">
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="pt-3 border-t border-slate-100 flex items-center gap-3">
                    <button type="button" onclick="closePaymentModal()" class="px-4 py-3 rounded-xl border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-600 font-bold text-xs transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-3 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 active:scale-[0.98] text-white font-bold text-xs shadow-lg shadow-blue-600/25 flex items-center justify-center gap-2 transition cursor-pointer">
                        <i class="fas fa-paper-plane"></i>
                        <span>Kirim Konfirmasi Bayar</span>
                    </button>
                </div>
            </form>

        </div>
    </div>


    <!-- ================= MODAL KUITANSI RESMI DIGITAL RT 02 ================= -->
    <div id="receipt-modal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-white rounded-xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden my-8 animate-fadeIn printable-area">
            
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
                        <h2 class="text-sm font-black uppercase text-slate-950">RT 02, RT 04, dan RT 05 RW 09 CLUSTER ORCHID E</h2>
                        <p class="text-[9.5px] text-slate-600 font-medium leading-tight">HARVEST CITY, DESA CIKARAGEMAN, KEC. SETU, KAB. BEKASI - JAWA BARAT 17320</p>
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
                    amount = firstBill.amount ?? firstBill.iuran.amount;
                    period = period || firstBill.period || '';
                }
            }

            period = period || "{{ date('F Y') }}";

            // Tampilkan info program iuran langsung tanpa dropdown
            document.getElementById('modal-display-title').innerText = title || 'Iuran Lingkungan RT';
            document.getElementById('modal-display-amount').innerText = 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
            const tarifHint = document.getElementById('modal-tarif-hint');
            if (tarifHint) tarifHint.innerText = 'Tarif normal: Rp ' + Number(amount || 0).toLocaleString('id-ID') + '/bln';
            const firstUnpaid = wargaUnpaidBills.length > 0 ? wargaUnpaidBills[0].period : period;
            const lastUnpaid = wargaUnpaidBills.length > 0 ? wargaUnpaidBills[wargaUnpaidBills.length - 1].period : period;
            const rangeText = firstUnpaid === lastUnpaid ? `Tunggakan: ${firstUnpaid}` : `Tunggakan: ${firstUnpaid} s/d ${lastUnpaid}`;
            document.getElementById('modal-display-period').innerText = rangeText;
            document.getElementById('modal-display-date').innerText = "{{ date('d F Y') }}";

            // Set inputs
            document.getElementById('modal-iuran-id').value = iuranId || 1;
            document.getElementById('modal-amount').value = amount || 0;
            updateWargaAllocationPreview();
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
            const pid = el.dataset.paymentId;
            const pids = el.dataset.paymentIds || '';
            if (pid) {
                showReceiptModal(pid, pids);
                return;
            }
        }

        function showReceiptModal(paymentId, paymentIds = '') {
            if (!paymentId) return;

            Swal.fire({
                title: 'Memuat Kuitansi Digital...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            const idsQuery = paymentIds ? ('?ids=' + encodeURIComponent(paymentIds)) : '';
            fetch("{{ url('/portal-warga/kuitansi') }}/" + paymentId + idsQuery, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(res => res.json())
                .then(data => {
                    if (data && data.status === 'success') {
                        Swal.fire({
                            title: '',
                            html: `
                                <div class="text-left font-sans select-text">
                                    <div class="bg-gradient-to-br from-[#0c2368] via-[#13389a] to-[#1d54d8] -mx-4 -mt-4 sm:-mx-5 sm:-mt-5 px-4 py-3.5 rounded-t-2xl text-white mb-3.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <img src="{{ asset('img/harvest_city.jpg') }}" alt="Harvest City" class="w-10 h-10 rounded-xl object-cover bg-white p-0.5 shadow-sm shrink-0">
                                                <div class="min-w-0">
                                                    <h4 class="font-bold text-sm leading-tight truncate">Kuitansi Resmi Kas RT</h4>
                                                    <p class="text-[10.5px] text-blue-100/90 truncate">${data.rt_label || 'RT 02 / RW 09'} &bull; Cluster Orchid E</p>
                                                </div>
                                            </div>
                                            <span class="px-2.5 py-0.5 ${data.payment_status === 'Cicilan' ? 'bg-amber-400/30 text-amber-100 border-amber-300/50' : 'bg-emerald-400/25 text-emerald-100 border-emerald-300/40'} border text-[10px] font-bold rounded-full uppercase shrink-0">${data.payment_status === 'Cicilan' ? 'CICILAN' : 'LUNAS'}</span>
                                        </div>
                                        <div class="mt-2.5 px-2.5 py-1 rounded-lg bg-white/10 border border-white/15 flex items-center justify-between text-[10.5px]">
                                            <span class="text-blue-100/80">No. Kuitansi</span>
                                            <span class="font-mono font-bold text-white tracking-wide">${data.receipt_no}</span>
                                        </div>
                                    </div>

                                    <div class="bg-slate-50 rounded-xl border border-slate-200/80 p-3 space-y-2 text-xs">
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Jenis Iuran</span><span class="font-bold text-slate-900 text-right">${data.title}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Periode</span><span class="font-bold text-slate-900">${data.period_month}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Warga Pembayar</span><span class="font-bold text-slate-900 text-right">${data.payer_name}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Rumah / Blok</span><span class="font-bold text-slate-900">${data.house_number}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Tanggal Bayar</span><span class="font-bold text-slate-900">${data.payment_date}</span></div>
                                        <div class="flex justify-between items-center gap-2"><span class="text-slate-500">Metode Bayar</span><span class="font-bold text-slate-900">${data.payment_method}</span></div>
                                        <div class="pt-2 border-t border-slate-200 flex justify-between items-center gap-2">
                                            <span class="text-slate-500">Disetujui Oleh</span>
                                            <span class="font-bold text-[#13389a] text-right">${data.verified_by} (${data.verified_role || 'Bendahara RT'})</span>
                                        </div>
                                        <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
                                            <span class="font-bold text-slate-700">Total Diterima</span>
                                            <span class="font-black text-emerald-600 font-mono text-base">${data.amount_formatted}</span>
                                        </div>
                                    </div>

                                    <div class="mt-3.5 flex items-center gap-2">
                                        <a href="${data.print_url || ('{{ url('/portal-warga/kuitansi') }}/' + paymentId + (paymentIds ? '?ids=' + encodeURIComponent(paymentIds) + '&print=1' : '?print=1'))}" target="_blank" class="flex-1 py-2.5 px-3 rounded-xl bg-[#1d54d8] hover:bg-[#13389a] active:scale-[0.98] text-white text-xs font-bold text-center flex items-center justify-center gap-1.5 shadow-sm transition-all cursor-pointer">
                                            <i class="fas fa-print text-xs"></i> Cetak / Simpan PDF
                                        </a>
                                        <button type="button" onclick="Swal.close();" class="py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all cursor-pointer">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            `,
                            showCloseButton: false,
                            showConfirmButton: false,
                            customClass: { popup: 'rounded-2xl shadow-2xl p-4 sm:p-5 border border-slate-200 bg-white max-w-md w-full' }
                        });
                    } else {
                        Swal.fire('Gagal', 'Kuitansi tidak ditemukan.', 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Gagal memuat kuitansi dari server.', 'error');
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
                                statsEl.innerHTML = `<strong>${displayOrig}</strong> &rarr; <strong class="text-emerald-700 font-mono">${displayComp}</strong> <span class="px-1.5 py-0.2 bg-emerald-100 text-emerald-800 rounded font-bold text-[9.5px]">Hemat ${savedPercent}%</span>`;
                            }
                        }, 'image/jpeg', 0.78);
                    };
                    img.src = event.target.result;
                };
                reader.readAsDataURL(file);
            });
        }


        var wargaUnpaidBills = @json(collect($activeBills ?? [])->filter(fn($b) => ($b['status'] ?? '') !== 'Pending' && ($b['status'] ?? '') !== 'Lunas')->map(fn($b) => ['period' => $b['period'] ?? '', 'amount' => (float) ($b['amount'] ?? 0)])->values());

        function previewWargaProof(input) {
            const file = input?.files?.[0];
            const placeholder = document.getElementById('upload-placeholder');
            const previewBox = document.getElementById('compression-preview-box');
            const thumb = document.getElementById('compression-thumb');
            if (!file) {
                placeholder?.classList.remove('hidden');
                previewBox?.classList.add('hidden');
                return;
            }
            if (thumb) {
                thumb.src = URL.createObjectURL(file);
            }
            placeholder?.classList.add('hidden');
            previewBox?.classList.remove('hidden');
        }

        function setWargaNominal(val) {
            const input = document.getElementById('modal-amount');
            if (!input) return;
            input.value = val;
            document.getElementById('modal-display-amount').innerText = 'Rp ' + Number(val).toLocaleString('id-ID');
            updateWargaAllocationPreview();
        }

        function adjustWargaNominal(delta) {
            const input = document.getElementById('modal-amount');
            if (!input) return;
            const nextVal = Math.max(0, Number(input.value || 0) + delta);
            setWargaNominal(nextVal);
        }

        function updateWargaAllocationPreview() {
            const previewEl = document.getElementById('modal-allocation-preview');
            if (!previewEl) return;

            let remaining = Number(document.getElementById('modal-amount')?.value || 0);
            if (remaining <= 0) {
                previewEl.innerHTML = '<span class="text-slate-400 font-semibold">Masukkan nominal untuk melihat pembagian bulan...</span>';
                return;
            }

            if (!wargaUnpaidBills.length) {
                previewEl.innerHTML = '<span class="text-emerald-700 font-bold">Semua tunggakan sudah lunas.</span>';
                return;
            }

            let html = '<div class="text-[10px] font-extrabold text-slate-600 uppercase tracking-wider mb-1">Otomatis Dibagi ke Bulan Menunggak:</div>';
            for (const bill of wargaUnpaidBills) {
                if (remaining <= 0) break;
                const due = Number(bill.amount || 0);
                if (due <= 0) continue;
                const pay = Math.min(remaining, due);
                remaining -= pay;
                const isFull = pay >= due;
                const badge = isFull
                    ? '<span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[9px] font-black uppercase">Lunas</span>'
                    : '<span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[9px] font-black uppercase">Cicilan</span>';

                html += `
                    <div class="flex items-center justify-between gap-2 py-0.5 border-b border-slate-200/70 last:border-0">
                        <span class="font-bold text-slate-700">${bill.period}</span>
                        <div class="flex items-center gap-1.5">
                            <span class="font-mono font-black text-slate-800">Rp ${pay.toLocaleString('id-ID')}</span>
                            ${badge}
                        </div>
                    </div>
                `;
            }
            if (remaining > 0) {
                html += `<div class="text-[10px] font-bold text-blue-700 pt-1">Sisa lebih bayar: Rp ${remaining.toLocaleString('id-ID')}</div>`;
            }
            previewEl.innerHTML = html;
        }
    </script>

    <!-- Mobile Bottom Navigation Bar -->
    @include('layouts.bottom-nav')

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
            var wargaUnpaidBills = @json(collect($activeBills ?? [])->filter(fn($b) => ($b['status'] ?? '') !== 'Pending' && ($b['status'] ?? '') !== 'Lunas')->map(fn($b) => ['period' => $b['period'] ?? '', 'amount' => (float) ($b['amount'] ?? 0)])->values());

        function previewWargaProof(input) {
            const file = input?.files?.[0];
            const placeholder = document.getElementById('upload-placeholder');
            const previewBox = document.getElementById('compression-preview-box');
            const thumb = document.getElementById('compression-thumb');
            if (!file) {
                placeholder?.classList.remove('hidden');
                previewBox?.classList.add('hidden');
                return;
            }
            if (thumb) {
                thumb.src = URL.createObjectURL(file);
            }
            placeholder?.classList.add('hidden');
            previewBox?.classList.remove('hidden');
        }

        function setWargaNominal(val) {
            const input = document.getElementById('modal-amount');
            if (!input) return;
            input.value = val;
            document.getElementById('modal-display-amount').innerText = 'Rp ' + Number(val).toLocaleString('id-ID');
            updateWargaAllocationPreview();
        }

        function adjustWargaNominal(delta) {
            const input = document.getElementById('modal-amount');
            if (!input) return;
            const nextVal = Math.max(0, Number(input.value || 0) + delta);
            setWargaNominal(nextVal);
        }

        function updateWargaAllocationPreview() {
            const previewEl = document.getElementById('modal-allocation-preview');
            if (!previewEl) return;

            let remaining = Number(document.getElementById('modal-amount')?.value || 0);
            if (remaining <= 0) {
                previewEl.innerHTML = '<span class="text-slate-400 font-semibold">Masukkan nominal untuk melihat pembagian bulan...</span>';
                return;
            }

            if (!wargaUnpaidBills.length) {
                previewEl.innerHTML = '<span class="text-emerald-700 font-bold">Semua tunggakan sudah lunas.</span>';
                return;
            }

            let html = '<div class="text-[10px] font-extrabold text-slate-600 uppercase tracking-wider mb-1">Otomatis Dibagi ke Bulan Menunggak:</div>';
            for (const bill of wargaUnpaidBills) {
                if (remaining <= 0) break;
                const due = Number(bill.amount || 0);
                if (due <= 0) continue;
                const pay = Math.min(remaining, due);
                remaining -= pay;
                const isFull = pay >= due;
                const badge = isFull
                    ? '<span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[9px] font-black uppercase">Lunas</span>'
                    : '<span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[9px] font-black uppercase">Cicilan</span>';

                html += `
                    <div class="flex items-center justify-between gap-2 py-0.5 border-b border-slate-200/70 last:border-0">
                        <span class="font-bold text-slate-700">${bill.period}</span>
                        <div class="flex items-center gap-1.5">
                            <span class="font-mono font-black text-slate-800">Rp ${pay.toLocaleString('id-ID')}</span>
                            ${badge}
                        </div>
                    </div>
                `;
            }
            if (remaining > 0) {
                html += `<div class="text-[10px] font-bold text-blue-700 pt-1">Sisa lebih bayar: Rp ${remaining.toLocaleString('id-ID')}</div>`;
            }
            previewEl.innerHTML = html;
        }
    </script>
    @endif
    <style>
        @keyframes targetPulseBorder {
            0%, 100% { box-shadow: 0 0 0 0 rgba(29, 84, 216, 0); }
            50% { box-shadow: 0 0 0 4px rgba(29, 84, 216, 0.35); background-color: rgba(29, 84, 216, 0.05); }
        }
        .target-highlight-pulse { animation: targetPulseBorder 0.85s ease-in-out 3; }
    </style>
    <script>
        (function() {
            const hl = new URLSearchParams(window.location.search).get('highlight');
            if (!hl) return;
            const el = document.getElementById(hl);
            if (el) {
                setTimeout(() => {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    el.classList.add('target-highlight-pulse');
                    setTimeout(() => el.classList.remove('target-highlight-pulse'), 2800);
                }, 150);
            }
        })();
        var wargaUnpaidBills = @json(collect($activeBills ?? [])->filter(fn($b) => ($b['status'] ?? '') !== 'Pending' && ($b['status'] ?? '') !== 'Lunas')->map(fn($b) => ['period' => $b['period'] ?? '', 'amount' => (float) ($b['amount'] ?? 0)])->values());

        function previewWargaProof(input) {
            const file = input?.files?.[0];
            const placeholder = document.getElementById('upload-placeholder');
            const previewBox = document.getElementById('compression-preview-box');
            const thumb = document.getElementById('compression-thumb');
            if (!file) {
                placeholder?.classList.remove('hidden');
                previewBox?.classList.add('hidden');
                return;
            }
            if (thumb) {
                thumb.src = URL.createObjectURL(file);
            }
            placeholder?.classList.add('hidden');
            previewBox?.classList.remove('hidden');
        }

        function setWargaNominal(val) {
            const input = document.getElementById('modal-amount');
            if (!input) return;
            input.value = val;
            document.getElementById('modal-display-amount').innerText = 'Rp ' + Number(val).toLocaleString('id-ID');
            updateWargaAllocationPreview();
        }

        function adjustWargaNominal(delta) {
            const input = document.getElementById('modal-amount');
            if (!input) return;
            const nextVal = Math.max(0, Number(input.value || 0) + delta);
            setWargaNominal(nextVal);
        }

        function updateWargaAllocationPreview() {
            const previewEl = document.getElementById('modal-allocation-preview');
            if (!previewEl) return;

            let remaining = Number(document.getElementById('modal-amount')?.value || 0);
            if (remaining <= 0) {
                previewEl.innerHTML = '<span class="text-slate-400 font-semibold">Masukkan nominal untuk melihat pembagian bulan...</span>';
                return;
            }

            if (!wargaUnpaidBills.length) {
                previewEl.innerHTML = '<span class="text-emerald-700 font-bold">Semua tunggakan sudah lunas.</span>';
                return;
            }

            let html = '<div class="text-[10px] font-extrabold text-slate-600 uppercase tracking-wider mb-1">Otomatis Dibagi ke Bulan Menunggak:</div>';
            for (const bill of wargaUnpaidBills) {
                if (remaining <= 0) break;
                const due = Number(bill.amount || 0);
                if (due <= 0) continue;
                const pay = Math.min(remaining, due);
                remaining -= pay;
                const isFull = pay >= due;
                const badge = isFull
                    ? '<span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[9px] font-black uppercase">Lunas</span>'
                    : '<span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[9px] font-black uppercase">Cicilan</span>';

                html += `
                    <div class="flex items-center justify-between gap-2 py-0.5 border-b border-slate-200/70 last:border-0">
                        <span class="font-bold text-slate-700">${bill.period}</span>
                        <div class="flex items-center gap-1.5">
                            <span class="font-mono font-black text-slate-800">Rp ${pay.toLocaleString('id-ID')}</span>
                            ${badge}
                        </div>
                    </div>
                `;
            }
            if (remaining > 0) {
                html += `<div class="text-[10px] font-bold text-blue-700 pt-1">Sisa lebih bayar: Rp ${remaining.toLocaleString('id-ID')}</div>`;
            }
            previewEl.innerHTML = html;
        }
    </script>
</body>
</html>
