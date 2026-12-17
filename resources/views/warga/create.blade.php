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

                                    <!-- Baris 1: Pilih Rumah dari Master Rumah (searchable) -->
                                    <div class="space-y-3 mb-4">
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Rumah / Unit (Master Rumah) <span class="text-rose-500">*</span></label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 z-10">
                                                    <i class="fas fa-house-chimney text-xs"></i>
                                                </div>
                                                <input type="search" id="house_search" autocomplete="off" readonly
                                                    placeholder="Ketik blok / no rumah / kode unit, mis. E4 atau E4/01"
                                                    oninput="filterHouseOptions(this.value)" onfocus="this.removeAttribute('readonly'); openHouseList()"
                                                    class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800 placeholder:text-slate-300">
                                                <input type="hidden" name="house_id" id="house_id" value="{{ old('house_id') }}" required>

                                                <div id="house_options" class="hidden absolute z-30 mt-1 w-full max-h-60 overflow-y-auto bg-white border border-slate-200 rounded-lg shadow-lg">
                                                    @forelse($houses as $houseOption)
                                                        <button type="button"
                                                            class="house-option w-full text-left px-3 py-2 hover:bg-indigo-50 border-b border-slate-100 last:border-0"
                                                            data-id="{{ $houseOption->id }}"
                                                            data-label="{{ $houseOption->address_label }}"
                                                            data-search="{{ strtoupper($houseOption->blok . ' ' . $houseOption->no_rumah . ' ' . $houseOption->username . ' RT ' . $houseOption->rt) }}"
                                                            onclick="selectHouseOption(this)">
                                                            <span class="block text-[11px] font-bold text-slate-800">{{ $houseOption->address_label }}</span>
                                                            <span class="block text-[10px] text-slate-500 font-medium">
                                                                Login {{ $houseOption->username }} &middot; {{ $houseOption->occupancy_label }}
                                                                @if($houseOption->owner) &middot; Pemilik: {{ $houseOption->owner->name }} @endif
                                                            </span>
                                                        </button>
                                                    @empty
                                                        <p class="px-3 py-3 text-[11px] text-slate-400 font-semibold">Belum ada unit di Master Rumah. Tambahkan unit terlebih dahulu.</p>
                                                    @endforelse
                                                </div>
                                            </div>
                                            <p class="text-[9.5px] text-slate-400 font-medium">Alamat (RT, RW, Blok, No. Rumah) otomatis mengikuti unit yang dipilih.</p>
                                            @error('house_id')
                                                <p class="text-[10px] text-rose-500 font-semibold mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                            <div class="space-y-1 group">
                                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Peran Warga</label>
                                                <select name="occupancy_role" id="create_occupancy_role" onchange="syncTenantFields()"
                                                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="PEMILIK" {{ old('occupancy_role') === 'PEMILIK' ? 'selected' : '' }}>Pemilik</option>
                                                    <option value="PENYEWA" {{ old('occupancy_role') === 'PENYEWA' ? 'selected' : '' }}>Penyewa</option>
                                                </select>
                                            </div>

                                            <div class="space-y-1 group">
                                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Tanggal Mulai Menetap</label>
                                                <input type="date" name="start_date" id="create_start_date" value="{{ old('start_date') }}"
                                                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                <p id="start_date_hint" class="text-[9.5px] text-slate-400 font-medium">Opsional untuk pemilik.</p>
                                            </div>

                                            <div class="space-y-1 group">
                                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Kategori Unit</label>
                                                <select name="residency_category"
                                                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="REGULER" {{ old('residency_category') === 'REGULER' ? 'selected' : '' }}>Reguler</option>
                                                    <option value="NON_REGULER" {{ old('residency_category') === 'NON_REGULER' ? 'selected' : '' }}>Non Reguler</option>
                                                </select>
                                            </div>
                                        </div>

                                        <label class="flex items-start gap-2.5 bg-violet-50 border border-violet-200 rounded-lg p-3 cursor-pointer">
                                            <input type="checkbox" name="is_primary_home" value="1" {{ old('is_primary_home') ? 'checked' : '' }}
                                                class="mt-0.5 w-4 h-4 rounded border-violet-300 text-violet-600 focus:ring-violet-500">
                                            <span>
                                                <span class="block text-[11px] font-black text-violet-900 uppercase tracking-wider">Jadikan Rumah Utama (Pemilik)</span>
                                                <span class="block text-[10px] text-violet-700 font-medium leading-snug">Pemilik dengan beberapa rumah cukup login sekali lewat unit ini untuk memantau seluruh propertinya.</span>
                                            </span>
                                        </label>
                                    </div>

                                    <!-- Baris 2: Status Tempat Tinggal & Kategori Warga -->
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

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

                                        <!-- Mulai Kewajiban Iuran -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Mulai Tagihan Iuran</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-calendar-check text-xs"></i>
                                                </div>
                                                <input type="month" name="billing_start_date" value="{{ old('billing_start_date') }}" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                            </div>
                                            <p class="text-[9.5px] text-slate-400 font-medium">Kosongkan bila ikut periode awal program iuran.</p>
                                        </div>

                                        <!-- Kategori Warga -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kategori Warga</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-hand-holding-usd text-xs"></i>
                                                </div>
                                                <select name="status_ekonomi" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="Regular" selected>Warga Regular</option>
                                                    <option value="Non Reguler">Warga Non Reguler</option>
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

                                        <!-- Rumah terpilih (otomatis dari Master Rumah) -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Rumah Terpilih</label>
                                            <input type="text" id="create_preview_house_number" readonly value="" class="w-full px-3 py-2 bg-slate-100 border border-slate-200 rounded-lg outline-none font-bold text-xs text-slate-600 cursor-not-allowed">
                                        </div>

                                    </div>

                                    <div class="space-y-1 group">
                                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Jalan & Keterangan Domisili</label>
                                        <textarea name="address" rows="2" placeholder="Jl. Mawar Raya No. 02, RT 02 / RW 09..." class="w-full p-3 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-medium text-xs text-slate-800 placeholder:text-slate-300">{{ old('address') }}</textarea>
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

        // ===== Dropdown pencarian Master Rumah =====
        function openHouseList() {
            document.getElementById('house_options')?.classList.remove('hidden');
        }

        function filterHouseOptions(keyword) {
            const term = (keyword || '').trim().toUpperCase();
            const list = document.getElementById('house_options');
            if (!list) return;

            list.classList.remove('hidden');

            list.querySelectorAll('.house-option').forEach(option => {
                const haystack = option.dataset.search || '';
                option.style.display = haystack.includes(term) ? '' : 'none';
            });
        }

        function selectHouseOption(option) {
            const id = option.dataset.id;
            const label = option.dataset.label;

            document.getElementById('house_id').value = id;
            document.getElementById('house_search').value = label;

            const preview = document.getElementById('create_preview_house_number');
            if (preview) preview.value = label;

            // Sinkronkan pratinjau domisili dari label unit (… (RT 02 / RW 09)).
            const rtText = document.getElementById('preview-rt-text');
            const match = label.match(/\(RT (\d+) \/ RW (\d+)\)/);
            if (rtText && match) {
                rtText.innerText = `DOMISILI: RT ${match[1]} / RW ${match[2]}`;
            }

            document.getElementById('house_options')?.classList.add('hidden');
        }

        /**
         * Penentuan PENYEWA mewajibkan Tanggal Mulai Menetap.
         */
        function syncTenantFields() {
            const role = document.getElementById('create_occupancy_role')?.value;
            const startDate = document.getElementById('create_start_date');
            const hint = document.getElementById('start_date_hint');
            if (!startDate || !hint) return;

            const isTenant = role === 'PENYEWA';
            startDate.required = isTenant;
            hint.textContent = isTenant
                ? 'Wajib: rumah otomatis TERISI, login aktif, password direset.'
                : 'Opsional untuk pemilik.';
            hint.classList.toggle('text-rose-600', isTenant);
        }

        document.addEventListener('DOMContentLoaded', function () {
            syncTenantFields();

            const search = document.getElementById('house_search');
            if (search) {
                const initialLabel = search.value;
                if (initialLabel) {
                    const preview = document.getElementById('create_preview_house_number');
                    if (preview) preview.value = initialLabel;
                }
            }

            // Tutup daftar rumah saat klik di luar area dropdown.
            document.addEventListener('click', function (event) {
                const list = document.getElementById('house_options');
                const search = document.getElementById('house_search');
                if (!list || !search) return;
                if (!list.contains(event.target) && event.target !== search) {
                    list.classList.add('hidden');
                }
            });
        });
    </script>
    @include('layouts.auto-reload')
</body>
</html>
