<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman & Agenda RT - Sistem RT</title>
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

            <!-- Main Content Area -->
            <main class="content-area px-2.5 py-2.5 sm:p-5 w-full">
                <div class="w-full pb-20 sm:pb-12">
                    
                    <!-- Distinct Crimson Rose Banner Header -->
                    <div class="bg-gradient-to-r from-rose-800 via-red-900 to-orange-900 rounded-2xl p-3.5 sm:p-6 text-white shadow-xl mb-4 sm:mb-6 flex flex-col md:flex-row md:items-center justify-between gap-3 sm:gap-6 relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="flex items-center gap-2 mb-1 sm:mb-1.5">
                                <span class="px-2 py-0.5 bg-white/20 text-white rounded-md text-[9px] font-black uppercase tracking-wider border border-white/20 backdrop-blur-md">
                                    PORTAL INFORMASI & AGENDA
                                </span>
                                <span class="text-[10.5px] sm:text-xs text-rose-100 font-semibold">&bull; Periode {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('F Y') }}</span>
                            </div>
                            <h1 class="text-base sm:text-2xl font-black text-white uppercase tracking-tight flex items-center gap-2">
                                <i class="fas fa-bullhorn text-amber-300 text-sm sm:text-xl"></i> Pengumuman & Agenda Kegiatan RT
                            </h1>
                            <p class="hidden sm:block text-xs text-rose-100 font-medium mt-1">Pusat informasi kegiatan kerja bakti, rapat warga, posyandu, dan himbauan penting</p>
                        </div>

                        <div class="flex items-center gap-2 relative z-10">
                            <button onclick="openPengumumanModal()" class="w-full sm:w-auto px-4 py-2 sm:px-5 sm:py-2.5 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-xl font-black text-[11px] sm:text-xs uppercase tracking-wider shadow-lg shadow-amber-500/20 transition-all flex items-center justify-center gap-2 active:scale-95">
                                <i class="fas fa-plus-circle text-xs sm:text-sm"></i> Buat Pengumuman Baru
                            </button>
                        </div>

                        <!-- Ambient Glow -->
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                    </div>


                    <!-- Search & Filter Controls -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 mb-6 items-center">
                        
                        <!-- Search Box -->
                        <div class="lg:col-span-4">
                            <div class="relative group">
                                <div class="relative flex items-center">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                        <i class="fas fa-search text-slate-400 group-focus-within:text-indigo-600 transition-colors text-xs"></i>
                                    </div>
                                    <input type="text" id="search-pengumuman" onkeyup="filterPengumumanList()" placeholder="Cari judul pengumuman atau agenda..." 
                                        class="w-full h-10 pl-9 pr-3 bg-white border border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-0 outline-none font-bold text-xs text-slate-700 placeholder:text-slate-400 transition-all">
                                </div>
                            </div>
                        </div>

                        <!-- Segmented Filter -->
                        <div class="lg:col-span-8">
                            <div class="flex h-10 p-1 bg-white rounded-xl shadow-sm border border-slate-200 items-center overflow-x-auto gap-1">
                                <button type="button" onclick="filterCategory('all', this)" class="btn-filter-tag flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-indigo-600 text-white shadow-sm whitespace-nowrap transition-all">
                                    <span>SEMUA AGENDA ({{ count($pengumumans) }})</span>
                                </button>
                                <button type="button" onclick="filterCategory('kerja bakti', this)" class="btn-filter-tag flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-emerald-600 hover:bg-emerald-50 transition-all whitespace-nowrap">
                                    <span>KERJA BAKTI</span>
                                </button>
                                <button type="button" onclick="filterCategory('rapat', this)" class="btn-filter-tag flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-blue-600 hover:bg-blue-50 transition-all whitespace-nowrap">
                                    <span>RAPAT RT</span>
                                </button>
                                <button type="button" onclick="filterCategory('penting', this)" class="btn-filter-tag flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-rose-600 hover:bg-rose-50 transition-all whitespace-nowrap">
                                    <span>HIMBAUAN PENTING</span>
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- ANNOUNCEMENTS GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch" id="pengumuman-container">
                        
                        @forelse($pengumumans as $p)
                            @php
                                $category = $p->category ?? 'Informasi';
                                $gradient = match($category) {
                                    'Penting' => 'from-rose-600 to-red-600',
                                    'Kerja Bakti' => 'from-emerald-600 to-teal-600',
                                    'Rapat' => 'from-amber-500 to-orange-600',
                                    default => 'from-indigo-600 to-violet-600',
                                };
                                $icon = match($category) {
                                    'Penting' => 'fa-exclamation-triangle text-amber-300',
                                    'Kerja Bakti' => 'fa-tools text-emerald-200',
                                    'Rapat' => 'fa-users text-amber-200',
                                    default => 'fa-bullhorn text-indigo-200',
                                };
                            @endphp

                            <div class="pengumuman-card group bg-white rounded-2xl border border-slate-200 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden hover:-translate-y-1 h-full"
                                 data-category="{{ strtolower($p->category ?? '') }}"
                                 data-search="{{ strtolower($p->title . ' ' . $p->content) }}">
                                
                                <div>
                                    <!-- Header Gradient Bar -->
                                    <div class="px-5 py-3 bg-gradient-to-r {{ $gradient }} text-white flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <i class="fas {{ $icon }} text-xs"></i>
                                            <span class="text-[9.5px] font-black tracking-widest uppercase">{{ strtoupper($p->category ?? 'PENGUMUMAN') }}</span>
                                        </div>
                                        @if($p->is_pinned)
                                            <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[8.5px] font-black uppercase tracking-wider shadow-sm flex items-center gap-1">
                                                <i class="fas fa-thumbtack text-[8px]"></i> PINNED
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Card Body -->
                                    <div class="p-5 space-y-3">
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="text-sm font-black text-slate-800 uppercase tracking-tight leading-snug group-hover:text-indigo-600 transition-colors">
                                                {{ $p->title }}
                                            </h3>
                                                                                        <div class="flex items-center gap-1 opacity-90 group-hover:opacity-100 transition-opacity shrink-0">
                                                <button type="button" 
                                                        data-title="{{ $p->title }}" 
                                                        data-category="{{ $p->category }}" 
                                                        data-date="{{ $p->event_date ? \Carbon\Carbon::parse($p->event_date)->translatedFormat('d M Y • H:i') . ' WIB' : 'Pengumuman Umum' }}" 
                                                        data-location="{{ $p->location }}" 
                                                        data-content="{{ $p->content }}" 
                                                        onclick="showPengumumanDetail(this)" 
                                                        title="Lihat Detail Pengumuman" 
                                                        class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 flex items-center justify-center text-xs transition-colors">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" 
                                                        data-id="{{ $p->id }}" 
                                                        data-title="{{ $p->title }}" 
                                                        data-category="{{ $p->category }}" 
                                                        data-date="{{ $p->event_date ? \Carbon\Carbon::parse($p->event_date)->format('Y-m-d') : '' }}" 
                                                        data-time="{{ $p->event_date ? \Carbon\Carbon::parse($p->event_date)->format('H:i') : '08:00' }}" 
                                                        data-location="{{ $p->location }}" 
                                                        data-content="{{ $p->content }}" 
                                                        onclick="showPengumumanEdit(this)" 
                                                        title="Edit Pengumuman" 
                                                        class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 flex items-center justify-center text-xs transition-colors">
                                                    <i class="fas fa-pen"></i>
                                                </button>
                                                <form action="{{ route('pengumuman.toggle-pin', $p->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" title="Sematkan / Pin" class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 hover:text-amber-600 hover:bg-amber-50 flex items-center justify-center text-xs transition-colors">
                                                        <i class="fas fa-thumbtack"></i>
                                                    </button>
                                                </form>
                                                <form id="form-delete-{{ $p->id }}" action="{{ route('pengumuman.destroy', $p->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick="confirmDeletePengumuman({{ $p->id }}, '{{ addslashes($p->title) }}')" title="Hapus Pengumuman" class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center text-xs transition-colors">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        @if(!empty($p->content))
                                            <p class="text-xs text-slate-600 font-medium leading-relaxed line-clamp-4">
                                                {{ $p->content }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Card Footer: Event Date & Location Info -->
                                <div class="px-5 pb-5 pt-2">
                                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 space-y-1.5 text-xs font-semibold text-slate-700">
                                        <div class="flex items-center gap-2">
                                            <i class="far fa-calendar-alt text-indigo-600 w-4 text-center"></i>
                                            <span>{{ $p->event_date ? \Carbon\Carbon::parse($p->event_date)->translatedFormat('d M Y • H:i') . ' WIB' : 'Pengumuman Umum' }}</span>
                                        </div>
                                        @if($p->location)
                                            <div class="flex items-center gap-2">
                                                <i class="fas fa-map-marker-alt text-rose-500 w-4 text-center"></i>
                                                <span>{{ $p->location }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full bg-white rounded-2xl p-8 border border-slate-200 text-center">
                                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto text-2xl mb-3">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <h3 class="text-base font-bold text-slate-800">Belum Ada Pengumuman</h3>
                                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Klik tombol 'Buat Pengumuman' di atas untuk membuat pengumuman RT baru.</p>
                            </div>
                        @endforelse

                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Hidden Form for Creating Pengumuman -->
    <form id="form-create-pengumuman" action="{{ route('pengumuman.store') }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="category" id="input-pengumuman-category">
        <input type="hidden" name="title" id="input-pengumuman-title">
        <input type="hidden" name="event_date" id="input-pengumuman-date">
        <input type="hidden" name="location" id="input-pengumuman-location">
        <input type="hidden" name="content" id="input-pengumuman-content">
    </form>

    <!-- Hidden Form for Updating Pengumuman -->
    <form id="form-update-pengumuman" action="" method="POST" class="hidden">
        @csrf
        @method('PUT')
        <input type="hidden" name="category" id="edit-pengumuman-category">
        <input type="hidden" name="title" id="edit-pengumuman-title">
        <input type="hidden" name="event_date" id="edit-pengumuman-date">
        <input type="hidden" name="location" id="edit-pengumuman-location">
        <input type="hidden" name="content" id="edit-pengumuman-content">
    </form>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function openPengumumanModal() {
            Swal.fire({
                title: 'Buat Pengumuman / Agenda Baru',
                html: `
                    <div class="text-left space-y-3 font-sans">
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Kategori Agenda</label>
                            <select id="swal-kategori-agenda" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                                <option value="Penting">Penting / Darurat</option>
                                <option value="Kerja Bakti">Kerja Bakti Lingkungan</option>
                                <option value="Rapat">Rapat Warga / Pleno</option>
                                <option value="Informasi">Informasi Umum</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Judul Pengumuman</label>
                            <input type="text" id="swal-judul-agenda" placeholder="Contoh: Kerja Bakti Pembersihan Selokan" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Tanggal</label>
                                <input type="date" id="swal-tanggal-agenda" value="${new Date().toISOString().split('T')[0]}" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Jam Waktu</label>
                                <input type="time" id="swal-jam-agenda" value="08:00" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Lokasi / Tempat Kegiatan</label>
                            <input type="text" id="swal-lokasi-agenda" placeholder="Contoh: Balai Warga RT 02 / Lapangan Utama" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Deskripsi / Detail Rincian</label>
                            <textarea id="swal-deskripsi-agenda" rows="3" placeholder="Tuliskan himbauan atau rincian kegiatan..." class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 outline-none"></textarea>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-save"></i> Simpan & Publis',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    const tgl = document.getElementById('swal-tanggal-agenda').value;
                    const jam = document.getElementById('swal-jam-agenda').value || '08:00';
                    document.getElementById('input-pengumuman-category').value = document.getElementById('swal-kategori-agenda').value || 'Informasi';
                    document.getElementById('input-pengumuman-title').value = document.getElementById('swal-judul-agenda').value || 'Pengumuman RT';
                    document.getElementById('input-pengumuman-date').value = tgl ? `${tgl} ${jam}:00` : null;
                    document.getElementById('input-pengumuman-location').value = document.getElementById('swal-lokasi-agenda').value || '';
                    document.getElementById('input-pengumuman-content').value = document.getElementById('swal-deskripsi-agenda').value || '';
                    document.getElementById('form-create-pengumuman').submit();
                }
            });
        }

        function showPengumumanEdit(btn) {
            const data = {
                id: btn.getAttribute('data-id'),
                title: btn.getAttribute('data-title') || '',
                category: btn.getAttribute('data-category') || '',
                date: btn.getAttribute('data-date') || '',
                time: btn.getAttribute('data-time') || '08:00',
                location: btn.getAttribute('data-location') || '',
                content: btn.getAttribute('data-content') || ''
            };

            Swal.fire({
                title: 'Edit Pengumuman / Agenda',
                html: `
                    <div class="text-left space-y-3 font-sans">
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Kategori Agenda</label>
                            <select id="swal-edit-kategori" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                                <option value="Penting" ${data.category === 'Penting' ? 'selected' : ''}>Penting / Darurat</option>
                                <option value="Kerja Bakti" ${data.category === 'Kerja Bakti' ? 'selected' : ''}>Kerja Bakti Lingkungan</option>
                                <option value="Rapat" ${data.category === 'Rapat' ? 'selected' : ''}>Rapat Warga / Pleno</option>
                                <option value="Informasi" ${data.category === 'Informasi' ? 'selected' : ''}>Informasi Umum</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Judul Pengumuman</label>
                            <input type="text" id="swal-edit-judul" value="${data.title}" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Tanggal</label>
                                <input type="date" id="swal-edit-tanggal" value="${data.date}" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Jam Waktu</label>
                                <input type="time" id="swal-edit-jam" value="${data.time}" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Lokasi / Tempat Kegiatan</label>
                            <input type="text" id="swal-edit-lokasi" value="${data.location}" placeholder="Contoh: Balai Warga RT 02" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Deskripsi / Detail Rincian</label>
                            <textarea id="swal-edit-deskripsi" rows="3" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 outline-none">${data.content}</textarea>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-save"></i> Simpan Perubahan',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('form-update-pengumuman');
                    form.action = `/pengumuman/update/${data.id}`;
                    const tgl = document.getElementById('swal-edit-tanggal').value;
                    const jam = document.getElementById('swal-edit-jam').value || '08:00';
                    document.getElementById('edit-pengumuman-category').value = document.getElementById('swal-edit-kategori').value || 'Informasi';
                    document.getElementById('edit-pengumuman-title').value = document.getElementById('swal-edit-judul').value || '';
                    document.getElementById('edit-pengumuman-date').value = tgl ? `${tgl} ${jam}:00` : null;
                    document.getElementById('edit-pengumuman-location').value = document.getElementById('swal-edit-lokasi').value || '';
                    document.getElementById('edit-pengumuman-content').value = document.getElementById('swal-edit-deskripsi').value || '';
                    form.submit();
                }
            });
        }

        function showPengumumanDetail(btn) {
            const title = btn.getAttribute('data-title') || '';
            const category = btn.getAttribute('data-category') || 'Informasi';
            const date = btn.getAttribute('data-date') || 'Pengumuman Umum';
            const location = btn.getAttribute('data-location') || '';
            const content = btn.getAttribute('data-content') || '';

            let bannerGradient = 'from-amber-400 via-orange-400 to-amber-500';
            let pillColor = 'bg-emerald-600 text-white';
            let badgeBg = 'bg-amber-100/80 text-amber-900 border-amber-300';
            let icon = 'fa-bullhorn';

            if (category === 'Penting') {
                bannerGradient = 'from-rose-500 via-red-500 to-rose-600';
                pillColor = 'bg-rose-700 text-white';
                badgeBg = 'bg-white/20 text-white border-white/30';
                icon = 'fa-exclamation-triangle';
            } else if (category === 'Kerja Bakti') {
                bannerGradient = 'from-emerald-500 via-teal-500 to-emerald-600';
                pillColor = 'bg-amber-400 text-slate-950 font-black';
                badgeBg = 'bg-white/20 text-white border-white/30';
                icon = 'fa-tools';
            } else if (category === 'Rapat') {
                bannerGradient = 'from-indigo-600 via-violet-600 to-purple-700';
                pillColor = 'bg-emerald-500 text-white';
                badgeBg = 'bg-white/20 text-white border-white/30';
                icon = 'fa-users';
            }

            Swal.fire({
                padding: 0,
                width: '650px',
                showConfirmButton: true,
                confirmButtonColor: '#0f172a',
                confirmButtonText: '<i class="fas fa-check-circle"></i> Selesai Membaca',
                customClass: {
                    popup: 'rounded-xl shadow-2xl overflow-hidden border-0 font-sans'
                },
                html: `
                    <!-- OFFICIAL POSTER BANNER MODAL -->
                    <div class="bg-gradient-to-br ${bannerGradient} p-6 sm:p-8 text-slate-900 relative min-h-[420px] flex flex-col justify-between">
                        
                        <!-- Top Header Strip & Badges -->
                        <div class="relative z-10">
                            <div class="flex items-center justify-between gap-2 pb-3 mb-4 border-b border-black/10">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-900 animate-pulse"></span>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-900">RUKUN TETANGGA 02 / RW 09</span>
                                </div>
                                <span class="px-3 py-1 rounded-full ${badgeBg} border text-[9.5px] font-black uppercase tracking-wider backdrop-blur-md shadow-sm">
                                    <i class="fas ${icon}"></i> ${category.toUpperCase()}
                                </span>
                            </div>

                            <!-- Dual Megaphone Banner Title -->
                            <div class="relative py-2 flex items-center justify-between">
                                <div class="w-12 h-12 rounded-2xl bg-white/30 backdrop-blur-md flex items-center justify-center text-slate-900 shadow-sm shrink-0 -rotate-12">
                                    <i class="fas fa-bullhorn text-2xl"></i>
                                </div>

                                <div class="text-center px-4 flex-1">
                                    <h1 class="text-2xl sm:text-3xl font-black uppercase tracking-wider text-slate-900 drop-shadow-sm leading-none">
                                        PENGUMUMAN
                                    </h1>
                                     <p class="text-[10px] font-extrabold uppercase tracking-widest text-slate-800/80 mt-1">SIARAN RESMI WARGA RT 02</p>
                                </div>

                                <div class="w-12 h-12 rounded-2xl bg-white/30 backdrop-blur-md flex items-center justify-center text-slate-900 shadow-sm shrink-0 rotate-12">
                                    <i class="fas fa-bell text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Inner White Poster Content Box -->
                        <div class="my-4 relative z-10 bg-white rounded-xl p-5 sm:p-6 shadow-xl border border-slate-100 text-center space-y-4">
                            <!-- Announcement Title -->
                            <h2 class="text-base sm:text-lg font-black text-slate-900 uppercase tracking-tight leading-snug">
                                ${title}
                            </h2>

                            <!-- Content Description -->
                            ${content ? `
                                <div class="text-xs sm:text-sm text-slate-700 font-medium leading-relaxed max-h-52 overflow-y-auto whitespace-pre-line text-center px-2">
                                    ${content}
                                </div>
                            ` : ''}

                            <!-- Event Date Schedule Green Pill Badge -->
                            <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-2">
                                <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full ${pillColor} shadow-md text-xs sm:text-sm font-black uppercase tracking-wider">
                                    <i class="far fa-calendar-alt"></i> ${date}
                                </div>
                                ${location ? `
                                    <div class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-rose-50 text-rose-600 border border-rose-200 text-xs font-bold uppercase shadow-sm">
                                        <i class="fas fa-map-marker-alt text-rose-500"></i> ${location}
                                    </div>
                                ` : ''}
                            </div>
                        </div>

                        <!-- Footer Publisher & WA Button -->
                        <div class="relative z-10 flex items-center justify-between text-xs text-slate-900 font-bold border-t border-black/10 pt-3">
                            <span class="text-[10.5px] uppercase tracking-wider">Diterbitkan Oleh: <strong>Pengurus RT 02 / RW 09</strong></span>
                            <button onclick="window.open('https://wa.me/?text=' + encodeURIComponent('*PENGUMUMAN RT 02*\n\nAgenda: *${title}*\nWaktu: ${date}\n\n- Pengurus RT 02'), '_blank')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-extrabold text-[11px] flex items-center gap-1.5 shadow-md transition-all">
                                <i class="fab fa-whatsapp text-sm"></i> Share WA
                            </button>
                        </div>

                    </div>
                `
            });
        }

        function broadcastWa(title, datetime) {

            Swal.fire({
                title: 'Broadcast WhatsApp Pengumuman',
                text: `Kirim siaran pesan WhatsApp pengumuman "${title}" kepada seluruh warga RT 02?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#25D366',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fab fa-whatsapp"></i> Broadcast Sekarang',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((res) => {
                if (res.isConfirmed) {
                    const text = `*PENGUMUMAN RT 02*\n\nAgenda: *${title}*\nWaktu: ${datetime}\n\nDihimbau kehadiran dan partisipasi seluruh warga. Terima kasih!\n\n- Pengurus RT 02`;
                    window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank');
                }
            });
        }

        let currentCategory = 'all';

        function filterCategory(cat, btnEl) {
            currentCategory = cat.toLowerCase();
            document.querySelectorAll('.btn-filter-tag').forEach(b => {
                b.className = 'btn-filter-tag flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-slate-600 hover:bg-slate-100 transition-all whitespace-nowrap';
            });
            btnEl.className = 'btn-filter-tag flex-1 h-full px-3 flex items-center justify-center gap-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-indigo-600 text-white shadow-sm whitespace-nowrap transition-all';
            filterPengumumanList();
        }

        function filterPengumumanList() {
            const query = (document.getElementById('search-pengumuman')?.value || '').toLowerCase();
            const cards = document.querySelectorAll('.pengumuman-card');

            cards.forEach(card => {
                const cat = (card.getAttribute('data-category') || '').toLowerCase();
                const text = (card.getAttribute('data-search') || '').toLowerCase();

                const matchCat = (currentCategory === 'all' || cat.includes(currentCategory));
                const matchQuery = (!query || text.includes(query));

                if (matchCat && matchQuery) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        }

        function confirmDeletePengumuman(id, title) {
            Swal.fire({
                title: 'Hapus Pengumuman Ini?',
                text: `Pengumuman "${title}" akan dihapus dari sistem secara permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash-alt"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`form-delete-${id}`).submit();
                }
            });
        }

        // SweetAlert2 Flash Notifications
        @if(session('success') || session('error') || $errors->any())
            document.addEventListener('DOMContentLoaded', function () {
                @if(session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: @json(session('success')),
                        confirmButtonText: 'Selesai',
                        confirmButtonColor: '#2a2185',
                        timer: 3500,
                        timerProgressBar: true
                    });
                @elseif(session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Perhatian',
                        text: @json(session('error')),
                        confirmButtonText: 'Tutup',
                        confirmButtonColor: '#e11d48'
                    });
                @elseif($errors->any())
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: @json($errors->first()),
                        confirmButtonText: 'Tutup',
                        confirmButtonColor: '#e11d48'
                    });
                @endif
            });
        @endif
    </script>
    @include('layouts.auto-reload')
</body>
</html>
