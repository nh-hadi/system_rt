<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pengurus RT - Sistem RT</title>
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
                                <h1 class="text-lg font-bold text-white uppercase tracking-tight">Tambah Data Pengurus RT</h1>
                                <p class="text-xs text-indigo-100 font-medium">Registrasi pengurus baru ke dalam sistem digital RT</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ url('/pengurus') }}" class="px-4 py-2 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg font-bold text-xs text-white border border-white/20 transition-all">
                                Batal
                            </a>
                            <button type="submit" form="form-create-pengurus" class="px-5 py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-lg font-bold text-xs uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
                                <i class="fas fa-save text-xs"></i> Simpan Data
                            </button>
                        </div>
                    </div>

                    @if($errors->any())
                        <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-start gap-2">
                            <i class="fas fa-circle-exclamation mt-0.5"></i>
                            <ul class="list-disc pl-4 space-y-0.5">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form Layout -->
                    <form id="form-create-pengurus" action="{{ url('/pengurus/store') }}" method="POST" enctype="multipart/form-data" class="w-full">
                        @csrf
                        <input type="hidden" name="warga_id" id="selected-warga-id" required value="{{ old('warga_id') }}">

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 w-full">
                            
                            <!-- Left Column: Avatar & Side Panels (4 Cols) -->
                            <div class="lg:col-span-4 space-y-4">
                                
                                <!-- Foto Pengurus Card -->
                                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 text-center">
                                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                            <i class="fas fa-camera text-indigo-600"></i> Foto Resmi Pengurus
                                        </span>
                                        <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded text-[9px] font-extrabold">3x4 / 4x6</span>
                                    </div>
                                    
                                    <div class="relative w-32 h-40 mx-auto rounded-xl overflow-hidden bg-slate-50 border-2 border-dashed border-slate-300 flex items-center justify-center group cursor-pointer hover:border-indigo-500 transition-all">
                                        <img id="preview-photo" src="" class="absolute inset-0 w-full h-full object-cover hidden">
                                        <div id="placeholder-icon" class="text-center space-y-1 p-2 group-hover:scale-105 transition-transform">
                                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto text-lg shadow-sm">
                                                <i class="fas fa-user-tie"></i>
                                            </div>
                                            <p class="text-xs font-bold text-slate-700">Foto Otomatis</p>
                                            <p class="text-[9px] text-slate-400">Dari Data Warga / Unggah Baru</p>
                                        </div>
                                        <input type="file" name="photo" class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewAvatar(this)" accept="image/*">
                                    </div>
                                    
                                    <p class="text-[9.5px] font-medium text-slate-400 mt-3 italic">* Otomatis mengambil foto warga / klik untuk mengganti</p>
                                </div>

                                <!-- Live Card Badge Preview -->
                                <div class="bg-slate-900 rounded-2xl p-5 text-white shadow-xl border border-slate-800 relative overflow-hidden">
                                    <div class="absolute -right-8 -bottom-8 w-28 h-28 bg-indigo-600/20 rounded-full blur-xl pointer-events-none"></div>
                                    <div class="flex items-center justify-between mb-3 relative z-10">
                                        <span class="text-[9px] font-black tracking-widest uppercase text-indigo-400 flex items-center gap-1.5">
                                            <i class="fas fa-id-card"></i> KTA PENGURUS RT
                                        </span>
                                        <div class="w-6 h-3.5 rounded-sm bg-gradient-to-r from-amber-400 to-amber-500 shadow-sm"></div>
                                    </div>
                                    
                                    <div class="flex items-center gap-3 relative z-10">
                                        <div id="preview-mini-avatar" class="w-12 h-14 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center font-black text-base text-indigo-400 overflow-hidden shrink-0 shadow-inner">
                                            <i class="fas fa-user-shield" id="preview-mini-icon"></i>
                                            <img id="preview-mini-img" src="" class="w-full h-full object-cover hidden">
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <span id="preview-jabatan-badge" class="px-2 py-0.5 rounded-md text-[8.5px] font-black uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-500/30 inline-block">
                                                JABATAN PENGURUS
                                            </span>
                                            <h4 id="preview-nama-text" class="text-xs font-black text-white uppercase mt-1 truncate">Nama Pengurus</h4>
                                            <p id="preview-nik-text" class="text-[9px] font-mono text-slate-400 truncate">NIK: 3201xxxxxxxxxxxx</p>
                                        </div>
                                    </div>

                                    <div class="mt-3.5 pt-2.5 border-t border-slate-800/80 flex items-center justify-between text-[9px] font-mono relative z-10">
                                        <span class="text-slate-400">STATUS: <b class="text-emerald-400">AKTIF</b></span>
                                        <span id="preview-rt-text" class="text-amber-300 font-bold tracking-wider">RT 02</span>
                                    </div>
                                </div>

                                <!-- Tips Card -->
                                <div class="bg-indigo-50/70 dark:bg-slate-800 border border-indigo-100 dark:border-slate-700 p-4 rounded-2xl">
                                    <div class="flex items-center gap-2 mb-1 text-indigo-900 dark:text-indigo-300">
                                        <i class="fas fa-circle-info text-indigo-600 text-sm"></i>
                                        <h4 class="text-xs font-bold uppercase tracking-wider">Pencarian Cepat Warga</h4>
                                    </div>
                                    <p class="text-xs text-indigo-950/80 dark:text-slate-300 leading-relaxed font-medium">
                                        Ketik nama atau NIK warga pada kolom pencarian. Seluruh biodata kependudukan akan terisi secara otomatis tanpa perlu mengetik ulang.
                                    </p>
                                </div>
                            </div>

                            <!-- Right Column: Form Fields (8 Cols) -->
                            <div class="lg:col-span-8 space-y-4">
                                
                                <!-- SECTION 1: Pencarian & Pemilihan Warga -->
                                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
                                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs">
                                                <i class="fas fa-magnifying-glass"></i>
                                            </div>
                                            <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider">1. Cari & Pilih Warga RT</h3>
                                        </div>
                                        <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-full border border-indigo-100">
                                            Auto-Fill Aktif
                                        </span>
                                    </div>

                                    <!-- Search Input & Live Results -->
                                    <div class="relative mb-4">
                                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1.5">
                                            Cari Nama Warga / NIK / No. Rumah:
                                        </label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                <i class="fas fa-search text-xs"></i>
                                            </div>
                                            <input type="text" id="warga-search-input" onkeyup="handleWargaSearch(this.value)" onfocus="handleWargaSearch(this.value)" placeholder="Ketik nama warga, NIK 16 digit, atau blok rumah (contoh: Budi, 3273..., Blok B2)..." 
                                                class="w-full pl-9 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800 placeholder:text-slate-400 transition-all shadow-sm">
                                            <button type="button" id="clear-search-btn" onclick="clearWargaSearch()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 text-xs hidden">
                                                <i class="fas fa-circle-xmark"></i>
                                            </button>
                                        </div>

                                        <!-- Autocomplete Results Dropdown -->
                                        <div id="warga-search-results" class="absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-2xl shadow-2xl z-30 max-h-64 overflow-y-auto hidden divide-y divide-slate-100">
                                            <!-- Injected via JavaScript -->
                                        </div>
                                    </div>

                                    <!-- Selected Warga Banner / Notification Card -->
                                    <div id="selected-warga-card" class="hidden p-4 rounded-2xl bg-gradient-to-r from-emerald-50 via-teal-50 to-indigo-50 border border-emerald-200 transition-all">
                                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                                            <div class="flex items-center gap-3">
                                                <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white font-black text-lg flex items-center justify-center shrink-0 shadow-md ring-2 ring-emerald-300 overflow-hidden" id="selected-avatar-box">
                                                    <span id="selected-initial">W</span>
                                                    <img id="selected-photo-img" src="" class="w-full h-full object-cover hidden">
                                                </div>
                                                <div>
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <h4 id="selected-name-title" class="text-sm font-black text-slate-900">Nama Warga</h4>
                                                        <span class="px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[9px] font-black uppercase flex items-center gap-1">
                                                            <i class="fas fa-check-circle text-[8px]"></i> Warga Terpilih
                                                        </span>
                                                        <span id="selected-relation-badge" class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-700 text-[9px] font-bold">
                                                            Kepala Keluarga
                                                        </span>
                                                    </div>
                                                    <p class="text-xs text-slate-600 mt-0.5 font-medium">
                                                        NIK: <b id="selected-nik-label" class="font-mono text-slate-900">-</b>
                                                    </p>
                                                    <p id="selected-address-label" class="text-[11px] text-slate-500 mt-0.5">
                                                        <i class="fas fa-location-dot text-rose-500 mr-1"></i> Alamat Rumah
                                                    </p>
                                                </div>
                                            </div>
                                            <button type="button" onclick="resetSelectedWarga()" class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold shadow-sm transition-all flex items-center gap-1.5 shrink-0 self-end sm:self-center">
                                                <i class="fas fa-rotate text-indigo-600"></i> Ganti Warga
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- SECTION 2: Jabatan & Masa Bakti Pengurus -->
                                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
                                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs">
                                                <i class="fas fa-user-shield"></i>
                                            </div>
                                            <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider">2. Jabatan & Masa Bakti</h3>
                                        </div>
                                        <span class="text-[9px] text-indigo-600 font-bold"><i class="fas fa-shield-alt mr-0.5"></i> Sesuai Penetapan Role</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        
                                        <!-- Jabatan Pengurus (Sesuai Penetapan Role) -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jabatan Kepengurusan RT</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-user-shield text-xs"></i>
                                                </div>
                                                <select id="input-jabatan" name="position" onchange="updatePreviewBadge(this.value); updateSlotLocks()" required class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="" disabled selected>-- Pilih Jabatan Pengurus Sesuai Role --</option>
                                                    @if(isset($roles) && count($roles) > 0)
                                                        @foreach($roles as $r)
                                                            <option value="{{ $r->role }}" {{ old('position') == $r->role ? 'selected' : '' }}>
                                                                {{ $r->display_name ?? $r->role }}
                                                            </option>
                                                        @endforeach
                                                    @else
                                                        <option value="Ketua RT">Ketua RT</option>
                                                        <option value="Sekretaris">Sekretaris</option>
                                                        <option value="Bendahara">Bendahara</option>
                                                        <option value="Seksi Keamanan">Seksi Keamanan</option>
                                                        <option value="Pengurus">Pengurus</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Wilayah RT / RT Berapa -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <div class="flex items-center justify-between">
                                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Wilayah RT / Bertugas di RT Berapa</label>
                                                <span class="text-[9px] text-amber-600 font-bold"><i class="fas fa-map-pin mr-0.5"></i> Multi RT</span>
                                            </div>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-amber-500">
                                                    <i class="fas fa-building text-xs"></i>
                                                </div>
                                                <select id="input-rt" name="rt" onchange="updatePreviewRt(this.value); updateSlotLocks()" required class="w-full pl-9 pr-3 py-2.5 bg-amber-50/30 border border-amber-200/80 rounded-xl outline-none focus:border-amber-500 focus:bg-white font-bold text-xs text-slate-800">
                                                    @if(isset($masterRts) && count($masterRts) > 0)
                                                        @foreach($masterRts as $mRt)
                                                            <option value="{{ $mRt->nama_rt }}" {{ old('rt', 'RT 02') == $mRt->nama_rt ? 'selected' : '' }}>
                                                                {{ $mRt->nama_rt }}
                                                            </option>
                                                        @endforeach
                                                        <option value="Semua RT (Tingkat RW)" {{ old('rt') == 'Semua RT (Tingkat RW)' ? 'selected' : '' }}>Semua RT (Tingkat RW)</option>
                                                    @else
                                                        <option value="RT 01" {{ old('rt') == 'RT 01' ? 'selected' : '' }}>RT 01</option>
                                                        <option value="RT 02" {{ old('rt', 'RT 02') == 'RT 02' ? 'selected' : '' }}>RT 02</option>
                                                        <option value="RT 03" {{ old('rt') == 'RT 03' ? 'selected' : '' }}>RT 03</option>
                                                        <option value="RT 04" {{ old('rt') == 'RT 04' ? 'selected' : '' }}>RT 04</option>
                                                        <option value="RT 05" {{ old('rt') == 'RT 05' ? 'selected' : '' }}>RT 05</option>
                                                        <option value="Semua RT (Tingkat RW)" {{ old('rt') == 'Semua RT (Tingkat RW)' ? 'selected' : '' }}>Semua RT (Tingkat RW)</option>
                                                    @endif
                                                </select>
                                            </div>
                                            <p class="text-[9px] text-slate-400 italic">* Pilih unit RT tempat pengurus ini bertugas dan mengelola warga</p>
                                            <p id="slot-lock-hint" class="hidden text-[10px] font-bold text-rose-700 bg-rose-50 border border-rose-200 rounded-lg px-2.5 py-1.5"></p>

                                        </div>

                                        <!-- Periode Mulai -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tahun Mulai Jabatan</label>
                                            <input type="number" name="period_start" required value="{{ date('Y') }}" min="2000" max="2100" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-600 font-bold text-xs text-slate-800">
                                        </div>

                                        <!-- Periode Selesai -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tahun Selesai Jabatan</label>
                                            <input type="number" name="period_end" required value="{{ date('Y') + 3 }}" min="2000" max="2100" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-600 font-bold text-xs text-slate-800">
                                        </div>

                                        <!-- Nomor SK -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nomor SK Pengurus (Opsional)</label>
                                            <input type="text" name="sk_number" placeholder="Contoh: SK-RT02/IX/2026-001" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-600 font-bold text-xs text-slate-800">
                                        </div>

                                    </div>
                                </div>

                                <!-- SECTION 3: Rincian Biodata Warga (Terisi Otomatis) -->
                                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
                                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs">
                                                <i class="fas fa-address-card"></i>
                                            </div>
                                            <h3 class="text-xs font-black text-slate-800 uppercase tracking-wider">3. Rincian Biodata Warga (Auto-Fill)</h3>
                                        </div>
                                        <span class="text-[10px] text-slate-400 font-bold">Terisi dari Data Kependudukan</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        
                                        <!-- Nama Lengkap -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap Warga</label>
                                            <input type="text" id="auto-nama" readonly placeholder="Pilih warga di atas untuk mengisi otomatis..." 
                                                class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl font-bold text-xs text-slate-800 cursor-not-allowed">
                                        </div>

                                        <!-- NIK -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">NIK KTP (16 Digit)</label>
                                            <input type="text" id="auto-nik" readonly placeholder="NIK otomatis terisi..." 
                                                class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl font-mono font-bold text-xs text-slate-800 cursor-not-allowed">
                                        </div>

                                        <!-- Nomor Telepon / WA -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Telepon / WhatsApp</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                    <i class="fab fa-whatsapp text-xs"></i>
                                                </div>
                                                <input type="text" name="phone" id="auto-phone" placeholder="08xxxxxxxxxx" 
                                                    class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-600 font-bold text-xs text-slate-800">
                                            </div>
                                        </div>

                                        <!-- Gender -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Kelamin</label>
                                            <input type="text" id="auto-gender" readonly placeholder="Jenis kelamin..." 
                                                class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl font-bold text-xs text-slate-800 cursor-not-allowed">
                                        </div>

                                        <!-- Tanggal Lahir -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Lahir</label>
                                            <input type="text" id="auto-birthdate" readonly placeholder="Tanggal lahir..." 
                                                class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl font-bold text-xs text-slate-800 cursor-not-allowed">
                                        </div>

                                        <!-- No Rumah / Blok -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Rumah / Blok</label>
                                            <input type="text" id="auto-house" readonly placeholder="No. Rumah / Blok..." 
                                                class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl font-bold text-xs text-slate-800 cursor-not-allowed">
                                        </div>

                                        <!-- Status Rumah -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status Tempat Tinggal</label>
                                            <input type="text" id="auto-residence" readonly placeholder="Status tinggal..." 
                                                class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl font-bold text-xs text-slate-800 cursor-not-allowed">
                                        </div>

                                        <!-- Alamat Domisili -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Lengkap Domisili</label>
                                            <textarea id="auto-address" rows="2" readonly placeholder="Alamat lengkap domisili warga..." 
                                                class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl font-medium text-xs text-slate-800 cursor-not-allowed"></textarea>
                                        </div>

                                        <!-- RFID Tag -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <label class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Kode RT-ID Tag (RFID Integrasi - Opsional)</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-amber-500">
                                                    <i class="fas fa-wifi text-xs"></i>
                                                </div>
                                                <input type="text" name="rfid" placeholder="RT-OFFICER-01" class="w-full pl-9 pr-3.5 py-2.5 bg-amber-50/40 border border-amber-200 rounded-xl outline-none focus:border-amber-500 focus:bg-white font-mono font-bold text-xs text-amber-700 placeholder:text-amber-300">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <!-- Action Buttons Banner -->
                                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex items-center justify-between gap-3">
                                    <a href="{{ url('/pengurus') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold text-xs hover:bg-slate-200 transition-colors flex items-center gap-2">
                                        <i class="fas fa-times"></i> Batal & Kembali
                                    </a>
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl font-bold text-xs shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2 uppercase tracking-wider">
                                        <i class="fas fa-check-circle"></i> Simpan Data Pengurus
                                    </button>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Database Warga untuk Live Search & Auto-Fill
        const wargasList = @json($wargas);
        // Slot jabatan inti yang sudah terisi (dari controller, hanya pengurus AKTIF)
        const occupiedSlots = @json($slotMap ?? []);
        // Mapping blok rumah => RT (master blok dari menu Pengaturan)
        const blokRtMap = @json($blokRtMap ?? []);

        function corePositionKey(val) {
            const s = (val || '').toLowerCase();
            if (!s) return null;
            if (s.includes('ketua') && !s.includes('wakil') && !s.includes('rw')) return 'ketua rt';
            if (s.includes('sekretaris')) return 'sekretaris';
            if (s.includes('bendahara')) return 'bendahara';
            return null;
        }

        function rtKey(val) {
            const digits = (val || '').replace(/\D/g, '');
            return digits ? digits.slice(0, 2).padStart(2, '0') : (val || '').toLowerCase().trim();
        }

        function updateSlotLocks() {
            const posSel = document.getElementById('input-jabatan');
            const rtSel = document.getElementById('input-rt');
            const hint = document.getElementById('slot-lock-hint');
            if (!posSel || !rtSel) return;

            const core = corePositionKey(posSel.value);

            // 1. Kunci opsi RT yang slot jabatan intinya sudah terisi
            Array.from(rtSel.options).forEach(opt => {
                if (!opt.value) return;
                if (!opt.dataset.baseLabel) opt.dataset.baseLabel = opt.textContent.trim();
                const taken = core ? occupiedSlots[core + '|' + rtKey(opt.value)] : null;
                opt.disabled = !!taken;
                opt.textContent = taken ? `${opt.dataset.baseLabel} (Sudah terisi: ${taken})` : opt.dataset.baseLabel;
            });

            // 2. Kunci opsi jabatan yang sudah terisi pada RT terpilih
            Array.from(posSel.options).forEach(opt => {
                if (!opt.value) return;
                if (!opt.dataset.baseLabel) opt.dataset.baseLabel = opt.textContent.trim();
                const c = corePositionKey(opt.value);
                const taken = c ? occupiedSlots[c + '|' + rtKey(rtSel.value)] : null;
                opt.disabled = !!taken;
                opt.textContent = taken ? `${opt.dataset.baseLabel} (${rtSel.value} terisi: ${taken})` : opt.dataset.baseLabel;
            });

            // 3. Jika pilihan aktif jadi terkunci, pindahkan ke opsi tersedia pertama
            let msg = '';
            if (rtSel.selectedOptions[0]?.disabled) {
                const firstRt = Array.from(rtSel.options).find(o => !o.disabled && o.value);
                if (firstRt) {
                    rtSel.value = firstRt.value;
                    updatePreviewRt(firstRt.value);
                    msg = `Wilayah ${firstRt.dataset.baseLabel || firstRt.value} dipilih otomatis (opsi lain sudah terisi).`;
                }
            }
            if (posSel.selectedOptions[0]?.disabled) {
                const firstPos = Array.from(posSel.options).find(o => !o.disabled && o.value);
                posSel.value = firstPos ? firstPos.value : '';
                updatePreviewBadge(posSel.value);
                if (posSel.value) {
                    msg = `Jabatan ${firstPos.dataset.baseLabel || firstPos.value} dipilih otomatis (jabatan lain sudah terisi).`;
                }
            }

            if (hint) {
                hint.textContent = msg;
                hint.classList.toggle('hidden', !msg);
            }
        }

        document.addEventListener('DOMContentLoaded', updateSlotLocks);



        function handleWargaSearch(query) {
            const resultsBox = document.getElementById('warga-search-results');
            const clearBtn = document.getElementById('clear-search-btn');
            const q = (query || '').toLowerCase().trim();

            if (q.length > 0) {
                clearBtn.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
            }

            const filtered = wargasList.filter(w => {
                const name = (w.name || '').toLowerCase();
                const nik = (w.nik || '').toLowerCase();
                const addr = (w.kartu_keluarga?.address || '').toLowerCase();
                const house = (w.kartu_keluarga?.house_number || '').toLowerCase();
                return name.includes(q) || nik.includes(q) || addr.includes(q) || house.includes(q);
            });

            if (filtered.length === 0) {
                resultsBox.innerHTML = `
                    <div class="p-4 text-center text-xs text-slate-500">
                        <i class="fas fa-user-slash text-slate-300 text-lg mb-1 block"></i>
                        Tidak ditemukan warga dengan kata kunci "<b>${query}</b>"
                    </div>
                `;
                resultsBox.classList.remove('hidden');
                return;
            }

            let html = '';
            filtered.slice(0, 10).forEach(w => {
                const photoSrc = w.photo ? `{{ asset('storage') }}/${w.photo}` : '';
                const initial = (w.name || 'W').charAt(0).toUpperCase();
                const addr = w.kartu_keluarga?.address || 'Cluster Orchid E';
                const house = w.kartu_keluarga?.house_number ? `(${w.kartu_keluarga.house_number})` : '';

                html += `
                    <div onclick="selectWarga(${w.id})" class="p-3 hover:bg-indigo-50/80 cursor-pointer transition-colors flex items-center justify-between gap-3 group">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 text-white font-black text-xs flex items-center justify-center shrink-0 shadow-sm overflow-hidden">
                                ${photoSrc ? `<img src="${photoSrc}" class="w-full h-full object-cover">` : initial}
                            </div>
                            <div class="min-w-0">
                                <div class="font-extrabold text-xs text-slate-800 group-hover:text-indigo-600 truncate flex items-center gap-1.5">
                                    ${w.name}
                                    <span class="text-[9px] px-1.5 py-0.2 rounded bg-slate-100 text-slate-600 font-bold">${w.relation || 'Warga'}</span>
                                </div>
                                <div class="text-[10px] text-slate-500 font-mono">
                                    NIK: ${w.nik || '-'} • ${addr} ${house}
                                </div>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-600 text-[10px] font-black group-hover:bg-indigo-600 group-hover:text-white transition-all shrink-0">
                            Pilih <i class="fas fa-arrow-right text-[9px] ml-0.5"></i>
                        </span>
                    </div>
                `;
            });

            resultsBox.innerHTML = html;
            resultsBox.classList.remove('hidden');
        }

        function selectWarga(id) {
            const warga = wargasList.find(w => w.id === id);
            if (!warga) return;

            // Set Hidden ID
            document.getElementById('selected-warga-id').value = warga.id;

            // Hide Search Results
            document.getElementById('warga-search-results').classList.add('hidden');
            document.getElementById('warga-search-input').value = warga.name;

            // Update Selected Warga Card
            document.getElementById('selected-warga-card').classList.remove('hidden');
            document.getElementById('selected-name-title').innerText = warga.name;
            document.getElementById('selected-nik-label').innerText = warga.nik || '-';
            document.getElementById('selected-relation-badge').innerText = warga.relation || 'Anggota Keluarga';
            document.getElementById('selected-address-label').innerHTML = `<i class="fas fa-location-dot text-rose-500 mr-1"></i> ${warga.kartu_keluarga?.address || '-'} ${warga.kartu_keluarga?.house_number ? 'No. ' + warga.kartu_keluarga.house_number : ''} (${warga.kartu_keluarga?.rt_rw || 'RT 02/RW 09'})`;

            // Photo / Initial in card
            if (warga.photo) {
                document.getElementById('selected-photo-img').src = `{{ asset('storage') }}/${warga.photo}`;
                document.getElementById('selected-photo-img').classList.remove('hidden');
                document.getElementById('selected-initial').classList.add('hidden');
            } else {
                document.getElementById('selected-photo-img').classList.add('hidden');
                document.getElementById('selected-initial').innerText = (warga.name || 'W').charAt(0).toUpperCase();
                document.getElementById('selected-initial').classList.remove('hidden');
            }

            // Auto-Fill Form Fields
            document.getElementById('auto-nama').value = warga.name;
            document.getElementById('auto-nik').value = warga.nik || '-';
            document.getElementById('auto-phone').value = warga.phone || '';
            document.getElementById('auto-gender').value = warga.gender === 'L' ? 'Laki-laki' : (warga.gender === 'P' ? 'Perempuan' : '-');
            document.getElementById('auto-birthdate').value = warga.birthdate || '-';
            document.getElementById('auto-house').value = warga.kartu_keluarga?.house_number || '-';
            document.getElementById('auto-residence').value = warga.kartu_keluarga?.residence_status || 'Tetap';
            document.getElementById('auto-address').value = `${warga.kartu_keluarga?.address || ''} ${warga.kartu_keluarga?.house_number ? 'No. ' + warga.kartu_keluarga.house_number : ''} ${warga.kartu_keluarga?.rt_rw || ''}`.trim();

            // Update Left Preview Card
            updatePreviewNama(warga.name);
            updatePreviewNik(warga.nik);

            // Auto detect RT: utamakan mapping blok rumah dari Master Blok (Pengaturan), fallback ke rt_rw KK
            const rtSelect = document.getElementById('input-rt');
            const blokKey = String(warga.blok || warga.kartu_keluarga?.blok || '')
                .replace(/^Blok\s+/i, '').trim();
            const mappedRt = blokKey ? blokRtMap[blokKey] : null;

            if (mappedRt) {
                rtSelect.value = mappedRt;
                updatePreviewRt(mappedRt);
            } else if (warga.kartu_keluarga?.rt_rw) {
                const rtMatch = warga.kartu_keluarga.rt_rw.match(/RT\s*0?(\d+)/i);
                if (rtMatch && rtMatch[1]) {
                    const formattedRt = 'RT ' + String(rtMatch[1]).padStart(2, '0');
                    for (let opt of rtSelect.options) {
                        if (opt.value === formattedRt) {
                            rtSelect.value = formattedRt;
                            updatePreviewRt(formattedRt);
                            break;
                        }
                    }
                }
            }

            // Pasang ulang kunci slot setelah RT terisi otomatis
            updateSlotLocks();

            if (warga.photo) {
                const previewImg = document.getElementById('preview-photo');
                const placeholder = document.getElementById('placeholder-icon');
                const miniImg = document.getElementById('preview-mini-img');
                const miniIcon = document.getElementById('preview-mini-icon');

                previewImg.src = `{{ asset('storage') }}/${warga.photo}`;
                previewImg.classList.remove('hidden');
                placeholder.classList.add('hidden');

                miniImg.src = `{{ asset('storage') }}/${warga.photo}`;
                miniImg.classList.remove('hidden');
                miniIcon.classList.add('hidden');
            }
        }

        function resetSelectedWarga() {
            document.getElementById('selected-warga-id').value = '';
            document.getElementById('warga-search-input').value = '';
            document.getElementById('selected-warga-card').classList.add('hidden');
            document.getElementById('clear-search-btn').classList.add('hidden');

            document.getElementById('auto-nama').value = '';
            document.getElementById('auto-nik').value = '';
            document.getElementById('auto-phone').value = '';
            document.getElementById('auto-gender').value = '';
            document.getElementById('auto-birthdate').value = '';
            document.getElementById('auto-house').value = '';
            document.getElementById('auto-residence').value = '';
            document.getElementById('auto-address').value = '';

            updatePreviewNama('Nama Pengurus');
            updatePreviewNik('NIK: 3201xxxxxxxxxxxx');

            document.getElementById('preview-photo').classList.add('hidden');
            document.getElementById('placeholder-icon').classList.remove('hidden');
            document.getElementById('preview-mini-img').classList.add('hidden');
            document.getElementById('preview-mini-icon').classList.remove('hidden');

            document.getElementById('warga-search-input').focus();
        }

        function clearWargaSearch() {
            document.getElementById('warga-search-input').value = '';
            document.getElementById('warga-search-results').classList.add('hidden');
            document.getElementById('clear-search-btn').classList.add('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const searchBox = document.getElementById('warga-search-input');
            const resultsBox = document.getElementById('warga-search-results');
            if (searchBox && resultsBox && !searchBox.contains(e.target) && !resultsBox.contains(e.target)) {
                resultsBox.classList.add('hidden');
            }
        });

        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('preview-photo');
                    const placeholder = document.getElementById('placeholder-icon');
                    const miniImg = document.getElementById('preview-mini-img');
                    const miniIcon = document.getElementById('preview-mini-icon');

                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');

                    if (miniImg) {
                        miniImg.src = e.target.result;
                        miniImg.classList.remove('hidden');
                    }
                    if (miniIcon) miniIcon.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function updatePreviewBadge(val) {
            const badge = document.getElementById('preview-jabatan-badge');
            if (badge && val) badge.innerText = val.toUpperCase();
        }

        function updatePreviewRt(val) {
            const el = document.getElementById('preview-rt-text');
            if (el) el.innerText = val ? val.toUpperCase() : 'RT 02';
        }

        function updatePreviewNama(val) {
            const el = document.getElementById('preview-nama-text');
            if (el) el.innerText = val ? val : 'Nama Pengurus';
        }

        function updatePreviewNik(val) {
            const el = document.getElementById('preview-nik-text');
            if (el) el.innerText = val ? `NIK: ${val}` : 'NIK: 3201xxxxxxxxxxxx';
        }

        // Check if there was an old value selected before validation error
        @if(old('warga_id'))
            selectWarga({{ (int) old('warga_id') }});
        @endif
        @if(old('rt'))
            updatePreviewRt("{{ old('rt') }}");
        @endif
    </script>
    @include('layouts.auto-reload')
</body>
</html>
