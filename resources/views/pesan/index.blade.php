<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Pesan & Komunikasi - Sistem RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
</head>
<body class="bg-slate-50 dark:bg-slate-950 min-h-screen text-slate-800 dark:text-slate-100 transition-colors">
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area -->
            <main class="content-area p-4 sm:p-6 w-full">
                <div class="w-full pb-12">
                    
                    <!-- Banner Header -->
                    <div class="bg-gradient-to-r from-indigo-700 via-indigo-800 to-slate-900 rounded-2xl p-6 text-white shadow-xl mb-6 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="px-2.5 py-0.5 bg-amber-400 text-slate-900 rounded-md text-[9px] font-black uppercase tracking-wider">
                                    KOMUNIKASI DUA ARAH
                                </span>
                                <span class="text-xs text-indigo-200 font-semibold">• RT 02 / RW 09 Digital</span>
                            </div>
                            <h1 class="text-2xl font-black text-white uppercase tracking-tight flex items-center gap-2.5">
                                <i class="fas fa-comments text-amber-300"></i> Pusat Pesan & Aspirasi Lingkungan
                            </h1>
                            <p class="text-xs text-indigo-100 font-medium mt-1">
                                Kanal komunikasi resmi antara <strong>Pengurus RT</strong> dan <strong>Warga</strong> untuk penyampaian aspirasi, aduan, dan informasi lingkungan.
                            </p>
                        </div>

                        <div class="flex items-center gap-3 relative z-10">
                            <a href="{{ route('pesan.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-900 rounded-xl font-black text-xs uppercase tracking-wider shadow-lg shadow-amber-500/20 transition-all flex items-center gap-2 active:scale-95">
                                <i class="fas fa-pen-to-square"></i> + Tulis Pesan Baru
                            </a>
                        </div>

                        <!-- Ambient Glow -->
                        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
                    </div>



                    <!-- Tabs & Category Filters -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <!-- Navigation Tabs (Kotak Masuk vs Terkirim) -->
                        <div class="flex items-center p-1 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
                            <a href="{{ route('pesan.index', ['tab' => 'inbox']) }}" class="px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-2 {{ $tab !== 'sent' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                                <i class="fas fa-inbox text-xs"></i> Kotak Masuk
                                @if ($unreadCount > 0)
                                    <span class="px-1.5 py-0.2 bg-rose-500 text-white rounded-full text-[10px] font-black">{{ $unreadCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('pesan.index', ['tab' => 'sent']) }}" class="px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-2 {{ $tab === 'sent' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                                <i class="fas fa-paper-plane text-xs"></i> Pesan Terkirim
                                <span class="px-1.5 py-0.2 bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-full text-[10px] font-bold">{{ $sentCount }}</span>
                            </a>
                        </div>

                        <!-- Search Form -->
                        <form method="GET" action="{{ route('pesan.index') }}" class="flex items-center gap-2 w-full sm:w-80">
                            <input type="hidden" name="tab" value="{{ $tab }}">
                            <div class="relative w-full">
                                <i class="fas fa-search absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                                <input 
                                    type="text" 
                                    name="q" 
                                    value="{{ request('q') }}" 
                                    placeholder="Cari pesan atau subjek..." 
                                    class="w-full pl-8 pr-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 shadow-sm"
                                >
                            </div>
                        </form>
                    </div>

                    <!-- Category Pills -->
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-3 mb-4 text-xs">
                        <span class="text-slate-400 font-bold text-[11px] mr-1 shrink-0">Kategori:</span>
                        @php
                            $categories = ['Semua' => null, 'Aspirasi' => 'Aspirasi', 'Keluhan' => 'Keluhan', 'Pertanyaan' => 'Pertanyaan', 'Iuran' => 'Iuran', 'Administrasi' => 'Administrasi'];
                        @endphp
                        @foreach ($categories as $label => $catVal)
                            <a href="{{ route('pesan.index', ['tab' => $tab, 'category' => $catVal, 'q' => request('q')]) }}" class="px-3 py-1.5 rounded-full text-[11px] font-bold transition-all shrink-0 {{ $category === $catVal ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-sm' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:border-indigo-300' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    <!-- Messages List -->
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-sm overflow-hidden">
                        <div class="divide-y divide-slate-100 dark:divide-slate-800/60">
                            @forelse ($messages as $msg)
                                <a href="{{ route('pesan.show', $msg->id) }}" class="p-4 sm:p-5 flex items-start justify-between gap-4 hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors group block {{ !$msg->is_read && $tab !== 'sent' ? 'bg-indigo-50/30 dark:bg-indigo-950/20 font-semibold' : '' }}">
                                    <div class="flex items-start gap-3.5 min-w-0">
                                        <!-- Avatar / Icon -->
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr {{ $msg->sender?->role === 'Pengurus' ? 'from-amber-500 to-orange-500' : 'from-indigo-600 to-violet-600' }} text-white font-black text-xs flex items-center justify-center shrink-0 uppercase shadow-sm">
                                            {{ strtoupper(substr($msg->sender?->name ?: 'U', 0, 1)) }}
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2 flex-wrap mb-1">
                                                <!-- Sender or Recipient Name -->
                                                <span class="text-xs font-bold text-slate-900 dark:text-white">
                                                    @if ($tab === 'sent')
                                                        Kepada: {{ $msg->recipient_role !== 'Individu' ? $msg->recipient_role : ($msg->recipient?->name ?: 'Warga') }}
                                                    @else
                                                        Dari: {{ $msg->sender?->name ?: 'Warga RT' }}
                                                    @endif
                                                </span>

                                                <!-- Role Badge -->
                                                @if ($msg->sender?->role === 'Pengurus')
                                                    <span class="px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider bg-amber-100 text-amber-800 dark:bg-amber-950/50 dark:text-amber-300">
                                                        Pengurus RT
                                                    </span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded-md text-[9px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                        Warga
                                                    </span>
                                                @endif

                                                <!-- Category Badge -->
                                                <span class="px-2 py-0.5 rounded-md text-[9px] font-extrabold uppercase tracking-wider 
                                                    @if($msg->category === 'Aspirasi') bg-sky-100 text-sky-800 dark:bg-sky-950/50 dark:text-sky-300
                                                    @elseif($msg->category === 'Keluhan') bg-rose-100 text-rose-800 dark:bg-rose-950/50 dark:text-rose-300
                                                    @elseif($msg->category === 'Iuran') bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300
                                                    @else bg-purple-100 text-purple-800 dark:bg-purple-950/50 dark:text-purple-300 @endif">
                                                    {{ $msg->category }}
                                                </span>

                                                <!-- Broadcast Pill -->
                                                @if ($msg->recipient_role !== 'Individu')
                                                    <span class="px-2 py-0.5 rounded-md text-[9px] font-black bg-indigo-100 text-indigo-800 dark:bg-indigo-950/50 dark:text-indigo-300 flex items-center gap-1">
                                                        <i class="fas fa-bullhorn text-[8px]"></i> {{ $msg->recipient_role }}
                                                    </span>
                                                @endif
                                            </div>

                                            <!-- Subject -->
                                            <h3 class="text-xs sm:text-sm font-extrabold text-slate-800 dark:text-slate-100 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors truncate">
                                                {{ $msg->subject }}
                                            </h3>

                                            <!-- Snippet Body -->
                                            <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-1 mt-0.5 font-normal">
                                                {{ Str::limit($msg->body, 120) }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Right Meta: Time & Unread Status -->
                                    <div class="text-right shrink-0 flex flex-col items-end gap-1.5">
                                        <span class="text-[11px] text-slate-400 font-mono">
                                            {{ $msg->created_at ? $msg->created_at->diffForHumans() : '' }}
                                        </span>
                                        @if (!$msg->is_read && $tab !== 'sent')
                                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 animate-pulse" title="Pesan Belum Dibaca"></span>
                                        @endif
                                        @if ($msg->replies->count() > 0)
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-500 text-[10px] font-bold flex items-center gap-1">
                                                <i class="fas fa-reply text-[8px]"></i> {{ $msg->replies->count() }}
                                            </span>
                                        @endif
                                    </div>
                                </a>
                            @empty
                                <div class="text-center py-16 px-4">
                                    <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center text-2xl mx-auto mb-3">
                                        <i class="fas fa-envelope-open-text"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300">Belum Ada Pesan di Sini</h4>
                                    <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                                        @if ($tab === 'sent')
                                            Anda belum pernah mengirim pesan atau aspirasi ke pengurus / warga.
                                        @else
                                            Kotak masuk Anda masih kosong. Silakan gunakan tombol tulis pesan untuk memulai percakapan.
                                        @endif
                                    </p>
                                    <div class="mt-4">
                                        <a href="{{ route('pesan.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition-all inline-flex items-center gap-2">
                                            <i class="fas fa-pen"></i> Tulis Pesan Sekarang
                                        </a>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        <!-- Pagination -->
                        @if ($messages->hasPages())
                            <div class="p-4 border-t border-slate-200 dark:border-slate-800">
                                {{ $messages->links() }}
                            </div>
                        @endif
                    </div>

                </div>
            </main>
        </div>
    </div>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success') || session('error') || $errors->any())
        <script>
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
        </script>
    @endif
</body>
</html>
