<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota Keluarga - Sistem RT</title>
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
                            <a href="{{ route('warga.show', $kk->id) }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center text-white transition-all border border-white/20">
                                <i class="fas fa-arrow-left text-xs"></i>
                            </a>
                            <div>
                                <span class="px-2.5 py-0.5 bg-amber-400 text-slate-900 rounded text-[9px] font-black uppercase tracking-wider">
                                    KEPALA KELUARGA: {{ $kk->kepalaKeluarga?->name ?? 'Warga' }} (NIK: {{ $kk->kepalaKeluarga?->nik ?? '-' }})
                                </span>
                                <h1 class="text-lg font-bold text-white uppercase tracking-tight mt-1">Tambah Anggota Keluarga Baru</h1>
                                <p class="text-xs text-indigo-100 font-medium">Menambahkan Istri, Anak, atau Anggota Keluarga untuk Keluarga {{ $kk->kepalaKeluarga?->name }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('warga.show', $kk->id) }}" class="px-4 py-2 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg font-bold text-xs text-white border border-white/20 transition-all">
                                Batal
                            </a>
                            <button type="submit" form="form-add-member" class="px-5 py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-lg font-bold text-xs uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
                                <i class="fas fa-save text-xs"></i> Simpan Anggota
                            </button>
                        </div>
                    </div>

                    <!-- Form Layout -->
                    <form id="form-add-member" action="{{ route('warga.store-member', $kk->id) }}" method="POST" enctype="multipart/form-data" class="w-full">
                        @csrf
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 w-full">
                            
                            <!-- Left Column: Avatar & Live Preview (4 Cols) -->
                            <div class="lg:col-span-4 space-y-4">
                                
                                <!-- Foto Upload Card -->
                                <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 text-center">
                                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                            <i class="fas fa-camera text-indigo-600"></i> Pasfoto Anggota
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

                                <!-- Live Preview Badge Card -->
                                <div class="bg-slate-900 rounded-xl p-5 text-white shadow-md border border-slate-800">
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="text-[9px] font-bold tracking-widest uppercase text-indigo-400">PRATINJAU ANGGOTA</span>
                                        <div class="w-5 h-3 rounded bg-gradient-to-r from-blue-400 to-indigo-500"></div>
                                    </div>
                                    
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-14 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-base text-indigo-400">
                                            <i class="fas fa-user-plus"></i>
                                        </div>
                                        <div>
                                            <span id="preview-hubungan-badge" class="px-2 py-0.5 rounded text-[8px] font-bold uppercase tracking-wider bg-indigo-500/20 text-indigo-400 border border-indigo-500/30">
                                                ANAK
                                            </span>
                                            <h4 id="preview-nama-text" class="text-xs font-bold text-white uppercase mt-1 truncate">Nama Anggota</h4>
                                            <p id="preview-nik-text" class="text-[9px] font-mono text-slate-400">NIK: 3201xxxxxxxxxxxx</p>
                                        </div>
                                    </div>

                                    <div class="mt-3 pt-2.5 border-t border-slate-800 flex items-center justify-between text-[9px] font-mono">
                                        <span class="text-slate-400">KK: KELUARGA BAMBANG</span>
                                        <span class="text-emerald-400 font-bold">READY</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Form Fields (8 Cols) -->
                            <div class="lg:col-span-8 space-y-4">
                                
                                <!-- SECTION 1: Detail Anggota Keluarga -->
                                <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                                    <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                                        <i class="fas fa-user font-bold text-indigo-600 text-sm"></i>
                                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Identitas Anggota Keluarga Baru</h3>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        
                                        <!-- Hubungan Dalam Keluarga -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Hubungan Dalam Keluarga</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-users-cog text-xs"></i>
                                                </div>
                                                <select id="input-hubungan" name="relation" required onchange="updatePreviewHubungan(this.value)" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="Istri">Istri</option>
                                                    <option value="Anak" selected>Anak</option>
                                                    <option value="Orang Tua">Orang Tua / Mertua</option>
                                                    <option value="Lainnya">Lainnya</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Nama Lengkap -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap Anggota Keluarga</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-user text-xs"></i>
                                                </div>
                                                <input type="text" id="input-nama" name="name" required oninput="updatePreviewNama(this.value)" placeholder="Nama lengkap sesuai KTP..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800 placeholder:text-slate-300">
                                            </div>
                                        </div>

                                        <!-- NIK KTP -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">NIK KTP (16 Digit)</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-id-card text-xs"></i>
                                                </div>
                                                <input type="text" id="input-nik" name="nik" required maxlength="16" oninput="updatePreviewNik(this.value)" placeholder="3201xxxxxxxxxxxx" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800 placeholder:text-slate-300">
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
                                                    <option value="L">Laki-laki</option>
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
                                            </select>
                                        </div>

                                        <!-- Pekerjaan / Status -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pekerjaan / Status</label>
                                            <input type="text" name="job" placeholder="Pelajar / Mahasiswa / Ibu Rumah Tangga / DLL..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                        </div>

                                        <!-- No HP / WA -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. HP / WA (Opsional)</label>
                                            <input type="text" name="phone" placeholder="08xxxxxxxxxx" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                        </div>

                                    </div>
                                </div>

                                <!-- SECTION 2: Akun Login Portal Warga (Opsional) -->
                                <div class="bg-gradient-to-br from-white to-indigo-50/40 rounded-xl p-5 shadow-sm border border-indigo-100">
                                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-indigo-100/80">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-md bg-indigo-600 text-white flex items-center justify-center text-xs shadow-sm">
                                                <i class="fas fa-key"></i>
                                            </div>
                                            <div>
                                                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">2. Akun Login Portal Warga</h3>
                                                <p class="text-[10px] text-slate-500">Opsional jika anggota keluarga ingin memiliki akun mandiri</p>
                                            </div>
                                        </div>
                                        <span class="px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded text-[9px] font-black uppercase tracking-wider">Opsional</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <!-- Email Warga -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider flex items-center justify-between">
                                                <span>Alamat Email</span>
                                                <span class="text-[9px] text-indigo-600 font-semibold lowercase">untuk login</span>
                                            </label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-envelope text-xs"></i>
                                                </div>
                                                <input type="email" name="email" value="{{ old('email') }}" placeholder="anggota@email.com" class="w-full pl-9 pr-3 py-2 bg-white border @error('email') border-rose-500 @else border-slate-200 @enderror rounded-lg outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 font-bold text-xs text-slate-800 placeholder:text-slate-300 transition-all">
                                            </div>
                                            @error('email')
                                                <p class="text-[10px] text-rose-500 font-semibold mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <!-- Password Warga -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider flex items-center justify-between">
                                                <span>Kata Sandi Login</span>
                                                <span class="text-[9px] text-slate-400 font-normal">min. 8 karakter</span>
                                            </label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-lock text-xs"></i>
                                                </div>
                                                <input type="password" name="password" placeholder="Otomatis NIK jika kosong" class="w-full pl-9 pr-3 py-2 bg-white border @error('password') border-rose-500 @else border-slate-200 @enderror rounded-lg outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 font-bold text-xs text-slate-800 placeholder:text-slate-300 transition-all">
                                            </div>
                                            @error('password')
                                                <p class="text-[10px] text-rose-500 font-semibold mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons Banner -->
                                <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-200 flex items-center justify-between gap-3">
                                    <a href="{{ route('warga.show', $kk->id) }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-lg font-bold text-xs hover:bg-slate-200 transition-colors flex items-center gap-2">
                                        <i class="fas fa-times"></i> Batal & Kembali
                                    </a>
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-bold text-xs shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2 uppercase tracking-wider">
                                        <i class="fas fa-check-circle"></i> Simpan Anggota Keluarga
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

        function updatePreviewHubungan(val) {
            const badge = document.getElementById('preview-hubungan-badge');
            if (badge && val) badge.innerText = val.toUpperCase();
        }

        function updatePreviewNama(val) {
            const el = document.getElementById('preview-nama-text');
            if (el) el.innerText = val ? val : 'Nama Anggota';
        }

        function updatePreviewNik(val) {
            const el = document.getElementById('preview-nik-text');
            if (el) el.innerText = val ? `NIK: ${val}` : 'NIK: 3201xxxxxxxxxxxx';
        }
    </script>
    @include('layouts.auto-reload')
</body>
</html>
