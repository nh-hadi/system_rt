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

                    <form action="{{ route('pengurus.update', $pengurus->id) }}" method="POST">
                        @csrf
                        @method('PUT')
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
                                            <select id="input-jabatan" name="position" onchange="updateSlotLocks()" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-xs text-slate-700">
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
                                            <p id="slot-lock-hint" class="hidden text-[10px] font-bold text-rose-700 bg-rose-50 border border-rose-200 rounded-lg px-2.5 py-1.5"></p>
                                        </div>

                                        <!-- Wilayah RT / RT Berapa -->
                                        <div class="space-y-1 md:col-span-2">
                                            <div class="flex items-center justify-between">
                                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Wilayah RT / Bertugas di RT Berapa</label>
                                                <span class="text-[9px] text-amber-600 font-bold"><i class="fas fa-map-pin mr-0.5"></i> Multi RT</span>
                                            </div>
                                            <select id="input-rt" name="rt" onchange="updateSlotLocks()" required class="w-full px-4 py-2.5 bg-amber-50/30 border border-amber-200/80 rounded-xl outline-none focus:border-amber-500 font-bold text-xs text-slate-700">
                                                @if(isset($masterRts) && count($masterRts) > 0)
                                                    @foreach($masterRts as $mRt)
                                                        <option value="{{ $mRt->nama_rt }}" {{ \App\Models\Pengurus::rtKey(old('rt', $pengurus->rt)) === \App\Models\Pengurus::rtKey($mRt->nama_rt) ? 'selected' : '' }}>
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
                                            <select id="input-status" name="status" onchange="toggleExitFields()" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-xs text-slate-700">
                                                <option value="Aktif" {{ old('status', $pengurus->status) == 'Aktif' ? 'selected' : '' }}>Aktif (Menjabat)</option>
                                                <option value="Demisioner" {{ old('status', $pengurus->status) == 'Demisioner' ? 'selected' : '' }}>OFF / Demisioner (Purna Tugas)</option>
                                            </select>
                                            <p class="text-[9px] text-slate-400 italic">* OFF / DEMISIONER otomatis membuka kembali slot jabatan &amp; wilayah RT dan memindahkan data ke Riwayat Pengurus.</p>
                                        </div>

                                        <!-- Info Berhenti (khusus OFF / Demisioner) -->
                                        <div id="exit-info-fields" class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4 {{ old('status', $pengurus->status) == 'Demisioner' ? '' : 'hidden' }}">
                                            <div class="space-y-1">
                                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Berhenti</label>
                                                <input type="date" name="exit_date" value="{{ old('exit_date', $pengurus->exit_date) }}" class="w-full px-4 py-2.5 bg-rose-50/40 border border-rose-200 rounded-xl outline-none focus:border-rose-500 font-bold text-xs text-slate-700">
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Keterangan Berhenti (Opsional)</label>
                                                <input type="text" name="exit_note" value="{{ old('exit_note', $pengurus->exit_note) }}" placeholder="Contoh: Habis masa bakti / mengundurkan diri" class="w-full px-4 py-2.5 bg-rose-50/40 border border-rose-200 rounded-xl outline-none focus:border-rose-500 font-bold text-xs text-slate-700">
                                            </div>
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
        // Slot jabatan inti yang sudah terisi (pengurus AKTIF lain, record ini dikecualikan)
        const occupiedSlots = @json($slotMap ?? []);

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

            Array.from(rtSel.options).forEach(opt => {
                if (!opt.value || opt.value === 'Semua RT (Tingkat RW)') return;
                if (!opt.dataset.baseLabel) opt.dataset.baseLabel = opt.textContent.trim();
                const taken = core ? occupiedSlots[core + '|' + rtKey(opt.value)] : null;
                opt.disabled = !!taken;
                opt.textContent = taken ? `${opt.dataset.baseLabel} (Sudah terisi: ${taken})` : opt.dataset.baseLabel;
            });

            Array.from(posSel.options).forEach(opt => {
                if (!opt.value) return;
                if (!opt.dataset.baseLabel) opt.dataset.baseLabel = opt.textContent.trim();
                const c = corePositionKey(opt.value);
                const taken = c ? occupiedSlots[c + '|' + rtKey(rtSel.value)] : null;
                opt.disabled = !!taken;
                opt.textContent = taken ? `${opt.dataset.baseLabel} (${rtSel.value} terisi: ${taken})` : opt.dataset.baseLabel;
            });

            let msg = '';
            if (rtSel.selectedOptions[0]?.disabled) {
                const firstRt = Array.from(rtSel.options).find(o => !o.disabled && o.value);
                if (firstRt) {
                    rtSel.value = firstRt.value;
                    msg = `Wilayah ${firstRt.dataset.baseLabel || firstRt.value} dipilih otomatis (opsi lain sudah terisi).`;
                }
            }
            if (posSel.selectedOptions[0]?.disabled) {
                const firstPos = Array.from(posSel.options).find(o => !o.disabled && o.value);
                posSel.value = firstPos ? firstPos.value : '';
                if (posSel.value) {
                    msg = `Jabatan ${firstPos.dataset.baseLabel || firstPos.value} dipilih otomatis (jabatan lain sudah terisi).`;
                }
            }

            if (hint) {
                hint.textContent = msg;
                hint.classList.toggle('hidden', !msg);
            }
        }

        function toggleExitFields() {
            const status = document.getElementById('input-status')?.value;
            document.getElementById('exit-info-fields')?.classList.toggle('hidden', status !== 'Demisioner');
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateSlotLocks();
            toggleExitFields();
        });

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
