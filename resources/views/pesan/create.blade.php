<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tulis Pesan Baru - Sistem RT</title>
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
                    
                    <!-- Back Button & Breadcrumbs -->
                    <div class="mb-5 flex items-center justify-between">
                        <a href="{{ route('pesan.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-indigo-600 transition-colors">
                            <i class="fas fa-arrow-left"></i> Kembali ke Kotak Masuk
                        </a>
                        <span class="text-xs text-slate-400">
                            Peran Anda: <strong class="text-indigo-600 dark:text-indigo-400">{{ Auth::user()->role }}</strong>
                        </span>
                    </div>

                    <!-- Form Card -->
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xl overflow-hidden">
                        <div class="p-6 sm:p-8 border-b border-slate-100 dark:border-slate-800">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-600/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-lg">
                                    <i class="fas fa-paper-plane"></i>
                                </div>
                                <div>
                                    <h1 class="text-xl font-black text-slate-900 dark:text-white font-heading">
                                        Tulis Pesan / Aspirasi Baru
                                    </h1>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                        Pesan ini akan terkirim langsung ke akun penerima dan memicu notifikasi real-time.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Form -->
                        <form action="{{ route('pesan.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
                            @csrf

                            <!-- Type of Recipient (Pengurus only can choose broadcast) -->
                            @if ($canBroadcast)
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200">
                                        Target Penerima Pesan
                                    </label>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer hover:border-indigo-400 transition-all select-none">
                                            <input type="radio" name="recipient_type" value="individu" checked onchange="toggleRecipientSelect(true)" class="w-4 h-4 text-indigo-600">
                                            <div>
                                                <div class="text-xs font-bold text-slate-900 dark:text-white">Pilih Warga Tertentu</div>
                                                <div class="text-[11px] text-slate-400">Pesan pribadi 1-on-1</div>
                                            </div>
                                        </label>

                                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer hover:border-indigo-400 transition-all select-none">
                                            <input type="radio" name="recipient_type" value="semua_warga" onchange="toggleRecipientSelect(false)" class="w-4 h-4 text-indigo-600">
                                            <div>
                                                <div class="text-xs font-bold text-slate-900 dark:text-white">Siarkan ke Semua Warga (Broadcast)</div>
                                                <div class="text-[11px] text-slate-400">Otomatis muncul di inbox seluruh warga</div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            @else
                                <input type="hidden" name="recipient_type" value="individu">
                            @endif

                            <!-- Recipient Select Dropdown -->
                            <div id="recipient-dropdown-group" class="space-y-1.5">
                                <label for="recipient_id" class="block text-xs font-bold text-slate-700 dark:text-slate-200">
                                    Penerima Pesan <span class="text-rose-500">*</span>
                                </label>
                                <select 
                                    name="recipient_id" 
                                    id="recipient_id" 
                                    class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border @error('recipient_id') border-rose-500 @else border-slate-200 dark:border-slate-700 @enderror rounded-xl text-xs sm:text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium"
                                >
                                    <option value="">-- Pilih Akun Penerima --</option>
                                    @foreach ($recipients as $recipient)
                                        <option value="{{ $recipient->id }}" {{ (old('recipient_id') == $recipient->id || (isset($replyTo) && $replyTo->sender_id == $recipient->id)) ? 'selected' : '' }}>
                                            {{ $recipient->name }} ({{ $recipient->role }}) - {{ $recipient->email }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('recipient_id')
                                    <span class="text-xs text-rose-500 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Category & Subject Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-4 space-y-1.5">
                                    <label for="category" class="block text-xs font-bold text-slate-700 dark:text-slate-200">
                                        Kategori Pesan <span class="text-rose-500">*</span>
                                    </label>
                                    <select 
                                        name="category" 
                                        id="category" 
                                        required 
                                        class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs sm:text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium"
                                    >
                                        <option value="Aspirasi" {{ old('category') === 'Aspirasi' ? 'selected' : '' }}>💡 Aspirasi & Usulan</option>
                                        <option value="Keluhan" {{ old('category') === 'Keluhan' ? 'selected' : '' }}>⚠️ Keluhan & Aduan</option>
                                        <option value="Pertanyaan" {{ old('category') === 'Pertanyaan' ? 'selected' : '' }}>❓ Pertanyaan</option>
                                        <option value="Iuran" {{ old('category') === 'Iuran' ? 'selected' : '' }}>💰 Iuran & Keuangan</option>
                                        <option value="Administrasi" {{ old('category') === 'Administrasi' ? 'selected' : '' }}>📄 Surat & Administrasi</option>
                                        <option value="Umum" {{ (old('category') === 'Umum' || !old('category')) ? 'selected' : '' }}>📢 Informasi Umum</option>
                                    </select>
                                </div>

                                <div class="sm:col-span-8 space-y-1.5">
                                    <label for="subject" class="block text-xs font-bold text-slate-700 dark:text-slate-200">
                                        Judul / Subjek Pesan <span class="text-rose-500">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        id="subject" 
                                        name="subject" 
                                        value="{{ old('subject', isset($replyTo) ? 'Re: ' . $replyTo->subject : '') }}" 
                                        required 
                                        placeholder="Contoh: Konfirmasi Jadwal Kerja Bakti Minggu Depan" 
                                        class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border @error('subject') border-rose-500 @else border-slate-200 dark:border-slate-700 @enderror rounded-xl text-xs sm:text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium"
                                    >
                                    @error('subject')
                                        <span class="text-xs text-rose-500 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Message Body -->
                            <div class="space-y-1.5">
                                <label for="body" class="block text-xs font-bold text-slate-700 dark:text-slate-200">
                                    Isi Pesan Lengkap <span class="text-rose-500">*</span>
                                </label>
                                <textarea 
                                    id="body" 
                                    name="body" 
                                    rows="6" 
                                    required 
                                    placeholder="Tuliskan pesan, penjelasan, rincian aspirasi, atau aduan Anda secara santun dan jelas di sini..." 
                                    class="w-full p-4 bg-slate-50 dark:bg-slate-800 border @error('body') border-rose-500 @else border-slate-200 dark:border-slate-700 @enderror rounded-2xl text-xs sm:text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 font-normal leading-relaxed"
                                >{{ old('body') }}</textarea>
                                @error('body')
                                    <span class="text-xs text-rose-500 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Buttons -->
                            <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3">
                                <a href="{{ route('pesan.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-bold transition-all">
                                    Batalkan
                                </a>
                                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-indigo-600/20 flex items-center gap-2">
                                    <i class="fas fa-paper-plane"></i> Kirim Pesan Sekarang
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <script>
        function toggleRecipientSelect(show) {
            const dropdown = document.getElementById('recipient-dropdown-group');
            const selectEl = document.getElementById('recipient_id');
            if (dropdown && selectEl) {
                if (show) {
                    dropdown.classList.remove('hidden');
                    selectEl.required = true;
                } else {
                    dropdown.classList.add('hidden');
                    selectEl.required = false;
                }
            }
        }
    </script>
</body>
</html>
