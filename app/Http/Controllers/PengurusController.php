<?php

namespace App\Http\Controllers;

use App\Models\Pengurus;
use App\Models\Warga;
use App\Models\RolePermission;
use App\Models\User;
use App\Models\MasterRt;
use App\Models\MasterBlok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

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
        $showRiwayat = $request->query('tab') === 'riwayat';

        // Hanya pengurus AKTIF yang tampil di struktur eksekutif
        $penguruses = Pengurus::with('warga.kartuKeluarga')
            ->where('status', Pengurus::STATUS_AKTIF)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('position', 'like', "%{$search}%")
                        ->orWhereHas('warga', function ($w) use ($search) {
                            $w->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->get();

        // Arsip mantan pengurus (OFF / Demisioner) dari semua RT
        $riwayatPenguruses = Pengurus::with('warga')
            ->where('status', '!=', Pengurus::STATUS_AKTIF)
            ->orderByDesc('exit_date')
            ->orderByDesc('id')
            ->get();

        $roles = RolePermission::whereNotIn('role', ['Warga', 'Admin', 'Super Admin', 'Super Administrator'])->orderBy('id')->get();
        $totalPengurus = $penguruses->count();
        $totalRiwayat = $riwayatPenguruses->count();

        // Counter per jabatan hanya menghitung pengurus AKTIF.
        // Jabatan inti dibandingkan lewat kunci normalisasi agar "Wakil Ketua" tidak ikut terhitung Ketua.
        $countByPosition = [];
        foreach ($roles as $r) {
            $key = strtolower($r->role);
            $countByPosition[$key] = $penguruses->filter(
                fn ($p) => Pengurus::positionMatches($p->position, $r->role)
            )->count();
        }

        return view('pengurus.index', compact(
            'penguruses',
            'riwayatPenguruses',
            'totalPengurus',
            'totalRiwayat',
            'countByPosition',
            'roles',
            'showRiwayat'
        ));
    }

    /**
     * Tampilkan Bagan Pohon Struktur Organisasi Kepengurusan RT (Visual Tree & Hierarchy)
     */
    public function bagan(Request $request)
    {
        $selectedRt = $request->query('rt', 'RT 02');

        $query = Pengurus::with(['warga.kartuKeluarga'])->orderBy('id', 'asc');

        // Filter wilayah RT harus tahan dua format penyimpanan ("02" vs "RT 02")
        if ($selectedRt && $selectedRt !== 'all') {
            $query->forRt($selectedRt);
        }

        $allPenguruses = $query->get();

        // Pisahkan yang Aktif dan Demisioner
        $activeList = $allPenguruses->where('status', Pengurus::STATUS_AKTIF)->values();
        $demisionerList = $allPenguruses->where('status', Pengurus::STATUS_OFF)->values();

        // Klasifikasi hierarki kepengurusan untuk bagan pohon.
        // Jabatan inti memakai corePositionKey agar "Wakil Ketua" tidak masuk kotak Ketua RT.
        $penasihat = $activeList->filter(function ($p) {
            $pos = strtolower($p->position ?? '');
            return str_contains($pos, 'penasihat') || str_contains($pos, 'pembina') || str_contains($pos, 'rw');
        })->values();

        $ketua = $activeList->filter(fn ($p) => Pengurus::corePositionKey($p->position) === 'ketua rt')->values();

        $wakil = $activeList->filter(function ($p) {
            $pos = strtolower($p->position ?? '');
            return str_contains($pos, 'wakil');
        })->values();

        $sekretaris = $activeList->filter(fn ($p) => Pengurus::corePositionKey($p->position) === 'sekretaris')->values();

        $bendahara = $activeList->filter(fn ($p) => Pengurus::corePositionKey($p->position) === 'bendahara')->values();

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
        // Warga yang sudah menjadi pengurus AKTIF tidak boleh dipilih lagi
        $activeWargaIds = Pengurus::where('status', Pengurus::STATUS_AKTIF)->pluck('warga_id')->filter()->unique();
        $wargas = Warga::with('kartuKeluarga')
            ->whereNotIn('id', $activeWargaIds)
            ->orderBy('name')
            ->get();

        // Ambil daftar jabatan kepengurusan RT (Kecualikan role Warga dan Super Admin)
        $roles = RolePermission::whereNotIn('role', ['Warga', 'Admin', 'Super Admin', 'Super Administrator'])->orderBy('id')->get();

        return view('pengurus.create', [
            'wargas' => $wargas,
            'roles' => $roles,
            'masterRts' => $this->masterRtList(),
            'slotMap' => $this->occupiedSlotMap(),
            'blokRtMap' => $this->blokRtMap(),
        ]);
    }

    /**
     * Simpan pengurus baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'warga_id' => 'required|exists:wargas,id',
            'position' => 'required|string|max:100',
            'rt' => 'required|string|max:50',
            'period_start' => 'required|numeric|digits:4',
            'period_end' => 'required|numeric|digits:4|gte:period_start',
            'sk_number' => 'nullable|string|max:100',
        ]);

        $validator->after(function ($v) use ($request) {
            foreach ($this->validateUniqueSlot($request) as $field => $message) {
                $v->errors()->add($field, $message);
            }
        });

        $validator->validate();

        Pengurus::create([
            'warga_id' => $request->warga_id,
            'position' => $request->position,
            'rt' => $request->rt,
            'period_start' => $request->period_start,
            'period_end' => $request->period_end,
            'sk_number' => $request->sk_number,
            'status' => Pengurus::STATUS_AKTIF,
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

        return view('pengurus.edit', [
            'pengurus' => $pengurus,
            'roles' => $roles,
            'masterRts' => $this->masterRtList(),
            // Slot milik record ini sendiri tidak dihitung sebagai terisi
            'slotMap' => $this->occupiedSlotMap($pengurus->id),
            'blokRtMap' => $this->blokRtMap(),
        ]);
    }

    /**
     * Update pengurus
     */
    public function update(Request $request, $id)
    {
        $pengurus = Pengurus::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'position' => 'required|string|max:100',
            'rt' => 'required|string|max:50',
            'period_start' => 'required|numeric|digits:4',
            'period_end' => 'required|numeric|digits:4|gte:period_start',
            'sk_number' => 'nullable|string|max:100',
            'status' => 'required|in:Aktif,Demisioner',
            'exit_date' => 'nullable|date',
            'exit_note' => 'nullable|string|max:255',
        ]);

        $validator->after(function ($v) use ($request, $pengurus) {
            foreach ($this->validateUniqueSlot($request, $pengurus) as $field => $message) {
                $v->errors()->add($field, $message);
            }
        });

        $validator->validate();

        $data = [
            'position' => $request->position,
            'rt' => $request->rt,
            'period_start' => $request->period_start,
            'period_end' => $request->period_end,
            'sk_number' => $request->sk_number,
            'status' => $request->status,
        ];

        if ($request->status === Pengurus::STATUS_OFF) {
            // OFF / Demisioner: slot jabatan otomatis terbuka karena hanya status AKTIF yang dihitung
            $data['exit_date'] = $request->filled('exit_date')
                ? $request->exit_date
                : ($pengurus->exit_date ?? now()->toDateString());
            $data['exit_note'] = $request->exit_note;
        } else {
            $data['exit_date'] = null;
            $data['exit_note'] = null;
        }

        $pengurus->update($data);

        // Sinkronisasi status role akun pengguna.
        // Saat OFF, role tidak dipaksa "Warga" karena warga tersebut bisa masih
        // memegang jabatan aktif lain (record berbeda) di unit RT yang sama/lain.
        if ($request->status === Pengurus::STATUS_OFF) {
            $this->syncUserRole($pengurus->warga_id);
        } else {
            $this->syncUserRole($pengurus->warga_id, $request->position);
        }

        $pesan = $request->status === Pengurus::STATUS_OFF
            ? 'Pengurus diubah menjadi OFF / DEMISIONER. Slot jabatan & wilayah RT sudah dibuka kembali.'
            : 'Data pengurus RT berhasil diperbarui.';

        return redirect()->route('pengurus.index')->with('success', $pesan);
    }

    /**
     * Aktifkan kembali pengurus yang sudah OFF / Demisioner (dari tab Riwayat).
     *
     * Slot jabatan inti & warga harus masih bebas, karena arsip tidak menahan slot.
     */
    public function restore($id)
    {
        $pengurus = Pengurus::with('warga')->findOrFail($id);

        if ($pengurus->isAktif()) {
            return redirect()->route('pengurus.index')
                ->with('success', 'Pengurus tersebut sudah berstatus AKTIF.');
        }

        $occupant = $this->findActiveSlotOccupant($pengurus->position, $pengurus->rt, $pengurus->id);
        if ($occupant) {
            $label = Pengurus::corePositionLabel(Pengurus::corePositionKey($pengurus->position)) ?? $pengurus->position;
            $nama = $occupant->warga?->name ?? 'pengurus lain';

            return redirect()->route('pengurus.index', ['tab' => 'riwayat'])
                ->with('error', "Gagal mengaktifkan kembali: jabatan {$label} untuk {$pengurus->rt_label} sudah diisi oleh {$nama} (AKTIF).");
        }

        $duplicateWarga = $this->findActiveWargaPengurus($pengurus->warga_id, $pengurus->id);
        if ($duplicateWarga) {
            $nama = $duplicateWarga->warga?->name ?? 'Warga ini';

            return redirect()->route('pengurus.index', ['tab' => 'riwayat'])
                ->with('error', "Gagal mengaktifkan kembali: {$nama} sudah memegang jabatan aktif lain ({$duplicateWarga->position}).");
        }

        $pengurus->update([
            'status' => Pengurus::STATUS_AKTIF,
            'exit_date' => null,
            'exit_note' => null,
        ]);

        $this->syncUserRole($pengurus->warga_id, $pengurus->position);

        return redirect()->route('pengurus.index')
            ->with('success', 'Pengurus berhasil diaktifkan kembali dan menempati slot jabatannya.');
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
     * Daftar Master RT (dari menu Pengaturan) beserta blok rumahnya.
     */
    protected function masterRtList()
    {
        try {
            if (Schema::hasTable('master_rts')) {
                return MasterRt::with('bloks')->orderBy('id', 'asc')->get();
            }
        } catch (\Throwable $e) {
        }

        return collect();
    }

    /**
     * Mapping blok rumah => nama RT (dari Master Blok di menu Pengaturan).
     */
    protected function blokRtMap(): array
    {
        try {
            if (Schema::hasTable('master_bloks')) {
                return MasterBlok::with('masterRt')->get()->reduce(function (array $map, $blok) {
                    $namaRt = $blok->masterRt?->nama_rt;
                    if ($namaRt) {
                        $map[trim((string) $blok->nama_blok)] = $namaRt;
                    }
                    return $map;
                }, []);
            }
        } catch (\Throwable $e) {
        }

        return [];
    }

    /**
     * Peta slot terisi: "jabatan_inti|RT" => nama pengurus AKTIF.
     * Hanya jabatan inti (Ketua/Sekretaris/Bendahara) yang dikunci 1 orang per RT.
     */
    protected function occupiedSlotMap(?int $ignoreId = null): array
    {
        return Pengurus::with('warga')
            ->where('status', Pengurus::STATUS_AKTIF)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->get()
            ->reduce(function (array $map, Pengurus $p) {
                $core = Pengurus::corePositionKey($p->position);
                if ($core && $p->rt) {
                    $map[$core . '|' . Pengurus::rtKey($p->rt)] = $p->warga?->name ?? 'Pengurus Lain';
                }
                return $map;
            }, []);
    }

    /**
     * Validasi backend anti-jabatan ganda & anti-warga ganda (hanya untuk status AKTIF).
     *
     * @return array<string, string> field => pesan error
     */
    protected function validateUniqueSlot(Request $request, ?Pengurus $ignore = null): array
    {
        $errors = [];

        // Pengurus OFF / Demisioner tidak menempati slot, jadi bebas validasi
        if ($request->input('status', Pengurus::STATUS_AKTIF) !== Pengurus::STATUS_AKTIF) {
            return $errors;
        }

        $rt = $request->input('rt');

        $duplicate = $this->findActiveSlotOccupant($request->input('position'), $rt, $ignore?->id);
        if ($duplicate) {
            $label = Pengurus::corePositionLabel(Pengurus::corePositionKey($request->input('position')));
            $nama = $duplicate->warga?->name ?? 'pengurus lain';
            $errors['position'] = "Jabatan {$label} untuk {$rt} sudah diisi oleh {$nama} (AKTIF). Ubah pengurus tersebut ke OFF / DEMISIONER terlebih dahulu.";
        }

        $wargaId = $request->input('warga_id') ?: $ignore?->warga_id;
        $duplicateWarga = $this->findActiveWargaPengurus($wargaId ? (int) $wargaId : null, $ignore?->id);

        if ($duplicateWarga) {
            $nama = $duplicateWarga->warga?->name ?? 'Warga ini';
            $errors['warga_id'] = "{$nama} sudah terdaftar sebagai pengurus AKTIF ({$duplicateWarga->position} - {$duplicateWarga->rt}). Satu warga hanya boleh memegang satu jabatan aktif.";
        }

        return $errors;
    }

    /**
     * Cari pengurus AKTIF yang menempati jabatan inti pada wilayah RT tertentu.
     */
    protected function findActiveSlotOccupant(?string $position, ?string $rt, ?int $ignoreId = null): ?Pengurus
    {
        $core = Pengurus::corePositionKey($position);
        if ($core === null || trim((string) $rt) === '') {
            return null;
        }

        return Pengurus::with('warga')
            ->where('status', Pengurus::STATUS_AKTIF)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->get()
            ->first(fn ($p) => Pengurus::corePositionKey($p->position) === $core
                && Pengurus::rtKey($p->rt) === Pengurus::rtKey($rt));
    }

    /**
     * Cari jabatan AKTIF lain yang dipegang seorang warga (satu warga satu jabatan).
     */
    protected function findActiveWargaPengurus(?int $wargaId, ?int $ignoreId = null): ?Pengurus
    {
        if (!$wargaId) {
            return null;
        }

        return Pengurus::with('warga')
            ->where('status', Pengurus::STATUS_AKTIF)
            ->where('warga_id', $wargaId)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->first();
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
