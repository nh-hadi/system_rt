@if(!defined('BOTTOM_NAV_LOADED'))
@php define('BOTTOM_NAV_LOADED', true); @endphp

<!-- ================= Ultra-Modern Floating Mobile Dock (Fully Dynamic Menu Permission Based) ================= -->
@php
    $dockUser = Auth::user();
    if (!$dockUser) return;

    $isDockModeWarga = $dockUser->isWarga() || (session('active_portal_mode') === 'warga');
    $dockItems = [];

    if ($isDockModeWarga) {
        // ================= DAFTAR MENU DOCK MODE WARGA =================
        if ($dockUser->canAccessMenu('dashboard') || $dockUser->canAccessMenu('portal_warga')) {
            $dockItems[] = [
                'label'  => 'Beranda',
                'url'    => route('portal-warga.index'),
                'icon'   => 'fas fa-house-chimney',
                'active' => Request::is('portal-warga') && !Request::is('portal-warga/*'),
            ];
        }

        if ($dockUser->canAccessMenu('tagihan_saya')) {
            $dockItems[] = [
                'label'  => 'Tagihan',
                'url'    => route('tagihan-saya.index'),
                'icon'   => 'fas fa-receipt',
                'active' => Request::is('tagihan-saya*') || Request::is('portal-warga/tagihan*'),
            ];
        }

        if ($dockUser->canAccessMenu('surat')) {
            $dockItems[] = [
                'label'  => 'Surat',
                'url'    => url('/surat'),
                'icon'   => 'fas fa-file-signature',
                'active' => Request::is('surat*'),
            ];
        }

        if ($dockUser->canAccessMenu('pengumuman')) {
            $dockItems[] = [
                'label'  => 'Agenda',
                'url'    => route('portal-warga.pengumuman'),
                'icon'   => 'fas fa-bullhorn',
                'active' => Request::is('pengumuman*') || Request::is('portal-warga/pengumuman*'),
            ];
        }

        if ($dockUser->canAccessMenu('pesan')) {
            $dockItems[] = [
                'label'  => 'Aspirasi',
                'url'    => route('pesan.index'),
                'icon'   => 'fas fa-comments',
                'active' => Request::is('pesan*'),
            ];
        }

        if ($dockUser->canAccessMenu('bagan_pengurus')) {
            $dockItems[] = [
                'label'  => 'Bagan RT',
                'url'    => route('bagan-pengurus'),
                'icon'   => 'fas fa-sitemap',
                'active' => Request::is('bagan-pengurus*') || Request::is('pengurus/bagan*'),
            ];
        }

        if ($dockUser->canAccessMenu('profil')) {
            $dockItems[] = [
                'label'  => 'Profil',
                'url'    => route('portal-warga.profil'),
                'icon'   => 'fas fa-circle-user',
                'active' => Request::is('portal-warga/profil*'),
            ];
        }
    } else {
        // ================= DAFTAR MENU DOCK MODE PENGURUS RT =================
        if ($dockUser->canAccessMenu('dashboard')) {
            $dockItems[] = [
                'label'  => 'Dashboard',
                'url'    => url('/dashboard'),
                'icon'   => 'fas fa-chart-pie',
                'active' => Request::is('/') || Request::is('dashboard'),
            ];
        }

        if ($dockUser->canAccessMenu('pengurus')) {
            $dockItems[] = [
                'label'  => 'Pengurus',
                'url'    => url('/pengurus'),
                'icon'   => 'fas fa-user-shield',
                'active' => Request::is('pengurus') || Request::is('pengurus/create') || Request::is('pengurus/*/edit'),
            ];
        }

        if ($dockUser->canAccessMenu('warga')) {
            $dockItems[] = [
                'label'  => 'Warga',
                'url'    => url('/warga'),
                'icon'   => 'fas fa-users',
                'active' => Request::is('warga*'),
            ];
        }

        if ($dockUser->canAccessMenu('iuran')) {
            $dockItems[] = [
                'label'  => 'Iuran RT',
                'url'    => url('/iuran'),
                'icon'   => 'fas fa-wallet',
                'active' => Request::is('iuran*') || Request::is('keuangan*'),
            ];
        }

        if ($dockUser->canAccessMenu('tagihan_saya')) {
            $dockItems[] = [
                'label'  => 'Tagihan',
                'url'    => route('tagihan-saya.index'),
                'icon'   => 'fas fa-receipt',
                'active' => Request::is('tagihan-saya*') || Request::is('portal-warga/tagihan*'),
            ];
        }

        if ($dockUser->canAccessMenu('riwayat_kas')) {
            $dockItems[] = [
                'label'  => 'Kas RT',
                'url'    => url('/riwayat-kas'),
                'icon'   => 'fas fa-history',
                'active' => Request::is('riwayat-kas*'),
            ];
        }

        if ($dockUser->canAccessMenu('pengumuman')) {
            $dockItems[] = [
                'label'  => 'Pengumuman',
                'url'    => url('/pengumuman'),
                'icon'   => 'fas fa-bullhorn',
                'active' => Request::is('pengumuman*'),
            ];
        }

        if ($dockUser->canAccessMenu('surat')) {
            $dockItems[] = [
                'label'  => 'Surat',
                'url'    => url('/surat'),
                'icon'   => 'fas fa-file-signature',
                'active' => Request::is('surat*'),
            ];
        }

        if ($dockUser->canAccessMenu('pesan')) {
            $dockItems[] = [
                'label'  => 'Aspirasi',
                'url'    => route('pesan.index'),
                'icon'   => 'fas fa-comments',
                'active' => Request::is('pesan*'),
            ];
        }

        if ($dockUser->canAccessMenu('notifikasi')) {
            $dockItems[] = [
                'label'  => 'Notifikasi',
                'url'    => route('notifikasi.index'),
                'icon'   => 'fas fa-bell',
                'active' => Request::is('notifikasi*'),
            ];
        }

        if ($dockUser->canAccessMenu('log_keamanan')) {
            $dockItems[] = [
                'label'  => 'Keamanan',
                'url'    => route('log-keamanan.index'),
                'icon'   => 'fas fa-shield-halved',
                'active' => Request::is('log-keamanan*'),
            ];
        }

        if ($dockUser->canAccessMenu('pengaturan')) {
            $dockItems[] = [
                'label'  => 'Pengaturan',
                'url'    => route('pengaturan.index'),
                'icon'   => 'fas fa-sliders',
                'active' => Request::is('pengaturan*'),
            ];
        }

        if ($dockUser->isAdmin() || $dockUser->canAccessMenu('hak_akses')) {
            $dockItems[] = [
                'label'  => 'Hak Akses',
                'url'    => route('hak-akses.index'),
                'icon'   => 'fas fa-user-gear',
                'active' => Request::is('hak-akses*'),
            ];
        }

        if ($dockUser->canAccessMenu('bagan_pengurus')) {
            $dockItems[] = [
                'label'  => 'Bagan RT',
                'url'    => route('bagan-pengurus'),
                'icon'   => 'fas fa-sitemap',
                'active' => Request::is('bagan-pengurus*') || Request::is('pengurus/bagan*'),
            ];
        }

        if ($dockUser->canAccessMenu('profil')) {
            $dockItems[] = [
                'label'  => 'Profil',
                'url'    => route('portal-warga.profil'),
                'icon'   => 'fas fa-circle-user',
                'active' => Request::is('portal-warga/profil*'),
            ];
        }
    }

    $itemCount = count($dockItems);
@endphp

@if($itemCount > 0)
<style>
    @media (min-width: 768px) {
        .mobile-bottom-dock-wrapper {
            display: none !important;
        }
    }
    @media (max-width: 767.98px) {
        .mobile-bottom-dock-wrapper {
            display: block !important;
        }
    }
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<div class="mobile-bottom-dock-wrapper fixed bottom-3 left-2.5 right-2.5 max-w-lg mx-auto z-50 md:hidden pointer-events-auto transition-all">
    <div class="bg-gradient-to-r from-[#2a2185]/95 via-indigo-900/95 to-[#1e1766]/95 backdrop-blur-2xl border border-indigo-300/30 shadow-[0_12px_40px_rgba(42,33,133,0.5)] rounded-2xl sm:rounded-3xl p-1.5 text-white">
        <div id="mobile-dock-scroll-container" class="flex items-center {{ $itemCount <= 5 ? 'justify-between w-full' : 'justify-start overflow-x-auto no-scrollbar scroll-smooth w-full gap-1.5 px-1' }}">
            @foreach($dockItems as $item)
                <a href="{{ $item['url'] }}" 
                   class="{{ $itemCount <= 5 ? 'flex-1' : 'shrink-0 min-w-[56px] px-2' }} flex flex-col items-center justify-center py-1 rounded-xl transition-all duration-200 active:scale-90 {{ $item['active'] ? 'dock-item-active text-amber-300 font-black' : 'text-indigo-200/80 hover:text-white font-semibold' }}"
                   data-active="{{ $item['active'] ? 'true' : 'false' }}"
                   title="{{ $item['label'] }}">
                    <div class="relative flex items-center justify-center w-8 h-8 rounded-xl transition-all {{ $item['active'] ? 'bg-amber-400/25 text-amber-300 border border-amber-400/40 shadow-inner' : '' }}">
                        <i class="{{ $item['icon'] }} text-[13px] {{ $item['active'] ? 'scale-110' : '' }}"></i>
                    </div>
                    <span class="text-[9px] tracking-tight mt-0.5 truncate max-w-[60px] {{ $item['active'] ? 'text-amber-300 font-black' : '' }}">
                        {{ $item['label'] }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</div>

<script>
    (function() {
        function scrollActiveBottomNav() {
            const activeDockItem = document.querySelector('.dock-item-active');
            const scrollContainer = document.getElementById('mobile-dock-scroll-container');
            if (activeDockItem && scrollContainer) {
                // Ensure active item is centered in the scroll view
                const containerRect = scrollContainer.getBoundingClientRect();
                const itemRect = activeDockItem.getBoundingClientRect();
                const offset = itemRect.left - containerRect.left - (containerRect.width / 2) + (itemRect.width / 2);
                scrollContainer.scrollLeft += offset;
            }
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', scrollActiveBottomNav);
        } else {
            scrollActiveBottomNav();
        }
    })();
</script>
@endif
@endif
