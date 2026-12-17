<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Rumah - Sistem RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
</head>
<body class="bg-slate-50 min-h-screen">
<div class="wrapper">
    @include('layouts.sidebar')

    <div id="content" class="w-full">
        @include('layouts.topbar')

        <main class="content-area p-3 sm:p-5 w-full">
            <div class="w-full pb-24 md:pb-10">

                {{-- Header --}}
                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 rounded-xl p-5 text-white shadow-md mb-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white/15 border border-white/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-house-chimney text-base"></i>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold uppercase tracking-tight">Master Rumah</h1>
                            <p class="text-xs text-indigo-100 font-medium">
                                Sumber data utama unit rumah, pemilik, penyewa, & akun login hunian
                                @if($officerRt) &middot; Cakupan RT {{ $officerRt }} @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" onclick="openGenerateModal()" class="px-4 py-2 bg-white/10 hover:bg-white/20 border border-white/20 rounded-lg font-bold text-xs text-white transition-all flex items-center gap-2">
                            <i class="fas fa-layer-group text-[11px]"></i> Generate Blok Massal
                        </button>
                        <a href="{{ route('houses.create') }}" class="px-4 py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-lg font-bold text-xs uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
                            <i class="fas fa-plus text-[11px]"></i> Tambah Rumah
                        </a>
                    </div>
                </div>

                @if(session('error'))
                    <div class="mb-4 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-start gap-2">
                        <i class="fas fa-circle-exclamation mt-0.5"></i><span>{{ session('error') }}</span>
                    </div>
                @endif

                {{-- Summary Cards --}}
                <div class="grid grid-cols-3 xl:grid-cols-6 gap-2 sm:gap-4 mb-4 sm:mb-5">
                    <div class="bg-white rounded-xl sm:rounded-2xl p-2.5 sm:p-4 shadow-sm border border-slate-200/80 hover:border-slate-300 hover:shadow-md transition-all flex flex-col justify-between">
                        <div class="flex items-center justify-between gap-1.5">
                            <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider text-slate-500 truncate">Total Unit</p>
                            <span class="w-5 h-5 sm:w-7 sm:h-7 rounded-md sm:rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                <i class="fas fa-houses-chimney text-[9px] sm:text-[11px]"></i>
                            </span>
                        </div>
                        <p class="text-lg sm:text-2xl font-black text-slate-900 mt-1 sm:mt-2 leading-none">{{ number_format($summary['total'], 0, ',', '.') }}</p>
                        <p class="hidden sm:block text-[10px] text-slate-400 font-medium mt-1 leading-tight">Seluruh rumah terdaftar</p>
                    </div>

                    <div class="bg-white rounded-xl sm:rounded-2xl p-2.5 sm:p-4 shadow-sm border border-slate-200/80 hover:border-indigo-200 hover:shadow-md transition-all flex flex-col justify-between">
                        <div class="flex items-center justify-between gap-1.5">
                            <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider text-slate-500 truncate">Rumah Milik</p>
                            <span class="w-5 h-5 sm:w-7 sm:h-7 rounded-md sm:rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                <i class="fas fa-house-user text-[9px] sm:text-[11px]"></i>
                            </span>
                        </div>
                        <p class="text-lg sm:text-2xl font-black text-indigo-600 mt-1 sm:mt-2 leading-none">{{ number_format($summary['owned'], 0, ',', '.') }}</p>
                        <p class="hidden sm:block text-[10px] text-slate-400 font-medium mt-1 leading-tight">Milik sendiri (dihuni)</p>
                    </div>

                    <div class="bg-white rounded-xl sm:rounded-2xl p-2.5 sm:p-4 shadow-sm border border-slate-200/80 hover:border-sky-200 hover:shadow-md transition-all flex flex-col justify-between">
                        <div class="flex items-center justify-between gap-1.5">
                            <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider text-slate-500 truncate">Disewakan</p>
                            <span class="w-5 h-5 sm:w-7 sm:h-7 rounded-md sm:rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                                <i class="fas fa-key text-[9px] sm:text-[11px]"></i>
                            </span>
                        </div>
                        <p class="text-lg sm:text-2xl font-black text-sky-600 mt-1 sm:mt-2 leading-none">{{ number_format(($summary['occupied_rentals'] ?? 0) + ($summary['vacant_rentals'] ?? 0), 0, ',', '.') }}</p>
                        <p class="hidden sm:block text-[10px] text-slate-400 font-medium mt-1 leading-tight">Total unit status sewa</p>
                    </div>

                    <div class="bg-white rounded-xl sm:rounded-2xl p-2.5 sm:p-4 shadow-sm border border-slate-200/80 hover:border-emerald-200 hover:shadow-md transition-all flex flex-col justify-between">
                        <div class="flex items-center justify-between gap-1.5">
                            <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider text-slate-500 truncate">Sewa Terisi</p>
                            <span class="w-5 h-5 sm:w-7 sm:h-7 rounded-md sm:rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                <i class="fas fa-user-check text-[9px] sm:text-[11px]"></i>
                            </span>
                        </div>
                        <p class="text-lg sm:text-2xl font-black text-emerald-600 mt-1 sm:mt-2 leading-none">{{ number_format($summary['occupied_rentals'], 0, ',', '.') }}</p>
                        <p class="hidden sm:block text-[10px] text-slate-400 font-medium mt-1 leading-tight">Disewakan &amp; ada penyewa</p>
                    </div>

                    <div class="bg-white rounded-xl sm:rounded-2xl p-2.5 sm:p-4 shadow-sm border border-slate-200/80 hover:border-amber-200 hover:shadow-md transition-all flex flex-col justify-between">
                        <div class="flex items-center justify-between gap-1.5">
                            <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider text-slate-500 truncate">Sewa Kosong</p>
                            <span class="w-5 h-5 sm:w-7 sm:h-7 rounded-md sm:rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                <i class="fas fa-door-open text-[9px] sm:text-[11px]"></i>
                            </span>
                        </div>
                        <p class="text-lg sm:text-2xl font-black text-amber-600 mt-1 sm:mt-2 leading-none">{{ number_format($summary['vacant_rentals'], 0, ',', '.') }}</p>
                        <p class="hidden sm:block text-[10px] text-slate-400 font-medium mt-1 leading-tight">Belum ada penyewa</p>
                    </div>

                    <div class="bg-white rounded-xl sm:rounded-2xl p-2.5 sm:p-4 shadow-sm border border-slate-200/80 hover:border-rose-200 hover:shadow-md transition-all flex flex-col justify-between">
                        <div class="flex items-center justify-between gap-1.5">
                            <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider text-slate-500 truncate">Tidak Layak</p>
                            <span class="w-5 h-5 sm:w-7 sm:h-7 rounded-md sm:rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                                <i class="fas fa-house-circle-exclamation text-[9px] sm:text-[11px]"></i>
                            </span>
                        </div>
                        <p class="text-lg sm:text-2xl font-black text-rose-600 mt-1 sm:mt-2 leading-none">{{ number_format($damagedCount ?? 0, 0, ',', '.') }}</p>
                        <p class="hidden sm:block text-[10px] text-slate-400 font-medium mt-1 leading-tight">Unit kondisi rusak</p>
                    </div>
                </div>

                {{-- Filters --}}
                <form method="GET" action="{{ route('houses.index') }}" class="bg-white rounded-xl p-4 shadow-sm border border-slate-200 mb-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                        <div class="sm:col-span-2 lg:col-span-2">
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Cari Blok / No Rumah</label>
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <i class="fas fa-magnifying-glass text-xs"></i>
                                </div>
                                <input type="text" name="search" value="{{ $search }}" placeholder="E4, 01, E4/01, atau nama pemilik"
                                    class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-semibold text-xs text-slate-800">
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Wilayah RT</label>
                            <select name="rt" id="filter_rt" onchange="syncFilterBloks()" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 font-semibold text-xs text-slate-800">
                                <option value="all" {{ ($rtFilter ?? 'all') === 'all' ? 'selected' : '' }}>Semua RT</option>
                                @foreach($masterRts as $mRt)
                                    @php $rtDigits = preg_replace('/\D/', '', $mRt->nama_rt); @endphp
                                    <option value="{{ $rtDigits }}" {{ ($rtFilter ?? 'all') === $rtDigits ? 'selected' : '' }}>{{ $mRt->nama_rt }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Blok</label>
                            <select name="blok" id="filter_blok" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 font-semibold text-xs text-slate-800">
                                <option value="all" {{ ($blokFilter ?? 'all') === 'all' ? 'selected' : '' }}>Semua Blok</option>
                                @foreach($masterRts->flatMap->bloks->pluck('nama_blok')->map(fn($b) => strtoupper(trim(preg_replace('/^Blok\s+/i', '', $b))))->unique()->sort() as $blkCode)
                                    <option value="{{ $blkCode }}" {{ strtoupper($blokFilter ?? 'all') === $blkCode ? 'selected' : '' }}>Blok {{ $blkCode }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Status Rumah</label>
                            <div class="flex gap-2 mt-1">
                                <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 font-semibold text-xs text-slate-800">
                                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
                                    <option value="MILIK_SENDIRI" {{ $status === 'MILIK_SENDIRI' ? 'selected' : '' }}>Milik Sendiri</option>
                                    <option value="DISEWAKAN" {{ $status === 'DISEWAKAN' ? 'selected' : '' }}>Disewakan</option>
                                    <option value="TERISI" {{ $status === 'TERISI' ? 'selected' : '' }}>Sewa Terisi</option>
                                    <option value="KOSONG" {{ $status === 'KOSONG' ? 'selected' : '' }}>Sewa Kosong</option>
                                    <option value="LAYAK_HUNI" {{ $status === 'LAYAK_HUNI' ? 'selected' : '' }}>Layak Huni</option>
                                    <option value="RUSAK" {{ $status === 'RUSAK' ? 'selected' : '' }}>Rusak</option>
                                </select>
                                <button type="submit" class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-bold text-xs transition-all shrink-0">
                                    <i class="fas fa-filter text-[11px]"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                {{-- Table (Desktop) & Cards (Mobile) --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    {{-- Mobile Card List --}}
                    <div class="md:hidden divide-y divide-slate-100">
                        @forelse($houses as $house)
                            @php
                                $activeTenancy = $house->tenancies->firstWhere('status', 'AKTIF');
                                $tenantName = $activeTenancy?->resident?->name ?? $activeTenancy?->tenant_name;
                            @endphp
                            <div class="p-3.5 space-y-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="font-extrabold text-sm text-slate-900">{{ $house->blok }} No. {{ $house->no_rumah }}</p>
                                        <p class="text-[11px] text-slate-500 font-medium">RT {{ $house->rt }} / RW {{ $house->rw }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="font-mono font-bold text-xs text-slate-800">{{ $house->username }}</span>
                                        <div class="flex items-center justify-end gap-1 mt-0.5">
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase {{ $house->is_login_enabled ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                                {{ $house->is_login_enabled ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                            @if($house->is_default_password)
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-amber-100 text-amber-700">Default</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-wrap gap-1.5">
                                    <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase {{ $house->occupancy_type === \App\Models\House::OCCUPANCY_DISEWAKAN ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-800' }}">
                                        {{ $house->occupancy_label }}
                                    </span>
                                    @if($house->occupancy_type === \App\Models\House::OCCUPANCY_DISEWAKAN)
                                        <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase {{ $house->rental_status === \App\Models\House::RENTAL_TERISI ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $house->rental_status_label }}
                                        </span>
                                    @endif
                                    @if($house->is_primary_home)
                                        <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase bg-violet-100 text-violet-700">Rumah Utama</span>
                                    @endif
                                    <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase {{ ($house->condition_status ?? 'LAYAK_HUNI') === 'RUSAK' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                        {{ ($house->condition_status ?? 'LAYAK_HUNI') === 'RUSAK' ? 'Rusak' : 'Layak Huni' }}
                                    </span>
                                </div>

                                @if($house->owner?->name || $tenantName)
                                    <div class="text-[11px] text-slate-600 space-y-0.5 bg-slate-50 rounded-lg px-2.5 py-1.5">
                                        @if($house->owner?->name)
                                            <p><span class="font-bold text-slate-500">Pemilik:</span> {{ $house->owner->name }}</p>
                                        @endif
                                        @if($tenantName)
                                            <p><span class="font-bold text-slate-500">Penyewa:</span> {{ $tenantName }}</p>
                                        @endif
                                    </div>
                                @endif

                                <div class="flex items-center justify-end gap-1.5 pt-1">
                                    <button type="button" onclick="openDetailModal({{ $house->id }})"
                                        class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 border border-indigo-200 flex items-center justify-center transition-colors"
                                        title="Detail & Riwayat">
                                        <i class="fas fa-clock-rotate-left text-[11px]"></i>
                                    </button>
                                    <a href="{{ route('houses.edit', $house) }}"
                                        class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-200 flex items-center justify-center transition-colors"
                                        title="Edit Unit">
                                        <i class="fas fa-pen text-[11px]"></i>
                                    </a>
                                    <form action="{{ route('houses.reset-password', $house) }}" method="POST" class="m-0"
                                        onsubmit="return confirmSwalForm(event, 'Reset Password?', 'Reset password unit {{ $house->username }} ke 12345678?', 'question', 'Ya, Reset', '#d97706');">
                                        @csrf
                                        <button type="submit"
                                            class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 flex items-center justify-center transition-colors"
                                            title="Reset Password">
                                            <i class="fas fa-key text-[11px]"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('houses.toggle-active', $house) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit"
                                            class="w-8 h-8 rounded-lg {{ ($house->is_active ?? true) ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border-emerald-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200 border-slate-300' }} border flex items-center justify-center transition-colors"
                                            title="{{ ($house->is_active ?? true) ? 'Nonaktifkan Unit' : 'Aktifkan Unit' }}">
                                            <i class="fas {{ ($house->is_active ?? true) ? 'fa-toggle-on' : 'fa-toggle-off' }} text-xs"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('houses.destroy', $house) }}" method="POST" class="m-0"
                                        onsubmit="return confirmSwalForm(event, 'Hapus Unit?', 'Hapus unit {{ $house->username }} secara permanen?', 'warning', 'Ya, Hapus', '#e11d48');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 flex items-center justify-center transition-colors"
                                            title="Hapus Unit">
                                            <i class="fas fa-trash text-[11px]"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-xs text-slate-400 font-semibold">
                                Belum ada data rumah yang sesuai filter.
                            </div>
                        @endforelse
                    </div>

                    {{-- Desktop Table --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 border-b border-slate-200">
                                <tr class="text-[10px] font-black uppercase tracking-wider text-slate-500">
                                    <th class="px-4 py-3">Alamat Unit</th>
                                    <th class="px-4 py-3">Login</th>
                                    <th class="px-4 py-3">Status Rumah</th>
                                    <th class="px-4 py-3">Pemilik</th>
                                    <th class="px-4 py-3">Penyewa Aktif</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($houses as $house)
                                    @php
                                        $activeTenancy = $house->tenancies->firstWhere('status', \App\Models\Tenancy::STATUS_AKTIF);
                                        $tenantName = $activeTenancy?->resident?->name;
                                    @endphp
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="px-4 py-3">
                                            <p class="text-xs font-black text-slate-900">{{ $house->blok }} No. {{ $house->no_rumah }}</p>
                                            <p class="text-[10px] text-slate-500 font-medium">RT {{ $house->rt ?? '-' }} / RW {{ $house->rw ?? '09' }}</p>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-1.5">
                                                <span class="font-mono text-xs font-bold text-slate-800">{{ $house->username }}</span>
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase {{ $house->is_login_enabled ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                                    {{ $house->is_login_enabled ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                            </div>
                                            <span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase {{ $house->password_changed ? 'bg-indigo-100 text-indigo-700' : 'bg-amber-100 text-amber-700' }}">
                                                {{ $house->password_status_label }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase {{ $house->occupancy_type === \App\Models\House::OCCUPANCY_DISEWAKAN ? ($house->rental_status === \App\Models\House::RENTAL_TERISI ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700') : 'bg-indigo-100 text-indigo-700' }}">
                                                {{ $house->occupancy_label }}
                                            </span>
                                            @if($house->is_primary_home)
                                                <span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-violet-100 text-violet-700">Rumah Utama</span>
                                            @endif
                                            <span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[9px] font-bold uppercase {{ ($house->condition_status ?? 'LAYAK_HUNI') === 'RUSAK' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                                {{ ($house->condition_status ?? 'LAYAK_HUNI') === 'RUSAK' ? 'Rusak' : 'Layak Huni' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-xs font-semibold text-slate-700">{{ $house->owner?->name ?? '-' }}</td>
                                        <td class="px-4 py-3 text-xs font-semibold text-slate-700">{{ $tenantName ?? '-' }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <button type="button" onclick="openDetailModal({{ $house->id }})"
                                                    class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 border border-indigo-200 flex items-center justify-center transition-colors"
                                                    title="Detail & Riwayat">
                                                    <i class="fas fa-clock-rotate-left text-[11px]"></i>
                                                </button>
                                                <a href="{{ route('houses.edit', $house) }}"
                                                    class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-200 flex items-center justify-center transition-colors"
                                                    title="Edit Unit">
                                                    <i class="fas fa-pen text-[11px]"></i>
                                                </a>
                                                <form action="{{ route('houses.reset-password', $house) }}" method="POST" class="m-0"
                                                    onsubmit="return confirmSwalForm(event, 'Reset Password?', 'Reset password unit {{ $house->username }} ke 12345678?', 'question', 'Ya, Reset', '#d97706');">
                                                    @csrf
                                                    <button type="submit"
                                                        class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 flex items-center justify-center transition-colors"
                                                        title="Reset Password">
                                                        <i class="fas fa-key text-[11px]"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('houses.toggle-active', $house) }}" method="POST" class="m-0">
                                                    @csrf
                                                    <button type="submit"
                                                        class="w-8 h-8 rounded-lg {{ ($house->is_active ?? true) ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border-emerald-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200 border-slate-300' }} border flex items-center justify-center transition-colors"
                                                        title="{{ ($house->is_active ?? true) ? 'Nonaktifkan Unit' : 'Aktifkan Unit' }}">
                                                        <i class="fas {{ ($house->is_active ?? true) ? 'fa-toggle-on' : 'fa-toggle-off' }} text-xs"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('houses.destroy', $house) }}" method="POST" class="m-0"
                                                    onsubmit="return confirmSwalForm(event, 'Hapus Unit?', 'Hapus unit {{ $house->username }} secara permanen?', 'warning', 'Ya, Hapus', '#e11d48');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 flex items-center justify-center transition-colors"
                                                        title="Hapus Unit">
                                                        <i class="fas fa-trash text-[11px]"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-10 text-center">
                                            <i class="fas fa-house-circle-xmark text-2xl text-slate-300"></i>
                                            <p class="text-xs font-bold text-slate-500 mt-2">Belum ada unit rumah pada filter ini.</p>
                                            <p class="text-[11px] text-slate-400">Tambahkan unit baru atau gunakan Generate Blok Massal.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($houses->hasPages())
                        <div class="px-4 py-3 border-t border-slate-100">
                            {{ $houses->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</div>

{{-- Modal: Detail & Riwayat --}}
<div id="detail-modal" class="fixed inset-0 z-[1100] hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[88vh] overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 id="detail-title" class="text-sm font-black text-slate-900 uppercase tracking-wider">Detail Unit</h3>
                <p id="detail-subtitle" class="text-[11px] text-slate-500 font-medium">-</p>
            </div>
            <button type="button" onclick="closeDetailModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                <i class="fas fa-xmark text-xs"></i>
            </button>
        </div>
        <div id="detail-body" class="p-5 overflow-y-auto space-y-5 text-xs">
            <p class="text-center text-slate-400 font-semibold">Memuat data...</p>
        </div>
    </div>
</div>

{{-- Modal: Generate Blok Massal --}}
<div id="generate-modal" class="fixed inset-0 z-[1100] hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
        <form action="{{ route('houses.generate-block') }}" method="POST">
            @csrf
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider">Generate Blok Massal</h3>
                    <p class="text-[11px] text-slate-500 font-medium">Buat unit sekaligus mengikuti master RT &amp; Blok</p>
                </div>
                <button type="button" onclick="closeGenerateModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                    <i class="fas fa-xmark text-xs"></i>
                </button>
            </div>

            <div class="p-5 space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Wilayah RT</label>
                        <select name="rt" id="gen_rt" onchange="syncGenerateBloks()" required
                            class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-semibold text-xs text-slate-800 outline-none focus:border-indigo-600">
                            @foreach($masterRts as $mRt)
                                @php $rtDigits = preg_replace('/\D/', '', $mRt->nama_rt); @endphp
                                <option value="{{ $rtDigits }}" {{ $officerRt === $rtDigits ? 'selected' : '' }}>{{ $mRt->nama_rt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Wilayah RW</label>
                        <select name="rw" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-semibold text-xs text-slate-800 outline-none focus:border-indigo-600">
                            @forelse($masterRws as $mRw)
                                <option value="{{ preg_replace('/\D/', '', $mRw->nama_rw) }}">{{ $mRw->nama_rw }}</option>
                            @empty
                                <option value="09">RW 09</option>
                            @endforelse
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Blok</label>
                    <select name="blok" id="gen_blok" required
                        class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-semibold text-xs text-slate-800 outline-none focus:border-indigo-600">
                        <option value="">Pilih Blok</option>
                    </select>
                </div>

                <p class="text-[10px] text-slate-500 font-medium leading-relaxed bg-slate-50 border border-slate-200 rounded-lg p-2.5">
                    Unit akan dibuat otomatis mengikuti seluruh <strong>Daftar No. Rumah</strong> pada Master Blok yang dipilih.
                    Setiap unit mendapat username <span class="font-mono font-bold">BLOK/NOMOR</span> dan password default
                    <span class="font-mono font-bold">12345678</span>. Unit yang sudah terdaftar otomatis dilewati.
                </p>
            </div>

            <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="closeGenerateModal()" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-lg font-bold text-xs">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-bold text-xs uppercase tracking-wider">Generate</button>
            </div>
        </form>
    </div>
</div>

<script>
    const masterRtsData = @json($masterRts);

    function openGenerateModal() {
        document.getElementById('generate-modal').classList.remove('hidden');
        document.getElementById('generate-modal').classList.add('flex');
        syncGenerateBloks();
    }

    function closeGenerateModal() {
        document.getElementById('generate-modal').classList.add('hidden');
        document.getElementById('generate-modal').classList.remove('flex');
    }

    function syncGenerateBloks() {
        const rtSelect = document.getElementById('gen_rt');
        const blokSelect = document.getElementById('gen_blok');
        if (!rtSelect || !blokSelect) return;

        const selectedRt = (rtSelect.value || '').replace(/\D/g, '');
        const rtObj = masterRtsData.find(item => (item.nama_rt || '').replace(/\D/g, '') === selectedRt);

        blokSelect.innerHTML = '<option value="">Pilih Blok</option>';
        (rtObj && rtObj.bloks ? rtObj.bloks : []).forEach(b => {
            const code = (b.nama_blok || '').replace(/^Blok\s+/i, '').trim();
            if (!code) return;
            const opt = document.createElement('option');
            opt.value = code;
            opt.textContent = code;
            blokSelect.appendChild(opt);
        });
    }

    function formatRupiah(value) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(value || 0));
    }

    async function openDetailModal(houseId) {
        const modal = document.getElementById('detail-modal');
        const body = document.getElementById('detail-body');
        document.getElementById('detail-title').textContent = 'Detail Unit';
        document.getElementById('detail-subtitle').textContent = '-';
        body.innerHTML = '<p class="text-center text-slate-400 font-semibold">Memuat data...</p>';
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        try {
            const response = await fetch(`{{ url('/master-rumah') }}/${houseId}`, {
                headers: { 'Accept': 'application/json' },
            });
            const data = await response.json();
            const house = data.house;

            document.getElementById('detail-title').textContent = `${house.address}`;
            document.getElementById('detail-subtitle').textContent =
                `${house.occupancy} · ${house.category} · Login ${house.username} (${house.login_enabled ? 'Aktif' : 'Nonaktif'})`;

            const info = `
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                        <p class="text-[9px] font-black uppercase tracking-wider text-slate-500">Pemilik</p>
                        <p class="text-xs font-bold text-slate-800 mt-0.5">${house.owner}</p>
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                        <p class="text-[9px] font-black uppercase tracking-wider text-slate-500">Penyewa Aktif</p>
                        <p class="text-xs font-bold text-slate-800 mt-0.5">${house.tenant}</p>
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                        <p class="text-[9px] font-black uppercase tracking-wider text-slate-500">Password</p>
                        <p class="text-xs font-bold text-slate-800 mt-0.5">${house.password_status}</p>
                    </div>
                </div>`;

            const tenancyRows = (data.tenancies && data.tenancies.length)
                ? data.tenancies.map(t => `
                    <tr class="border-b border-slate-100 last:border-0">
                        <td class="py-2 pr-3 font-semibold text-slate-800">${t.resident}</td>
                        <td class="py-2 pr-3 font-mono text-[10px] text-slate-500">${t.nik}</td>
                        <td class="py-2 pr-3 text-slate-600">${t.period}</td>
                        <td class="py-2">
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase ${t.status === 'AKTIF' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600'}">${t.status}</span>
                        </td>
                    </tr>`).join('')
                : '<tr><td colspan="4" class="py-4 text-center text-slate-400 font-semibold">Belum ada riwayat huni.</td></tr>';

            const duesBlocks = (data.dues && data.dues.length)
                ? data.dues.map(year => `
                    <div class="border border-slate-200 rounded-lg overflow-hidden">
                        <div class="px-3 py-2 bg-slate-50 flex items-center justify-between">
                            <span class="text-[11px] font-black text-slate-800">${year.year}</span>
                            <span class="text-[10px] font-bold ${year.unpaid > 0 ? 'text-rose-600' : 'text-emerald-600'}">
                                ${year.unpaid > 0 ? 'Tunggakan ' + formatRupiah(year.unpaid) : 'Lunas semua'}
                            </span>
                        </div>
                        <table class="w-full text-left">
                            <tbody>
                                ${year.rows.map(row => `
                                    <tr class="border-t border-slate-100">
                                        <td class="px-3 py-1.5 text-[11px] font-semibold text-slate-700">${row.period}</td>
                                        <td class="px-3 py-1.5 text-[11px] text-slate-600">${row.iuran}</td>
                                        <td class="px-3 py-1.5 text-[11px] text-slate-600">${row.payer}</td>
                                        <td class="px-3 py-1.5 text-[11px] font-bold text-slate-800 text-right">${formatRupiah(row.amount)}</td>
                                        <td class="px-3 py-1.5 text-right">
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase ${row.status === 'LUNAS' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'}">${row.status === 'LUNAS' ? 'Lunas' : 'Belum'}</span>
                                        </td>
                                    </tr>`).join('')}
                            </tbody>
                        </table>
                    </div>`).join('')
                : '<p class="text-slate-400 font-semibold text-center py-3">Belum ada tagihan tercatat.</p>';

            body.innerHTML = `
                ${info}
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-wider text-slate-500 mb-2">Riwayat Hunian (Kronologis)</h4>
                    <div class="border border-slate-200 rounded-lg overflow-hidden">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50">
                                <tr class="text-[9px] font-black uppercase tracking-wider text-slate-500">
                                    <th class="px-3 py-2">Penghuni</th>
                                    <th class="px-3 py-2">NIK</th>
                                    <th class="px-3 py-2">Periode</th>
                                    <th class="px-3 py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody class="px-3">${tenancyRows}</tbody>
                        </table>
                    </div>
                </div>
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-wider text-slate-500 mb-2">Riwayat Tagihan Rumah</h4>
                    <div class="space-y-2">${duesBlocks}</div>
                </div>`;
        } catch (error) {
            body.innerHTML = '<p class="text-center text-rose-500 font-semibold">Gagal memuat detail unit.</p>';
        }
    }

    function closeDetailModal() {
        const modal = document.getElementById('detail-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', syncGenerateBloks);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeDetailModal();
            closeGenerateModal();
        }
    });
</script>
<script>
    const filterMasterRts = @json($masterRts);
    const initialFilterBlok = @json(strtoupper($blokFilter ?? 'all'));

    function syncFilterBloks() {
        const rtSelect = document.getElementById('filter_rt');
        const blokSelect = document.getElementById('filter_blok');
        if (!rtSelect || !blokSelect) return;

        const selectedRt = (rtSelect.value || 'all').replace(/\D/g, '');
        const currentVal = blokSelect.dataset.initialized ? (blokSelect.value || 'all') : initialFilterBlok;
        blokSelect.dataset.initialized = '1';

        let bloks = [];
        if (rtSelect.value === 'all' || !selectedRt) {
            bloks = filterMasterRts.flatMap(r => r.bloks || []);
        } else {
            const rtObj = filterMasterRts.find(r => (r.nama_rt || '').replace(/\D/g, '') === selectedRt);
            bloks = rtObj && rtObj.bloks ? rtObj.bloks : [];
        }

        const codes = [...new Set(bloks.map(b => (b.nama_blok || '').replace(/^Blok\s+/i, '').trim().toUpperCase()).filter(Boolean))].sort();

        blokSelect.innerHTML = '<option value="all">Semua Blok</option>';
        codes.forEach(code => {
            const opt = document.createElement('option');
            opt.value = code;
            opt.textContent = `Blok ${code}`;
            if (currentVal.toUpperCase() === code) {
                opt.selected = true;
            }
            blokSelect.appendChild(opt);
        });
    }

    document.addEventListener('DOMContentLoaded', syncFilterBloks);

    function confirmSwalForm(e, title, text, icon, confirmText, confirmColor) {
        e.preventDefault();
        const form = e.target;
        Swal.fire({
            title: title,
            text: text,
            icon: icon || 'warning',
            showCancelButton: true,
            confirmButtonColor: confirmColor || '#4f46e5',
            cancelButtonColor: '#64748b',
            confirmButtonText: confirmText || 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }
</script>
@include('layouts.auto-reload')
</body>
</html>
