<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\MasterRt;
use App\Models\MasterRw;
use App\Models\Tenancy;
use App\Models\Warga;
use App\Services\HouseService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HouseController extends Controller
{
    public function __construct(private readonly HouseService $houses)
    {
    }

    /**
     * Daftar unit rumah dengan ringkasan kartu, filter, dan cakupan RT petugas.
     */
    public function index(Request $request): View
    {
        $officerRt = $this->resolveOfficerRt();
        $search = trim((string) $request->query('search'));
        $status = (string) $request->query('status', 'all');
        $category = (string) $request->query('category', 'all');

        $houses = House::query()
            ->with(['owner', 'tenancies' => fn ($q) => $q->where('status', Tenancy::STATUS_AKTIF)->with('resident')])
            ->forRt($officerRt)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('blok', 'like', "%{$search}%")
                        ->orWhere('no_rumah', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhereHas('owner', fn ($owner) => $owner->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, [House::OCCUPANCY_MILIK_SENDIRI, House::OCCUPANCY_DISEWAKAN], true), function ($query) use ($status) {
                $query->where('occupancy_type', $status);
            })
            ->when($status === 'TERISI' || $status === 'KOSONG', function ($query) use ($status) {
                $query->where('rental_status', $status);
            })
            ->when(in_array($status, ['LAYAK_HUNI', 'RUSAK'], true), function ($query) use ($status) {
                $query->where('condition_status', $status);
            })
            ->when(($rtFilter = trim((string) request('rt', 'all'))) !== 'all' && $rtFilter !== '', function ($query) use ($rtFilter) {
                $query->where('rt', $rtFilter);
            })
            ->when(($blokFilter = trim((string) request('blok', 'all'))) !== 'all' && $blokFilter !== '', function ($query) use ($blokFilter) {
                $query->where('blok', $blokFilter);
            })
            ->ordered()
            ->paginate(20)
            ->withQueryString();

        return view('houses.index', [
            'houses' => $houses,
            'summary' => House::summaryForRt($officerRt),
            'damagedCount' => House::query()
                ->forRt($officerRt)
                ->where('condition_status', 'RUSAK')
                ->count(),
            'officerRt' => $officerRt,
            'search' => $search,
            'status' => $status,
            'rtFilter' => $rtFilter,
            'blokFilter' => $blokFilter,
            'masterRts' => MasterRt::with('bloks')->orderBy('id')->get(),
            'masterRws' => MasterRw::orderBy('id')->get(),
        ]);
    }

    /**
     * Form tambah unit rumah.
     */
    public function create(): View
    {
        $existingHouses = House::select('blok', 'no_rumah')
            ->get()
            ->map(fn ($h) => strtoupper(trim((string) $h->blok)) . '|' . strtoupper(trim((string) $h->no_rumah)))
            ->values()
            ->toArray();

        return view('houses.create', [
            'officerRt' => $this->resolveOfficerRt(),
            'masterRts' => MasterRt::with('bloks.rumahs')->orderBy('id')->get(),
            'masterRws' => MasterRw::orderBy('id')->get(),
            'residents' => $this->residentOptions(),
            'existingHouses' => $existingHouses,
        ]);
    }

    /**
     * Simpan unit rumah baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rt' => 'required|string|max:20',
            'rw' => 'nullable|string|max:20',
            'blok' => 'required|string|max:50',
            'no_rumah' => 'required|string|max:50',
            'occupancy_type' => 'required|in:MILIK_SENDIRI,DISEWAKAN',
            'rental_status' => 'nullable|in:KOSONG,TERISI',
            'condition_status' => 'nullable|in:LAYAK_HUNI,RUSAK',
            'owner_id' => 'nullable|exists:wargas,id',
            'occupied_since' => 'nullable|date',
        ], [
            'rt.required' => 'Wilayah RT wajib dipilih.',
            'blok.required' => 'Blok rumah wajib dipilih.',
            'no_rumah.required' => 'Nomor rumah wajib diisi.',
        ]);

        $username = House::buildUsername($validated['blok'], $validated['no_rumah']);

        if (House::where('username', $username)->exists()) {
            return back()->withInput()->withErrors([
                'no_rumah' => "Unit {$username} sudah terdaftar di Master Rumah.",
            ]);
        }

        $isOwned = $validated['occupancy_type'] === House::OCCUPANCY_MILIK_SENDIRI;

        $house = $this->houses->createHouse([
            'rw' => $validated['rw'] ?? '09',
            'rt' => $validated['rt'],
            'blok' => $validated['blok'],
            'no_rumah' => $validated['no_rumah'],
            'owner_id' => $validated['owner_id'] ?? null,
            'occupancy_type' => $validated['occupancy_type'],
            'rental_status' => $isOwned
                ? House::RENTAL_TERISI
                : ($validated['rental_status'] ?? House::RENTAL_KOSONG),
            'condition_status' => $validated['condition_status'] ?? 'LAYAK_HUNI',
            'is_primary_home' => $isOwned,
            'is_active' => $isOwned,
            'occupied_since' => $validated['occupied_since'] ?? null,
        ]);

        $this->syncPrimaryHome($house);

        return redirect()->route('houses.index')
            ->with('success', "Unit {$house->username} berhasil ditambahkan. Password default: 12345678.");
    }

    /**
     * Generate unit massal untuk satu blok.
     */
    public function generateBlock(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rt' => 'required|string|max:20',
            'rw' => 'nullable|string|max:20',
            'blok' => 'required|string|max:50',
        ]);

        $rtDigits = preg_replace('/\D/', '', $validated['rt']);
        $blokCode = strtoupper(trim(preg_replace('/^Blok\s+/i', '', $validated['blok'])));

        $masterRt = MasterRt::with('bloks.rumahs')->get()->first(function ($r) use ($rtDigits) {
            return preg_replace('/\D/', '', (string) $r->nama_rt) === $rtDigits;
        });

        $masterBlok = $masterRt?->bloks->first(function ($b) use ($blokCode) {
            return strtoupper(trim(preg_replace('/^Blok\s+/i', '', (string) $b->nama_blok))) === $blokCode;
        });

        $rumahs = $masterBlok?->rumahs ?? collect();
        if ($rumahs->isEmpty()) {
            return redirect()->route('houses.index')
                ->with('error', "Belum ada daftar nomor rumah di Master Wilayah untuk Blok {$blokCode}.");
        }

        $created = 0;
        $skipped = 0;

        foreach ($rumahs as $rmh) {
            $username = House::buildUsername($blokCode, $rmh->nomor_rumah);
            if (House::where('username', $username)->exists()) {
                $skipped++;
                continue;
            }

            $this->houses->createHouse([
                'rw' => $validated['rw'] ?? '09',
                'rt' => $validated['rt'],
                'blok' => $blokCode,
                'no_rumah' => $rmh->nomor_rumah,
                'occupancy_type' => House::OCCUPANCY_MILIK_SENDIRI,
                'rental_status' => House::RENTAL_TERISI,
                'is_primary_home' => true,
                'is_active' => true,
            ]);
            $created++;
        }

        $message = "{$created} unit blok {$blokCode} berhasil dibuat.";
        if ($skipped > 0) {
            $message .= " {$skipped} unit dilewati karena sudah terdaftar.";
        }

        return redirect()->route('houses.index')->with('success', $message);
    }

    /**
     * Detail unit: riwayat hunian kronologis + riwayat tagihan.
     * Dipakai sebagai endpoint JSON oleh modal "Detail & Riwayat".
     */
    public function show(House $house): JsonResponse|RedirectResponse
    {
        if (!request()->expectsJson()) {
            return redirect()->route('houses.edit', $house);
        }

        $house->load(['owner', 'tenancies' => fn ($q) => $q->with('resident')->orderBy('start_date')]);

        $duesHistory = $this->houses->duesHistory($house);

        return response()->json([
            'status' => 'success',
            'house' => [
                'id' => $house->id,
                'username' => $house->username,
                'address' => $house->address_label,
                'occupancy' => $house->occupancy_label,
                'category' => $house->residency_category_label,
                'owner' => $house->owner?->name ?? '-',
                'tenant' => $house->activeTenant()?->name ?? '-',
                'password_status' => $house->password_status_label,
                'login_enabled' => $house->is_login_enabled,
            ],
            'tenancies' => $house->tenancies->map(fn (Tenancy $tenancy) => [
                'resident' => $tenancy->resident?->name ?? '-',
                'nik' => $tenancy->resident?->nik ?? '-',
                'period' => $tenancy->period_label,
                'status' => $tenancy->status,
            ])->all(),
            'dues' => collect($duesHistory)->map(fn (array $year) => [
                'year' => $year['year'],
                'total' => $year['total'],
                'unpaid' => $year['unpaid'],
                'rows' => $year['bills']->map(fn ($bill) => [
                    'period' => $bill->period_label,
                    'iuran' => $bill->iuran?->title ?? '-',
                    'payer' => $bill->payer?->name ?? '-',
                    'amount' => (float) $bill->amount,
                    'status' => $bill->status,
                ])->all(),
            ])->all(),
        ]);
    }

    /**
     * Form edit unit rumah.
     */
    public function edit(House $house): View
    {
        return view('houses.edit', [
            'house' => $house->load(['owner', 'tenancies.resident']),
            'residents' => $this->residentOptions(),
        ]);
    }

    /**
     * Perbarui atribut unit (kategori, rumah utama, status sewa).
     */
    public function update(Request $request, House $house): RedirectResponse
    {
        $validated = $request->validate([
            'occupancy_type' => 'required|in:MILIK_SENDIRI,DISEWAKAN',
            'rental_status' => 'nullable|in:TERISI,KOSONG',
            'condition_status' => 'nullable|in:LAYAK_HUNI,RUSAK',
            'owner_id' => 'nullable|exists:wargas,id',
            'is_primary_home' => 'nullable|boolean',
            'is_login_enabled' => 'nullable|boolean',
            'occupied_since' => 'nullable|date',
        ]);

        $house->fill([
            'occupancy_type' => $validated['occupancy_type'],
            'rental_status' => $validated['occupancy_type'] === House::OCCUPANCY_MILIK_SENDIRI
                ? House::RENTAL_TERISI
                : ($validated['rental_status'] ?? $house->rental_status),
            'condition_status' => $validated['condition_status'] ?? ($house->condition_status ?? 'LAYAK_HUNI'),
            'owner_id' => $validated['owner_id'] ?? $house->owner_id,
            'is_primary_home' => $request->boolean('is_primary_home'),
            'is_login_enabled' => $request->boolean('is_login_enabled'),
            'occupied_since' => $validated['occupied_since'] ?? $house->occupied_since?->toDateString(),
        ])->save();

        if ($house->is_primary_home) {
            $this->syncPrimaryHome($house);
        }

        return redirect()->route('houses.index')
            ->with('success', "Unit {$house->username} berhasil diperbarui.");
    }

    /**
     * Reset password unit ke default 12345678 dan tandai belum diganti.
     */
    public function resetPassword(House $house): RedirectResponse
    {
        $house->resetPassword();

        return redirect()->route('houses.index')
            ->with('success', "Password unit {$house->username} berhasil direset ke 12345678.");
    }

    /**
     * Tetapkan penyewa pada unit (wajib tanggal mulai menetap).
     */
    public function assignTenant(Request $request, House $house): RedirectResponse
    {
        $validated = $request->validate([
            'resident_id' => 'required|exists:wargas,id',
            'start_date' => 'required|date',
        ], [
            'resident_id.required' => 'Warga penyewa wajib dipilih.',
            'start_date.required' => 'Tanggal mulai menetap wajib diisi.',
        ]);

        $resident = Warga::findOrFail($validated['resident_id']);

        $this->houses->assignTenant($house, $resident, $validated['start_date']);

        return redirect()->route('houses.index')
            ->with('success', "Penyewa {$resident->name} tercatat pada unit {$house->username} mulai "
                . Carbon::parse($validated['start_date'])->locale('id')->translatedFormat('d F Y')
                . '. Password unit direset ke 12345678.');
    }

    /**
     * Warga Pindah / Akhiri Sewa pada unit ini.
     */
    public function endTenancy(Request $request, House $house): RedirectResponse
    {
        $validated = $request->validate([
            'end_date' => 'nullable|date',
        ]);

        $tenancy = $this->houses->endTenancy($house, $validated['end_date'] ?? null);

        $name = $tenancy?->resident?->name ?? 'Penghuni';

        return redirect()->route('houses.index')
            ->with('success', "Masa huni {$name} pada unit {$house->username} telah diakhiri. "
                . 'Status warga menjadi NON-AKTIF dan login unit dimatikan.');
    }

    /**
     * RT petugas yang sedang login. Null berarti semua pengurus melihat semua RT.
     */
    public function resolveOfficerRt(): ?string
    {
        return null;
    }

    /**
     * Pastikan hanya satu rumah utama per pemilik; rumah utama selalu boleh login.
     */
    private function syncPrimaryHome(House $house): void
    {
        if (!$house->is_primary_home || !$house->owner_id) {
            return;
        }

        DB::transaction(function () use ($house) {
            House::where('owner_id', $house->owner_id)
                ->where('id', '!=', $house->id)
                ->update(['is_primary_home' => false]);

            if (!$house->is_login_enabled) {
                $house->forceFill(['is_login_enabled' => true])->save();
            }
        });
    }

    /**
     * Daftar warga aktif untuk pilihan pemilik/penyewa.
     *
     * @return \Illuminate\Support\Collection<int, Warga>
     */
    private function residentOptions()
    {
        return Warga::query()
            ->where(function ($q) {
                $q->where('status', Warga::STATUS_AKTIF)->orWhereNull('status');
            })
            ->orderBy('name')
            ->get(['id', 'name', 'nik', 'kartu_keluarga_id', 'status']);
    }

    public function toggleActive(House $house): RedirectResponse
    {
        $house->is_active = !($house->is_active ?? true);
        $house->save();

        $status = $house->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('houses.index')
            ->with('success', "Unit {$house->username} berhasil {$status}.");
    }

    public function destroy(House $house): RedirectResponse
    {
        $username = $house->username;
        $house->delete();

        return redirect()->route('houses.index')
            ->with('success', "Unit {$username} berhasil dihapus.");
    }
}
