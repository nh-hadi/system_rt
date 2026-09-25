<!-- ================= Ultra-Modern Floating Mobile Dock (Navy-Indigo Dynamic Theme) ================= -->
@php
    $dockUser = Auth::user();
    $isDockModeWarga = $dockUser && ($dockUser->isWarga() || (session('active_portal_mode') === 'warga'));
@endphp

<div class="fixed bottom-3.5 left-3 right-3 sm:left-6 sm:right-6 max-w-lg mx-auto z-50 lg:hidden pointer-events-auto transition-all">
    <div class="bg-gradient-to-r from-[#2a2185]/95 via-indigo-900/95 to-[#1e1766]/95 backdrop-blur-2xl border border-indigo-300/30 shadow-[0_12px_40px_rgba(42,33,133,0.45)] rounded-2xl sm:rounded-3xl px-2 py-1.5 flex items-center justify-between text-white">
        
        @if($isDockModeWarga)
            {{-- ================= TAB MODE WARGA ================= --}}
            
            {{-- Tab 1: Beranda Warga --}}
            @php
                $isHome = Request::is('portal-warga') && !Request::is('portal-warga/*');
            @endphp
            <a href="{{ route('portal-warga.index') }}" class="flex-1 flex flex-col items-center justify-center py-1 px-1 rounded-xl transition-all duration-200 active:scale-90 {{ $isHome ? 'text-amber-300 font-black' : 'text-indigo-200/80 hover:text-white font-semibold' }}">
                <div class="relative flex items-center justify-center w-8 h-8 rounded-xl transition-all {{ $isHome ? 'bg-white/20 text-amber-300 shadow-inner border border-white/20' : '' }}">
                    <i class="fas fa-house-chimney text-[13px] {{ $isHome ? 'scale-110' : '' }}"></i>
                </div>
                <span class="text-[9px] tracking-tight mt-0.5 {{ $isHome ? 'text-amber-300 font-black' : '' }}">Beranda</span>
            </a>

            {{-- Tab 2: Tagihan Saya --}}
            @php
                $isTagihan = Request::is('tagihan-saya*') || Request::is('portal-warga/tagihan*');
            @endphp
            <a href="{{ route('tagihan-saya.index') }}" class="flex-1 flex flex-col items-center justify-center py-1 px-1 rounded-xl transition-all duration-200 active:scale-90 {{ $isTagihan ? 'text-amber-300 font-black' : 'text-indigo-200/80 hover:text-white font-semibold' }}">
                <div class="relative flex items-center justify-center w-8 h-8 rounded-xl transition-all {{ $isTagihan ? 'bg-amber-400/25 text-amber-300 border border-amber-400/40 shadow-inner' : '' }}">
                    <i class="fas fa-receipt text-[13px] {{ $isTagihan ? 'scale-110' : '' }}"></i>
                    @if(isset($countBelumLunas) && $countBelumLunas > 0)
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-rose-500 text-white rounded-full text-[8px] font-black flex items-center justify-center shadow-md animate-bounce">
                            {{ $countBelumLunas }}
                        </span>
                    @endif
                </div>
                <span class="text-[9px] tracking-tight mt-0.5 {{ $isTagihan ? 'text-amber-300 font-black' : '' }}">Tagihan</span>
            </a>

            {{-- Tab 3: Center Elevated Action (+ Surat) --}}
            @php
                $isSurat = Request::is('surat*');
            @endphp
            <a href="{{ url('/surat/create') }}" class="flex-1 flex flex-col items-center justify-center -mt-6 group active:scale-90 transition-all duration-200">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-amber-300 via-amber-400 to-amber-500 text-slate-950 flex items-center justify-center text-lg shadow-[0_8px_25px_rgba(251,191,36,0.5)] border-2 border-[#2a2185] group-hover:scale-105 transition-all">
                    <i class="fas fa-file-circle-plus"></i>
                </div>
                <span class="text-[9px] font-black text-amber-300 tracking-tight mt-1">+ Surat</span>
            </a>

            {{-- Tab 4: Pengumuman / Agenda --}}
            @php
                $isPengumuman = Request::is('portal-warga/pengumuman*') || Request::is('pengumuman*');
            @endphp
            <a href="{{ route('portal-warga.pengumuman') }}" class="flex-1 flex flex-col items-center justify-center py-1 px-1 rounded-xl transition-all duration-200 active:scale-90 {{ $isPengumuman ? 'text-emerald-300 font-black' : 'text-indigo-200/80 hover:text-white font-semibold' }}">
                <div class="relative flex items-center justify-center w-8 h-8 rounded-xl transition-all {{ $isPengumuman ? 'bg-emerald-400/25 text-emerald-300 border border-emerald-400/40 shadow-inner' : '' }}">
                    <i class="fas fa-bullhorn text-[13px] {{ $isPengumuman ? 'scale-110' : '' }}"></i>
                </div>
                <span class="text-[9px] tracking-tight mt-0.5 {{ $isPengumuman ? 'text-emerald-300 font-black' : '' }}">Agenda</span>
            </a>

            {{-- Tab 5: Profil Saya --}}
            @php
                $isProfil = Request::is('portal-warga/profil*');
            @endphp
            <a href="{{ route('portal-warga.profil') }}" class="flex-1 flex flex-col items-center justify-center py-1 px-1 rounded-xl transition-all duration-200 active:scale-90 {{ $isProfil ? 'text-amber-300 font-black' : 'text-indigo-200/80 hover:text-white font-semibold' }}">
                <div class="relative flex items-center justify-center w-8 h-8 rounded-xl transition-all {{ $isProfil ? 'bg-amber-400/25 text-amber-300 border border-amber-400/40 shadow-inner' : '' }}">
                    <i class="fas fa-circle-user text-[14px] {{ $isProfil ? 'scale-110' : '' }}"></i>
                </div>
                <span class="text-[9px] tracking-tight mt-0.5 {{ $isProfil ? 'text-amber-300 font-black' : '' }}">Profil</span>
            </a>

        @else
            {{-- ================= TAB MODE PENGURUS RT ================= --}}
            
            {{-- Tab 1: Dashboard RT --}}
            @php
                $isDash = Request::is('/') || Request::is('dashboard');
            @endphp
            <a href="{{ url('/dashboard') }}" class="flex-1 flex flex-col items-center justify-center py-1 px-1 rounded-xl transition-all duration-200 active:scale-90 {{ $isDash ? 'text-amber-300 font-black' : 'text-indigo-200/80 hover:text-white font-semibold' }}">
                <div class="relative flex items-center justify-center w-8 h-8 rounded-xl transition-all {{ $isDash ? 'bg-white/20 text-amber-300 shadow-inner border border-white/20' : '' }}">
                    <i class="fas fa-chart-pie text-[13px] {{ $isDash ? 'scale-110' : '' }}"></i>
                </div>
                <span class="text-[9px] tracking-tight mt-0.5 {{ $isDash ? 'text-amber-300 font-black' : '' }}">Dashboard</span>
            </a>

            {{-- Tab 2: Data Warga --}}
            @php
                $isWarga = Request::is('warga*');
            @endphp
            <a href="{{ url('/warga') }}" class="flex-1 flex flex-col items-center justify-center py-1 px-1 rounded-xl transition-all duration-200 active:scale-90 {{ $isWarga ? 'text-emerald-300 font-black' : 'text-indigo-200/80 hover:text-white font-semibold' }}">
                <div class="relative flex items-center justify-center w-8 h-8 rounded-xl transition-all {{ $isWarga ? 'bg-emerald-400/25 text-emerald-300 border border-emerald-400/40 shadow-inner' : '' }}">
                    <i class="fas fa-users text-[13px] {{ $isWarga ? 'scale-110' : '' }}"></i>
                </div>
                <span class="text-[9px] tracking-tight mt-0.5 {{ $isWarga ? 'text-emerald-300 font-black' : '' }}">Warga</span>
            </a>

            {{-- Tab 3: Center Elevated Action (+ Tambah / Quick) --}}
            @php
                $isCreateAction = Request::is('*/create*');
            @endphp
            <a href="{{ $dockUser && $dockUser->canAccessMenu('warga') ? url('/warga/create') : ($dockUser && $dockUser->canAccessMenu('iuran') ? url('/iuran/create') : url('/surat/create')) }}" class="flex-1 flex flex-col items-center justify-center -mt-6 group active:scale-90 transition-all duration-200" title="Tambah Data Baru">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-amber-300 via-amber-400 to-amber-500 text-slate-950 flex items-center justify-center text-lg shadow-[0_8px_25px_rgba(251,191,36,0.5)] border-2 border-[#2a2185] group-hover:scale-105 transition-all">
                    <i class="fas fa-plus"></i>
                </div>
                <span class="text-[9px] font-black text-amber-300 tracking-tight mt-1">+ Tambah</span>
            </a>

            {{-- Tab 4: Keuangan & Iuran --}}
            @php
                $isKeuangan = Request::is('iuran*') || Request::is('riwayat-kas*');
            @endphp
            <a href="{{ url('/iuran') }}" class="flex-1 flex flex-col items-center justify-center py-1 px-1 rounded-xl transition-all duration-200 active:scale-90 {{ $isKeuangan ? 'text-amber-300 font-black' : 'text-indigo-200/80 hover:text-white font-semibold' }}">
                <div class="relative flex items-center justify-center w-8 h-8 rounded-xl transition-all {{ $isKeuangan ? 'bg-amber-400/25 text-amber-300 border border-amber-400/40 shadow-inner' : '' }}">
                    <i class="fas fa-wallet text-[13px] {{ $isKeuangan ? 'scale-110' : '' }}"></i>
                </div>
                <span class="text-[9px] tracking-tight mt-0.5 {{ $isKeuangan ? 'text-amber-300 font-black' : '' }}">Keuangan</span>
            </a>

            {{-- Tab 5: Pesan & Aspirasi / Profil --}}
            @php
                $isPesan = Request::is('pesan*') || Request::is('notifikasi*');
            @endphp
            <a href="{{ route('pesan.index') }}" class="flex-1 flex flex-col items-center justify-center py-1 px-1 rounded-xl transition-all duration-200 active:scale-90 {{ $isPesan ? 'text-amber-300 font-black' : 'text-indigo-200/80 hover:text-white font-semibold' }}">
                <div class="relative flex items-center justify-center w-8 h-8 rounded-xl transition-all {{ $isPesan ? 'bg-amber-400/25 text-amber-300 border border-amber-400/40 shadow-inner' : '' }}">
                    <i class="fas fa-comments text-[13px] {{ $isPesan ? 'scale-110' : '' }}"></i>
                </div>
                <span class="text-[9px] tracking-tight mt-0.5 {{ $isPesan ? 'text-amber-300 font-black' : '' }}">Aspirasi</span>
            </a>

        @endif

    </div>
</div>

