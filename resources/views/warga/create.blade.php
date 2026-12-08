<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kepala Keluarga Baru - Sistem RT</title>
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

            <!-- Main Content Area (Full Screen Width) -->
            <main class="content-area p-5 w-full">
                <div class="w-full pb-10">
                    
                    <!-- Header Banner -->
                    <div class="bg-gradient-to-r from-indigo-600 to-violet-600 rounded-xl p-5 text-white shadow-md mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <a href="{{ url('/warga') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center text-white transition-all border border-white/20">
                                <i class="fas fa-arrow-left text-xs"></i>
                            </a>
                            <div>
                                <h1 class="text-lg font-bold text-white uppercase tracking-tight">Registrasi Kepala Keluarga & KK Baru</h1>
                                <p class="text-xs text-indigo-100 font-medium">Input data awal Kepala Keluarga untuk membuat grup Kartu Keluarga (KK) baru</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ url('/warga') }}" class="px-4 py-2 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg font-bold text-xs text-white border border-white/20 transition-all">
                                Batal
                            </a>
                            <button type="submit" form="form-create-kk" class="px-5 py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-lg font-bold text-xs uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
                                <i class="fas fa-save text-xs"></i> Simpan Kepala Keluarga
                            </button>
                        </div>
                    </div>

                    <!-- Form Layout -->
                    <form id="form-create-kk" action="{{ url('/warga/store') }}" method="POST" enctype="multipart/form-data" class="w-full">
                        @csrf
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 w-full">
                            
                            <!-- Left Column: Avatar & Live Preview (4 Cols) -->
                            <div class="lg:col-span-4 space-y-4">
                                
                                <!-- Foto Upload Card -->
                                <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 text-center">
                                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                            <i class="fas fa-camera text-indigo-600"></i> Pasfoto Kepala Keluarga
                                        </span>
                                        <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded text-[9px] font-extrabold">3x4 / 4x6</span>
                                    </div>
                                    
                                    <div class="relative w-32 h-40 mx-auto rounded-lg overflow-hidden bg-slate-50 border-2 border-dashed border-slate-300 flex items-center justify-center group cursor-pointer hover:border-indigo-500 transition-all">
                                        <img id="preview-photo" src="" class="absolute inset-0 w-full h-full object-cover hidden">
                                        <div id="placeholder-icon" class="text-center space-y-1 p-2 group-hover:scale-105 transition-transform">
                                            <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto text-lg">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                            </div>
                                            <p class="text-xs font-bold text-slate-700">Unggah Foto</p>
                                            <p class="text-[9px] text-slate-400">Klik pilih file</p>
                                        </div>
                                        <input type="file" name="photo" class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewAvatar(this)" accept="image/*">
                                    </div>
                                    
                                    <p class="text-[9.5px] font-medium text-slate-400 mt-3 italic">* Maksimal 2MB (JPG, PNG, WEBP)</p>
                                </div>

                                <!-- Digital Live Preview Badge Card -->
                                <div class="bg-slate-900 rounded-xl p-5 text-white shadow-md border border-slate-800">
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="text-[9px] font-bold tracking-widest uppercase text-indigo-400">PRATINJAU KEPALA KELUARGA</span>
                                        <div class="w-5 h-3 rounded bg-gradient-to-r from-amber-400 to-amber-500"></div>
                                    </div>
                                    
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-14 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-base text-indigo-400">
                                            <i class="fas fa-user-tie"></i>
                                        </div>
                                        <div>
                                            <span class="px-2 py-0.5 rounded text-[8px] font-bold uppercase tracking-wider bg-amber-500/20 text-amber-400 border border-amber-500/30">
                                                KEPALA KELUARGA
                                            </span>
                                            <h4 id="preview-nama-text" class="text-xs font-bold text-white uppercase mt-1 truncate">Nama Kepala Keluarga</h4>
                                            <p id="preview-nik-text" class="text-[9px] font-mono text-slate-400">NIK: 3201xxxxxxxxxxxx</p>
                                        </div>
                                    </div>

                                    <div class="mt-3 pt-2.5 border-t border-slate-800 flex items-center justify-between text-[9px] font-mono">
                                        <span class="text-slate-400" id="preview-rt-text">DOMISILI: RT 02 / RW 09</span>
                                        <span class="text-emerald-400 font-bold">AKUN KK BARU</span>
                                    </div>
                                </div>

                                <!-- Info Box -->
                                <div class="bg-indigo-50/80 border border-indigo-100 p-4 rounded-xl">
                                    <div class="flex items-center gap-2 mb-1.5 text-indigo-900">
                                        <i class="fas fa-info-circle text-indigo-600 text-sm"></i>
                                        <h4 class="text-xs font-bold uppercase tracking-wider">Tahap Registrasi Warga</h4>
                                    </div>
                                    <p class="text-xs text-indigo-950 leading-relaxed font-medium">
                                        Setelah data Kepala Keluarga disimpan, Anda dapat menambahkan Istri, Anak, atau Anggota Keluarga lainnya langsung melalui halaman Detail KK.
                                    </p>
                                </div>
                            </div>

                            <!-- Right Column: Form Fields (8 Cols) -->
                            <div class="lg:col-span-8 space-y-4">
                                
                                <!-- SECTION 1: Informasi Kartu Keluarga (KK) -->
                                <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                                    <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                                        <i class="fas fa-home text-indigo-600 text-sm"></i>
                                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">1. Informasi Kartu Keluarga (KK)</h3>
                                    </div>

                                    <!-- Baris 1: RT, RW, Blok, Nomor Rumah Terpisah -->
                                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-4">
                                        
                                        <!-- Dropdown RT -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Wilayah RT <span class="text-rose-500">*</span></label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-map-pin text-xs"></i>
                                                </div>
                                                <select name="rt" id="create_rt_select" onchange="onCreateRtChanged()" required class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="">Pilih RT</option>
                                                    @if(isset($masterRts) && $masterRts->count() > 0)
                                                        @foreach($masterRts as $mRt)
                                                            @php $mDigits = preg_replace('/\D/', '', $mRt->nama_rt); @endphp
                                                            <option value="{{ $mDigits }}" {{ (preg_replace('/\D/', '', old('rt', '02')) == $mDigits) ? 'selected' : '' }}>
                                                                {{ $mRt->nama_rt }}
                                                            </option>
                                                        @endforeach
                                                    @else
                                                        <option value="02" selected>RT 02</option>
                                                        <option value="04">RT 04</option>
                                                        <option value="05">RT 05</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Dropdown RW -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Wilayah RW <span class="text-rose-500">*</span></label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-map text-xs"></i>
                                                </div>
                                                <select name="rw" id="create_rw_select" onchange="onCreateRtChanged()" required class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    @if(isset($masterRws) && $masterRws->count() > 0)
                                                        @foreach($masterRws as $mRw)
                                                            @php $rwDigits = preg_replace('/\D/', '', $mRw->nama_rw); @endphp
                                                            <option value="{{ $rwDigits }}" {{ (preg_replace('/\D/', '', old('rw', '09')) == $rwDigits) ? 'selected' : '' }}>
                                                                {{ $mRw->nama_rw }}
                                                            </option>
                                                        @endforeach
                                                    @else
                                                        <option value="09" selected>RW 09</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Dropdown Blok (Otomatis Sesuai RT) -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Blok Rumah <span class="text-rose-500">*</span></label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-th-large text-xs"></i>
                                                </div>
                                                <select name="blok" id="create_blok_select" onchange="syncCreateHousePreview()" required class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="">Pilih Blok</option>
                                                    @php
                                                        $defRt = isset($masterRts) ? $masterRts->first(fn($r) => preg_replace('/\D/', '', $r->nama_rt) === preg_replace('/\D/', '', old('rt', '02'))) : null;
                                                        $initBloks = $defRt?->bloks ?? collect();
                                                    @endphp
                                                    @foreach($initBloks as $b)
                                                        @php $bClean = preg_replace('/^Blok\s+/i', '', trim($b->nama_blok)); @endphp
                                                        <option value="{{ $bClean }}" {{ (old('blok') == $bClean) ? 'selected' : '' }}>
                                                            {{ $bClean }} {{ $b->keterangan ? '('.$b->keterangan.')' : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Input Nomor Rumah (Angka Murni) -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Nomor Rumah <span class="text-rose-500">*</span></label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-hashtag text-xs"></i>
                                                </div>
                                                <input type="text" name="nomor_rumah" id="create_no_rumah" value="{{ preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim(old('nomor_rumah', ''))) }}" placeholder="Contoh: 10, 35, 01" required oninput="syncCreateHousePreview()" class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                            </div>
                                        </div>

                                    </div>

                                    <!-- Baris 2: Status Tempat Tinggal & Kategori Ekonomi -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                        <!-- Status Kepemilikan Rumah -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status Tempat Tinggal</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-building text-xs"></i>
                                                </div>
                                                <select name="residence_status" required class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="Tetap" selected>Rumah Sendiri (Tetap)</option>
                                                    <option value="Kontrak">Sewa / Kontrak</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Kategori Ekonomi -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kategori Warga</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-hand-holding-usd text-xs"></i>
                                                </div>
                                                <select name="status_ekonomi" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="Mampu" selected>Warga Mampu</option>
                                                    <option value="Kurang Mampu">Warga Kurang Mampu</option>
                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <!-- SECTION 2: Identitas Kepala Keluarga -->
                                <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                                    <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                                        <i class="fas fa-user-tie text-indigo-600 text-sm"></i>
                                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">2. Identitas Kepala Keluarga</h3>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        
                                        <!-- Nama Lengkap -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap Kepala Keluarga</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-user text-xs"></i>
                                                </div>
                                                <input type="text" id="input-nama" name="name" required placeholder="Contoh: Bpk. H. Bambang Subagyo" oninput="updatePreviewNama(this.value)" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800 placeholder:text-slate-300">
                                            </div>
                                        </div>

                                        <!-- NIK KTP -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">NIK KTP (16 Digit)</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-id-card text-xs"></i>
                                                </div>
                                                <input type="text" id="input-nik" name="nik" required maxlength="16" placeholder="3201xxxxxxxxxxxx" oninput="updatePreviewNik(this.value)" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800 placeholder:text-slate-300">
                                            </div>
                                        </div>

                                        <!-- Jenis Kelamin -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Kelamin</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-venus-mars text-xs"></i>
                                                </div>
                                                <select name="gender" required class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="L" selected>Laki-laki</option>
                                                    <option value="P">Perempuan</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Tanggal Lahir -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Lahir</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-calendar-alt text-xs"></i>
                                                </div>
                                                <input type="date" name="birthdate" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                            </div>
                                        </div>

                                        <!-- Agama -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Agama</label>
                                            <select name="religion" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 font-bold text-xs text-slate-800">
                                                <option value="Islam" selected>Islam</option>
                                                <option value="Kristen">Kristen Protestan</option>
                                                <option value="Katolik">Katolik</option>
                                                <option value="Hindu">Hindu</option>
                                                <option value="Buddha">Buddha</option>
                                                <option value="Khonghucu">Khonghucu</option>
                                            </select>
                                        </div>

                                        <!-- Pekerjaan -->
                                        <div class="space-y-1 group sm:col-span-2">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pekerjaan Utama</label>
                                            <input type="text" name="job" placeholder="Wiraswasta / Karyawan Swasta / PNS / DLL..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                        </div>

                                    </div>
                                </div>

                                <!-- SECTION 3: Kontak & Domisili RT -->
                                <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                                    <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                                        <i class="fas fa-address-book text-indigo-600 text-sm"></i>
                                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">3. Kontak & Domisili RT</h3>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                        
                                        <!-- Phone / WA -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Telepon / WhatsApp</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fab fa-whatsapp text-xs"></i>
                                                </div>
                                                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800 placeholder:text-slate-300">
                                            </div>
                                        </div>

                                        <!-- No. Rumah / Blok (Otomatis Terisi) -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Rumah / Blok (Gabungan Otomatis)</label>
                                            <input type="text" name="house_number" id="create_preview_house_number" readonly value="{{ old('house_number') }}" class="w-full px-3 py-2 bg-slate-100 border border-slate-200 rounded-lg outline-none font-bold text-xs text-slate-600 cursor-not-allowed">
                                        </div>

                                    </div>

                                    <div class="space-y-1 group">
                                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Jalan & Keterangan Domisili</label>
                                        <textarea name="address" rows="2" placeholder="Jl. Mawar Raya No. 02, RT 02 / RW 09..." class="w-full p-3 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-medium text-xs text-slate-800 placeholder:text-slate-300">{{ old('address') }}</textarea>
                                    </div>
                                </div>

                                <!-- SECTION 4: Akun Login Portal Warga (Wajib) -->
                                <div class="bg-gradient-to-br from-white to-indigo-50/40 rounded-xl p-5 shadow-sm border border-indigo-100">
                                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-indigo-100/80">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-md bg-indigo-600 text-white flex items-center justify-center text-xs shadow-sm">
                                                <i class="fas fa-key"></i>
                                            </div>
                                            <div>
                                                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">4. Akun Login Portal Warga</h3>
                                                <p class="text-[10px] text-slate-500">Akses login warga untuk Layanan Mandiri, Pengajuan Surat, & Info Tagihan</p>
                                            </div>
                                        </div>
                                        <span class="px-2 py-0.5 bg-rose-100 text-rose-700 rounded text-[9px] font-black uppercase tracking-wider">Wajib Login</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <!-- Email Warga (Wajib) -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-700 uppercase tracking-wider flex items-center justify-between">
                                                <span>Alamat Email Warga <span class="text-rose-600 font-black">*</span></span>
                                                <span class="text-[9px] text-indigo-600 font-bold lowercase">wajib untuk login</span>
                                            </label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-envelope text-xs"></i>
                                                </div>
                                                <input type="email" name="email" value="{{ old('email') }}" required placeholder="warga@email.com" class="w-full pl-9 pr-3 py-2 bg-white border @error('email') border-rose-500 @else border-slate-200 @enderror rounded-lg outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 font-bold text-xs text-slate-800 placeholder:text-slate-300 transition-all">
                                            </div>
                                            @error('email')
                                                <p class="text-[10px] text-rose-500 font-semibold mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <!-- Password Warga -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-700 uppercase tracking-wider flex items-center justify-between">
                                                <span>Kata Sandi Login</span>
                                                <span class="text-[9px] text-slate-400 font-normal">min. 8 karakter</span>
                                            </label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-lock text-xs"></i>
                                                </div>
                                                <input type="password" name="password" placeholder="Otomatis Tanggal Lahir (cth: 14051978)" class="w-full pl-9 pr-3 py-2 bg-white border @error('password') border-rose-500 @else border-slate-200 @enderror rounded-lg outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 font-bold text-xs text-slate-800 placeholder:text-slate-300 transition-all">
                                            </div>
                                            @error('password')
                                                <p class="text-[10px] text-rose-500 font-semibold mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3 p-2.5 bg-indigo-50/60 rounded-lg border border-indigo-100/80 flex items-start gap-2 text-[10px] text-indigo-900 leading-relaxed">
                                        <i class="fas fa-info-circle text-indigo-600 mt-0.5 shrink-0"></i>
                                        <span>Alamat email <strong>wajib diisi</strong> untuk akses portal warga. Jika kolom kata sandi tidak diisi khusus, kata sandi default otomatis menggunakan <strong>Tanggal Lahir (contoh: 14051978)</strong> tanpa spasi atau tanda hubung.</span>
                                    </div>
                                </div>

                                <!-- Action Buttons Banner -->
                                <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-200 flex items-center justify-between gap-3">
                                    <a href="{{ url('/warga') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-lg font-bold text-xs hover:bg-slate-200 transition-colors flex items-center gap-2">
                                        <i class="fas fa-times"></i> Batal & Kembali
                                    </a>
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-bold text-xs shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2 uppercase tracking-wider">
                                        <i class="fas fa-check-circle"></i> Simpan Kepala Keluarga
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
        const masterRtsData = @json($masterRts ?? []);
        let createSelectedBlok = @json(old('blok', ''));

        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('preview-photo');
                    const placeholder = document.getElementById('placeholder-icon');
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function updatePreviewNama(val) {
            const el = document.getElementById('preview-nama-text');
            if (el) el.innerText = val ? val : 'Nama Kepala Keluarga';
        }

        function updatePreviewNik(val) {
            const el = document.getElementById('preview-nik-text');
            if (el) el.innerText = val ? `NIK: ${val}` : 'NIK: 3201xxxxxxxxxxxx';
        }

        function onCreateRtChanged() {
            const rtSelect = document.getElementById('create_rt_select');
            const rwSelect = document.getElementById('create_rw_select');
            const blokSelect = document.getElementById('create_blok_select');
            const rtText = document.getElementById('preview-rt-text');

            if (rtSelect && rwSelect && rtText) {
                const rt = (rtSelect.value || '02').replace(/\D/g, '').padStart(2, '0');
                const rw = (rwSelect.value || '09').replace(/\D/g, '').padStart(2, '0');
                rtText.innerText = `DOMISILI: RT ${rt} / RW ${rw}`;
            }

            if (!rtSelect || !blokSelect) return;

            const selectedRt = (rtSelect.value || '').replace(/\D/g, '');
            const rtObj = masterRtsData.find(item => item.nama_rt.replace(/\D/g, '') === selectedRt);

            blokSelect.innerHTML = '<option value="">Pilih Blok</option>';

            if (rtObj && rtObj.bloks && rtObj.bloks.length > 0) {
                rtObj.bloks.forEach(b => {
                    const cleanCode = b.nama_blok.replace(/^Blok\s+/i, '').trim();
                    const opt = document.createElement('option');
                    opt.value = cleanCode;
                    opt.textContent = cleanCode + (b.keterangan ? ` (${b.keterangan})` : '');
                    if (createSelectedBlok && cleanCode.toUpperCase() === createSelectedBlok.toUpperCase()) {
                        opt.selected = true;
                    }
                    blokSelect.appendChild(opt);
                });
            }

            syncCreateHousePreview();
        }

        function syncCreateHousePreview() {
            const blokEl = document.getElementById('create_blok_select');
            const noEl = document.getElementById('create_no_rumah');
            const previewHouseEl = document.getElementById('create_preview_house_number');
            if (blokEl && blokEl.value) {
                createSelectedBlok = blokEl.value;
            }
            if (previewHouseEl && blokEl && noEl) {
                const b = blokEl.value ? blokEl.value.trim() : '';
                const n = noEl.value ? noEl.value.trim().replace(/^(?:no\.?|nomor)\s*/i, '') : '';
                previewHouseEl.value = (b && n) ? `${b} No. ${n}` : (b || (n ? `No. ${n}` : ''));
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const blokSelect = document.getElementById('create_blok_select');
            if (blokSelect && blokSelect.options.length <= 1) {
                onCreateRtChanged();
            }
            syncCreateHousePreview();
        });
    </script>
    @include('layouts.auto-reload')
</body>
</html>
