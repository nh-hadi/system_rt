<?php

namespace App\Http\Controllers;

use App\Models\KartuKeluarga;
use App\Models\Warga;
use App\Models\User;
use App\Models\House;
use App\Models\MasterRt;
use App\Models\MasterRw;
use App\Models\Iuran;
use App\Models\PembayaranIuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Traits\ImageCompressor;
use App\Services\HouseService;
use App\Services\IuranAllocationService;

class WargaController extends Controller
{
    use ImageCompressor;

    public function __construct(private readonly HouseService $houses)
    {
    }

    /**
     * Tampilkan daftar Kartu Keluarga & Warga
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $kartuKeluargas = KartuKeluarga::with(['wargas', 'kepalaKeluarga'])
            ->when($search, function ($query, $search) {
                $query->where('address', 'like', "%{$search}%")
                    ->orWhere('house_number', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        $totalKk = KartuKeluarga::count();
        $totalWarga = Warga::count();
        $totalLaki = Warga::where('gender', 'L')->count();
        $totalPerempuan = Warga::where('gender', 'P')->count();
        $totalRegular = KartuKeluarga::where('status_ekonomi', 'Regular')->orWhereNull('status_ekonomi')->count();
        $totalNonReguler = KartuKeluarga::where('status_ekonomi', 'Non Reguler')->count();

        return view('warga.index', compact('kartuKeluargas', 'totalKk', 'totalWarga', 'totalLaki', 'totalPerempuan', 'totalRegular', 'totalNonReguler'));
    }

    /**
     * Form pendaftaran KK & Kepala Keluarga baru
     */
    public function create()
    {
        $masterRts = MasterRt::with('bloks')->orderBy('id', 'asc')->get();
        $masterRws = MasterRw::orderBy('id', 'asc')->get();
        $houses = $this->availableHouses();
        return view('warga.create', compact('masterRts', 'masterRws', 'houses'));
    }

    /**
     * Unit rumah yang bisa dipilih pada form Data Warga.
     *
     * @return \Illuminate\Support\Collection<int, House>
     */
    private function availableHouses(?int $includeHouseId = null)
    {
        $occupiedHouseIds = KartuKeluarga::whereNotNull('house_id')
            ->when($includeHouseId, fn ($q) => $q->where('house_id', '!=', $includeHouseId))
            ->pluck('house_id');

        return House::query()
            ->with('owner')
            ->where(function ($query) use ($occupiedHouseIds, $includeHouseId) {
                if ($includeHouseId) {
                    $query->orWhere('id', $includeHouseId);
                }

                $query->orWhere(function ($q) {
                    $q->where('occupancy_type', House::OCCUPANCY_DISEWAKAN)
                        ->where('rental_status', House::RENTAL_KOSONG);
                })->orWhere(function ($q) use ($occupiedHouseIds) {
                    $q->where('occupancy_type', '!=', House::OCCUPANCY_DISEWAKAN)
                        ->whereNotIn('id', $occupiedHouseIds);
                });
            })
            ->ordered()
            ->get();
    }

    /**
     * Simpan KK & Kepala Keluarga baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kk' => 'nullable',
            'residence_status' => 'required|in:Tetap,Kontrak',
            'billing_start_date' => 'nullable|date',
            'status_ekonomi' => 'nullable|in:Regular,Non Reguler',
            'rt' => 'nullable|string|max:20',
            'rw' => 'nullable|string|max:20',
            'blok' => 'nullable|string|max:50',
            'nomor_rumah' => 'nullable|string|max:50',
            'rt_rw' => 'nullable|string|max:50',
            'house_number' => 'nullable|string|max:50',
            'house_id' => 'required|exists:houses,id',
            'is_primary_home' => 'nullable|boolean',
            'residency_category' => 'nullable|in:REGULER,NON_REGULER',
            'occupancy_role' => 'nullable|in:PEMILIK,PENYEWA',
            'start_date' => 'nullable|required_if:occupancy_role,PENYEWA|date',
            'name' => 'required|string|max:255',
            'nik' => 'required|numeric|digits:16',
            'gender' => 'required|in:L,P',
            'birthdate' => 'nullable|date',
            'religion' => 'nullable|string',
            'job' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email|max:255|unique:users,email',
            'password' => 'nullable|string|min:8',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'email.required' => 'Alamat email warga wajib diisi untuk akun login portal warga.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain. Silakan gunakan email berbeda.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'house_id.required' => 'Rumah wajib dipilih dari Master Rumah.',
            'house_id.exists' => 'Rumah yang dipilih tidak ditemukan pada Master Rumah.',
            'start_date.required_if' => 'Tanggal mulai menetap wajib diisi untuk penyewa.',
        ]);

        $house = House::findOrFail($request->input('house_id'));
        $this->assertHouseAssignable($house, $request);

        // Alamat kini bersumber dari Master Rumah, bukan input bebas.
        $rtVal = $house->rt;
        $rwVal = $house->rw ?: '09';
        $blokVal = $house->blok;
        $noRumahVal = $house->no_rumah;

        // 1. Buat Record Keluarga berbasis NIK
        $kk = KartuKeluarga::create([
            'house_id' => $house->id,
            'residence_status' => $request->residence_status,
            'billing_start_date' => $request->filled('billing_start_date')
                ? Carbon::parse($request->billing_start_date)->startOfMonth()->toDateString()
                : null,
            'status_ekonomi' => $request->status_ekonomi ?? 'Regular',
            'blok' => $blokVal,
            'nomor_rumah' => $noRumahVal,
            'rt' => $rtVal,
            'rw' => $rwVal,
            'address' => $request->address,
        ]);

        // 2. Upload Pasfoto (Jika ada) dengan kompresi HD otomatis
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $this->compressAndStoreImage($request->file('photo'), 'warga-photos', 1000, 85);
        }

        // 3. Buat Kepala Keluarga
        $warga = Warga::create([
            'kartu_keluarga_id' => $kk->id,
            'nik' => $request->nik,
            'name' => $request->name,
            'gender' => $request->gender,
            'birthdate' => $request->birthdate,
            'religion' => $request->religion ?? 'Islam',
            'job' => $request->job,
            'phone' => Warga::formatIndonesianPhone($request->phone),
            'blok' => $blokVal,
            'nomor_rumah' => $noRumahVal,
            'rt' => $rtVal,
            'rw' => $rwVal,
            'relation' => 'Kepala Keluarga',
            'photo' => $photoPath,
            'is_head_of_family' => true,
            'status' => Warga::STATUS_AKTIF,
        ]);

        // 4. Buat Akun User untuk Login Portal Warga (Wajib)
        // Password default: Tanggal lahir tanpa spasi (contoh: 14051978)
        if ($request->filled('password')) {
            $rawPass = $request->password;
        } elseif ($request->filled('birthdate')) {
            try {
                $rawPass = Carbon::parse($request->birthdate)->format('dmY');
            } catch (\Throwable $e) {
                $rawPass = str_replace(['-', ' ', '/', '.'], '', (string)$request->birthdate);
            }
        } else {
            $rawPass = $request->nik ?: '12345678';
        }

        User::create([
            'name' => $warga->name,
            'email' => trim(strtolower($request->email)),
            'phone' => $warga->phone,
            'nik' => $request->nik,
            'house_number' => $house->unit_label,
            'blok' => $blokVal,
            'nomor_rumah' => $noRumahVal,
            'rt' => $rtVal,
            'rw' => $rwVal,
            'password' => Hash::make($rawPass),
            'role' => 'Warga',
            'status' => 'Aktif',
            'warga_id' => $warga->id,
        ]);

        $this->syncHouseOccupancy($house, $warga, $request);

        return redirect()->route('warga.index')->with('success', 'Data Kartu Keluarga, Kepala Keluarga, dan Akun Portal Warga berhasil disimpan.');
    }

    /**
     * Terapkan aturan hunian pada rumah terpilih setelah warga disimpan.
     * PENYEWA wajib punya tanggal mulai menetap; PEMILIK bisa lebih dari satu rumah
     * dengan satu rumah utama sebagai akun login pemantauan.
     */
    private function syncHouseOccupancy(House $house, Warga $warga, Request $request): void
    {
        $role = $request->input('occupancy_role', 'PEMILIK');

        if ($role === 'PENYEWA') {
            $this->houses->assignTenant($house, $warga, $request->input('start_date'));
            return;
        }

        // Satu pemilik boleh memiliki banyak unit, tetapi unit tidak boleh berpindah pemilik
        // tanpa aksi pengurus di Master Rumah.
        if ($house->owner_id && (int) $house->owner_id !== (int) $warga->id) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'house_id' => "Unit {$house->username} sudah tercatat sebagai milik warga lain. "
                    . 'Ubah pemilik melalui menu Master Rumah.',
            ]);
        }

        // Satu pemilik boleh memiliki banyak unit, tetapi unit tidak boleh berpindah pemilik
        // tanpa aksi pengurus di Master Rumah.
        if ($house->owner_id && (int) $house->owner_id !== (int) $warga->id) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'house_id' => "Unit {$house->username} sudah tercatat sebagai milik warga lain. "
                    . 'Ubah pemilik melalui menu Master Rumah.',
            ]);
        }

        $isPrimary = $request->boolean('is_primary_home');

        $house->fill([
            'owner_id' => $warga->id,
            'occupancy_type' => House::OCCUPANCY_MILIK_SENDIRI,
            'rental_status' => House::RENTAL_TERISI,
            'residency_category' => $request->input('residency_category', House::CATEGORY_REGULER),
            'occupied_since' => $request->filled('start_date')
                ? Carbon::parse($request->input('start_date'))->toDateString()
                : $house->occupied_since?->toDateString(),
        ]);

        // Rumah milik sendiri tidak menandai login aktif otomatis; hanya rumah utama yang aktif.
        if ($isPrimary) {
            $house->is_primary_home = true;
            $house->is_login_enabled = true;
        }

        $house->save();

        if ($isPrimary) {
            House::where('owner_id', $warga->id)
                ->where('id', '!=', $house->id)
                ->update(['is_primary_home' => false]);
        }
    }

    /**
     * Tolak pemilihan unit yang sudah menjadi milik warga lain, sebelum data apa pun disimpan.
     * Perpindahan pemilik harus melalui menu Master Rumah agar riwayat huni tetap terlacak.
     */
    private function assertHouseAssignable(House $house, Request $request, ?int $currentWargaId = null): void
    {
        if ($request->input('occupancy_role', 'PEMILIK') === 'PENYEWA') {
            return;
        }

        if ($house->owner_id === null || (int) $house->owner_id === (int) $currentWargaId) {
            return;
        }

        throw \Illuminate\Validation\ValidationException::withMessages([
            'house_id' => "Unit {$house->username} sudah tercatat sebagai milik warga lain. "
                . 'Pindahkan kepemilikan melalui menu Master Rumah.',
        ]);
    }

    /**
     * Tampilkan detail KK beserta anggota keluarga & status tunggakan iuran
     */
    public function show($id)
    {
        $kk = KartuKeluarga::with(['wargas', 'kepalaKeluarga'])->findOrFail($id);

        $activeIurans = \App\Models\Iuran::where('status', 'Aktif')->get();
        $pembayarans = \App\Models\PembayaranIuran::where('kartu_keluarga_id', $kk->id)->get()->keyBy('iuran_id');

        $tunggakanList = [];
        $totalTunggakan = 0;
        $totalLunasCount = 0;

        foreach ($activeIurans as $iuran) {
            $isMonthly = !in_array($iuran->type, ['Insidental', 'Sekali Bayar'], true);

            if ($isMonthly) {
                $periods = IuranAllocationService::outstandingPeriodsForKk($iuran, $kk);
                $outstanding = collect($periods)->whereIn('status', ['Belum Lunas', 'Ditolak', 'Cicilan']);
                $pending = collect($periods)->where('status', 'Pending');

                if ($outstanding->isNotEmpty()) {
                    $oldest = $outstanding->first();
                    $tunggakanList[] = [
                        'iuran' => $iuran,
                        'status' => $outstanding->contains('status', 'Ditolak') ? 'Ditolak' : $oldest['status'],
                        'amount' => $outstanding->sum('amount'),
                        'period_label' => $oldest['period'],
                        'months' => $outstanding->count(),
                        'pem' => $oldest['payment'],
                    ];
                    $totalTunggakan += $outstanding->sum('amount');
                }

                if ($pending->isNotEmpty()) {
                    $tunggakanList[] = [
                        'iuran' => $iuran,
                        'status' => 'Pending',
                        'amount' => $pending->sum('amount'),
                        'period_label' => $pending->first()['period'],
                        'months' => $pending->count(),
                        'pem' => $pending->first()['payment'],
                    ];
                }

                if ($outstanding->isEmpty() && $pending->isEmpty()) {
                    $totalLunasCount++;
                }

                continue;
            }

            $pem = $pembayarans->get($iuran->id);
            if (!$pem || in_array($pem->status, ['Belum Lunas', 'Ditolak'], true)) {
                $tunggakanList[] = [
                    'iuran' => $iuran,
                    'status' => ($pem && $pem->status === 'Ditolak') ? 'Ditolak' : 'Belum Lunas',
                    'amount' => $iuran->amount,
                    'period_label' => $pem?->period_month,
                    'months' => 1,
                    'pem' => $pem,
                ];
                $totalTunggakan += $iuran->amount;
            } elseif ($pem->status === 'Pending') {
                $tunggakanList[] = [
                    'iuran' => $iuran,
                    'status' => 'Pending',
                    'amount' => $iuran->amount,
                    'period_label' => $pem->period_month,
                    'months' => 1,
                    'pem' => $pem,
                ];
            } else {
                $totalLunasCount++;
            }
        }

        return view('warga.show', compact('kk', 'tunggakanList', 'totalTunggakan', 'totalLunasCount', 'activeIurans', 'pembayarans'));
    }

    /**
     * Form tambah anggota keluarga
     */
    public function addMember($id)
    {
        $kk = KartuKeluarga::with('kepalaKeluarga')->findOrFail($id);
        return view('warga.add-member', compact('kk'));
    }

    /**
     * Simpan anggota keluarga baru
     */
    public function storeMember(Request $request, $id)
    {
        $kk = KartuKeluarga::findOrFail($id);

        $request->validate([
            'relation' => 'required|string',
            'name' => 'required|string|max:255',
            'nik' => 'required|numeric|digits:16',
            'gender' => 'required|in:L,P',
            'birthdate' => 'nullable|date',
            'religion' => 'nullable|string',
            'job' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email|max:255|unique:users,email',
            'password' => 'nullable|string|min:8',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $this->compressAndStoreImage($request->file('photo'), 'warga-photos', 1000, 85);
        }

        $member = Warga::create([
            'kartu_keluarga_id' => $kk->id,
            'nik' => $request->nik,
            'name' => $request->name,
            'gender' => $request->gender,
            'birthdate' => $request->birthdate,
            'religion' => $request->religion ?? 'Islam',
            'job' => $request->job,
            'phone' => Warga::formatIndonesianPhone($request->phone),
            'relation' => $request->relation,
            'photo' => $photoPath,
            'is_head_of_family' => false,
            'blok' => $kk->blok,
            'nomor_rumah' => $kk->nomor_rumah,
            'rt' => $kk->rt,
            'rw' => $kk->rw,
        ]);

        // Buat akun login jika email diisi
        if ($request->filled('email')) {
            if ($request->filled('password')) {
                $rawPass = $request->password;
            } elseif ($request->filled('birthdate')) {
                try {
                    $rawPass = Carbon::parse($request->birthdate)->format('dmY');
                } catch (\Throwable $e) {
                    $rawPass = str_replace(['-', ' ', '/', '.'], '', (string)$request->birthdate);
                }
            } else {
                $rawPass = $request->nik ?: '12345678';
            }
            User::create([
                'name' => $member->name,
                'email' => trim(strtolower($request->email)),
                'phone' => $member->phone,
                'nik' => $request->nik,
                'house_number' => $kk->house_number,
                'blok' => $kk->blok,
                'nomor_rumah' => $kk->nomor_rumah,
                'rt' => $kk->rt,
                'rw' => $kk->rw,
                'password' => Hash::make($rawPass),
                'role' => 'Warga',
                'status' => 'Aktif',
                'warga_id' => $member->id,
            ]);
        }

        return redirect()->route('warga.show', $kk->id)->with('success', 'Anggota keluarga baru berhasil ditambahkan.');
    }

    /**
     * Form edit warga
     */
    public function edit($id)
    {
        $warga = Warga::with(['kartuKeluarga', 'user'])->findOrFail($id);
        $masterRts = MasterRt::with('bloks')->orderBy('id', 'asc')->get();
        $masterRws = MasterRw::orderBy('id', 'asc')->get();
        $currentHouse = $warga->kartuKeluarga?->house ?? $warga->activeTenancy()?->house;
        $houses = $this->availableHouses($currentHouse?->id);

        return view('warga.edit', compact('warga', 'masterRts', 'masterRws', 'houses', 'currentHouse'));
    }

    /**
     * Update data warga
     */
    public function update(Request $request, $id)
    {
        $warga = Warga::with('user')->findOrFail($id);
        $linkedUser = $warga->user ?: User::where('warga_id', $warga->id)->first();
        $userUniqueRule = $linkedUser ? 'unique:users,email,' . $linkedUser->id : 'unique:users,email';

        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'birthdate' => 'nullable|date',
            'religion' => 'nullable|string',
            'job' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => "nullable|email|max:255|{$userUniqueRule}",
            'password' => 'nullable|string|min:8',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'residence_status' => 'nullable|in:Tetap,Kontrak',
            'billing_start_date' => 'nullable|date',
            'status_ekonomi' => 'nullable|in:Regular,Non Reguler',
            'rt' => 'nullable|string|max:20',
            'rw' => 'nullable|string|max:20',
            'blok' => 'nullable|string|max:50',
            'nomor_rumah' => 'nullable|string|max:50',
            'rt_rw' => 'nullable|string|max:50',
            'house_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'house_id' => 'required|exists:houses,id',            'is_primary_home' => 'nullable|boolean',
            'residency_category' => 'nullable|in:REGULER,NON_REGULER',
        ], [
            'email.required' => 'Alamat email wajib diisi untuk akun login portal warga.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'house_id.required' => 'Rumah wajib dipilih dari Master Rumah.',
        ]);

        if ($request->hasFile('photo')) {
            if ($warga->photo && Storage::disk('public')->exists($warga->photo)) {
                Storage::disk('public')->delete($warga->photo);
            }
            $warga->photo = $this->compressAndStoreImage($request->file('photo'), 'warga-photos', 1000, 85);
        }

        // Alamat bersumber dari Master Rumah (bukan input bebas).
        $house = House::findOrFail($request->input('house_id'));
        $this->assertHouseAssignable($house, $request, $warga->id);
        $rtVal = $house->rt;
        $rwVal = $house->rw ?: '09';
        $blokVal = $house->blok;
        $noRumahVal = $house->no_rumah;

        $wargaUpdate = [
            'name' => $request->name,
            'gender' => $request->gender,
            'birthdate' => $request->birthdate,
            'religion' => $request->religion,
            'job' => $request->job,
            'phone' => Warga::formatIndonesianPhone($request->phone),
        ];

        if ($blokVal !== null) $wargaUpdate['blok'] = $blokVal;
        if ($noRumahVal !== null) $wargaUpdate['nomor_rumah'] = $noRumahVal;
        if ($rtVal !== null) $wargaUpdate['rt'] = $rtVal;
        if ($rwVal !== null) $wargaUpdate['rw'] = $rwVal;

        $warga->update($wargaUpdate);

        if ($warga->kartuKeluarga) {
            $kkData = ['house_id' => $house->id];
            if ($request->filled('residence_status')) {
                $kkData['residence_status'] = $request->residence_status;
            }
            if ($request->has('billing_start_date')) {
                $kkData['billing_start_date'] = $request->filled('billing_start_date')
                    ? Carbon::parse($request->billing_start_date)->startOfMonth()->toDateString()
                    : null;
            }
            if ($request->filled('status_ekonomi')) {
                $kkData['status_ekonomi'] = $request->status_ekonomi;
            }
            $kkData['blok'] = $blokVal;
            $kkData['nomor_rumah'] = $noRumahVal;
            $kkData['rt'] = $rtVal;
            $kkData['rw'] = $rwVal;

            if (!empty($kkData)) {
                $warga->kartuKeluarga->update($kkData);
            }
        }

        // Sinkronisasi Akun Login User
        if ($request->filled('email')) {
            $email = trim(strtolower($request->email));
            if ($linkedUser) {
                $userData = [
                    'name' => $warga->name,
                    'email' => $email,
                    'phone' => $warga->phone,
                    'nik' => $warga->nik,
                    'house_number' => $house->unit_label,
                ];
                if ($blokVal !== null) $userData['blok'] = $blokVal;
                if ($noRumahVal !== null) $userData['nomor_rumah'] = $noRumahVal;
                if ($rtVal !== null) $userData['rt'] = $rtVal;
                if ($rwVal !== null) $userData['rw'] = $rwVal;

                if ($request->filled('password')) {
                    $userData['password'] = Hash::make($request->password);
                }
                $linkedUser->update($userData);
            } else {
                if ($request->filled('password')) {
                    $rawPass = $request->password;
                } elseif ($request->filled('birthdate')) {
                    try {
                        $rawPass = Carbon::parse($request->birthdate)->format('dmY');
                    } catch (\Throwable $e) {
                        $rawPass = str_replace(['-', ' ', '/', '.'], '', (string)$request->birthdate);
                    }
                } else {
                    $rawPass = $warga->nik ?: '12345678';
                }
                User::create([
                    'name' => $warga->name,
                    'email' => $email,
                    'phone' => $warga->phone,
                    'nik' => $warga->nik,
                    'house_number' => $house->unit_label,
                    'password' => Hash::make($rawPass),
                    'role' => 'Warga',
                    'status' => 'Aktif',
                    'warga_id' => $warga->id,
                ]);
            }
        }

        $this->syncHouseOccupancy($house, $warga, $request);

        return redirect()->route('warga.show', $warga->kartu_keluarga_id)->with('success', 'Data warga berhasil diperbarui.');
    }

    /**
     * Warga Pindah / Akhiri Sewa dari form Data Warga.
     * Menandai warga NON-AKTIF, menutup hunian aktif, mematikan login unit,
     * dan mengembalikan tagihan periode ke depan ke tarif 50% atas nama pemilik.
     */
    public function endResidency(Request $request, $id)
    {
        $warga = Warga::findOrFail($id);

        $validated = $request->validate([
            'end_date' => 'nullable|date',
        ]);

        $result = $this->houses->endResidency($warga, $validated['end_date'] ?? null);

        $detail = $result['tenancies'] > 0
            ? 'Unit yang dikosongkan: ' . implode(', ', $result['houses']) . '.'
            : 'Warga tidak sedang tercatat menempati unit mana pun.';

        return redirect()->back()->with('success', "Warga {$warga->name} ditandai NON-AKTIF. {$detail} Riwayat tagihan tetap tersimpan.");
    }

    /**
     * Hapus warga / KK
     */
    public function destroy($id)
    {
        try {
            return \Illuminate\Support\Facades\DB::transaction(function () use ($id) {
                // 1. Cek apakah ID merujuk ke KartuKeluarga (dipanggil dari daftar KK)
                $kk = KartuKeluarga::find($id);
                if ($kk) {
                    $allWargaIds = $kk->wargas()->pluck('id');
                    User::whereIn('warga_id', $allWargaIds)->update(['warga_id' => null]);
                    
                    // Bersihkan relasi anak
                    if (Schema::hasTable('pembayaran_iurans')) {
                        \App\Models\PembayaranIuran::where('kartu_keluarga_id', $kk->id)->orWhereIn('warga_id', $allWargaIds)->delete();
                    }
                    if (Schema::hasTable('surats')) {
                        \App\Models\Surat::whereIn('warga_id', $allWargaIds)->delete();
                    }
                    if (Schema::hasTable('penguruses')) {
                        \App\Models\Pengurus::whereIn('warga_id', $allWargaIds)->delete();
                    }

                    $kk->wargas()->delete();
                    $kk->delete();

                    return redirect()->route('warga.index')->with('success', 'Data Kartu Keluarga dan seluruh anggotanya berhasil dihapus.');
                }

                // 2. Jika bukan KK, cek di tabel Warga (hapus individu warga)
                $warga = Warga::find($id);
                if ($warga) {
                    $kkId = $warga->kartu_keluarga_id;
                    $isHead = $warga->is_head_of_family;

                    User::where('warga_id', $warga->id)->update(['warga_id' => null]);

                    if ($isHead || Warga::where('kartu_keluarga_id', $kkId)->count() <= 1) {
                        $allWargaIds = Warga::where('kartu_keluarga_id', $kkId)->pluck('id');
                        User::whereIn('warga_id', $allWargaIds)->update(['warga_id' => null]);

                        if (Schema::hasTable('pembayaran_iurans')) {
                            \App\Models\PembayaranIuran::where('kartu_keluarga_id', $kkId)->orWhereIn('warga_id', $allWargaIds)->delete();
                        }
                        if (Schema::hasTable('surats')) {
                            \App\Models\Surat::whereIn('warga_id', $allWargaIds)->delete();
                        }
                        if (Schema::hasTable('penguruses')) {
                            \App\Models\Pengurus::whereIn('warga_id', $allWargaIds)->delete();
                        }

                        Warga::where('kartu_keluarga_id', $kkId)->delete();
                        KartuKeluarga::destroy($kkId);

                        return redirect()->route('warga.index')->with('success', 'Data Kartu Keluarga dan seluruh anggotanya berhasil dihapus.');
                    }

                    $warga->delete();
                    return redirect()->route('warga.show', $kkId)->with('success', 'Anggota keluarga berhasil dihapus.');
                }

                return redirect()->route('warga.index')->with('error', 'Data warga atau Kartu Keluarga tidak ditemukan.');
            });
        } catch (\Throwable $e) {
            return redirect()->route('warga.index')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Cetak PDF Kartu Pembayaran Iuran Warga (1 Tahun / 12 Bulan)
     */
    public function cetakKartuIuranPdf(Request $request, $id)
    {
        $kk = KartuKeluarga::with(['wargas', 'kepalaKeluarga'])->findOrFail($id);

        // Validasi Otorisasi: Warga biasa hanya boleh mencetak Kartu Keluarga miliknya sendiri
        $user = Auth::user();
        if ($user && !$user->isAdmin() && !$user->canAccessMenu('warga') && !$user->canAccessMenu('iuran')) {
            if ($user->warga_id) {
                $userWarga = Warga::find($user->warga_id);
            }
            if (!$userWarga && !empty($user->nik)) {
                $userWarga = Warga::all()->first(function ($w) use ($user) {
                    return $w->nik === $user->nik;
                });
                if ($userWarga) {
                    $user->update(['warga_id' => $userWarga->id]);
                }
            }

            if (!$userWarga || $userWarga->kartu_keluarga_id != $kk->id) {
                abort(403, 'Akses Ditolak: Anda hanya diperbolehkan mencetak Kartu Iuran milik Kartu Keluarga Anda sendiri.');
            }
        }

        $kepalaKeluarga = $kk->kepalaKeluarga ?? $kk->wargas->first();
        
        $year = (int)$request->query('year', date('Y'));
        
        // 12 Bulan dalam setahun
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        // Ambil semua pembayaran iuran KK ini yang lunas
        $pembayarans = PembayaranIuran::with('iuran')
            ->where('kartu_keluarga_id', $kk->id)
            ->where('status', 'Lunas')
            ->get();

        // Ambil semua iuran yang aktif (atau fallback ke semua jika tidak ada yang ditandai aktif)
        $allActiveIurans = Iuran::where('status', 'Aktif')->orderBy('id', 'asc')->get();
        if ($allActiveIurans->isEmpty()) {
            $allActiveIurans = Iuran::orderBy('id', 'asc')->get();
        }

        $bulananIurans = $allActiveIurans->where('type', 'Bulanan');
        // Jika tidak ada tipe 'Bulanan', ambil 1 program pertama sebagai bulanan
        if ($bulananIurans->isEmpty() && $allActiveIurans->isNotEmpty()) {
            $bulananIurans = collect([$allActiveIurans->first()]);
            $otherIurans = $allActiveIurans->slice(1);
        } else {
            $otherIurans = $allActiveIurans->where('type', '!=', 'Bulanan');
        }

        // 1. Proses Setiap Program Iuran Bulanan (Kartu 12 Bulan)
        $monthlyCards = [];
        $totalAllBulanan = 0;

        $englishMonths = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ];

        foreach ($bulananIurans as $bIuran) {
            $kartuBulan = [];
            $totalBayar = 0;
            $countLunas = 0;
            $countBelum = 0;
            $nominalStandar = $bIuran->amount > 0 ? $bIuran->amount : 50000;

            foreach ($namaBulan as $mNum => $mName) {
                $engName = $englishMonths[$mNum];
                $isBillable = $kk->isBilledFrom($year, $mNum);
                // Match pembayaran untuk iuran bulanan ini (dukung nama bulan ID & EN)
                $matchPem = $pembayarans->first(function ($p) use ($bIuran, $mNum, $mName, $engName, $year) {
                    $pMonth = strtolower($p->period_month ?? '');
                    $hasYear = str_contains($pMonth, (string)$year);
                    $nameMatch = $hasYear && (str_contains($pMonth, strtolower($mName)) || str_contains($pMonth, strtolower($engName)));

                    $dateMatch = false;
                    $refDate = $p->payment_date ?: $p->created_at;
                    if ($refDate) {
                        $cDate = Carbon::parse($refDate);
                        $dateMatch = ((int)$cDate->format('n') === $mNum && (int)$cDate->format('Y') === $year);
                    }

                    $isForThisIuran = ($p->iuran_id == $bIuran->id) || is_null($p->iuran_id);
                    return ($nameMatch || $dateMatch) && $isForThisIuran;
                });

                if ($matchPem) {
                    $isLunas = true;
                    $countLunas++;
                    $amount = $matchPem->amount_paid ?: $nominalStandar;
                    $totalBayar += $amount;
                    $tglBayar = $matchPem->payment_date ? Carbon::parse($matchPem->payment_date)->translatedFormat('d M Y') : 'Tervalidasi';
                    $metode = $matchPem->payment_method ?? 'Cash';
                } else {
                    $isLunas = false;
                    if ($isBillable) {
                        $countBelum++;
                    }
                    $amount = 0;
                    $tglBayar = '-';
                    $metode = '-';
                }

                $kartuBulan[] = [
                    'no' => $mNum,
                    'bulan' => $mName,
                    'is_lunas' => $isLunas,
                    'metode_bayar' => $metode,
                    'tanggal_bayar' => $tglBayar,
                    'nominal_bayar' => $amount,
                    'is_billable' => $isBillable,
                    'pem' => $matchPem
                ];
            }

            $totalAllBulanan += $totalBayar;
            $monthlyCards[] = [
                'iuran' => $bIuran,
                'kartuBulan' => $kartuBulan,
                'totalBayar' => $totalBayar,
                'countLunas' => $countLunas,
                'countBelum' => $countBelum,
                'nominalStandar' => $nominalStandar
            ];
        }

        // 2. Proses Seluruh Iuran Sekali Bayar / Insidental / Program Lainnya
        $kartuOtherIurans = [];
        $totalOtherBayar = 0;
        $countOtherLunas = 0;
        $countOtherTotal = $otherIurans->count();

        foreach ($otherIurans->values() as $idx => $iuranItem) {
            $matchPem = $pembayarans->first(function ($p) use ($iuranItem) {
                return $p->iuran_id == $iuranItem->id;
            });

            if ($matchPem) {
                $isLunas = true;
                $countOtherLunas++;
                $amount = $matchPem->amount_paid ?: $iuranItem->amount;
                $totalOtherBayar += $amount;
                $tglBayar = $matchPem->payment_date ? Carbon::parse($matchPem->payment_date)->translatedFormat('d M Y') : 'Tervalidasi';
                $metode = $matchPem->payment_method ?? 'Cash';
            } else {
                $isLunas = false;
                $amount = 0;
                $tglBayar = '-';
                $metode = '-';
            }

            $kartuOtherIurans[] = [
                'no' => $idx + 1,
                'id' => $iuranItem->id,
                'title' => $iuranItem->title,
                'type' => ($iuranItem->type === 'Insidental' || $iuranItem->type === 'Sekali Bayar') ? 'Sekali Bayar' : ($iuranItem->type ?: 'Sekali Bayar'),
                'target_amount' => $iuranItem->amount,
                'is_lunas' => $isLunas,
                'metode_bayar' => $metode,
                'tanggal_bayar' => $tglBayar,
                'nominal_bayar' => $amount,
                'pem' => $matchPem
            ];
        }

        $grandTotalBayar = $totalAllBulanan + $totalOtherBayar;
        $rtProfile = Schema::hasTable('app_settings') ? DB::table('app_settings')->first() : null;
        $availableYears = [date('Y') - 1, date('Y'), date('Y') + 1];

        return view('warga.kartu-iuran-pdf', compact(
            'kk',
            'kepalaKeluarga',
            'year',
            'monthlyCards',
            'kartuOtherIurans',
            'totalOtherBayar',
            'countOtherLunas',
            'countOtherTotal',
            'grandTotalBayar',
            'rtProfile',
            'availableYears'
        ));
    }

    /**
     * Cetak rekap data warga (Nama Kepala Keluarga, No Rumah & Blok, Jumlah Anggota Keluarga)
     */
    public function cetakDataWarga(Request $request)
    {
        $rtFilter = $request->query('rt');
        $search = $request->query('search');

        $query = KartuKeluarga::with(['wargas', 'kepalaKeluarga'])->withCount('wargas');

        if ($rtFilter) {
            $query->where('rt_rw', 'like', "%{$rtFilter}%");
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('address', 'like', "%{$search}%")
                  ->orWhere('house_number', 'like', "%{$search}%")
                  ->orWhereHas('wargas', function ($wq) use ($search) {
                      $wq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $kartuKeluargas = $query->orderBy('house_number', 'asc')->get();

        $totalKk = $kartuKeluargas->count();
        $totalJiwa = $kartuKeluargas->sum('wargas_count');
        
        $rtProfile = Schema::hasTable('app_settings') ? DB::table('app_settings')->first() : null;
        $masterRts = MasterRt::orderBy('id', 'asc')->get();

        return view('warga.cetak-data', compact('kartuKeluargas', 'totalKk', 'totalJiwa', 'rtProfile', 'masterRts', 'rtFilter', 'search'));
    }
}
