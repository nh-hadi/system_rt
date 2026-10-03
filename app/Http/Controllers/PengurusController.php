<?php

namespace App\Http\Controllers;

use App\Models\Pengurus;
use App\Models\Warga;
use App\Models\RolePermission;
use App\Models\User;
use App\Models\MasterRt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class PengurusController extends Controller
{
    /**
     * Tampilkan struktur eksekutif pengurus RT
     */
    public function index(Request $request)
    {
        // Otomatis bersihkan dan sesuaikan akun mantan pengurus yang sudah tidak aktif/dihapus menjadi Warga
        $this->cleanupOrphanPengurusRoles();

        $search = $request->query('search');

        $penguruses = Pengurus::with('warga.kartuKeluarga')
            ->when($search, function ($query, $search) {
                $query->where('position', 'like', "%{$search}%")
                    ->orWhereHas('warga', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->get();

        $roles = RolePermission::whereNotIn('role', ['Warga', 'Admin', 'Super Admin', 'Super Administrator'])->orderBy('id')->get();
        $totalPengurus = $penguruses->count();

        return view('pengurus.index', compact('penguruses', 'totalPengurus', 'roles'));
    }

    /**
     * Tampilkan Bagan Pohon Struktur Organisasi Kepengurusan RT (Visual Tree & Hierarchy)
     */
    public function bagan(Request $request)
    {
        $selectedRt = $request->query('rt', 'RT 02');

        $query = Pengurus::with(['warga.kartuKeluarga'])->orderBy('id', 'asc');

        if ($selectedRt && $selectedRt !== 'all') {
            $query->where('rt', $selectedRt);
        }

        $allPenguruses = $query->get();

        // Pisahkan yang Aktif dan Demisioner
        $activeList = $allPenguruses->where('status', 'Aktif')->values();
        $demisionerList = $allPenguruses->where('status', 'Demisioner')->values();

        // Klasifikasi hierarki kepengurusan untuk bagan pohon
        $penasihat = $activeList->filter(function ($p) {
            $pos = strtolower($p->position ?? '');
            return str_contains($pos, 'penasihat') || str_contains($pos, 'pembina') || str_contains($pos, 'rw');
        })->values();

        $ketua = $activeList->filter(function ($p) {
            $pos = strtolower($p->position ?? '');
            return (str_contains($pos, 'ketua') && !str_contains($pos, 'wakil') && !str_contains($pos, 'rw')) || $pos === 'ketua rt';
        })->values();

        $wakil = $activeList->filter(function ($p) {
            $pos = strtolower($p->position ?? '');
            return str_contains($pos, 'wakil');
        })->values();

        $sekretaris = $activeList->filter(function ($p) {
            $pos = strtolower($p->position ?? '');
            return str_contains($pos, 'sekretaris');
        })->values();

        $bendahara = $activeList->filter(function ($p) {
            $pos = strtolower($p->position ?? '');
            return str_contains($pos, 'bendahara');
        })->values();

        // Seksi-seksi / Koordinator Divisi (semua yang belum masuk kategori inti)
        $seksi = $activeList->reject(function ($p) use ($penasihat, $ketua, $wakil, $sekretaris, $bendahara) {
            $ids = $penasihat->pluck('id')
                ->merge($ketua->pluck('id'))
                ->merge($wakil->pluck('id'))
                ->merge($sekretaris->pluck('id'))
                ->merge($bendahara->pluck('id'))
                ->all();
            return in_array($p->id, $ids);
        })->values();

        // Ambil daftar Master RT untuk filter
        $masterRts = collect();
        try {
            if (Schema::hasTable('master_rts')) {
                $masterRts = MasterRt::orderBy('id', 'asc')->get();
            }
        } catch (\Throwable $e) {}

        return view('pengurus.bagan', compact(
            'allPenguruses',
            'activeList',
            'demisionerList',
            'penasihat',
            'ketua',
            'wakil',
            'sekretaris',
            'bendahara',
            'seksi',
            'masterRts',
            'selectedRt'
        ));
    }

    /**
     * Form tambah pengurus baru
     */
    public function create()
    {
        // Ambil warga yang terdaftar
        $wargas = Warga::with('kartuKeluarga')->orderBy('name')->get();
        // Ambil daftar jabatan kepengurusan RT (Kecualikan role Warga dan Super Admin)
        $roles = RolePermission::whereNotIn('role', ['Warga', 'Admin', 'Super Admin', 'Super Administrator'])->orderBy('id')->get();
        
        // Ambil daftar Master RT dari pengaturan
        $masterRts = collect();
        try {
            if (Schema::hasTable('master_rts')) {
                $masterRts = MasterRt::orderBy('id', 'asc')->get();
            }
        } catch (\Throwable $e) {}

        return view('pengurus.create', compact('wargas', 'roles', 'masterRts'));
    }

    /**
     * Simpan pengurus baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'warga_id' => 'required|exists:wargas,id',
            'position' => 'required|string|max:100',
            'rt' => 'nullable|string|max:50',
            'period_start' => 'required|numeric|digits:4',
            'period_end' => 'required|numeric|digits:4',
            'sk_number' => 'nullable|string|max:100',
        ]);

        $pengurus = Pengurus::create([
            'warga_id' => $request->warga_id,
            'position' => $request->position,
            'rt' => $request->rt ?? 'RT 02',
            'period_start' => $request->period_start,
            'period_end' => $request->period_end,
            'sk_number' => $request->sk_number,
            'status' => 'Aktif',
        ]);

        // Sinkronisasi otomatis ke akun login pengguna
        $this->syncUserRole($request->warga_id, $request->position);

        return redirect()->route('pengurus.index')->with('success', 'Pengurus RT baru berhasil ditambahkan.');
    }

    /**
     * Form edit pengurus
     */
    public function edit($id)
    {
        $pengurus = Pengurus::with('warga.kartuKeluarga')->findOrFail($id);
        // Ambil daftar jabatan kepengurusan RT (Kecualikan role Warga dan Super Admin)
        $roles = RolePermission::whereNotIn('role', ['Warga', 'Admin', 'Super Admin', 'Super Administrator'])->orderBy('id')->get();
        
        // Ambil daftar Master RT dari pengaturan
        $masterRts = collect();
        try {
            if (Schema::hasTable('master_rts')) {
                $masterRts = MasterRt::orderBy('id', 'asc')->get();
            }
        } catch (\Throwable $e) {}

        return view('pengurus.edit', compact('pengurus', 'roles', 'masterRts'));
    }

    /**
     * Update pengurus
     */
    public function update(Request $request, $id)
    {
        $pengurus = Pengurus::findOrFail($id);

        $request->validate([
            'position' => 'required|string|max:100',
            'rt' => 'nullable|string|max:50',
            'period_start' => 'required|numeric|digits:4',
            'period_end' => 'required|numeric|digits:4',
            'sk_number' => 'nullable|string|max:100',
            'status' => 'required|in:Aktif,Demisioner',
        ]);

        $pengurus->update([
            'position' => $request->position,
            'rt' => $request->rt ?? $pengurus->rt ?? 'RT 02',
            'period_start' => $request->period_start,
            'period_end' => $request->period_end,
            'sk_number' => $request->sk_number,
            'status' => $request->status,
        ]);

        // Sinkronisasi status role akun pengguna
        if ($request->status === 'Demisioner') {
            $this->syncUserRole($pengurus->warga_id, 'Warga');
        } else {
            $this->syncUserRole($pengurus->warga_id, $request->position);
        }

        return redirect()->route('pengurus.index')->with('success', 'Data pengurus RT berhasil diperbarui.');
    }

    /**
     * Hapus pengurus
     */
    public function destroy($id)
    {
        $pengurus = Pengurus::findOrFail($id);
        $wargaId = $pengurus->warga_id;

        $pengurus->delete();

        // Kembalikan role user menjadi Warga (atau jabatan aktif lainnya jika masih ada)
        $this->syncUserRole($wargaId);

        return redirect()->route('pengurus.index')->with('success', 'Pengurus RT berhasil dihapus dan akun pengguna telah dikembalikan menjadi role Warga.');
    }

    /**
     * Sinkronisasi manual seluruh role akun pengurus RT
     */
    public function syncAllRoles()
    {
        $updatedCount = $this->cleanupOrphanPengurusRoles();

        return redirect()->route('pengurus.index')
            ->with('success', "Sinkronisasi berhasil! {$updatedCount} akun mantan pengurus telah disesuaikan kembali menjadi Warga biasa.");
    }

    /**
     * Sinkronisasi otomatis role akun pengguna (users table) dengan status kepengurusan warga
     */
    protected function syncUserRole(int $wargaId, ?string $explicitRole = null): void
    {
        try {
            $warga = Warga::find($wargaId);
            if (!$warga) {
                return;
            }

            // Cari semua akun pengguna yang terhubung ke warga ini (via warga_id atau NIK)
            $users = User::where('warga_id', $wargaId);
            if (!empty($warga->nik)) {
                $users = $users->orWhere('nik', $warga->nik);
            }
            $userList = $users->get();

            // Cek apakah masih memiliki jabatan pengurus lain yang Aktif
            $activePengurus = Pengurus::where('warga_id', $wargaId)
                ->where('status', 'Aktif')
                ->latest()
                ->first();

            $targetRole = $explicitRole ?? ($activePengurus ? $activePengurus->position : 'Warga');

            foreach ($userList as $user) {
                // Pastikan warga_id terhubung
                if (!$user->warga_id) {
                    $user->warga_id = $wargaId;
                }

                // Jangan ubah akun Super Admin / Admin
                if (!$user->isAdmin()) {
                    $user->role = $targetRole;
                    $user->save();
                }
            }
        } catch (\Throwable $e) {
            // Ignore error
        }
    }

    /**
     * Otomatis sesuaikan akun orphan (user dengan role pengurus yang sudah tidak aktif/dihapus di tabel penguruses)
     */
    protected function cleanupOrphanPengurusRoles(): int
    {
        $updatedCount = 0;
        try {
            $activeWargaIds = Pengurus::where('status', 'Aktif')->pluck('warga_id')->filter()->unique()->toArray();
            $candidates = User::whereNotIn('role', ['Admin', 'Super Admin', 'Super Administrator', 'Warga'])->get();

            foreach ($candidates as $user) {
                $isActive = false;

                if ($user->warga_id && in_array($user->warga_id, $activeWargaIds)) {
                    $isActive = true;
                } elseif (!empty($user->nik)) {
                    $warga = Warga::where('nik', $user->nik)->first();
                    if ($warga && in_array($warga->id, $activeWargaIds)) {
                        $user->warga_id = $warga->id;
                        $isActive = true;
                    }
                }

                if (!$isActive) {
                    $user->role = 'Warga';
                    $user->save();
                    $updatedCount++;
                }
            }
        } catch (\Throwable $e) {}

        return $updatedCount;
    }
}
