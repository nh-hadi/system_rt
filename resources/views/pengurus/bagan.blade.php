<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bagan Struktur Organisasi RT / RW - Sistem RT Digital</title>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        .org-canvas {
            background-color: #ffffff;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .conn-v {
            width: 2px;
            background: linear-gradient(to bottom, #94a3b8, #6366f1);
            margin: 0 auto;
        }

        .conn-h {
            height: 2px;
            background: #cbd5e1;
        }

        .exec-card {
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .exec-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 30px -10px rgba(15, 23, 42, 0.12), 0 8px 14px -6px rgba(79, 70, 229, 0.08);
        }

        @media print {
            #sidebar, #content > nav, .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            #content, .content-area {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .org-canvas {
                background-image: none !important;
                border: 1px solid #cbd5e1 !important;
                box-shadow: none !important;
            }
            .exec-card {
                box-shadow: none !important;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body class="bg-slate-100/80 min-h-screen text-slate-800 antialiased">
    <div class="wrapper">
        @include('layouts.sidebar')

        <div id="content" class="w-full">
            @include('layouts.topbar')

            <main class="content-area p-3 sm:p-6 w-full">
                <div class="max-w-7xl mx-auto pb-16 space-y-6">

                    <!-- ================= EXECUTIVE HERO & TOOLBAR ================= -->
                    <div class="no-print relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 p-5 sm:p-7 text-white shadow-xl border border-white/10">
                        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-indigo-500/20 blur-3xl pointer-events-none"></div>
                        <div class="absolute -left-16 -bottom-16 w-56 h-56 rounded-full bg-amber-500/15 blur-3xl pointer-events-none"></div>

                        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                            <div class="space-y-1.5">
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 backdrop-blur-md text-[11px] font-bold uppercase tracking-widest text-amber-300">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                    Struktur Organisasi Resmi &bull; Periode 2026–2029
                                </div>
                                <h1 class="text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tight text-white">
                                    Bagan Kepengurusan {{ $selectedRt === 'all' ? 'Seluruh RT' : strtoupper($selectedRt) }}
                                </h1>
                                <p class="text-xs sm:text-sm text-slate-300">
                                    Cluster Orchid E &bull; Harvest City &bull; RW 09 Desa Cikarageman
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5">
                                <div class="relative">
                                    <select onchange="window.location.href = this.value" class="h-10 pl-3.5 pr-9 bg-white/10 hover:bg-white/15 border border-white/20 rounded-xl text-xs font-bold text-white outline-none cursor-pointer appearance-none backdrop-blur-md transition-all">
                                        <option class="text-slate-900" value="{{ route('bagan-pengurus', ['rt' => 'RT 02']) }}" {{ \App\Models\Pengurus::rtKey($selectedRt) === '02' ? 'selected' : '' }}>RT 02 (Utama)</option>
                                        <option class="text-slate-900" value="{{ route('bagan-pengurus', ['rt' => 'all']) }}" {{ $selectedRt === 'all' ? 'selected' : '' }}>Semua Wilayah RT</option>
                                        @if(isset($masterRts))
                                            @foreach($masterRts as $mrt)
                                                @if(\App\Models\Pengurus::rtKey($mrt->nama_rt) !== '02')
                                                    <option class="text-slate-900" value="{{ route('bagan-pengurus', ['rt' => $mrt->nama_rt]) }}" {{ \App\Models\Pengurus::rtKey($selectedRt) === \App\Models\Pengurus::rtKey($mrt->nama_rt) ? 'selected' : '' }}>{{ $mrt->nama_rt }}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                    <i class="fas fa-chevron-down text-[10px] text-slate-300 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                </div>

                                <button type="button" onclick="window.print()" class="h-10 px-4 bg-white/10 hover:bg-white/20 border border-white/20 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 backdrop-blur-md cursor-pointer">
                                    <i class="fas fa-print text-amber-300"></i>
                                    <span>Cetak Bagan</span>
                                </button>

                                @if(Auth::user()->canAccessMenu('pengurus'))
                                    <a href="{{ url('/pengurus') }}" class="h-10 px-4 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 rounded-xl text-xs font-extrabold transition-all flex items-center gap-2 shadow-lg shadow-amber-500/20">
                                        <i class="fas fa-pen-to-square"></i>
                                        <span>Kelola Pengurus</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- ================= MAIN ORG CHART CANVAS ================= -->
                    <div class="org-canvas rounded-3xl border border-slate-200/90 shadow-xl p-5 sm:p-8 md:p-10 relative overflow-hidden">

                        <!-- Header Resmi Dokumen -->
                        <div class="flex flex-col md:flex-row items-center justify-between gap-4 pb-6 mb-8 border-b border-slate-200">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 shrink-0 bg-white rounded-2xl p-2 border border-slate-200 shadow-sm flex items-center justify-center">
                                <img src="{{ asset('img/harvest_city.jpg') }}" alt="Harvest City" class="w-full h-full object-contain">
                            </div>

                            <div class="text-center flex-1 min-w-0 space-y-1">
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-indigo-600">
                                    Rukun Tetangga &bull; Rukun Warga 09
                                </p>
                                <h2 class="text-lg sm:text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight uppercase">
                                    Struktur Organisasi Pengurus
                                </h2>
                                <p class="text-xs sm:text-sm font-semibold text-slate-500 uppercase tracking-wider">
                                    Cluster Orchid E &bull; Harvest City &bull; {{ $selectedRt === 'all' ? 'Seluruh Unit RT' : strtoupper($selectedRt) }}
                                </p>
                            </div>

                            <div class="w-16 h-16 sm:w-20 sm:h-20 shrink-0 bg-gradient-to-br from-slate-900 to-indigo-950 rounded-2xl p-2 border border-slate-800 shadow-md flex flex-col items-center justify-center text-amber-400 text-center">
                                <i class="fas fa-shield-halved text-xl sm:text-2xl"></i>
                                <span class="text-[8px] sm:text-[9px] font-extrabold uppercase tracking-wider text-white mt-1">
                                    {{ $selectedRt === 'all' ? 'SEMUA RT' : strtoupper($selectedRt) }}
                                </span>
                            </div>
                        </div>

                        <!-- ================= TREE FLOWCHART ================= -->
                        <div class="w-full flex flex-col items-center">

                            <!-- LEVEL 1: PEMBINA / PENASIHAT -->
                            @php $pembinaItem = $penasihat->first(); @endphp
                            <div class="exec-card w-full max-w-xs sm:max-w-sm bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
                                <div class="h-1.5 bg-gradient-to-r from-emerald-500 to-teal-600"></div>
                                <div class="p-4 flex items-center gap-3.5">
                                    <div class="w-14 h-14 rounded-2xl overflow-hidden bg-emerald-50 border border-emerald-200 flex items-center justify-center shrink-0">
                                        @if($pembinaItem && $pembinaItem->warga?->photo)
                                            <img src="{{ asset('storage/' . $pembinaItem->warga->photo) }}" alt="{{ $pembinaItem->warga->name }}" class="w-full h-full object-cover">
                                        @else
                                            <i class="fas fa-user-tie text-emerald-700 text-xl"></i>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <span class="inline-block px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-extrabold uppercase tracking-wider mb-1">
                                            {{ $pembinaItem->position ?? 'Pembina / Penasihat' }}
                                        </span>
                                        <h4 class="text-sm font-extrabold text-slate-900 truncate uppercase">
                                            {{ $pembinaItem->warga?->name ?? 'Belum Ditetapkan' }}
                                        </h4>
                                        <p class="text-[11px] text-slate-500 font-mono truncate mt-0.5">
                                            {{ $pembinaItem->warga?->kartuKeluarga?->house_number ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="conn-v h-7 sm:h-9"></div>

                            <!-- LEVEL 2: KETUA RT -->
                            @php $ketuaItem = $ketua->first(); @endphp
                            <div class="exec-card w-full max-w-sm sm:max-w-md bg-white rounded-2xl border-2 border-amber-400/80 shadow-lg shadow-amber-500/10 overflow-hidden">
                                <div class="h-2 bg-gradient-to-r from-amber-400 via-amber-500 to-orange-500"></div>
                                <div class="p-5 flex items-center gap-4">
                                    <div class="w-16 h-16 sm:w-18 sm:h-18 rounded-2xl overflow-hidden bg-amber-50 border-2 border-amber-300 flex items-center justify-center shrink-0 shadow-sm">
                                        @if($ketuaItem && $ketuaItem->warga?->photo)
                                            <img src="{{ asset('storage/' . $ketuaItem->warga->photo) }}" alt="{{ $ketuaItem->warga->name }}" class="w-full h-full object-cover">
                                        @else
                                            <i class="fas fa-user-shield text-amber-600 text-2xl"></i>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold uppercase tracking-wider mb-1">
                                            <i class="fas fa-crown text-[9px]"></i>
                                            {{ $ketuaItem->position ?? 'Ketua RT' }}
                                        </span>
                                        <h3 class="text-base sm:text-lg font-extrabold text-slate-950 truncate uppercase">
                                            {{ $ketuaItem->warga?->name ?? '-' }}
                                        </h3>
                                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1 text-xs text-slate-600">
                                            <span class="font-mono font-semibold">
                                                <i class="fas fa-home text-amber-600 mr-1"></i>{{ $ketuaItem->warga?->kartuKeluarga?->house_number ?? '-' }}
                                            </span>
                                            @if($ketuaItem && !empty($ketuaItem->warga?->phone))
                                                <span class="text-emerald-700 font-bold">
                                                    <i class="fab fa-whatsapp mr-0.5"></i>{{ $ketuaItem->warga->phone }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="conn-v h-7 sm:h-9"></div>

                            <!-- LEVEL 3: SEKRETARIS & BENDAHARA -->
                            <div class="w-full max-w-4xl relative">
                                <div class="hidden sm:block absolute top-0 left-1/4 right-1/4 conn-h"></div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-10 sm:pt-5">
                                    <!-- SEKRETARIS -->
                                    @php $sekItem = $sekretaris->first(); @endphp
                                    <div class="flex flex-col items-center relative">
                                        <div class="hidden sm:block conn-v h-5 -mt-5"></div>
                                        <div class="exec-card w-full bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
                                            <div class="h-1.5 bg-gradient-to-r from-indigo-500 to-blue-600"></div>
                                            <div class="p-4 flex items-center gap-3.5">
                                                <div class="w-14 h-14 rounded-2xl overflow-hidden bg-indigo-50 border border-indigo-200 flex items-center justify-center shrink-0">
                                                    @if($sekItem && $sekItem->warga?->photo)
                                                        <img src="{{ asset('storage/' . $sekItem->warga->photo) }}" alt="{{ $sekItem->warga->name }}" class="w-full h-full object-cover">
                                                    @else
                                                        <i class="fas fa-file-pen text-indigo-600 text-lg"></i>
                                                    @endif
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <span class="inline-block px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[10px] font-extrabold uppercase tracking-wider mb-1">
                                                        {{ $sekItem->position ?? 'Sekretaris' }}
                                                    </span>
                                                    <h4 class="text-sm font-extrabold text-slate-900 truncate uppercase">
                                                        {{ $sekItem->warga?->name ?? 'Belum Diatur' }}
                                                    </h4>
                                                    <div class="flex flex-wrap items-center gap-x-2.5 mt-0.5 text-[11px] text-slate-500">
                                                        <span class="font-mono">{{ $sekItem->warga?->kartuKeluarga?->house_number ?? 'Cluster Orchid E' }}</span>
                                                        @if($sekItem && !empty($sekItem->warga?->phone))
                                                            <span class="text-emerald-700 font-bold"><i class="fab fa-whatsapp"></i> {{ $sekItem->warga->phone }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- BENDAHARA -->
                                    @php $benItem = $bendahara->first(); @endphp
                                    <div class="flex flex-col items-center relative">
                                        <div class="hidden sm:block conn-v h-5 -mt-5"></div>
                                        <div class="exec-card w-full bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
                                            <div class="h-1.5 bg-gradient-to-r from-teal-500 to-emerald-600"></div>
                                            <div class="p-4 flex items-center gap-3.5">
                                                <div class="w-14 h-14 rounded-2xl overflow-hidden bg-teal-50 border border-teal-200 flex items-center justify-center shrink-0">
                                                    @if($benItem && $benItem->warga?->photo)
                                                        <img src="{{ asset('storage/' . $benItem->warga->photo) }}" alt="{{ $benItem->warga->name }}" class="w-full h-full object-cover">
                                                    @else
                                                        <i class="fas fa-vault text-teal-600 text-lg"></i>
                                                    @endif
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <span class="inline-block px-2 py-0.5 rounded-md bg-teal-50 text-teal-700 text-[10px] font-extrabold uppercase tracking-wider mb-1">
                                                        {{ $benItem->position ?? 'Bendahara' }}
                                                    </span>
                                                    <h4 class="text-sm font-extrabold text-slate-900 truncate uppercase">
                                                        {{ $benItem->warga?->name ?? 'Belum Diatur' }}
                                                    </h4>
                                                    <div class="flex flex-wrap items-center gap-x-2.5 mt-0.5 text-[11px] text-slate-500">
                                                        <span class="font-mono">{{ $benItem->warga?->kartuKeluarga?->house_number ?? 'Cluster Orchid E' }}</span>
                                                        @if($benItem && !empty($benItem->warga?->phone))
                                                            <span class="text-emerald-700 font-bold"><i class="fab fa-whatsapp"></i> {{ $benItem->warga->phone }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="conn-v h-8 sm:h-10"></div>

                            <!-- LEVEL 4: SEKSI-SEKSI & KOORDINATOR BIDANG -->
                            <div class="w-full">
                                <div class="flex items-center justify-center gap-3 mb-6">
                                    <div class="h-px flex-1 bg-slate-200"></div>
                                    <span class="px-4 py-1.5 rounded-full bg-slate-900 text-white font-extrabold text-[11px] uppercase tracking-widest shadow-sm">
                                        Seksi-Seksi &amp; Koordinator Bidang
                                    </span>
                                    <div class="h-px flex-1 bg-slate-200"></div>
                                </div>

                                @if($seksi->count() > 0)
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                                        @foreach($seksi as $sk)
                                            <div class="exec-card bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden flex items-center gap-3 p-3.5">
                                                <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0">
                                                    @if($sk->warga?->photo)
                                                        <img src="{{ asset('storage/' . $sk->warga->photo) }}" alt="{{ $sk->warga->name }}" class="w-full h-full object-cover">
                                                    @else
                                                        <i class="fas fa-user text-slate-400"></i>
                                                    @endif
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-extrabold uppercase tracking-wide truncate max-w-full mb-0.5">
                                                        {{ $sk->position }}
                                                    </span>
                                                    <h5 class="text-xs font-extrabold text-slate-900 uppercase truncate">
                                                        {{ $sk->warga?->name ?? '-' }}
                                                    </h5>
                                                    <p class="text-[10.5px] text-slate-500 font-mono truncate">
                                                        {{ $sk->warga?->kartuKeluarga?->house_number ?? $sk->rt ?? 'RT 02' }}
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="p-8 text-center bg-white/80 border-2 border-dashed border-slate-300 rounded-2xl text-slate-500 text-xs font-bold">
                                        Belum ada seksi atau koordinator bidang tambahan yang terdaftar.
                                    </div>
                                @endif
                            </div>

                        </div>

                        <!-- ================= FOOTER TANDA TANGAN RESMI ================= -->
                        <div class="mt-12 pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-600 gap-4">
                            <div class="text-center sm:text-left space-y-0.5">
                                <p>Ditetapkan di: <strong class="text-slate-900">Harvest City</strong></p>
                                <p>Pada Tanggal: <strong class="text-slate-900">01 Januari 2026</strong></p>
                            </div>
                            <div class="text-center sm:text-right">
                                <p class="uppercase font-bold text-slate-700">Pengurus {{ $selectedRt === 'all' ? 'Seluruh RT' : $selectedRt }} / RW 09</p>
                                <p class="font-extrabold uppercase text-slate-900 mt-0.5">Ketua {{ $selectedRt === 'all' ? 'RT' : $selectedRt }} Orchid E</p>
                                <div class="h-12 flex items-center justify-center sm:justify-end">
                                    <span class="text-slate-300 italic text-[11px]">[Tanda Tangan &amp; Cap Resmi]</span>
                                </div>
                                <p class="font-extrabold underline uppercase text-slate-900">{{ $ketuaItem->warga?->name ?? '-' }}</p>
                            </div>
                        </div>

                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
