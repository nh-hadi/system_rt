<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bagan Struktur Organisasi RT / RW - Sistem RT Digital</title>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Poppins:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    <style>
        .font-board-title {
            font-family: 'Poppins', Impact, sans-serif;
            letter-spacing: 0.5px;
        }

        /* Border Motif Papan Tradisional / Resmi */
        .board-outer-frame {
            border: 8px solid #851616;
            outline: 3px solid #1e293b;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.35), inset 0 0 15px rgba(0,0,0,0.08);
            background: #ffffff;
            position: relative;
        }

        .board-corner-pattern {
            background-color: #851616;
            background-image: radial-gradient(#ffd700 15%, transparent 16%), radial-gradient(#ffffff 15%, transparent 16%);
            background-size: 14px 14px;
            background-position: 0 0, 7px 7px;
        }

        /* Flowchart Connection Lines */
        .f-line-v {
            width: 2.5px;
            background-color: #0f172a;
            margin: 0 auto;
        }

        .f-line-h {
            height: 2.5px;
            background-color: #0f172a;
        }

        /* Officer Box Styling sesuai contoh papan resmi */
        .officer-box {
            border: 1.5px solid #0f172a;
            background: #ffffff;
            box-shadow: 2px 3px 0px rgba(15, 23, 42, 0.9);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .officer-box:hover {
            transform: translateY(-2px);
            box-shadow: 3px 5px 0px rgba(15, 23, 42, 1);
        }

        /* Print Media Styles */
        @media print {
            #sidebar, #content > nav, .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            #content {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .content-area {
                padding: 0 !important;
            }
            .board-outer-frame {
                border: 4px solid #851616 !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen text-slate-800">
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area -->
            <main class="content-area p-3 sm:p-5 w-full">
                <div class="w-full pb-16">
                    
                    <!-- ================= TOP TOOLBAR (NO-PRINT) ================= -->
                    <div class="mb-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 bg-white p-3.5 rounded-2xl border border-slate-200 shadow-sm no-print">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-lg bg-[#2a2185] text-white text-xs font-black uppercase tracking-wider flex items-center gap-1.5">
                                <i class="fas fa-sitemap"></i> PAPAN BAGAN STRUKTUR RESMI
                            </span>
                            <span class="text-xs text-slate-500 font-semibold hidden sm:inline">• Periode 2026 - 2029</span>
                        </div>

                        <div class="flex items-center gap-2 justify-end">
                            <!-- Filter Wilayah RT -->
                            <div class="flex items-center gap-1">
                                <label class="text-xs font-bold text-slate-500 mr-1">Wilayah:</label>
                                <select onchange="window.location.href = this.value" class="px-3 py-1.5 bg-slate-100 border border-slate-300 rounded-xl text-xs font-bold text-slate-800 outline-none">
                                    <option value="{{ route('bagan-pengurus', ['rt' => 'RT 02']) }}" {{ \App\Models\Pengurus::rtKey($selectedRt) === '02' ? 'selected' : '' }}>RT 02 (Utama)</option>
                                    <option value="{{ route('bagan-pengurus', ['rt' => 'all']) }}" {{ $selectedRt === 'all' ? 'selected' : '' }}>Semua Wilayah RT</option>
                                    @if(isset($masterRts))
                                        @foreach($masterRts as $mrt)
                                            @if(\App\Models\Pengurus::rtKey($mrt->nama_rt) !== '02')
                                                <option value="{{ route('bagan-pengurus', ['rt' => $mrt->nama_rt]) }}" {{ \App\Models\Pengurus::rtKey($selectedRt) === \App\Models\Pengurus::rtKey($mrt->nama_rt) ? 'selected' : '' }}>{{ $mrt->nama_rt }}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <button type="button" onclick="window.print()" class="px-3.5 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm">
                                <i class="fas fa-print text-amber-300"></i> Cetak Papan
                            </button>

                            @if(Auth::user()->canAccessMenu('pengurus'))
                                <a href="{{ url('/pengurus') }}" class="px-3.5 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-[#2a2185] rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                                    <i class="fas fa-edit"></i> Edit Data
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- ================= PAPAN STRUKTUR ORGANISASI BESAR ================= -->
                    <div class="board-outer-frame rounded-xl p-4 sm:p-8 md:p-10 w-full relative overflow-x-auto min-w-[320px]">
                        
                        <!-- Corner Motif Borders (Khas Papan Struktur Kantor Desa/RT) -->
                        <div class="absolute top-0 left-0 w-12 sm:w-20 h-3 sm:h-5 board-corner-pattern rounded-br-lg pointer-events-none"></div>
                        <div class="absolute top-0 right-0 w-12 sm:w-20 h-3 sm:h-5 board-corner-pattern rounded-bl-lg pointer-events-none"></div>
                        <div class="absolute bottom-0 left-0 w-12 sm:w-20 h-3 sm:h-5 board-corner-pattern rounded-tr-lg pointer-events-none"></div>
                        <div class="absolute bottom-0 right-0 w-12 sm:w-20 h-3 sm:h-5 board-corner-pattern rounded-tl-lg pointer-events-none"></div>

                        <!-- ================= HEADER PAPAN BAGAN STRUKTUR ================= -->
                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-4 pb-6 mb-8 border-b-2 border-slate-900">
                            
                            <!-- Logo Harvest City / RT di Kiri -->
                            <div class="w-16 h-16 sm:w-20 sm:h-20 shrink-0 bg-white rounded-xl p-1 border-2 border-slate-900 shadow flex items-center justify-center">
                                <img src="{{ asset('img/harvest_city.jpg') }}" alt="Harvest City" class="w-full h-full object-contain">
                            </div>

                            <!-- Judul Papan Besar (Sesuai Contoh Gambar) -->
                            <div class="text-center flex-1 min-w-0">
                                <h1 class="text-lg sm:text-2xl md:text-3xl font-black text-slate-950 uppercase tracking-tight font-board-title leading-tight drop-shadow-xs">
                                    BAGAN STRUKTUR ORGANISASI
                                </h1>
                                <h2 class="text-base sm:text-xl md:text-2xl font-black text-slate-900 uppercase tracking-tight font-board-title mt-0.5">
                                    RT / RW / PENGURUS LINGKUNGAN
                                </h2>
                                <h3 class="text-sm sm:text-lg md:text-xl font-extrabold text-[#851616] uppercase tracking-wide font-board-title mt-0.5">
                                    CLUSTER ORCHID E • HARVEST CITY
                                </h3>
                                <p class="text-xs sm:text-sm font-bold text-slate-700 uppercase tracking-widest mt-1">
                                    {{ $selectedRt === 'all' ? 'SELURUH UNIT RT' : strtoupper($selectedRt) }} / RUKUN WARGA 09 • PERIODE 2026 - 2029
                                </p>
                            </div>

                            <!-- Logo Garuda / Lambang RT di Kanan -->
                            <div class="w-16 h-16 sm:w-20 sm:h-20 shrink-0 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl p-1 border-2 border-slate-900 shadow flex flex-col items-center justify-center text-slate-950 text-center">
                                <i class="fas fa-shield-halved text-2xl sm:text-3xl"></i>
                                <span class="text-[8px] sm:text-[9px] font-black uppercase tracking-tighter mt-0.5">{{ $selectedRt === 'all' ? 'SEMUA RT' : strtoupper($selectedRt) }} RESMI</span>
                            </div>

                        </div>

                        <!-- ================= POHON BAGAN STRUKTUR (TREE FLOWCHART) ================= -->
                        <div class="w-full flex flex-col items-center relative z-10 py-2">
                            
                            <!-- ---------------- LEVEL 1: PEMBINA / PENASIHAT / LURAH (HIJAU) ---------------- -->
                            @php
                                $pembinaItem = $penasihat->first();
                            @endphp
                            
                            <div class="officer-box rounded-lg w-72 sm:w-80 flex items-stretch overflow-hidden">
                                <!-- Foto Kiri -->
                                <div class="w-16 sm:w-20 bg-slate-100 border-r-2 border-slate-900 flex items-center justify-center shrink-0 p-1">
                                    <div class="w-12 h-14 sm:w-16 sm:h-16 rounded overflow-hidden bg-slate-200 border border-slate-400 flex items-center justify-center font-black text-lg text-slate-700">
                                        @if($pembinaItem && $pembinaItem->warga?->photo)
                                            <img src="{{ asset('storage/' . $pembinaItem->warga->photo) }}" alt="{{ $pembinaItem->warga->name }}" class="w-full h-full object-cover">
                                        @else
                                            <i class="fas fa-user-tie text-emerald-800 text-xl"></i>
                                        @endif
                                    </div>
                                </div>
                                <!-- Konten Kanan -->
                                <div class="flex-1 min-w-0 flex flex-col">
                                    <div class="bg-emerald-700 text-white text-center py-1 px-2 border-b-2 border-slate-900 font-black text-[11px] sm:text-xs uppercase tracking-wider">
                                        {{ $pembinaItem->position ?? 'PEMBINA / PENASIHAT' }}
                                    </div>
                                    <div class="p-2 text-center bg-emerald-50/50 flex-1 flex flex-col justify-center">
                                        <h4 class="text-xs sm:text-sm font-black text-slate-950 uppercase truncate">
                                            {{ $pembinaItem->warga?->name ?? 'Belum Ditetapkan' }}
                                        </h4>
                                        <p class="text-[10px] text-slate-600 font-mono mt-0.5 truncate">
                                            {{ $pembinaItem->warga?->kartuKeluarga?->house_number ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Garis Vertikal ke Level 2 -->
                            <div class="f-line-v h-6 sm:h-8"></div>

                            <!-- ---------------- LEVEL 2: KETUA RT / RW (ORANYE / GOLD) ---------------- -->
                            @php
                                $ketuaItem = $ketua->first();
                            @endphp

                            <div class="officer-box rounded-lg w-80 sm:w-96 flex items-stretch overflow-hidden">
                                <!-- Foto Kiri -->
                                <div class="w-18 sm:w-24 bg-amber-50 border-r-2 border-slate-900 flex items-center justify-center shrink-0 p-1">
                                    <div class="w-14 h-16 sm:w-18 sm:h-20 rounded overflow-hidden bg-slate-200 border-2 border-slate-900 flex items-center justify-center font-black text-2xl text-slate-800 shadow-sm">
                                        @if($ketuaItem && $ketuaItem->warga?->photo)
                                            <img src="{{ asset('storage/' . $ketuaItem->warga->photo) }}" alt="{{ $ketuaItem->warga->name }}" class="w-full h-full object-cover">
                                        @else
                                            <i class="fas fa-user-shield text-amber-700 text-2xl"></i>
                                        @endif
                                    </div>
                                </div>
                                <!-- Konten Kanan -->
                                <div class="flex-1 min-w-0 flex flex-col">
                                    <div class="bg-amber-500 text-slate-950 text-center py-1.5 px-2 border-b-2 border-slate-900 font-black text-xs sm:text-sm uppercase tracking-wider">
                                        {{ $ketuaItem->position ?? 'KETUA RT' }}
                                    </div>
                                    <div class="p-2.5 text-center bg-amber-50/40 flex-1 flex flex-col justify-center">
                                        <h3 class="text-sm sm:text-base font-black text-slate-950 uppercase truncate">
                                            {{ $ketuaItem->warga?->name ?? '-' }}
                                        </h3>
                                        <p class="text-xs font-bold text-slate-700 font-mono mt-0.5 truncate">
                                            <i class="fas fa-home text-slate-900 mr-1"></i> {{ $ketuaItem->warga?->kartuKeluarga?->house_number ?? '-' }}
                                        </p>
                                        @if($ketuaItem && !empty($ketuaItem->warga?->phone))
                                            <p class="text-[10.5px] text-emerald-700 font-bold mt-1">
                                                <i class="fab fa-whatsapp"></i> {{ $ketuaItem->warga->phone }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Garis Vertikal ke Level 3 -->
                            <div class="f-line-v h-6 sm:h-8"></div>

                            <!-- ---------------- LEVEL 3: SEKRETARIS & BENDAHARA (DUA CABANG) ---------------- -->
                            <div class="w-full max-w-4xl relative mb-2">
                                
                                <!-- Garis Horizontal Penghubung Sekretaris & Bendahara -->
                                <div class="absolute top-0 left-20 right-20 sm:left-32 sm:right-32 f-line-h"></div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-12 pt-4">
                                    
                                    <!-- SEKRETARIS -->
                                    @php $sekItem = $sekretaris->first(); @endphp
                                    <div class="flex flex-col items-center">
                                        <!-- Garis cabang ke atas -->
                                        <div class="f-line-v h-4 -mt-4 mb-0"></div>

                                        <div class="officer-box rounded-lg w-full max-w-sm flex items-stretch overflow-hidden">
                                            <div class="w-16 sm:w-20 bg-indigo-50 border-r-2 border-slate-900 flex items-center justify-center shrink-0 p-1">
                                                <div class="w-12 h-14 sm:w-16 sm:h-16 rounded overflow-hidden bg-slate-200 border border-slate-400 flex items-center justify-center font-bold text-base text-indigo-900">
                                                    @if($sekItem && $sekItem->warga?->photo)
                                                        <img src="{{ asset('storage/' . $sekItem->warga->photo) }}" alt="{{ $sekItem->warga->name }}" class="w-full h-full object-cover">
                                                    @else
                                                        <i class="fas fa-file-pen text-indigo-700 text-lg"></i>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0 flex flex-col">
                                                <div class="bg-indigo-700 text-white text-center py-1 px-2 border-b-2 border-slate-900 font-black text-xs uppercase tracking-wider">
                                                    {{ $sekItem->position ?? 'SEKRETARIS' }}
                                                </div>
                                                <div class="p-2 text-center bg-indigo-50/40 flex-1 flex flex-col justify-center">
                                                    <h4 class="text-xs sm:text-sm font-black text-slate-950 uppercase truncate">
                                                        {{ $sekItem->warga?->name ?? 'Belum Diatur' }}
                                                    </h4>
                                                    <p class="text-[11px] text-slate-600 font-mono mt-0.5 truncate">
                                                        {{ $sekItem->warga?->kartuKeluarga?->house_number ?? 'Cluster Orchid E' }}
                                                    </p>
                                                    @if($sekItem && !empty($sekItem->warga?->phone))
                                                        <p class="text-[10px] text-emerald-700 font-bold mt-0.5">
                                                            <i class="fab fa-whatsapp"></i> {{ $sekItem->warga->phone }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- BENDAHARA -->
                                    @php $benItem = $bendahara->first(); @endphp
                                    <div class="flex flex-col items-center">
                                        <!-- Garis cabang ke atas -->
                                        <div class="f-line-v h-4 -mt-4 mb-0"></div>

                                        <div class="officer-box rounded-lg w-full max-w-sm flex items-stretch overflow-hidden">
                                            <div class="w-16 sm:w-20 bg-emerald-50 border-r-2 border-slate-900 flex items-center justify-center shrink-0 p-1">
                                                <div class="w-12 h-14 sm:w-16 sm:h-16 rounded overflow-hidden bg-slate-200 border border-slate-400 flex items-center justify-center font-bold text-base text-emerald-900">
                                                    @if($benItem && $benItem->warga?->photo)
                                                        <img src="{{ asset('storage/' . $benItem->warga->photo) }}" alt="{{ $benItem->warga->name }}" class="w-full h-full object-cover">
                                                    @else
                                                        <i class="fas fa-vault text-emerald-700 text-lg"></i>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0 flex flex-col">
                                                <div class="bg-emerald-700 text-white text-center py-1 px-2 border-b-2 border-slate-900 font-black text-xs uppercase tracking-wider">
                                                    {{ $benItem->position ?? 'BENDAHARA' }}
                                                </div>
                                                <div class="p-2 text-center bg-emerald-50/40 flex-1 flex flex-col justify-center">
                                                    <h4 class="text-xs sm:text-sm font-black text-slate-950 uppercase truncate">
                                                        {{ $benItem->warga?->name ?? 'Belum Diatur' }}
                                                    </h4>
                                                    <p class="text-[11px] text-slate-600 font-mono mt-0.5 truncate">
                                                        {{ $benItem->warga?->kartuKeluarga?->house_number ?? 'Cluster Orchid E' }}
                                                    </p>
                                                    @if($benItem && !empty($benItem->warga?->phone))
                                                        <p class="text-[10px] text-emerald-700 font-bold mt-0.5">
                                                            <i class="fab fa-whatsapp"></i> {{ $benItem->warga->phone }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Garis Vertikal ke Level 4 (Seksi-Seksi / Baris Kotak) -->
                            <div class="f-line-v h-8 sm:h-10"></div>

                            <!-- ---------------- LEVEL 4: SEKSI-SEKSI / KOORDINATOR BIDANG / DAFTAR RT ---------------- -->
                            <div class="w-full">
                                
                                <!-- Judul Seksi Pembagi -->
                                <div class="text-center mb-6 relative">
                                    <div class="absolute inset-0 flex items-center"><div class="w-full f-line-h"></div></div>
                                    <span class="relative px-4 py-1 bg-slate-900 text-white font-black text-xs uppercase tracking-widest rounded shadow-sm border border-slate-950">
                                        SEKSI-SEKSI & KOORDINATOR BIDANG PELAKSANA RT
                                    </span>
                                </div>

                                @if($seksi->count() > 0)
                                    <!-- Grid Baris Kotak Pengurus Sesuai Contoh Gambar -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5 w-full">
                                        @foreach($seksi as $sk)
                                            <div class="officer-box rounded-lg flex items-stretch overflow-hidden">
                                                <!-- Foto Pas Foto di Kiri -->
                                                <div class="w-14 sm:w-16 bg-slate-100 border-r-2 border-slate-900 flex items-center justify-center shrink-0 p-1">
                                                    <div class="w-11 h-13 sm:w-13 sm:h-15 rounded overflow-hidden bg-slate-200 border border-slate-400 flex items-center justify-center font-bold text-sm text-slate-700 shadow-inner">
                                                        @if($sk->warga?->photo)
                                                            <img src="{{ asset('storage/' . $sk->warga->photo) }}" alt="{{ $sk->warga->name }}" class="w-full h-full object-cover">
                                                        @else
                                                            <i class="fas fa-user text-slate-500"></i>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <!-- Detail Jabatan & Nama di Kanan (Format Resmi Gambar) -->
                                                <div class="flex-1 min-w-0 flex flex-col justify-between">
                                                    <!-- Header Jabatan (Krem / Emas / Biru) -->
                                                    <div class="bg-amber-100 text-slate-950 text-center py-1 px-2 border-b-2 border-slate-900 font-black text-[10.5px] uppercase tracking-wide truncate">
                                                        {{ $sk->position }}
                                                    </div>
                                                    <!-- Nama Pejabat -->
                                                    <div class="p-2 text-center bg-white flex-1 flex flex-col justify-center">
                                                        <h5 class="text-xs font-black text-slate-900 uppercase truncate">
                                                            {{ $sk->warga?->name ?? '-' }}
                                                        </h5>
                                                        <p class="text-[10px] text-slate-500 font-mono mt-0.5 truncate">
                                                            {{ $sk->warga?->kartuKeluarga?->house_number ?? $sk->rt ?? 'RT 02' }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="p-8 text-center bg-slate-50 border-2 border-dashed border-slate-300 rounded-xl text-slate-500 text-xs font-bold">
                                        Belum ada seksi atau koordinator bidang tambahan yang terdaftar.
                                    </div>
                                @endif

                            </div>

                        </div>

                        <!-- ================= MANTAN PENGURUS (OFF / DEMISIONER) ================= -->
                        @if($demisionerList->isNotEmpty())
                            <div class="mt-10 pt-5 border-t-2 border-dashed border-slate-400 relative z-10 no-print">
                                <div class="text-center mb-3">
                                    <span class="px-3 py-1 bg-slate-700 text-white font-black text-[10px] uppercase tracking-widest rounded shadow-sm">
                                        Arsip Mantan Pengurus (OFF / Demisioner)
                                    </span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    @foreach($demisionerList as $arsip)
                                        <div class="bg-white/70 border border-slate-300 rounded-lg p-2.5 flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <div class="text-[11px] font-black text-slate-800 uppercase truncate">{{ $arsip->warga?->name ?? '-' }}</div>
                                                <div class="text-[10px] text-slate-600 truncate">{{ $arsip->position }} &bull; {{ $arsip->rt_label }}</div>
                                            </div>
                                            <div class="text-[9.5px] font-mono text-slate-500 whitespace-nowrap text-right">
                                                {{ $arsip->period_start }} - {{ $arsip->exit_date?->format('Y') ?? $arsip->period_end }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- ================= FOOTER TANDA TANGAN PAPAN RESMI ================= -->
                        <div class="mt-12 pt-6 border-t-2 border-slate-900 flex flex-col sm:flex-row items-center justify-between text-xs font-bold text-slate-800 gap-4">
                            <div class="text-center sm:text-left">
                                <p>Ditetapkan di: <strong>Harvest City</strong></p>
                                <p>Pada Tanggal: <strong>01 Januari 2026</strong></p>
                            </div>
                            <div class="text-center sm:text-right">
                                <p class="uppercase">Pengurus {{ $selectedRt === 'all' ? 'Seluruh RT' : $selectedRt }} / RW 09</p>
                                <p class="font-extrabold uppercase mt-1">Ketua {{ $selectedRt === 'all' ? 'RT' : $selectedRt }} Orchid E</p>
                                <div class="h-12 flex items-center justify-center sm:justify-end">
                                    <span class="text-slate-300 italic">[Tanda Tangan & Cap Resmi]</span>
                                </div>
                                <p class="font-black underline uppercase">{{ $ketuaItem->warga?->name ?? '-' }}</p>
                            </div>
                        </div>

                    </div>

                </div>
            </main>
        </div>
    </div>
</body>
</html>
