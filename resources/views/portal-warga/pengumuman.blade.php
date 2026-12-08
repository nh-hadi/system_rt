<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman & Agenda RT - Sistem RT 02 Digital</title>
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
        <!-- Sidebar Khusus Warga -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area (Full Screen Width) -->
            <main class="content-area px-2.5 py-2.5 sm:p-5 w-full">
                <div class="w-full pb-24 lg:pb-12">
                    
                    <!-- Header Banner Pengumuman Warga -->
                    <div class="bg-gradient-to-br from-[#0c2368] via-[#13389a] to-[#1d54d8] rounded-2xl p-3.5 sm:p-6 text-white shadow-lg shadow-blue-950/20 mb-3.5 sm:mb-5 flex flex-col md:flex-row md:items-center justify-between gap-2.5 sm:gap-5 relative overflow-hidden">
                        <div class="relative z-10 space-y-1 sm:space-y-1.5">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 bg-white/15 border border-white/20 text-white rounded-md text-[9px] font-bold uppercase tracking-wider">
                                    PAPAN INFORMASI RT
                                </span>
                                <span class="text-[10.5px] sm:text-xs text-blue-100/90 font-medium">&bull; RW 09 Digital</span>
                            </div>
                            <h1 class="text-base sm:text-2xl font-extrabold text-white tracking-tight flex items-center gap-2">
                                <i class="fas fa-bullhorn text-sky-300 text-sm sm:text-xl"></i> Pengumuman & Agenda Warga
                            </h1>
                            <p class="hidden sm:block text-xs sm:text-sm text-blue-100/90 font-normal max-w-2xl">
                                Pusat informasi terkini seputar kegiatan gotong royong kerja bakti, musyawarah warga, pelayanan posyandu balita/lansia, dan himbauan ketertiban lingkungan.
                            </p>
                        </div>

                        <div class="flex items-center gap-2 relative z-10 shrink-0">
                            <a href="{{ route('pesan.create') }}" class="w-full sm:w-auto px-3.5 py-2 sm:px-5 sm:py-2.5 bg-white/15 hover:bg-white/25 backdrop-blur-md rounded-xl font-bold text-[11px] sm:text-xs text-white border border-white/20 transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-comment-dots text-sky-300 text-xs sm:text-sm"></i> Ada Pertanyaan? Hubungi RT
                            </a>
                        </div>

                        <!-- Ambient Glow -->
                        <div class="absolute -right-12 -bottom-12 w-44 h-44 bg-white/10 rounded-full pointer-events-none"></div>
                    </div>


                    <!-- Search & Category Filters -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-3 sm:p-4 mb-4 sm:mb-6 space-y-3 sm:space-y-4">
                        
                        <!-- Search Box & Filter Row -->
                        <form action="{{ route('portal-warga.pengumuman') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                            <div class="md:col-span-8 relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-slate-400 text-xs"></i>
                                </div>
                                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari judul pengumuman, topik rapat, atau lokasi acara..." 
                                    class="w-full h-11 pl-10 pr-4 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-emerald-600 outline-none transition-all">
                            </div>

                            <div class="md:col-span-4 flex items-center gap-2">
                                <button type="submit" class="flex-1 h-11 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase tracking-wider transition-all shadow-sm flex items-center justify-center gap-2">
                                    <i class="fas fa-filter"></i> Terapkan Filter
                                </button>
                                @if(!empty($search) || !empty($category))
                                    <a href="{{ route('portal-warga.pengumuman') }}" class="h-11 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition-colors flex items-center justify-center" title="Reset Filter">
                                        <i class="fas fa-rotate-left"></i>
                                    </a>
                                @endif
                            </div>
                        </form>

                        <!-- Category Badges Pills -->
                        <div class="flex items-center gap-2 overflow-x-auto pb-1 pt-1 text-xs">
                            <a href="{{ route('portal-warga.pengumuman', ['category' => 'all', 'search' => $search]) }}" 
                                class="px-3.5 py-1.5 rounded-xl font-bold uppercase text-[10px] tracking-wider transition-all whitespace-nowrap {{ empty($category) || $category === 'all' ? 'bg-emerald-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                Semua Agenda ({{ $totalAll }})
                            </a>

                            <a href="{{ route('portal-warga.pengumuman', ['category' => 'Penting', 'search' => $search]) }}" 
                                class="px-3.5 py-1.5 rounded-xl font-bold uppercase text-[10px] tracking-wider transition-all whitespace-nowrap {{ ($category ?? '') === 'Penting' ? 'bg-rose-600 text-white shadow-sm' : 'bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200/60' }}">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Penting ({{ $totalPenting }})
                            </a>

                            <a href="{{ route('portal-warga.pengumuman', ['category' => 'Kerja Bakti', 'search' => $search]) }}" 
                                class="px-3.5 py-1.5 rounded-xl font-bold uppercase text-[10px] tracking-wider transition-all whitespace-nowrap {{ ($category ?? '') === 'Kerja Bakti' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200/60' }}">
                                <i class="fas fa-tools mr-1"></i> Kerja Bakti ({{ $totalKerjaBakti }})
                            </a>

                            <a href="{{ route('portal-warga.pengumuman', ['category' => 'Rapat', 'search' => $search]) }}" 
                                class="px-3.5 py-1.5 rounded-xl font-bold uppercase text-[10px] tracking-wider transition-all whitespace-nowrap {{ ($category ?? '') === 'Rapat' ? 'bg-amber-600 text-white shadow-sm' : 'bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200/60' }}">
                                <i class="fas fa-users mr-1"></i> Rapat RT ({{ $totalRapat }})
                            </a>

                            <a href="{{ route('portal-warga.pengumuman', ['category' => 'Informasi', 'search' => $search]) }}" 
                                class="px-3.5 py-1.5 rounded-xl font-bold uppercase text-[10px] tracking-wider transition-all whitespace-nowrap {{ ($category ?? '') === 'Informasi' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200/60' }}">
                                <i class="fas fa-info-circle mr-1"></i> Informasi ({{ $totalInformasi }})
                            </a>
                        </div>

                    </div>


                    <!-- Announcements Feed Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($pengumumans as $p)
                            @php
                                $cat = $p->category ?? 'Informasi';
                                $badgeStyle = match($cat) {
                                    'Penting' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'Kerja Bakti' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'Rapat' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                };
                                $topGradient = match($cat) {
                                    'Penting' => 'from-rose-600 to-red-600',
                                    'Kerja Bakti' => 'from-emerald-600 to-teal-600',
                                    'Rapat' => 'from-amber-500 to-orange-600',
                                    default => 'from-indigo-600 to-cyan-700',
                                };
                            @endphp

                            <div id="pengumuman-{{ $p->id }}" class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden group hover:-translate-y-1">
                                
                                <div>
                                    <!-- Top Accent Gradient -->
                                    <div class="h-2 w-full bg-gradient-to-r {{ $topGradient }}"></div>

                                    <div class="p-6 space-y-3">
                                        <!-- Category & Pinned Badge -->
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="px-2.5 py-0.5 rounded-lg text-[9.5px] font-black uppercase tracking-wider border {{ $badgeStyle }}">
                                                {{ $cat }}
                                            </span>

                                            @if($p->is_pinned)
                                                <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[9px] font-black uppercase tracking-wider flex items-center gap-1 shadow-sm">
                                                    <i class="fas fa-thumbtack text-[8px]"></i> Disematkan
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Title -->
                                        <h3 class="text-sm font-black text-slate-800 group-hover:text-emerald-700 transition-colors leading-snug">
                                            {{ $p->title }}
                                        </h3>

                                        <!-- Event Date & Location Info -->
                                        @if($p->event_date || $p->location)
                                            <div class="p-3 bg-slate-50 rounded-xl space-y-1 text-xs">
                                                @if($p->event_date)
                                                    <div class="flex items-center gap-2 text-emerald-800 font-bold">
                                                        <i class="far fa-calendar-check text-emerald-600 text-xs shrink-0"></i>
                                                        <span>{{ \Carbon\Carbon::parse($p->event_date)->translatedFormat('l, d F Y • H:i') }} WIB</span>
                                                    </div>
                                                @endif

                                                @if($p->location)
                                                    <div class="flex items-center gap-2 text-slate-600 font-medium">
                                                        <i class="fas fa-map-pin text-rose-500 text-xs shrink-0"></i>
                                                        <span class="truncate">{{ $p->location }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif

                                        <!-- Content Excerpt -->
                                        <p class="text-xs text-slate-600 font-medium leading-relaxed line-clamp-3">
                                            {{ $p->content }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Card Footer Actions -->
                                <div class="p-6 pt-0 border-t border-slate-100 mt-2">
                                    <div class="pt-4 flex items-center justify-between gap-2">
                                        <div class="text-[10px] text-slate-400 font-medium">
                                            <span>Oleh Pengurus RT</span> • {{ $p->created_at->diffForHumans() }}
                                        </div>

                                        <button type="button" 
                                                data-title="{{ $p->title }}"
                                                data-category="{{ $cat }}"
                                                data-date="{{ $p->event_date ? \Carbon\Carbon::parse($p->event_date)->translatedFormat('l, d F Y • H:i') . ' WIB' : 'Pengumuman Umum' }}"
                                                data-location="{{ $p->location ?? 'Lingkungan RT 02 / RW 09' }}"
                                                data-content="{{ $p->content }}"
                                                data-attachment="{{ $p->attachment ? asset('storage/' . $p->attachment) : '' }}"
                                                onclick="openDetailModal(this)"
                                                class="px-3.5 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs transition-colors flex items-center gap-1">
                                            <span>Baca Lengkap</span> <i class="fas fa-arrow-right text-[9px]"></i>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        @empty
                            <div class="col-span-3 text-center py-16 bg-white rounded-xl border border-slate-200 shadow-sm space-y-2">
                                <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-xl">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <h4 class="text-sm font-black text-slate-700">Tidak Ada Pengumuman</h4>
                                <p class="text-xs text-slate-400 max-w-sm mx-auto">Tidak ditemukan pengumuman sesuai kata kunci atau kategori yang Anda pilih.</p>
                                <div class="pt-2">
                                    <a href="{{ route('portal-warga.pengumuman') }}" class="text-xs font-bold text-emerald-600 hover:underline">
                                        Lihat Seluruh Pengumuman &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($pengumumans->hasPages())
                        <div class="mt-8 flex justify-center">
                            {{ $pengumumans->links() }}
                        </div>
                    @endif

                </div>
            </main>
        </div>
    </div>


    <!-- ================= MODAL DETAIL PENGUMUMAN LENGKAP ================= -->
    <div id="detail-modal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-white rounded-xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden my-8 animate-fadeIn">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-emerald-800 to-teal-800 text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-wider bg-white/20 text-white" id="modal-category">
                        PENGUMUMAN
                    </span>
                    <span class="text-xs text-emerald-200">• RT 02 / RW 09</span>
                </div>
                <button type="button" onclick="closeDetailModal()" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 sm:p-8 space-y-4 max-h-[75vh] overflow-y-auto text-slate-800">
                <h2 class="text-base sm:text-lg font-black text-slate-900 leading-snug" id="modal-title">
                    -
                </h2>

                <!-- Event Details Box -->
                <div class="p-4 bg-emerald-50/70 border border-emerald-100 rounded-2xl space-y-2 text-xs">
                    <div class="flex items-center gap-2 text-emerald-900 font-bold">
                        <i class="far fa-calendar-check text-emerald-700 text-sm shrink-0"></i>
                        <span id="modal-date">-</span>
                    </div>

                    <div class="flex items-center gap-2 text-slate-700 font-medium">
                        <i class="fas fa-map-marker-alt text-rose-500 text-sm shrink-0"></i>
                        <span id="modal-location">-</span>
                    </div>
                </div>

                <!-- Main Content Text -->
                <div class="text-xs sm:text-sm text-slate-600 font-normal leading-relaxed whitespace-pre-line pt-2" id="modal-content">
                    -
                </div>

                <!-- Attachment Link -->
                <div id="modal-attachment-wrapper" class="hidden pt-4 border-t border-slate-100">
                    <p class="text-[10.5px] font-bold text-slate-400 uppercase mb-2">Lampiran Berkas:</p>
                    <a href="#" id="modal-attachment-link" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs transition-colors">
                        <i class="fas fa-paperclip text-emerald-600"></i>
                        <span>Buka / Unduh Lampiran Berkas</span>
                    </a>
                </div>

                <!-- Footer Quick CTA -->
                <div class="pt-6 border-t border-slate-100 flex items-center justify-between gap-3 flex-wrap">
                    <a href="{{ route('pesan.create') }}" class="text-xs font-bold text-emerald-700 hover:underline flex items-center gap-1.5">
                        <i class="fas fa-comment-dots text-emerald-600"></i> Ada Pertanyaan Terkait Kegiatan Ini?
                    </a>

                    <button type="button" onclick="closeDetailModal()" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                        Tutup
                    </button>
                </div>

            </div>

        </div>
    </div>


    <!-- SweetAlert2 CDN & Announcement Poster Modal Script -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function openDetailModal(btn) {
            const title = btn.getAttribute('data-title') || 'Pengumuman RT';
            const category = btn.getAttribute('data-category') || 'Informasi';
            const date = btn.getAttribute('data-date') || 'Pengumuman Umum';
            const location = btn.getAttribute('data-location') || '';
            const content = btn.getAttribute('data-content') || '';
            const attachment = btn.getAttribute('data-attachment') || '';

            let bannerGradient = 'from-amber-400 via-amber-500 to-yellow-500';
            let pillColor = 'bg-slate-900 text-white font-black';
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
                    <div class="bg-gradient-to-br ${bannerGradient} p-5 sm:p-8 text-slate-900 relative min-h-[400px] flex flex-col justify-between">
                        
                        <!-- Top Header Strip & Badges -->
                        <div class="relative z-10">
                            <div class="flex items-center justify-between gap-2 pb-3 mb-3 sm:mb-4 border-b border-black/10">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-900 animate-pulse"></span>
                                    <span class="text-[9.5px] sm:text-[10px] font-black uppercase tracking-widest text-slate-900">RUKUN TETANGGA 02 / RW 09</span>
                                </div>
                                <span class="px-3 py-1 rounded-full ${badgeBg} border text-[9px] sm:text-[9.5px] font-black uppercase tracking-wider backdrop-blur-md shadow-sm">
                                    <i class="fas ${icon}"></i> ${category.toUpperCase()}
                                </span>
                            </div>

                            <!-- Dual Megaphone Banner Title -->
                            <div class="relative py-2 flex items-center justify-between">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-white/30 backdrop-blur-md flex items-center justify-center text-slate-900 shadow-sm shrink-0 -rotate-12">
                                    <i class="fas fa-bullhorn text-xl sm:text-2xl"></i>
                                </div>

                                <div class="text-center px-3 sm:px-4 flex-1">
                                    <h1 class="text-xl sm:text-3xl font-black uppercase tracking-wider text-slate-900 drop-shadow-sm leading-none">
                                        PENGUMUMAN
                                    </h1>
                                    <p class="text-[9px] sm:text-[10px] font-extrabold uppercase tracking-widest text-slate-800/80 mt-1">SIARAN RESMI WARGA RT 02</p>
                                </div>

                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-white/30 backdrop-blur-md flex items-center justify-center text-slate-900 shadow-sm shrink-0 rotate-12">
                                    <i class="fas fa-bell text-xl sm:text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Inner White Poster Content Box -->
                        <div class="my-3 sm:my-4 relative z-10 bg-white rounded-xl p-5 sm:p-6 shadow-xl border border-slate-100 text-center space-y-3 sm:space-y-4">
                            <!-- Announcement Title -->
                            <h2 class="text-sm sm:text-lg font-black text-slate-900 uppercase tracking-tight leading-snug">
                                ${title}
                            </h2>

                            <!-- Content Description -->
                            ${content ? `
                                <div class="text-xs sm:text-sm text-slate-700 font-medium leading-relaxed max-h-52 overflow-y-auto whitespace-pre-line text-center px-1 sm:px-2">
                                    ${content}
                                </div>
                            ` : ''}

                            <!-- Event Date Schedule Green Pill Badge -->
                            <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-2">
                                <div class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full ${pillColor} shadow-md text-[11px] sm:text-xs font-black uppercase tracking-wider">
                                    <i class="far fa-calendar-alt"></i> ${date}
                                </div>
                                ${location ? `
                                    <div class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-full bg-rose-50 text-rose-600 border border-rose-200 text-[11px] sm:text-xs font-bold uppercase shadow-sm">
                                        <i class="fas fa-map-marker-alt text-rose-500"></i> ${location}
                                    </div>
                                ` : ''}
                            </div>

                            ${attachment ? `
                                <div class="pt-3 border-t border-slate-100">
                                    <a href="${attachment}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs transition-colors">
                                        <i class="fas fa-paperclip text-emerald-600"></i> Unduh Lampiran Berkas
                                    </a>
                                </div>
                            ` : ''}
                        </div>

                        <!-- Footer Publisher & WA Button -->
                        <div class="relative z-10 flex flex-col sm:flex-row items-center justify-between gap-2.5 text-xs text-slate-900 font-bold border-t border-black/10 pt-3">
                            <span class="text-[10px] sm:text-[10.5px] uppercase tracking-wider text-center sm:text-left">Diterbitkan Oleh: <strong>Pengurus RT 02 / RW 09</strong></span>
                            <button onclick="window.open('https://wa.me/?text=' + encodeURIComponent('*PENGUMUMAN RT 02*\n\nAgenda: *' + title + '*\nWaktu: ' + date + '\n\n- Pengurus RT 02'), '_blank')" class="w-full sm:w-auto px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-extrabold text-[11px] flex items-center justify-center gap-1.5 shadow-md transition-all">
                                <i class="fab fa-whatsapp text-sm"></i> Share WA
                            </button>
                        </div>

                    </div>
                `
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

    <!-- Mobile Bottom Navigation Bar -->
    @include('layouts.bottom-nav')
    <style>
        @keyframes targetPulseBorder {
            0%, 100% { box-shadow: 0 0 0 0 rgba(29, 84, 216, 0); }
            50% { box-shadow: 0 0 0 4px rgba(29, 84, 216, 0.35); border-color: #1d54d8; }
        }
        .target-highlight-pulse { animation: targetPulseBorder 0.85s ease-in-out 3; }
    </style>
    <script>
        (function() {
            const hl = new URLSearchParams(window.location.search).get('highlight');
            if (!hl) return;
            const el = document.getElementById(hl);
            if (el) {
                setTimeout(() => {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    el.classList.add('target-highlight-pulse');
                    setTimeout(() => el.classList.remove('target-highlight-pulse'), 2800);
                }, 150);
            }
        })();
    </script>
</body>
</html>
