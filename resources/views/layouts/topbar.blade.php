<!-- =============== Topbar Component =============== -->
<header class="topbar sticky top-0 z-[999] h-14 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md px-3 sm:px-6 hidden md:flex items-center justify-between border-b border-slate-200 dark:border-slate-800 shadow-sm transition-all w-full">
    
    @php
        $yieldTitle = trim($__env->yieldContent('title'));
        if (!empty($yieldTitle) && $yieldTitle !== 'Dashboard') {
            $topbarTitle = $yieldTitle;
            $topbarIcon = 'fas fa-layer-group text-indigo-500';
        } elseif (isset($pageTitle) && !empty($pageTitle)) {
            $topbarTitle = $pageTitle;
            $topbarIcon = 'fas fa-layer-group text-indigo-500';
        } elseif (isset($title) && !empty($title)) {
            $topbarTitle = $title;
            $topbarIcon = 'fas fa-layer-group text-indigo-500';
        } else {
            [$topbarTitle, $topbarIcon] = match (true) {
                Request::is('bagan-pengurus*') || Request::is('pengurus/bagan*') => ['Bagan Kepengurusan RT', 'fas fa-sitemap text-amber-500'],
                Request::is('pengurus/create') => ['Tambah Pengurus RT', 'fas fa-user-plus text-indigo-500'],
                Request::is('pengurus/*/edit') => ['Edit Pengurus RT', 'fas fa-user-pen text-indigo-500'],
                Request::is('pengurus/*') => ['Detail Pengurus RT', 'fas fa-user-shield text-indigo-500'],
                Request::is('pengurus') => ['Data Pengurus RT', 'fas fa-user-shield text-indigo-500'],

                Request::is('master-rumah/create') => ['Tambah Unit Rumah', 'fas fa-house-circle-check text-cyan-500'],
                Request::is('master-rumah/*/edit') => ['Edit Unit Rumah', 'fas fa-house-chimney-crack text-cyan-500'],
                Request::is('master-rumah*') => ['Master Rumah', 'fas fa-house-chimney text-cyan-500'],

                Request::is('warga/create') => ['Tambah Warga / KK', 'fas fa-user-plus text-emerald-500'],
                Request::is('warga/add-member*') => ['Tambah Anggota Keluarga', 'fas fa-users-line text-emerald-500'],
                Request::is('warga/*/edit') => ['Edit Data Warga', 'fas fa-user-pen text-emerald-500'],
                Request::is('warga/*') => ['Detail Data Warga & KK', 'fas fa-id-card text-emerald-500'],
                Request::is('warga*') => ['Data Warga & KK', 'fas fa-users text-emerald-500'],

                Request::is('iuran/create') => ['Buat Tagihan Iuran', 'fas fa-file-invoice-dollar text-amber-500'],
                Request::is('iuran/*') => ['Detail & Verifikasi Iuran', 'fas fa-money-check-dollar text-amber-500'],
                Request::is('iuran*') || Request::is('keuangan*') => ['Keuangan & Iuran RT', 'fas fa-wallet text-amber-500'],

                Request::is('tagihan-saya*') || Request::is('portal-warga/tagihan*') => ['Tagihan Saya', 'fas fa-receipt text-emerald-500'],
                Request::is('riwayat-kas*') => ['Riwayat Kas & Laporan', 'fas fa-history text-indigo-500'],

                Request::is('pengumuman*') || Request::is('portal-warga/pengumuman*') => ['Pengumuman & Agenda RT', 'fas fa-bullhorn text-amber-500'],

                Request::is('surat/create') => ['Buat Pengajuan Surat', 'fas fa-file-circle-plus text-cyan-500'],
                Request::is('surat/*') => ['Detail Layanan Surat', 'fas fa-file-lines text-cyan-500'],
                Request::is('surat*') => ['Layanan Surat Pengantar', 'fas fa-file-signature text-cyan-500'],

                Request::is('pesan/create') => ['Tulis Pesan & Aspirasi', 'fas fa-comment-medical text-amber-500'],
                Request::is('pesan/*') => ['Percakapan Pesan & Aspirasi', 'fas fa-comments text-amber-500'],
                Request::is('pesan*') => ['Pesan & Aspirasi Warga', 'fas fa-comments text-amber-500'],

                Request::is('notifikasi*') => ['Pusat Notifikasi', 'fas fa-bell text-rose-500'],
                Request::is('log-keamanan*') => ['Log Keamanan & Audit', 'fas fa-shield-halved text-emerald-500'],
                Request::is('pengaturan*') => ['Pengaturan', 'fas fa-sliders text-cyan-500'],
                Request::is('hak-akses*') => ['Manajemen Hak Akses & Role', 'fas fa-user-gear text-amber-500'],

                Request::is('portal-warga/profil*') => ['Profil Akun Saya', 'fas fa-circle-user text-indigo-500'],
                Request::is('portal-warga*') => ['Beranda Portal Warga', 'fas fa-house-chimney text-emerald-500'],

                Request::is('/') || Request::is('dashboard') => (session('active_portal_mode') === 'warga' || (Auth::check() && Auth::user()->isWarga())) 
                    ? ['Beranda Layanan Warga', 'fas fa-house-chimney text-emerald-500'] 
                    : ['Dashboard Utama RT', 'fas fa-home text-indigo-500'],

                default => ['Dashboard RT', 'fas fa-home text-indigo-500'],
            };
        }
    @endphp

    <!-- Left Section: Mobile Hamburger Toggle & Page Title -->
    <div class="flex items-center gap-2 sm:gap-3 min-w-0 flex-1 mr-2">
        <button type="button" id="sidebarCollapse" onclick="toggleSidebar()" class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center text-sm shrink-0 transition-colors" title="Toggle Sidebar">
            <i class="fas fa-bars-staggered"></i>
        </button>
        
        <div class="flex items-center gap-2 min-w-0">
            <i class="{{ $topbarIcon }} text-xs sm:text-sm hidden sm:inline shrink-0"></i>
            <h5 class="text-xs sm:text-base font-extrabold text-slate-800 dark:text-slate-100 truncate tracking-tight">
                {{ $topbarTitle }}
            </h5>
        </div>
    </div>

    <!-- Right Section: Date, Clock, Dark Mode Toggle & User Profile -->
    <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
        
        <!-- Live Date (Hidden on Mobile) -->
        <div class="hidden lg:flex items-center gap-1.5 px-3 py-1 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-full text-xs font-bold border border-slate-200 dark:border-slate-700">
            <i class="far fa-calendar-alt text-indigo-600 dark:text-indigo-400 text-xs"></i>
            <span id="clock-date">Memuat...</span>
        </div>
        
        <!-- Live Digital Clock (Hidden on Mobile Screens <= 640px) -->
        <div class="hidden sm:flex items-center gap-1.5 px-3 py-1 bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-full text-xs font-mono font-bold shadow-sm">
            <i class="fas fa-clock text-[10px]"></i>
            <span id="clock-time">00:00:00</span>
        </div>

        @php
            $topbarUser = Auth::user();
            $topbarNotifCount = 0;
            $topbarMessageCount = 0;
            if ($topbarUser) {
                if ($topbarUser->isPengurus()) {
                    $topbarNotifCount = \App\Models\AppNotification::where(function ($q) use ($topbarUser) {
                        $q->where('user_id', $topbarUser->id)
                          ->orWhere('target_role', 'Semua')
                          ->orWhere('target_role', 'Pengurus');
                    })->where('type', '!=', 'pesan')->where('is_read', false)->count();

                    $topbarMessageCount = \App\Models\Message::where(function($q) use ($topbarUser) {
                        $q->where('recipient_id', $topbarUser->id)
                          ->orWhere('recipient_role', 'Semua Pengurus');
                    })->where('is_read', false)->count();
                } else {
                    $topbarNotifCount = \App\Models\AppNotification::where(function ($q) use ($topbarUser) {
                        $q->where('user_id', $topbarUser->id)
                          ->orWhere('target_role', 'Semua')
                          ->orWhere('target_role', 'Warga');
                    })->where('type', '!=', 'pesan')->where('is_read', false)->count();

                    $topbarMessageCount = \App\Models\Message::where(function($q) use ($topbarUser) {
                        $q->where('recipient_id', $topbarUser->id)
                          ->orWhere('recipient_role', 'Semua Warga');
                    })->where('is_read', false)->count();
                }
            }
            $topbarTotalCount = $topbarNotifCount + $topbarMessageCount;
        @endphp

        <!-- Quick Message Button (Khusus Chat & Pesan Belum Dibaca) -->
        <a href="{{ route('notifikasi.index') }}" title="Pesan & Obrolan Warga" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center text-xs transition-all border border-slate-200 dark:border-slate-700 relative">
            <i class="fas fa-comment-dots text-amber-500 text-xs"></i>
            <span id="topbar-message-badge" class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-amber-500 text-slate-950 text-[10px] font-black rounded-full flex items-center justify-center shadow-sm border-2 border-white dark:border-slate-900 leading-none {{ $topbarMessageCount > 0 ? '' : 'hidden' }}">
                {{ $topbarMessageCount > 99 ? '99+' : $topbarMessageCount }}
            </span>
        </a>

        <!-- Notification Bell Dropdown (Pusat Notifikasi: Agenda, Sistem, Tagihan & Pesan) -->
        <div class="relative" id="notif-dropdown-wrapper">
            <button type="button" onclick="toggleNotifDropdown()" title="Pusat Notifikasi" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center text-xs transition-all border border-slate-200 dark:border-slate-700 relative">
                <i class="fas fa-bell text-indigo-500 text-xs"></i>
                <span id="topbar-notif-badge" class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-rose-500 text-white text-[10px] font-black rounded-full flex items-center justify-center shadow-sm border-2 border-white dark:border-slate-900 leading-none {{ $topbarTotalCount > 0 ? '' : 'hidden' }}">
                    {{ $topbarTotalCount > 99 ? '99+' : $topbarTotalCount }}
                </span>
            </button>

            <!-- Dropdown Menu -->
            <div id="notif-dropdown-menu" class="hidden absolute right-0 mt-2 w-72 sm:w-80 bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800 z-50 overflow-hidden">
                <div class="p-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/30">
                    <span class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fas fa-bell text-amber-500"></i> Notifikasi
                    </span>
                    <a href="{{ route('notifikasi.index') }}" class="text-[10px] text-indigo-600 dark:text-indigo-400 font-bold hover:underline">
                        Buka Semua
                    </a>
                </div>
                <div class="max-h-64 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800 text-xs" id="notif-dropdown-items">
                    <div class="p-3 text-center text-slate-400 text-xs">Memuat notifikasi...</div>
                </div>
                <div class="p-2.5 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800 text-center">
                    <a href="{{ route('notifikasi.index') }}" class="text-[11px] font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 block">
                        Lihat Pusat Notifikasi &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Mode Switcher Pill Button (Khusus Pengurus RT & Admin) -->
        @if($topbarUser && ($topbarUser->isPengurus() || $topbarUser->isAdmin()) && !$topbarUser->isWarga())
            @if(session('active_portal_mode') === 'warga')
                <a href="{{ route('switch-mode', 'pengurus') }}" class="px-2.5 sm:px-3 py-1 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 rounded-full text-xs font-black shadow-md flex items-center gap-1.5 transition-all transform active:scale-95 border border-amber-300" title="Kembali ke Panel Manajemen Pengurus RT">
                    <i class="fas fa-arrow-right-arrow-left text-[11px]"></i>
                    <span class="hidden sm:inline">Mode Pengurus</span>
                    <span class="sm:hidden text-[11px]">Pengurus</span>
                </a>
            @else
                <a href="{{ route('switch-mode', 'warga') }}" class="px-2.5 sm:px-3 py-1 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 rounded-full text-xs font-bold border border-emerald-300 dark:border-emerald-700 flex items-center gap-1.5 transition-all transform active:scale-95 shadow-sm" title="Beralih ke Tampilan Portal Warga (Layanan Mandiri)">
                    <i class="fas fa-arrow-right-arrow-left text-[11px] text-emerald-600 dark:text-emerald-400"></i>
                    <span class="hidden sm:inline">Mode Warga</span>
                    <span class="sm:hidden text-[11px]">Warga</span>
                </a>
            @endif
        @endif

        <!-- Dark/Light Theme Toggle Button -->
        <button type="button" id="theme-toggle" onclick="toggleThemeMode()" title="Toggle Dark/Light Mode" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center text-xs transition-all border border-slate-200 dark:border-slate-700">
            <i class="fas fa-moon" id="theme-icon"></i>
        </button>

        <!-- User Profile Avatar Badge & Logout -->
        <div class="flex items-center gap-2 p-1 sm:pl-3 bg-slate-100 dark:bg-slate-800 rounded-full border border-slate-200 dark:border-slate-700">
            <a href="{{ route('portal-warga.profil') }}" class="flex items-center gap-2 hover:opacity-80 transition-opacity" title="Buka Profil Saya">
                <div class="hidden md:block text-right leading-tight">
                    <span class="block text-xs font-extrabold text-slate-800 dark:text-slate-100">{{ Auth::user()->name ?? 'Pengurus RT' }}</span>
                    <span class="text-[9px] font-bold {{ Auth::user()->isWarga() ? 'text-emerald-600 dark:text-emerald-400' : 'text-indigo-600 dark:text-indigo-400' }} uppercase tracking-wider">
                        {{ Auth::user()->isWarga() ? 'Warga RT 02' : (Auth::user()->role ?? 'Pengurus') }}
                    </span>
                </div>
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-gradient-to-tr {{ Auth::user()->isWarga() ? 'from-emerald-600 to-teal-600' : 'from-indigo-600 to-violet-600' }} text-white font-black text-xs flex items-center justify-center uppercase shadow-sm">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline m-0 p-0" title="Keluar dari Akun">
                @csrf
                <button type="submit" class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/60 flex items-center justify-center text-xs transition-colors border border-rose-200/60 dark:border-rose-800/40" title="Keluar / Logout">
                    <i class="fas fa-arrow-right-from-bracket text-[11px]"></i>
                </button>
            </form>
        </div>

    </div>
</header>

<!-- Mobile Sidebar Backdrop Overlay -->
<div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[9998] hidden md:hidden"></div>

<!-- Universal Floating Mobile Bottom Navigation Dock -->
@include('layouts.bottom-nav')

<script>
    // Live Digital Clock & Date Script (Hemat resource: hanya update saat tab aktif)
    function updateClock() {
        if (document.hidden) return;
        const dateElement = document.getElementById('clock-date');
        const timeElement = document.getElementById('clock-time');
        if (!dateElement && !timeElement) return;

        const now = new Date();
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        if (dateElement) {
            dateElement.innerText = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
        }
        if (timeElement) {
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            timeElement.innerText = `${h}:${m}:${s}`;
        }
    }

    setInterval(updateClock, 1000);
    updateClock();

    // Universal Sidebar Toggle Handler (Desktop Collapse & Mobile Drawer)
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (sidebar) {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('active');
                if (overlay) {
                    if (sidebar.classList.contains('active')) {
                        overlay.classList.remove('hidden');
                    } else {
                        overlay.classList.add('hidden');
                    }
                }
            } else {
                sidebar.classList.toggle('collapsed');
            }
        }
    }

    function toggleThemeMode() {
        document.documentElement.classList.toggle('dark');
        const icon = document.getElementById('theme-icon');
        if (document.documentElement.classList.contains('dark')) {
            if (icon) icon.className = 'fas fa-sun text-amber-400';
        } else {
            if (icon) icon.className = 'fas fa-moon';
        }
    }

    // Notification Dropdown Toggle & Fetch
    let isFetchingDropdown = false;
    function toggleNotifDropdown() {
        const menu = document.getElementById('notif-dropdown-menu');
        if (!menu) return;
        menu.classList.toggle('hidden');
        if (!menu.classList.contains('hidden') && !isFetchingDropdown) {
            isFetchingDropdown = true;
            fetch('{{ route('notifikasi.unread-json') }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => {
                    if (!res.ok) throw new Error('Network error');
                    return res.json();
                })
                .then(data => {
                    const badge = document.getElementById('topbar-notif-badge');
                    const totalCount = typeof data.total_unread !== 'undefined' ? data.total_unread : (typeof data.count !== 'undefined' ? data.count : 0);
                    if (badge) {
                        if (totalCount > 0) {
                            badge.innerText = totalCount > 99 ? '99+' : totalCount;
                            badge.classList.remove('hidden');
                        } else {
                            badge.classList.add('hidden');
                        }
                    }

                    const msgBadge = document.getElementById('topbar-message-badge');
                    if (msgBadge && typeof data.message_count !== 'undefined') {
                        if (data.message_count > 0) {
                            msgBadge.innerText = data.message_count > 99 ? '99+' : data.message_count;
                            msgBadge.classList.remove('hidden');
                        } else {
                            msgBadge.classList.add('hidden');
                        }
                    }

                    const container = document.getElementById('notif-dropdown-items');
                    if (!container) return;
                    if (!data.notifications || data.notifications.length === 0) {
                        container.innerHTML = '<div class="p-4 text-center text-slate-400 text-xs">Tidak ada notifikasi baru</div>';
                        return;
                    }
                    container.innerHTML = data.notifications.map(n => `
                        <a href="${n.action_url || '{{ route('notifikasi.index') }}'}" class="p-3 flex items-start gap-2.5 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors block">
                            <div class="w-7 h-7 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-xs shrink-0 mt-0.5">
                                <i class="${n.icon || 'fas fa-bell'}"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="text-xs font-bold text-slate-800 dark:text-white truncate">${n.title}</h4>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-1">${n.message}</p>
                                <span class="text-[9px] text-slate-400 font-mono mt-0.5 block">${n.time_ago}</span>
                            </div>
                        </a>
                    `).join('');
                })
                .catch(() => {})
                .finally(() => { isFetchingDropdown = false; });
        }
    }

    // Auto-update badge notifikasi & pesan di topbar secara berkala (Ringan & hemat daya)
    let isFetchingTopbarNotif = false;
    function autoCheckTopbarNotif() {
        if (document.hidden || isFetchingTopbarNotif) return;
        isFetchingTopbarNotif = true;

        fetch('{{ route('notifikasi.unread-json') }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => {
                if (!res.ok) throw new Error('Status ' + res.status);
                return res.json();
            })
            .then(data => {
                const badge = document.getElementById('topbar-notif-badge');
                const totalCount = typeof data.total_unread !== 'undefined' ? data.total_unread : (typeof data.count !== 'undefined' ? data.count : 0);
                if (badge) {
                    if (totalCount > 0) {
                        badge.innerText = totalCount > 99 ? '99+' : totalCount;
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                }

                const msgBadge = document.getElementById('topbar-message-badge');
                if (msgBadge && typeof data.message_count !== 'undefined') {
                    if (data.message_count > 0) {
                        msgBadge.innerText = data.message_count > 99 ? '99+' : data.message_count;
                        msgBadge.classList.remove('hidden');
                    } else {
                        msgBadge.classList.add('hidden');
                    }
                }
            })
            .catch(() => {})
            .finally(() => { isFetchingTopbarNotif = false; });
    }

    // Polling setiap 30 detik saat tab aktif
    setInterval(autoCheckTopbarNotif, 30000);

    // Langsung cek notifikasi terbaru saat user kembali membuka aplikasi/tab
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            updateClock();
            autoCheckTopbarNotif();
        }
    });

    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('notif-dropdown-wrapper');
        const menu = document.getElementById('notif-dropdown-menu');
        if (wrapper && menu && !wrapper.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });

    @if(!Auth::user() || !Auth::user()->isAdmin())
    // ================= SEAMLESS SESSION KEEP-ALIVE & USER ACTIVITY HANDLING =================
    (function() {
        let lastPingTime = Date.now();
        const PING_INTERVAL = 10 * 60 * 1000; // Ping perpanjang sesi setiap 10 menit jika aktif

        function keepSessionAlive() {
            const now = Date.now();
            if (now - lastPingTime > PING_INTERVAL) {
                lastPingTime = now;
                fetch('{{ route('notifikasi.unread-json') }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .catch(() => {});
            }
        }

        // Listener interaksi yang sangat ringan & di-throttle agar performa mobile 60 FPS
        let throttleTimer = null;
        function throttledActivityHandler() {
            if (throttleTimer) return;
            throttleTimer = setTimeout(() => {
                throttleTimer = null;
                keepSessionAlive();
            }, 15000);
        }

        ['touchstart', 'click', 'keydown'].forEach(evt => {
            window.addEventListener(evt, throttledActivityHandler, { passive: true });
        });
    })();
    @endif
</script>





<!-- SweetAlert2 Global Listener di Topbar jika belum dimuat halaman -->
@if(session('success') || session('error') || $errors->any())
<script>
    (function() {
        function triggerGlobalSwal() {
            if (typeof Swal !== 'undefined') {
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
            } else {
                const script = document.createElement('script');
                script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
                script.onload = triggerGlobalSwal;
                document.head.appendChild(script);
            }
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', triggerGlobalSwal);
        } else {
            triggerGlobalSwal();
        }
    })();
</script>
@endif

<!-- Global Mobile Pull-to-Refresh -->
<style>html, body { overscroll-behavior-y: contain; }</style>
<div id="global-ptr-pill" class="fixed top-3 left-1/2 -translate-x-1/2 z-[99999] hidden items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/95 dark:bg-slate-900/95 border border-slate-200 dark:border-slate-700 shadow-lg text-[11px] font-bold text-[#1d54d8] dark:text-sky-300 pointer-events-none">
    <i class="fas fa-arrows-rotate animate-spin"></i>
    <span id="global-ptr-text">Tarik untuk refresh</span>
</div>
<script>
    (function() {
        if (window.__globalPtrInit) return;
        window.__globalPtrInit = true;
        const pill = document.getElementById('global-ptr-pill');
        const txt = document.getElementById('global-ptr-text');
        if (!pill || !txt) return;

        function isAtTop(target) {
            if ((window.scrollY || document.documentElement.scrollTop || 0) > 2) return false;
            let el = target;
            while (el && el !== document.body) {
                if (el.scrollHeight > el.clientHeight + 2 && el.scrollTop > 2) {
                    const ov = getComputedStyle(el).overflowY;
                    if (ov === 'auto' || ov === 'scroll') return false;
                }
                el = el.parentElement;
            }
            return true;
        }

        let startY = 0, pulling = false;
        window.addEventListener('touchstart', e => {
            if (e.touches.length === 1 && isAtTop(e.target)) {
                startY = e.touches[0].clientY;
                pulling = true;
            }
        }, { passive: true });

        window.addEventListener('touchmove', e => {
            if (!pulling) return;
            const dy = e.touches[0].clientY - startY;
            if (dy > 30 && isAtTop(e.target)) {
                pill.classList.remove('hidden');
                pill.classList.add('flex');
                txt.innerText = dy > 80 ? 'Lepas untuk refresh...' : 'Tarik untuk refresh';
            } else if (dy < 0) {
                pulling = false;
                pill.classList.add('hidden');
                pill.classList.remove('flex');
            }
        }, { passive: true });

        window.addEventListener('touchend', e => {
            if (!pulling) return;
            pulling = false;
            const dy = e.changedTouches[0].clientY - startY;
            if (dy > 80 && isAtTop(e.target)) {
                txt.innerText = 'Memuat ulang...';
                window.location.reload();
            } else {
                pill.classList.add('hidden');
                pill.classList.remove('flex');
            }
        }, { passive: true });
    })();
</script>
