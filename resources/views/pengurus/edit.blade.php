<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pengurus RT - Sistem RT</title>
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
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area -->
            <main class="content-area p-5 w-full">
                <div class="w-full pb-10">

                    
                    <!-- Header -->
                    <div class="flex items-center gap-4 mb-6">
                        <a href="{{ url('/pengurus') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl shadow-sm flex items-center justify-center text-slate-500 hover:text-indigo-600 transition-colors">
                            <i class="fas fa-arrow-left text-sm"></i>
                        </a>
                        <div>
                            <h1 class="text-xl font-bold text-slate-800">Edit Data Pengurus RT</h1>
                            <p class="text-xs text-slate-500">Perbarui rincian informasi data pengurus</p>
                        </div>
                    </div>

                    <form action="{{ route('pengurus.update', $pengurus->id) }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                            
                            <!-- Left: Profile Preview Card -->
                            <div class="lg:col-span-4 space-y-4">
                                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 text-center relative overflow-hidden">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-4">Profil Pejabat Pengurus</label>
                                    <div class="relative w-28 h-28 mx-auto rounded-2xl overflow-hidden bg-gradient-to-tr from-indigo-600 to-violet-600 text-white flex items-center justify-center font-black text-3xl shadow-md border-2 border-slate-100 mb-4">
                                        @if($pengurus->warga && $pengurus->warga->photo)
                                            <img src="{{ asset('storage/' . $pengurus->warga->photo) }}" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($pengurus->warga->name ?? 'P', 0, 1)) }}
                                        @endif
                                    </div>
                                    <h3 class="font-extrabold text-sm text-slate-800">{{ $pengurus->warga->name ?? 'Pengurus RT' }}</h3>
                                    <p class="text-xs text-slate-500 font-mono mt-0.5">NIK: {{ $pengurus->warga->nik ?? '-' }}</p>
                                    <span class="inline-block mt-3 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 font-black text-[10px] uppercase border border-indigo-100">
                                        {{ $pengurus->position }}
                                    </span>
                                </div>
                            </div>

                            <!-- Right: Form Fields -->
                            <div class="lg:col-span-8">
                                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        
                                        <!-- Jabatan Kepengurusan (Sesuai Role) -->
                                        <div class="space-y-1 md:col-span-2">
                                            <div class="flex items-center justify-between">
                                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jabatan Kepengurusan RT</label>
                                                <span class="text-[9px] text-indigo-600 font-bold"><i class="fas fa-shield-alt mr-0.5"></i> Sesuai Penetapan Role</span>
                                            </div>
                                            <select name="position" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-xs text-slate-700">
                                                @if(isset($roles) && count($roles) > 0)
                                                    @foreach($roles as $r)
                                                        <option value="{{ $r->role }}" {{ old('position', $pengurus->position) == $r->role ? 'selected' : '' }}>
                                                            {{ $r->display_name ?? $r->role }}
                                                        </option>
                                                    @endforeach
                                                @else
                                                    <option value="Ketua RT" {{ $pengurus->position == 'Ketua RT' ? 'selected' : '' }}>Ketua RT</option>
                                                    <option value="Sekretaris" {{ $pengurus->position == 'Sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                                                    <option value="Bendahara" {{ $pengurus->position == 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                                                    <option value="Seksi Keamanan" {{ $pengurus->position == 'Seksi Keamanan' ? 'selected' : '' }}>Seksi Keamanan</option>
                                                    <option value="Pengurus" {{ $pengurus->position == 'Pengurus' ? 'selected' : '' }}>Pengurus</option>
                                                @endif
                                            </select>
                                        </div>

                                        <!-- Wilayah RT / RT Berapa -->
                                        <div class="space-y-1 md:col-span-2">
                                            <div class="flex items-center justify-between">
                                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Wilayah RT / Bertugas di RT Berapa</label>
                                                <span class="text-[9px] text-amber-600 font-bold"><i class="fas fa-map-pin mr-0.5"></i> Multi RT</span>
                                            </div>
                                            <select name="rt" required class="w-full px-4 py-2.5 bg-amber-50/30 border border-amber-200/80 rounded-xl outline-none focus:border-amber-500 font-bold text-xs text-slate-700">
                                                @if(isset($masterRts) && count($masterRts) > 0)
                                                    @foreach($masterRts as $mRt)
                                                        <option value="{{ $mRt->nama_rt }}" {{ old('rt', $pengurus->rt) == $mRt->nama_rt ? 'selected' : '' }}>
                                                            {{ $mRt->nama_rt }}
                                                        </option>
                                                    @endforeach
                                                    <option value="Semua RT (Tingkat RW)" {{ old('rt', $pengurus->rt) == 'Semua RT (Tingkat RW)' ? 'selected' : '' }}>Semua RT (Tingkat RW)</option>
                                                @else
                                                    <option value="RT 01" {{ old('rt', $pengurus->rt) == 'RT 01' ? 'selected' : '' }}>RT 01</option>
                                                    <option value="RT 02" {{ old('rt', $pengurus->rt ?? 'RT 02') == 'RT 02' ? 'selected' : '' }}>RT 02</option>
                                                    <option value="RT 03" {{ old('rt', $pengurus->rt) == 'RT 03' ? 'selected' : '' }}>RT 03</option>
                                                    <option value="RT 04" {{ old('rt', $pengurus->rt) == 'RT 04' ? 'selected' : '' }}>RT 04</option>
                                                    <option value="RT 05" {{ old('rt', $pengurus->rt) == 'RT 05' ? 'selected' : '' }}>RT 05</option>
                                                    <option value="Semua RT (Tingkat RW)" {{ old('rt', $pengurus->rt) == 'Semua RT (Tingkat RW)' ? 'selected' : '' }}>Semua RT (Tingkat RW)</option>
                                                @endif
                                            </select>
                                        </div>

                                        <!-- Status Keaktifan -->
                                        <div class="space-y-1 md:col-span-2">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status Keaktifan</label>
                                            <select name="status" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-xs text-slate-700">
                                                <option value="Aktif" {{ old('status', $pengurus->status) == 'Aktif' ? 'selected' : '' }}>Aktif (Menjabat)</option>
                                                <option value="Demisioner" {{ old('status', $pengurus->status) == 'Demisioner' ? 'selected' : '' }}>Demisioner (Purna Tugas)</option>
                                            </select>
                                        </div>

                                        <!-- Periode Mulai -->
                                        <div class="space-y-1">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tahun Mulai Jabatan</label>
                                            <input type="number" name="period_start" value="{{ old('period_start', $pengurus->period_start ?? date('Y')) }}" min="2000" max="2100" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-xs text-slate-700">
                                        </div>

                                        <!-- Periode Selesai -->
                                        <div class="space-y-1">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tahun Selesai Jabatan</label>
                                            <input type="number" name="period_end" value="{{ old('period_end', $pengurus->period_end ?? date('Y')+3) }}" min="2000" max="2100" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-xs text-slate-700">
                                        </div>

                                        <!-- Nomor SK Kepengurusan -->
                                        <div class="md:col-span-2 space-y-1">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nomor SK Pengangkatan (Opsional)</label>
                                            <input type="text" name="sk_number" value="{{ old('sk_number', $pengurus->sk_number) }}" placeholder="Contoh: SK-RT02/IX/2026-001" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-xs text-slate-700">
                                        </div>
                                    </div>

                                    <div class="mt-6 flex justify-end gap-3">
                                        <a href="{{ url('/pengurus') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold text-xs hover:bg-slate-200 transition-colors">
                                            Batal
                                        </a>
                                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl font-bold text-xs shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2">
                                            <i class="fas fa-check"></i> Simpan Perubahan Pengurus
                                        </button>
                                    </div>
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
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    @include('layouts.auto-reload')
</body>
</html>
