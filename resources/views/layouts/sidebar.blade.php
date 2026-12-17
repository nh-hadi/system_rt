<!-- =============== Sidebar (Perpustakaan Style) =============== -->
<nav id="sidebar">
    <div class="sidebar-header">
        <div class="header-top">
            <div class="w-8 h-8 rounded-lg overflow-hidden shrink-0 bg-white flex items-center justify-center p-0.5 border border-slate-200/80 shadow-sm">
                <img src="{{ asset('img/harvest_city.jpg') }}" alt="Harvest City" class="w-full h-full object-contain">
            </div>
            <div class="logo-text min-w-0">
                <h1 class="brand-name" style="font-size: 0.76rem; font-weight: 800; letter-spacing: -0.2px; white-space: nowrap;">CLUSTER ORCHID E</h1>
                <span class="brand-tagline font-extrabold" style="font-size: 0.58rem; letter-spacing: 0.8px;">HARVEST CITY</span>
            </div>
        </div>
    </div>

    @php
        $authUser = Auth::user();
        $isWargaRole = $authUser && $authUser->isWarga();
        $isPengurusOrAdmin = $authUser && ($authUser->isPengurus() || $authUser->isAdmin());
        $isModeWarga = $isWargaRole || (session('active_portal_mode') === 'warga');
        $maintStatus = \App\Models\RolePermission::getMaintenanceStatus();
    @endphp

    <p class="menu-label">{{ $isModeWarga ? 'Menu Layanan Warga' : 'Menu Utama' }}</p>

    <ul class="list-unstyled components">
        {{-- 1. Dashboard Utama --}}
        @if($isModeWarga)
            <li class="{{ Request::is('portal-warga') && !Request::is('portal-warga/*') ? 'active' : '' }}">
                <a href="{{ route('portal-warga.index') }}">
                    <i class="fas fa-home menu-icon text-emerald-400"></i>
                    <span>Beranda Warga</span>
                </a>
            </li>
        @elseif($authUser->canAccessMenu('dashboard'))
            <li class="{{ Request::is('/') || Request::is('dashboard') ? 'active' : '' }}">
                <a href="{{ url('/') }}">
                    <i class="fas fa-home menu-icon"></i>
                    <span>Dashboard RT</span>
                    @if(!empty($maintStatus['dashboard']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- 2. Data Pengurus RT (Khusus Mode Pengurus) --}}
        @if(!$isModeWarga && $authUser->canAccessMenu('pengurus'))
            <li class="{{ Request::is('pengurus') || Request::is('pengurus/create') || Request::is('pengurus/*/edit') ? 'active' : '' }}">
                <a href="{{ url('/pengurus') }}">
                    <i class="fas fa-user-shield menu-icon"></i>
                    <span>Pengurus RT</span>
                    @if(!empty($maintStatus['pengurus']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- 3. Data Warga & KK (Khusus Mode Pengurus) --}}
        @if(!$isModeWarga && $authUser->canAccessMenu('warga'))
            <li class="{{ Request::is('warga*') ? 'active' : '' }}">
                <a href="{{ url('/warga') }}">
                    <i class="fas fa-users menu-icon"></i>
                    <span>Data Warga</span>
                    @if(!empty($maintStatus['warga']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- 3b. Master Rumah (Khusus Mode Pengurus) --}}
        @if(!$isModeWarga && $authUser->canAccessMenu('houses'))
            <li class="{{ Request::is('master-rumah*') ? 'active' : '' }}">
                <a href="{{ route('houses.index') }}">
                    <i class="fas fa-house-chimney menu-icon text-cyan-300"></i>
                    <span>Master Rumah</span>
                    @if(!empty($maintStatus['houses']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- 4. Keuangan & Iuran RT (Kelola Iuran Seluruh Warga - Mode Pengurus) --}}
        @if(!$isModeWarga && $authUser->canAccessMenu('iuran'))
            <li class="{{ Request::is('iuran*') || Request::is('keuangan*') ? 'active' : '' }}">
                <a href="{{ url('/iuran') }}">
                    <i class="fas fa-wallet menu-icon text-amber-300"></i>
                    <span>Keuangan & Iuran</span>
                    @if(!empty($maintStatus['iuran']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- 4b. Menu Khusus: Tagihan Saya (Tampil untuk semua mode) --}}
        @if($authUser->canAccessMenu('tagihan_saya') || $isWargaRole)
            <li class="{{ Request::is('tagihan-saya*') || Request::is('portal-warga/tagihan*') ? 'active' : '' }}">
                <a href="{{ route('tagihan-saya.index') }}">
                    <i class="fas fa-receipt menu-icon text-emerald-400"></i>
                    <span>Tagihan Saya</span>
                    @if(!empty($maintStatus['tagihan_saya']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- 5. Riwayat Kas & Laporan (Khusus Mode Pengurus) --}}
        @if(!$isModeWarga && $authUser->canAccessMenu('riwayat_kas'))
            <li class="{{ Request::is('riwayat-kas*') ? 'active' : '' }}">
                <a href="{{ url('/riwayat-kas') }}">
                    <i class="fas fa-history menu-icon"></i>
                    <span>Riwayat Kas</span>
                    @if(!empty($maintStatus['riwayat_kas']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- 6. Pengumuman & Agenda --}}
        @if($authUser->canAccessMenu('pengumuman'))
            <li class="{{ Request::is('pengumuman*') || Request::is('portal-warga/pengumuman*') ? 'active' : '' }}">
                <a href="{{ $isModeWarga ? route('portal-warga.pengumuman') : url('/pengumuman') }}">
                    <i class="fas fa-bullhorn menu-icon text-amber-300"></i>
                    <span>Pengumuman RT</span>
                    @if(!empty($maintStatus['pengumuman']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- 7. Layanan Surat RT --}}
        @if($authUser->canAccessMenu('surat'))
            <li class="{{ Request::is('surat*') ? 'active' : '' }}">
                <a href="{{ url('/surat') }}">
                    <i class="fas fa-file-signature menu-icon text-cyan-300"></i>
                    <span>Layanan Surat</span>
                    @if(!empty($maintStatus['surat']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif


        {{-- 9. Pusat Notifikasi & Chat Audit (Tampil untuk Pengurus & Warga) --}}
        @if($authUser->canAccessMenu('notifikasi') || $isWargaRole)
            @php
                $sidebarNotifCount = 0;
                if ($authUser->isPengurus()) {
                    $sidebarNotifCount += \App\Models\PembayaranIuran::where('status', 'Pending')->count();
                    $sidebarNotifCount += \App\Models\User::where('role', 'Warga')->where(function($q) { $q->where('status', 'Pending')->orWhereNull('status'); })->count();
                    $sidebarNotifCount += \App\Models\Message::where(function($q) use ($authUser) {
                        $q->where('recipient_id', $authUser->id)->orWhere('recipient_role', 'Semua Pengurus');
                    })->where('is_read', false)->count();
                } else {
                    $sidebarNotifCount += \App\Models\Message::where('recipient_id', $authUser->id)->where('is_read', false)->count();
                    $sidebarNotifCount += \App\Models\AppNotification::where('user_id', $authUser->id)->where('is_read', false)->count();
                }
            @endphp
            <li class="{{ Request::is('notifikasi*') ? 'active' : '' }}">
                <a href="{{ route('notifikasi.index') }}">
                    <i class="fas fa-comments-dollar menu-icon text-rose-300"></i>
                    <span>Notifikasi & Chat</span>
                    @if($sidebarNotifCount > 0)
                        <span class="ml-auto px-1.5 py-0.5 rounded-full text-[9px] font-black uppercase bg-rose-500 text-white shrink-0 animate-pulse">
                            {{ $sidebarNotifCount > 99 ? '99+' : $sidebarNotifCount }}
                        </span>
                    @endif
                    @if(!empty($maintStatus['notifikasi']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- 10. Log Keamanan & Audit (Khusus Mode Pengurus) --}}
        @if(!$isModeWarga && $authUser->canAccessMenu('log_keamanan'))
            <li class="{{ Request::is('log-keamanan*') ? 'active' : '' }}">
                <a href="{{ route('log-keamanan.index') }}">
                    <i class="fas fa-shield-halved menu-icon text-emerald-300"></i>
                    <span>Log Keamanan</span>
                    @if(!empty($maintStatus['log_keamanan']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- 11. Pengaturan (Khusus Mode Pengurus) --}}
        @if(!$isModeWarga && $authUser->canAccessMenu('pengaturan'))
            <li class="{{ Request::is('pengaturan*') ? 'active' : '' }}">
                <a href="{{ route('pengaturan.index') }}">
                    <i class="fas fa-sliders menu-icon text-cyan-300"></i>
                    <span>Pengaturan</span>
                    @if(!empty($maintStatus['pengaturan']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- 12. Hak Akses & Role (Super Admin Only - Khusus Mode Pengurus) --}}
        @if(!$isModeWarga && ($authUser->isAdmin() || $authUser->canAccessMenu('hak_akses')))
            <li class="{{ Request::is('hak-akses*') ? 'active' : '' }} bg-amber-400/10 rounded-xl my-1">
                <a href="{{ route('hak-akses.index') }}" class="text-amber-300 font-extrabold hover:text-white" title="Kelola Hak Akses & Role Pengguna">
                    <i class="fas fa-user-gear menu-icon text-amber-400"></i>
                    <span>Hak Akses & Role</span>
                </a>
            </li>
        @endif

        {{-- 14. Profil Saya --}}
        @if($authUser->canAccessMenu('profil'))
            <li class="{{ Request::is('portal-warga/profil*') ? 'active' : '' }}">
                <a href="{{ route('portal-warga.profil') }}" class="text-indigo-200 hover:text-white" title="Profil Saya">
                    <i class="fas fa-id-badge menu-icon text-indigo-300"></i>
                    <span>Profil Saya</span>
                    @if(!empty($maintStatus['profil']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- 15. Bagan Kepengurusan RT (Paling Bawah) --}}
        @if($authUser->canAccessMenu('bagan_pengurus'))
            <li class="{{ Request::is('bagan-pengurus*') || Request::is('pengurus/bagan*') ? 'active' : '' }}">
                <a href="{{ route('bagan-pengurus') }}" class="text-amber-300 hover:text-white" title="Bagan Struktur Organisasi RT">
                    <i class="fas fa-sitemap menu-icon text-amber-300"></i>
                    <span>Bagan Kepengurusan</span>
                    @if(!empty($maintStatus['bagan_pengurus']))
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[8px] font-black uppercase bg-amber-400 text-slate-900 shrink-0" title="Modul sedang dalam pemeliharaan">Maint</span>
                    @endif
                </a>
            </li>
        @endif
    </ul>

    <div class="sidebar-footer">
        <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        <ul class="list-unstyled components mb-0">
            <li>
                <a href="javascript:void(0)" onclick="document.getElementById('sidebar-logout-form').submit();" class="text-danger hover:text-white" title="Keluar dari Sistem RT">
                    <i class="fas fa-sign-out-alt menu-icon text-danger"></i>
                    <span>Keluar (Sesi Aman)</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
