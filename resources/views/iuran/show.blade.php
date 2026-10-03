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

    <style>
        .table-iuran-matrix {
            border-collapse: collapse;
            width: 100%;
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
            font-size: 12px;
            background-color: #ffffff;
            border: 1px solid black;
        }
        .table-iuran-matrix thead th {
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
            background-color: #0b63d6 !important;
            color: #ffffff !important;
            padding: 5px 3px;
            font-weight: bold;
            text-align: center;
            border: 1px solid black;
            white-space: nowrap;
            font-size: 12px;
        }
        .table-iuran-matrix tbody td {
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
            padding: 4px 3px;
            border: 1px solid black;
            vertical-align: middle;
            text-align: center;
            color: #000000;
            font-size: 11.5px;
            white-space: nowrap;
            background-color: #ffffff;
        }
        .table-iuran-matrix tbody td.rata-kiri {
            text-align: left !important;
            padding-left: 8px !important;
            padding-right: 6px !important;
            font-size: 12px !important;
        }
        .table-iuran-matrix .belum-bayar-nama {
            background-color: #ef4444 !important;
            color: #ffffff !important;
            font-weight: bold !important;
        }
        .table-iuran-matrix .bg-kuning { background-color: #ffff00 !important; color: #000000 !important; font-weight: 500; }
        .table-iuran-matrix .bg-cyan { background-color: #00f0ff !important; color: #000000 !important; font-weight: 500; }
        .table-iuran-matrix .bg-sky { background-color: #60a5fa !important; color: #000000 !important; font-weight: 500; }
        .table-iuran-matrix .bg-amber { background-color: #ffb703 !important; color: #000000 !important; font-weight: 500; }
        .table-iuran-matrix .bg-orange { background-color: #ff7700 !important; color: #ffffff !important; font-weight: bold; }
        .table-iuran-matrix .bg-lavender { background-color: #a78bfa !important; color: #000000 !important; font-weight: 500; }
        .table-iuran-matrix .bg-pink { background-color: #38bdf8 !important; color: #000000 !important; font-weight: 500; }
    </style>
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
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm w-full">
                        <div class="px-5 py-4 bg-slate-50/80 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                            <div class="min-w-0">
                                <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                    <i class="fas fa-users text-indigo-600"></i> Rincian Status Pembayaran per Warga
                                </h3>
                                <p class="text-[11px] text-slate-500 font-semibold mt-0.5">Tampilan kalender setoran IPL 12 Bulan (Tahun {{ date('Y') }})</p>
                            </div>
                            <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap">
                                <button type="button" onclick="bukaModalCatatGlobal()" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm shadow-emerald-600/20 inline-flex items-center gap-1.5 active:scale-95 cursor-pointer whitespace-nowrap">
                                    <i class="fas fa-plus-circle text-xs"></i> Catat Pembayaran
                                </button>
                                <a href="{{ route('riwayat-kas.cetak-status-warga') }}" target="_blank" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm inline-flex items-center gap-1.5 active:scale-95 whitespace-nowrap" title="Buka dan cetak rekapitulasi data IPL seluruh warga">
                                    <i class="fas fa-file-invoice text-xs"></i> Lihat Semua Data Pembayaran
                                </a>
                            </div>
                        </div>

                        @php
                            $currYear = date('Y');
                            $yy = date('y');

                            // Ambil seluruh data pembayaran iuran status Lunas untuk tahun ini
                            $allPembayaranMatrix = \App\Models\PembayaranIuran::where('status', 'Lunas')
                                ->whereNotNull('iuran_id')
                                ->where(function($q) use ($currYear) {
                                    $q->whereYear('payment_date', $currYear)
                                      ->orWhere('period_month', 'like', "%$currYear%");
                                })
                                ->get();

                            $namaBulanList = [
                                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
                            ];

                            $namaBulanFull = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ];

                            $colorClasses = ['bg-kuning', 'bg-cyan', 'bg-sky', 'bg-amber', 'bg-orange', 'bg-lavender', 'bg-pink'];
                            $matrixNo = 1;
                        @endphp

                        <div class="overflow-x-auto w-full pb-2">
                            <table class="table-iuran-matrix" id="table-warga-iuran">
                                <thead>
                                    <tr>
                                        <th style="width: 32px;">No.</th>
                                        <th style="width: 50px;">Blok</th>
                                        <th style="width: 45px;">N.R</th>
                                        <th class="rata-kiri" style="min-width: 170px;">Nama</th>
                                        @for($m = 1; $m <= 12; $m++)
                                            <th style="min-width: 62px;">{{ $namaBulanList[$m] }}-{{ $yy }}</th>
                                        @endfor
                                        <th style="width: 90px;">Ket</th>
                                        <th style="width: 110px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="font-medium text-slate-700">
                                    @forelse($kartuKeluargas as $kk)
                                        @php
                                            $house = $kk->house_number ?? '';
                                            $blok = 'Blok';
                                            $nr = '-';
                                            if ($house) {
                                                $parts = preg_split('/[\s\/\-]+/', $house);
                                                if (count($parts) >= 2) {
                                                    $blok = $parts[0];
                                                    $nr = $parts[1];
                                                } else {
                                                    $nr = $house;
                                                }
                                            }
                                            $namaKepala = $kk->kepalaKeluarga?->name ?? ($kk->wargas->first()?->name ?? 'Warga');

                                            // Pembayaran KK ini di tahun berjalan
                                            $kkPem = $allPembayaranMatrix->where('kartu_keluarga_id', $kk->id);

                                            // Status pembayaran program spesifik saat ini
                                            $currentProgPem = $pembayarans->get($kk->id);
                                            $currentProgStatus = $currentProgPem ? $currentProgPem->status : 'Belum Lunas';

                                            $rowColor = $colorClasses[($matrixNo - 1) % count($colorClasses)];

                                            $monthsPaidCount = 0;
                                            $monthDates = [];
                                            for ($m = 1; $m <= 12; $m++) {
                                                $mShort = strtolower($namaBulanList[$m]);
                                                $mFull = strtolower($namaBulanFull[$m]);

                                                $match = $kkPem->first(function($p) use ($m, $mShort, $mFull, $currYear) {
                                                    $pm = strtolower($p->period_month ?? '');
                                                    if (str_contains($pm, $mShort) || str_contains($pm, $mFull)) return true;
                                                    if ($p->payment_date) {
                                                        $d = \Carbon\Carbon::parse($p->payment_date);
                                                        return (int)$d->format('n') === $m && (int)$d->format('Y') === (int)$currYear;
                                                    }
                                                    return false;
                                                });

                                                if ($match) {
                                                    $monthsPaidCount++;
                                                    $pDate = $match->payment_date ? \Carbon\Carbon::parse($match->payment_date)->translatedFormat('j-M-y') : '1-okt-' . $yy;
                                                    $monthDates[$m] = strtolower($pDate);
                                                } else {
                                                    $monthDates[$m] = null;
                                                }
                                            }

                                            $isZeroPaid = ($monthsPaidCount === 0);
                                            $isFullPaid = ($monthsPaidCount === 12);

                                            $filterData = match($currentProgStatus) {
                                                'Lunas' => 'lunas',
                                                'Pending' => 'pending',
                                                default => ($isZeroPaid ? 'belum' : 'lunas'),
                                            };
                                        @endphp
                                        <tr class="warga-row" data-status="{{ $filterData }}" data-ekonomi="{{ strtolower($kk->status_ekonomi ?? 'mampu') }}" data-search="{{ strtolower($namaKepala . ' ' . ($kk->kepalaKeluarga?->nik ?? '') . ' ' . $blok . ' ' . $nr . ' ' . ($kk->address ?? '') . ' ' . ($kk->status_ekonomi ?? 'mampu')) }}">
                                            <td style="font-weight: bold;">{{ $matrixNo++ }}</td>
                                            <td style="color: #0b63d6; font-weight: bold;">{{ $blok }}</td>
                                            <td>{{ $nr }}</td>

                                            @if($isZeroPaid)
                                                <td class="rata-kiri belum-bayar-nama">{{ $namaKepala }}</td>
                                            @else
                                                <td class="rata-kiri" style="font-weight: 600; color: #000000;">{{ $namaKepala }}</td>
                                            @endif

                                            @for($m = 1; $m <= 12; $m++)
                                                @if($monthDates[$m])
                                                    <td class="{{ $rowColor }}">{{ $monthDates[$m] }}</td>
                                                @else
                                                    <td></td>
                                                @endif
                                            @endfor

                                            @if($isZeroPaid)
                                                <td class="belum-bayar-nama">belum bayar</td>
                                            @elseif($isFullPaid)
                                                <td class="{{ $rowColor }}" style="font-weight: bold;">lunas</td>
                                            @else
                                                <td style="color: #64748b;">-</td>
                                            @endif

                                            <!-- Aksi Catat Bayar / Kuitansi & Detail -->
                                            <td style="padding: 3px 6px;">
                                                <div class="flex items-center justify-center gap-1">
                                                    <!-- Tombol Lihat Semua Riwayat Pembayaran Warga Ini -->
                                                    <button type="button" onclick="lihatRiwayatWarga({{ $kk->id }}, '{{ addslashes($namaKepala) }}', '{{ addslashes($blok . ' ' . $nr) }}')" class="px-2 py-0.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-[10.5px] font-bold inline-flex items-center gap-1 border border-slate-300 transition-all cursor-pointer" title="Lihat semua riwayat transaksi pembayaran warga ini">
                                                        <i class="fas fa-eye text-[9px] text-indigo-600"></i> Detail
                                                    </button>

                                                    @if($currentProgStatus === 'Lunas')
                                                        <button type="button" onclick="cetakKuitansi('{{ addslashes($namaKepala) }}', 'Rp {{ number_format($currentProgPem->amount_paid ?? $iuran->amount, 0, ',', '.') }}', '{{ $currentProgPem->payment_date ? \Carbon\Carbon::parse($currentProgPem->payment_date)->translatedFormat('d F Y') : date('d F Y') }}', '{{ addslashes($iuran->title) }}', '{{ addslashes($kk->house_number ?? '-') }}', '{{ addslashes($currentProgPem->payment_method ?? 'Cash') }}', '{{ $currentProgPem->id ?? 1 }}')" class="px-2 py-0.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-[10.5px] font-bold inline-flex items-center gap-1 shadow-sm transition-all" title="Cetak Kuitansi">
                                                            <i class="fas fa-print text-[9px]"></i> Kuitansi
                                                        </button>
                                                    @elseif($currentProgStatus === 'Pending')
                                                        @if($currentProgPem->proof_file)
                                                            <button type="button" onclick="viewProof('{{ asset('storage/' . $currentProgPem->proof_file) }}')" class="px-1.5 py-0.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 border border-indigo-200 rounded text-[10px] font-bold inline-flex items-center gap-0.5" title="Lihat Struk">
                                                                <i class="fas fa-receipt text-[8px]"></i> Struk
                                                            </button>
                                                        @endif
                                                        <form action="{{ route('iuran.verify-payment', $currentProgPem->id) }}" method="POST" class="inline m-0">
                                                            @csrf
                                                            <button type="submit" class="px-2 py-0.5 bg-blue-600 hover:bg-blue-700 text-white rounded text-[10.5px] font-bold inline-flex items-center gap-1 shadow-sm transition-all">
                                                                <i class="fas fa-check text-[9px]"></i> Verifikasi
                                                            </button>
                                                        </form>
                                                    @else
                                                        <button type="button" onclick="catatBayar({{ $kk->id }}, '{{ addslashes($namaKepala) }}', {{ $iuran->amount }})" class="px-2.5 py-0.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-[10.5px] font-bold inline-flex items-center gap-1 shadow-sm transition-all cursor-pointer">
                                                            <i class="fas fa-check text-[9px]"></i> Bayar
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="17" class="py-8 text-center text-slate-400 font-bold">Belum Ada Data Kartu Keluarga</td>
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
        <input type="hidden" name="period_month" id="pay-period" value="{{ date('F Y') }}">
        <div id="pay-periods-container"></div>
        <input type="hidden" name="payment_date" id="pay-date" value="{{ date('Y-m-d') }}">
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

        // Data seluruh KK dan riwayat pembayaran untuk modal interaktif
        const allKkOptions = [
            @foreach($kartuKeluargas as $kk)
                {
                    id: {{ $kk->id }},
                    nama: @json($kk->kepalaKeluarga?->name ?? ($kk->wargas->first()?->name ?? 'Warga')),
                    alamat: @json(($kk->house_number ? 'Blok ' . $kk->house_number : '') . ($kk->address ? ' - ' . $kk->address : ''))
                },
            @endforeach
        ];

        const allPaymentsData = [
            @foreach($allPembayaranMatrix as $p)
                {
                    id: {{ $p->id }},
                    kk_id: {{ $p->kartu_keluarga_id }},
                    nama_iuran: @json($p->iuran?->title ?? 'Iuran Kas'),
                    periode: @json($p->period_month ?? '-'),
                    amount: {{ (float)($p->amount_paid ?? 0) }},
                    date: @json($p->payment_date ? \Carbon\Carbon::parse($p->payment_date)->translatedFormat('d M Y') : '-'),
                    method: @json($p->payment_method ?? 'Cash'),
                    status: @json($p->status ?? 'Lunas')
                },
            @endforeach
        ];

        const monthNamesIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const currentSystemYear = {{ date('Y') }};
        const defaultTarif = {{ (float)$iuran->amount }};

        // Helper untuk cek bulan apa saja yang sudah dibayar oleh suatu KK
        function getPaidMonthsForKk(kkId) {
            const userPayments = allPaymentsData.filter(p => p.kk_id === kkId && (p.status || '').toLowerCase() === 'lunas');
            const paidSet = new Set();
            userPayments.forEach(p => {
                const per = (p.periode || '').toLowerCase();
                monthNamesIndo.forEach((m, idx) => {
                    const mLower = m.toLowerCase();
                    const mShort = mLower.substring(0, 3);
                    if (per.includes(mLower) || per.includes(mShort)) {
                        paidSet.add(idx + 1);
                    }
                });
                if (p.date) {
                    // Cek juga berdasarkan tanggal bayar
                    const match = p.date.match(/(\d{1,2})\s+([a-zA-Z]+)\s+(\d{4})/);
                    if (match) {
                        const mStr = match[2].toLowerCase();
                        monthNamesIndo.forEach((m, idx) => {
                            if (m.toLowerCase().startsWith(mStr.substring(0, 3))) {
                                paidSet.add(idx + 1);
                            }
                        });
                    }
                }
            });
            return paidSet;
        }

        // Render HTML checklist 12 bulan
        function buildMonthChecklistHtml(kkId, prefix) {
            const paidMonths = getPaidMonthsForKk(kkId);
            let html = '<div class="grid grid-cols-3 sm:grid-cols-4 gap-2 max-h-48 overflow-y-auto p-2 bg-slate-50 rounded-xl border border-slate-200">';
            
            for (let m = 1; m <= 12; m++) {
                const mName = monthNamesIndo[m - 1];
                const labelPeriod = `${mName} ${currentSystemYear}`;
                const isPaid = paidMonths.has(m);

                if (isPaid) {
                    html += `
                        <label class="flex items-center gap-1.5 p-2 rounded-lg bg-emerald-50/70 border border-emerald-200 cursor-not-allowed opacity-75 text-emerald-800">
                            <i class="fas fa-check-circle text-emerald-600 text-xs"></i>
                            <span class="text-[11px] font-bold line-through">${mName.substring(0, 3)}</span>
                            <span class="text-[8px] bg-emerald-200 text-emerald-800 px-1 rounded font-black ml-auto">LUNAS</span>
                        </label>
                    `;
                } else {
                    html += `
                        <label class="flex items-center gap-1.5 p-2 rounded-lg bg-white border border-slate-300 hover:border-indigo-500 hover:bg-indigo-50/40 cursor-pointer transition-all shadow-sm">
                            <input type="checkbox" name="${prefix}_months[]" value="${labelPeriod}" class="${prefix}-month-check w-3.5 h-3.5 text-indigo-600 rounded focus:ring-0 cursor-pointer" onchange="updateMultiMonthTotal('${prefix}')">
                            <span class="text-[11px] font-bold text-slate-800">${mName.substring(0, 3)}</span>
                            <span class="text-[8px] bg-rose-100 text-rose-700 px-1 rounded font-bold ml-auto">Tunggak</span>
                        </label>
                    `;
                }
            }
            html += '</div>';
            return html;
        }

        // Hitung total bayar berdasarkan checklist yang aktif
        function updateMultiMonthTotal(prefix) {
            const checkboxes = document.querySelectorAll(`.${prefix}-month-check:checked`);
            const count = checkboxes.length;
            const amountInput = document.getElementById(`${prefix}-amount`);
            const countSpan = document.getElementById(`${prefix}-count-info`);
            
            const total = count * defaultTarif;
            if (amountInput) {
                amountInput.value = total;
            }
            if (countSpan) {
                countSpan.innerHTML = count > 0 
                    ? `<span class="text-indigo-600 font-bold">${count} Bulan</span> terpilih (Total: <span class="text-emerald-700 font-black">Rp ${total.toLocaleString('id-ID')}</span>)`
                    : `<span class="text-rose-500 font-medium">Pilih minimal 1 bulan yang akan dibayar</span>`;
            }
        }

        // Tombol aksi cepat: Pilih Semua Tunggakan / Batalkan Semua
        function toggleAllUnpaidMonths(prefix, selectAll) {
            const checkboxes = document.querySelectorAll(`.${prefix}-month-check`);
            checkboxes.forEach(cb => {
                cb.checked = selectAll;
            });
            updateMultiMonthTotal(prefix);
        }

        // Submit form dengan multi-bulan
        function submitMultiMonthForm(kkId, prefix) {
            const checkboxes = document.querySelectorAll(`.${prefix}-month-check:checked`);
            if (checkboxes.length === 0) {
                Swal.showValidationMessage('Silakan pilih minimal 1 bulan yang ingin dibayarkan!');
                return false;
            }

            const container = document.getElementById('pay-periods-container');
            container.innerHTML = '';
            
            const selectedMonths = [];
            checkboxes.forEach(cb => {
                selectedMonths.push(cb.value);
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'period_months[]';
                hiddenInput.value = cb.value;
                container.appendChild(hiddenInput);
            });

            const amountVal = document.getElementById(`${prefix}-amount`)?.value || (selectedMonths.length * defaultTarif);
            const methodVal = document.getElementById(`${prefix}-method`)?.value || 'Cash';
            const dateVal = document.getElementById(`${prefix}-date`)?.value || '{{ date('Y-m-d') }}';

            document.getElementById('pay-kk-id').value = kkId;
            document.getElementById('pay-amount').value = amountVal;
            document.getElementById('pay-method').value = methodVal;
            document.getElementById('pay-period').value = selectedMonths.join(', ');
            document.getElementById('pay-date').value = dateVal;

            document.getElementById('form-catat-bayar').submit();
            return true;
        }

        // 1. Modal Catat Pembayaran Baru (Akses Cepat dari Header)
        function bukaModalCatatGlobal() {
            let optionsHtml = allKkOptions.map(k => `<option value="${k.id}">${k.nama} (${k.alamat})</option>`).join('');
            const initialKkId = allKkOptions.length > 0 ? allKkOptions[0].id : null;

            Swal.fire({
                title: 'Catat Pembayaran Iuran (Multi-Bulan)',
                html: `
                    <div class="text-left space-y-3 font-sans">
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Pilih Kartu Keluarga / Warga <span class="text-rose-500">*</span></label>
                            <select id="swal-global-kk" class="w-full p-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-slate-800 outline-none focus:border-indigo-600" onchange="onGlobalKkChange(this.value)">
                                ${optionsHtml}
                            </select>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-[10px] font-bold text-slate-600 uppercase">Centang Bulan Yang Ingin Dibayar <span class="text-rose-500">*</span></label>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="toggleAllUnpaidMonths('swal-global', true)" class="px-2 py-0.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded text-[9.5px] font-bold border border-indigo-200">
                                        Pilih Semua Tunggakan
                                    </button>
                                    <button type="button" onclick="toggleAllUnpaidMonths('swal-global', false)" class="px-2 py-0.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded text-[9.5px] font-bold border border-slate-200">
                                        Reset
                                    </button>
                                </div>
                            </div>
                            <div id="swal-global-months-wrapper">
                                ${initialKkId ? buildMonthChecklistHtml(initialKkId, 'swal-global') : ''}
                            </div>
                            <div id="swal-global-count-info" class="text-[11px] mt-1.5 font-medium text-slate-500">
                                Centang 1 bulan atau lebih untuk melunasi tunggakan sekaligus.
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Total Nominal Bayar (Rp) <span class="text-rose-500">*</span></label>
                                <input type="number" id="swal-global-amount" value="${defaultTarif}" class="w-full p-2.5 bg-emerald-50 border border-emerald-300 rounded-xl text-xs font-black text-emerald-800 outline-none">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Metode Pembayaran</label>
                                <select id="swal-global-method" class="w-full p-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-slate-800 outline-none">
                                    <option value="Cash" selected>Cash (Tunai)</option>
                                    <option value="Transfer">Transfer Bank</option>
                                    <option value="QRIS">QRIS</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                            <input type="date" id="swal-global-date" value="{{ date('Y-m-d') }}" class="w-full p-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-slate-800 outline-none">
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-check-circle"></i> Simpan Transaksi',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-2xl max-w-lg' },
                preConfirm: () => {
                    const selKk = document.getElementById('swal-global-kk').value;
                    return submitMultiMonthForm(selKk, 'swal-global');
                }
            });

            // Set checklist default bulan berjalan jika belum lunas
            const currentMonthIdx = {{ (int)date('n') }};
            const currentCb = document.querySelector(`.swal-global-month-check[value="${monthNamesIndo[currentMonthIdx - 1]} ${currentSystemYear}"]`);
            if (currentCb) {
                currentCb.checked = true;
                updateMultiMonthTotal('swal-global');
            }
        }

        function onGlobalKkChange(kkId) {
            const wrapper = document.getElementById('swal-global-months-wrapper');
            if (wrapper) {
                wrapper.innerHTML = buildMonthChecklistHtml(parseInt(kkId), 'swal-global');
                updateMultiMonthTotal('swal-global');
            }
        }

        // 2. Modal Catat Pembayaran Per Baris (Ceklis Multi-Bulan & Tunggakan)
        function catatBayar(kkId, name, amount) {
            Swal.fire({
                title: 'Catat Pelunasan Iuran',
                html: `
                    <div class="text-left space-y-3 font-sans">
                        <div class="p-3 bg-emerald-50/80 rounded-xl border border-emerald-200 flex items-center justify-between">
                            <div>
                                <span class="text-[9.5px] font-bold text-emerald-600 uppercase block">Warga Pembayar</span>
                                <span class="text-sm font-black text-slate-800 uppercase">${name}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[9.5px] font-bold text-slate-400 uppercase block">Tarif / Bulan</span>
                                <span class="text-xs font-black text-emerald-700">Rp ${defaultTarif.toLocaleString('id-ID')}</span>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-[10px] font-bold text-slate-600 uppercase">Centang Bulan Yang Dibayar <span class="text-rose-500">*</span></label>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="toggleAllUnpaidMonths('swal-row', true)" class="px-2 py-0.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded text-[9.5px] font-bold border border-indigo-200">
                                        Pilih Semua Tunggakan
                                    </button>
                                    <button type="button" onclick="toggleAllUnpaidMonths('swal-row', false)" class="px-2 py-0.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded text-[9.5px] font-bold border border-slate-200">
                                        Reset
                                    </button>
                                </div>
                            </div>
                            <div id="swal-row-months-wrapper">
                                ${buildMonthChecklistHtml(kkId, 'swal-row')}
                            </div>
                            <div id="swal-row-count-info" class="text-[11px] mt-1.5 font-medium text-slate-500">
                                Centang 1 bulan atau lebih untuk melunasi tunggakan sekaligus.
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Total Nominal Bayar (Rp) <span class="text-rose-500">*</span></label>
                                <input type="number" id="swal-row-amount" value="${amount || defaultTarif}" class="w-full p-2.5 bg-emerald-50 border border-emerald-300 rounded-xl text-xs font-black text-emerald-800 outline-none">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Metode Pembayaran</label>
                                <select id="swal-row-method" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                                    <option value="Cash" selected>Cash (Tunai)</option>
                                    <option value="Transfer">Transfer Bank</option>
                                    <option value="QRIS">QRIS</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                            <input type="date" id="swal-row-date" value="{{ date('Y-m-d') }}" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-check-circle"></i> Simpan Pelunasan',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl max-w-lg' },
                preConfirm: () => {
                    return submitMultiMonthForm(kkId, 'swal-row');
                }
            });

            // Otomatis centang bulan berjalan jika belum lunas
            const currentMonthIdx = {{ (int)date('n') }};
            const currentCb = document.querySelector(`.swal-row-month-check[value="${monthNamesIndo[currentMonthIdx - 1]} ${currentSystemYear}"]`);
            if (currentCb) {
                currentCb.checked = true;
                updateMultiMonthTotal('swal-row');
            }
        }

        // 3. Modal Lihat Semua Data Pembayaran yang Dipilih (Per Warga)
        function lihatRiwayatWarga(kkId, name, house) {
            const userPayments = allPaymentsData.filter(p => p.kk_id === kkId);

            let rowsHtml = '';
            let totalBayar = 0;

            if (userPayments.length > 0) {
                userPayments.forEach((p, idx) => {
                    totalBayar += p.amount;
                    rowsHtml += `
                        <tr class="border-b border-slate-100">
                            <td class="py-2 px-2 text-center font-bold text-slate-500">${idx + 1}</td>
                            <td class="py-2 px-3 font-semibold text-slate-800">${p.nama_iuran}</td>
                            <td class="py-2 px-2 text-center font-medium text-slate-600">${p.periode}</td>
                            <td class="py-2 px-2 text-center text-slate-500">${p.date}</td>
                            <td class="py-2 px-2 text-center font-bold text-slate-600">${p.method}</td>
                            <td class="py-2 px-3 text-right font-black text-emerald-700">Rp ${p.amount.toLocaleString('id-ID')}</td>
                            <td class="py-2 px-2 text-center">
                                <span class="px-2 py-0.5 rounded text-[9.5px] font-black uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    ${p.status}
                                </span>
                            </td>
                        </tr>
                    `;
                });
            } else {
                rowsHtml = `
                    <tr>
                        <td colspan="7" class="py-6 text-center text-slate-400 font-semibold">
                            Belum ada riwayat pembayaran yang tercatat untuk warga ini di tahun {{ date('Y') }}.
                        </td>
                    </tr>
                `;
            }

            Swal.fire({
                title: 'Data Pembayaran Warga',
                html: `
                    <div class="text-left space-y-3 font-sans">
                        <div class="p-3.5 bg-indigo-50/70 border border-indigo-200 rounded-xl flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-indigo-600 uppercase block">Kepala Keluarga / Domisili</span>
                                <h4 class="text-sm font-black text-slate-900 uppercase">${name}</h4>
                                <p class="text-xs text-slate-500 font-semibold mt-0.5">${house}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] font-bold text-slate-500 uppercase block">Total Disetor ({{ date('Y') }})</span>
                                <span class="text-base font-black text-emerald-700">Rp ${totalBayar.toLocaleString('id-ID')}</span>
                            </div>
                        </div>

                        <div class="max-h-64 overflow-y-auto border border-slate-200 rounded-xl">
                            <table class="w-full text-xs text-left">
                                <thead class="bg-slate-100 text-slate-600 uppercase text-[9.5px] font-bold sticky top-0 border-b border-slate-200">
                                    <tr>
                                        <th class="py-2 px-2 text-center">No</th>
                                        <th class="py-2 px-3">Program</th>
                                        <th class="py-2 px-2 text-center">Periode</th>
                                        <th class="py-2 px-2 text-center">Tgl Bayar</th>
                                        <th class="py-2 px-2 text-center">Metode</th>
                                        <th class="py-2 px-3 text-right">Nominal</th>
                                        <th class="py-2 px-2 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${rowsHtml}
                                </tbody>
                            </table>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <span class="text-[11px] text-slate-400">Total ${userPayments.length} transaksi pembayaran tercatat</span>
                            <button type="button" onclick="Swal.close(); catatBayar(${kkId}, '${name}', {{ $iuran->amount }});" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold inline-flex items-center gap-1 shadow-sm">
                                <i class="fas fa-plus text-[10px]"></i> Catat Bayar Baru
                            </button>
                        </div>
                    </div>
                `,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#64748b',
                customClass: { popup: 'rounded-2xl shadow-2xl max-w-2xl' }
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
                                <h3 class="font-black text-xs uppercase text-slate-950">RT 02, RT 04, dan RT 05 RW 09 CLUSTER ORCHID E</h3>
                                <p class="text-[8.5px] text-slate-600 font-medium">HARVEST CITY, DESA CIKARAGEMAN, KEC. SETU, KAB. BEKASI - JAWA BARAT 17320</p>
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
                    let cleanPhone = (phone || '').replace(/[^0-9]/g, '');
                    if (cleanPhone.startsWith('0')) {
                        cleanPhone = '62' + cleanPhone.substring(1);
                    } else if (cleanPhone.startsWith('8')) {
                        cleanPhone = '62' + cleanPhone;
                    }
                    window.open(`https://wa.me/${cleanPhone}?text=Halo%20${encodeURIComponent(name)},%20mengingatkan%20iuran%20RT%20bulan%20September%20sebesar%20Rp%2050.000.%20Terima%20kasih!`, '_blank');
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

        // SweetAlert2 Flash Notifications
        @if(session('success') || session('error') || $errors->any())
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
        @endif
    </script>

    @include('layouts.auto-reload')
</body>
</html>
