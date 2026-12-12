<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Pengurus RT - Sistem RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>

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

            <!-- Main Content Area -->
            <main class="content-area px-2.5 py-2.5 sm:p-5 w-full">
                <div class="w-full pb-20 sm:pb-12">
                    
                    <!-- Harmonized Header Banner -->
                    <div class="bg-gradient-to-br from-[#0c2368] via-[#13389a] to-[#1d54d8] rounded-2xl p-3.5 sm:p-6 text-white shadow-lg mb-4 sm:mb-6 flex flex-col md:flex-row md:items-center justify-between gap-3 sm:gap-6 relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="flex items-center gap-2 mb-1 sm:mb-2">
                                <span class="px-2 py-0.5 bg-white/15 text-white rounded-md text-[9px] font-bold uppercase tracking-wider border border-white/20 backdrop-blur-md">
                                    ORGANISASI RW 09 &bull; SEMUA UNIT RT
                                </span>
                            </div>
                            <h1 class="text-base sm:text-2xl font-bold text-white uppercase tracking-tight leading-snug">
                                Struktur Eksekutif Pengurus RT
                            </h1>
                            <p class="hidden sm:block text-xs text-blue-100/90 font-normal mt-1">Daftar pejabat eksekutif & pengelola lingkungan Rukun Tetangga</p>
                        </div>

                        <div class="grid grid-cols-2 sm:flex items-center gap-2 relative z-10">
                            <form action="{{ route('pengurus.sync-roles') }}" method="POST" class="contents sm:inline">
                                @csrf
                                <button type="submit" class="px-3 py-2 sm:px-4 sm:py-2.5 bg-white/15 hover:bg-white/25 text-white rounded-xl font-bold text-[11px] sm:text-xs backdrop-blur-md transition-all border border-white/20 shadow-sm active:scale-95 flex items-center justify-center gap-1.5" title="Sinkronkan role akun user dengan status pengurus aktif saat ini">
                                    <i class="fas fa-sync-alt"></i> Sinkronkan
                                </button>
                            </form>
                            <a href="{{ route('bagan-pengurus') }}" class="px-3 py-2 sm:px-4 sm:py-2.5 bg-white/15 hover:bg-white/25 text-white rounded-xl font-bold text-[11px] sm:text-xs backdrop-blur-md transition-all border border-white/20 shadow-sm active:scale-95 text-center flex items-center justify-center gap-1.5">
                                <i class="fas fa-sitemap"></i> Bagan
                            </a>
                            <a href="{{ url('/pengurus?tab=riwayat') }}" class="px-3 py-2 sm:px-4 sm:py-2.5 {{ $showRiwayat ? 'bg-amber-400 text-slate-900 border-amber-300' : 'bg-white/15 hover:bg-white/25 text-white border-white/20' }} rounded-xl font-bold text-[11px] sm:text-xs backdrop-blur-md transition-all border shadow-sm active:scale-95 text-center flex items-center justify-center gap-1.5" title="Arsip mantan pengurus (OFF / Demisioner)">
                                <i class="fas fa-clock-rotate-left"></i> Riwayat ({{ $totalRiwayat }})
                            </a>
                            <a href="{{ url('/pengurus/create') }}" class="col-span-2 sm:col-span-1 px-4 py-2 sm:px-5 sm:py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl font-bold text-[11px] sm:text-xs shadow-md transition-all active:scale-95 border border-slate-700 text-center flex items-center justify-center gap-1.5">
                                <i class="fas fa-plus"></i> Tambah Pengurus
                            </a>
                        </div>

                        <!-- Ambient Glow -->
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                    </div>


                    @if($showRiwayat)
                    <!-- RIWAYAT PENGURUS (ARSIP OFF / DEMISIONER) -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-3 flex-wrap">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-sm">
                                    <i class="fas fa-clock-rotate-left"></i>
                                </div>
                                <div>
                                    <h2 class="text-xs font-black text-slate-800 uppercase tracking-wider">Riwayat Pengurus (OFF / Demisioner)</h2>
                                    <p class="text-[10px] text-slate-500 font-medium">Arsip mantan pengurus seluruh unit RT &mdash; slot jabatan otomatis dibuka kembali</p>
                                </div>
                            </div>
                            <a href="{{ url('/pengurus') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold text-[11px] flex items-center gap-1.5">
                                <i class="fas fa-arrow-left"></i> Kembali ke Pengurus Aktif
                            </a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-[9.5px] font-black uppercase tracking-wider text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3">Nama / NIK</th>
                                        <th class="px-4 py-3">Jabatan</th>
                                        <th class="px-4 py-3">Wilayah</th>
                                        <th class="px-4 py-3">Masa Bakti</th>
                                        <th class="px-4 py-3">No. SK</th>
                                        <th class="px-4 py-3">Berhenti</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                @include('pengurus.partials.riwayat-rows', ['riwayatPenguruses' => $riwayatPenguruses])
                            </table>
                        </div>
                    </div>
                    @else

                    <!-- Filter & Stats Bar -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 mb-6 items-center">
                        
                        <!-- Search Box -->
                        <div class="lg:col-span-4">
                            <div class="relative group">
                                <div class="relative flex items-center">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                        <i class="fas fa-search text-slate-400 group-focus-within:text-indigo-600 transition-colors text-xs"></i>
                                    </div>
                                    <input type="text" id="search-pengurus-input" onkeyup="filterPengurusList()" placeholder="Cari nama, NIK, atau jabatan pengurus..." 
                                        class="w-full h-10 pl-9 pr-3 bg-white border border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-0 outline-none font-bold text-xs text-slate-700 placeholder:text-slate-400 transition-all">
                                </div>
                            </div>
                        </div>

                        <!-- Segmented Filter -->
                        <div class="lg:col-span-8">
                            <div class="flex h-10 p-1 bg-white rounded-xl shadow-sm border border-slate-200 items-center overflow-x-auto gap-1 no-scrollbar">
                                <button type="button" onclick="filterPengurusPosition('all', this)" class="btn-pengurus-filter flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-indigo-600 text-white shadow-sm whitespace-nowrap transition-all shrink-0">
                                    <span>SEMUA PENGURUS ({{ $totalPengurus }})</span>
                                </button>
                                @if(isset($roles))
                                    @foreach($roles as $r)
                                        <button type="button" onclick="filterPengurusPosition('{{ strtolower($r->role) }}', this)" class="btn-pengurus-filter flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-slate-500 hover:bg-slate-100 transition-all whitespace-nowrap shrink-0">
                                            <span>{{ strtoupper($r->display_name ?? $r->role) }} ({{ $countByPosition[strtolower($r->role)] ?? 0 }})</span>
                                        </button>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                    </div>

                    <!-- ULTRA-MODERN SMART RT OFFICER CARDS GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 items-start" id="pengurus-cards-container">

                        @forelse($penguruses as $pengurus)
                            <div class="pengurus-card group relative bg-white rounded-2xl border border-slate-200 shadow-md hover:shadow-xl hover:border-indigo-400/40 transition-all duration-300 flex flex-col overflow-hidden hover:-translate-y-1"
                                 data-position="{{ strtolower($pengurus->position ?? '') }}"
                                 data-core="{{ \App\Models\Pengurus::corePositionKey($pengurus->position) ?? '' }}"
                                 data-search="{{ strtolower(($pengurus->warga?->name ?? '') . ' ' . ($pengurus->position ?? '') . ' ' . ($pengurus->rt ?? '') . ' ' . ($pengurus->sk_number ?? '')) }}">
                                
                                <!-- Card Header (Gradient Indigo / Slate Aligned) -->
                                <div class="p-5 bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-800 text-white relative">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                            <span class="px-2 py-0.5 rounded bg-white/20 text-white text-[8.5px] font-black uppercase tracking-widest backdrop-blur-md border border-white/20">
                                                {{ strtoupper($pengurus->position) }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded bg-indigo-200 text-indigo-950 text-[8.5px] font-black uppercase tracking-wider shadow-sm">
                                                {{ $pengurus->rt_label }}
                                            </span>
                                        </div>
                                        
                                        <!-- Action Icons -->
                                        <div class="flex items-center gap-1">
                                            <a href="{{ route('pengurus.edit', $pengurus->id) }}" title="Edit Pengurus" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/30 text-white flex items-center justify-center text-xs transition-colors backdrop-blur-md">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <form action="{{ route('pengurus.destroy', $pengurus->id) }}" method="POST" id="form-delete-pengurus-{{ $pengurus->id }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDeletePengurus({{ $pengurus->id }}, '{{ addslashes($pengurus->warga?->name ?? 'Pengurus') }}')" title="Hapus Pengurus" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/30 text-white flex items-center justify-center text-xs transition-colors backdrop-blur-md">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3.5">
                                        <div class="relative flex-shrink-0">
                                            <div class="w-16 h-16 rounded-2xl p-[2px] bg-gradient-to-tr from-indigo-300 via-white to-purple-300 shadow-md overflow-hidden">
                                                @if($pengurus->warga?->photo)
                                                    <img src="{{ asset('storage/' . $pengurus->warga->photo) }}" alt="{{ $pengurus->warga->name }}" class="w-full h-full object-cover rounded-[14px]">
                                                @else
                                                    <div class="w-full h-full bg-indigo-100 text-indigo-800 flex items-center justify-center font-bold text-xl uppercase rounded-[14px]">
                                                        {{ substr($pengurus->warga?->name ?? 'P', 0, 2) }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <span class="text-[9px] font-bold text-indigo-200 uppercase tracking-widest block">PENGURUS {{ strtoupper($pengurus->rt_label) }}</span>
                                            <h3 class="text-base font-bold text-white uppercase tracking-tight leading-tight truncate">{{ $pengurus->warga?->name ?? 'Nama Pengurus' }}</h3>
                                            <p class="text-[9.5px] font-mono text-indigo-100/90 font-medium">NIK: {{ $pengurus->warga?->nik ?? '-' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Body Content -->
                                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                    <div class="flex items-center justify-between">
                                        <span class="px-2.5 py-1 {{ $pengurus->status == 'Aktif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-50 text-slate-700 border border-slate-200' }} rounded-lg text-[9px] font-black uppercase tracking-wider inline-flex items-center gap-1.5 shadow-sm">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $pengurus->status == 'Aktif' ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }}"></span>
                                            STATUS {{ strtoupper($pengurus->status) }}
                                        </span>
                                        <span class="text-[9.5px] font-mono font-bold text-slate-400 uppercase">MASA BAKTI: {{ $pengurus->period_start }} - {{ $pengurus->period_end }}</span>
                                    </div>

                                    <div class="space-y-2 text-xs">
                                        <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-100 flex items-center justify-between">
                                            <div class="flex items-center gap-2 text-slate-700 font-semibold truncate">
                                                <i class="fab fa-whatsapp text-emerald-600 text-sm"></i>
                                                <span>{{ $pengurus->warga?->formatted_phone ?: ($pengurus->warga?->phone ?? 'Belum Diisi') }}</span>
                                            </div>
                                            @if($pengurus->warga?->phone)
                                                <a href="https://wa.me/{{ $pengurus->warga->wa_number }}" target="_blank" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[9px] font-black uppercase transition-colors shadow-sm">
                                                    CHAT WA
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                                        <span class="text-[9px] font-bold text-slate-400">NO. SK: <span class="font-mono font-bold text-slate-700">{{ $pengurus->sk_number ?? 'SK-RT/2026/01' }}</span></span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full bg-white rounded-2xl p-8 border border-slate-200 text-center">
                                <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto text-2xl mb-3">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <h3 class="text-base font-bold text-slate-800">Belum Ada Pengurus RT Terdaftar</h3>
                                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Klik tombol di bawah untuk menambahkan pengurus RT baru dari data warga.</p>
                                <a href="{{ route('pengurus.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs uppercase shadow-sm">
                                    Tambah Pengurus RT
                                </a>
                            </div>
                        @endforelse

                    </div>
                    @endif
                </div>
            </main>
        </div>
    </div>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDeletePengurus(id, name) {
            Swal.fire({
                title: 'Konfirmasi Hapus Pengurus',
                text: `Apakah Anda yakin ingin menghapus data pengurus "${name}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl shadow-xl'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-delete-pengurus-' + id).submit();
                }
            });
        }

        function confirmRestorePengurus(id) {
            const form = document.getElementById('form-restore-pengurus-' + id);
            const name = form?.dataset.name || 'Pengurus';
            Swal.fire({
                title: 'Aktifkan Kembali Pengurus',
                html: `Aktifkan kembali <b>${name}</b> sebagai pengurus aktif? Pastikan slot jabatan &amp; wilayah RT-nya masih kosong.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-rotate-left"></i> Ya, Aktifkan',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        }

        let currentPengurusPosition = 'all';

        // Samakan dengan aturan backend: jabatan inti dibandingkan lewat kunci,
        // supaya "Wakil Ketua RT" tidak ikut tampil pada filter "Ketua RT".
        function corePositionKey(val) {
            const s = (val || '').toLowerCase().trim();
            if (!s) return '';
            if (s.includes('ketua') && !s.includes('wakil') && !s.includes('rw')) return 'ketua rt';
            if (s.includes('sekretaris')) return 'sekretaris';
            if (s.includes('bendahara')) return 'bendahara';
            return '';
        }

        function filterPengurusPosition(pos, btnEl) {
            currentPengurusPosition = pos.toLowerCase();
            document.querySelectorAll('.btn-pengurus-filter').forEach(b => {
                b.className = 'btn-pengurus-filter flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-slate-500 hover:bg-slate-100 transition-all whitespace-nowrap';
            });
            btnEl.className = 'btn-pengurus-filter flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-indigo-600 text-white shadow-sm whitespace-nowrap transition-all';
            filterPengurusList();
        }

        function filterPengurusList() {
            const query = (document.getElementById('search-pengurus-input')?.value || '').toLowerCase();
            const cards = document.querySelectorAll('.pengurus-card');

            cards.forEach(card => {
                const pos = (card.getAttribute('data-position') || '').toLowerCase();
                const core = (card.getAttribute('data-core') || '').toLowerCase();
                const text = (card.getAttribute('data-search') || '').toLowerCase();

                const targetCore = corePositionKey(currentPengurusPosition);
                const matchPos = currentPengurusPosition === 'all'
                    ? true
                    : (targetCore !== '' ? core === targetCore : pos.includes(currentPengurusPosition));
                const matchQuery = (!query || text.includes(query));

                if (matchPos && matchQuery) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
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
