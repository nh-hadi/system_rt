<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pengajuan Surat Pengantar RT - Sistem RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
</head>
<body class="bg-slate-50 dark:bg-slate-950 min-h-screen text-slate-800 dark:text-slate-100 font-sans antialiased">
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area -->
            <main class="content-area px-2.5 py-2.5 sm:p-5 w-full">
                <div class="w-full pb-24 md:pb-12 space-y-3.5 sm:space-y-4 {{ !empty($isModeWarga) ? 'max-w-3xl mx-auto' : '' }}">
                    
                    <!-- Mobile-First Blue Header -->
                    <div class="bg-gradient-to-br from-[#0c2368] via-[#13389a] to-[#1d54d8] rounded-2xl p-3.5 sm:p-5 text-white shadow-lg shadow-blue-950/20 relative overflow-hidden">
                        <div class="absolute -right-8 -top-8 w-32 h-32 bg-white/10 rounded-full pointer-events-none"></div>

                        <div class="relative z-10 flex items-center gap-3">
                            <a href="{{ url('/surat') }}" class="w-9 h-9 bg-white/15 hover:bg-white/25 backdrop-blur-md rounded-xl flex items-center justify-center text-white transition-all border border-white/20 shrink-0 active:scale-95" title="Kembali ke Daftar Surat">
                                <i class="fas fa-arrow-left text-xs sm:text-sm"></i>
                            </a>
                            <div class="min-w-0">
                                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-blue-100/90">
                                    <i class="fas fa-file-signature text-sky-300"></i>
                                    {{ !empty($isModeWarga) ? 'Layanan Mandiri Warga' : 'Administrasi Pengurus RT' }}
                                </span>
                                <h1 class="text-base sm:text-xl font-bold text-white tracking-tight leading-snug">{{ !empty($isModeWarga) ? 'Ajukan Surat Baru' : 'Buat Surat Warga' }}</h1>
                            </div>
                        </div>
                    </div>

                    <!-- Form Layout -->
                    <form id="form-create-surat" action="{{ route('surat.store') }}" method="POST" class="w-full" onsubmit="event.preventDefault(); konfirmasiPengajuanSurat();">
                        @csrf
                        <div class="grid grid-cols-1 {{ empty($isModeWarga) ? 'lg:grid-cols-12' : '' }} gap-4 sm:gap-5 w-full">
                            
                            @if(empty($isModeWarga))
                                <!-- Left Column: Live Document Preview (Hanya tampil untuk Pengurus RT) -->
                                <div class="lg:col-span-4 space-y-4">
                                    <div class="bg-slate-900 rounded-2xl p-4 sm:p-5 text-white shadow-md border border-slate-800 space-y-3">
                                        <div class="flex items-center justify-between pb-2 border-b border-slate-800">
                                            <span class="text-[10px] font-black tracking-widest uppercase text-amber-400">PRATINJAU DOKUMEN</span>
                                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-slate-400 uppercase font-bold">Jenis Surat</p>
                                            <h4 id="preview-jenis" class="text-xs sm:text-sm font-black text-white uppercase mt-0.5">SURAT KETERANGAN PENGANTAR</h4>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-slate-400 uppercase font-bold">Nama Pemohon</p>
                                            <p id="preview-warga" class="text-xs font-bold text-amber-300 mt-0.5">Pilih Pemohon</p>
                                        </div>
                                        <div class="p-3 bg-slate-800/80 rounded-xl border border-slate-700 text-xs text-slate-300 space-y-1">
                                            <p class="text-[10px] font-bold uppercase text-slate-400">Keperluan Surat:</p>
                                            <p id="preview-keperluan" class="italic leading-relaxed text-[11px] text-slate-300">Contoh: Persyaratan administrasi kependudukan di Kantor Kelurahan</p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Form Inputs Card -->
                            <div class="{{ empty($isModeWarga) ? 'lg:col-span-8' : 'w-full' }} bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-6 shadow-sm border border-slate-200 dark:border-slate-800 space-y-4">
                                <div class="flex items-center gap-2 pb-3 border-b border-slate-100 dark:border-slate-800">
                                    <i class="fas fa-file-lines text-indigo-600 dark:text-indigo-400 text-sm"></i>
                                    <h3 class="text-xs font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider">Informasi Pemohon & Jenis Surat</h3>
                                </div>

                                <div class="grid grid-cols-1 gap-4">
                                    <!-- Pilih Warga Pemohon -->
                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between">
                                            <label class="text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                                                {{ !empty($isModeWarga) ? 'Pilih Anggota Keluarga Pemohon' : 'Pilih Warga Pemohon' }}
                                                <span class="text-rose-500">*</span>
                                            </label>
                                            @if(!empty($isModeWarga))
                                                <span class="text-[10.5px] text-emerald-600 dark:text-emerald-400 font-bold flex items-center gap-1">
                                                    <i class="fas fa-users text-[10px]"></i> Anggota Kartu Keluarga Anda
                                                </span>
                                            @endif
                                        </div>
                                        <div class="relative">
                                            <select name="warga_id" id="select-warga-pemohon" required class="hidden">
                                                <option value="" disabled {{ !empty($selectedWargaId) ? '' : 'selected' }}>-- Pilih Pemohon --</option>
                                                @php $initialPemohon = null; @endphp
                                                @foreach($wargas as $w)
                                                    @php
                                                        $isSel = (isset($selectedWargaId) && $selectedWargaId == $w->id) || count($wargas) === 1;
                                                        if ($isSel) $initialPemohon = $w;
                                                        $displayName = $w->name . ' (NIK: ' . $w->nik . ')';
                                                        $genderName = !empty($w->gender) ? ($w->gender === 'L' || strtolower($w->gender) === 'laki-laki' ? 'Laki-Laki' : 'Perempuan') : 'Laki-Laki';
                                                        $agama = $w->religion ?: 'Islam';
                                                        $kewarganegaraan = 'WNI (Indonesia)';
                                                        $alamatFull = $w->kartuKeluarga?->alamatLengkap($w->rt, $w->rw) ?: 'Cluster Orchid E';
                                                    @endphp
                                                    <option value="{{ $w->id }}" 
                                                        data-name="{{ $w->name }}" 
                                                        data-nik="{{ $w->nik }}" 
                                                        data-gender="{{ $genderName }}" 
                                                        data-religion="{{ $agama }}" 
                                                        data-kewarganegaraan="{{ $kewarganegaraan }}" 
                                                        data-alamat="{{ $alamatFull }}" 
                                                        {{ $isSel ? 'selected' : '' }}>
                                                        {{ $displayName }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button type="button" onclick="openPemohonModal()" id="btn-pilih-pemohon" class="w-full px-3.5 py-2.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 focus:border-[#1d54d8] rounded-xl flex items-center justify-between gap-3 text-left transition-all cursor-pointer">
                                                <div class="flex items-center gap-2.5 min-w-0">
                                                    <div class="w-8 h-8 rounded-full bg-blue-50 text-[#1d54d8] flex items-center justify-center font-bold text-xs shrink-0" id="pemohon-avatar">
                                                        {{ $initialPemohon ? strtoupper(substr($initialPemohon->name, 0, 1)) : '?' }}
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p id="pemohon-display-name" class="text-xs font-bold text-slate-800 truncate">
                                                            {{ $initialPemohon ? $initialPemohon->name : '-- Pilih Anggota / Pemohon --' }}
                                                        </p>
                                                        <p id="pemohon-display-nik" class="text-[10.5px] font-mono text-slate-500 truncate">
                                                            {{ $initialPemohon ? 'NIK: ' . $initialPemohon->nik : 'Ketuk untuk memilih' }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <i class="fas fa-chevron-down text-xs text-slate-400 shrink-0"></i>
                                            </button>
                                        </div>

                                        <!-- Modal Picker Pemohon (Bersih: Hanya Nama & NIK) -->
                                        <div id="modal-pilih-pemohon" class="fixed inset-0 z-[9999] hidden flex items-end sm:items-center justify-center bg-slate-900/50 backdrop-blur-xs sm:p-4" onclick="if(event.target===this) closePemohonModal()">
                                            <div class="bg-white rounded-t-3xl sm:rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md max-h-[80vh] flex flex-col overflow-hidden">
                                                <div class="px-4 py-3.5 bg-gradient-to-br from-[#0c2368] via-[#13389a] to-[#1d54d8] text-white flex items-center justify-between shrink-0">
                                                    <span class="text-sm font-bold">Pilih Anggota / Pemohon</span>
                                                    <button type="button" onclick="closePemohonModal()" class="w-7 h-7 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center text-xs">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                                @if(count($wargas) > 4)
                                                    <div class="p-3 border-b border-slate-100 shrink-0">
                                                        <input type="text" id="search-pemohon-input" oninput="filterPemohonList(this.value)" placeholder="Cari nama atau NIK..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-[#1d54d8]">
                                                    </div>
                                                @endif
                                                <div id="pemohon-list-container" class="p-3 space-y-2 overflow-y-auto">
                                                    @foreach($wargas as $w)
                                                        <button type="button" data-search="{{ strtolower($w->name . ' ' . $w->nik) }}" onclick="selectPemohon('{{ $w->id }}', '{{ addslashes($w->name) }}', '{{ $w->nik }}')" class="pemohon-option-item w-full p-3 rounded-xl border border-slate-200/80 hover:border-[#1d54d8] hover:bg-blue-50/40 flex items-center justify-between gap-3 text-left transition-all">
                                                            <div class="flex items-center gap-3 min-w-0">
                                                                <div class="w-9 h-9 rounded-full bg-blue-50 text-[#1d54d8] flex items-center justify-center font-bold text-xs shrink-0">
                                                                    {{ strtoupper(substr($w->name, 0, 1)) }}
                                                                </div>
                                                                <div class="min-w-0">
                                                                    <p class="text-xs font-bold text-slate-900 truncate">{{ $w->name }}</p>
                                                                    <p class="text-[11px] font-mono text-slate-500 truncate">NIK: {{ $w->nik }}</p>
                                                                </div>
                                                            </div>
                                                            <i class="fas fa-chevron-right text-[10px] text-slate-300 shrink-0"></i>
                                                        </button>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Jenis Surat Pengantar -->
                                    <div class="space-y-1.5">
                                        <label class="text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                                            @if(!$isModeWarga)
                                                <div id="wrapper-warga-detail" class="hidden mt-3 rounded-2xl border border-indigo-200/70 dark:border-indigo-800/50 bg-gradient-to-br from-indigo-50/70 via-white to-slate-50 dark:from-slate-800/80 dark:via-slate-900 dark:to-slate-900/90 p-4 text-xs shadow-sm">
                                                    <div class="flex items-center justify-between mb-2.5 pb-2 border-b border-indigo-100 dark:border-slate-700/80">
                                                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-indigo-700 dark:text-indigo-400 flex items-center gap-1.5">
                                                            <i class="fas fa-id-card"></i> Data Lengkap Warga Pemohon
                                                        </p>
                                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300">Terverifikasi</span>
                                                    </div>
                                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-1.5 text-slate-700 dark:text-slate-300">
                                                        <div><span class="text-slate-500">Nama:</span> <strong id="wd-nama" class="text-slate-900 dark:text-white">-</strong></div>
                                                        <div><span class="text-slate-500">NIK:</span> <strong id="wd-nik" class="font-mono text-slate-900 dark:text-white">-</strong></div>
                                                        <div><span class="text-slate-500">No. KK:</span> <strong id="wd-kk" class="font-mono text-slate-900 dark:text-white">-</strong></div>
                                                        <div><span class="text-slate-500">Jenis Kelamin:</span> <strong id="wd-jk" class="text-slate-900 dark:text-white">-</strong></div>
                                                        <div><span class="text-slate-500">TTL:</span> <strong id="wd-ttl" class="text-slate-900 dark:text-white">-</strong></div>
                                                        <div><span class="text-slate-500">Pekerjaan:</span> <strong id="wd-pekerjaan" class="text-slate-900 dark:text-white">-</strong></div>
                                                        <div><span class="text-slate-500">Agama:</span> <strong id="wd-agama" class="text-slate-900 dark:text-white">-</strong></div>
                                                        <div><span class="text-slate-500">Alamat / RT-RW:</span> <strong id="wd-alamat" class="text-slate-900 dark:text-white">-</strong></div>
                                                    </div>
                                                </div>
                                                @php
                                                    $wargasData = $wargas->keyBy('id')->map(function($w) {
                                                        $kk = $w->kartuKeluarga;
                                                        $ttl = trim(($w->birthplace ?? $w->tempat_lahir ?? '-') . ', ' . ($w->birth_date ? \Carbon\Carbon::parse($w->birth_date)->translatedFormat('d M Y') : '-'), ', ');
                                                        $alamat = implode(' ', array_filter([
                                                            $w->address ?? $kk?->address ?? null,
                                                            $w->blok ? 'Blok ' . $w->blok : null,
                                                            $w->nomor_rumah ? 'No. ' . $w->nomor_rumah : null,
                                                            $w->rt_rw ?? $kk?->rt_rw ?? null,
                                                        ]));
                                                        return [
                                                            'nama' => $w->name ?? '-',
                                                            'nik' => $w->nik ?? '-',
                                                            'kk' => $kk?->no_kk ?? $w->no_kk ?? '-',
                                                            'jk' => $w->gender ?? $w->jenis_kelamin ?? '-',
                                                            'ttl' => $ttl ?: '-',
                                                            'pekerjaan' => $w->occupation ?? $w->pekerjaan ?? '-',
                                                            'agama' => $w->religion ?? $w->agama ?? '-',
                                                            'alamat' => $alamat ?: '-',
                                                        ];
                                                    });
                                                @endphp
                                                <script>
                                                    document.addEventListener('DOMContentLoaded', function() {
                                                        const selWarga = document.getElementById('select-warga-pemohon');
                                                        const wrapDetail = document.getElementById('wrapper-warga-detail');
                                                        const wargasData = @json($wargasData);

                                                        function syncWargaDetail() {
                                                            if (!selWarga || !wrapDetail) return;
                                                            const d = wargasData[selWarga.value];
                                                            if (!d) {
                                                                wrapDetail.classList.add('hidden');
                                                                return;
                                                            }
                                                            wrapDetail.classList.remove('hidden');
                                                            document.getElementById('wd-nama').textContent = d.nama;
                                                            document.getElementById('wd-nik').textContent = d.nik;
                                                            document.getElementById('wd-kk').textContent = d.kk;
                                                            document.getElementById('wd-jk').textContent = d.jk;
                                                            document.getElementById('wd-ttl').textContent = d.ttl;
                                                            document.getElementById('wd-pekerjaan').textContent = d.pekerjaan;
                                                            document.getElementById('wd-agama').textContent = d.agama;
                                                            document.getElementById('wd-alamat').textContent = d.alamat;
                                                        }

                                                        window.syncWargaDetail = syncWargaDetail;
                                                        if (selWarga) {
                                                            selWarga.addEventListener('change', syncWargaDetail);
                                                            syncWargaDetail();
                                                        }
                                                    });
                                                </script>
                                            @endif
                                            Jenis Surat Permohonan
                                            <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="hidden" name="surat_template_id" id="input-surat-template-id" value="{{ $templates->first()?->id }}">
                                            <select name="type" id="select-jenis-surat" required onchange="handleJenisChange(this.value)" class="w-full h-11 px-3.5 pr-8 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl outline-none focus:border-indigo-600 focus:bg-white dark:focus:bg-slate-800 font-bold text-xs text-slate-800 dark:text-slate-100 cursor-pointer appearance-none transition-all">
                                                @forelse($templates as $tpl)
                                                    <option value="{{ $tpl->name }}" data-template-id="{{ $tpl->id }}" data-has-keperluan="{{ in_array('keperluan', $tpl->visible_fields ?? []) ? '1' : '0' }}" {{ $loop->first ? 'selected' : '' }}>{{ $tpl->name }}</option>
                                                @empty
                                                    <option value="Surat Keterangan Pengantar" selected>Surat Keterangan Pengantar</option>
                                                    <option value="Surat Keterangan Domisili">Surat Keterangan Domisili</option>
                                                    <option value="Surat Keterangan Kematian">Surat Keterangan Kematian</option>
                                                    <option value="Surat Keterangan Tidak Mampu">Surat Keterangan Tidak Mampu</option>
                                                @endforelse
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                                <i class="fas fa-chevron-down text-xs"></i>
                                            </div>
                                        </div>
                                        <script>
                                            document.addEventListener('DOMContentLoaded', function() {
                                                const sel = document.getElementById('select-jenis-surat');
                                                const hid = document.getElementById('input-surat-template-id');
                                                const wrapKep = document.getElementById('wrapper-keperluan');
                                                const inpKep = document.getElementById('input-reason');
                                                const prevKep = document.getElementById('preview-keperluan');
                                                const prevKepBox = prevKep ? prevKep.parentElement : null;

                                                function syncTemplateUI() {
                                                    if (!sel) return;
                                                    const opt = sel.options[sel.selectedIndex];
                                                    if (hid) hid.value = opt ? (opt.getAttribute('data-template-id') || '') : '';
                                                    const hasKep = opt ? (opt.getAttribute('data-has-keperluan') === '1') : true;
                                                    if (wrapKep) wrapKep.classList.toggle('hidden', !hasKep);
                                                    if (prevKepBox) prevKepBox.classList.toggle('hidden', !hasKep);
                                                    if (inpKep) inpKep.required = hasKep;
                                                }

                                                if (sel) {
                                                    sel.addEventListener('change', syncTemplateUI);
                                                    syncTemplateUI();
                                                }
                                            });
                                        </script>
                                    </div>

                                    <!-- Input Khusus Surat Keterangan Custom -->
                                    <div id="wrapper-custom-type" class="space-y-1.5 hidden">
                                        <label class="text-[11px] font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider flex items-center gap-1.5">
                                            <i class="fas fa-pen-nib text-xs"></i> Tulis Nama / Judul Surat Keterangan Custom
                                            <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="text" name="custom_type" id="input-custom-type" oninput="updateCustomPreview(this.value)" placeholder="Contoh: Surat Keterangan Usaha / Surat Keterangan Belum Menikah" class="w-full h-11 px-3.5 bg-indigo-50/50 dark:bg-indigo-950/40 border border-indigo-200 dark:border-indigo-800 rounded-xl outline-none focus:border-indigo-600 font-bold text-xs text-slate-800 dark:text-slate-100 transition-all">
                                        <p class="text-[10px] text-slate-400">Nama surat ini akan otomatis dicantumkan pada kop dan judul dokumen resmi.</p>
                                    </div>

                                    <!-- Keperluan / Peruntukan Surat -->
                                    <div id="wrapper-keperluan" class="space-y-1.5">
                                        <label class="text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                                            Keperluan / Keterangan Surat
                                            <span class="text-rose-500">*</span>
                                        </label>
                                        <textarea name="reason" id="input-reason" rows="3" required oninput="updatePreviewKeperluan(this.value)" placeholder="Contoh: Persyaratan administrasi kependudukan di Kantor Kelurahan" class="w-full p-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl outline-none focus:border-indigo-600 focus:bg-white dark:focus:bg-slate-800 font-bold text-xs text-slate-800 dark:text-slate-100 transition-all"></textarea>
                                        <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="pt-3 border-t border-slate-100 flex items-center gap-2.5">
                                    <a href="{{ route('surat.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold text-xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                                        Batal
                                    </a>
                                    <button type="button" onclick="konfirmasiPengajuanSurat()" class="flex-1 bg-[#1d54d8] hover:bg-[#13389a] text-white px-5 py-2.5 rounded-xl font-bold text-xs shadow-sm transition-all flex items-center justify-center gap-2 active:scale-95 cursor-pointer">
                                        <i class="fas fa-paper-plane text-xs"></i> {{ !empty($isModeWarga) ? 'Kirim Pengajuan Surat' : 'Buat & Terbitkan Surat' }}
                                    </button>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation -->
    @include('layouts.bottom-nav')

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function openPemohonModal() {
            document.getElementById('modal-pilih-pemohon')?.classList.remove('hidden');
        }
        function closePemohonModal() {
            document.getElementById('modal-pilih-pemohon')?.classList.add('hidden');
        }
        function selectPemohon(id, name, nik) {
            const sel = document.getElementById('select-warga-pemohon');
            if (sel) sel.value = id;
            const dName = document.getElementById('pemohon-display-name');
            const dNik = document.getElementById('pemohon-display-nik');
            const dAv = document.getElementById('pemohon-avatar');
            if (dName) dName.innerText = name;
            if (dNik) dNik.innerText = 'NIK: ' + nik;
            if (dAv) dAv.innerText = name ? name.charAt(0).toUpperCase() : '?';
            updatePreviewWarga(name);
            if (typeof window.syncWargaDetail === 'function') window.syncWargaDetail();
            closePemohonModal();
        }
        function filterPemohonList(q) {
            const term = (q || '').toLowerCase().trim();
            document.querySelectorAll('.pemohon-option-item').forEach(btn => {
                const s = btn.getAttribute('data-search') || '';
                btn.classList.toggle('hidden', term && !s.includes(term));
            });
        }

        function updatePreviewWarga(val) {
            const el = document.getElementById('preview-warga');
            if (el) el.innerText = val;
        }

        function handleJenisChange(val) {
            const customWrapper = document.getElementById('wrapper-custom-type');
            const customInput = document.getElementById('input-custom-type');
            const reasonInput = document.getElementById('input-reason');
            const previewJenis = document.getElementById('preview-jenis');

            if (val === 'Surat Keterangan Custom') {
                if (customWrapper) customWrapper.classList.remove('hidden');
                if (customInput) customInput.setAttribute('required', 'required');
                const customVal = customInput ? customInput.value.trim() : '';
                if (previewJenis) previewJenis.innerText = customVal ? customVal.toUpperCase() : 'SURAT KETERANGAN CUSTOM';
                if (reasonInput && !reasonInput.value) {
                    reasonInput.placeholder = "Tuliskan keterangan dan tujuan peruntukan surat...";
                }
            } else {
                if (customWrapper) customWrapper.classList.add('hidden');
                if (customInput) customInput.removeAttribute('required');
                if (previewJenis) previewJenis.innerText = val.toUpperCase();

                if (reasonInput) {
                    if (val === 'Surat Keterangan Domisili') {
                        reasonInput.placeholder = "Contoh: Keterangan bertempat tinggal untuk persyaratan kerja / pembukaan rekening bank";
                    } else if (val === 'Surat Keterangan Kematian') {
                        reasonInput.placeholder = "Contoh: Keterangan meninggal dunia untuk pengurusan akta kematian di Disdukcapil";
                    } else if (val === 'Surat Keterangan Tidak Mampu') {
                        reasonInput.placeholder = "Contoh: Persyaratan permohonan beasiswa kuliah / pengajuan bantuan keringanan";
                    } else {
                        reasonInput.placeholder = "Contoh: Persyaratan administrasi kependudukan di Kantor Kelurahan";
                    }
                }
            }
        }

        function updateCustomPreview(val) {
            const previewJenis = document.getElementById('preview-jenis');
            if (!previewJenis) return;
            const trimmed = val.trim();
            if (trimmed) {
                const formatted = trimmed.toLowerCase().startsWith('surat keterangan') 
                    ? trimmed.toUpperCase() 
                    : ('SURAT KETERANGAN ' + trimmed.toUpperCase());
                previewJenis.innerText = formatted;
            } else {
                previewJenis.innerText = 'SURAT KETERANGAN CUSTOM';
            }
        }

        function updatePreviewKeperluan(val) {
            const el = document.getElementById('preview-keperluan');
            if (el) el.innerText = val ? val : 'Keterangan keperluan surat...';
        }

        // Konfirmasi SweetAlert2 dengan Format Lembar Dokumen Surat Resmi
        function konfirmasiPengajuanSurat() {
            const selectWarga = document.getElementById('select-warga-pemohon');
            const selectJenis = document.getElementById('select-jenis-surat');
            const customInput = document.getElementById('input-custom-type');
            const inputReason = document.getElementById('input-reason');

            // 1. Validasi Pemohon
            if (!selectWarga || !selectWarga.value) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pemohon Belum Dipilih',
                    text: 'Silakan pilih nama warga / anggota keluarga yang mengajukan permohonan surat.',
                    confirmButtonColor: '#4f46e5',
                    confirmButtonText: 'Pilih Sekarang',
                    customClass: { popup: '!rounded-2xl !p-4 !max-w-xs' }
                }).then(() => {
                    selectWarga?.focus();
                });
                return;
            }

            // 2. Validasi Custom Type jika dipilih custom
            let jenisSurat = selectJenis.value;
            if (jenisSurat === 'Surat Keterangan Custom') {
                const cVal = customInput ? customInput.value.trim() : '';
                if (!cVal) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Nama Surat Belum Diisi',
                        text: 'Silakan ketik nama atau peruntukan surat keterangan custom Anda.',
                        confirmButtonColor: '#4f46e5',
                        confirmButtonText: 'Isi Sekarang',
                        customClass: { popup: '!rounded-2xl !p-4 !max-w-xs' }
                    }).then(() => {
                        customInput?.focus();
                    });
                    return;
                }
                jenisSurat = cVal;
            }

            // 3. Validasi Keperluan
            const keperluan = inputReason ? inputReason.value.trim() : '';
            if (inputReason && inputReason.required && !keperluan) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Keperluan surat wajib diisi!',
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true,
                    customClass: { popup: '!rounded-xl !py-2 !px-3 !text-xs !shadow-lg' }
                });
                inputReason?.focus();
                return;
            }

            const opt = selectWarga.options[selectWarga.selectedIndex];
            const namaPemohon = opt.getAttribute('data-name') || opt.text;
            const nikPemohon = opt.getAttribute('data-nik') || '-';
            const genderPemohon = opt.getAttribute('data-gender') || 'Laki-Laki';
            const agamaPemohon = opt.getAttribute('data-religion') || 'Islam';
            const kewarganegaraan = opt.getAttribute('data-kewarganegaraan') || 'WNI (Indonesia)';
            const alamatPemohon = opt.getAttribute('data-alamat') || 'RT. 02 RW. 01, Desa Cikarageman, Kec. Setu, Kab. Bekasi';

            // Tampilkan Modal Konfirmasi Berformat Dokumen Resmi
            Swal.fire({
                html: `
                    <div class="text-left font-sans space-y-3">
                        <!-- Header Ringkas -->
                        <div class="flex items-center justify-between pb-2.5 border-b border-slate-100 dark:border-slate-800">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-xl bg-indigo-50 dark:bg-indigo-950/80 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-xs shrink-0 border border-indigo-100 dark:border-indigo-800">
                                    <i class="fas fa-file-signature text-sm"></i>
                                </div>
                                <div>
                                    <h3 class="font-extrabold text-slate-900 dark:text-white text-xs sm:text-sm">{{ !empty($isModeWarga) ? 'Konfirmasi Data Pengajuan' : 'Konfirmasi Data Surat' }}</h3>
                                    <span class="text-[10.5px] text-indigo-600 dark:text-indigo-400 font-bold block">${jenisSurat}</span>
                                </div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 text-[10px] font-black uppercase tracking-wider">
                                {{ !empty($isModeWarga) ? 'Draft Surat' : 'Siap Terbit' }}
                            </span>
                        </div>

                        <p class="text-[11px] text-slate-500 dark:text-slate-400">
                            {{ !empty($isModeWarga) ? 'Pastikan rincian data pemohon berikut sudah benar sebelum diajukan ke Pengurus RT:' : 'Pastikan rincian data berikut sudah benar. Surat akan langsung diterbitkan dengan nomor resmi dan siap dicetak:' }}
                        </p>

                        <!-- Lembar Identitas Dokumen Resmi (Format Nomor & Titik Dua Rapi) -->
                        <div class="bg-slate-50 dark:bg-slate-800/70 p-3 sm:p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-700/80 text-xs space-y-1.5 font-sans leading-snug">
                            <div class="grid grid-cols-12 gap-1 py-0.5 items-baseline">
                                <span class="col-span-5 sm:col-span-4 text-slate-500 dark:text-slate-400 font-medium">1. Nama Lengkap</span>
                                <span class="col-span-1 text-slate-400 text-center font-bold">:</span>
                                <strong class="col-span-6 sm:col-span-7 text-slate-900 dark:text-white font-black uppercase">${namaPemohon}</strong>
                            </div>

                            <div class="grid grid-cols-12 gap-1 py-0.5 items-baseline">
                                <span class="col-span-5 sm:col-span-4 text-slate-500 dark:text-slate-400 font-medium">2. NIK</span>
                                <span class="col-span-1 text-slate-400 text-center font-bold">:</span>
                                <span class="col-span-6 sm:col-span-7 font-mono font-bold text-slate-800 dark:text-slate-200">${nikPemohon}</span>
                            </div>

                            <div class="grid grid-cols-12 gap-1 py-0.5 items-baseline">
                                <span class="col-span-5 sm:col-span-4 text-slate-500 dark:text-slate-400 font-medium">3. Jenis Kelamin</span>
                                <span class="col-span-1 text-slate-400 text-center font-bold">:</span>
                                <span class="col-span-6 sm:col-span-7 text-slate-800 dark:text-slate-200 font-medium">${genderPemohon}</span>
                            </div>

                            <div class="grid grid-cols-12 gap-1 py-0.5 items-baseline">
                                <span class="col-span-5 sm:col-span-4 text-slate-500 dark:text-slate-400 font-medium">4. Agama</span>
                                <span class="col-span-1 text-slate-400 text-center font-bold">:</span>
                                <span class="col-span-6 sm:col-span-7 text-slate-800 dark:text-slate-200 font-medium">${agamaPemohon}</span>
                            </div>

                            <div class="grid grid-cols-12 gap-1 py-0.5 items-baseline">
                                <span class="col-span-5 sm:col-span-4 text-slate-500 dark:text-slate-400 font-medium">5. Kewarganegaraan</span>
                                <span class="col-span-1 text-slate-400 text-center font-bold">:</span>
                                <span class="col-span-6 sm:col-span-7 text-slate-800 dark:text-slate-200 font-medium">${kewarganegaraan}</span>
                            </div>

                            <div class="grid grid-cols-12 gap-1 py-0.5 items-baseline">
                                <span class="col-span-5 sm:col-span-4 text-slate-500 dark:text-slate-400 font-medium">6. Alamat Domisili</span>
                                <span class="col-span-1 text-slate-400 text-center font-bold">:</span>
                                <span class="col-span-6 sm:col-span-7 text-slate-800 dark:text-slate-200 leading-snug font-medium">${alamatPemohon}</span>
                            </div>

                            <div class="grid grid-cols-12 gap-1 py-1 pt-1.5 border-t border-slate-200 dark:border-slate-700 items-baseline">
                                <span class="col-span-5 sm:col-span-4 text-slate-700 dark:text-slate-300 font-bold">7. Keperluan</span>
                                <span class="col-span-1 text-slate-400 text-center font-bold">:</span>
                                <strong class="col-span-6 sm:col-span-7 text-indigo-600 dark:text-indigo-400 font-bold leading-snug">${keperluan}</strong>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end gap-2 pt-1">
                            <button type="button" onclick="Swal.close()" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-xs rounded-xl transition-all cursor-pointer">
                                Periksa Lagi
                            </button>
                            <button type="button" onclick="document.getElementById('form-create-surat').submit()" class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold text-xs rounded-xl shadow-md shadow-indigo-600/20 transition-all flex items-center gap-1.5 active:scale-95 cursor-pointer">
                                <i class="fas fa-paper-plane text-[10px]"></i> {{ !empty($isModeWarga) ? 'Ya, Kirim Pengajuan' : 'Ya, Buat & Terbitkan' }}
                            </button>
                        </div>
                    </div>
                `,
                showConfirmButton: false,
                showCancelButton: false,
                width: 'min(94vw, 440px)',
                customClass: {
                    popup: '!rounded-2xl !p-3 sm:!p-4 shadow-2xl overflow-hidden',
                    htmlContainer: '!m-0 !p-0 !overflow-x-hidden'
                }
            });
        }

        // Auto initialize preview if preselected
        document.addEventListener('DOMContentLoaded', function() {
            const selectWarga = document.getElementById('select-warga-pemohon');
            if (selectWarga && selectWarga.selectedIndex >= 0 && selectWarga.value) {
                const opt = selectWarga.options[selectWarga.selectedIndex];
                const name = opt.getAttribute('data-name') || opt.text;
                updatePreviewWarga(name);
            }
            const selectJenis = document.getElementById('select-jenis-surat');
            if (selectJenis) {
                handleJenisChange(selectJenis.value);
            }
        });
    </script>
    @include('layouts.auto-reload')
</body>
</html>
