<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $message->subject }} - Pesan Sistem RT</title>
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
                    
                    <!-- Back Button & Actions -->
                    <div class="mb-5 flex items-center justify-between">
                        <a href="{{ route('pesan.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-indigo-600 transition-colors">
                            <i class="fas fa-arrow-left"></i> Kembali ke Kotak Pesan
                        </a>

                        <div class="flex items-center gap-2">
                            <form id="form-delete-message-{{ $message->id }}" action="{{ route('pesan.destroy', $message->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDeleteMessage({{ $message->id }})" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/30 text-rose-600 text-xs font-bold rounded-xl transition-all flex items-center gap-1.5 border border-rose-200 dark:border-rose-800/30 cursor-pointer">
                                    <i class="fas fa-trash-can text-[11px]"></i> Hapus Pesan
                                </button>
                            </form>
                        </div>
                    </div>



                    <!-- Original Main Message Card -->
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-md p-6 sm:p-8 mb-6">
                        <!-- Header / Meta -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100 dark:border-slate-800">
                            <div class="flex items-start gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr {{ $message->sender?->role === 'Pengurus' ? 'from-amber-500 to-orange-500' : 'from-indigo-600 to-violet-600' }} text-white font-black text-sm flex items-center justify-center shrink-0 uppercase shadow-md">
                                    {{ strtoupper(substr($message->sender?->name ?: 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">
                                            {{ $message->sender?->name ?: 'Warga' }}
                                        </h3>
                                        <span class="px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider {{ $message->sender?->role === 'Pengurus' ? 'bg-amber-100 text-amber-800 dark:bg-amber-950/50 dark:text-amber-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                            {{ $message->sender?->role ?: 'Warga' }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-md text-[9px] font-bold bg-indigo-50 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300">
                                            {{ $message->category }}
                                        </span>
                                    </div>
                                    <span class="text-xs text-slate-400 block mt-0.5">
                                        Kepada: <strong>{{ $message->recipient_role !== 'Individu' ? $message->recipient_role : ($message->recipient?->name ?: 'Pengurus') }}</strong>
                                    </span>
                                </div>
                            </div>

                            <div class="text-right shrink-0">
                                <span class="text-xs text-slate-400 font-mono block">
                                    {{ $message->created_at ? $message->created_at->format('d M Y, H:i') : '' }} WIB
                                </span>
                                <span class="text-[11px] text-slate-400 font-normal mt-0.5 block">
                                    {{ $message->created_at ? $message->created_at->diffForHumans() : '' }}
                                </span>
                            </div>
                        </div>

                        <!-- Subject -->
                        <h1 class="text-lg sm:text-xl font-black text-slate-900 dark:text-white mt-5 font-heading">
                            {{ $message->subject }}
                        </h1>

                        <!-- Body Content -->
                        <div class="mt-4 text-xs sm:text-sm text-slate-700 dark:text-slate-200 leading-relaxed whitespace-pre-line bg-slate-50/50 dark:bg-slate-800/30 p-5 rounded-2xl border border-slate-100 dark:border-slate-800">
                            {{ $message->body }}
                        </div>
                    </div>

                    <!-- Conversation Thread / Replies List -->
                    @if ($message->replies->count() > 0)
                        <div class="space-y-4 mb-6">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-2">
                                <i class="fas fa-reply-all"></i> Rantai Balasan Percakapan ({{ $message->replies->count() }})
                            </h2>

                            @foreach ($message->replies as $reply)
                                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-sm ml-4 sm:ml-8 relative">
                                    <!-- Connecting line indicator -->
                                    <div class="absolute -left-4 sm:-left-6 top-6 w-4 sm:w-6 h-0.5 bg-slate-200 dark:bg-slate-700"></div>

                                    <div class="flex items-center justify-between gap-3 mb-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-xl bg-gradient-to-tr {{ $reply->sender?->role === 'Pengurus' ? 'from-amber-500 to-orange-500' : 'from-indigo-600 to-violet-600' }} text-white font-bold text-xs flex items-center justify-center shrink-0 uppercase">
                                                {{ strtoupper(substr($reply->sender?->name ?: 'U', 0, 1)) }}
                                            </div>
                                            <div>
                                                <span class="text-xs font-bold text-slate-900 dark:text-white">
                                                    {{ $reply->sender?->name }}
                                                </span>
                                                <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase ml-1 {{ $reply->sender?->role === 'Pengurus' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                                    {{ $reply->sender?->role }}
                                                </span>
                                            </div>
                                        </div>
                                        <span class="text-[11px] text-slate-400 font-mono">
                                            {{ $reply->created_at ? $reply->created_at->diffForHumans() : '' }}
                                        </span>
                                    </div>

                                    <div class="text-xs sm:text-sm text-slate-700 dark:text-slate-200 leading-relaxed whitespace-pre-line pl-10">
                                        {{ $reply->body }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Quick Reply Form -->
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-md p-6 sm:p-7">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3 flex items-center gap-2">
                            <i class="fas fa-reply text-indigo-600 dark:text-indigo-400"></i> Balas Percakapan Ini
                        </h3>

                        <form action="{{ route('pesan.reply', $message->id) }}" method="POST" class="space-y-4">
                            @csrf
                            <textarea 
                                name="body" 
                                rows="4" 
                                required 
                                placeholder="Ketik balasan Anda di sini..." 
                                class="w-full p-4 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs sm:text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 leading-relaxed"
                            ></textarea>

                            <div class="flex items-center justify-end">
                                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-indigo-600/20 flex items-center gap-2">
                                    <i class="fas fa-paper-plane"></i> Kirim Balasan
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </main>
        </div>
    </div>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDeleteMessage(id) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus Pesan?',
                    text: 'Apakah Anda yakin ingin menghapus percakapan pesan ini?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: { popup: 'rounded-2xl shadow-xl' }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const form = document.getElementById('form-delete-message-' + id);
                        if (form) form.submit();
                    }
                });
            } else {
                if (confirm('Apakah Anda yakin ingin menghapus percakapan pesan ini?')) {
                    const form = document.getElementById('form-delete-message-' + id);
                    if (form) form.submit();
                }
            }
        }
    </script>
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
