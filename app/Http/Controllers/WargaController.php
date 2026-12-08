<?php

namespace App\Http\Controllers;

use App\Models\KartuKeluarga;
use App\Models\Warga;
use App\Models\User;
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

class WargaController extends Controller
{
    use ImageCompressor;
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
        $totalMampu = KartuKeluarga::where('status_ekonomi', 'Mampu')->orWhereNull('status_ekonomi')->count();
        $totalKurangMampu = KartuKeluarga::where('status_ekonomi', 'Kurang Mampu')->count();

        return view('warga.index', compact('kartuKeluargas', 'totalKk', 'totalWarga', 'totalLaki', 'totalPerempuan', 'totalMampu', 'totalKurangMampu'));
    }

    /**
     * Form pendaftaran KK & Kepala Keluarga baru
     */
    public function create()
    {
        $masterRts = MasterRt::with('bloks')->orderBy('id', 'asc')->get();
        $masterRws = MasterRw::orderBy('id', 'asc')->get();
        return view('warga.create', compact('masterRts', 'masterRws'));
    }

    /**
     * Simpan KK & Kepala Keluarga baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kk' => 'nullable',
            'residence_status' => 'required|in:Tetap,Kontrak',
            'status_ekonomi' => 'nullable|in:Mampu,Kurang Mampu',
            'rt' => 'nullable|string|max:20',
            'rw' => 'nullable|string|max:20',
            'blok' => 'nullable|string|max:50',
            'nomor_rumah' => 'nullable|string|max:50',
            'rt_rw' => 'nullable|string|max:50',
            'house_number' => 'nullable|string|max:50',
            'name' => 'required|string|max:255',
            'nik' => 'required|numeric|digits:16',
            'gender' => 'required|in:L,P',
            'birthdate' => 'nullable|date',
            'religion' => 'nullable|string',
            'job' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'nullable|string|min:8',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'email.required' => 'Alamat email warga wajib diisi untuk akun login portal warga.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain. Silakan gunakan email berbeda.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        // Ekstrak data wilayah RT, RW, Blok, Nomor Rumah (angka murni untuk RT, RW, No Rumah)
        $rtVal = !empty($request->rt) ? str_pad(preg_replace('/\D/', '', $request->rt), 2, '0', STR_PAD_LEFT) : null;
        $rwVal = !empty($request->rw) ? str_pad(preg_replace('/\D/', '', $request->rw), 2, '0', STR_PAD_LEFT) : '09';
        $blokVal = !empty($request->blok) ? preg_replace('/^Blok\s+/i', '', trim($request->blok)) : null;
        if ($blokVal && (strtolower($blokVal) === 'no' || strtolower($blokVal) === 'nomor')) {
            $blokVal = null;
        }
        $noRumahVal = !empty($request->nomor_rumah) ? preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($request->nomor_rumah)) : null;

        // Fallback jika input lama dipakai
        if (!$blokVal && $request->filled('house_number')) {
            if (preg_match('/^(?:no\.?|nomor)\s*([0-9A-Za-z\.\/\-]+)$/i', $request->house_number, $m)) {
                $blokVal = null;
                $noRumahVal = trim($m[1]);
            } elseif (preg_match('/(?:Blok\s+)?([A-Za-z0-9\/\-]+)\s*(?:No\.?|Nomor)?\s*([0-9A-Za-z\.\/\-]+)?/i', $request->house_number, $m)) {
                $b = preg_replace('/^Blok\s+/i', '', trim($m[1] ?? ''));
                $blokVal = (strtolower($b) === 'no' || strtolower($b) === 'nomor') ? null : $b;
                if (!empty($m[2])) $noRumahVal = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($m[2]));
            }
        }
        if (!$rtVal && $request->filled('rt_rw')) {
            if (preg_match('/(?:RT\.?\s*0*(\d+))/i', $request->rt_rw, $mRt)) {
                $rtVal = str_pad($mRt[1], 2, '0', STR_PAD_LEFT);
            }
            if (preg_match('/(?:RW\.?\s*0*(\d+))/i', $request->rt_rw, $mRw)) {
                $rwVal = str_pad($mRw[1], 2, '0', STR_PAD_LEFT);
            }
        }

        // 1. Buat Record Keluarga berbasis NIK
        $kk = KartuKeluarga::create([
            'residence_status' => $request->residence_status,
            'status_ekonomi' => $request->status_ekonomi ?? 'Mampu',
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
            'house_number' => $request->house_number,
            'blok' => $blokVal,
            'nomor_rumah' => $noRumahVal,
            'rt' => $rtVal,
            'rw' => $rwVal,
            'password' => Hash::make($rawPass),
            'role' => 'Warga',
            'status' => 'Aktif',
            'warga_id' => $warga->id,
        ]);

        return redirect()->route('warga.index')->with('success', 'Data Kartu Keluarga, Kepala Keluarga, dan Akun Portal Warga berhasil disimpan.');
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
            $pem = $pembayarans->get($iuran->id);
            if (!$pem || $pem->status === 'Belum Lunas' || $pem->status === 'Ditolak') {
                $tunggakanList[] = [
                    'iuran' => $iuran,
                    'status' => ($pem && $pem->status === 'Ditolak') ? 'Ditolak' : 'Belum Lunas',
                    'amount' => $iuran->amount,
                    'pem' => $pem
                ];
                $totalTunggakan += $iuran->amount;
            } elseif ($pem->status === 'Pending') {
                $tunggakanList[] = [
                    'iuran' => $iuran,
                    'status' => 'Pending',
                    'amount' => $iuran->amount,
                    'pem' => $pem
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
        return view('warga.edit', compact('warga', 'masterRts', 'masterRws'));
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
            'email' => "required|email|max:255|{$userUniqueRule}",
            'password' => 'nullable|string|min:8',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'residence_status' => 'nullable|in:Tetap,Kontrak',
            'status_ekonomi' => 'nullable|in:Mampu,Kurang Mampu',
            'rt' => 'nullable|string|max:20',
            'rw' => 'nullable|string|max:20',
            'blok' => 'nullable|string|max:50',
            'nomor_rumah' => 'nullable|string|max:50',
            'rt_rw' => 'nullable|string|max:50',
            'house_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
        ], [
            'email.required' => 'Alamat email wajib diisi untuk akun login portal warga.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        if ($request->hasFile('photo')) {
            if ($warga->photo && Storage::disk('public')->exists($warga->photo)) {
                Storage::disk('public')->delete($warga->photo);
            }
            $warga->photo = $this->compressAndStoreImage($request->file('photo'), 'warga-photos', 1000, 85);
        }

        // Ekstrak data wilayah RT, RW, Blok, Nomor Rumah (angka murni untuk RT, RW, No Rumah)
        $rtVal = !empty($request->rt) ? str_pad(preg_replace('/\D/', '', $request->rt), 2, '0', STR_PAD_LEFT) : null;
        $rwVal = !empty($request->rw) ? str_pad(preg_replace('/\D/', '', $request->rw), 2, '0', STR_PAD_LEFT) : '09';
        $blokVal = !empty($request->blok) ? preg_replace('/^Blok\s+/i', '', trim($request->blok)) : null;
        if ($blokVal && (strtolower($blokVal) === 'no' || strtolower($blokVal) === 'nomor')) {
            $blokVal = null;
        }
        $noRumahVal = !empty($request->nomor_rumah) ? preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($request->nomor_rumah)) : null;

        // Fallback jika input lama dipakai
        if (!$blokVal && $request->filled('house_number')) {
            if (preg_match('/^(?:no\.?|nomor)\s*([0-9A-Za-z\.\/\-]+)$/i', $request->house_number, $m)) {
                $blokVal = null;
                $noRumahVal = trim($m[1]);
            } elseif (preg_match('/(?:Blok\s+)?([A-Za-z0-9\/\-]+)\s*(?:No\.?|Nomor)?\s*([0-9A-Za-z\.\/\-]+)?/i', $request->house_number, $m)) {
                $b = preg_replace('/^Blok\s+/i', '', trim($m[1] ?? ''));
                $blokVal = (strtolower($b) === 'no' || strtolower($b) === 'nomor') ? null : $b;
                if (!empty($m[2])) $noRumahVal = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($m[2]));
            }
        }
        if (!$rtVal && $request->filled('rt_rw')) {
            if (preg_match('/(?:RT\.?\s*0*(\d+))/i', $request->rt_rw, $mRt)) {
                $rtVal = str_pad($mRt[1], 2, '0', STR_PAD_LEFT);
            }
            if (preg_match('/(?:RW\.?\s*0*(\d+))/i', $request->rt_rw, $mRw)) {
                $rwVal = str_pad($mRw[1], 2, '0', STR_PAD_LEFT);
            }
        }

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
            $kkData = [];
            if ($request->filled('residence_status')) {
                $kkData['residence_status'] = $request->residence_status;
            }
            if ($request->filled('status_ekonomi')) {
                $kkData['status_ekonomi'] = $request->status_ekonomi;
            }
            if ($request->has('address')) {
                $kkData['address'] = preg_replace('/^Blok\/Rumah\s+/i', '', trim($request->address));
            }
            if ($blokVal !== null) $kkData['blok'] = $blokVal;
            if ($noRumahVal !== null) $kkData['nomor_rumah'] = $noRumahVal;
            if ($rtVal !== null) $kkData['rt'] = $rtVal;
            if ($rwVal !== null) $kkData['rw'] = $rwVal;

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
                    'house_number' => $request->house_number ?? $warga->kartuKeluarga?->house_number,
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
                    'house_number' => $request->house_number ?? $warga->kartuKeluarga?->house_number,
                    'password' => Hash::make($rawPass),
                    'role' => 'Warga',
                    'status' => 'Aktif',
                    'warga_id' => $warga->id,
                ]);
            }
        }

        return redirect()->route('warga.show', $warga->kartu_keluarga_id)->with('success', 'Data warga berhasil diperbarui.');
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
                    $countBelum++;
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
