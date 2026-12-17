<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Program Iuran Baru - Sistem RT</title>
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
                <div class="w-full pb-24 md:pb-10">
                    
                    <!-- Header Banner -->
                    <div class="bg-gradient-to-r from-indigo-600 to-violet-600 rounded-xl p-5 text-white shadow-md mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <a href="{{ url('/iuran') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center text-white transition-all border border-white/20">
                                <i class="fas fa-arrow-left text-xs"></i>
                            </a>
                            <div>
                                <h1 class="text-lg font-bold text-white uppercase tracking-tight">Buat Program Iuran RT Baru</h1>
                                <p class="text-xs text-indigo-100 font-medium">Pengaturan jenis iuran (Harian, Mingguan, Bulanan, atau Mendesak) & penentuan target warga</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ url('/iuran') }}" class="px-4 py-2 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg font-bold text-xs text-white border border-white/20 transition-all">
                                Batal
                            </a>
                            <button type="submit" form="form-create-iuran" class="px-5 py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-lg font-bold text-xs uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
                                <i class="fas fa-save text-xs"></i> Simpan Program Iuran
                            </button>
                        </div>
                    </div>

                    <!-- Form Layout -->
                    <form id="form-create-iuran" action="{{ url('/iuran/store') }}" method="POST" class="w-full">
                        @csrf
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 w-full">
                            
                            <!-- Left Column: Guidelines & Preview (4 Cols) -->
                            <div class="lg:col-span-4 space-y-4">
                                
                                <!-- Card Type Summary Badge -->
                                <div class="bg-slate-900 rounded-xl p-5 text-white shadow-md border border-slate-800">
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="text-[9px] font-bold tracking-widest uppercase text-indigo-400">PRATINJAU IURAN RT</span>
                                        <div class="w-5 h-3 rounded bg-gradient-to-r from-indigo-500 to-violet-500"></div>
                                    </div>
                                    
                                    <div class="space-y-2">
                                        <span id="preview-tipe-badge" class="px-2 py-0.5 rounded text-[8px] font-bold uppercase tracking-wider bg-indigo-500/20 text-indigo-400 border border-indigo-500/30">
                                            PERIODE BULANAN
                                        </span>
                                        <h4 id="preview-nama-iuran" class="text-sm font-black text-white uppercase truncate">Nama Program Iuran</h4>
                                        <p id="preview-nominal-iuran" class="text-base font-black text-amber-400 font-mono">Rp 0</p>
                                    </div>

                                    <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between text-[9px] font-mono">
                                        <span class="text-slate-400">TARGET: <strong id="preview-target-text" class="text-white">SEMUA WARGA</strong></span>
                                        <span class="text-emerald-400 font-bold">DRAFT</span>
                                    </div>
                                </div>

                                <!-- Info Box -->
                                <div class="bg-indigo-50/80 border border-indigo-100 p-4 rounded-xl">
                                    <div class="flex items-center gap-2 mb-1.5 text-indigo-900">
                                        <i class="fas fa-lightbulb text-indigo-600 text-sm"></i>
                                        <h4 class="text-xs font-bold uppercase tracking-wider">Fleksibilitas Iuran RT</h4>
                                    </div>
                                    <p class="text-xs text-indigo-950 leading-relaxed font-medium">
                                        Pilih **Iuran Mendesak** untuk keperluan darurat (perbaikan gapura, bencana, dsb) atau **Iuran Rutin** (Perhari, Perminggu, Perbulan). Target iuran juga dapat dibatasi untuk warga tertentu.
                                    </p>
                                </div>
                            </div>

                            <!-- Right Column: Form Fields (8 Cols) -->
                            <div class="lg:col-span-8 space-y-4">
                                
                                <!-- SECTION 1: Pengaturan Program Iuran -->
                                <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                                    <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                                        <i class="fas fa-receipt text-indigo-600 text-sm"></i>
                                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">1. Pengaturan Program & Periode Iuran</h3>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        
                                         <!-- Tahun Anggaran -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tahun Anggaran</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-calendar-check text-xs"></i>
                                                </div>
                                                <select name="iuran_year_id" required class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    @foreach($iuranYears as $iy)
                                                        <option value="{{ $iy->id }}" {{ (int) old('iuran_year_id') === $iy->id || ((int) date('Y') === $iy->year && !old('iuran_year_id')) ? 'selected' : '' }}>
                                                            {{ $iy->year }} {{ $iy->is_closed ? '(Tutup Buku)' : '(Aktif)' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                         <!-- Nama Program Iuran -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Program Iuran</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-file-invoice text-xs"></i>
                                                </div>
                                                <input type="text" id="input-nama-iuran" name="title" required oninput="updatePreviewNama(this.value)" placeholder="Contoh: Iuran Kebersihan & Keamanan Bulan September" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800 placeholder:text-slate-300">
                                            </div>
                                        </div>

                                        <!-- Periode Waktu -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Periode Waktu Iuran</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <i class="fas fa-clock text-xs"></i>
                                                </div>
                                                <select id="input-periode" name="type" required onchange="updatePreviewPeriode(this.value)" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="Bulanan" selected>Perbulan (Bulanan)</option>
                                                    <option value="Mingguan">Perminggu (Mingguan)</option>
                                                    <option value="Harian">Perhari (Harian)</option>
                                                    <option value="Insidental">Sekali Bayar (Non-Rutin / Kegiatan Khusus)</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Nominal Tagihan -->
                                        <div class="space-y-1 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nominal Tagihan per KK (Rp)</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600">
                                                    <span class="text-xs font-black">Rp</span>
                                                </div>
                                                <input type="number" id="input-nominal" name="amount" required oninput="updatePreviewNominal(this.value)" placeholder="50000" class="w-full pl-10 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800 placeholder:text-slate-300">
                                            </div>
                                        </div>

                                        <!-- Tenggat Waktu / Jatuh Tempo -->
                                        <div class="space-y-1 group sm:col-span-2">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Jatuh Tempo / Tenggat Pembayaran</label>
                                            
                                            <!-- Option 1: Bulanan (Select Tanggal 1-31, Tanpa Tahun) -->
                                            <div id="due-container-bulanan" class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                    <i class="fas fa-calendar-day text-xs"></i>
                                                </div>
                                                <select id="due-bulanan" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    @for($i = 1; $i <= 31; $i++)
                                                        <option value="Tiap Tanggal {{ $i }}" {{ $i == 5 ? 'selected' : '' }}>Tiap Tanggal {{ $i }} Setiap Bulan</option>
                                                    @endfor
                                                </select>
                                            </div>

                                            <!-- Option 2: Mingguan (Select Hari, Tanpa Tahun) -->
                                            <div id="due-container-mingguan" class="relative hidden">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                    <i class="fas fa-calendar-week text-xs"></i>
                                                </div>
                                                <select id="due-mingguan" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                                    <option value="Tiap Hari Minggu" selected>Tiap Hari Minggu</option>
                                                    <option value="Tiap Hari Senin">Tiap Hari Senin</option>
                                                    <option value="Tiap Hari Selasa">Tiap Hari Selasa</option>
                                                    <option value="Tiap Hari Rabu">Tiap Hari Rabu</option>
                                                    <option value="Tiap Hari Kamis">Tiap Hari Kamis</option>
                                                    <option value="Tiap Hari Jumat">Tiap Hari Jumat</option>
                                                    <option value="Tiap Hari Sabtu">Tiap Hari Sabtu</option>
                                                </select>
                                            </div>

                                            <!-- Option 3: Harian (Otomatis) -->
                                            <div id="due-container-harian" class="p-2.5 bg-emerald-50 border border-emerald-200 rounded-lg hidden flex items-center gap-2 text-emerald-800 text-xs font-bold">
                                                <i class="fas fa-check-circle text-emerald-600"></i>
                                                <span>Otomatis Berlaku Setiap Hari (Tidak Perlu Jatuh Tempo)</span>
                                            </div>

                                            <!-- Option 4: Insidental / Sekali Bayar (Date Picker Tanggal + Bulan + Tahun) -->
                                            <div id="due-container-insidental" class="relative hidden">
                                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                    <i class="fas fa-calendar-alt text-xs"></i>
                                                </div>
                                                <input type="date" id="due-insidental" class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                            </div>
                                        </div>

                                        <!-- Keterangan / Peruntukan Program Iuran -->
                                        <div class="space-y-1 sm:col-span-2 group">
                                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Keterangan / Peruntukan Program Iuran (Opsional)</label>
                                            <div class="relative">
                                                <textarea name="description" rows="3" placeholder="Contoh: Pengadaan fasilitas pos ronda, perbaikan selokan RT 02, atau dana operasional kebersihan bulanan." class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800 placeholder:text-slate-300"></textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <!-- SECTION 2: Target Warga / Penerima Tagihan -->
                                <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-users text-indigo-600 text-sm"></i>
                                            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">2. Target Warga / Penerima Tagihan</h3>
                                        </div>
                                        <span class="text-[10px] text-slate-400 font-bold">Total: {{ count($kartuKeluargas) }} Kepala Keluarga</span>
                                    </div>

                                    <div class="space-y-4">
                                        
                                        <!-- Opsi Target Warga (4 Opsi Lengkap: Semua, Regular, Non Reguler, Manual) -->
                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                            
                                            <!-- Opsi 1: Semua Warga -->
                                            <label class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-start gap-3 cursor-pointer hover:border-indigo-500 hover:bg-indigo-50/20 transition-all">
                                                <input type="radio" name="target_type" value="semua" checked onchange="toggleTargetSelection('semua')" class="w-4 h-4 text-indigo-600 mt-0.5">
                                                <div>
                                                    <p class="text-xs font-black text-slate-800">Semua Warga (RT 02)</p>
                                                    <p class="text-[9.5px] text-slate-500 mt-0.5">Seluruh {{ count($kartuKeluargas) }} KK (Regular & Non Reguler)</p>
                                                </div>
                                            </label>

                                            <!-- Opsi 2: Khusus Warga Regular -->
                                            <label class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-start gap-3 cursor-pointer hover:border-indigo-500 hover:bg-indigo-50/20 transition-all">
                                                <input type="radio" name="target_type" value="regular" onchange="toggleTargetSelection('regular')" class="w-4 h-4 text-indigo-600 mt-0.5">
                                                <div>
                                                    <p class="text-xs font-black text-slate-800">Khusus Warga Regular</p>
                                                    <p class="text-[9.5px] text-indigo-600 font-bold mt-0.5">{{ $kartuKeluargas->where('status_ekonomi', '!=', 'Non Reguler')->count() }} KK Regular</p>
                                                </div>
                                            </label>

                                            <!-- Opsi 3: Khusus Warga Non Reguler -->
                                            <label class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-start gap-3 cursor-pointer hover:border-rose-500 hover:bg-rose-50/20 transition-all">
                                                <input type="radio" name="target_type" value="non_reguler" onchange="toggleTargetSelection('non_reguler')" class="w-4 h-4 text-rose-600 mt-0.5">
                                                <div>
                                                    <p class="text-xs font-black text-slate-800">Khusus Non Reguler</p>
                                                    <p class="text-[9.5px] text-rose-600 font-bold mt-0.5">{{ $kartuKeluargas->where('status_ekonomi', 'Non Reguler')->count() }} KK Non Reguler</p>
                                                </div>
                                            </label>

                                            <!-- Opsi 4: Pilih Warga Tertentu (Manual) -->
                                            <label class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-start gap-3 cursor-pointer hover:border-indigo-500 hover:bg-indigo-50/20 transition-all">
                                                <input type="radio" name="target_type" value="spesifik" onchange="toggleTargetSelection('spesifik')" class="w-4 h-4 text-indigo-600 mt-0.5">
                                                <div>
                                                    <p class="text-xs font-black text-slate-800">Pilih Warga Tertentu</p>
                                                    <p class="text-[9.5px] text-slate-500 mt-0.5">Centang manual daftar warga</p>
                                                </div>
                                            </label>
                                        </div>

                                        <!-- Checklist Warga Terpilih (Hidden by Default) -->
                                        <div id="wrapper-checklist-warga" class="hidden pt-4 border-t border-slate-100 space-y-3">
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                                <label class="text-[11px] font-black text-indigo-700 uppercase flex items-center gap-1.5">
                                                    <i class="fas fa-list-check"></i> Checklist Warga Terkena Tagihan:
                                                </label>
                                                <!-- Quick Filter Buttons -->
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <button type="button" onclick="filterChecklistEkonomi('all')" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[10px] font-bold transition-all">
                                                        Pilih Semua
                                                    </button>
                                                    <button type="button" onclick="filterChecklistEkonomi('regular')" class="px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-[10px] font-bold transition-all">
                                                        Khusus Regular
                                                    </button>
                                                    <button type="button" onclick="filterChecklistEkonomi('non_reguler')" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-[10px] font-bold transition-all">
                                                        Khusus Non Reguler
                                                    </button>
                                                    <button type="button" onclick="filterChecklistEkonomi('none')" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-500 rounded-lg text-[10px] font-bold transition-all">
                                                        Kosongkan
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 max-h-60 overflow-y-auto p-3 bg-slate-50 rounded-xl border border-slate-200">
                                                @forelse($kartuKeluargas as $kk)
                                                    @php $isNonReguler = ($kk->status_ekonomi ?? 'Regular') === 'Non Reguler'; @endphp
                                                    <label class="flex items-center justify-between p-2 bg-white rounded-lg border border-slate-200 text-xs font-bold text-slate-800 cursor-pointer hover:border-indigo-400 hover:bg-indigo-50/40 transition-all shadow-xs">
                                                        <div class="flex items-center gap-2.5 truncate min-w-0">
                                                            <input type="checkbox" name="target_kks[]" value="{{ $kk->id }}" data-ekonomi="{{ $isNonReguler ? 'non reguler' : 'regular' }}" checked class="kk-target-checkbox rounded text-indigo-600 w-4 h-4 shrink-0">
                                                            <div class="truncate min-w-0">
                                                                <span class="truncate block">{{ $kk->kepalaKeluarga?->name ?? 'Keluarga Warga' }}</span>
                                                                <span class="text-[9.5px] text-slate-400 font-mono block">{{ $kk->house_number ?? $kk->address ?? '-' }}</span>
                                                            </div>
                                                        </div>
                                                        <span class="px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider shrink-0 {{ $isNonReguler ? 'bg-rose-50 text-rose-600 border border-rose-200' : 'bg-indigo-50 text-indigo-600 border border-indigo-200' }}">
                                                            {{ $isNonReguler ? 'NON REGULER' : 'REGULAR' }}
                                                        </span>
                                                    </label>
                                                @empty
                                                    <p class="text-xs text-slate-400 p-2 col-span-full">Belum ada data warga terdaftar.</p>
                                                @endforelse
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <!-- Action Buttons Banner -->
                                <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-200 flex items-center justify-between gap-3">
                                    <a href="{{ url('/iuran') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-lg font-bold text-xs hover:bg-slate-200 transition-colors flex items-center gap-2">
                                        <i class="fas fa-times"></i> Batal & Kembali
                                    </a>
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-bold text-xs shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2 uppercase tracking-wider">
                                        <i class="fas fa-check-circle"></i> Simpan Program Iuran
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
        function updatePreviewNama(val) {
            const el = document.getElementById('preview-nama-iuran');
            if (el) el.innerText = val ? val : 'Nama Program Iuran';
        }

        function updatePreviewPeriode(val) {
            const badge = document.getElementById('preview-tipe-badge');
            if (badge && val) {
                badge.innerText = (val === 'Insidental') ? 'SEKALI BAYAR' : `PERIODE ${val.toUpperCase()}`;
            }

            const bulanan = document.getElementById('due-container-bulanan');
            const mingguan = document.getElementById('due-container-mingguan');
            const harian = document.getElementById('due-container-harian');
            const insidental = document.getElementById('due-container-insidental');

            if (bulanan) bulanan.classList.add('hidden');
            if (mingguan) mingguan.classList.add('hidden');
            if (harian) harian.classList.add('hidden');
            if (insidental) insidental.classList.add('hidden');

            if (val === 'Bulanan') {
                if (bulanan) bulanan.classList.remove('hidden');
            } else if (val === 'Mingguan') {
                if (mingguan) mingguan.classList.remove('hidden');
            } else if (val === 'Harian') {
                if (harian) harian.classList.remove('hidden');
            } else if (val === 'Insidental' || val === 'Mendesak') {
                if (insidental) insidental.classList.remove('hidden');
            }
        }

        function updatePreviewNominal(val) {
            const el = document.getElementById('preview-nominal-iuran');
            if (el) el.innerText = val ? `Rp ${parseInt(val).toLocaleString('id-ID')}` : 'Rp 0';
        }

        function toggleTargetSelection(type) {
            const wrapper = document.getElementById('wrapper-checklist-warga');
            const previewText = document.getElementById('preview-target-text');
            const checkboxes = document.querySelectorAll('.kk-target-checkbox');

            if (type === 'spesifik') {
                wrapper.classList.remove('hidden');
                if (previewText) previewText.innerText = 'WARGA TERPILIH (MANUAL)';
            } else if (type === 'regular') {
                wrapper.classList.add('hidden');
                if (previewText) previewText.innerText = 'KHUSUS WARGA REGULAR';
                checkboxes.forEach(cb => {
                    cb.checked = (cb.dataset.ekonomi !== 'non reguler');
                });
            } else if (type === 'non_reguler') {
                wrapper.classList.add('hidden');
                if (previewText) previewText.innerText = 'KHUSUS WARGA NON REGULER';
                checkboxes.forEach(cb => {
                    cb.checked = (cb.dataset.ekonomi === 'non reguler');
                });
            } else {
                wrapper.classList.add('hidden');
                if (previewText) previewText.innerText = 'SEMUA WARGA (REGULAR & NON REGULER)';
                checkboxes.forEach(cb => {
                    cb.checked = true;
                });
            }
        }

        function filterChecklistEkonomi(filter) {
            const checkboxes = document.querySelectorAll('.kk-target-checkbox');
            checkboxes.forEach(cb => {
                if (filter === 'all') {
                    cb.checked = true;
                } else if (filter === 'regular') {
                    cb.checked = (cb.dataset.ekonomi !== 'non reguler');
                } else if (filter === 'non_reguler') {
                    cb.checked = (cb.dataset.ekonomi === 'non reguler');
                } else if (filter === 'none') {
                    cb.checked = false;
                }
            });
        }
    </script>
    @include('layouts.auto-reload')
</body>
</html>
