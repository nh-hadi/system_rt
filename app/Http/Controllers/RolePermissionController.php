<?php

namespace App\Http\Controllers;

use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class RolePermissionController extends Controller
{
    /**
     * Pastikan hanya Super Admin yang bisa mengakses controller ini
     */
    protected function checkSuperAdmin(): void
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Akses Terbatas: Hanya Super Administrator yang memiliki wewenang untuk mengatur hak akses menu dan role.');
        }
    }

    /**
     * Tampilkan Matriks Hak Akses & Role Management
     */
    public function index(Request $request)
    {
        $this->checkSuperAdmin();
        $this->ensureDefaultRolesExist();
        RolePermission::clearCache();

        $roles = RolePermission::orderBy('is_system', 'desc')->orderBy('id', 'asc')->get();
        $menus = RolePermission::getSystemMenus();
        $maintenanceStatus = RolePermission::getMaintenanceStatus();
        
        $searchUser = $request->query('search_user');
        $users = User::when($searchUser, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
            })
            ->orderByRaw("FIELD(role, 'Admin', 'Ketua RT', 'Sekretaris', 'Bendahara', 'Pengurus', 'Seksi Keamanan', 'Warga') ASC")
            ->paginate(15);

        return view('pengaturan.hak-akses', compact('roles', 'menus', 'users', 'searchUser', 'maintenanceStatus'));
    }

    /**
     * Simpan / Perbarui Matriks Hak Akses Menu untuk seluruh Role
     */
    public function updateMatrix(Request $request)
    {
        $this->checkSuperAdmin();
        $matrix = $request->input('matrix', []);
        $allRoles = RolePermission::all();

        foreach ($allRoles as $roleRecord) {
            if ($roleRecord->role === 'Admin') {
                // Admin selalu memiliki semua akses
                $roleRecord->permissions = array_keys(RolePermission::getSystemMenus());
            } else {
                $selectedMenus = $matrix[$roleRecord->role] ?? [];
                $roleRecord->permissions = array_values($selectedMenus);
            }
            $roleRecord->save();
        }

        RolePermission::clearCache();

        return redirect()->route('hak-akses.index')
            ->with('success', 'Matriks hak akses menu berhasil diperbarui dan diterapkan ke seluruh pengguna.');
    }

    /**
     * Toggle status maintenance untuk menu tertentu
     */
    public function toggleMaintenance(Request $request)
    {
        $this->checkSuperAdmin();
        $menuKey = $request->input('menu_key');
        $menus = RolePermission::getSystemMenus();

        if (!array_key_exists($menuKey, $menus)) {
            return response()->json(['success' => false, 'message' => 'Menu tidak valid.'], 400);
        }

        $newState = RolePermission::toggleMenuMaintenance($menuKey);
        $menuName = $menus[$menuKey]['name'] ?? $menuKey;

        return response()->json([
            'success'     => true,
            'is_maint'    => $newState,
            'menu_key'    => $menuKey,
            'menu_name'   => $menuName,
            'message'     => $newState 
                ? "Modul '{$menuName}' berhasil dialihkan ke mode Maintenance (Pemeliharaan)." 
                : "Modul '{$menuName}' kini kembali Beroperasi Normal.",
        ]);
    }

    /**
     * Tambah Role Baru Kustom
     */
    public function storeRole(Request $request)
    {
        $this->checkSuperAdmin();
        $request->validate([
            'role_name'   => 'required|string|max:50|unique:role_permissions,role',
            'description' => 'nullable|string|max:255',
        ], [
            'role_name.required' => 'Nama role baru wajib diisi.',
            'role_name.unique'   => 'Nama role ini sudah terdaftar.',
        ]);

        RolePermission::create([
            'role'         => trim($request->role_name),
            'display_name' => trim($request->role_name),
            'description'  => $request->description,
            'permissions'  => ['dashboard', 'pengumuman', 'pesan', 'notifikasi'], // Default permissions
            'is_system'    => false,
        ]);

        return redirect()->route('hak-akses.index')
            ->with('success', "Role '{$request->role_name}' berhasil ditambahkan ke sistem.");
    }

    /**
     * Hapus Role (Bisa hapus semua role kecuali Super Admin)
     */
    public function destroyRole($id)
    {
        $this->checkSuperAdmin();
        $roleRecord = RolePermission::findOrFail($id);

        if ($roleRecord->role === 'Admin') {
            return back()->with('error', 'Role Super Administrator adalah role utama sistem dan tidak dapat dihapus.');
        }

        $roleName = $roleRecord->role;
        $displayName = $roleRecord->display_name ?? $roleName;
        $roleRecord->delete();

        // Alihkan pengguna dengan role ini ke 'Warga' agar tetap memiliki akses dasar
        User::where('role', $roleName)->update(['role' => 'Warga']);

        RolePermission::clearCache();

        return redirect()->route('hak-akses.index')
            ->with('success', "Role '{$displayName}' berhasil dihapus. Pengguna terkait dialihkan ke role 'Warga'.");
    }

    /**
     * Ubah Role Pengguna Langsung dari Panel Super Admin
     */
    public function updateUserRole(Request $request, $id)
    {
        $this->checkSuperAdmin();
        $user = User::findOrFail($id);

        $request->validate([
            'role' => 'required|string|max:50',
        ]);

        // Cegah super admin mencabut akses dirinya sendiri jika hanya 1 admin
        if ($user->id === Auth::id() && $request->role !== 'Admin') {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Super Admin Anda sendiri.');
        }

        $oldRole = $user->role;
        $user->role = $request->role;
        $user->save();

        return redirect()->route('hak-akses.index')
            ->with('success', "Role akun {$user->name} berhasil diubah dari {$oldRole} menjadi {$user->role}.");
    }

    /**
     * Inisialisasi Role Bawaan Sistem HANYA jika tabel masih kosong (pertama kali dibuat)
     */
    protected function ensureDefaultRolesExist(): void
    {
        if (!Schema::hasTable('role_permissions')) {
            return;
        }

        // Pastikan hanya Super Admin yang wajib ada
        RolePermission::firstOrCreate(
            ['role' => 'Admin'],
            [
                'display_name' => 'Super Administrator',
                'description'  => 'Pemilik sistem dengan akses penuh tanpa batas ke semua fitur & hak akses.',
                'permissions'  => array_keys(RolePermission::getSystemMenus()),
                'is_system'    => true,
            ]
        );

        // Inisialisasi role awal HANYA jika tabel baru pertama kali dibuat (belum ada role selain Admin)
        if (RolePermission::count() <= 1) {
            $defaultRoles = [
                [
                    'role'         => 'Ketua RT',
                    'display_name' => 'Ketua RT',
                    'description'  => 'Pimpinan RT dengan kewenangan data warga, surat, iuran, & pengumuman.',
                    'permissions'  => ['dashboard', 'warga', 'pengurus', 'iuran', 'riwayat_kas', 'pengumuman', 'surat', 'pesan', 'notifikasi', 'log_keamanan', 'portal_warga', 'profil'],
                    'is_system'    => false,
                ],
                [
                    'role'         => 'Sekretaris',
                    'display_name' => 'Sekretaris RT',
                    'description'  => 'Bertanggung jawab atas administrasi warga, pengumuman, & persetujuan surat.',
                    'permissions'  => ['dashboard', 'warga', 'pengurus', 'pengumuman', 'surat', 'pesan', 'notifikasi', 'portal_warga', 'profil'],
                    'is_system'    => false,
                ],
                [
                    'role'         => 'Bendahara',
                    'display_name' => 'Bendahara RT',
                    'description'  => 'Bertanggung jawab atas kas, verifikasi iuran warga, & cetak laporan keuangan.',
                    'permissions'  => ['dashboard', 'iuran', 'riwayat_kas', 'pengumuman', 'pesan', 'notifikasi', 'portal_warga', 'profil'],
                    'is_system'    => false,
                ],
                [
                    'role'         => 'Seksi Keamanan',
                    'display_name' => 'Seksi Keamanan / Kamtibmas',
                    'description'  => 'Petugas keamanan lingkungan untuk pantauan warga, log keamanan, & aduan.',
                    'permissions'  => ['dashboard', 'warga', 'pengumuman', 'pesan', 'notifikasi', 'log_keamanan', 'portal_warga', 'profil'],
                    'is_system'    => false,
                ],
                [
                    'role'         => 'Pengurus',
                    'display_name' => 'Pengurus Umum',
                    'description'  => 'Anggota kepengurusan RT umum dengan akses operasional standar.',
                    'permissions'  => ['dashboard', 'warga', 'pengurus', 'iuran', 'riwayat_kas', 'pengumuman', 'surat', 'pesan', 'notifikasi', 'pengaturan', 'portal_warga', 'profil'],
                    'is_system'    => false,
                ],
                [
                    'role'         => 'Warga',
                    'display_name' => 'Warga RT (Layanan Mandiri)',
                    'description'  => 'Anggota warga dengan akses mandiri ke tagihan iuran, surat, dan KTW.',
                    'permissions'  => ['portal_warga', 'pengumuman', 'surat', 'pesan', 'notifikasi', 'profil'],
                    'is_system'    => false,
                ],
            ];

            foreach ($defaultRoles as $data) {
                RolePermission::firstOrCreate(['role' => $data['role']], $data);
            }
        }
    }
}
