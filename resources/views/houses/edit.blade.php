<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Unit Rumah - {{ $house->username }}</title>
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
            <div class="w-full pb-24 sm:pb-10">

                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 rounded-xl p-5 text-white shadow-md mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('houses.index') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center text-white transition-all border border-white/20">
                            <i class="fas fa-arrow-left text-xs"></i>
                        </a>
                        <div>
                            <h1 class="text-lg font-bold text-white uppercase tracking-tight">Edit Unit {{ $house->blok }} No. {{ $house->no_rumah }}</h1>
                            <p class="text-xs text-indigo-100 font-medium">Login <span class="font-mono font-bold">{{ $house->username }}</span> &middot; {{ $house->occupancy_label }}</p>
                        </div>
                    </div>
                    <button type="submit" form="form-edit-house" class="w-full sm:w-auto justify-center px-5 py-2.5 sm:py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-lg font-bold text-xs uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
                        <i class="fas fa-save text-xs"></i> Simpan Perubahan
                    </button>
                </div>

                @if($errors->any())
                    <div class="mb-4 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    {{-- Kolom Kiri: Form Edit Unit --}}
                    <div class="lg:col-span-2 space-y-4">
                        <form id="form-edit-house" action="{{ route('houses.update', $house) }}" method="POST" class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                            @csrf
                            @method('PUT')

                            <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                                <i class="fas fa-pen-to-square text-indigo-600 text-sm"></i>
                                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Atribut Unit</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Status Kepemilikan</label>
                                    <select name="occupancy_type" id="edit_occupancy_type" onchange="syncEditOccupancy()" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                        <option value="MILIK_SENDIRI" {{ old('occupancy_type', $house->occupancy_type) === 'MILIK_SENDIRI' ? 'selected' : '' }}>Milik Sendiri</option>
                                        <option value="DISEWAKAN" {{ old('occupancy_type', $house->occupancy_type) === 'DISEWAKAN' ? 'selected' : '' }}>Disewakan</option>
                                    </select>
                                </div>

                                <div id="edit_rental_status_wrap">
                                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Status Sewa</label>
                                    <select name="rental_status" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                        <option value="TERISI" {{ old('rental_status', $house->rental_status) === 'TERISI' ? 'selected' : '' }}>Terisi</option>
                                        <option value="KOSONG" {{ old('rental_status', $house->rental_status) === 'KOSONG' ? 'selected' : '' }}>Kosong</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Kondisi Rumah</label>
                                    <select name="condition_status" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                        <option value="LAYAK_HUNI" {{ old('condition_status', $house->condition_status ?? 'LAYAK_HUNI') === 'LAYAK_HUNI' ? 'selected' : '' }}>Layak Huni</option>
                                        <option value="RUSAK" {{ old('condition_status', $house->condition_status ?? 'LAYAK_HUNI') === 'RUSAK' ? 'selected' : '' }}>Rusak</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Tanggal Mulai Dihuni</label>
                                    <input type="date" name="occupied_since" value="{{ old('occupied_since', $house->occupied_since?->toDateString()) }}"
                                        class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Pemilik Unit</label>
                                    <select name="owner_id" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                        <option value="">-- Belum ditentukan --</option>
                                        @foreach($residents as $resident)
                                            <option value="{{ $resident->id }}" {{ (string) old('owner_id', $house->owner_id) === (string) $resident->id ? 'selected' : '' }}>
                                                {{ $resident->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <label class="flex items-start gap-2.5 bg-violet-50 border border-violet-200 rounded-lg p-3 cursor-pointer">
                                    <input type="checkbox" name="is_primary_home" value="1" {{ old('is_primary_home', $house->is_primary_home) ? 'checked' : '' }}
                                        class="mt-0.5 w-4 h-4 rounded border-violet-300 text-violet-600 focus:ring-violet-500">
                                    <span>
                                        <span class="block text-[11px] font-black text-violet-900 uppercase tracking-wider">Rumah Utama</span>
                                        <span class="block text-[10px] text-violet-700 font-medium leading-snug">Akun login pemantauan pemilik.</span>
                                    </span>
                                </label>

                                <label class="flex items-start gap-2.5 bg-emerald-50 border border-emerald-200 rounded-lg p-3 cursor-pointer">
                                    <input type="checkbox" name="is_login_enabled" value="1" {{ old('is_login_enabled', $house->is_login_enabled) ? 'checked' : '' }}
                                        class="mt-0.5 w-4 h-4 rounded border-emerald-300 text-emerald-600 focus:ring-emerald-500">
                                    <span>
                                        <span class="block text-[11px] font-black text-emerald-900 uppercase tracking-wider">Login Hunian Aktif</span>
                                        <span class="block text-[10px] text-emerald-700 font-medium leading-snug">Warga dapat masuk memakai username unit.</span>
                                    </span>
                                </label>
                            </div>
                        </form>

                        {{-- Tetapkan Penyewa / Penyewa Aktif --}}
                        @php
                            $activeTenancy = $house->tenancies()->where('status', 'AKTIF')->with('resident')->first();
                        @endphp
                        <div id="edit_tenant_section">
                            @if($activeTenancy)
                                <div class="bg-white rounded-xl p-5 shadow-sm border border-emerald-200">
                                    <div class="flex items-center justify-between gap-2 pb-3 mb-4 border-b border-slate-100">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-user-check text-emerald-600 text-sm"></i>
                                            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Penyewa Aktif Saat Ini</h3>
                                        </div>
                                        <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase bg-emerald-100 text-emerald-700">Aktif</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-emerald-50/60 border border-emerald-100 rounded-lg p-3.5">
                                        <div>
                                            <p class="text-xs font-black text-slate-900">{{ $activeTenancy->resident?->name ?? $activeTenancy->tenant_name ?? '-' }}</p>
                                            <p class="text-[11px] text-slate-500 font-medium mt-0.5">
                                                Mulai menetap: {{ $activeTenancy->start_date ? \Carbon\Carbon::parse($activeTenancy->start_date)->format('d/m/Y') : '-' }}
                                            </p>
                                        </div>
                                        <form action="{{ route('houses.end-tenancy', $house) }}" method="POST" class="m-0"
                                            onsubmit="return confirmEndTenancySwal(event);">
                                            @csrf
                                            <input type="hidden" name="end_date" value="{{ now()->toDateString() }}">
                                            <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-1.5">
                                                <i class="fas fa-right-from-bracket text-[11px]"></i> Akhiri Sewa (Pindah)
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <form action="{{ route('houses.assign-tenant', $house) }}" method="POST" class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                            @csrf
                            <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                                <i class="fas fa-user-plus text-emerald-600 text-sm"></i>
                                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Tetapkan Penyewa</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="sm:col-span-2">
                                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Warga Penyewa</label>
                                    <select name="resident_id" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                        <option value="">Pilih warga</option>
                                        @foreach($residents as $resident)
                                            <option value="{{ $resident->id }}">{{ $resident->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Tanggal Mulai Menetap <span class="text-rose-500">*</span></label>
                                    <input type="date" name="start_date" required value="{{ old('start_date', now()->toDateString()) }}"
                                        class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                </div>
                            </div>

                            <div class="mt-3 flex items-start gap-2 text-[10px] text-emerald-900 bg-emerald-50 border border-emerald-200 rounded-lg p-2.5">
                                <i class="fas fa-circle-info mt-0.5"></i>
                                <span>Menyimpan penyewa otomatis mengubah status menjadi <strong>TERISI</strong>, mengaktifkan login unit, dan mereset password ke <strong>12345678</strong>.</span>
                            </div>

                            <div class="mt-3 flex justify-end">
                                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-xs uppercase tracking-wider transition-all flex items-center gap-2">
                                    <i class="fas fa-check text-xs"></i> Simpan Penyewa
                                </button>
                            </div>
                        </form>
                            @endif
                        </div>

                        {{-- Akhiri Sewa --}}
                    </div>

                    {{-- Kolom Kanan: Info & Riwayat --}}
                    <div class="space-y-4">
                        <div class="bg-slate-900 rounded-xl p-5 text-white shadow-md">
                            <p class="text-[9px] font-black uppercase tracking-widest text-indigo-400">Akun Login Hunian</p>
                            <p class="font-mono text-lg font-black mt-1">{{ $house->username }}</p>
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase {{ $house->is_login_enabled ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' : 'bg-slate-700 text-slate-300' }}">
                                    {{ $house->is_login_enabled ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase {{ $house->password_changed ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-400/30' : 'bg-amber-500/20 text-amber-300 border border-amber-400/30' }}">
                                    {{ $house->password_status_label }}
                                </span>
                            </div>

                            <form action="{{ route('houses.reset-password', $house) }}" method="POST" class="mt-4"
                                onsubmit="return confirm('Reset password unit {{ $house->username }} ke 12345678?');">
                                @csrf
                                <button type="submit" class="w-full px-3 py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-lg font-bold text-[11px] uppercase tracking-wider transition-all flex items-center justify-center gap-2">
                                    <i class="fas fa-key text-[10px]"></i> Reset Password
                                </button>
                            </form>
                        </div>

                        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                            <h3 class="text-[10px] font-black uppercase tracking-wider text-slate-500 mb-3">Riwayat Hunian</h3>
                            <div class="space-y-2">
                                @forelse($house->tenancies->sortBy('start_date') as $tenancy)
                                    <div class="border border-slate-200 rounded-lg p-3">
                                        <div class="flex items-start sm:items-center justify-between gap-2">
                                            <p class="text-[11px] font-bold text-slate-800 min-w-0 flex-1 leading-snug break-words">{{ $tenancy->resident?->name ?? '-' }}</p>
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                @if($tenancy->resident_id)
                                                    <a href="{{ route('warga.show', $tenancy->resident_id) }}"
                                                       class="px-2 py-0.5 rounded bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-[9px] font-black uppercase transition-colors">
                                                        Lihat
                                                    </a>
                                                @endif
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase {{ $tenancy->status === 'AKTIF' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">{{ $tenancy->status }}</span>
                                            </div>
                                        </div>
                                        <p class="text-[10px] text-slate-500 font-medium mt-1">{{ $tenancy->period_label }}</p>
                                    </div>
                                @empty
                                    <p class="text-[11px] text-slate-400 font-semibold text-center py-2">Belum ada riwayat huni.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<script>
    function syncEditOccupancy() {
        const select = document.getElementById('edit_occupancy_type');
        const rentalWrap = document.getElementById('edit_rental_status_wrap');
        const tenantSection = document.getElementById('edit_tenant_section');
        if (!select) return;

        const isRented = select.value === 'DISEWAKAN';
        if (rentalWrap) rentalWrap.classList.toggle('hidden', !isRented);
        if (tenantSection) tenantSection.classList.toggle('hidden', !isRented);
    }

    function confirmEndTenancySwal(e) {
        e.preventDefault();
        const form = e.target;
        const dateInput = form.querySelector('input[name="end_date"]');
        const today = new Date().toISOString().split('T')[0];

        Swal.fire({
            title: 'Akhiri Masa Sewa?',
            text: 'Pilih tanggal warga pindah / berakhirnya masa sewa:',
            icon: 'warning',
            input: 'date',
            inputValue: dateInput ? (dateInput.value || today) : today,
            inputAttributes: { required: 'required' },
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Akhiri Sewa',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            preConfirm: (val) => {
                if (!val) {
                    Swal.showValidationMessage('Tanggal wajib dipilih');
                    return false;
                }
                return val;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                if (dateInput) dateInput.value = result.value;
                form.submit();
            }
        });
        return false;
    }

    document.addEventListener('DOMContentLoaded', syncEditOccupancy);
</script>
@include('layouts.auto-reload')
</body>
</html>
