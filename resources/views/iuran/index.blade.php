<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Iuran Warga - Sistem RT</title>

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

            <!-- Main Content Area -->
            <main class="content-area p-5 w-full">
                <div class="w-full pb-12">
                    
                    <!-- Distinct Deep Violet Banner Header -->
                    <div class="bg-gradient-to-r from-purple-900 via-indigo-900 to-slate-950 rounded-2xl p-6 text-white shadow-xl mb-6 relative overflow-hidden">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative z-10">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2.5 py-0.5 bg-white/20 text-white rounded-md text-[9px] font-black uppercase tracking-wider border border-white/20 backdrop-blur-md">
                                        MODUL KEUANGAN RT 02
                                    </span>
                                    <span class="text-xs text-purple-200 font-semibold">• September 2026</span>
                                </div>
                                <h1 class="text-2xl font-black text-white uppercase tracking-tight flex items-center gap-2">
                                    <i class="fas fa-wallet text-emerald-400"></i> Manajemen Iuran & Dana Warga
                                </h1>
                                <p class="text-xs text-purple-100 font-medium mt-1">Kelola iuran rutin bulanan, harian, mingguan, dan dana insidental secara transparan</p>
                            </div>

                            <div class="flex items-center gap-3">
                                <a href="{{ url('/iuran/create') }}" class="px-5 py-2.5 bg-emerald-400 hover:bg-emerald-300 text-slate-950 rounded-xl font-extrabold text-xs uppercase tracking-wider shadow-lg shadow-emerald-400/20 transition-all flex items-center gap-2 active:scale-95">
                                    <i class="fas fa-plus-circle text-sm"></i> Buat Program Iuran
                                </a>
                            </div>
                        </div>


                        <!-- Mini Stats Grid inside Banner -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6 pt-5 border-t border-white/10 relative z-10">
                            <div class="p-3 bg-white/10 backdrop-blur-md rounded-xl border border-white/10">
                                <p class="text-[9px] font-bold text-indigo-200 uppercase tracking-wider">Total Dana Terkumpul</p>
                                <h3 class="text-base font-black text-emerald-400 mt-0.5 font-mono">Rp {{ number_format($totalTerkumpul ?? 0, 0, ',', '.') }}</h3>
                            </div>
                            <div class="p-3 bg-white/10 backdrop-blur-md rounded-xl border border-white/10">
                                <p class="text-[9px] font-bold text-indigo-200 uppercase tracking-wider">Tingkat Pelunasan Warga</p>
                                <h3 class="text-base font-black text-amber-300 mt-0.5">{{ $totalKk > 0 ? round(($totalLunasKk / $totalKk) * 100) : 0 }}% <span class="text-[10px] font-normal text-indigo-200">({{ $totalLunasKk }}/{{ $totalKk }} KK)</span></h3>
                            </div>
                            <div class="p-3 bg-white/10 backdrop-blur-md rounded-xl border border-white/10">
                                <p class="text-[9px] font-bold text-indigo-200 uppercase tracking-wider">Iuran Belum Lunas</p>
                                <h3 class="text-base font-black text-rose-300 mt-0.5">{{ $totalBelumLunas }} KK</h3>
                            </div>
                            <div class="p-3 bg-white/10 backdrop-blur-md rounded-xl border border-white/10">
                                <p class="text-[9px] font-bold text-indigo-200 uppercase tracking-wider">Program Aktif</p>
                                <h3 class="text-base font-black text-white mt-0.5">{{ $iurans->count() }} Program</h3>
                            </div>
                        </div>

                        <!-- Ambient Glow Circles -->
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-indigo-500/20 rounded-full blur-2xl pointer-events-none"></div>
                    </div>

                    <!-- Search & Filter Row -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 mb-6 items-center">
                        <div class="lg:col-span-4">
                            <div class="relative group">
                                <div class="relative flex items-center">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                        <i class="fas fa-search text-slate-400 group-focus-within:text-indigo-600 transition-colors text-xs"></i>
                                    </div>
                                    <input type="text" id="search-iuran-input" onkeyup="filterIuranList()" placeholder="Cari nama program iuran RT..." 
                                        class="w-full h-10 pl-9 pr-3 bg-white border border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-0 outline-none font-bold text-xs text-slate-700 placeholder:text-slate-400 transition-all">
                                </div>
                            </div>
                        </div>
                        <div class="lg:col-span-8">
                            <div class="flex h-10 p-1 bg-white rounded-xl shadow-sm border border-slate-200 items-center gap-1 overflow-x-auto">
                                <button type="button" onclick="filterIuranType('all', this)" class="btn-iuran-filter flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-indigo-600 text-white shadow-sm whitespace-nowrap transition-all">
                                    <span>SEMUA PROGRAM ({{ count($iurans) }})</span>
                                </button>
                                <button type="button" onclick="filterIuranType('bulanan', this)" class="btn-iuran-filter flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-slate-500 hover:bg-slate-100 whitespace-nowrap transition-all">
                                    <span>BULANAN ({{ $iurans->where('type', 'Bulanan')->count() }})</span>
                                </button>
                                <button type="button" onclick="filterIuranType('mingguan', this)" class="btn-iuran-filter flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-slate-500 hover:bg-slate-100 whitespace-nowrap transition-all">
                                    <span>MINGGUAN ({{ $iurans->where('type', 'Mingguan')->count() }})</span>
                                </button>
                                <button type="button" onclick="filterIuranType('insidental', this)" class="btn-iuran-filter flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-slate-500 hover:bg-slate-100 whitespace-nowrap transition-all">
                                    <span>SEKALI BAYAR ({{ $iurans->where('type', 'Insidental')->count() }})</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PROGRAM IURAN CARDS GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 items-start">
                        
                        @forelse($iurans as $iuran)
                            <div class="iuran-card group bg-white rounded-2xl border border-slate-200 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden hover:-translate-y-1"
                                 data-type="{{ strtolower($iuran->type ?? '') }}"
                                 data-search="{{ strtolower($iuran->title . ' ' . $iuran->description) }}">
                                <!-- Card Header -->
                                <div class="px-4 py-3 bg-gradient-to-r from-indigo-600 to-violet-600 text-white flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-white/20 flex items-center justify-center text-xs">
                                            <i class="fas fa-sync-alt text-amber-300"></i>
                                        </div>
                                        <div>
                                            <span class="text-[9px] font-black tracking-widest uppercase block text-indigo-100">
                                                {{ $iuran->type == 'Insidental' ? 'SEKALI BAYAR' : 'PERIODE ' . strtoupper($iuran->type) }}
                                            </span>
                                            <span class="text-[10px] font-bold">PROGRAM IURAN RT</span>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-[8px] font-black uppercase tracking-wider">
                                        {{ strtoupper($iuran->status) }}
                                    </span>
                                </div>

                                <!-- Card Body -->
                                <div class="p-5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-start justify-between mb-3">
                                            <div>
                                                <h3 class="text-sm font-black text-slate-800 uppercase group-hover:text-indigo-600 transition-colors">
                                                    {{ $iuran->title }}
                                                </h3>
                                            </div>
                                            <div class="flex items-center gap-1 opacity-90 group-hover:opacity-100 transition-opacity">
                                                <a href="{{ route('iuran.show', $iuran->id) }}" title="Lihat Status Bayar Warga" class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 flex items-center justify-center text-xs transition-colors">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <form action="{{ route('iuran.destroy', $iuran->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus program iuran ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Hapus Program Iuran" class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center text-xs transition-colors">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="my-3 p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-center justify-between">
                                            <div>
                                                <p class="text-[8.5px] font-bold text-slate-400 uppercase">Nominal / KK</p>
                                                <p class="text-base font-black text-slate-800 font-mono">Rp {{ number_format($iuran->amount, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                        
                                        <p class="text-xs text-slate-500 mb-3">{{ $iuran->description ?? 'Tidak ada keterangan peruntukan.' }}</p>
                                    </div>

                                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                                        <a href="{{ route('iuran.show', $iuran->id) }}" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-extrabold text-[10px] transition-all flex items-center justify-center gap-2 uppercase shadow-md shadow-indigo-600/20 active:scale-95">
                                            <i class="fas fa-receipt"></i> Catat Pembayaran Warga
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full bg-white rounded-2xl p-8 border border-slate-200 text-center">
                                <div class="w-16 h-16 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mx-auto text-2xl mb-3">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <h3 class="text-base font-bold text-slate-800">Belum Ada Program Iuran</h3>
                                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Klik tombol di bawah ini untuk membuat program iuran warga baru.</p>
                                <a href="{{ route('iuran.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-emerald-400 hover:bg-emerald-300 text-slate-950 rounded-xl font-black text-xs uppercase">
                                    <i class="fas fa-plus"></i> Buat Program Iuran
                                </a>
                            </div>
                        @endforelse

                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function batalkanIuran(id, name) {
            Swal.fire({
                title: 'Konfirmasi Pembatalan Iuran',
                text: `Apakah Anda yakin ingin membatalkan atau menonaktifkan program "${name}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-ban"></i> Ya, Batalkan Program',
                cancelButtonText: 'Kembali',
                customClass: { popup: 'rounded-xl shadow-xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Dibatalkan!', `Program iuran "${name}" telah dibatalkan.`, 'success');
                }
            });
        }

        let currentIuranType = 'all';

        function filterIuranType(type, btnEl) {
            currentIuranType = type.toLowerCase();
            document.querySelectorAll('.btn-iuran-filter').forEach(b => {
                b.className = 'btn-iuran-filter flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-slate-500 hover:bg-slate-100 whitespace-nowrap transition-all';
            });
            btnEl.className = 'btn-iuran-filter flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-indigo-600 text-white shadow-sm whitespace-nowrap transition-all';
            filterIuranList();
        }

        function filterIuranList() {
            const query = (document.getElementById('search-iuran-input')?.value || '').toLowerCase();
            const cards = document.querySelectorAll('.iuran-card');

            cards.forEach(card => {
                const type = (card.getAttribute('data-type') || '').toLowerCase();
                const text = (card.getAttribute('data-search') || '').toLowerCase();

                const matchType = (currentIuranType === 'all' || type.includes(currentIuranType));
                const matchQuery = (!query || text.includes(query));

                if (matchType && matchQuery) {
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
