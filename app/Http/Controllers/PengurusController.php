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
        $this->ensureRtColumnExists();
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
        $this->ensureRtColumnExists();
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

        // Sinkronisasi otomatis ke akun login pengguna jika sudah terdaftar
        try {
            $user = User::where('warga_id', $request->warga_id)->first();
            if ($user && $user->role === 'Warga') {
                $user->role = $request->position;
                $user->save();
            }
        } catch (\Throwable $e) {
            // Ignore error
        }

        return redirect()->route('pengurus.index')->with('success', 'Pengurus RT baru berhasil ditambahkan.');
    }

    /**
     * Form edit pengurus
     */
    public function edit($id)
    {
        $this->ensureRtColumnExists();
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
        $this->ensureRtColumnExists();
        $pengurus = Pengurus::findOrFail($id);

        $request->validate([
            'position' => 'required|string|max:100',
            'rt' => 'nullable|string|max:50',
            'period_start' => 'required|numeric|digits:4',
            'period_end' => 'required|numeric|digits:4',
            'sk_number' => 'nullable|string|max:100',
            'status' => 'required|in:Aktif,Demisioner',
        ]);

        $oldPosition = $pengurus->position;

        $pengurus->update([
            'position' => $request->position,
            'rt' => $request->rt ?? $pengurus->rt ?? 'RT 02',
            'period_start' => $request->period_start,
            'period_end' => $request->period_end,
            'sk_number' => $request->sk_number,
            'status' => $request->status,
        ]);

        // Sinkronisasi status role akun jika status pengurus berubah atau jabatan diperbarui
        try {
            $user = User::where('warga_id', $pengurus->warga_id)->first();
            if ($user) {
                if ($request->status === 'Demisioner' && $user->role === $oldPosition) {
                    $user->role = 'Warga';
                } elseif ($request->status === 'Aktif') {
                    $user->role = $request->position;
                }
                $user->save();
            }
        } catch (\Throwable $e) {
            // Ignore error
        }

        return redirect()->route('pengurus.index')->with('success', 'Data pengurus RT berhasil diperbarui.');
    }

    /**
     * Hapus pengurus
     */
    public function destroy($id)
    {
        $pengurus = Pengurus::findOrFail($id);
        $pengurus->delete();

        return redirect()->route('pengurus.index')->with('success', 'Pengurus RT berhasil dihapus.');
    }
}
