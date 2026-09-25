<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kepala Keluarga - Sistem RT</title>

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
                                <h1 class="text-lg font-bold text-white uppercase tracking-tight">Edit Data Kepala Keluarga & KK</h1>
                                <p class="text-xs text-indigo-100 font-medium">Perbarui rincian data Kepala Keluarga dan informasi Kartu Keluarga (KK)</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ url('/warga') }}" class="px-4 py-2 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg font-bold text-xs text-white border border-white/20 transition-all">
                                Batal
                            </a>
                            <button type="submit" form="form-edit-kk" class="px-5 py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-lg font-bold text-xs uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
                                <i class="fas fa-save text-xs"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>

                    <!-- Form Layout -->
                    <form id="form-edit-kk" action="{{ route('warga.update', $warga->id) }}" method="POST" enctype="multipart/form-data" class="w-full">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 w-full">
                            
                            <!-- Left Column: Avatar & Live Preview (4 Cols) -->
                            <div class="lg:col-span-4 space-y-4">
                                
                                <!-- Foto Upload Card -->
                                <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 text-center">
                                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                            <i class="fas fa-camera text-indigo-600"></i> Ubah Pasfoto
                                        </span>
                                        <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded text-[9px] font-extrabold">3x4 / 4x6</span>
                                    </div>
                                    
                                    <div class="relative w-32 h-40 mx-auto rounded-lg overflow-hidden bg-slate-50 border-2 border-dashed border-indigo-300 flex items-center justify-center group cursor-pointer hover:border-indigo-500 transition-all">
                                        @if($warga->photo)
                                            <img id="preview-photo" src="{{ asset('storage/' . $warga->photo) }}" class="absolute inset-0 w-full h-full object-cover">
                                        @else
                                            <div id="preview-placeholder" class="text-slate-400 flex flex-col items-center">
                                                <i class="fas fa-user text-3xl mb-1"></i>
                                                <span class="text-[10px] font-semibold">Unggah Foto</span>
                                            </div>
                                            <img id="preview-photo" class="absolute inset-0 w-full h-full object-cover hidden">
                                        @endif
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold gap-1">
                                            <i class="fas fa-camera"></i> Ganti Foto
                                        </div>
                                        <input type="file" name="photo" class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewAvatar(this)" accept="image/*">
                                    </div>
                                    
                                    <p class="text-[9.5px] font-medium text-slate-400 mt-3 italic">* Maksimal 2MB (JPG, PNG, WEBP)</p>
                                </div>

                                <!-- Digital Live Preview Badge Card -->
                                <div class="bg-slate-900 rounded-xl p-5 text-white shadow-md border border-slate-800">
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="text-[9px] font-bold tracking-widest uppercase text-indigo-400">PRATINJAU {{ $warga->is_head_of_family ? 'KEPALA KELUARGA' : 'ANGGOTA KELUARGA' }}</span>
                                        <div class="w-5 h-3 rounded bg-gradient-to-r from-amber-400 to-amber-500"></div>
                                    </div>
                                    
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-14 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-base text-indigo-400">
                                            <i class="fas fa-user-tie"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="px-2 py-0.5 rounded text-[8px] font-bold uppercase tracking-wider bg-amber-500/20 text-amber-400 border border-amber-500/30">
                                                    {{ strtoupper($warga->relation ?? 'KEPALA KELUARGA') }}
                                                </span>
                                                <span id="preview-rt-badge" class="px-2 py-0.5 rounded text-[8px] font-bold uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                                    {{ $warga->kartuKeluarga?->rt_rw ?? 'RT 02 / RW 09' }}
                                                </span>
                                            </div>
                                            <h4 id="preview-nama-text" class="text-xs font-bold text-white uppercase mt-1 truncate">{{ $warga->name }}</h4>
                                            <p id="preview-nik-text" class="text-[9px] font-mono text-slate-400">NIK: {{ $warga->nik }}</p>
                                        </div>
                                    </div>

                                    <div class="mt-3 pt-2.5 border-t border-slate-800 flex items-center justify-between text-[9px] font-mono">
                                        <span class="text-slate-400">STATUS: TERDAFTAR</span>
                                        <span class="text-emerald-400 font-bold">MODE EDIT</span>
                                    </div>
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

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                        
                                        <!-- Wilayah RT / RW -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Wilayah RT / RW</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-map-location-dot text-xs"></i>
                                                </div>
                                                <select name="rt_rw" id="input-rt-rw" onchange="updatePreviewRt(this.value)" required class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    @php 
                                                        $currentRtRw = old('rt_rw', $warga->kartuKeluarga?->rt_rw ?? 'RT 02 / RW 09');
                                                    @endphp
                                                    @if(isset($masterRts) && $masterRts->count() > 0)
                                                        @foreach($masterRts as $mRt)
                                                            @if(isset($masterRws) && $masterRws->count() > 0)
                                                                @foreach($masterRws as $mRw)
                                                                    @php $rtVal = $mRt->nama_rt . ' / ' . $mRw->nama_rw; @endphp
                                                                    <option value="{{ $rtVal }}" {{ (strtoupper(trim($currentRtRw)) == strtoupper(trim($rtVal)) || ($mRt->nama_rt == 'RT 02' && !$currentRtRw)) ? 'selected' : '' }}>
                                                                        {{ $rtVal }}
                                                                    </option>
                                                                @endforeach
                                                            @else
                                                                @php $rtVal = $mRt->nama_rt . ' / RW 09'; @endphp
                                                                <option value="{{ $rtVal }}" {{ (strtoupper(trim($currentRtRw)) == strtoupper(trim($rtVal)) || ($mRt->nama_rt == 'RT 02' && !$currentRtRw)) ? 'selected' : '' }}>
                                                                    {{ $rtVal }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    @else
                                                        <option value="RT 02 / RW 09" selected>RT 02 / RW 09</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Status Kepemilikan Rumah -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status Tempat Tinggal</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-building text-xs"></i>
                                                </div>
                                                <select name="residence_status" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="Tetap" {{ old('residence_status', $warga->kartuKeluarga?->residence_status ?? 'Tetap') == 'Tetap' ? 'selected' : '' }}>Rumah Sendiri (Tetap)</option>
                                                    <option value="Kontrak" {{ old('residence_status', $warga->kartuKeluarga?->residence_status) == 'Kontrak' ? 'selected' : '' }}>Sewa / Kontrak</option>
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
                                                    <option value="Mampu" {{ old('status_ekonomi', $warga->kartuKeluarga?->status_ekonomi) != 'Kurang Mampu' ? 'selected' : '' }}>Warga Mampu</option>
                                                    <option value="Kurang Mampu" {{ old('status_ekonomi', $warga->kartuKeluarga?->status_ekonomi) == 'Kurang Mampu' ? 'selected' : '' }}>Warga Kurang Mampu</option>
                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <!-- SECTION 2: Identitas Kepala Keluarga -->
                                <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                                    <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                                        <i class="fas fa-user-tie text-indigo-600 text-sm"></i>
                                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">2. Identitas Warga</h3>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        
                                        <!-- Nama Lengkap -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-user text-xs"></i>
                                                </div>
                                                <input type="text" id="input-nama" name="name" required value="{{ old('name', $warga->name) }}" oninput="updatePreviewNama(this.value)" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                            </div>
                                        </div>

                                        <!-- NIK KTP -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">NIK KTP (16 Digit)</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-id-card text-xs"></i>
                                                </div>
                                                <input type="text" id="input-nik" name="nik" required maxlength="16" value="{{ old('nik', $warga->nik) }}" oninput="updatePreviewNik(this.value)" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                            </div>
                                        </div>

                                        <!-- Jenis Kelamin -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Kelamin</label>
                                            <select name="gender" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 font-bold text-xs text-slate-800">
                                                <option value="L" {{ old('gender', $warga->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="P" {{ old('gender', $warga->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                        </div>

                                        <!-- Tanggal Lahir -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Lahir</label>
                                            <input type="date" name="birthdate" value="{{ old('birthdate', $warga->birthdate ? \Carbon\Carbon::parse($warga->birthdate)->format('Y-m-d') : '') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 font-bold text-xs text-slate-800">
                                        </div>

                                        <!-- Agama -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Agama</label>
                                            <select name="religion" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 font-bold text-xs text-slate-800">
                                                <option value="Islam" {{ old('religion', $warga->religion) == 'Islam' ? 'selected' : '' }}>Islam</option>
                                                <option value="Kristen" {{ old('religion', $warga->religion) == 'Kristen' ? 'selected' : '' }}>Kristen Protestan</option>
                                                <option value="Katolik" {{ old('religion', $warga->religion) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                                <option value="Hindu" {{ old('religion', $warga->religion) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                                <option value="Buddha" {{ old('religion', $warga->religion) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                                <option value="Khonghucu" {{ old('religion', $warga->religion) == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                                            </select>
                                        </div>

                                        <!-- Pekerjaan -->
                                        <div class="space-y-1 group sm:col-span-2">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pekerjaan Utama</label>
                                            <input type="text" name="job" value="{{ old('job', $warga->job) }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 font-bold text-xs text-slate-800">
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
                                            <input type="text" name="phone" value="{{ old('phone', $warga->phone) }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 font-bold text-xs text-slate-800">
                                        </div>

                                        <!-- No. Rumah / Blok -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Rumah / Blok</label>
                                            <input type="text" name="house_number" value="{{ old('house_number', $warga->kartuKeluarga?->house_number ?? $warga->house_number) }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 font-bold text-xs text-slate-800">
                                        </div>

                                    </div>

                                    <div class="space-y-1 group">
                                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Jalan & Keterangan Domisili</label>
                                        <textarea name="address" rows="2" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 font-medium text-xs text-slate-800">{{ old('address', $warga->kartuKeluarga?->address ?? $warga->address) }}</textarea>
                                    </div>
                                </div>

                                <!-- SECTION 4: Akun Login Portal Warga -->
                                <div class="bg-gradient-to-br from-white to-indigo-50/40 rounded-xl p-5 shadow-sm border border-indigo-100">
                                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-indigo-100/80">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-md bg-indigo-600 text-white flex items-center justify-center text-xs shadow-sm">
                                                <i class="fas fa-key"></i>
                                            </div>
                                            <div>
                                                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">4. Akun Login Portal Warga</h3>
                                                <p class="text-[10px] text-slate-500">Akun login untuk mengakses Layanan Mandiri Warga & Pengajuan Surat</p>
                                            </div>
                                        </div>
                                        @if($warga->user)
                                            <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded text-[9px] font-black uppercase tracking-wider">Akun Aktif</span>
                                        @else
                                            <span class="px-2 py-0.5 bg-rose-100 text-rose-700 rounded text-[9px] font-black uppercase tracking-wider">Wajib Login</span>
                                        @endif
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
                                                <input type="email" name="email" value="{{ old('email', $warga->user?->email) }}" required placeholder="warga@email.com" class="w-full pl-9 pr-3 py-2 bg-white border @error('email') border-rose-500 @else border-slate-200 @enderror rounded-lg outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 font-bold text-xs text-slate-800 placeholder:text-slate-300 transition-all">
                                            </div>
                                            @error('email')
                                                <p class="text-[10px] text-rose-500 font-semibold mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <!-- Password Warga -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-700 uppercase tracking-wider flex items-center justify-between">
                                                <span>Ubah Kata Sandi</span>
                                                <span class="text-[9px] text-slate-400 font-normal">min. 8 karakter</span>
                                            </label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-lock text-xs"></i>
                                                </div>
                                                <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full pl-9 pr-3 py-2 bg-white border @error('password') border-rose-500 @else border-slate-200 @enderror rounded-lg outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 font-bold text-xs text-slate-800 placeholder:text-slate-300 transition-all">
                                            </div>
                                            @error('password')
                                                <p class="text-[10px] text-rose-500 font-semibold mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3 p-2.5 bg-indigo-50/60 rounded-lg border border-indigo-100/80 flex items-start gap-2 text-[10px] text-indigo-900 leading-relaxed">
                                        <i class="fas fa-info-circle text-indigo-600 mt-0.5 shrink-0"></i>
                                        <span>Alamat email <strong>wajib diisi</strong> untuk akun portal login warga. Jika akun baru dibuat dan kata sandi dikosongkan, kata sandi awal disetel otomatis dari <strong>Tanggal Lahir (contoh: 14051978)</strong> tanpa spasi.</span>
                                    </div>
                                </div>

                                <!-- Action Buttons Banner -->
                                <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-200 flex items-center justify-between gap-3">
                                    <a href="{{ url('/warga') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-lg font-bold text-xs hover:bg-slate-200 transition-colors flex items-center gap-2">
                                        <i class="fas fa-times"></i> Batal & Kembali
                                    </a>
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-bold text-xs shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2 uppercase tracking-wider">
                                        <i class="fas fa-save"></i> Simpan Perubahan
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
                    if (preview) {
                        preview.src = e.target.result;
                        preview.classList.remove('hidden');
                    }
                    const ph = document.getElementById('preview-placeholder');
                    if (ph) ph.classList.add('hidden');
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

        function updatePreviewRt(val) {
            const el = document.getElementById('preview-rt-badge');
            if (el) el.innerText = val ? val : 'RT 02 / RW 09';
        }
    </script>
    @include('layouts.auto-reload')
</body>
</html>
