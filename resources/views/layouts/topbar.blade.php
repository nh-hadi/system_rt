<!-- =============== Topbar Component =============== -->
<header class="topbar sticky top-0 z-[999] h-14 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md px-3 sm:px-6 flex items-center justify-between border-b border-slate-200 dark:border-slate-800 shadow-sm transition-all w-full">
    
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
    // Live Digital Clock & Date Script
    function updateClock() {
        const now = new Date();
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        const dayName = days[now.getDay()];
        const dateNum = now.getDate();
        const monthName = months[now.getMonth()];
        const year = now.getFullYear();

        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');

        const dateElement = document.getElementById('clock-date');
        const timeElement = document.getElementById('clock-time');

        if (dateElement) dateElement.innerText = `${dayName}, ${dateNum} ${monthName} ${year}`;
        if (timeElement) timeElement.innerText = `${hours}:${minutes}:${seconds}`;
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
    function toggleNotifDropdown() {
        const menu = document.getElementById('notif-dropdown-menu');
        if (!menu) return;
        menu.classList.toggle('hidden');
        if (!menu.classList.contains('hidden')) {
            fetch('{{ route('notifikasi.unread-json') }}')
                .then(res => res.json())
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
                .catch(() => {});
        }
    }

    // Auto-update badge notifikasi & pesan di topbar secara berkala (tanpa perlu reload)
    function autoCheckTopbarNotif() {
        fetch('{{ route('notifikasi.unread-json') }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.json())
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
            .catch(() => {});
    }
    // Periksa notifikasi & pesan setiap 5 detik di background di seluruh halaman
    setInterval(autoCheckTopbarNotif, 5000);

    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('notif-dropdown-wrapper');
        const menu = document.getElementById('notif-dropdown-menu');
        if (wrapper && menu && !wrapper.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });

    @if(!Auth::user() || !Auth::user()->isAdmin())
    // ================= 5-MINUTE AUTO-LOGOUT INACTIVITY SECURITY (NON-SUPERADMIN ONLY) =================
    (function() {
        const INACTIVITY_LIMIT_MS = 5 * 60 * 1000; // 5 Menit (300.000 ms)
        const WARNING_BEFORE_MS = 30 * 1000; // Peringatan 30 detik sebelum logout
        let lastActivityTime = Date.now();
        let warningShown = false;
        let countdownInterval = null;

        function resetInactivityTimer() {
            lastActivityTime = Date.now();
            if (warningShown) {
                hideInactivityWarning();
            }
        }

        // Event listeners untuk mendeteksi interaksi pengguna
        ['mousemove', 'mousedown', 'keydown', 'touchstart', 'scroll', 'click'].forEach(evt => {
            window.addEventListener(evt, resetInactivityTimer, { passive: true });
        });

        // Cek ketika user kembali membuka tab yang sempat di-minimize / ditinggal
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                const elapsed = Date.now() - lastActivityTime;
                if (elapsed >= INACTIVITY_LIMIT_MS) {
                    performAutoLogout();
                }
            }
        });

        function checkInactivity() {
            const elapsed = Date.now() - lastActivityTime;
            const remaining = INACTIVITY_LIMIT_MS - elapsed;

            if (remaining <= 0) {
                performAutoLogout();
            } else if (remaining <= WARNING_BEFORE_MS && !warningShown) {
                showInactivityWarning(Math.ceil(remaining / 1000));
            }
        }

        function showInactivityWarning(secondsLeft) {
            warningShown = true;
            const modal = document.getElementById('inactivity-modal');
            const countdownEl = document.getElementById('inactivity-countdown');
            if (modal) modal.classList.remove('hidden');

            let currentSec = secondsLeft;
            if (countdownEl) countdownEl.innerText = currentSec;

            if (countdownInterval) clearInterval(countdownInterval);
            countdownInterval = setInterval(() => {
                currentSec--;
                if (countdownEl) countdownEl.innerText = Math.max(0, currentSec);
                if (currentSec <= 0) {
                    clearInterval(countdownInterval);
                    performAutoLogout();
                }
            }, 1000);
        }

        function hideInactivityWarning() {
            warningShown = false;
            const modal = document.getElementById('inactivity-modal');
            if (modal) modal.classList.add('hidden');
            if (countdownInterval) {
                clearInterval(countdownInterval);
                countdownInterval = null;
            }
        }

        window.stayLoggedIn = function() {
            resetInactivityTimer();
            // Kirim ping sederhana ke server untuk refresh sesi di backend
            fetch('{{ route('dashboard') }}', { method: 'GET', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .catch(() => {});
        };

        function performAutoLogout() {
            // Trigger submit logout form jika ada
            const logoutForm = document.querySelector('form[action="{{ route('logout') }}"]');
            if (logoutForm) {
                logoutForm.submit();
            } else {
                window.location.href = '{{ route('login') }}';
            }
        }

        // Loop interval pemeriksaan setiap 1 detik
        setInterval(checkInactivity, 1000);
    })();
    @endif
</script>

@if(!Auth::user() || !Auth::user()->isAdmin())
<!-- Inactivity Timeout Warning Modal -->
<div id="inactivity-modal" class="fixed inset-0 z-[99999] flex items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4 hidden">
    <div class="bg-white dark:bg-slate-900 max-w-sm w-full rounded-2xl p-5 border border-amber-300 dark:border-amber-500/40 shadow-2xl text-center space-y-3.5 animate-bounce-short">
        <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-500/15 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl mx-auto border border-amber-200 dark:border-amber-500/30">
            <i class="fas fa-clock-rotate-left"></i>
        </div>
        <div>
            <h3 class="text-base font-black text-slate-900 dark:text-white font-heading">
                Peringatan Batas Aktivitas
            </h3>
            <p class="text-xs text-slate-600 dark:text-slate-300 mt-1 leading-relaxed">
                Anda tidak melakukan aktivitas selama hampir 5 menit. Demi keamanan data, akun Anda akan otomatis logout dalam:
            </p>
            <div class="my-2.5 py-1.5 px-3 bg-amber-50 dark:bg-amber-500/10 rounded-xl inline-block border border-amber-200 dark:border-amber-500/20">
                <span id="inactivity-countdown" class="font-mono text-xl font-black text-amber-700 dark:text-amber-400">30</span>
                <span class="text-xs font-bold text-amber-700 dark:text-amber-400 ml-1">detik</span>
            </div>
        </div>
        <div class="flex items-center gap-2 pt-1">
            <button type="button" onclick="stayLoggedIn()" class="flex-1 py-2.5 px-4 bg-[#2a2185] hover:bg-[#1e176b] text-white text-xs font-bold rounded-xl shadow-md transition-all">
                Saya Masih Di Sini
            </button>
            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                @csrf
                <button type="submit" class="py-2.5 px-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl transition-all">
                    Keluar Sekarang
                </button>
            </form>
        </div>
    </div>
</div>
@endif

<!-- ================= WELCOME POPUP MODAL UPON LOGIN (POPUP TENGAH) ================= -->
@if (session('welcome_user'))
<div id="welcome-modal-overlay" class="fixed inset-0 z-[999999] flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm transition-opacity duration-300 opacity-100" onclick="if(event.target === this) closeWelcomeModal()">
    <div id="welcome-modal-card" class="w-full max-w-sm sm:max-w-md bg-white dark:bg-slate-900 rounded-xl shadow-2xl shadow-black/40 border border-slate-200/90 dark:border-slate-800 overflow-hidden transform transition-all duration-300 scale-100 opacity-100 text-center relative animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Close Button -->
        <button 
            type="button" 
            onclick="closeWelcomeModal()" 
            class="absolute top-3.5 right-3.5 z-20 w-8 h-8 rounded-full bg-black/25 hover:bg-black/50 text-white flex items-center justify-center text-xs transition-all backdrop-blur-md cursor-pointer" 
            title="Tutup Popup"
        >
            <i class="fas fa-times"></i>
        </button>

        <!-- Top Header Hero with Gradient & Ambient Circles -->
        <div class="relative bg-gradient-to-br from-[#2a2185] via-indigo-800 to-[#1e176b] px-6 pt-7 pb-6 text-white overflow-hidden">
            <div class="absolute -top-10 -right-10 w-36 h-36 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
            <div class="absolute -bottom-10 -left-10 w-36 h-36 bg-indigo-400/20 rounded-full blur-xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col items-center">
                <!-- Avatar / Icon with Glowing Aura -->
                <div class="w-16 h-16 rounded-2xl bg-white/15 backdrop-blur-md p-1.5 border-2 border-white/30 shadow-xl shadow-black/20 flex items-center justify-center text-3xl mb-3">
                    👋
                </div>

                <!-- Role Pill Badge -->
                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-emerald-400/20 text-emerald-300 border border-emerald-400/30 text-[10.5px] font-black uppercase tracking-wider mb-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ session('welcome_user')['role'] ?? 'Warga RT 02' }}
                </span>

                <!-- Greeting Title -->
                <h3 class="text-xl sm:text-2xl font-black text-white font-heading tracking-tight leading-tight">
                    <span id="welcome-greeting-text">Selamat Datang</span>,
                </h3>
                <h4 class="text-base sm:text-lg font-extrabold text-indigo-100 font-heading tracking-tight truncate max-w-xs mt-0.5">
                    {{ session('welcome_user')['name'] ?? Auth::user()->name }}!
                </h4>
            </div>
        </div>

        <!-- Body Content -->
        <div class="p-5 sm:p-6 space-y-4">
            <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/60 text-left flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-[#2a2185] dark:text-indigo-400 flex items-center justify-center text-sm shrink-0 border border-indigo-200/50 dark:border-indigo-800/50 mt-0.5">
                    <i class="fas fa-shield-check"></i>
                </div>
                <div>
                    <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                        Sistem Informasi RT 02 Orchid E
                    </h5>
                    <p class="text-[11.5px] text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed font-medium">
                        Anda telah berhasil masuk ke sistem. Sesi akun terverifikasi dan seluruh fitur layanan warga siap digunakan.
                    </p>
                </div>
            </div>

            <!-- Action Button -->
            <button 
                type="button" 
                onclick="closeWelcomeModal()" 
                class="w-full py-3 px-4 bg-gradient-to-r from-[#2a2185] via-indigo-900 to-[#1e176b] hover:from-[#221a6e] hover:to-[#171154] text-white font-bold rounded-2xl shadow-lg shadow-[#2a2185]/25 active:scale-[0.98] transition-all flex items-center justify-center gap-2 text-xs uppercase tracking-wider font-heading cursor-pointer"
            >
                <span>Lanjutkan ke Sistem</span>
                <i class="fas fa-arrow-right text-xs"></i>
            </button>
        </div>

    </div>
</div>

<script>
    (function() {
        const hour = new Date().getHours();
        let greeting = 'Selamat Datang';
        if (hour >= 4 && hour < 11) greeting = 'Selamat Pagi';
        else if (hour >= 11 && hour < 15) greeting = 'Selamat Siang';
        else if (hour >= 15 && hour < 18) greeting = 'Selamat Sore';
        else greeting = 'Selamat Malam';

        const greetingEl = document.getElementById('welcome-greeting-text');
        if (greetingEl) greetingEl.innerText = greeting;

        // Auto close after 7 seconds if not clicked
        window.welcomeModalTimer = setTimeout(closeWelcomeModal, 7000);

        // Close on ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeWelcomeModal();
        });
    })();

    function closeWelcomeModal() {
        if (window.welcomeModalTimer) clearTimeout(window.welcomeModalTimer);
        const overlay = document.getElementById('welcome-modal-overlay');
        const card = document.getElementById('welcome-modal-card');
        if (card) {
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
        }
        if (overlay) {
            overlay.classList.remove('opacity-100');
            overlay.classList.add('opacity-0', 'pointer-events-none');
            setTimeout(() => overlay.remove(), 300);
        }
    }
</script>
@endif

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
