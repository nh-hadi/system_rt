<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Hak Akses & Role - Super Admin RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/harvest_city.jpg') }}">

    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' };</script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Canvas Confetti CDN -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

    <!-- Sidebar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-heading {
            font-family: 'Poppins', sans-serif;
        }
        .custom-scrollbar::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }
    </style>
</head>
<body class="bg-slate-100 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen flex flex-col font-sans antialiased">

    <!-- Wrapper Sidebar & Konten -->
    <div class="wrapper flex-1 flex w-full">
        <!-- Sidebar Menu -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="content" class="w-full flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            @include('layouts.topbar')

            <!-- Main Content Area -->
            <main class="content-area p-3 sm:p-5 w-full flex-1">
                <div class="w-full pb-16">

                    <!-- ================= COMPACT HEADER ================= -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-5 pb-4 border-b border-slate-200 dark:border-slate-800">
                        <div>
                            <h1 class="text-lg sm:text-xl font-black text-slate-900 dark:text-white flex items-center gap-2">
                                <i class="fas fa-shield-halved text-[#2a2185] dark:text-indigo-400"></i>
                                Hak Akses & Role Menu
                            </h1>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                Atur izin wewenang menu untuk masing-masing jabatan/role di lingkungan RT.
                            </p>
                        </div>
                        <button type="button" onclick="openAddRoleModal()" class="px-3.5 py-2 rounded-xl bg-[#2a2185] hover:bg-indigo-950 text-white text-xs font-bold shadow-sm flex items-center gap-1.5 transition-all active:scale-95 shrink-0">
                            <i class="fas fa-plus-circle text-amber-300"></i> Tambah Role
                        </button>
                    </div>

                    <!-- ================= TAB NAVIGATION ================= -->
                    <div class="flex items-center gap-2 overflow-x-auto pb-2 mb-4 border-b border-slate-200 dark:border-slate-800 no-scrollbar">
                        <button type="button" onclick="switchRoleTab('tab-matrix')" id="btn-tab-matrix" class="tab-btn px-3.5 py-2 rounded-xl text-xs font-black whitespace-nowrap transition-all bg-[#2a2185] text-white shadow-sm">
                            <i class="fas fa-table-cells mr-1.5"></i> Matriks Hak Akses
                        </button>
                        <button type="button" onclick="switchRoleTab('tab-users')" id="btn-tab-users" class="tab-btn px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 border border-slate-200 dark:border-slate-800">
                            <i class="fas fa-users-gear mr-1.5 text-indigo-600"></i> Penetapan Role Akun
                        </button>
                    </div>

                    <!-- ================= TAB 1: MATRIKS HAK AKSES (COMPACT & CLEAN) ================= -->
                    <div id="tab-matrix" class="role-tab-content">
                        <form action="{{ route('hak-akses.update-matrix') }}" method="POST" onsubmit="handleMatrixSubmit(this)">
                            @csrf

                            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden mb-5">
                                
                                <!-- Top Action Bar -->
                                <div class="px-4 py-3 bg-slate-50/80 dark:bg-slate-800/50 border-b border-slate-200/80 dark:border-slate-800 flex items-center justify-between gap-3">
                                    <span class="text-xs font-bold text-slate-600 dark:text-slate-300">
                                        Centang menu yang diizinkan untuk setiap role:
                                    </span>
                                    <button type="submit" class="px-4 py-1.5 rounded-xl bg-[#2a2185] hover:bg-indigo-950 text-white text-xs font-black shadow-sm flex items-center gap-1.5 transition-all active:scale-95 shrink-0">
                                        <i class="fas fa-save text-amber-300 text-xs"></i> Simpan Matriks
                                    </button>
                                </div>

                                <!-- Compact Matrix Table -->
                                <div class="overflow-x-auto custom-scrollbar">
                                    <table class="w-full text-left border-collapse text-xs">
                                        <thead>
                                            <tr class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border-b border-slate-200 dark:border-slate-700">
                                                <th class="py-2.5 px-3.5 font-bold min-w-[190px] sticky left-0 bg-slate-100 dark:bg-slate-800 z-10 border-r border-slate-200 dark:border-slate-700">
                                                    Menu Sistem
                                                </th>
                                                <th class="py-2.5 px-3 font-bold text-center min-w-[140px] border-r border-slate-200 dark:border-slate-700 bg-amber-500/10 dark:bg-amber-950/30 text-amber-800 dark:text-amber-300">
                                                    <div class="flex items-center justify-center gap-1.5 font-extrabold text-xs">
                                                        <i class="fas fa-wrench text-amber-500"></i> Mode Maintenance
                                                    </div>
                                                    <span class="text-[9px] font-normal text-slate-500 block mt-0.5">Kunci modul untuk perbaikan</span>
                                                </th>
                                                @foreach($roles as $role)
                                                    <th class="py-2.5 px-3 font-bold text-center min-w-[120px] border-r border-slate-200 dark:border-slate-700">
                                                        <div class="font-extrabold text-slate-900 dark:text-white text-xs">{{ $role->display_name }}</div>
                                                        @if($role->role !== 'Admin')
                                                            <div class="mt-1 flex items-center justify-center gap-1 text-[10px]">
                                                                <button type="button" onclick="toggleColumnCheckboxes('{{ $role->id }}', true)" class="text-indigo-600 hover:underline font-bold">Semua</button>
                                                                <span class="text-slate-300">•</span>
                                                                <button type="button" onclick="toggleColumnCheckboxes('{{ $role->id }}', false)" class="text-slate-500 hover:underline">Kosongkan</button>
                                                                <span class="text-slate-300">•</span>
                                                                <button type="button" onclick="confirmDeleteRole('{{ $role->id }}', '{{ $role->display_name }}')" class="text-rose-500 hover:text-rose-700 font-bold" title="Hapus Role">
                                                                    Hapus
                                                                </button>
                                                            </div>
                                                        @else
                                                            <span class="text-[10px] text-amber-600 dark:text-amber-400 font-bold block mt-0.5">Super Admin</span>
                                                        @endif
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                            @foreach($menus as $menuKey => $menuInfo)
                                                @php
                                                    $isMaint = !empty($maintenanceStatus[$menuKey]);
                                                @endphp
                                                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors {{ $isMaint ? 'bg-amber-500/5' : '' }}" id="row-menu-{{ $menuKey }}">
                                                    
                                                    <!-- Menu Name & Icon -->
                                                    <td class="py-2.5 px-3.5 sticky left-0 bg-white dark:bg-slate-900 z-10 border-r border-slate-100 dark:border-slate-800 font-semibold text-slate-800 dark:text-slate-200">
                                                        <div class="flex items-center gap-2">
                                                            <i class="{{ $menuInfo['icon'] }} text-slate-400 w-4 text-center text-xs"></i>
                                                            <span class="text-xs font-bold text-slate-800 dark:text-slate-100">{{ $menuInfo['name'] }}</span>
                                                        </div>
                                                    </td>

                                                    <!-- Maintenance Toggle Switch -->
                                                    <td class="py-2.5 px-3 text-center border-r border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/20">
                                                        <button 
                                                            type="button" 
                                                            onclick="toggleMenuMaintenanceAjax('{{ $menuKey }}', '{{ addslashes($menuInfo['name']) }}')" 
                                                            id="btn-maint-{{ $menuKey }}"
                                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black transition-all shadow-sm active:scale-95 {{ $isMaint ? 'bg-amber-500 hover:bg-amber-600 text-white animate-pulse' : 'bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300' }}"
                                                            title="{{ $isMaint ? 'Klik untuk mengembalikan modul ke Normal' : 'Klik untuk mengaktifkan Maintenance pada modul ini' }}"
                                                        >
                                                            <i class="fas {{ $isMaint ? 'fa-wrench text-white' : 'fa-circle-check text-slate-400' }}"></i>
                                                            <span id="label-maint-{{ $menuKey }}">{{ $isMaint ? 'Maintenance' : 'Normal' }}</span>
                                                        </button>
                                                    </td>

                                                    <!-- Checkboxes per Role -->
                                                    @foreach($roles as $role)
                                                        @php
                                                            $perms = $role->permissions ?? [];
                                                            $hasAccess = in_array($menuKey, $perms);
                                                        @endphp
                                                        <td class="py-2 px-3 text-center border-r border-slate-100 dark:border-slate-800">
                                                            @if($role->role === 'Admin')
                                                                <i class="fas fa-check-double text-emerald-500 text-xs" title="Super Admin memiliki akses penuh"></i>
                                                            @else
                                                                <input 
                                                                    type="checkbox" 
                                                                    name="matrix[{{ $role->role }}][]" 
                                                                    value="{{ $menuKey }}" 
                                                                    class="role-checkbox-{{ $role->id }} w-4 h-4 rounded border-slate-300 text-[#2a2185] focus:ring-[#2a2185] cursor-pointer"
                                                                    {{ $hasAccess ? 'checked' : '' }}
                                                                >
                                                            @endif
                                                        </td>
                                                    @endforeach

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Bottom Footer Save -->
                                <div class="px-4 py-3 bg-slate-50/60 dark:bg-slate-800/40 border-t border-slate-200/80 dark:border-slate-800 flex justify-end">
                                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#2a2185] hover:bg-indigo-950 text-white text-xs font-black shadow-sm flex items-center gap-1.5 transition-all active:scale-95">
                                        <i class="fas fa-save text-amber-300"></i> Simpan Matriks Hak Akses
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>

                    <!-- ================= TAB 2: MANAJEMEN ROLE PENGGUNA ================= -->
                    <div id="tab-users" class="role-tab-content hidden space-y-6">
                        
                        <!-- Role Cards Overview -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            @foreach($roles as $r)
                                <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-800 shadow-sm relative">
                                    <div class="flex items-start justify-between gap-2 mb-2">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider {{ $r->role === 'Admin' ? 'bg-amber-100 text-amber-900' : 'bg-indigo-50 text-indigo-800' }}">
                                            {{ $r->role }}
                                        </span>
                                        @if($r->role !== 'Admin')
                                            <button type="button" onclick="confirmDeleteRole('{{ $r->id }}', '{{ $r->display_name }}')" class="p-1 rounded-lg text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/40 hover:text-rose-700 text-xs transition-colors" title="Hapus Role {{ $r->display_name }}">
                                                <i class="fas fa-trash-can"></i>
                                            </button>
                                        @endif
                                    </div>
                                    <h4 class="text-sm font-black text-slate-800 dark:text-white">{{ $r->display_name }}</h4>
                                    <p class="text-[11px] text-slate-400 mt-1 line-clamp-2">{{ $r->description ?? 'Tidak ada deskripsi.' }}</p>
                                    <div class="mt-3 pt-2 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-[11px] font-bold text-slate-500">
                                        <span>Total Izin Menu:</span>
                                        <span class="text-indigo-600 font-extrabold">{{ count($r->permissions ?? []) }} Menu</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- User Assignment Table -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl p-5 sm:p-6 border border-slate-200/80 dark:border-slate-800 shadow-sm">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-100 dark:border-slate-800">
                                <div>
                                    <h3 class="text-base font-black text-slate-800 dark:text-white flex items-center gap-2">
                                        <i class="fas fa-users-gear text-[#2a2185]"></i> Daftar Pengguna & Penetapan Role
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-0.5">Ubah role akun secara instan untuk memberikan atau membatasi hak akses.</p>
                                </div>

                                <!-- Search Form -->
                                <form action="{{ route('hak-akses.index') }}" method="GET" class="w-full sm:w-auto flex items-center gap-2">
                                    <input type="hidden" name="tab" value="users">
                                    <input 
                                        type="text" 
                                        name="search_user" 
                                        value="{{ $searchUser }}" 
                                        placeholder="Cari nama / email / role..." 
                                        class="px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-800 dark:text-white outline-none focus:border-[#2a2185] w-full sm:w-60"
                                    >
                                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#2a2185] text-white text-xs font-bold shrink-0">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </form>
                            </div>

                            <div class="overflow-x-auto custom-scrollbar">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="bg-slate-50 dark:bg-slate-800/90 text-slate-700 dark:text-slate-200 border-b border-slate-200 dark:border-slate-700">
                                            <th class="p-3 font-black">Nama Pengguna</th>
                                            <th class="p-3 font-black">Email Akun</th>
                                            <th class="p-3 font-black">Role Saat Ini</th>
                                            <th class="p-3 font-black text-right">Ubah Role Pengguna</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                        @forelse($users as $u)
                                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                                                <td class="p-3 font-bold text-slate-900 dark:text-white">
                                                    <div class="flex items-center gap-2.5">
                                                        <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold flex items-center justify-center text-xs shrink-0">
                                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                                        </div>
                                                        <div>
                                                            <div>{{ $u->name }}</div>
                                                            @if($u->id === Auth::id())
                                                                <span class="text-[9px] font-bold text-emerald-600 dark:text-emerald-400">(Akun Anda)</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="p-3 text-slate-600 dark:text-slate-300 font-mono text-[11px]">{{ $u->email }}</td>
                                                <td class="p-3">
                                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $u->role === 'Admin' ? 'bg-amber-100 text-amber-900 border border-amber-300' : ($u->role === 'Warga' ? 'bg-slate-100 text-slate-700' : 'bg-indigo-100 text-indigo-900 border border-indigo-200') }}">
                                                        {{ $u->role }}
                                                    </span>
                                                </td>
                                                <td class="p-3 text-right">
                                                    <form action="{{ route('hak-akses.user.update-role', $u->id) }}" method="POST" class="inline-flex items-center gap-2">
                                                        @csrf
                                                        <select name="role" class="px-2.5 py-1.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold text-slate-800 dark:text-white focus:ring-2 focus:ring-[#2a2185]/20">
                                                            @foreach($roles as $rOption)
                                                                <option value="{{ $rOption->role }}" {{ $u->role === $rOption->role ? 'selected' : '' }}>
                                                                    {{ $rOption->display_name }} ({{ $rOption->role }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-black text-white text-xs font-bold transition-all shadow-sm">
                                                            Terapkan
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="p-6 text-center text-slate-400">Tidak ada data pengguna yang ditemukan.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                {{ $users->links() }}
                            </div>
                        </div>

                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- ================= MODAL TAMBAH ROLE BARU ================= -->
    <div id="add-role-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-md">
        <div class="bg-white dark:bg-slate-900 w-full max-w-md rounded-xl p-6 shadow-2xl border border-slate-200 dark:border-slate-800 animate-scale-up">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100 dark:border-slate-800">
                <h3 class="text-base font-black text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-plus-circle text-[#2a2185]"></i> Tambah Role Baru
                </h3>
                <button type="button" onclick="closeAddRoleModal()" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('hak-akses.role.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Nama Role / Jabatan</label>
                    <input 
                        type="text" 
                        name="role_name" 
                        required 
                        placeholder="Contoh: Seksi Kebersihan, Humas RT"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-800 dark:text-white focus:ring-2 focus:ring-[#2a2185]/20 outline-none"
                    >
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Deskripsi Tugas (Opsional)</label>
                    <textarea 
                        name="description" 
                        rows="3" 
                        placeholder="Uraian singkat wewenang role ini..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-800 dark:text-white focus:ring-2 focus:ring-[#2a2185]/20 outline-none"
                    ></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" onclick="closeAddRoleModal()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#2a2185] hover:bg-indigo-950 text-white text-xs font-black shadow-md">
                        Simpan Role
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Standalone Global Delete Form for Roles (Prevents HTML Form Nesting) -->
    <form id="global-delete-role-form" action="" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <!-- Scripts -->
    <script>
        function switchRoleTab(tabId) {
            document.querySelectorAll('.role-tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-[#2a2185]', 'text-white', 'shadow-sm');
                btn.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
            });

            const activeContent = document.getElementById(tabId);
            const activeBtn = document.getElementById('btn-' + tabId);

            if (activeContent) activeContent.classList.remove('hidden');
            if (activeBtn) {
                activeBtn.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200');
                activeBtn.classList.add('bg-[#2a2185]', 'text-white', 'shadow-sm');
            }
        }

        function toggleColumnCheckboxes(roleId, checkState) {
            document.querySelectorAll('.role-checkbox-' + roleId).forEach(cb => {
                cb.checked = checkState;
            });
        }

        /**
         * AJAX Toggle Maintenance Mode untuk Menu Sistem
         */
        function toggleMenuMaintenanceAjax(menuKey, menuName) {
            const btn = document.getElementById('btn-maint-' + menuKey);
            const label = document.getElementById('label-maint-' + menuKey);
            const row = document.getElementById('row-menu-' + menuKey);

            btn.disabled = true;
            btn.classList.add('opacity-50');

            fetch("{{ route('hak-akses.toggle-maintenance') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ menu_key: menuKey })
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.classList.remove('opacity-50');

                if (data.success) {
                    if (data.is_maint) {
                        btn.className = "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black transition-all shadow-sm active:scale-95 bg-amber-500 hover:bg-amber-600 text-white animate-pulse";
                        btn.innerHTML = `<i class="fas fa-wrench text-white"></i><span id="label-maint-${menuKey}">Maintenance</span>`;
                        if (row) row.classList.add('bg-amber-500/5');
                        
                        Swal.fire({
                            icon: 'warning',
                            title: 'Mode Maintenance Aktif!',
                            text: data.message,
                            timer: 3000,
                            showConfirmButton: false,
                            timerProgressBar: true,
                            customClass: {
                                popup: 'rounded-xl shadow-2xl border border-amber-200 dark:border-amber-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-white',
                                title: 'text-sm font-black text-amber-600 dark:text-amber-400',
                                htmlContainer: 'text-xs text-slate-600 dark:text-slate-300'
                            }
                        });
                    } else {
                        btn.className = "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black transition-all shadow-sm active:scale-95 bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300";
                        btn.innerHTML = `<i class="fas fa-circle-check text-slate-400"></i><span id="label-maint-${menuKey}">Normal</span>`;
                        if (row) row.classList.remove('bg-amber-500/5');

                        Swal.fire({
                            icon: 'success',
                            title: 'Status Normal!',
                            text: data.message,
                            timer: 2500,
                            showConfirmButton: false,
                            timerProgressBar: true,
                            customClass: {
                                popup: 'rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-white',
                                title: 'text-sm font-black text-slate-900 dark:text-white',
                                htmlContainer: 'text-xs text-slate-600 dark:text-slate-300'
                            }
                        });
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: data.message || 'Terjadi kesalahan saat mengubah status maintenance.',
                    });
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.classList.remove('opacity-50');
                Swal.fire({
                    icon: 'error',
                    title: 'Koneksi Terganggu',
                    text: 'Gagal menghubungi server untuk memperbarui status maintenance.',
                });
            });
        }

        function openAddRoleModal() {
            document.getElementById('add-role-modal').classList.remove('hidden');
        }

        function closeAddRoleModal() {
            document.getElementById('add-role-modal').classList.add('hidden');
        }

        /**
         * SweetAlert2 Konfirmasi Hapus Role via Standalone Global Form
         */
        function confirmDeleteRole(roleId, roleDisplayName) {
            Swal.fire({
                title: 'Hapus Role Ini?',
                html: `Apakah Anda yakin ingin menghapus role <b>"${roleDisplayName}"</b>?<br><div class="mt-2 text-xs text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/50 p-2.5 rounded-xl border border-amber-200/60 dark:border-amber-800 text-left"><i class="fas fa-info-circle mr-1 text-amber-500"></i> Pengguna yang memiliki role ini akan otomatis dialihkan ke role <b>Warga</b>.</div>`,
                icon: 'warning',
                iconColor: '#f43f5e',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash-can mr-1.5"></i> Ya, Hapus Role',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
                backdrop: `rgba(15, 23, 42, 0.65)`,
                customClass: {
                    popup: 'rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-white',
                    title: 'text-lg font-black text-slate-900 dark:text-white',
                    htmlContainer: 'text-xs text-slate-600 dark:text-slate-300',
                    confirmButton: 'rounded-xl px-4 py-2.5 font-black text-xs shadow-md',
                    cancelButton: 'rounded-xl px-4 py-2.5 font-bold text-xs'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Menghapus Role...',
                        text: 'Memperbarui wewenang dan mengalihkan pengguna terkait.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    const form = document.getElementById('global-delete-role-form');
                    form.action = "{{ url('/hak-akses/role') }}/" + roleId;
                    form.submit();
                }
            });
        }

        function handleMatrixSubmit(form) {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin text-amber-300 text-xs"></i> Menyimpan Matriks...';
                btn.classList.add('opacity-80', 'cursor-not-allowed');
            }
        }

        // Auto switch to users tab if search parameter exists
        @if(request('tab') === 'users' || $searchUser)
            switchRoleTab('tab-users');
        @endif

        // SweetAlert2 Flash Notifications (Premium Visuals)
        @if(session('success'))
            // Efek Confetti Perayaan
            if (typeof confetti === 'function') {
                confetti({
                    particleCount: 50,
                    spread: 60,
                    origin: { y: 0.7 },
                    colors: ['#2a2185', '#10b981', '#f59e0b', '#6366f1']
                });
            }

            Swal.fire({
                html: `
                    <div class="text-center pt-2 pb-1">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-400 text-white flex items-center justify-center text-3xl mx-auto mb-3.5 shadow-lg shadow-emerald-500/30 ring-4 ring-emerald-100 dark:ring-emerald-950/60 animate-bounce">
                            <i class="fas fa-shield-check"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-black text-slate-900 dark:text-white tracking-tight">
                            Matriks Hak Akses Berhasil Diperbarui!
                        </h3>
                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-1.5 leading-relaxed">
                            {{ session('success') }}
                        </p>
                        
                        <div class="mt-4 grid grid-cols-3 gap-2 text-left">
                            <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/60">
                                <div class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Wewenang</div>
                                <div class="text-xs font-black text-emerald-600 dark:text-emerald-400 mt-0.5 flex items-center gap-1">
                                    <i class="fas fa-check-circle text-[10px]"></i> Tersinkron
                                </div>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/60">
                                <div class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Cache Sesi</div>
                                <div class="text-xs font-black text-indigo-600 dark:text-indigo-400 mt-0.5 flex items-center gap-1">
                                    <i class="fas fa-rotate text-[10px]"></i> Direset
                                </div>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/60">
                                <div class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Cakupan</div>
                                <div class="text-xs font-black text-amber-600 dark:text-amber-400 mt-0.5 flex items-center gap-1">
                                    <i class="fas fa-users text-[10px]"></i> Seluruh RT
                                </div>
                            </div>
                        </div>
                    </div>
                `,
                timer: 4000,
                timerProgressBar: true,
                showConfirmButton: true,
                confirmButtonText: '<i class="fas fa-check mr-1.5"></i> Mantap, Mengerti',
                confirmButtonColor: '#2a2185',
                backdrop: `rgba(15, 23, 42, 0.45)`,
                customClass: {
                    popup: 'rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6',
                    confirmButton: 'rounded-xl px-5 py-2.5 text-xs font-black shadow-md'
                }
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Perhatian!',
                html: {!! json_encode(session('error')) !!},
                confirmButtonColor: '#2a2185',
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-white',
                    confirmButton: 'rounded-xl px-4 py-2 text-xs font-black'
                }
            });
        @endif
    </script>
</body>
</html>
