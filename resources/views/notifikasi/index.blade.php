<!DOCTYPE html>
@php
    $activeChannel = $activeChannel ?? null;
    $filter = $filter ?? 'all';
    $search = $search ?? '';
@endphp
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pusat Notifikasi & Chat Audit RT - Sistem RT</title>

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Outfit:wght@500;600;700;800;900&family=JetBrains+Mono:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                screens: {
                    'xs': '380px',
                    'sm': '640px',
                    'md': '768px',
                    'lg': '1024px',
                    'xl': '1280px',
                },
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Outfit"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .chat-scroll::-webkit-scrollbar { width: 5px; }
        .chat-scroll::-webkit-scrollbar-track { background: transparent; }
        .chat-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.35); border-radius: 999px; }
        .chat-scroll::-webkit-scrollbar-thumb:hover { background: rgba(148, 163, 184, 0.6); }

        /* Ensure floating bottom dock stays visible and chat input sits neatly above it on mobile */
        @media (max-width: 767.98px) {
            html {
                font-size: 15.5px !important;
            }
            html, body {
                height: 100% !important;
                height: 100dvh !important;
                overflow: hidden !important;
            }
            .wrapper {
                height: 100% !important;
                height: 100dvh !important;
                min-height: 100% !important;
                min-height: 100dvh !important;
                overflow: hidden !important;
            }
            #content {
                height: 100% !important;
                height: 100dvh !important;
                min-height: 100% !important;
                min-height: 100dvh !important;
                overflow: hidden !important;
            }
            .chat-bottom-input-bar {
                padding-bottom: calc(105px + env(safe-area-inset-bottom, 0px)) !important;
                transition: padding-bottom 0.25s ease, transform 0.25s ease;
            }
            .channel-list-stream {
                padding-bottom: calc(105px + env(safe-area-inset-bottom, 0px)) !important;
            }
        }
        @media (min-width: 768px) {
            .chat-bottom-input-bar {
                padding-bottom: 0.75rem !important;
                padding-top: 0.75rem !important;
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
            }
        }

        /* WhatsApp Wallpaper pattern */
        .wa-chat-bg {
            background-color: #efeae2;
            background-image: radial-gradient(rgba(17, 27, 33, 0.08) 1px, transparent 0);
            background-size: 20px 20px;
        }
        .dark .wa-chat-bg {
            background-color: #0b141a;
            background-image: radial-gradient(rgba(233, 237, 239, 0.06) 1px, transparent 0);
            background-size: 20px 20px;
        }

        /* Chat Pop-in Animation */
        @keyframes chatPopIn {
            0% {
                opacity: 0;
                transform: translateY(12px) scale(0.96);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .animate-chat-in {
            animation: chatPopIn 0.28s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="bg-slate-100 dark:bg-slate-950 h-screen h-[100dvh] text-slate-800 dark:text-slate-100 font-sans antialiased selection:bg-indigo-500 selection:text-white overflow-hidden">
    <div class="wrapper h-screen h-[100dvh] overflow-hidden">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full h-screen h-[100dvh] flex flex-col overflow-hidden">
            <!-- Topbar -->
            <div class="shrink-0">
                @include('layouts.topbar')
            </div>

            <!-- Main Content Area: Full Screen Chat Workspace -->
            <main class="content-area p-0 md:p-3 w-full flex-1 flex flex-col min-h-0 overflow-hidden bg-slate-100 dark:bg-slate-950">
                <div class="w-full flex-1 flex flex-col min-h-0 md:space-y-2">
                    


                    <!-- ================= CHAT AUDIT WORKSPACE (FULLSCREEN 2-COLUMN GRID) ================= -->
                    <div class="bg-white dark:bg-slate-900 md:rounded-2xl border-0 md:border border-slate-200 dark:border-slate-800 shadow-sm flex-1 flex flex-row overflow-hidden w-full h-full min-h-0">
                        
                        @if($isPengurus)
                            <!-- ================= LEFT COLUMN: CHAT CHANNELS LIST (PENGURUS ONLY) ================= -->
                            <div class="{{ $activeChannel ? 'hidden md:flex' : 'flex' }} w-full md:w-80 lg:w-96 border-r border-slate-200 dark:border-slate-800 flex-col bg-white dark:bg-[#111b21] shrink-0 h-full overflow-hidden">
                                
                                <!-- Search & Filter Toolbar -->
                                <div class="p-3 border-b border-slate-200 dark:border-slate-800 space-y-2.5">
                                    <div class="flex items-center gap-2">
                                        <form method="GET" action="{{ route('notifikasi.index') }}" class="relative flex-1">
                                            <input type="hidden" name="filter" value="{{ $filter }}">
                                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs sm:text-sm"></i>
                                            <input type="text" name="q" value="{{ $search }}" placeholder="Cari obrolan..." class="w-full pl-9 pr-3 py-2 sm:py-1.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all placeholder:text-slate-400">
                                        </form>
                                        <button type="button" onclick="openNewChatModal()" class="h-9 px-3 bg-[#1e176b] hover:bg-[#2a2185] active:scale-95 text-white rounded-xl text-xs font-bold flex items-center gap-1.5 shrink-0 shadow-sm cursor-pointer transition-all" title="Mulai Chat Warga Baru">
                                            <i class="fas fa-user-plus text-xs"></i>
                                            <span class="hidden sm:inline">Chat</span>
                                        </button>
                                    </div>

                                    <!-- Filter Buttons -->
                                    <div class="flex items-center gap-1.5 p-1 bg-slate-200/80 dark:bg-slate-900 rounded-lg text-xs sm:text-sm font-bold">
                                        <a href="{{ route('notifikasi.index', ['filter' => 'all', 'q' => $search]) }}" class="flex-1 py-1.5 sm:py-1 text-center rounded-md transition-all {{ $filter === 'all' ? 'bg-[#1e176b] text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900' }}">
                                            Semua
                                        </a>
                                        <a href="{{ route('notifikasi.index', ['filter' => 'pending', 'q' => $search]) }}" class="flex-1 py-1.5 sm:py-1 text-center rounded-md transition-all flex items-center justify-center gap-1 {{ $filter === 'pending' ? 'bg-amber-500 text-slate-950 shadow-xs font-black' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900' }}">
                                            <span>Perlu Tindakan</span>
                                            @if($totalPerluTindakan > 0)
                                                <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                                            @endif
                                        </a>
                                        <a href="{{ route('notifikasi.index', ['filter' => 'selesai', 'q' => $search]) }}" class="flex-1 py-1.5 sm:py-1 text-center rounded-md transition-all {{ $filter === 'selesai' ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900' }}">
                                            Lunas
                                        </a>
                                    </div>
                                </div>

                                <!-- Channel List Stream -->
                                <div class="channel-list-stream flex-1 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800/80 chat-scroll">
                                    @forelse($channels as $channel)
                                        @php
                                            $isActive = $activeChannel && $activeChannel->user->id === $channel->user->id;
                                            $hasPending = $channel->pending_iuran_count > 0;
                                        @endphp
                                        <a href="{{ route('notifikasi.index', ['user_id' => $channel->user->id, 'filter' => $filter, 'q' => $search]) }}" 
                                           class="p-3 sm:p-3.5 flex items-start gap-3 transition-colors relative block hover:bg-[#f5f6f6] dark:hover:bg-[#202c33] {{ $isActive ? 'bg-[#f0f2f5] dark:bg-[#2a3942]' : '' }}">
                                            
                                            <!-- Avatar with Initial / Photo (WhatsApp Round Style) -->
                                            <div class="relative shrink-0 mt-0.5">
                                                @if($channel->warga?->photo)
                                                    <img src="{{ asset('storage/' . $channel->warga->photo) }}" class="w-11 h-11 rounded-full object-cover border border-slate-200 dark:border-slate-700 shadow-2xs" alt="{{ $channel->user->name }}">
                                                @else
                                                    <div class="w-11 h-11 rounded-full {{ $hasPending ? 'bg-amber-400 text-slate-950' : ($channel->is_pending_user ? 'bg-sky-500 text-white' : 'bg-slate-300 dark:bg-slate-700 text-slate-700 dark:text-slate-200') }} flex items-center justify-center font-bold text-sm sm:text-base shadow-2xs">
                                                        {{ strtoupper(substr($channel->user->name, 0, 2)) }}
                                                    </div>
                                                @endif
                                                @if($hasPending)
                                                    <span class="absolute top-0 right-0 w-3.5 h-3.5 bg-amber-500 rounded-full border-2 border-white dark:border-slate-900 animate-pulse" title="Ada setoran iuran menunggu verifikasi"></span>
                                                @elseif($channel->is_pending_user)
                                                    <span class="absolute top-0 right-0 w-3.5 h-3.5 bg-sky-500 rounded-full border-2 border-white dark:border-slate-900 animate-pulse" title="Akun warga baru menunggu konfirmasi"></span>
                                                @endif
                                            </div>

                                            <!-- Warga Info & Last Msg -->
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center justify-between gap-1">
                                                    <h4 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white truncate font-heading">
                                                        {{ $channel->user->name }}
                                                    </h4>
                                                    <span class="text-xs text-slate-400 font-medium shrink-0">
                                                        {{ $channel->last_message ? $channel->last_message->created_at->diffForHumans(null, true, true) : '' }}
                                                    </span>
                                                </div>

                                                <p class="text-xs sm:text-sm font-semibold text-slate-500 dark:text-slate-400 truncate flex items-center gap-1 mt-0.5">
                                                    <i class="fas fa-home text-xs text-indigo-500"></i>
                                                    <span>{{ $channel->house_number }}</span>
                                                    @if($channel->kk?->rt_rw)
                                                        <span class="text-slate-300 dark:text-slate-600">•</span>
                                                        <span>{{ $channel->kk->rt_rw }}</span>
                                                    @endif
                                                </p>

                                                <!-- Message Snippet / Status Pills -->
                                                <div class="flex items-center justify-between gap-2 mt-1.5">
                                                    <div class="min-w-0 flex-1 truncate">
                                                        @if($hasPending)
                                                             <span class="inline-flex items-center gap-1 text-xs font-black uppercase text-amber-700 dark:text-amber-300 bg-amber-100 dark:bg-amber-950/80 px-2 py-0.5 rounded-md border border-amber-300 dark:border-amber-700">
                                                                <i class="fas fa-file-invoice-dollar text-xs"></i> {{ $channel->pending_iuran_count }} Iuran Pending
                                                            </span>
                                                        @elseif($channel->is_pending_user)
                                                            <span class="inline-flex items-center gap-1 text-xs font-black uppercase text-sky-700 dark:text-sky-300 bg-sky-100 dark:bg-sky-950/80 px-2 py-0.5 rounded-md">
                                                                <i class="fas fa-user-clock text-xs"></i> Akun Baru
                                                            </span>
                                                        @elseif($channel->last_message)
                                                            <span class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 truncate block">
                                                                @if($channel->last_message->message_type === 'iuran_submission')
                                                                    <i class="fas fa-receipt text-indigo-500 mr-0.5"></i> Mengirim bukti bayar
                                                                @elseif($channel->last_message->message_type === 'iuran_verification')
                                                                    <i class="fas fa-circle-check text-emerald-500 mr-0.5"></i> Iuran diverifikasi lunas
                                                                @else
                                                                    {{ Str::limit($channel->last_message->body, 35) }}
                                                                @endif
                                                            </span>
                                                        @else
                                                            <span class="text-xs sm:text-sm text-slate-400 italic">Belum ada percakapan</span>
                                                        @endif
                                                    </div>

                                                    @if($channel->unread_count > 0)
                                                        <span class="px-2 py-0.5 bg-rose-500 text-white rounded-full text-xs font-black shrink-0 animate-pulse">
                                                            {{ $channel->unread_count }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="p-8 text-center text-slate-400 text-xs">
                                            <i class="fas fa-inbox text-3xl text-slate-300 dark:text-slate-700 mb-2 block"></i>
                                            <p class="font-bold">Tidak ada warga dalam filter ini.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endif

                        <!-- ================= RIGHT COLUMN: CHAT STREAM & AUDIT TRAIL ================= -->
                        <div class="{{ ($activeChannel || !$isPengurus) ? 'flex' : 'hidden md:flex' }} flex-1 flex-col bg-white dark:bg-slate-900 min-w-0 h-full overflow-hidden">
                            
                            @if($isPengurus && !$activeChannel)
                                <!-- Empty state if no channel is selected -->
                                <div class="flex-1 flex flex-col items-center justify-center p-8 text-center text-slate-400">
                                    <div class="w-16 h-16 rounded-2xl bg-indigo-50 dark:bg-slate-800 flex items-center justify-center text-2xl text-indigo-500 mb-3 shadow-sm">
                                        <i class="fas fa-comments"></i>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-800 dark:text-white font-heading">Pilih Saluran Warga</h3>
                                    <p class="text-xs max-w-sm mt-1">Pilih salah satu warga di panel sebelah kiri untuk meninjau bukti setoran iuran, memverifikasi kuitansi, atau berdiskusi.</p>
                                </div>
                            @else
                                @php
                                    $chatPartnerName = $isPengurus ? $activeChannel->user->name : 'Pengurus & Bendahara RT 02 / RW 09';
                                    $chatPartnerSubtitle = $isPengurus 
                                        ? ('Rumah ' . $activeChannel->house_number . ($activeChannel->warga?->phone ? ' • ' . $activeChannel->warga->phone : ($activeChannel->user->phone ? ' • ' . $activeChannel->user->phone : '')))
                                        : ('Sekretariat RT • Hotline Pengurus' . ($pengurusContact ? ' (' . $pengurusContact->name . ')' : ''));
                                    $chatPartnerPhone = $isPengurus ? ($activeChannel->warga?->phone ?: $activeChannel->user->phone) : ($pengurusContact?->phone);
                                    $chatPartnerWa = $isPengurus ? ($activeChannel->warga?->wa_number ?: $activeChannel->user->wa_number) : ($pengurusWa ?? null);
                                @endphp

                                <!-- 1. WHATSAPP STYLE CHAT HEADER -->
                                <div class="p-2 sm:p-3 border-b border-slate-200 dark:border-slate-800 bg-[#f0f2f5] dark:bg-[#202c33] flex items-center justify-between shrink-0">
                                    <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                                        <!-- Back Button on Mobile (Like WhatsApp) -->
                                        @if($isPengurus)
                                            <a href="{{ route('notifikasi.index', ['filter' => $filter]) }}" class="md:hidden w-8 h-8 rounded-full hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center text-slate-700 dark:text-slate-200 shrink-0 transition-colors" title="Kembali ke Daftar Warga">
                                                <i class="fas fa-arrow-left text-sm"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('dashboard') }}" class="md:hidden w-8 h-8 rounded-full hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center text-slate-700 dark:text-slate-200 shrink-0 transition-colors" title="Kembali ke Dashboard">
                                                <i class="fas fa-arrow-left text-sm"></i>
                                            </a>
                                        @endif

                                        <!-- Avatar -->
                                        <div class="relative shrink-0">
                                            @if($isPengurus && $activeChannel->warga?->photo)
                                                <img src="{{ asset('storage/' . $activeChannel->warga->photo) }}" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full object-cover border border-slate-200 dark:border-slate-700 shadow-2xs" alt="{{ $chatPartnerName }}">
                                            @else
                                                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full {{ $isPengurus ? 'bg-[#2a2185] text-white' : 'bg-emerald-600 text-white' }} flex items-center justify-center font-bold text-sm sm:text-base shadow-xs shrink-0">
                                                    <i class="fas {{ $isPengurus ? 'fa-user' : 'fa-building-columns' }}"></i>
                                                </div>
                                            @endif
                                            <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-emerald-500 border-2 border-white dark:border-[#202c33]"></span>
                                        </div>

                                        <!-- Contact Info -->
                                        <div class="min-w-0">
                                            <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white truncate font-heading flex items-center gap-1.5">
                                                <span class="truncate">{{ $chatPartnerName }}</span>
                                                @if($isPengurus && ($activeChannel->is_pending_user ?? false))
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-amber-400 text-slate-950 shrink-0 animate-pulse">
                                                        Akun Baru
                                                    </span>
                                                @elseif($isPengurus && $activeChannel->pending_iuran_count > 0)
                                                    <span class="px-2 py-0.5 rounded-full text-xs font-black uppercase bg-amber-400 text-slate-950 shrink-0 animate-pulse">
                                                        {{ $activeChannel->pending_iuran_count }} Pending
                                                    </span>
                                                @endif
                                            </h3>
                                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 truncate flex items-center gap-1">
                                                @if($isPengurus && ($activeChannel->is_pending_user ?? false))
                                                    <span class="text-amber-500 dark:text-amber-400 font-semibold">Menunggu Konfirmasi</span>
                                                @else
                                                    <span class="text-emerald-600 dark:text-emerald-400 font-medium">Online</span>
                                                @endif
                                                <span class="text-slate-300 dark:text-slate-600">•</span>
                                                <span class="truncate">{{ $chatPartnerSubtitle }}</span>
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Header Quick Actions -->
                                    <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                                        @if($isPengurus && ($activeChannel->is_pending_user ?? false))
                                            <button type="button" onclick="openDetailAkunModal()" class="px-2.5 sm:px-3 py-1.5 sm:py-2 bg-indigo-50 dark:bg-indigo-950/60 hover:bg-indigo-100 text-indigo-700 dark:text-indigo-300 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider flex items-center gap-1.5 border border-indigo-200 dark:border-indigo-800 transition-all cursor-pointer shadow-2xs" title="Lihat Data Lengkap Pendaftaran">
                                                <i class="fas fa-id-card-clip text-indigo-600 dark:text-indigo-400"></i>
                                                <span class="hidden sm:inline">Data Lengkap</span>
                                            </button>
                                            <button type="button" onclick="openKonfirmasiAkunModal()" class="px-2.5 sm:px-3 py-1.5 sm:py-2 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white rounded-lg text-xs sm:text-sm font-black uppercase tracking-wider flex items-center gap-1.5 shadow-2xs transition-all cursor-pointer" title="Konfirmasi & Setujui Akun Warga Ini">
                                                <i class="fas fa-user-check text-white"></i>
                                                <span class="hidden xs:inline">Konfirmasi Akun</span>
                                            </button>
                                        @endif

                                        @if($chatPartnerWa)
                                            <a href="https://wa.me/{{ $chatPartnerWa }}" target="_blank" class="w-9 h-9 sm:w-auto sm:px-3 sm:py-2 bg-emerald-500 hover:bg-emerald-600 active:scale-95 text-white rounded-full sm:rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider flex items-center justify-center gap-1.5 shadow-2xs transition-all" title="Buka di WhatsApp Resmi">
                                                <i class="fab fa-whatsapp text-sm"></i>
                                                <span class="hidden sm:inline">WhatsApp</span>
                                            </a>
                                        @endif

                                        @if($isPengurus && $activeChannel->warga?->kartu_keluarga_id)
                                            <a href="{{ route('warga.show', $activeChannel->warga->kartu_keluarga_id) }}" class="w-9 h-9 sm:w-auto sm:px-3 sm:py-2 bg-white dark:bg-slate-800 hover:bg-slate-100 text-slate-700 dark:text-slate-300 rounded-full sm:rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider flex items-center justify-center gap-1.5 border border-slate-200 dark:border-slate-700 transition-all" title="Lihat Kartu Keluarga">
                                                <i class="fas fa-id-card text-xs sm:text-sm text-indigo-500"></i>
                                                <span class="hidden sm:inline">Data KK</span>
                                            </a>
                                        @elseif(!$isPengurus)
                                            <button type="button" onclick="openBayarIuranModal()" class="px-2.5 sm:px-3 py-2 bg-[#1e176b] hover:bg-[#2a2185] active:scale-95 text-white rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider flex items-center gap-1 shadow-2xs transition-all cursor-pointer" title="Kirim Bukti Pembayaran Iuran">
                                                <i class="fas fa-plus-circle text-xs sm:text-sm text-amber-300"></i>
                                                <span class="hidden xs:inline">Setor Iuran</span>
                                            </button>
                                            <a href="{{ route('portal-warga.tagihan') }}" class="w-9 h-9 sm:w-auto sm:px-2.5 sm:py-2 bg-white dark:bg-slate-800 hover:bg-slate-100 text-slate-700 dark:text-slate-300 rounded-full sm:rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider flex items-center justify-center gap-1 border border-slate-200 dark:border-slate-700 transition-all" title="Daftar Tagihan Iuran">
                                                <i class="fas fa-receipt text-xs sm:text-sm text-emerald-500"></i>
                                                <span class="hidden sm:inline">Tagihan</span>
                                            </a>
                                        @endif

                                        <button type="button" onclick="refreshMessages()" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:text-indigo-600 flex items-center justify-center text-xs sm:text-sm transition-colors border border-slate-200 dark:border-slate-700 cursor-pointer" title="Muat Ulang Pesan">
                                            <i class="fas fa-arrows-rotate" id="refresh-icon"></i>
                                        </button>

                                        <button type="button" onclick="confirmClearChat()" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 flex items-center justify-center text-xs sm:text-sm transition-colors border border-slate-200 dark:border-slate-700 cursor-pointer" title="Hapus Riwayat Chat">
                                            <i class="fas fa-trash-can"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- 2. CHAT MESSAGES SCROLLABLE STREAM WITH WHATSAPP WALLPAPER -->
                                <div id="chat-messages-container" class="flex-1 p-3 sm:p-4 overflow-y-auto space-y-3 chat-scroll wa-chat-bg">
                                    
                                    @if($isPengurus && ($activeChannel->is_pending_user ?? false))
                                        <!-- Card Notifikasi Akun Baru Pendaftar -->
                                        <div class="p-4 sm:p-5 bg-gradient-to-br from-amber-50 to-orange-50 dark:from-slate-900 dark:to-slate-800 rounded-2xl border-2 border-amber-300 dark:border-amber-600/60 shadow-md max-w-xl mx-auto space-y-3">
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="flex items-center gap-2.5">
                                                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center font-black text-lg shrink-0 shadow-sm">
                                                        <i class="fas fa-user-clock"></i>
                                                    </div>
                                                    <div>
                                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-amber-200 text-amber-900 tracking-wider">Pendaftaran Warga Baru</span>
                                                        <h4 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white mt-0.5">{{ $activeChannel->user->name }}</h4>
                                                    </div>
                                                </div>
                                                <span class="text-[11px] text-slate-500 font-medium whitespace-nowrap">{{ $activeChannel->user->created_at?->diffForHumans() ?? 'Baru saja' }}</span>
                                            </div>

                                            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                                                Warga ini baru mendaftar mandiri di aplikasi dan statusnya masih <b class="text-amber-600 dark:text-amber-400">Pending</b>. Obrolan chat akan aktif setelah pengurus memeriksa data dan mengonfirmasi akun warga ini.
                                            </p>

                                            <!-- Ringkasan Singkat -->
                                            <div class="grid grid-cols-2 gap-2 text-xs bg-white/80 dark:bg-slate-950/50 p-3 rounded-xl border border-amber-200/70 dark:border-slate-700">
                                                <div>
                                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">NIK:</span>
                                                    <span class="font-bold text-slate-800 dark:text-slate-100 font-mono">{{ $activeChannel->user->nik ?? '-' }}</span>
                                                </div>
                                                <div>
                                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">No. Rumah / Blok:</span>
                                                    <span class="font-bold text-slate-800 dark:text-slate-100">{{ $activeChannel->user?->formatted_domisili ?? ($activeChannel->user?->house_number ?? '-') }}</span>
                                                </div>
                                                <div>
                                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">No. HP / WA:</span>
                                                    <span class="font-bold text-emerald-600 dark:text-emerald-400 font-mono">{{ $activeChannel->user->phone ?? '-' }}</span>
                                                </div>
                                                <div>
                                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Email:</span>
                                                    <span class="font-medium text-slate-700 dark:text-slate-300 truncate block">{{ $activeChannel->user->email ?? '-' }}</span>
                                                </div>
                                            </div>

                                            <!-- Tombol Aksi -->
                                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                                <button type="button" onclick="openDetailAkunModal()" class="flex-1 py-2 px-3 rounded-xl bg-white dark:bg-slate-800 hover:bg-slate-100 text-indigo-700 dark:text-indigo-300 text-xs font-bold uppercase tracking-wider border border-slate-200 dark:border-slate-700 flex items-center justify-center gap-1.5 cursor-pointer shadow-2xs">
                                                    <i class="fas fa-eye text-xs"></i> Lihat Data Lengkap
                                                </button>
                                                <button type="button" onclick="openKonfirmasiAkunModal()" class="flex-1 py-2 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-black uppercase tracking-wider flex items-center justify-center gap-1.5 cursor-pointer shadow-sm">
                                                    <i class="fas fa-check-circle text-xs"></i> Konfirmasi Akun
                                                </button>
                                                <button type="button" onclick="openTolakAkunModal()" class="py-2 px-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 text-rose-700 dark:text-rose-300 text-xs font-bold uppercase tracking-wider border border-rose-200 dark:border-rose-900/60 flex items-center justify-center gap-1 cursor-pointer">
                                                    <i class="fas fa-ban text-xs"></i> Tolak
                                                </button>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Conversation Welcome Note -->
                                    <div class="p-3 sm:p-3.5 bg-indigo-50/70 dark:bg-indigo-950/30 rounded-xl border border-indigo-200/80 dark:border-indigo-800/80 text-center max-w-lg mx-auto">
                                        <p class="text-xs sm:text-sm font-bold text-indigo-900 dark:text-indigo-200 flex items-center justify-center gap-1.5">
                                            <i class="fas fa-shield-halved text-indigo-600 dark:text-indigo-400"></i>
                                            <span>Saluran Resmi Notifikasi &amp; Audit Pembayaran Iuran RT 02 / RW 09</span>
                                        </p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                            Seluruh setoran iuran, bukti transfer, dan konfirmasi bendahara tercatat rapi di sini untuk transparansi audit kas.
                                        </p>
                                    </div>

                                    @forelse($messages as $msg)
                                        @php
                                            $isSelf = $msg->sender_id === Auth::id();
                                            $meta = $msg->meta_data ?: [];
                                            $pembayaran = $msg->pembayaranIuran;
                                        @endphp

                                        <!-- Message Wrapper -->
                                        <div class="flex flex-col {{ $isSelf ? 'items-end' : 'items-start' }} space-y-1 message-bubble-item" data-id="{{ $msg->id }}">
                                            <div class="flex items-center gap-2 px-1 text-xs text-slate-400 font-semibold">
                                                <span>{{ $msg->sender?->name ?? 'Pengurus RT' }}</span>
                                                <span>•</span>
                                                <span>{{ $msg->created_at->format('d M, H:i') }}</span>
                                            </div>

                                            <!-- CARD TYPE 1: SETORAN BUKTI PEMBAYARAN IURAN -->
                                            @if($msg->message_type === 'iuran_submission' || $pembayaran)
                                                <div class="max-w-md w-full rounded-2xl p-4 bg-white dark:bg-slate-800 border-2 {{ ($pembayaran?->status ?? 'Pending') === 'Pending' ? 'border-amber-400 shadow-md ring-2 ring-amber-400/20' : (($pembayaran?->status ?? '') === 'Lunas' ? 'border-emerald-300 dark:border-emerald-700 shadow-xs' : 'border-rose-300 dark:border-rose-700 shadow-xs') }} space-y-3">
                                                    
                                                    <!-- Header Tag -->
                                                    <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-slate-700">
                                                        <span class="text-sm font-black uppercase tracking-wider text-indigo-600 dark:text-indigo-400 flex items-center gap-1.5 font-heading">
                                                            <i class="fas fa-file-invoice-dollar"></i> Setoran Iuran RT
                                                        </span>
                                                        
                                                        @if(($pembayaran?->status ?? 'Pending') === 'Pending')
                                                            <span class="px-2.5 py-1 rounded-full text-xs font-black uppercase bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300 border border-amber-300 flex items-center gap-1 animate-pulse">
                                                                <i class="fas fa-clock text-xs"></i> Menunggu Verifikasi
                                                            </span>
                                                        @elseif(($pembayaran?->status ?? '') === 'Lunas')
                                                            <span class="px-2.5 py-1 rounded-full text-xs font-black uppercase bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 border border-emerald-300 flex items-center gap-1">
                                                                <i class="fas fa-circle-check text-xs"></i> Terverifikasi Lunas
                                                            </span>
                                                        @else
                                                            <span class="px-2.5 py-1 rounded-full text-xs font-black uppercase bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300 border border-rose-300 flex items-center gap-1">
                                                                <i class="fas fa-times-circle text-xs"></i> Ditolak
                                                            </span>
                                                        @endif
                                                    </div>

                                                    <!-- Iuran Details Grid -->
                                                    <div class="bg-slate-50 dark:bg-slate-900/60 p-3 sm:p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 space-y-2 text-xs sm:text-sm">
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-slate-500 font-bold uppercase text-xs">Nama Iuran:</span>
                                                            <span class="font-black text-slate-900 dark:text-white uppercase">{{ $pembayaran?->iuran?->title ?? ($meta['iuran_title'] ?? 'Iuran Warga') }}</span>
                                                        </div>
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-slate-500 font-bold uppercase text-xs">Periode:</span>
                                                            <span class="font-bold text-slate-800 dark:text-slate-200">{{ $pembayaran?->period_month ?? ($meta['period'] ?? '-') }}</span>
                                                        </div>
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-slate-500 font-bold uppercase text-xs">Nominal:</span>
                                                            <span class="font-mono font-black text-base sm:text-lg text-emerald-600 dark:text-emerald-400">
                                                                Rp {{ number_format($pembayaran?->amount_paid ?? ($meta['amount'] ?? 0), 0, ',', '.') }}
                                                            </span>
                                                        </div>
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-slate-500 font-bold uppercase text-xs">Metode Bayar:</span>
                                                            <span class="font-bold text-slate-800 dark:text-slate-200">{{ $pembayaran?->payment_method ?? ($meta['method'] ?? 'Transfer') }}</span>
                                                        </div>
                                                        @if($pembayaran?->note ?? ($meta['note'] ?? null))
                                                            <div class="pt-1.5 border-t border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 italic text-xs">
                                                                "{{ $pembayaran?->note ?? $meta['note'] }}"
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <!-- Proof Image (Thumbnail with Lightbox Zoom) -->
                                                    @php
                                                        $proofUrl = $pembayaran?->proof_file ? asset('storage/' . $pembayaran->proof_file) : ($msg->attachment ? asset('storage/' . $msg->attachment) : null);
                                                    @endphp
                                                    @if($proofUrl)
                                                        <div class="relative group cursor-pointer overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700" onclick="showLightbox('{{ $proofUrl }}', 'Bukti Setoran: {{ $pembayaran?->iuran?->title ?? 'Iuran' }}')">
                                                            <img src="{{ $proofUrl }}" class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-300" alt="Bukti Transfer">
                                                            <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2 text-white font-bold text-xs sm:text-sm">
                                                                <i class="fas fa-magnifying-glass-plus text-lg"></i>
                                                                <span>Perbesar Bukti Struk</span>
                                                            </div>
                                                            <div class="absolute bottom-2 right-2 bg-slate-900/80 text-white text-xs font-bold px-2.5 py-1 rounded backdrop-blur-sm">
                                                                Klik untuk zoom
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <!-- ACTION BUTTONS: VERIFIKASI / TOLAK / KUITANSI -->
                                                    <div class="pt-1 flex items-center gap-2">
                                                        @if($pembayaran && $pembayaran->status === 'Pending' && $isPengurus)
                                                            <button type="button" onclick="openVerifikasiModal({{ $pembayaran->id }}, '{{ addslashes($pembayaran->iuran?->title ?? 'Iuran') }}', '{{ number_format($pembayaran->amount_paid, 0, ',', '.') }}', '{{ $pembayaran->period_month }}')" class="flex-1 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white rounded-xl text-xs sm:text-sm font-black uppercase tracking-wider shadow-sm transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                                                                <i class="fas fa-check-double text-xs sm:text-sm"></i> Konfirmasi Lunas
                                                            </button>
                                                            <button type="button" onclick="openTolakModal({{ $pembayaran->id }}, '{{ addslashes($pembayaran->iuran?->title ?? 'Iuran') }}')" class="px-3.5 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400 rounded-xl text-xs sm:text-sm font-black uppercase tracking-wider border border-rose-200 dark:border-rose-800 transition-all flex items-center justify-center gap-1 cursor-pointer">
                                                                <i class="fas fa-times text-xs sm:text-sm"></i> Tolak
                                                            </button>
                                                        @elseif($pembayaran && $pembayaran->status === 'Pending' && !$isPengurus)
                                                            <div class="w-full py-2.5 px-3.5 bg-amber-50 dark:bg-amber-950/40 rounded-xl border border-amber-200 dark:border-amber-800 text-xs sm:text-sm text-amber-800 dark:text-amber-300 flex items-center justify-between">
                                                                <span class="flex items-center gap-1.5 font-bold">
                                                                    <i class="fas fa-clock text-amber-500 animate-pulse"></i> Sedang Ditinjau Bendahara RT
                                                                </span>
                                                                <span class="text-xs text-slate-500 font-mono">{{ $pembayaran->payment_date }}</span>
                                                            </div>
                                                        @elseif($pembayaran && $pembayaran->status === 'Lunas')
                                                            <button type="button" onclick="openKuitansiModal({{ $pembayaran->id }})" class="w-full py-2.5 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 rounded-xl text-xs sm:text-sm font-black uppercase tracking-wider border border-indigo-200 dark:border-indigo-800 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                                                                <i class="fas fa-receipt text-xs sm:text-sm"></i> Lihat Kuitansi Digital Resmi
                                                            </button>
                                                        @elseif($pembayaran && $pembayaran->status === 'Ditolak')
                                                            <div class="w-full space-y-2">
                                                                <div class="p-3 bg-rose-50 dark:bg-rose-950/40 rounded-xl border border-rose-200 dark:border-rose-800 text-xs sm:text-sm text-rose-700 dark:text-rose-300">
                                                                    <span class="font-bold block uppercase text-xs">Alasan Penolakan:</span>
                                                                    <p class="mt-0.5">{{ $pembayaran->rejection_reason ?: 'Bukti transfer tidak valid atau dana belum masuk.' }}</p>
                                                                </div>
                                                                @if(!$isPengurus)
                                                                    <button type="button" onclick="openBayarIuranModal()" class="w-full py-2 bg-rose-600 hover:bg-rose-700 active:scale-95 text-white rounded-xl text-xs sm:text-sm font-black uppercase tracking-wider transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                                                                        <i class="fas fa-rotate-right text-xs"></i> Unggah Ulang Bukti Transfer
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>

                                                </div>

                                            <!-- CARD TYPE 2: CHAT KONFIRMASI LUNAS RESMI -->
                                            @elseif($msg->message_type === 'iuran_verification')
                                                <div class="max-w-md w-full rounded-2xl p-4 bg-emerald-50/90 dark:bg-emerald-950/40 border-2 border-emerald-300 dark:border-emerald-700 shadow-sm space-y-2.5">
                                                    <div class="flex items-center gap-2 text-emerald-800 dark:text-emerald-300 font-black text-xs sm:text-sm uppercase tracking-wider font-heading">
                                                        <span class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0">
                                                            <i class="fas fa-check"></i>
                                                        </span>
                                                        <span>Pembayaran Telah Dikonfirmasi Lunas</span>
                                                    </div>
                                                    <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-200 leading-relaxed font-medium">
                                                        {{ $msg->body }}
                                                    </p>
                                                    @if($msg->pembayaran_iuran_id)
                                                        <div class="pt-2 border-t border-emerald-200 dark:border-emerald-800 flex justify-end">
                                                            <button type="button" onclick="openKuitansiModal({{ $msg->pembayaran_iuran_id }})" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs sm:text-sm font-black uppercase tracking-wider shadow-2xs transition-all flex items-center gap-1 cursor-pointer">
                                                                <i class="fas fa-receipt text-xs"></i> Buka Kuitansi
                                                            </button>
                                                        </div>
                                                    @endif
                                                </div>

                                            <!-- CARD TYPE 3: CHAT PENOLAKAN RESMI -->
                                            @elseif($msg->message_type === 'iuran_rejection')
                                                <div class="max-w-md w-full rounded-2xl p-4 bg-rose-50/90 dark:bg-rose-950/40 border-2 border-rose-300 dark:border-rose-700 shadow-sm space-y-2">
                                                    <div class="flex items-center gap-2 text-rose-800 dark:text-rose-300 font-black text-xs sm:text-sm uppercase tracking-wider font-heading">
                                                        <span class="w-6 h-6 rounded-full bg-rose-500 text-white flex items-center justify-center text-xs shrink-0">
                                                            <i class="fas fa-times"></i>
                                                        </span>
                                                        <span>Pembayaran Iuran Ditolak</span>
                                                    </div>
                                                    <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-200 leading-relaxed font-medium">
                                                        {{ $msg->body }}
                                                    </p>
                                                </div>

                                            <!-- CARD TYPE 4: NORMAL TEXT / CONVERSATION BUBBLE (WHATSAPP STYLE) -->
                                            @else
                                                <div class="max-w-[85%] sm:max-w-md rounded-2xl px-4 py-2.5 shadow-xs {{ $isSelf ? 'bg-[#d9fdd3] dark:bg-[#005c4b] text-[#111b21] dark:text-[#e9edef] rounded-tr-xs' : 'bg-white dark:bg-[#202c33] text-[#111b21] dark:text-[#e9edef] rounded-tl-xs border border-slate-200/60 dark:border-transparent' }}">
                                                    <p class="text-sm sm:text-base leading-relaxed whitespace-pre-line break-words">{{ $msg->body }}</p>
                                                    @if($msg->attachment)
                                                        <div class="mt-2 rounded-xl overflow-hidden border border-black/10 dark:border-white/10 cursor-pointer" onclick="showLightbox('{{ asset('storage/' . $msg->attachment) }}', 'Lampiran Pesan')">
                                                            <img src="{{ asset('storage/' . $msg->attachment) }}" class="w-full max-h-56 object-cover" alt="Lampiran">
                                                        </div>
                                                    @endif
                                                    <div class="flex items-center justify-end gap-1 mt-1 text-xs {{ $isSelf ? 'text-slate-500 dark:text-emerald-200' : 'text-slate-400 dark:text-slate-400' }}">
                                                        <span>{{ $msg->created_at->format('H:i') }}</span>
                                                        @if($isSelf)
                                                            <i class="fas fa-check-double text-[10px] text-sky-500"></i>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif

                                        </div>
                                    @empty
                                        <div class="p-8 text-center text-slate-400 text-xs my-auto">
                                            <i class="fas fa-comments text-4xl text-slate-300 dark:text-slate-700 mb-2 block"></i>
                                            <p class="font-bold text-sm text-slate-700 dark:text-slate-300">Belum ada aktivitas obrolan</p>
                                            <p class="mt-1">Kirim pesan pertama atau lakukan setoran iuran untuk memulai percakapan audit.</p>
                                        </div>
                                    @endforelse

                                </div>

                                <!-- 3. QUICK TEMPLATE PILLS & WHATSAPP CHAT INPUT BAR -->
                                @if($isPengurus && ($activeChannel?->is_pending_user ?? false))
                                    <!-- Chat Locked: Warga Baru Belum Dikonfirmasi -->
                                    <div class="chat-bottom-input-bar px-4 py-3.5 border-t border-amber-200 dark:border-amber-900/60 bg-amber-50/90 dark:bg-amber-950/40 shrink-0">
                                        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 max-w-4xl mx-auto">
                                            <div class="flex items-center gap-3 text-center sm:text-left">
                                                <div class="w-10 h-10 rounded-full bg-amber-400 text-slate-950 flex items-center justify-center shrink-0 text-base shadow-xs">
                                                    <i class="fas fa-lock"></i>
                                                </div>
                                                <div>
                                                    <h4 class="text-xs sm:text-sm font-bold text-amber-950 dark:text-amber-200">
                                                        Chat Terkunci — Akun Baru Belum Dikonfirmasi
                                                    </h4>
                                                    <p class="text-[11px] sm:text-xs text-amber-800 dark:text-amber-300">
                                                        Periksa data lengkap warga pendaftar lalu klik <b>Konfirmasi Akun</b> untuk membuka akses chat dan mengaktifkan warga.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-2 w-full sm:w-auto shrink-0">
                                                <button type="button" onclick="openDetailAkunModal()" class="flex-1 sm:flex-initial px-3.5 py-2 rounded-xl bg-white dark:bg-slate-800 hover:bg-slate-100 text-slate-800 dark:text-slate-200 text-xs font-bold uppercase tracking-wider border border-slate-200 dark:border-slate-700 shadow-2xs cursor-pointer flex items-center justify-center gap-1.5">
                                                    <i class="fas fa-id-card-clip text-indigo-500"></i> Data Lengkap
                                                </button>
                                                <button type="button" onclick="openKonfirmasiAkunModal()" class="flex-1 sm:flex-initial px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-black uppercase tracking-wider shadow-sm cursor-pointer flex items-center justify-center gap-1.5">
                                                    <i class="fas fa-check-circle"></i> Konfirmasi Akun
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="chat-bottom-input-bar px-2.5 pt-2 border-t border-slate-200 dark:border-slate-800 bg-[#f0f2f5] dark:bg-[#202c33] shrink-0 space-y-2">
                                        
                                        <!-- Quick Reply Chips -->
                                        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar text-xs pb-0.5">
                                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider shrink-0 mr-0.5">Balas Cepat:</span>
                                            @if($isPengurus)
                                                <button type="button" onclick="fillInput('Iuran sudah diverifikasi dan masuk kas RT, terima kasih pak!')" class="px-3 py-1.5 bg-white dark:bg-[#2a3942] hover:bg-emerald-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-full text-xs sm:text-sm font-medium transition-colors whitespace-nowrap shrink-0 border border-slate-200/80 dark:border-slate-700">
                                                    ✓ Iuran diterima
                                                </button>
                                                <button type="button" onclick="fillInput('Bukti transfer tidak terbaca jelas, mohon kirimkan ulang foto struk yang terang ya.')" class="px-3 py-1.5 bg-white dark:bg-[#2a3942] hover:bg-indigo-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-full text-xs sm:text-sm font-medium transition-colors whitespace-nowrap shrink-0 border border-slate-200/80 dark:border-slate-700">
                                                    📷 Minta struk ulang
                                                </button>
                                                <button type="button" onclick="fillInput('Mohon dicek kembali, dana transfer belum masuk ke rekening kas RT.')" class="px-3 py-1.5 bg-white dark:bg-[#2a3942] hover:bg-indigo-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-full text-xs sm:text-sm font-medium transition-colors whitespace-nowrap shrink-0 border border-slate-200/80 dark:border-slate-700">
                                                    ⚠️ Dana belum masuk
                                                </button>
                                            @else
                                                <button type="button" onclick="fillInput('Selamat siang pak bendahara, saya sudah transfer iuran kas RT ya.')" class="px-3 py-1.5 bg-white dark:bg-[#2a3942] hover:bg-emerald-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-full text-xs sm:text-sm font-medium transition-colors whitespace-nowrap shrink-0 border border-slate-200/80 dark:border-slate-700">
                                                    💳 Sudah transfer iuran
                                                </button>
                                                <button type="button" onclick="fillInput('Mohon kuitansi digital resminya ya pak bendahara.')" class="px-3 py-1.5 bg-white dark:bg-[#2a3942] hover:bg-indigo-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-full text-xs sm:text-sm font-medium transition-colors whitespace-nowrap shrink-0 border border-slate-200/80 dark:border-slate-700">
                                                    📄 Minta kuitansi
                                                </button>
                                                <button type="button" onclick="fillInput('Apakah iuran kas RT untuk bulan ini sudah lunas pak?')" class="px-3 py-1.5 bg-white dark:bg-[#2a3942] hover:bg-sky-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-full text-xs sm:text-sm font-medium transition-colors whitespace-nowrap shrink-0 border border-slate-200/80 dark:border-slate-700">
                                                    ❓ Cek status iuran
                                                </button>
                                                <button type="button" onclick="fillInput('Terima kasih banyak pak pengurus atas konfirmasinya.')" class="px-3 py-1.5 bg-white dark:bg-[#2a3942] hover:bg-emerald-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-full text-xs sm:text-sm font-medium transition-colors whitespace-nowrap shrink-0 border border-slate-200/80 dark:border-slate-700">
                                                    🙏 Terima kasih
                                                </button>
                                            @endif
                                        </div>

                                        <!-- Main WhatsApp Chat Input Form -->
                                        <form id="chat-send-form" action="{{ route('notifikasi.send-message') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                                            @csrf
                                            @if($isPengurus && $activeChannel)
                                                <input type="hidden" name="recipient_id" value="{{ $activeChannel->user->id }}">
                                            @endif

                                            @if(!$isPengurus)
                                                <button type="button" onclick="openBayarIuranModal()" class="h-10 px-3 rounded-full bg-amber-500 hover:bg-amber-600 active:scale-95 text-slate-950 flex items-center gap-1 text-xs sm:text-sm font-bold shrink-0 cursor-pointer shadow-2xs transition-all" title="Kirim Setoran & Bukti Iuran">
                                                    <i class="fas fa-file-invoice-dollar text-xs sm:text-sm"></i>
                                                    <span class="hidden sm:inline">Setor Iuran</span>
                                                </button>
                                            @endif

                                            <!-- Attachment File Input (Hidden) -->
                                            <input type="file" id="chat-file-input" name="attachment" accept="image/*" class="hidden" onchange="previewAttachment(this)">
                                            
                                            <button type="button" onclick="document.getElementById('chat-file-input').click()" class="w-10 h-10 rounded-full hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-300 flex items-center justify-center text-base transition-colors shrink-0 cursor-pointer" title="Kirim Foto / Lampiran">
                                                <i class="fas fa-paperclip"></i>
                                            </button>

                                            <div class="flex-1 relative">
                                                <input type="text" id="chat-text-input" name="body" placeholder="{{ $isPengurus ? 'Ketik pesan...' : 'Ketik pesan ke Pengurus / Bendahara RT...' }}" class="w-full px-4 py-2.5 bg-white dark:bg-[#2a3942] text-slate-900 dark:text-slate-100 rounded-full text-sm sm:text-base focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-all placeholder:text-slate-400 font-medium border border-transparent shadow-2xs">
                                                <div id="attachment-indicator" class="hidden absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1 text-xs text-emerald-700 font-bold bg-emerald-100 dark:bg-emerald-950 px-2.5 py-1 rounded-full border border-emerald-300">
                                                    <i class="fas fa-image text-xs"></i>
                                                    <span id="attachment-name" class="truncate max-w-[100px]">Gambar</span>
                                                    <button type="button" onclick="clearAttachment()" class="text-rose-500 hover:text-rose-700 ml-1 font-bold">✕</button>
                                                </div>
                                            </div>

                                            <button type="submit" id="btn-send-chat" class="w-10 h-10 sm:w-11 sm:h-11 bg-[#00a884] hover:bg-[#008f6f] active:scale-95 text-white rounded-full text-sm sm:text-base shadow-2xs transition-all flex items-center justify-center shrink-0 cursor-pointer" title="Kirim Pesan">
                                                <i class="fas fa-paper-plane text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endif

                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- ================= MODAL 1: KONFIRMASI PEMBAYARAN LUNAS ================= -->
    <div id="modal-verifikasi" class="hidden fixed inset-0 z-[9999] bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-md w-full border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden animate-in fade-in zoom-in-95 duration-200">
            <div class="p-4 bg-gradient-to-r from-emerald-600 to-teal-600 text-white flex items-center justify-between">
                <h3 class="font-black text-sm uppercase tracking-wider flex items-center gap-2 font-heading">
                    <i class="fas fa-circle-check"></i> Konfirmasi Setoran Iuran
                </h3>
                <button type="button" onclick="closeVerifikasiModal()" class="w-6 h-6 rounded-md hover:bg-white/20 flex items-center justify-center text-xs">✕</button>
            </div>
            <form id="form-verifikasi-pembayaran" method="POST" action="">
                @csrf
                <div class="p-4 sm:p-5 space-y-3.5 text-xs">
                    <p class="text-slate-600 dark:text-slate-300">
                        Anda akan menyetujui setoran iuran <b id="verif-iuran-title" class="text-slate-900 dark:text-white">-</b> periode <b id="verif-period">-</b> sebesar <b id="verif-amount" class="text-emerald-600 dark:text-emerald-400 font-mono">-</b>.
                    </p>
                    <div class="p-3 bg-emerald-50 dark:bg-emerald-950/40 rounded-xl border border-emerald-200 dark:border-emerald-800 text-[11px] text-emerald-800 dark:text-emerald-300">
                        <i class="fas fa-shield-halved mr-1"></i> Data akan otomatis dibukukan sebagai pemasukan pada <b>Buku Kas RT</b> dan kuitansi digital warga akan langsung terbit.
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 dark:text-slate-300 uppercase text-[10px] block mb-1">Catatan Tambahan untuk Warga (Opsional):</label>
                        <textarea name="catatan" rows="2" placeholder="Contoh: Dana telah diterima via Bank BCA. Terima kasih pak." class="w-full p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
                    </div>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeVerifikasiModal()" class="px-3.5 py-2 rounded-xl bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold text-xs uppercase tracking-wider">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs uppercase tracking-wider shadow-sm flex items-center gap-1.5">
                        <i class="fas fa-check"></i> Setujui &amp; Catat Kas
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL 2: TOLAK PEMBAYARAN IURAN ================= -->
    <div id="modal-tolak" class="hidden fixed inset-0 z-[9999] bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-md w-full border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden animate-in fade-in zoom-in-95 duration-200">
            <div class="p-4 bg-gradient-to-r from-rose-600 to-red-600 text-white flex items-center justify-between">
                <h3 class="font-black text-sm uppercase tracking-wider flex items-center gap-2 font-heading">
                    <i class="fas fa-times-circle"></i> Tolak Pembayaran Iuran
                </h3>
                <button type="button" onclick="closeTolakModal()" class="w-6 h-6 rounded-md hover:bg-white/20 flex items-center justify-center text-xs">✕</button>
            </div>
            <form id="form-tolak-pembayaran" method="POST" action="">
                @csrf
                <div class="p-4 sm:p-5 space-y-3.5 text-xs">
                    <p class="text-slate-600 dark:text-slate-300">
                        Berikan alasan penolakan agar warga dapat memperbaiki atau mengunggah ulang bukti transfer yang benar.
                    </p>
                    <div>
                        <label class="font-bold text-slate-700 dark:text-slate-300 uppercase text-[10px] block mb-1">Alasan Penolakan (Wajib Diisi):</label>
                        <textarea name="alasan" required rows="3" placeholder="Contoh: Bukti transfer terpotong / nominal tidak sesuai / dana belum masuk mutasi bank..." class="w-full p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none"></textarea>
                    </div>
                </div>
                <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeTolakModal()" class="px-3.5 py-2 rounded-xl bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold text-xs uppercase tracking-wider">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs uppercase tracking-wider shadow-sm flex items-center gap-1.5">
                        <i class="fas fa-times"></i> Kirim Penolakan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL: MULAI CHAT BARU DENGAN WARGA ================= -->
    <div id="modal-new-chat" class="hidden fixed inset-0 z-[9999] bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-lg w-full border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden flex flex-col max-h-[85vh] animate-in fade-in zoom-in-95 duration-200">
            <!-- Header -->
            <div class="p-4 bg-gradient-to-r from-[#1e176b] to-indigo-600 text-white flex items-center justify-between shrink-0">
                <h3 class="font-black text-sm uppercase tracking-wider flex items-center gap-2 font-heading">
                    <i class="fas fa-comment-medical text-amber-300"></i> Mulai Chat Warga Baru
                </h3>
                <button type="button" onclick="closeNewChatModal()" class="w-6 h-6 rounded-md hover:bg-white/20 flex items-center justify-center text-xs">✕</button>
            </div>

            <!-- Search input filter -->
            <div class="p-3 border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 shrink-0">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" id="new-chat-search" oninput="filterNewChatWarga(this.value)" placeholder="Cari nama warga, NIK, atau nomor rumah..." class="w-full pl-9 pr-3 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
            </div>

            <!-- Warga List -->
            <div id="new-chat-list" class="flex-1 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800/80 p-1 chat-scroll">
                @forelse($allWargas ?? [] as $w)
                    @php
                        $wUser = $w->user;
                        $targetUserId = $wUser ? $wUser->id : null;
                        $houseNo = $w->kartuKeluarga?->house_number ?? 'Belum Diatur';
                        $targetPhone = $w->phone ?: ($wUser?->phone ?? '-');
                        $chatUrl = $targetUserId 
                            ? route('notifikasi.index', ['user_id' => $targetUserId, 'filter' => 'all']) 
                            : route('notifikasi.start-chat', ['warga_id' => $w->id]);
                    @endphp
                    <div class="warga-chat-item p-3 hover:bg-indigo-50/70 dark:hover:bg-slate-800 rounded-xl transition-all flex items-center justify-between gap-3 group"
                         data-name="{{ strtolower($w->name) }}"
                         data-nik="{{ strtolower($w->nik ?? '') }}"
                         data-house="{{ strtolower($houseNo) }}">
                        <a href="{{ $chatUrl }}" class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 font-bold flex items-center justify-center text-sm shrink-0 border border-indigo-200 dark:border-indigo-800">
                                {{ strtoupper(substr($w->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white truncate group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">{{ $w->name }}</h4>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate flex items-center gap-1.5 mt-0.5">
                                    <span class="inline-flex items-center gap-0.5"><i class="fas fa-home text-[10px] text-slate-400"></i> No. {{ $houseNo }}</span>
                                    <span>•</span>
                                    <span class="font-mono">{{ $targetPhone }}</span>
                                </p>
                            </div>
                        </a>

                        <a href="{{ $chatUrl }}" class="px-3 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-bold text-xs flex items-center gap-1.5 shadow-2xs transition-all shrink-0">
                            <i class="fas fa-paper-plane text-[10px]"></i> Chat
                        </a>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400 text-xs">
                        <i class="fas fa-users-slash text-3xl mb-2 block"></i>
                        Belum ada data warga terdaftar.
                    </div>
                @endforelse
            </div>

            <!-- Footer -->
            <div class="p-3 bg-slate-50 dark:bg-slate-800/60 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                <span>Total: <b class="text-slate-800 dark:text-slate-200">{{ count($allWargas ?? []) }}</b> warga</span>
                <button type="button" onclick="closeNewChatModal()" class="px-3 py-1.5 rounded-lg bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold text-xs">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: KIRIM BUKTI PEMBAYARAN IURAN (KHUSUS WARGA) ================= -->
    <div id="modal-kirim-iuran" class="hidden fixed inset-0 z-[9999] bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-lg w-full border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden my-auto animate-in fade-in zoom-in-95 duration-200">
            <div class="p-4 bg-gradient-to-r from-[#1e176b] to-indigo-600 text-white flex items-center justify-between">
                <h3 class="font-black text-sm uppercase tracking-wider flex items-center gap-2 font-heading">
                    <i class="fas fa-file-invoice-dollar text-amber-300"></i> Kirim Setoran &amp; Bukti Iuran RT
                </h3>
                <button type="button" onclick="closeBayarIuranModal()" class="w-6 h-6 rounded-md hover:bg-white/20 flex items-center justify-center text-xs">✕</button>
            </div>

            <form action="{{ route('portal-warga.tagihan.bayar') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="redirect_to" value="notifikasi">
                <div class="p-4 sm:p-5 space-y-4 text-xs">
                    
                    <!-- Pilih Program Iuran -->
                    <div>
                        <label class="font-bold text-slate-700 dark:text-slate-300 uppercase text-[10px] block mb-1">
                            Pilih Program Iuran <span class="text-rose-500">*</span>
                        </label>
                        <select name="iuran_id" id="modal-iuran-select" required onchange="updateNominalFromSelect()" class="w-full p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-medium">
                            <option value="">-- Pilih Program Iuran --</option>
                            @foreach($activeIurans ?? [] as $ai)
                                <option value="{{ $ai->id }}" data-amount="{{ $ai->amount }}" data-period="{{ date('F Y') }}">
                                    {{ $ai->title }} - Rp {{ number_format($ai->amount, 0, ',', '.') }} ({{ $ai->type }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <!-- Periode Bulan -->
                        <div>
                            <label class="font-bold text-slate-700 dark:text-slate-300 uppercase text-[10px] block mb-1">
                                Periode Iuran <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="period_month" id="modal-period-month" required value="{{ date('F Y') }}" placeholder="Contoh: September 2026" class="w-full p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-medium">
                        </div>

                        <!-- Nominal Bayar -->
                        <div>
                            <label class="font-bold text-slate-700 dark:text-slate-300 uppercase text-[10px] block mb-1">
                                Nominal Bayar (Rp) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" name="amount_paid" id="modal-amount-paid" required min="1000" placeholder="Contoh: 100000" class="w-full p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono font-bold">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <!-- Metode Pembayaran -->
                        <div>
                            <label class="font-bold text-slate-700 dark:text-slate-300 uppercase text-[10px] block mb-1">
                                Metode Pembayaran <span class="text-rose-500">*</span>
                            </label>
                            <select name="payment_method" required class="w-full p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-medium">
                                <option value="Transfer">Transfer Bank (BCA / Mandiri / BRI / BNI)</option>
                                <option value="QRIS">QRIS Kas RT 02</option>
                                <option value="Cash">Tunai / Cash (via Bendahara)</option>
                            </select>
                        </div>

                        <!-- Tanggal Bayar -->
                        <div>
                            <label class="font-bold text-slate-700 dark:text-slate-300 uppercase text-[10px] block mb-1">
                                Tanggal Bayar <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="payment_date" required value="{{ date('Y-m-d') }}" class="w-full p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-medium">
                        </div>
                    </div>

                    <!-- Unggah Foto Bukti Transfer / Struk -->
                    <div>
                        <label class="font-bold text-slate-700 dark:text-slate-300 uppercase text-[10px] block mb-1">
                            Foto Bukti Transfer / Struk <span class="text-rose-500">*</span>
                        </label>
                        <input type="file" name="proof_file" required accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-slate-200 dark:border-slate-700 rounded-xl p-1 bg-slate-50 dark:bg-slate-800 cursor-pointer">
                        <p class="text-[10px] text-slate-400 mt-1">Format gambar: JPG, PNG, atau WEBP. Maksimal 10MB.</p>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div>
                        <label class="font-bold text-slate-700 dark:text-slate-300 uppercase text-[10px] block mb-1">
                            Catatan untuk Bendahara (Opsional):
                        </label>
                        <textarea name="note" rows="2" placeholder="Contoh: Sudah transfer via BCA a.n {{ Auth::user()->name }}..." class="w-full p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
                    </div>

                </div>

                <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeBayarIuranModal()" class="px-3.5 py-2 rounded-xl bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold text-xs uppercase tracking-wider cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs uppercase tracking-wider shadow-sm flex items-center gap-1.5 cursor-pointer">
                        <i class="fas fa-paper-plane"></i> Kirim Setoran Iuran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL 3: LIGHTBOX IMAGE ZOOM ================= -->
    <div id="modal-lightbox" class="hidden fixed inset-0 z-[99999] bg-slate-950/90 backdrop-blur-md flex flex-col items-center justify-center p-4" onclick="closeLightbox()">
        <div class="max-w-2xl w-full flex flex-col items-center gap-3" onclick="event.stopPropagation()">
            <div class="w-full flex items-center justify-between text-white text-xs font-bold px-2">
                <span id="lightbox-caption">Bukti Pembayaran</span>
                <div class="flex items-center gap-2">
                    <a id="lightbox-download" href="#" target="_blank" download class="px-2.5 py-1 bg-white/20 hover:bg-white/30 rounded-lg text-white text-xs flex items-center gap-1">
                        <i class="fas fa-download"></i> Unduh
                    </a>
                    <button type="button" onclick="closeLightbox()" class="w-7 h-7 rounded-lg bg-white/20 hover:bg-white/30 flex items-center justify-center text-white">✕</button>
                </div>
            </div>
            <img id="lightbox-img" src="" class="max-h-[80vh] w-auto max-w-full rounded-2xl object-contain shadow-2xl border border-white/20" alt="Preview">
        </div>
    </div>

    <!-- JavaScript & Interactive Controllers -->
    <script>
        // Auto scroll chat to bottom on page load
        function scrollToBottom() {
            const container = document.getElementById('chat-messages-container');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        }
        document.addEventListener('DOMContentLoaded', scrollToBottom);
        window.addEventListener('load', scrollToBottom);
        setTimeout(scrollToBottom, 100);

        // Fill text input helper from quick templates
        function fillInput(text) {
            const input = document.getElementById('chat-text-input');
            if (input) {
                input.value = text;
                input.focus();
            }
        }

        // Preview Attachment Handler
        function previewAttachment(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                document.getElementById('attachment-name').innerText = file.name;
                document.getElementById('attachment-indicator').classList.remove('hidden');
            }
        }

        function clearAttachment() {
            const input = document.getElementById('chat-file-input');
            if (input) input.value = '';
            document.getElementById('attachment-indicator').classList.add('hidden');
        }

        // Modal Kirim Bukti Iuran (Khusus Warga)
        function openBayarIuranModal() {
            const modal = document.getElementById('modal-kirim-iuran');
            if (modal) modal.classList.remove('hidden');
        }

        function closeBayarIuranModal() {
            const modal = document.getElementById('modal-kirim-iuran');
            if (modal) modal.classList.add('hidden');
        }

        function updateNominalFromSelect() {
            const select = document.getElementById('modal-iuran-select');
            if (!select) return;
            const selectedOption = select.options[select.selectedIndex];
            if (selectedOption && selectedOption.dataset.amount) {
                const amountInput = document.getElementById('modal-amount-paid');
                if (amountInput) amountInput.value = selectedOption.dataset.amount;
            }
        }

        // Lightbox Zoom
        function showLightbox(url, caption) {
            document.getElementById('lightbox-img').src = url;
            document.getElementById('lightbox-caption').innerText = caption || 'Bukti Pembayaran';
            document.getElementById('lightbox-download').href = url;
            document.getElementById('modal-lightbox').classList.remove('hidden');
        }

        function closeLightbox() {
            document.getElementById('modal-lightbox').classList.add('hidden');
        }

        // Modal Verifikasi Pembayaran
        function openVerifikasiModal(id, title, amount, period) {
            document.getElementById('form-verifikasi-pembayaran').action = `/notifikasi/verifikasi-pembayaran/${id}`;
            document.getElementById('verif-iuran-title').innerText = title;
            document.getElementById('verif-amount').innerText = `Rp ${amount}`;
            document.getElementById('verif-period').innerText = period;
            document.getElementById('modal-verifikasi').classList.remove('hidden');
        }

        function closeVerifikasiModal() {
            document.getElementById('modal-verifikasi').classList.add('hidden');
        }

        // Modal Tolak Pembayaran
        function openTolakModal(id, title) {
            document.getElementById('form-tolak-pembayaran').action = `/notifikasi/tolak-pembayaran/${id}`;
            document.getElementById('modal-tolak').classList.remove('hidden');
        }

        function closeTolakModal() {
            document.getElementById('modal-tolak').classList.add('hidden');
        }

        @if($isPengurus && $activeChannel && ($activeChannel->is_pending_user ?? false))
        // Modal & Aksi Konfirmasi Akun Warga Baru
        function openDetailAkunModal() {
            Swal.fire({
                title: 'Data Pendaftaran Warga',
                html: `
                    <div class="text-left space-y-2 text-xs p-1">
                        <div class="flex justify-between py-1 border-b border-slate-200 dark:border-slate-700">
                            <span class="text-slate-500">Nama Lengkap:</span>
                            <span class="font-bold text-slate-800 dark:text-slate-100">{{ addslashes($activeChannel->user->name) }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-200 dark:border-slate-700">
                            <span class="text-slate-500">NIK:</span>
                            <span class="font-bold font-mono text-slate-800 dark:text-slate-100">{{ $activeChannel->user->nik ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-200 dark:border-slate-700">
                            <span class="text-slate-500">No. Rumah / Blok:</span>
                            <span class="font-bold text-slate-800 dark:text-slate-100">{{ $activeChannel->user?->formatted_domisili ?? ($activeChannel->user?->house_number ?? '-') }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-200 dark:border-slate-700">
                            <span class="text-slate-500">No. WhatsApp / HP:</span>
                            <span class="font-bold font-mono text-emerald-600 dark:text-emerald-400">{{ $activeChannel->user->phone ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-200 dark:border-slate-700">
                            <span class="text-slate-500">Email:</span>
                            <span class="font-medium text-slate-700 dark:text-slate-300">{{ $activeChannel->user->email ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1">
                            <span class="text-slate-500">Waktu Mendaftar:</span>
                            <span class="font-medium text-slate-700 dark:text-slate-300">{{ $activeChannel->user->created_at?->format('d M Y, H:i') ?? '-' }}</span>
                        </div>
                    </div>
                `,
                showCloseButton: true,
                confirmButtonColor: '#1e176b',
                confirmButtonText: 'Tutup',
                customClass: { popup: 'rounded-2xl shadow-2xl p-5' }
            });
        }

        function openKonfirmasiAkunModal() {
            Swal.fire({
                title: 'Konfirmasi Akun Warga?',
                text: "Akun atas nama '{{ addslashes($activeChannel->user->name) }}' akan diaktifkan dan otomatis terdaftar pada sistem kependudukan warga RT.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-check-circle"></i> Ya, Konfirmasi & Aktifkan',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-2xl p-5' }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses konfirmasi...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/notifikasi/verifikasi-akun/{{ $activeChannel->user->id }}';
                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    form.appendChild(csrf);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        function openTolakAkunModal() {
            Swal.fire({
                title: 'Tolak Pendaftaran Akun?',
                text: "Pendaftaran akun warga '{{ addslashes($activeChannel->user->name) }}' akan ditolak.",
                input: 'textarea',
                inputPlaceholder: 'Tuliskan alasan penolakan (misal: bukan warga RT 02 / data tidak valid)...',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-ban"></i> Tolak Pendaftaran',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-2xl p-5' }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses penolakan...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/notifikasi/tolak-akun/{{ $activeChannel->user->id }}';
                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    form.appendChild(csrf);

                    if (result.value) {
                        const alasan = document.createElement('input');
                        alasan.type = 'hidden';
                        alasan.name = 'alasan';
                        alasan.value = result.value;
                        form.appendChild(alasan);
                    }

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
        @endif


        // Open Digital Receipt Helper (Modal)
        function openKuitansiModal(pembayaranId) {
            Swal.fire({
                title: 'Memuat Kuitansi Digital...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            fetch(`/portal-warga/kuitansi/${pembayaranId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({
                            title: '',
                            html: `
                                <div class="text-left font-sans space-y-3 p-1">
                                    <div class="border-b-2 border-indigo-600 pb-2 flex items-center justify-between">
                                        <div>
                                            <h4 class="font-black text-sm uppercase text-indigo-900 font-heading">Kuitansi Kas RT 02</h4>
                                            <p class="text-[10px] text-slate-500 font-mono">${data.receipt_no}</p>
                                        </div>
                                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 text-[10px] font-black rounded uppercase">LUNAS</span>
                                    </div>
                                    <div class="space-y-1.5 text-xs">
                                        <div class="flex justify-between"><span class="text-slate-500">Iuran:</span><span class="font-bold">${data.title}</span></div>
                                        <div class="flex justify-between"><span class="text-slate-500">Periode:</span><span class="font-bold">${data.period_month}</span></div>
                                        <div class="flex justify-between"><span class="text-slate-500">Warga Pembayar:</span><span class="font-bold uppercase">${data.payer_name}</span></div>
                                        <div class="flex justify-between"><span class="text-slate-500">Rumah / Blok:</span><span class="font-bold">${data.house_number}</span></div>
                                        <div class="flex justify-between"><span class="text-slate-500">Tanggal Bayar:</span><span class="font-bold">${data.payment_date}</span></div>
                                        <div class="flex justify-between"><span class="text-slate-500">Metode:</span><span class="font-bold">${data.payment_method}</span></div>
                                        <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
                                            <span class="font-bold text-slate-700">Total Diterima:</span>
                                            <span class="font-black text-emerald-600 font-mono text-base">${data.amount_formatted}</span>
                                        </div>
                                    </div>
                                </div>
                            `,
                            confirmButtonColor: '#1e176b',
                            confirmButtonText: 'Tutup',
                            customClass: { popup: 'rounded-2xl shadow-2xl p-5' }
                        });
                    } else {
                        Swal.fire('Gagal', 'Kuitansi tidak ditemukan.', 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Terjadi kesalahan saat memuat kuitansi.', 'error');
                });
        }

        // Helper function to append a message bubble dynamically with animation
        function appendChatMessage(data, animate = true) {
            const container = document.getElementById('chat-messages-container');
            if (!container) return;

            // Remove empty state if present
            const emptyState = container.querySelector('.text-center.my-auto');
            if (emptyState) emptyState.remove();

            // Check if already in DOM
            if (container.querySelector(`.message-bubble-item[data-id="${data.id}"]`)) return;

            const isSelf = data.is_self;
            const bubbleDiv = document.createElement('div');
            bubbleDiv.className = `flex flex-col ${isSelf ? 'items-end' : 'items-start'} space-y-1 message-bubble-item ${animate ? 'animate-chat-in' : ''}`;
            bubbleDiv.setAttribute('data-id', data.id);

            let attachmentHtml = '';
            if (data.attachment_url) {
                attachmentHtml = `
                    <div class="mt-2 rounded-xl overflow-hidden border border-black/10 dark:border-white/10 cursor-pointer" onclick="showLightbox('${data.attachment_url}', 'Lampiran Pesan')">
                        <img src="${data.attachment_url}" class="w-full max-h-56 object-cover" alt="Lampiran">
                    </div>
                `;
            }

            const bubbleBg = isSelf 
                ? 'bg-[#d9fdd3] dark:bg-[#005c4b] text-[#111b21] dark:text-[#e9edef] rounded-tr-xs' 
                : 'bg-white dark:bg-[#202c33] text-[#111b21] dark:text-[#e9edef] rounded-tl-xs border border-slate-200/60 dark:border-transparent';

            const checkmark = isSelf 
                ? '<i class="fas fa-check-double text-[9px] text-sky-500"></i>' 
                : '';

            bubbleDiv.innerHTML = `
                <div class="flex items-center gap-1.5 px-1 text-xs text-slate-400 font-semibold">
                    <span>${data.sender_name}</span>
                    <span>•</span>
                    <span>${data.time}</span>
                </div>
                <div class="max-w-[85%] sm:max-w-md rounded-2xl px-4 py-2.5 shadow-xs ${bubbleBg}">
                    <p class="text-sm sm:text-base leading-relaxed whitespace-pre-line break-words">${data.body || ''}</p>
                    ${attachmentHtml}
                    <div class="flex items-center justify-end gap-1 mt-1 text-xs ${isSelf ? 'text-slate-500 dark:text-emerald-200' : 'text-slate-400 dark:text-slate-400'}">
                        <span>${data.time}</span>
                        ${checkmark}
                    </div>
                </div>
            `;

            container.appendChild(bubbleDiv);
            scrollToBottom();
        }

        // Live Polling every 3.5 seconds (AJAX without reload)
        let isPolling = false;
        function pollLatestMessages() {
            if (isPolling) return;
            const bubbles = document.querySelectorAll('.message-bubble-item');
            let lastId = 0;
            if (bubbles.length > 0) {
                lastId = bubbles[bubbles.length - 1].getAttribute('data-id') || 0;
            }

            @if($isPengurus && $activeChannel)
                const targetUserId = '{{ $activeChannel->user->id }}';
            @else
                const targetUserId = '';
            @endif

            const pollUrl = '/notifikasi/poll-messages' + (targetUserId ? '/' + targetUserId : '') + '?last_id=' + lastId;

            isPolling = true;
            fetch(pollUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                isPolling = false;
                if (data && data.messages && data.messages.length > 0) {
                    let hasNew = false;
                    data.messages.forEach(msg => {
                        // If it's an audit submission card or verification, reload to show the card nicely
                        if (msg.message_type && msg.message_type !== 'text') {
                            window.location.reload();
                            return;
                        }
                        appendChatMessage(msg, true);
                        hasNew = true;
                    });
                    if (hasNew) {
                        scrollToBottom();
                    }
                }
            })
            .catch(() => { isPolling = false; });
        }
        setInterval(pollLatestMessages, 3500);

        // Form Submit Handler: AJAX Send Message without Reload
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('chat-send-form');
            if (!form) return;

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const textInput = document.getElementById('chat-text-input');
                const fileInput = document.getElementById('chat-file-input');
                const btnSend = document.getElementById('btn-send-chat');

                const bodyText = textInput ? textInput.value.trim() : '';
                const hasFile = fileInput && fileInput.files && fileInput.files.length > 0;

                if (!bodyText && !hasFile) return;

                const formData = new FormData(form);

                // Disable button briefly to prevent double click
                if (btnSend) {
                    btnSend.disabled = true;
                    btnSend.classList.add('opacity-75');
                }

                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (btnSend) {
                        btnSend.disabled = false;
                        btnSend.classList.remove('opacity-75');
                    }

                    if (data && data.status === 'success' && data.data) {
                        // Append directly to screen with smooth pop-in animation
                        appendChatMessage({
                            id: data.data.id,
                            sender_name: data.data.sender_name || 'Saya',
                            is_self: true,
                            body: data.data.body,
                            attachment_url: data.data.attachment_url,
                            time: data.data.time || new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
                        }, true);

                        // Clear input form
                        if (textInput) textInput.value = '';
                        clearAttachment();
                        if (textInput) textInput.focus();
                    } else {
                        window.location.reload();
                    }
                })
                .catch(() => {
                    if (btnSend) {
                        btnSend.disabled = false;
                        btnSend.classList.remove('opacity-75');
                    }
                    window.location.reload();
                });
            });
        });

        // Auto-hide mobile dock when typing on virtual keyboard
        document.addEventListener('DOMContentLoaded', function() {
            const chatInput = document.getElementById('chat-text-input');
            const bottomDock = document.querySelector('.mobile-bottom-dock-wrapper');
            const inputBar = document.querySelector('.chat-bottom-input-bar');

            if (chatInput && bottomDock && inputBar) {
                chatInput.addEventListener('focus', function() {
                    if (window.innerWidth < 768) {
                        bottomDock.style.transform = 'translateY(120%)';
                        bottomDock.style.opacity = '0';
                        bottomDock.style.pointerEvents = 'none';
                        inputBar.style.paddingBottom = '10px';
                    }
                });
                chatInput.addEventListener('blur', function() {
                    if (window.innerWidth < 768) {
                        bottomDock.style.transform = '';
                        bottomDock.style.opacity = '';
                        bottomDock.style.pointerEvents = '';
                        inputBar.style.paddingBottom = '';
                    }
                });
            }
        });

        function refreshMessages() {
            const icon = document.getElementById('refresh-icon');
            if (icon) icon.classList.add('animate-spin');
            window.location.reload();
        }

        // Hapus Riwayat Chat
        function confirmClearChat() {
            @if($isPengurus && $activeChannel)
                const clearUrl = '{{ route("notifikasi.clear-chat", $activeChannel->user->id) }}';
                const targetName = '{{ addslashes($activeChannel->user->name) }}';
            @else
                const clearUrl = '{{ route("notifikasi.clear-chat") }}';
                const targetName = 'Pengurus RT';
            @endif

            Swal.fire({
                title: 'Hapus Riwayat Chat?',
                text: `Seluruh riwayat percakapan dengan ${targetName} akan dihapus secara permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash-can"></i> Ya, Hapus Chat',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl shadow-2xl p-5' }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Menghapus riwayat chat...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });

                    fetch(clearUrl, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        window.location.reload();
                    })
                    .catch(() => {
                        window.location.reload();
                    });
                }
            });
        }

        // Modal Mulai Chat Baru dengan Warga
        function openNewChatModal() {
            const modal = document.getElementById('modal-new-chat');
            if (modal) {
                modal.classList.remove('hidden');
                const input = document.getElementById('new-chat-search');
                if (input) {
                    input.value = '';
                    filterNewChatWarga('');
                    input.focus();
                }
            }
        }

        function closeNewChatModal() {
            const modal = document.getElementById('modal-new-chat');
            if (modal) modal.classList.add('hidden');
        }

        function filterNewChatWarga(query) {
            const q = query.toLowerCase().trim();
            const items = document.querySelectorAll('.warga-chat-item');
            items.forEach(item => {
                const name = item.getAttribute('data-name') || '';
                const nik = item.getAttribute('data-nik') || '';
                const house = item.getAttribute('data-house') || '';
                if (!q || name.includes(q) || nik.includes(q) || house.includes(q)) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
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
</body>
</html>
