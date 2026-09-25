<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kartu Keluarga - Sistem RT</title>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
</head>
<body class="bg-slate-50 dark:bg-slate-950 min-h-screen text-slate-800 dark:text-slate-100 font-sans antialiased">
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area (Full Screen Width) -->
            <main class="content-area p-3 sm:p-5 w-full">
                <div class="w-full pb-16 space-y-4 sm:space-y-6">
                    
                    <!-- FULL WIDTH HEADER BANNER -->
                    <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-blue-800 rounded-xl p-4 sm:p-6 text-white shadow-lg relative overflow-hidden flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3 relative z-10">
                            <a href="{{ route('warga.index') }}" class="w-9 h-9 sm:w-10 sm:h-10 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center text-white transition-all border border-white/20 shadow-sm shrink-0 active:scale-95" title="Kembali ke Daftar Warga">
                                <i class="fas fa-arrow-left text-xs sm:text-sm"></i>
                            </a>
                            <div class="min-w-0">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[9px] sm:text-[10px] font-black uppercase tracking-wider shadow-sm mb-1">
                                    <i class="fas fa-id-card text-[9px]"></i> KARTU KELUARGA • {{ $kk->rt_rw ?? 'RT 02 / RW 09' }}
                                </div>
                                <h1 class="text-base sm:text-xl font-black text-white uppercase tracking-tight leading-tight truncate">
                                    Detail Keluarga {{ $kk->kepalaKeluarga?->name ?? 'Warga' }}
                                </h1>
                                <p class="text-[11px] sm:text-xs text-blue-100 font-medium">Informasi lengkap seluruh anggota keluarga dalam 1 Kartu Keluarga</p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2 relative z-10 shrink-0 flex-wrap sm:flex-nowrap">
                            <a href="{{ route('warga.kartu-iuran-pdf', $kk->id) }}" target="_blank" class="flex-1 sm:flex-none px-3.5 py-2.5 bg-white/15 hover:bg-white/25 text-white rounded-lg font-bold text-xs uppercase tracking-wider backdrop-blur-md border border-white/20 shadow-md transition-all flex items-center justify-center gap-1.5 active:scale-95">
                                <i class="fas fa-id-card text-amber-300"></i>
                                <span>Cetak Iuran (PDF)</span>
                            </a>
                            <a href="{{ route('warga.add-member', $kk->id) }}" class="flex-1 sm:flex-none px-4 py-2.5 bg-amber-400 hover:bg-amber-300 text-slate-950 rounded-lg font-black text-xs uppercase tracking-wider shadow-md transition-all flex items-center justify-center gap-1.5 active:scale-95">
                                <i class="fas fa-user-plus text-xs"></i>
                                <span>Tambah Anggota</span>
                            </a>
                        </div>
                    </div>

                    <!-- HERO KK SUMMARY CARD -->
                    <div class="bg-gradient-to-br from-teal-900 via-emerald-900 to-slate-900 rounded-xl p-4 sm:p-6 shadow-xl border border-teal-700/40 text-white relative overflow-hidden">
                        
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3.5 mb-3.5 border-b border-white/10 gap-3 relative z-10">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-11 h-11 rounded-xl bg-amber-400 text-slate-950 flex items-center justify-center font-black text-xl shadow-md shrink-0">
                                    <i class="fas fa-house-user"></i>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="text-sm sm:text-base font-black uppercase text-white tracking-wide leading-tight truncate">
                                        KELUARGA {{ $kk->kepalaKeluarga?->name ?? 'WARGA' }}
                                    </h2>
                                    <p class="text-[11px] text-teal-100 font-semibold mt-0.5 flex items-center gap-1.5">
                                        <span>NIK:</span>
                                        <span class="font-mono font-black text-amber-300 bg-white/10 px-2.5 py-0.5 rounded-lg border border-white/10 text-xs tracking-wider">{{ $kk->kepalaKeluarga?->nik ?? '-' }}</span>
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 self-start sm:self-auto flex-wrap">
                                <span class="px-3 py-1 {{ ($kk->status_ekonomi ?? 'Mampu') == 'Kurang Mampu' ? 'bg-rose-500/20 text-rose-300 border-rose-400/30' : 'bg-emerald-400/20 text-emerald-300 border-emerald-400/30' }} border rounded-lg text-[10px] font-black uppercase tracking-wider backdrop-blur-md flex items-center gap-1.5">
                                    <i class="fas {{ ($kk->status_ekonomi ?? 'Mampu') == 'Kurang Mampu' ? 'fa-hand-holding-heart text-rose-400' : 'fa-check-circle text-emerald-400' }} text-xs"></i>
                                    {{ ($kk->status_ekonomi ?? 'Mampu') == 'Kurang Mampu' ? 'Warga Kurang Mampu' : 'Warga Mampu' }}
                                </span>
                                <span class="px-3 py-1 bg-amber-400/20 text-amber-300 border border-amber-400/30 rounded-lg text-[10px] font-black uppercase tracking-wider backdrop-blur-md flex items-center gap-1.5">
                                    <i class="fas fa-check-circle text-xs text-amber-400"></i> Terverifikasi RT
                                </span>
                            </div>
                        </div>

                        <!-- COMPACT METRIC CARDS -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2 sm:gap-2.5 relative z-10">
                            
                            <div class="p-3 bg-white/10 backdrop-blur-md rounded-lg border border-white/10">
                                <span class="text-[8.5px] sm:text-[9px] font-black text-amber-300 uppercase tracking-wider block">Kepala Keluarga</span>
                                <p class="font-bold text-white text-xs truncate mt-0.5">{{ $kk->kepalaKeluarga?->name ?? '-' }}</p>
                            </div>

                            <div class="p-3 bg-white/10 backdrop-blur-md rounded-lg border border-white/10">
                                <span class="text-[8.5px] sm:text-[9px] font-black text-emerald-300 uppercase tracking-wider block">Status Rumah</span>
                                <p class="font-bold text-white text-xs truncate mt-0.5">{{ $kk->residence_status == 'Tetap' ? 'Milik Sendiri (Tetap)' : 'Kontrak / Sewa' }}</p>
                            </div>

                            <div class="p-3 bg-white/10 backdrop-blur-md rounded-lg border border-white/10">
                                <span class="text-[8.5px] sm:text-[9px] font-black {{ ($kk->status_ekonomi ?? 'Mampu') == 'Kurang Mampu' ? 'text-rose-300' : 'text-teal-300' }} uppercase tracking-wider block">Kategori Warga</span>
                                <p class="font-bold text-white text-xs truncate mt-0.5">{{ $kk->status_ekonomi ?? 'Mampu' }}</p>
                            </div>

                            <div class="p-3 bg-white/10 backdrop-blur-md rounded-lg border border-white/10">
                                <span class="text-[8.5px] sm:text-[9px] font-black text-sky-300 uppercase tracking-wider block">Alamat Domisili</span>
                                <p class="font-bold text-white text-xs truncate mt-0.5">{{ $kk->address ?? 'Alamat Belum Diisi' }}</p>
                            </div>

                            <div class="col-span-2 sm:col-span-1 p-3 bg-white/10 backdrop-blur-md rounded-lg border border-white/10">
                                <span class="text-[8.5px] sm:text-[9px] font-black text-violet-300 uppercase tracking-wider block">Total Jiwa</span>
                                <p class="font-bold text-amber-300 text-xs mt-0.5">{{ $kk->wargas->count() }} Anggota</p>
                            </div>

                        </div>
                    </div>

                    <!-- PANEL STATUS & TUNGGAKAN IURAN KK -->
                    <div class="bg-white dark:bg-slate-900 rounded-xl p-4 sm:p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3.5 mb-3.5 border-b border-slate-100 dark:border-slate-800 gap-2.5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center font-black text-base shadow-sm shrink-0">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </div>
                                <div>
                                    <h3 class="text-xs sm:text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
                                        Status & Tunggakan Iuran Warga
                                    </h3>
                                    <p class="text-[10.5px] sm:text-xs text-slate-500 dark:text-slate-400 font-medium">Rekapitulasi tagihan iuran RT aktif untuk Keluarga {{ $kk->kepalaKeluarga?->name ?? '' }}</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                @if($totalTunggakan > 0)
                                    <span class="px-3 py-1 bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 rounded-xl text-xs font-black uppercase tracking-wider border border-rose-200 dark:border-rose-800 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                                        Tunggakan: Rp {{ number_format($totalTunggakan, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 rounded-xl text-xs font-black uppercase tracking-wider border border-emerald-200 dark:border-emerald-800 flex items-center gap-1.5">
                                        <i class="fas fa-check-circle text-xs"></i> Semua Iuran Lunas
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Grid Summary & Unpaid List -->
                        <div class="space-y-3">
                            @if(count($tunggakanList) > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach($tunggakanList as $t)
                                        @php
                                            $iuran = $t['iuran'];
                                            $isPending = $t['status'] === 'Pending';
                                            $isDitolak = $t['status'] === 'Ditolak';
                                        @endphp
                                        <div class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl border {{ $isPending ? 'border-amber-200 dark:border-amber-700/60 bg-amber-50/40 dark:bg-amber-950/20 border-l-4 border-l-amber-500' : ($isDitolak ? 'border-orange-200 dark:border-orange-700/60 bg-orange-50/40 dark:bg-orange-950/20 border-l-4 border-l-orange-500' : 'border-rose-200 dark:border-rose-700/60 bg-rose-50/40 dark:bg-rose-950/20 border-l-4 border-l-rose-500') }} flex items-center justify-between gap-3">
                                            <div class="space-y-0.5 min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <span class="px-2 py-0.5 rounded text-[8.5px] font-black uppercase {{ $isPending ? 'bg-amber-100 dark:bg-amber-900/60 text-amber-800 dark:text-amber-300 border border-amber-300 dark:border-amber-700' : ($isDitolak ? 'bg-orange-100 dark:bg-orange-900/60 text-orange-800 dark:text-orange-300 border border-orange-300 dark:border-orange-700' : 'bg-rose-100 dark:bg-rose-900/60 text-rose-800 dark:text-rose-300 border border-rose-300 dark:border-rose-700') }}">
                                                        {{ $isPending ? 'MENUNGGU VERIFIKASI' : ($isDitolak ? 'STRUK DITOLAK' : 'BELUM DIBAYAR') }}
                                                    </span>
                                                    <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider truncate">Periode {{ $iuran->type }}</span>
                                                </div>
                                                <h4 class="text-xs font-black text-slate-900 dark:text-white uppercase truncate">{{ $iuran->title }}</h4>
                                                <p class="text-xs font-mono font-black text-rose-600 dark:text-rose-400">Rp {{ number_format($iuran->amount, 0, ',', '.') }}</p>
                                            </div>

                                            <div class="shrink-0">
                                                <a href="{{ route('iuran.show', $iuran->id) }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold uppercase tracking-wider transition-all flex items-center gap-1 shadow-sm active:scale-95">
                                                    <i class="fas fa-hand-holding-usd text-xs"></i> Catat Bayar
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="p-3.5 bg-emerald-50/80 dark:bg-emerald-950/30 rounded-xl border border-emerald-200 dark:border-emerald-800 text-center flex items-center justify-center gap-2 text-xs font-bold text-emerald-800 dark:text-emerald-300 shadow-sm">
                                    <i class="fas fa-shield-check text-emerald-600 dark:text-emerald-400 text-sm"></i>
                                    <span>Bebas Tunggakan Iuran! Seluruh kewajiban pembayaran iuran RT telah lunas 100%.</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- FAMILY MEMBERS CARDS -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs sm:text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
                                <i class="fas fa-users text-blue-600 dark:text-blue-400"></i> Anggota Keluarga Terdaftar ({{ $kk->wargas->count() }} Orang)
                            </h3>
                            <a href="{{ route('warga.add-member', $kk->id) }}" class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:text-blue-800 flex items-center gap-1">
                                <i class="fas fa-plus text-[10px]"></i> Tambah Anggota
                            </a>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-3.5 sm:gap-4">
                            @foreach($kk->wargas as $warga)
                                <div class="bg-white dark:bg-slate-900 rounded-xl p-4 border {{ $warga->is_head_of_family ? 'border-teal-300 dark:border-teal-700 shadow-sm ring-1 ring-teal-500/20' : 'border-slate-200 dark:border-slate-800 shadow-sm' }} relative overflow-hidden flex flex-col justify-between">
                                    
                                    <div>
                                        <div class="flex items-start justify-between mb-3 gap-2">
                                            <div class="flex items-center gap-3 min-w-0">
                                                @if($warga->photo)
                                                    <img src="{{ asset('storage/' . $warga->photo) }}" class="w-12 h-12 rounded-lg object-cover border border-teal-100 dark:border-teal-900 shadow-sm shrink-0" alt="{{ $warga->name }}">
                                                @else
                                                    <div class="w-12 h-12 rounded-lg {{ $warga->is_head_of_family ? 'bg-gradient-to-tr from-teal-600 to-emerald-600 text-white' : 'bg-gradient-to-tr from-blue-600 to-indigo-600 text-white' }} flex items-center justify-center font-black text-base shadow-sm shrink-0">
                                                        <i class="fas {{ $warga->is_head_of_family ? 'fa-user-tie' : ($warga->gender == 'P' ? 'fa-user-nurse' : 'fa-user') }}"></i>
                                                    </div>
                                                @endif
                                                <div class="min-w-0 flex-1">
                                                    <span class="px-2 py-0.5 rounded text-[8.5px] font-black uppercase {{ $warga->is_head_of_family ? 'bg-teal-600 text-white' : ($warga->relation == 'Istri' ? 'bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800' : 'bg-sky-100 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800') }}">
                                                        {{ $warga->relation }}
                                                    </span>
                                                    <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase mt-0.5 leading-tight truncate">{{ $warga->name }}</h4>
                                                    <p class="text-[10px] font-mono font-bold text-slate-400">NIK: {{ $warga->nik }}</p>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <a href="{{ route('warga.edit', $warga->id) }}" class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-950/40 flex items-center justify-center text-xs transition-colors" title="Edit Data Warga">
                                                    <i class="fas fa-pen"></i>
                                                </a>
                                                @if(!$warga->is_head_of_family)
                                                    <form id="form-del-warga-{{ $warga->id }}" action="{{ route('warga.destroy', $warga->id) }}" method="POST" class="m-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" onclick="confirmDeleteMember({{ $warga->id }}, '{{ addslashes($warga->name) }}')" class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 flex items-center justify-center text-xs transition-colors" title="Hapus Anggota">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2 text-xs pt-3 border-t border-slate-100 dark:border-slate-800">
                                            <div class="p-2 bg-slate-50 dark:bg-slate-800/60 rounded-lg border border-slate-100 dark:border-slate-800">
                                                <span class="text-[8.5px] font-bold text-slate-400 uppercase tracking-wider block">Jenis Kelamin</span>
                                                <span class="font-bold text-slate-800 dark:text-slate-200 text-[11px] block mt-0.5">
                                                    <i class="fas {{ $warga->gender == 'L' ? 'fa-mars text-blue-500' : 'fa-venus text-rose-500' }} mr-1"></i>
                                                    {{ $warga->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                                </span>
                                            </div>

                                            <div class="p-2 bg-slate-50 dark:bg-slate-800/60 rounded-lg border border-slate-100 dark:border-slate-800">
                                                <span class="text-[8.5px] font-bold text-slate-400 uppercase tracking-wider block">No. HP / WA</span>
                                                @if($warga->phone)
                                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $warga->phone) }}" target="_blank" class="font-bold text-emerald-600 dark:text-emerald-400 text-[11px] block truncate mt-0.5 hover:underline">
                                                        <i class="fab fa-whatsapp text-emerald-500 mr-0.5"></i>
                                                        {{ $warga->phone }}
                                                    </a>
                                                @else
                                                    <span class="font-bold text-slate-400 text-[11px] block truncate mt-0.5">-</span>
                                                @endif
                                            </div>

                                            <div class="p-2 bg-slate-50 dark:bg-slate-800/60 rounded-lg border border-slate-100 dark:border-slate-800">
                                                <span class="text-[8.5px] font-bold text-slate-400 uppercase tracking-wider block">Pekerjaan</span>
                                                <span class="font-bold text-slate-800 dark:text-slate-200 text-[11px] block truncate mt-0.5">
                                                    <i class="fas fa-briefcase text-blue-500 mr-1"></i>
                                                    {{ $warga->job ?? '-' }}
                                                </span>
                                            </div>

                                            <div class="p-2 bg-slate-50 dark:bg-slate-800/60 rounded-lg border border-slate-100 dark:border-slate-800">
                                                <span class="text-[8.5px] font-bold text-slate-400 uppercase tracking-wider block">Agama</span>
                                                <span class="font-bold text-slate-800 dark:text-slate-200 text-[11px] block truncate mt-0.5">
                                                    {{ $warga->religion ?? '-' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDeleteMember(id, name) {
            Swal.fire({
                title: 'Hapus Anggota Keluarga?',
                text: `Apakah Anda yakin ingin menghapus data "${name}" dari Kartu Keluarga ini?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl p-4 sm:p-6'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-del-warga-' + id).submit();
                }
            });
        }
    </script>
    @include('layouts.auto-reload')
</body>
</html>

