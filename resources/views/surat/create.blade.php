<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Surat Pengantar RT Baru - Sistem RT</title>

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

            <!-- Main Content Area -->
            <main class="content-area p-5 w-full">
                <div class="w-full pb-10">
                    
                    <!-- Header Banner -->
                    <div class="bg-gradient-to-r from-indigo-900 to-slate-900 rounded-xl p-5 text-white shadow-md mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <a href="{{ url('/surat') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center text-white transition-all border border-white/20">
                                <i class="fas fa-arrow-left text-xs"></i>
                            </a>
                            <div>
                                <h1 class="text-lg font-bold text-white uppercase tracking-tight">Formulir Pengajuan Surat RT</h1>
                                <p class="text-xs text-indigo-100 font-medium">Layanan Surat Pengantar, Domisili, Kematian, Tidak Mampu, & Surat Custom</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ url('/surat') }}" class="px-4 py-2 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg font-bold text-xs text-white border border-white/20 transition-all">
                                Batal
                            </a>
                            <button type="submit" form="form-create-surat" class="px-5 py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-lg font-bold text-xs uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
                                <i class="fas fa-paper-plane text-xs"></i> Ajukan Surat Pengantar
                            </button>
                        </div>
                    </div>

                    <!-- Form Layout -->
                    <form id="form-create-surat" action="{{ route('surat.store') }}" method="POST" class="w-full">
                        @csrf
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 w-full">
                            
                            <!-- Left Column: Guide & Live Preview (4 Cols) -->
                            <div class="lg:col-span-4 space-y-4">
                                <div class="bg-slate-900 rounded-xl p-5 text-white shadow-md border border-slate-800 space-y-3">
                                    <span class="text-[9px] font-bold tracking-widest uppercase text-amber-400 block">PRATINJAU DOKUMEN SURAT</span>
                                    <h4 id="preview-jenis" class="text-sm font-black text-white uppercase">SURAT PENGANTAR KTP / KK</h4>
                                    <p class="text-xs text-slate-300">Pemohon: <strong id="preview-warga" class="text-amber-300">Pilih Warga</strong></p>
                                    <div class="p-3 bg-slate-800/80 rounded-lg border border-slate-700 text-[10px] text-slate-300">
                                        <p class="font-bold uppercase text-slate-400">Keperluan:</p>
                                        <p id="preview-keperluan" class="italic">Syarat Pembuatan E-KTP Kelurahan</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Form Fields (8 Cols) -->
                            <div class="lg:col-span-8 bg-white rounded-xl p-6 shadow-sm border border-slate-200 space-y-4">
                                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                                    <i class="fas fa-file-invoice text-indigo-600 text-sm"></i>
                                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Informasi Pemohon & Jenis Surat</h3>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <!-- Pilih Warga Pemohon -->
                                    <div class="space-y-1 sm:col-span-2">
                                        <div class="flex items-center justify-between">
                                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                                                {{ !empty($isModeWarga) ? 'Pilih Anggota Keluarga Pemohon' : 'Pilih Warga Pemohon' }}
                                            </label>
                                            @if(!empty($isModeWarga))
                                                <span class="text-[10px] text-emerald-600 font-bold flex items-center gap-1">
                                                    <i class="fas fa-users text-[9px]"></i> Anggota Kartu Keluarga Anda
                                                </span>
                                            @endif
                                        </div>
                                        <select name="warga_id" id="select-warga-pemohon" required onchange="updatePreviewWarga(this.options[this.selectedIndex].getAttribute('data-name') || this.options[this.selectedIndex].text)" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                            <option value="" disabled {{ !empty($selectedWargaId) ? '' : 'selected' }}>-- Pilih Pemohon --</option>
                                            @foreach($wargas as $w)
                                                @php
                                                    $isSel = (isset($selectedWargaId) && $selectedWargaId == $w->id) || count($wargas) === 1;
                                                    $displayName = $w->name . ' (NIK: ' . $w->nik . ')' . (!empty($w->relation) ? ' — ' . $w->relation : '');
                                                @endphp
                                                <option value="{{ $w->id }}" data-name="{{ $w->name }}" {{ $isSel ? 'selected' : '' }}>
                                                    {{ $displayName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Jenis Surat Pengantar -->
                                    <div class="space-y-1 sm:col-span-2">
                                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Surat Permohonan</label>
                                        <select name="type" id="select-jenis-surat" required onchange="handleJenisChange(this.value)" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                            <option value="Surat Keterangan Pengantar" selected>Surat Keterangan Pengantar</option>
                                            <option value="Surat Keterangan Domisili">Surat Keterangan Domisili</option>
                                            <option value="Surat Keterangan Kematian">Surat Keterangan Kematian</option>
                                            <option value="Surat Keterangan Tidak Mampu">Surat Keterangan Tidak Mampu</option>
                                            <option value="Surat Keterangan Custom">Surat Keterangan Custom (Tulis Jenis Surat Sendiri)</option>
                                        </select>
                                    </div>

                                    <!-- Input Khusus Surat Keterangan Custom (Muncul jika dipilih Custom) -->
                                    <div id="wrapper-custom-type" class="space-y-1 sm:col-span-2 hidden">
                                        <label class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider flex items-center gap-1.5">
                                            <i class="fas fa-pen-nib text-xs"></i> Tulis Nama / Judul Surat Keterangan Custom
                                        </label>
                                        <div class="relative">
                                            <input type="text" name="custom_type" id="input-custom-type" oninput="updateCustomPreview(this.value)" placeholder="Contoh: Surat Keterangan Usaha / Surat Keterangan Belum Menikah" class="w-full p-2.5 bg-indigo-50/50 border border-indigo-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800">
                                        </div>
                                        <p class="text-[10px] text-slate-400">Nama surat ini akan otomatis dicantumkan pada kop dan judul dokumen cetak.</p>
                                    </div>

                                    <!-- Keperluan / Peruntukan Surat -->
                                    <div class="space-y-1 sm:col-span-2">
                                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Keperluan / Keterangan Surat</label>
                                        <textarea name="reason" id="input-reason" rows="3" required oninput="updatePreviewKeperluan(this.value)" placeholder="Contoh: Persyaratan administrasi kependudukan di Kantor Kelurahan" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg outline-none focus:border-indigo-600 focus:bg-white font-bold text-xs text-slate-800"></textarea>
                                        <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
                                    </div>
                                </div>

                                <!-- Action Buttons Banner -->
                                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                                    <a href="{{ route('surat.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-lg font-bold text-xs hover:bg-slate-200 transition-colors flex items-center gap-2">
                                        <i class="fas fa-times"></i> Batal & Kembali
                                    </a>
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-bold text-xs shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2 uppercase tracking-wider">
                                        <i class="fas fa-paper-plane"></i> Ajukan Surat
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

    <script>
        function updatePreviewWarga(val) {
            document.getElementById('preview-warga').innerText = val;
        }

        function handleJenisChange(val) {
            const customWrapper = document.getElementById('wrapper-custom-type');
            const customInput = document.getElementById('input-custom-type');
            const reasonInput = document.getElementById('input-reason');

            if (val === 'Surat Keterangan Custom') {
                customWrapper.classList.remove('hidden');
                customInput.setAttribute('required', 'required');
                const customVal = customInput.value.trim();
                document.getElementById('preview-jenis').innerText = customVal ? customVal.toUpperCase() : 'SURAT KETERANGAN CUSTOM';
                if (!reasonInput.value) {
                    reasonInput.placeholder = "Tuliskan keterangan dan tujuan peruntukan surat...";
                }
            } else {
                customWrapper.classList.add('hidden');
                customInput.removeAttribute('required');
                document.getElementById('preview-jenis').innerText = val.toUpperCase();

                // Berikan placeholder saran sesuai jenis surat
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

        function updateCustomPreview(val) {
            const trimmed = val.trim();
            if (trimmed) {
                const formatted = trimmed.toLowerCase().startsWith('surat keterangan') 
                    ? trimmed.toUpperCase() 
                    : ('SURAT KETERANGAN ' + trimmed.toUpperCase());
                document.getElementById('preview-jenis').innerText = formatted;
            } else {
                document.getElementById('preview-jenis').innerText = 'SURAT KETERANGAN CUSTOM';
            }
        }

        function updatePreviewKeperluan(val) {
            document.getElementById('preview-keperluan').innerText = val ? val : 'Keterangan keperluan surat...';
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
