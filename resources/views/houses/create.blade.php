<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Unit Rumah - Master Rumah</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
</head>
<body class="bg-slate-50 min-h-screen">
<div class="wrapper">
    @include('layouts.sidebar')

    <div id="content" class="w-full">
        @include('layouts.topbar')

        <main class="content-area p-3 sm:p-5 w-full">
            <div class="w-full pb-10">

                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 rounded-xl p-5 text-white shadow-md mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('houses.index') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center text-white transition-all border border-white/20">
                            <i class="fas fa-arrow-left text-xs"></i>
                        </a>
                        <div>
                            <h1 class="text-lg font-bold text-white uppercase tracking-tight">Tambah Unit Rumah</h1>
                            <p class="text-xs text-indigo-100 font-medium">Username &amp; password login hunian dibuat otomatis</p>
                        </div>
                    </div>
                    <button type="submit" form="form-create-house" class="w-full sm:w-auto justify-center px-5 py-2.5 sm:py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-lg font-bold text-xs uppercase tracking-wider shadow-sm transition-all flex items-center gap-2">
                        <i class="fas fa-save text-xs"></i> Simpan Unit
                    </button>
                </div>

                @if($errors->any())
                    <div class="mb-4 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
                        <p class="font-black uppercase tracking-wider mb-1">Periksa kembali input berikut:</p>
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="form-create-house" action="{{ route('houses.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                        <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                            <i class="fas fa-location-dot text-indigo-600 text-sm"></i>
                            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">1. Identitas Unit</h3>
                        </div>

                        <div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Wilayah RT <span class="text-rose-500">*</span></label>
                                <select name="rt" id="create_rt" onchange="syncCreateBloks()" required
                                    class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                    @foreach($masterRts as $mRt)
                                        @php $rtDigits = preg_replace('/\D/', '', $mRt->nama_rt); @endphp
                                        <option value="{{ $rtDigits }}" {{ old('rt', $officerRt) == $rtDigits ? 'selected' : '' }}>{{ $mRt->nama_rt }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Wilayah RW</label>
                                <select name="rw" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                    @forelse($masterRws as $mRw)
                                        <option value="{{ preg_replace('/\D/', '', $mRw->nama_rw) }}" {{ old('rw', '09') == preg_replace('/\D/', '', $mRw->nama_rw) ? 'selected' : '' }}>{{ $mRw->nama_rw }}</option>
                                    @empty
                                        <option value="09" selected>RW 09</option>
                                    @endforelse
                                </select>
                            </div>

                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Blok <span class="text-rose-500">*</span></label>
                                <select name="blok" id="create_blok" onchange="syncCreateNoRumah()" required
                                    class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                    <option value="">Pilih Blok</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">No. Rumah <span class="text-rose-500">*</span></label>
                                <select name="no_rumah" id="create_no_rumah" onchange="syncCreateUsername()" required
                                    class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                    <option value="">Pilih No. Rumah</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-4 bg-slate-900 rounded-lg px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <p class="text-[9px] font-black uppercase tracking-widest text-indigo-400">Username Login Hunian</p>
                                <p id="create_username_preview" class="font-mono text-sm font-black text-white mt-0.5">-/-</p>
                            </div>
                            <span class="self-start sm:self-auto px-2.5 py-1 rounded text-[9px] font-black uppercase bg-amber-400/20 text-amber-300 border border-amber-400/30">Password Default 12345678</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
                        <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                            <i class="fas fa-user-tie text-indigo-600 text-sm"></i>
                            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">2. Kepemilikan &amp; Hunian</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Status Kepemilikan <span class="text-rose-500">*</span></label>
                                <select name="occupancy_type" id="create_occupancy" onchange="syncOccupancyHint()"
                                    class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                    <option value="MILIK_SENDIRI" {{ old('occupancy_type') === 'MILIK_SENDIRI' ? 'selected' : '' }}>Milik Sendiri</option>
                                    <option value="DISEWAKAN" {{ old('occupancy_type') === 'DISEWAKAN' ? 'selected' : '' }}>Disewakan</option>
                                </select>
                                <p id="create_occupancy_hint" class="text-[9.5px] text-slate-400 font-medium mt-1">Unit dihuni pemilik (Rumah Utama &amp; login aktif)</p>
                            </div>

                            <div id="create_rental_status_wrap" class="hidden">
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Status Sewa <span class="text-rose-500">*</span></label>
                                <select name="rental_status" id="create_rental_status"
                                    class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                    <option value="KOSONG" {{ old('rental_status', 'KOSONG') === 'KOSONG' ? 'selected' : '' }}>Kosong</option>
                                    <option value="TERISI" {{ old('rental_status') === 'TERISI' ? 'selected' : '' }}>Terisi</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Pemilik Unit</label>
                                <select name="owner_id" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                    <option value="">-- Belum ditentukan --</option>
                                    @foreach($residents as $resident)
                                        <option value="{{ $resident->id }}" {{ old('owner_id') == $resident->id ? 'selected' : '' }}>
                                            {{ $resident->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Kondisi Rumah</label>
                                <select name="condition_status"
                                    class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                                    <option value="LAYAK_HUNI" {{ old('condition_status', 'LAYAK_HUNI') === 'LAYAK_HUNI' ? 'selected' : '' }}>Layak Huni</option>
                                    <option value="RUSAK" {{ old('condition_status') === 'RUSAK' ? 'selected' : '' }}>Rusak</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Tanggal Mulai Dihuni</label>
                                <input type="date" name="occupied_since" value="{{ old('occupied_since') }}"
                                    class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-bold text-xs text-slate-800 outline-none focus:border-indigo-600 focus:bg-white">
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-200 flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
                        <a href="{{ route('houses.index') }}" class="w-full sm:w-auto justify-center px-5 py-2.5 bg-slate-100 text-slate-600 rounded-lg font-bold text-xs hover:bg-slate-200 transition-colors flex items-center gap-2">
                            <i class="fas fa-times"></i> Batal &amp; Kembali
                        </a>
                        <button type="submit" class="w-full sm:w-auto justify-center bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-bold text-xs shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2 uppercase tracking-wider">
                            <i class="fas fa-check-circle"></i> Simpan Unit
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>

<script>
    const masterRtsData = @json($masterRts);
    const initialBlok = @json(old('blok', ''));

    function syncCreateBloks() {
        const rtSelect = document.getElementById('create_rt');
        const blokSelect = document.getElementById('create_blok');
        if (!rtSelect || !blokSelect) return;

        const selectedRt = (rtSelect.value || '').replace(/\D/g, '');
        const rtObj = masterRtsData.find(item => (item.nama_rt || '').replace(/\D/g, '') === selectedRt);

        blokSelect.innerHTML = '<option value="">Pilih Blok</option>';
        (rtObj && rtObj.bloks ? rtObj.bloks : []).forEach(b => {
            const code = (b.nama_blok || '').replace(/^Blok\s+/i, '').trim();
            if (!code) return;
            const opt = document.createElement('option');
            opt.value = code;
            opt.textContent = code;
            if (initialBlok && code.toUpperCase() === String(initialBlok).toUpperCase()) {
                opt.selected = true;
            }
            blokSelect.appendChild(opt);
        });

        syncCreateNoRumah();
    }

    const normNo = s => String(s || '').trim().toUpperCase().replace(/^(\d+)/, (_, d) => d.padStart(2, '0'));
    const existingHousesSet = new Set(@json($existingHouses ?? []).map(s => {
        const [b, n] = String(s).split('|');
        return `${(b || '').trim().toUpperCase()}|${normNo(n)}`;
    }));
    const initialNoRumah = @json(old('no_rumah', ''));

    function syncCreateNoRumah() {
        const rtSelect = document.getElementById('create_rt');
        const blokSelect = document.getElementById('create_blok');
        const noSelect = document.getElementById('create_no_rumah');
        if (!rtSelect || !blokSelect || !noSelect) return;

        const rtDigits = (rtSelect.value || '').replace(/\D/g, '');
        const blokCode = (blokSelect.value || '').trim().toUpperCase();
        const rtObj = masterRtsData.find(r => (r.nama_rt || '').replace(/\D/g, '') === rtDigits);
        const blokObj = (rtObj && rtObj.bloks ? rtObj.bloks : []).find(b => (b.nama_blok || '').replace(/^Blok\s+/i, '').trim().toUpperCase() === blokCode);

        noSelect.innerHTML = '<option value="">Pilih No. Rumah</option>';
        const sortedRumahs = [...(blokObj && blokObj.rumahs ? blokObj.rumahs : [])].sort((a, b) =>
            String(a.nomor_rumah || '').localeCompare(String(b.nomor_rumah || ''), undefined, { numeric: true, sensitivity: 'base' })
        );
        sortedRumahs.forEach(rmh => {
            const no = (rmh.nomor_rumah || '').trim();
            if (!no) return;
            const key = `${blokCode}|${normNo(no)}`;
            if (existingHousesSet.has(key)) return;

            const opt = document.createElement('option');
            opt.value = no;
            opt.textContent = no;
            if (initialNoRumah && no.toUpperCase() === String(initialNoRumah).trim().toUpperCase()) {
                opt.selected = true;
            }
            noSelect.appendChild(opt);
        });

        syncCreateUsername();
    }

    function syncCreateUsername() {
        const blokEl = document.getElementById('create_blok');
        const noEl = document.getElementById('create_no_rumah');
        const preview = document.getElementById('create_username_preview');
        if (!preview) return;

        const blok = blokEl && blokEl.value ? blokEl.value.trim().toUpperCase() : '';
        const no = noEl && noEl.value ? noEl.value.trim().replace(/^(?:no\.?|nomor)\s*/i, '') : '';
        preview.textContent = (blok && no) ? `${blok}/${no}` : '-/-';
    }

    function syncOccupancyHint() {
        const select = document.getElementById('create_occupancy');
        const hint = document.getElementById('create_occupancy_hint');
        const rentalWrap = document.getElementById('create_rental_status_wrap');
        if (!select) return;

        const isRented = select.value === 'DISEWAKAN';
        if (rentalWrap) {
            rentalWrap.classList.toggle('hidden', !isRented);
        }
        if (hint) {
            hint.textContent = isRented
                ? 'Status sewa aktif (otomatis bukan Rumah Utama & login nonaktif)'
                : 'Unit dihuni pemilik (otomatis Rumah Utama & login aktif)';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        syncCreateBloks();
        syncOccupancyHint();
    });
</script>
@include('layouts.auto-reload')
</body>
</html>
