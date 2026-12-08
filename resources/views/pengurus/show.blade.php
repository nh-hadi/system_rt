<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengurus RT - Sistem RT</title>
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
            <main class="content-area p-5 w-full">
                <div class="w-full pb-10">

                    
                    <!-- Header Banner -->
                    <div class="bg-gradient-to-r from-indigo-600 to-violet-600 rounded-xl p-5 text-white shadow-md mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <a href="{{ url('/pengurus') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center text-white transition-all border border-white/20">
                                <i class="fas fa-arrow-left text-xs"></i>
                            </a>
                            <div>
                                <span class="px-2.5 py-0.5 bg-amber-400 text-slate-900 rounded text-[9px] font-black uppercase tracking-wider">
                                    KETUA RT 02
                                </span>
                                <h1 class="text-lg font-bold text-white uppercase tracking-tight mt-1">Detail Lengkap Pengurus RT</h1>
                                <p class="text-xs text-indigo-100 font-medium">Informasi resmi kependudukan dan kepengurusan Rukun Tetangga</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ url('/pengurus/edit/1') }}" class="px-4 py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-lg font-bold text-xs uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
                                <i class="fas fa-pen text-xs"></i> Edit Data
                            </a>
                        </div>
                    </div>

                    <!-- Profile ID Card Header -->
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-slate-200 mb-6 flex flex-col md:flex-row items-center md:items-start gap-6">
                        <div class="w-24 h-32 rounded-xl overflow-hidden bg-slate-100 border-2 border-indigo-100 shadow-md flex-shrink-0">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80" alt="Bambang Subagyo" class="w-full h-full object-cover">
                        </div>

                        <div class="flex-1 text-center md:text-left">
                            <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 mb-2">
                                <h2 class="text-xl font-black text-slate-800 uppercase">Bpk. H. Bambang Subagyo, S.E.</h2>
                                <span class="px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-700">
                                    STATUS: AKTIF
                                </span>
                            </div>

                            <p class="text-xs font-bold text-indigo-600 uppercase tracking-wider mb-4">Ketua RT 02 / RW 09</p>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-3 border-t border-slate-100 text-left">
                                <div class="p-3 bg-slate-50 rounded-lg border border-slate-100">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase">NIK KTP</p>
                                    <p class="text-xs font-mono font-bold text-slate-700 mt-0.5">3201987654320001</p>
                                </div>
                                <div class="p-3 bg-slate-50 rounded-lg border border-slate-100">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase">No. Rumah / Blok</p>
                                    <p class="text-xs font-bold text-slate-700 mt-0.5">Blok E3 / 12</p>
                                </div>
                                <div class="p-3 bg-slate-50 rounded-lg border border-slate-100">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase">RT-ID Tag (RFID)</p>
                                    <p class="text-xs font-mono font-bold text-amber-600 mt-0.5">RT-OFFICER-01</p>
                                </div>
                                <div class="p-3 bg-slate-50 rounded-lg border border-slate-100">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase">Terdaftar Sejak</p>
                                    <p class="text-xs font-bold text-slate-700 mt-0.5">15 Januari 2024</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Information Sections -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Kontak & Komunikasi -->
                        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                            <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                                <i class="fas fa-address-book text-indigo-600 text-sm"></i>
                                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Kontak & Komunikasi</h3>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                                    <span class="text-xs font-semibold text-slate-500 flex items-center gap-2">
                                        <i class="fas fa-envelope text-slate-400"></i> Alamat Email
                                    </span>
                                    <span class="text-xs font-bold text-slate-800">bambang.rt01@gmail.com</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                                    <span class="text-xs font-semibold text-slate-500 flex items-center gap-2">
                                        <i class="fab fa-whatsapp text-emerald-600"></i> WhatsApp / No. HP
                                    </span>
                                    <span class="text-xs font-bold text-slate-800">0812-3456-7890</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                                    <span class="text-xs font-semibold text-slate-500 flex items-center gap-2">
                                        <i class="fas fa-user-shield text-slate-400"></i> Wewenang Akses
                                    </span>
                                    <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded text-[9.5px] font-bold">FULL ADMIN</span>
                                </div>
                            </div>
                        </div>

                        <!-- Biodata & Alamat Domisili -->
                        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                            <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                                <i class="fas fa-home text-indigo-600 text-sm"></i>
                                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Biodata & Domisili RT</h3>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                                    <span class="text-xs font-semibold text-slate-500 flex items-center gap-2">
                                        <i class="fas fa-venus-mars text-slate-400"></i> Jenis Kelamin
                                    </span>
                                    <span class="text-xs font-bold text-slate-800">Laki-laki</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                                    <span class="text-xs font-semibold text-slate-500 flex items-center gap-2">
                                        <i class="fas fa-building text-slate-400"></i> Status Tempat Tinggal
                                    </span>
                                    <span class="text-xs font-bold text-slate-800">Rumah Sendiri (Tetap)</span>
                                </div>
                                <div class="p-3 bg-slate-50 rounded-lg">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Alamat Lengkap</span>
                                    <span class="text-xs font-semibold text-slate-800">{{ $pengurus->address ?? 'Jl. Mawar Raya No. 02, RT 02 / RW 09, Kel. Harapan Baru' }}</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </main>
        </div>
    </div>

    @include('layouts.auto-reload')
</body>
</html>
