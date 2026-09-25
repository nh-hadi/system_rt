<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pembayaran & Konfirmasi Struk - Sistem RT</title>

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
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area (Full Width) -->
            <main class="content-area p-5 w-full">
                <div class="w-full pb-12">
                    
                    <!-- Header Banner (Hero Gradient) -->
                    <div class="bg-gradient-to-r from-indigo-900 via-indigo-800 to-slate-900 rounded-2xl p-6 text-white shadow-xl mb-6 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
                        <div class="flex items-center gap-4 relative z-10">
                            <a href="{{ route('iuran.index') }}" class="w-10 h-10 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center text-white transition-all border border-white/20">
                                <i class="fas fa-arrow-left text-sm"></i>
                            </a>
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="px-2.5 py-0.5 bg-amber-400 text-slate-900 rounded-md text-[9px] font-black uppercase tracking-wider">
                                        VERIFIKASI BAYAR WARGA
                                    </span>
                                    <span class="text-xs text-indigo-200 font-semibold">• Periode {{ $iuran->type == 'Insidental' ? 'Sekali Bayar' : $iuran->type }}</span>
                                </div>
                                <h1 class="text-xl sm:text-2xl font-black text-white uppercase tracking-tight">{{ $iuran->title }}</h1>
                                <p class="text-xs text-indigo-100 font-medium mt-0.5">Nominal Tarif: Rp {{ number_format($iuran->amount, 0, ',', '.') }} per KK</p>
                            </div>
                        </div>

                        <!-- Ambient Glow -->
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-indigo-500/20 rounded-full blur-2xl pointer-events-none"></div>
                    </div>

                    @if($countPending > 0)
                        <!-- Pending Transfer Verification Banner Alert -->
                        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-4 text-white shadow-md mb-6 flex flex-col sm:flex-row items-center justify-between gap-4 border border-blue-400/30">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center font-bold text-lg text-amber-300">
                                    <i class="fas fa-receipt animate-bounce"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black uppercase tracking-wider">{{ $countPending }} Bukti Transfer Menunggu Konfirmasi!</h4>
                                    <p class="text-[11px] text-blue-100 font-medium">Warga telah mengunggah struk pembayaran transfer bank/QRIS. Harap verifikasi bukti transfer di bawah ini.</p>
                                </div>
                            </div>
                            <button onclick="filterStatus('pending')" class="px-4 py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-xl font-black text-xs uppercase tracking-wider shadow-sm transition-all whitespace-nowrap">
                                Tampilkan Bukti Transfer ({{ $countPending }})
                            </button>
                        </div>
                    @endif

                    <!-- Metric Summary Row (4 Executive Cards) -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Nominal Tagihan</span>
                                <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">
                                    <i class="fas fa-tag"></i>
                                </div>
                            </div>
                            <h3 class="text-lg font-black text-slate-800 font-mono">Rp {{ number_format($iuran->amount, 0, ',', '.') }}</h3>
                            <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Per Kartu Keluarga (KK)</p>
                        </div>

                        <div class="bg-white rounded-2xl p-4 border border-emerald-200 bg-emerald-50/30 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[9px] font-bold text-emerald-600 uppercase tracking-wider">Total Terkumpul</span>
                                <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <h3 class="text-lg font-black text-emerald-700 font-mono">Rp {{ number_format($totalTerkumpul, 0, ',', '.') }}</h3>
                            <div class="w-full bg-emerald-100 rounded-full h-1.5 mt-2 overflow-hidden">
                                <div class="bg-emerald-500 h-1.5 rounded-full transition-all duration-500" style="width: {{ $totalKk > 0 ? round(($countLunas / $totalKk) * 100) : 0 }}%"></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl p-4 border border-blue-200 bg-blue-50/30 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[9px] font-bold text-blue-600 uppercase tracking-wider">Menunggu Konfirmasi</span>
                                <div class="w-7 h-7 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-xs">
                                    <i class="fas fa-file-invoice"></i>
                                </div>
                            </div>
                            <h3 class="text-lg font-black text-blue-700 font-mono">{{ $countPending }} Struk Bayar</h3>
                            <p class="text-[10px] text-blue-600 font-bold mt-0.5">Perlu Dikonfirmasi Pengurus</p>
                        </div>

                        <div class="bg-white rounded-2xl p-4 border border-amber-200 bg-amber-50/30 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[9px] font-bold text-amber-600 uppercase tracking-wider">Belum Pelunasan</span>
                                <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center text-xs">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                            <h3 class="text-lg font-black text-amber-700 font-mono">{{ $countBelum }} KK</h3>
                            <p class="text-[10px] text-amber-600 font-bold mt-0.5">Belum Bayar & Kirim Struk</p>
                        </div>
                    </div>

                    <!-- Search & Filter Controls -->
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
                        
                        <!-- Filter Tabs -->
                        <div class="flex h-9 p-1 bg-slate-100 rounded-xl items-center w-full md:w-auto overflow-x-auto gap-1">
                            <button onclick="filterStatus('all', this)" id="btn-filter-all" class="filter-tab-btn px-3 h-full rounded-lg text-[9.5px] font-black uppercase tracking-wider bg-white text-slate-800 shadow-sm transition-all whitespace-nowrap">
                                SEMUA ({{ $totalKk }})
                            </button>
                            <button onclick="filterStatus('mampu', this)" id="btn-filter-mampu" class="filter-tab-btn px-3 h-full rounded-lg text-[9.5px] font-black uppercase tracking-wider text-indigo-600 hover:bg-white/50 transition-all whitespace-nowrap">
                                <span class="text-indigo-600 font-bold">●</span> MAMPU ({{ $kartuKeluargas->where('status_ekonomi', '!=', 'Kurang Mampu')->count() }})
                            </button>
                            <button onclick="filterStatus('kurang mampu', this)" id="btn-filter-kurang-mampu" class="filter-tab-btn px-3 h-full rounded-lg text-[9.5px] font-black uppercase tracking-wider text-rose-600 hover:bg-white/50 transition-all whitespace-nowrap">
                                <span class="text-rose-500 font-bold">●</span> KURANG MAMPU ({{ $kartuKeluargas->where('status_ekonomi', 'Kurang Mampu')->count() }})
                            </button>
                            <button onclick="filterStatus('lunas', this)" id="btn-filter-lunas" class="filter-tab-btn px-3 h-full rounded-lg text-[9.5px] font-black uppercase tracking-wider text-emerald-600 hover:bg-white/50 transition-all whitespace-nowrap">
                                LUNAS ({{ $countLunas }})
                            </button>
                            <button onclick="filterStatus('belum', this)" id="btn-filter-belum" class="filter-tab-btn px-3 h-full rounded-lg text-[9.5px] font-black uppercase tracking-wider text-amber-600 hover:bg-white/50 transition-all whitespace-nowrap">
                                BELUM ({{ $countBelum }})
                            </button>
                            <button onclick="filterStatus('pending', this)" id="btn-filter-pending" class="filter-tab-btn px-3 h-full rounded-lg text-[9.5px] font-black uppercase tracking-wider text-blue-600 hover:bg-white/50 transition-all whitespace-nowrap flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                                VERIFIKASI ({{ $countPending }})
                            </button>
                        </div>

                        <!-- Search Input -->
                        <div class="relative w-full md:w-72">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-slate-400 text-xs"></i>
                            </div>
                            <input type="text" id="search-warga" onkeyup="searchWargaTable()" placeholder="Cari nama Kepala Keluarga / NIK..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold outline-none focus:border-indigo-600 focus:bg-white transition-all">
                        </div>
                    </div>

                    <!-- CITIZENS PAYMENT TABLE WITH PROOF CONFIRMATION -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                            <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                <i class="fas fa-users text-indigo-600"></i> Rincian Status Pembayaran per Warga
                            </h3>
                            <span class="text-[11px] font-bold text-slate-400">Diperbarui: Hari Ini</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs" id="table-warga-iuran">
                                <thead>
                                    <tr class="text-[9.5px] font-black text-slate-400 uppercase tracking-wider bg-slate-50 border-b border-slate-100">
                                        <th class="py-3 px-5">Kepala Keluarga</th>
                                        <th class="py-3 px-4">Kategori Warga</th>
                                        <th class="py-3 px-4">Alamat Domisili</th>
                                        <th class="py-3 px-4">Tagihan</th>
                                        <th class="py-3 px-4">Status Pembayaran</th>
                                        <th class="py-3 px-4">Metode / Struk</th>
                                        <th class="py-3 px-5 text-right">Aksi Verifikasi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                    
                                    @forelse($kartuKeluargas as $kk)
                                        @php
                                            $pembayaran = $pembayarans->get($kk->id);
                                            $status = $pembayaran ? $pembayaran->status : 'Belum Lunas';
                                            $filterData = match($status) {
                                                'Lunas' => 'lunas',
                                                'Pending' => 'pending',
                                                default => 'belum',
                                            };
                                            $isKurangMampu = ($kk->status_ekonomi ?? 'Mampu') === 'Kurang Mampu';
                                        @endphp
                                        <tr class="warga-row hover:bg-slate-50/80 transition-colors" data-status="{{ $filterData }}" data-ekonomi="{{ strtolower($kk->status_ekonomi ?? 'mampu') }}" data-search="{{ strtolower(($kk->kepalaKeluarga?->name ?? '') . ' ' . ($kk->kepalaKeluarga?->nik ?? '') . ' ' . ($kk->address ?? '') . ' ' . ($kk->status_ekonomi ?? 'mampu')) }}">
                                            <td class="py-3.5 px-5">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 font-black flex items-center justify-center text-xs uppercase">
                                                        {{ substr($kk->kepalaKeluarga?->name ?? 'W', 0, 2) }}
                                                    </div>
                                                    <div>
                                                        <h4 class="font-black text-slate-800 uppercase text-xs">{{ $kk->kepalaKeluarga?->name ?? 'Nama Warga' }}</h4>
                                                        <p class="text-[9.5px] text-slate-400 font-semibold">NIK: {{ $kk->kepalaKeluarga?->nik ?? '-' }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider inline-flex items-center gap-1 border {{ $isKurangMampu ? 'bg-rose-50 text-rose-600 border-rose-200' : 'bg-indigo-50 text-indigo-600 border-indigo-200' }}">
                                                    <i class="fas {{ $isKurangMampu ? 'fa-hand-holding-heart text-rose-500' : 'fa-check-circle text-indigo-500' }} text-[9px]"></i>
                                                    {{ $isKurangMampu ? 'KURANG MAMPU' : 'MAMPU' }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <p class="text-[11px] text-slate-700 font-bold">{{ $kk->address ?? 'Alamat Domisili' }}</p>
                                                <p class="text-[9.5px] text-slate-400 font-semibold">{{ $kk->rt_rw ?? 'RT 02 / RW 09' }} ({{ $kk->residence_status ?? 'Tetap' }})</p>
                                            </td>
                                            <td class="py-3.5 px-4 font-black text-slate-800 font-mono">
                                                Rp {{ number_format($iuran->amount, 0, ',', '.') }}
                                            </td>
                                            <td class="py-3.5 px-4">
                                                @if($status === 'Lunas')
                                                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-lg text-[9.5px] font-black uppercase tracking-wider inline-flex items-center gap-1.5 shadow-sm">
                                                        <i class="fas fa-check-circle text-xs"></i> LUNAS
                                                    </span>
                                                @elseif($status === 'Pending')
                                                    <span class="px-2.5 py-1 bg-blue-100 text-blue-800 border border-blue-200 rounded-lg text-[9.5px] font-black uppercase tracking-wider inline-flex items-center gap-1.5 shadow-sm">
                                                        <i class="fas fa-clock text-xs"></i> MENUNGGU VERIFIKASI
                                                    </span>
                                                @else
                                                    <span class="px-2.5 py-1 bg-amber-100 text-amber-800 border border-amber-200 rounded-lg text-[9.5px] font-black uppercase tracking-wider inline-flex items-center gap-1.5 shadow-sm">
                                                        <i class="fas fa-exclamation-circle text-xs"></i> BELUM BAYAR
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4">
                                                @if($status === 'Lunas' || $status === 'Pending')
                                                    <p class="font-bold text-slate-800 text-[11px]">{{ $pembayaran->payment_date ? \Carbon\Carbon::parse($pembayaran->payment_date)->format('d M Y') : '-' }}</p>
                                                    <div class="flex items-center gap-1.5 mt-0.5">
                                                        <span class="text-[9.5px] text-slate-500 font-extrabold uppercase">{{ $pembayaran->payment_method ?? 'Cash' }}</span>
                                                        @if($pembayaran->proof_file)
                                                            <button type="button" onclick="viewProof('{{ asset('storage/' . $pembayaran->proof_file) }}')" class="px-2 py-0.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 border border-indigo-200 rounded-md text-[9px] font-black inline-flex items-center gap-1 transition-all active:scale-95 cursor-pointer shadow-xs" title="Lihat Bukti Transfer">
                                                                <i class="fas fa-receipt text-[8.5px]"></i> Struk
                                                            </button>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-slate-400 font-semibold">-</span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-5 text-right">
                                                @if($status === 'Lunas')
                                                    <div class="flex items-center justify-end gap-2">
                                                        <span class="text-xs text-emerald-600 font-bold"><i class="fas fa-check-double"></i> Terverifikasi</span>
                                                        <button type="button" onclick="cetakKuitansi('{{ addslashes($kk->kepalaKeluarga?->name ?? ($kk->wargas->first()?->name ?? 'Warga')) }}', 'Rp {{ number_format($pembayaran->amount_paid ?? $iuran->amount, 0, ',', '.') }}', '{{ $pembayaran->payment_date ? \Carbon\Carbon::parse($pembayaran->payment_date)->translatedFormat('d F Y') : date('d F Y') }}', '{{ addslashes($iuran->title) }}', '{{ addslashes($kk->house_number ?? '-') }}', '{{ addslashes($pembayaran->payment_method ?? 'Cash') }}', '{{ $pembayaran->id ?? 1 }}')" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[11px] font-bold transition-all shadow-sm inline-flex items-center gap-1 active:scale-95 cursor-pointer" title="Cetak Kuitansi Resmi">
                                                            <i class="fas fa-print text-[10px]"></i> Kuitansi
                                                        </button>
                                                    </div>
                                                @elseif($status === 'Pending')
                                                    <form action="{{ route('iuran.verify-payment', $pembayaran->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-black transition-all shadow-md inline-flex items-center gap-1.5 active:scale-95">
                                                            <i class="fas fa-check"></i> Verifikasi
                                                        </button>
                                                    </form>
                                                @else
                                                    <button type="button" onclick="catatBayar({{ $kk->id }}, '{{ addslashes($kk->kepalaKeluarga?->name ?? 'Warga') }}', {{ $iuran->amount }})" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black transition-all shadow-md shadow-emerald-600/20 inline-flex items-center gap-1.5 active:scale-95">
                                                        <i class="fas fa-check"></i> Catat Bayar
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="py-8 text-center text-slate-400 font-bold">Belum Ada Data Kartu Keluarga</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- Hidden Form for Payment Submission -->
    <form id="form-catat-bayar" action="{{ route('iuran.store-payment', $iuran->id) }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="kartu_keluarga_id" id="pay-kk-id">
        <input type="hidden" name="amount_paid" id="pay-amount" value="{{ $iuran->amount }}">
        <input type="hidden" name="period_month" value="September 2026">
        <input type="hidden" name="payment_date" value="{{ date('Y-m-d') }}">
        <input type="hidden" name="payment_method" id="pay-method" value="Cash">
    </form>

                </div>
            </main>
        </div>
    </div>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function viewProof(imgUrl) {
            if (!imgUrl) {
                Swal.fire({
                    icon: 'info',
                    title: 'Tidak Ada Bukti',
                    text: 'Bukti transfer tidak ditemukan atau belum diunggah.',
                    confirmButtonColor: '#4f46e5',
                    customClass: { popup: 'rounded-2xl shadow-xl' }
                });
                return;
            }

            Swal.fire({
                title: 'Bukti Transfer Warga',
                html: `
                    <div class="space-y-3 text-center">
                        <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-900 flex items-center justify-center p-2 min-h-[220px]">
                            <img src="${imgUrl}" alt="Bukti Transfer" class="max-h-80 w-auto object-contain rounded-lg mx-auto shadow-md" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\\'text-amber-400 p-6 text-xs font-bold\\'><i class=\\'fas fa-exclamation-triangle text-2xl mb-2 block\\'></i>File gambar tidak dapat dimuat atau belum tersinkronisasi di storage.</div>';">
                        </div>
                        <div class="pt-1 flex items-center justify-center gap-2">
                            <a href="${imgUrl}" target="_blank" class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold inline-flex items-center gap-1.5 shadow-sm transition-all active:scale-95">
                                <i class="fas fa-external-link-alt text-[10px]"></i> Buka Gambar Ukuran Asli
                            </a>
                        </div>
                    </div>
                `,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#64748b',
                customClass: { popup: 'rounded-2xl shadow-2xl max-w-md' }
            });
        }

        function verifikasiStruk(name, amount, method, time, imgUrl) {
            Swal.fire({
                title: 'Verifikasi Bukti Transfer Warga',
                html: `
                    <div class="text-left space-y-3 font-sans">
                        <div class="p-3 bg-blue-50/70 rounded-xl border border-blue-200 flex items-center justify-between">
                            <div>
                                <p class="text-[9.5px] font-bold text-blue-600 uppercase">Pengirim Pembayaran</p>
                                <p class="text-sm font-black text-slate-800 uppercase">${name}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[9.5px] font-bold text-slate-400 uppercase">Nominal</p>
                                <p class="text-sm font-black text-emerald-600">${amount}</p>
                            </div>
                        </div>

                        <div class="text-xs text-slate-500 space-y-1">
                            <p><strong>Metode:</strong> ${method}</p>
                            <p><strong>Waktu Upload:</strong> ${time}</p>
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-slate-400 uppercase block">Bukti Struk Transfer (Diunggah Warga):</label>
                            <div class="rounded-xl overflow-hidden border border-slate-200 max-h-56 bg-slate-900 flex items-center justify-center">
                                <img src="${imgUrl}" alt="Struk Transfer" class="max-h-56 w-auto object-contain hover:scale-105 transition-transform">
                            </div>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonColor: '#10b981',
                denyButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-check-circle"></i> Setujui & Lunas',
                denyButtonText: '<i class="fas fa-times-circle"></i> Tolak Struk',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Disetujui!',
                        text: `Pembayaran iuran dari ${name} telah diverifikasi LUNAS.`,
                        icon: 'success',
                        confirmButtonColor: '#4f46e5',
                        customClass: { popup: 'rounded-2xl shadow-xl' }
                    });
                } else if (result.isDenied) {
                    Swal.fire({
                        title: 'Struk Ditolak',
                        text: `Bukti transfer dari ${name} ditolak. Status dikembalikan ke Belum Bayar.`,
                        icon: 'error',
                        confirmButtonColor: '#ef4444',
                        customClass: { popup: 'rounded-2xl shadow-xl' }
                    });
                }
            });
        }

        function catatBayar(kkId, name, amount) {
            Swal.fire({
                title: 'Catat Pelunasan Iuran',
                html: `
                    <div class="text-left space-y-3 font-sans">
                        <p class="text-xs text-slate-600">Konfirmasi pencatatan pelunasan untuk <strong>${name}</strong>:</p>
                        <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200">
                            <span class="text-[9.5px] font-bold text-emerald-600 uppercase block">Nominal Tagihan Lunas</span>
                            <span class="text-base font-black text-emerald-700">Rp ${amount.toLocaleString('id-ID')}</span>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Metode Pembayaran</label>
                            <select id="swal-method" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                                <option value="Cash" selected>Cash (Tunai)</option>
                                <option value="Transfer">Transfer Bank</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-check-circle"></i> Simpan Pelunasan',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('pay-kk-id').value = kkId;
                    document.getElementById('pay-amount').value = amount;
                    document.getElementById('pay-method').value = document.getElementById('swal-method').value || 'Cash';
                    document.getElementById('form-catat-bayar').submit();
                }
            });
        }

        function cetakKuitansi(name, amount, date, programTitle, houseNumber, method, paymentId) {
            const receiptNo = 'KWT-RT05-' + String(paymentId || '1').padStart(5, '0');
            const title = programTitle || 'Iuran Kas RT';
            const house = houseNumber ? 'Blok ' + houseNumber : '-';
            const payMethod = method || 'Cash';

            Swal.fire({
                title: 'Kuitansi Pelunasan Resmi RT',
                html: `
                    <div id="print-area-kuitansi" class="p-6 bg-white border border-slate-300 rounded-2xl text-left font-sans text-xs space-y-3 text-slate-800 shadow-inner">
                        <!-- HEADER KOP SURAT RESMI -->
                        <div class="flex items-center justify-between pb-3 border-b-2 border-slate-900 gap-2">
                            <img src="{{ asset('img/Logo_Kabupaten_Bekasi.jpg') }}" alt="Logo Pemda" class="w-12 h-12 object-contain">
                            <div class="text-center flex-1">
                                <h4 class="font-bold text-[10px] uppercase text-slate-800 tracking-wider">RUKUN TETANGGA</h4>
                                <h3 class="font-black text-xs uppercase text-slate-950">RT 05 RW 09 CLUSTER ORCHID E</h3>
                                <p class="text-[8.5px] text-slate-600 font-medium">HARVEST CITY, DESA CIKARAGEMAN, KEC. SETU, BEKASI - 17320</p>
                            </div>
                            <img src="{{ asset('img/harvest_city.jpg') }}" alt="Logo Harvest City" class="w-12 h-12 object-contain">
                        </div>

                        <!-- TITLE & NO BUKTI -->
                        <div class="flex items-center justify-between text-xs pb-1 border-b border-dashed border-slate-200">
                            <div>
                                <span class="text-[9px] font-bold text-slate-400 uppercase">NO. BUKTI KAS</span>
                                <p class="font-mono font-black text-slate-900 text-xs">${receiptNo}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-[9px] font-bold text-slate-400 uppercase">TANGGAL BAYAR</span>
                                <p class="font-bold text-slate-900 text-xs">${date}</p>
                            </div>
                        </div>

                        <!-- RINCIAN WARGA -->
                        <div class="space-y-1.5 text-xs">
                            <div class="flex justify-between py-1 border-b border-slate-100">
                                <span class="text-slate-500 font-medium">Nama Warga / Pembayar:</span>
                                <strong class="text-slate-900 uppercase">${name}</strong>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-100">
                                <span class="text-slate-500 font-medium">No. Rumah / Blok:</span>
                                <span class="font-bold text-slate-800">${house}</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-100">
                                <span class="text-slate-500 font-medium">Untuk Pembayaran:</span>
                                <span class="font-black text-emerald-800">${title}</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-100">
                                <span class="text-slate-500 font-medium">Metode Pembayaran:</span>
                                <span class="font-bold text-slate-800">${payMethod}</span>
                            </div>
                        </div>

                        <!-- NOMINAL BOX -->
                        <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-300 text-center">
                            <span class="text-[9.5px] font-black text-emerald-800 uppercase tracking-wider block">STATUS: LUNAS / TERVERIFIKASI</span>
                            <span class="text-base font-black text-emerald-700">${amount}</span>
                        </div>

                        <!-- TANDA TANGAN BENDAHARA / KETUA RT -->
                        <div class="pt-2 flex items-center justify-between text-center text-[9.5px]">
                            <div>
                                <p class="text-slate-500">Warga Pembayar,</p>
                                <div class="h-8"></div>
                                <p class="font-bold border-b border-slate-400 inline-block uppercase">${name}</p>
                            </div>
                            <div>
                                <p class="text-slate-500">Bendahara / Pengurus RT,</p>
                                <div class="h-8 flex items-center justify-center">
                                    <span class="px-1.5 py-0.5 bg-emerald-100 text-emerald-800 text-[8px] font-black uppercase rounded border border-emerald-300">LUNAS RT 05</span>
                                </div>
                                <p class="font-bold border-b border-slate-400 inline-block">Dani Budi S.</p>
                            </div>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-print"></i> Cetak / Simpan PDF',
                cancelButtonText: 'Tutup',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((res) => {
                if (res.isConfirmed) {
                    const printContent = document.getElementById('print-area-kuitansi').innerHTML;
                    const originalContent = document.body.innerHTML;
                    document.body.innerHTML = '<div style="padding: 20px; max-width: 600px; margin: auto;">' + printContent + '</div>';
                    window.print();
                    document.body.innerHTML = originalContent;
                    window.location.reload();
                }
            });
        }

        function kirimWa(name, phone) {
            Swal.fire({
                title: 'Kirim Pengingat WhatsApp',
                text: `Kirim pesan WhatsApp pengingat iuran RT kepada ${name}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#25D366',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fab fa-whatsapp"></i> Buka WhatsApp',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((res) => {
                if (res.isConfirmed) {
                    window.open(`https://wa.me/${phone}?text=Halo%20${encodeURIComponent(name)},%20mengingatkan%20iuran%20RT%20bulan%20September%20sebesar%20Rp%2050.000.%20Terima%20kasih!`, '_blank');
                }
            });
        }

        let currentIuranFilter = 'all';

        function filterStatus(status, btnEl) {
            currentIuranFilter = status.toLowerCase();
            document.querySelectorAll('.filter-tab-btn').forEach(b => {
                b.className = 'filter-tab-btn px-3 h-full rounded-lg text-[9.5px] font-black uppercase tracking-wider text-slate-500 hover:bg-white/50 transition-all whitespace-nowrap';
            });
            if (btnEl) {
                btnEl.className = 'filter-tab-btn px-3 h-full rounded-lg text-[9.5px] font-black uppercase tracking-wider bg-white text-slate-800 shadow-sm transition-all whitespace-nowrap';
            }
            applyIuranTableFilters();
        }

        function searchWargaTable() {
            applyIuranTableFilters();
        }

        function applyIuranTableFilters() {
            const query = (document.getElementById('search-warga')?.value || '').toLowerCase();
            const rows = document.querySelectorAll('#table-warga-iuran tbody tr.warga-row');

            rows.forEach(row => {
                const status = (row.getAttribute('data-status') || '').toLowerCase();
                const ekonomi = (row.getAttribute('data-ekonomi') || 'mampu').toLowerCase();
                const search = (row.getAttribute('data-search') || row.innerText).toLowerCase();

                let matchFilter = false;
                if (currentIuranFilter === 'all') {
                    matchFilter = true;
                } else if (currentIuranFilter === 'mampu') {
                    matchFilter = (ekonomi === 'mampu');
                } else if (currentIuranFilter === 'kurang mampu') {
                    matchFilter = (ekonomi === 'kurang mampu');
                } else {
                    matchFilter = (status === currentIuranFilter);
                }

                const matchQuery = (!query || search.includes(query));

                if (matchFilter && matchQuery) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
        }

        function exportPdf() {
            Swal.fire({
                title: 'Export Laporan PDF',
                text: 'Memproses laporan rekapitulasi iuran RT dalam bentuk file PDF...',
                icon: 'info',
                confirmButtonColor: '#4f46e5'
            });
        }
    </script>

    @include('layouts.auto-reload')
</body>
</html>
