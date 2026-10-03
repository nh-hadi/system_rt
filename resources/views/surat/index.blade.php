<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Surat Pengantar RT - Sistem RT</title>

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
                    
                    <!-- Distinct Electric Cyan Banner Header -->
                    <div class="bg-gradient-to-r from-cyan-800 via-blue-900 to-indigo-950 rounded-2xl p-6 text-white shadow-xl mb-6 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                                <span class="px-2.5 py-0.5 bg-white/20 text-white rounded-md text-[9px] font-black uppercase tracking-wider border border-white/20 backdrop-blur-md">
                                    {{ !empty($isModeWarga) ? 'LAYANAN MANDIRI WARGA' : 'LAYANAN ADMINISTRASI SURAT' }}
                                </span>
                                <span class="px-2.5 py-0.5 bg-cyan-400 text-slate-950 rounded-md text-[9px] font-black uppercase tracking-wider shadow-sm">
                                    <i class="fas fa-calendar-alt text-[9px] mr-1"></i> Periode: {{ $selectedMonth === 'all' ? 'Semua Waktu' : ($monthsList[$selectedMonth] ?? 'Bulan ' . $selectedMonth) . ' ' . $selectedYear }}
                                </span>
                            </div>
                            <h1 class="text-2xl font-black text-white uppercase tracking-tight flex items-center gap-2">
                                <i class="fas fa-file-signature text-cyan-300"></i> {{ !empty($isModeWarga) ? 'Surat Pengantar Saya & Keluarga' : 'Layanan Surat Pengantar RT' }}
                            </h1>
                            <p class="text-xs text-cyan-100 font-medium mt-1">
                                {{ !empty($isModeWarga) ? 'Pantau status permohonan surat keterangan Anda dan unduh dokumen yang telah disetujui RT.' : 'Penerbitan Surat Keterangan Pengantar, Domisili, Kematian, Tidak Mampu, & Surat Keterangan Custom secara resmi' }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3 relative z-10">
                            <a href="{{ url('/surat/create') }}" class="px-5 py-2.5 bg-cyan-400 hover:bg-cyan-300 text-slate-950 rounded-xl font-black text-xs uppercase tracking-wider shadow-lg shadow-cyan-400/20 transition-all flex items-center gap-2 active:scale-95">
                                <i class="fas fa-file-signature text-sm"></i> Ajukan Surat Baru
                            </a>
                        </div>

                        <!-- Ambient Glow -->
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                    </div>

                    <!-- Filter Periode Bulan & Pemohon Card -->
                    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-sm mb-6">
                        <form method="GET" action="{{ route('surat.index') }}" class="space-y-3.5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-cyan-50 text-cyan-700 flex items-center justify-center text-xs font-black">
                                        <i class="fas fa-filter"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider">Filter Surat Berdasarkan Bulan & Pemohon</h4>
                                        <p class="text-[10px] text-slate-400">Tampilkan daftar warga yang mengajukan surat pada bulan tertentu</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <a href="{{ route('surat.index', ['month' => date('m'), 'year' => date('Y')]) }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider transition-all {{ ($selectedMonth == date('m') && $selectedYear == date('Y')) ? 'bg-cyan-500 text-slate-950 shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                        <i class="fas fa-calendar-check mr-1"></i> Bulan Ini ({{ $monthsList[date('m')] }} {{ date('Y') }})
                                    </a>
                                    <a href="{{ route('surat.index', ['month' => 'all', 'year' => $selectedYear]) }}" class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider transition-all {{ $selectedMonth === 'all' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                        Semua Bulan
                                    </a>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                <!-- Pilih Bulan -->
                                <div class="sm:col-span-4 space-y-1">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pilih Bulan</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                            <i class="fas fa-calendar text-xs"></i>
                                        </div>
                                        <select name="month" onchange="this.form.submit()" class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none focus:border-cyan-500 focus:bg-white transition-all">
                                            <option value="all" {{ $selectedMonth === 'all' ? 'selected' : '' }}>-- Semua Bulan --</option>
                                            @foreach($monthsList as $mCode => $mName)
                                                <option value="{{ $mCode }}" {{ $selectedMonth == $mCode ? 'selected' : '' }}>
                                                    {{ $mName }} {{ $mCode == date('m') ? '(Bulan Sekarang)' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Pilih Tahun -->
                                <div class="sm:col-span-3 space-y-1">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pilih Tahun</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                            <i class="fas fa-calendar-alt text-xs"></i>
                                        </div>
                                        <select name="year" onchange="this.form.submit()" class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none focus:border-cyan-500 focus:bg-white transition-all">
                                            @foreach($yearsList as $yr)
                                                <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Filter Pemohon Spesifik (Siapa Saja) -->
                                @if(empty($isModeWarga))
                                    <div class="sm:col-span-5 space-y-1">
                                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pemohon (Siapa Saja)</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                                <i class="fas fa-user text-xs"></i>
                                            </div>
                                            <select name="warga_id" onchange="this.form.submit()" class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none focus:border-cyan-500 focus:bg-white transition-all">
                                                <option value="all" {{ (empty($selectedWargaId) || $selectedWargaId === 'all') ? 'selected' : '' }}>-- Semua Warga Pemohon --</option>
                                                @if(isset($availableWargas))
                                                    @foreach($availableWargas as $aw)
                                                        <option value="{{ $aw->id }}" {{ $selectedWargaId == $aw->id ? 'selected' : '' }}>
                                                            {{ $aw->name }} (NIK: {{ $aw->nik }})
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </form>
                    </div>

                    <!-- 4 Metric Stat Cards -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider block">
                                {{ !empty($isModeWarga) ? 'Pengajuan Saya (Periode Ini)' : 'Surat Masuk (Periode Ini)' }}
                            </span>
                            <h3 class="text-xl font-black text-slate-800 mt-1">{{ count($surats) }} Surat</h3>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-emerald-200 bg-emerald-50/30 shadow-sm">
                            <span class="text-[9px] font-bold text-emerald-600 uppercase tracking-wider block">Disetujui / Siap Cetak</span>
                            <h3 class="text-xl font-black text-emerald-700 mt-1">{{ $surats->whereIn('status', ['Disetujui', 'Selesai'])->count() }} Surat</h3>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-amber-200 bg-amber-50/30 shadow-sm">
                            <span class="text-[9px] font-bold text-amber-600 uppercase tracking-wider block">Menunggu Persetujuan</span>
                            <h3 class="text-xl font-black text-amber-700 mt-1">{{ $surats->whereIn('status', ['Menunggu', 'Pending'])->count() }} Surat</h3>
                        </div>
                        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider block">Bulan Aktif</span>
                            <h3 class="text-sm font-black text-indigo-600 mt-1 uppercase">{{ $selectedMonth === 'all' ? 'Semua Waktu' : ($monthsList[$selectedMonth] ?? $selectedMonth) . ' ' . $selectedYear }}</h3>
                        </div>
                    </div>

                    <!-- Search & Filter Controls -->
                    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
                        
                        <!-- Filter Tabs Status -->
                        <div class="flex h-9 p-1 bg-slate-100 rounded-xl items-center w-full md:w-auto overflow-x-auto gap-1">
                            <button onclick="filterSurat('all')" id="btn-filter-all" class="px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider bg-white text-slate-800 shadow-sm transition-all whitespace-nowrap">
                                SEMUA ({{ count($surats) }})
                            </button>
                            <button onclick="filterSurat('disetujui')" id="btn-filter-disetujui" class="px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider text-emerald-600 hover:bg-white/50 transition-all whitespace-nowrap">
                                DISETUJUI ({{ $surats->whereIn('status', ['Disetujui', 'Selesai'])->count() }})
                            </button>
                            <button onclick="filterSurat('menunggu')" id="btn-filter-menunggu" class="px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider text-amber-600 hover:bg-white/50 transition-all whitespace-nowrap flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                MENUNGGU ({{ $surats->whereIn('status', ['Menunggu', 'Pending'])->count() }})
                            </button>
                        </div>

                        <!-- Search Input -->
                        <div class="relative w-full md:w-72">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-slate-400 text-xs"></i>
                            </div>
                            <input type="text" id="search-surat" onkeyup="searchSuratTable()" placeholder="{{ !empty($isModeWarga) ? 'Cari pengajuan saya...' : 'Cari nama pemohon / NIK / nomor...' }}" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold outline-none focus:border-indigo-600 focus:bg-white transition-all">
                        </div>
                    </div>

                    <!-- TABLE / CARD LIST OF SURAT REQUESTS -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
                        <div class="px-5 py-4 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                            <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                <i class="fas fa-list-alt text-indigo-600"></i> {{ !empty($isModeWarga) ? 'Riwayat Pengajuan Surat Anda & Keluarga' : 'Daftar Permohonan Surat Pengantar' }}
                            </h3>
                            <span class="text-[11px] font-bold text-slate-400">Periode: {{ $selectedMonth === 'all' ? 'Semua' : ($monthsList[$selectedMonth] ?? $selectedMonth) }} • {{ count($surats) }} Surat</span>
                        </div>

                        <!-- DESKTOP TABLE (md and above) -->
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs" id="table-surat">
                                <thead>
                                    <tr class="text-[9.5px] font-black text-slate-400 uppercase tracking-wider bg-slate-50 border-b border-slate-100">
                                        <th class="py-3 px-5">Pemohon (Warga)</th>
                                        <th class="py-3 px-4">Jenis Surat Pengantar</th>
                                        <th class="py-3 px-4">Keperluan / Alasan</th>
                                        <th class="py-3 px-4">Tanggal Pengajuan</th>
                                        <th class="py-3 px-4">Status Surat</th>
                                        <th class="py-3 px-5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                    @forelse($surats as $surat)
                                        <tr class="status-row status-{{ strtolower($surat->status) }} hover:bg-slate-50/80 transition-colors">
                                            <td class="py-3.5 px-5">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 font-black flex items-center justify-center text-xs uppercase">
                                                        {{ substr($surat->warga?->name ?? 'W', 0, 2) }}
                                                    </div>
                                                    <div>
                                                        <h4 class="font-black text-slate-800 uppercase text-xs">{{ $surat->warga?->name ?? 'Warga' }}</h4>
                                                        <p class="text-[9.5px] text-slate-400 font-mono font-bold">NIK: {{ $surat->warga?->nik ?? '-' }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-lg text-[9.5px] font-bold">
                                                    {{ $surat->type }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4 font-bold text-slate-800">
                                                {{ $surat->reason }}
                                            </td>
                                            <td class="py-3.5 px-4 font-mono text-slate-600 font-bold">
                                                {{ $surat->created_at?->format('d M Y') }}
                                            </td>
                                            <td class="py-3.5 px-4">
                                                @if($surat->status == 'Disetujui' || $surat->status == 'Selesai')
                                                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-lg text-[9.5px] font-black uppercase tracking-wider inline-flex items-center gap-1.5 shadow-sm">
                                                        <i class="fas fa-check-circle text-xs"></i> DISETUJUI / TERBIT
                                                    </span>
                                                @elseif($surat->status == 'Ditolak')
                                                    <span class="px-2.5 py-1 bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-[9.5px] font-black uppercase tracking-wider inline-flex items-center gap-1.5 shadow-sm">
                                                        <i class="fas fa-times-circle text-xs"></i> DITOLAK
                                                    </span>
                                                @else
                                                    <span class="px-2.5 py-1 bg-amber-100 text-amber-800 border border-amber-200 rounded-lg text-[9.5px] font-black uppercase tracking-wider inline-flex items-center gap-1.5 shadow-sm">
                                                        <i class="fas fa-clock text-xs"></i> MENUNGGU PERSETUJUAN
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-5 text-right">
                                                @if(in_array($surat->status, ['Menunggu', 'Pending']))
                                                    @if(!empty($isModeWarga))
                                                        <span class="text-[11px] font-bold text-amber-600 inline-flex items-center gap-1.5">
                                                            <i class="fas fa-clock text-xs"></i> Menunggu Verifikasi
                                                        </span>
                                                    @else
                                                        <div class="flex items-center justify-end gap-1.5">
                                                            <form id="form-approve-{{ $surat->id }}" action="{{ route('surat.approve', $surat->id) }}" method="POST" class="inline">
                                                                @csrf
                                                                <button type="button" onclick="konfirmasiSetujui({{ $surat->id }}, '{{ addslashes($surat->warga?->name ?? 'Warga') }}', '{{ addslashes($surat->type) }}')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black transition-all shadow-md shadow-emerald-600/20 inline-flex items-center gap-1.5 active:scale-95 cursor-pointer" title="Setujui Surat">
                                                                    <i class="fas fa-check-circle"></i> Setujui
                                                                </button>
                                                            </form>
                                                            <form id="form-reject-{{ $surat->id }}" action="{{ route('surat.reject', $surat->id) }}" method="POST" class="inline">
                                                                @csrf
                                                                <input type="hidden" name="rejection_reason" id="reject-reason-{{ $surat->id }}" value="Persyaratan berkas belum lengkap">
                                                                <button type="button" onclick="konfirmasiTolak({{ $surat->id }}, '{{ addslashes($surat->warga?->name ?? 'Warga') }}', '{{ addslashes($surat->type) }}')" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-xl text-xs font-bold transition-all inline-flex items-center gap-1 active:scale-95 cursor-pointer" title="Tolak Surat">
                                                                    <i class="fas fa-times-circle"></i> Tolak
                                                                </button>
                                                            </form>
                                                        </div>
                                                    @endif
                                                @elseif($surat->status == 'Disetujui' || $surat->status == 'Selesai')
                                                    <div class="flex items-center justify-end gap-2">
                                                        <span class="text-[10px] font-bold text-emerald-600 flex items-center gap-1">
                                                            <i class="fas fa-check-double text-xs"></i> Disetujui
                                                        </span>
                                                        <a href="{{ route('surat.print', $surat->id) }}" target="_blank" class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-black transition-all shadow-md shadow-indigo-600/20 inline-flex items-center gap-1.5 active:scale-95 cursor-pointer" title="Cetak Dokumen Surat Resmi">
                                                            <i class="fas fa-print"></i> Cetak PDF
                                                        </a>
                                                    </div>
                                                @else
                                                    <div class="flex items-center justify-end gap-1.5">
                                                        <span class="text-xs text-rose-500 font-bold inline-flex items-center gap-1">
                                                            <i class="fas fa-times-circle"></i> Ditolak
                                                        </span>
                                                        @if($surat->rejection_reason)
                                                            <span class="text-[9.5px] text-slate-400 font-medium" title="{{ $surat->rejection_reason }}">({{ Str::limit($surat->rejection_reason, 20) }})</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="py-8 text-center text-slate-400 font-bold">
                                                {{ !empty($isModeWarga) ? 'Belum ada riwayat pengajuan surat pengantar dari Anda atau keluarga Anda.' : 'Belum Ada Pengajuan Surat Pengantar' }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- MOBILE CARD LIST (Below md) -->
                        <div class="block md:hidden divide-y divide-slate-100" id="cards-surat">
                            @forelse($surats as $surat)
                                <div class="status-card status-{{ strtolower($surat->status) }} p-4 hover:bg-slate-50 transition-colors space-y-3">
                                    <!-- Header: Type & Status Badge -->
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex-1">
                                            <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-md text-[10px] font-black uppercase tracking-wider inline-block">
                                                {{ $surat->type }}
                                            </span>
                                            <h4 class="font-black text-slate-800 uppercase text-xs mt-1.5">{{ $surat->warga?->name ?? 'Warga' }}</h4>
                                            <p class="text-[9.5px] text-slate-400 font-mono">NIK: {{ $surat->warga?->nik ?? '-' }}</p>
                                        </div>
                                        <div>
                                            @if($surat->status == 'Disetujui' || $surat->status == 'Selesai')
                                                <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-lg text-[9px] font-black uppercase tracking-wider inline-flex items-center gap-1 shadow-xs">
                                                    <i class="fas fa-check-circle text-[10px]"></i> Disetujui
                                                </span>
                                            @elseif($surat->status == 'Ditolak')
                                                <span class="px-2 py-0.5 bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-[9px] font-black uppercase tracking-wider inline-flex items-center gap-1 shadow-xs">
                                                    <i class="fas fa-times-circle text-[10px]"></i> Ditolak
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 bg-amber-100 text-amber-800 border border-amber-200 rounded-lg text-[9px] font-black uppercase tracking-wider inline-flex items-center gap-1 shadow-xs">
                                                    <i class="fas fa-clock text-[10px]"></i> Menunggu
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Keperluan / Detail -->
                                    <div class="bg-slate-50 rounded-xl p-2.5 border border-slate-100">
                                        <span class="text-[9px] font-bold text-slate-400 uppercase block">Keperluan / Keterangan:</span>
                                        <p class="text-xs font-semibold text-slate-700 mt-0.5 leading-relaxed">{{ $surat->reason }}</p>
                                        @if($surat->letter_number)
                                            <p class="text-[10px] font-mono text-indigo-700 font-bold mt-1">No: {{ $surat->letter_number }}</p>
                                        @endif
                                    </div>

                                    <!-- Footer & Actions -->
                                    <div class="flex items-center justify-between pt-1 gap-2">
                                        <span class="text-[10px] font-mono text-slate-400 font-medium">
                                            <i class="far fa-calendar-alt mr-1"></i> {{ $surat->created_at?->format('d M Y') }}
                                        </span>

                                        <div>
                                            @if(in_array($surat->status, ['Menunggu', 'Pending']))
                                                @if(!empty($isModeWarga))
                                                    <span class="text-[10px] font-bold text-amber-600 inline-flex items-center gap-1">
                                                        <i class="fas fa-hourglass-half text-[10px]"></i> Sedang Ditinjau RT
                                                    </span>
                                                @else
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" onclick="konfirmasiSetujui({{ $surat->id }}, '{{ addslashes($surat->warga?->name ?? 'Warga') }}', '{{ addslashes($surat->type) }}')" class="px-2.5 py-1 bg-emerald-600 text-white rounded-lg text-[10px] font-black active:scale-95">
                                                            Setujui
                                                        </button>
                                                        <button type="button" onclick="konfirmasiTolak({{ $surat->id }}, '{{ addslashes($surat->warga?->name ?? 'Warga') }}', '{{ addslashes($surat->type) }}')" class="px-2 py-1 bg-rose-50 text-rose-600 border border-rose-200 rounded-lg text-[10px] font-bold active:scale-95">
                                                            Tolak
                                                        </button>
                                                    </div>
                                                @endif
                                            @elseif($surat->status == 'Disetujui' || $surat->status == 'Selesai')
                                                <a href="{{ route('surat.print', $surat->id) }}" target="_blank" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-[11px] font-black shadow-sm inline-flex items-center gap-1.5 active:scale-95">
                                                    <i class="fas fa-print"></i> Cetak Dokumen PDF
                                                </a>
                                            @elseif($surat->status == 'Ditolak' && $surat->rejection_reason)
                                                <span class="text-[10px] text-rose-500 font-medium italic">
                                                    Alasan: {{ Str::limit($surat->rejection_reason, 25) }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="py-8 text-center text-slate-400 font-bold text-xs">
                                    {{ !empty($isModeWarga) ? 'Belum ada riwayat pengajuan surat pengantar dari Anda atau keluarga Anda.' : 'Belum Ada Pengajuan Surat Pengantar' }}
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation -->
    @include('layouts.bottom-nav')

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function konfirmasiSetujui(id, name, type) {
            Swal.fire({
                title: 'Setujui Permohonan Surat?',
                html: `
                    <div class="text-left space-y-2.5 font-sans text-xs text-slate-600">
                        <p>Anda akan menyetujui dan menerbitkan nomor surat resmi untuk:</p>
                        <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200">
                            <p class="text-[10px] font-bold text-emerald-600 uppercase">Pemohon</p>
                            <p class="font-black text-slate-800 uppercase text-sm">${name}</p>
                            <p class="text-[11px] text-emerald-800 font-bold mt-1">${type}</p>
                        </div>
                        <p class="text-[11px] text-slate-500 italic">Nomor surat resmi akan otomatis digenerate dan warga akan menerima notifikasi.</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-check-circle"></i> Ya, Setujui & Terbitkan',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((res) => {
                if (res.isConfirmed) {
                    document.getElementById('form-approve-' + id).submit();
                }
            });
        }

        function konfirmasiTolak(id, name, type) {
            Swal.fire({
                title: 'Tolak Permohonan Surat?',
                html: `
                    <div class="text-left space-y-3 font-sans text-xs text-slate-600">
                        <p>Permohonan <strong>${type}</strong> atas nama <strong>${name}</strong> akan ditolak.</p>
                        <div>
                            <label class="font-bold text-slate-700 block mb-1">Alasan Penolakan:</label>
                            <input type="text" id="input-reject-reason" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold outline-none focus:border-rose-500" placeholder="Contoh: Persyaratan berkas belum lengkap" value="Persyaratan berkas belum lengkap">
                        </div>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-times-circle"></i> Tolak Surat',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((res) => {
                if (res.isConfirmed) {
                    const reason = document.getElementById('input-reject-reason').value;
                    if (reason) {
                        document.getElementById('reject-reason-' + id).value = reason;
                    }
                    document.getElementById('form-reject-' + id).submit();
                }
            });
        }

        function filterSurat(status) {
            const rows = document.querySelectorAll('.status-row, .status-card');
            const btnAll = document.getElementById('btn-filter-all');
            const btnDisetujui = document.getElementById('btn-filter-disetujui');
            const btnMenunggu = document.getElementById('btn-filter-menunggu');

            btnAll.className = 'px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider text-slate-500 hover:bg-white/50 transition-all whitespace-nowrap';
            btnDisetujui.className = 'px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider text-emerald-600 hover:bg-white/50 transition-all whitespace-nowrap';
            btnMenunggu.className = 'px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider text-amber-600 hover:bg-white/50 transition-all whitespace-nowrap flex items-center gap-1.5';

            if (status === 'all') {
                btnAll.className = 'px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider bg-white text-slate-800 shadow-sm transition-all whitespace-nowrap';
                rows.forEach(r => r.classList.remove('hidden'));
            } else if (status === 'disetujui') {
                btnDisetujui.className = 'px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider bg-white text-emerald-600 shadow-sm transition-all whitespace-nowrap';
                rows.forEach(r => (r.classList.contains('status-disetujui') || r.classList.contains('status-selesai')) ? r.classList.remove('hidden') : r.classList.add('hidden'));
            } else if (status === 'menunggu') {
                btnMenunggu.className = 'px-4 h-full rounded-lg text-[10px] font-black uppercase tracking-wider bg-white text-amber-600 shadow-sm transition-all whitespace-nowrap flex items-center gap-1.5';
                rows.forEach(r => (r.classList.contains('status-menunggu') || r.classList.contains('status-pending')) ? r.classList.remove('hidden') : r.classList.add('hidden'));
            }
        }

        function searchSuratTable() {
            const input = document.getElementById('search-surat').value.toLowerCase();
            const rows = document.querySelectorAll('#table-surat tbody tr, #cards-surat .status-card');
            rows.forEach(r => {
                const text = r.innerText.toLowerCase();
                r.style.display = text.includes(input) ? '' : 'none';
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
