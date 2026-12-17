<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use App\Models\MasterRt;
use App\Models\MasterRw;
use App\Models\MasterBlok;
use App\Models\MasterRumah;
use App\Models\SuratTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class PengaturanController extends Controller
{
    /**
     * Auto-provisioning skema & data awal metode pembayaran
     */
    protected function ensurePaymentMethodsTableExists(): void
    {
        try {
            if (!Schema::hasTable('payment_methods')) {
                return;
            }

            // Inisialisasi data standar jika masih kosong
            if (PaymentMethod::count() === 0) {
                PaymentMethod::create([
                    'category' => 'Bank',
                    'name' => 'Bank Central Asia (BCA)',
                    'code' => 'BCA',
                    'account_number' => '8210-9988-771',
                    'account_name' => 'KAS RT 02 RW 09 DIGITAL',
                    'instructions' => 'Sertakan keterangan transfer: Iuran_[Nama/NoRumah]',
                    'is_active' => true,
                    'order_num' => 1,
                ]);

                PaymentMethod::create([
                    'category' => 'Bank',
                    'name' => 'Bank Mandiri',
                    'code' => 'MANDIRI',
                    'account_number' => '1300-0987-6543-2',
                    'account_name' => 'KAS RUKUN TETANGGA 02',
                    'instructions' => 'Sertakan keterangan transfer: Iuran_[Nama/NoRumah]',
                    'is_active' => true,
                    'order_num' => 2,
                ]);

                PaymentMethod::create([
                    'category' => 'Bank',
                    'name' => 'Bank BRI',
                    'code' => 'BRI',
                    'account_number' => '0123-01-098765-50-8',
                    'account_name' => 'BENDAHARA RT 02 DIGITAL',
                    'instructions' => 'Sertakan keterangan transfer: Iuran_[Nama/NoRumah]',
                    'is_active' => true,
                    'order_num' => 3,
                ]);

                PaymentMethod::create([
                    'category' => 'QRIS',
                    'name' => 'QRIS RT 02 Digital',
                    'code' => 'QRIS',
                    'account_number' => 'NMID: ID102003004009',
                    'account_name' => 'KAS RT 02 RW 09',
                    'instructions' => 'Dapat dipindai menggunakan seluruh aplikasi Mobile Banking dan e-Wallet (GoPay, OVO, DANA, LinkAja, ShopeePay).',
                    'is_active' => true,
                    'order_num' => 4,
                ]);

                PaymentMethod::create([
                    'category' => 'Tunai',
                    'name' => 'Pembayaran Tunai (Cash)',
                    'code' => 'CASH',
                    'account_number' => 'Sekretariat / Pos Ronda',
                    'account_name' => 'Bendahara RT 02',
                    'instructions' => 'Serahkan dana tunai langsung ke Bendahara RT 02 lalu konfirmasi lewat sistem agar dicatat.',
                    'is_active' => true,
                    'order_num' => 5,
                ]);
            }
        } catch (\Throwable $e) {
            // Ignore error
        }
    }

    /**
     * Auto-provisioning skema & data awal master RT dan RW
     */
    public function ensureMasterRtsAndRwsExist(): void
    {
        try {
            if (!Schema::hasTable('master_rts')) {
                Schema::create('master_rts', function (Blueprint $table) {
                    $table->id();
                    $table->string('nama_rt', 50)->unique();
                    $table->timestamps();
                });
            }

            if (!Schema::hasTable('master_rws')) {
                Schema::create('master_rws', function (Blueprint $table) {
                    $table->id();
                    $table->string('nama_rw', 50)->unique();
                    $table->timestamps();
                });
            }

            if (!Schema::hasTable('master_bloks')) {
                Schema::create('master_bloks', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('master_rt_id');
                    $table->string('nama_blok', 50);
                    $table->timestamps();
                });
            }

            // Pastikan kolom blok, nomor_rumah, rt, rw tersedia di kartu_keluargas
            if (Schema::hasTable('kartu_keluargas')) {
                Schema::table('kartu_keluargas', function (Blueprint $table) {
                    if (!Schema::hasColumn('kartu_keluargas', 'blok')) {
                        $table->string('blok', 50)->nullable()->after('house_number')->comment('Nama Blok rumah, misal: E4, E10, E1a');
                    }
                    if (!Schema::hasColumn('kartu_keluargas', 'nomor_rumah')) {
                        $table->string('nomor_rumah', 50)->nullable()->after('blok')->comment('Nomor fisik rumah, misal: 01, 02');
                    }
                    if (!Schema::hasColumn('kartu_keluargas', 'rt')) {
                        $table->string('rt', 20)->nullable()->after('nomor_rumah')->comment('Wilayah RT, misal: RT 02');
                    }
                    if (!Schema::hasColumn('kartu_keluargas', 'rw')) {
                        $table->string('rw', 20)->default('RW 09')->after('rt')->comment('Wilayah RW induk, misal: RW 09');
                    }
                });
            }

            // Inisialisasi daftar RT standar jika masih kosong atau belum lengkap
            foreach (['RT 02', 'RT 04', 'RT 05'] as $rtName) {
                MasterRt::firstOrCreate(['nama_rt' => $rtName]);
            }

            // Inisialisasi daftar RW standar jika masih kosong
            if (MasterRw::count() === 0) {
                MasterRw::create(['nama_rw' => 'RW 09']);
            }

            // Inisialisasi daftar Blok standar per RT (Sesuai Cluster Orchid E: E1 s/d E14 langsung tanpa kata Blok)
            $defaultBloksPerRt = [
                'RT 02' => ['E4', 'E5', 'E6', 'E7', 'E8', 'E9'],
                'RT 04' => ['E10', 'E11', 'E12', 'E13'],
                'RT 05' => ['E1a', 'E1b', 'E2a', 'E2b', 'E3b', 'E14'],
            ];

            // Bersihkan prefix 'Blok ' dari database agar murni (contoh: 'Blok E4' -> 'E4')
            $existingBloks = MasterBlok::all();
            foreach ($existingBloks as $eb) {
                $clean = preg_replace('/^Blok\s+/i', '', trim($eb->nama_blok));
                if ($clean !== $eb->nama_blok) {
                    $dup = MasterBlok::where('master_rt_id', $eb->master_rt_id)->where('nama_blok', $clean)->first();
                    if ($dup && $dup->id !== $eb->id) {
                        $eb->delete();
                    } else {
                        $eb->update(['nama_blok' => $clean]);
                    }
                }
            }

            foreach ($defaultBloksPerRt as $rtName => $bloks) {
                $rtModel = MasterRt::where('nama_rt', $rtName)->first();
                if ($rtModel) {
                    foreach ($bloks as $blk) {
                        MasterBlok::firstOrCreate([
                            'master_rt_id' => $rtModel->id,
                            'nama_blok' => $blk,
                        ]);
                    }
                }
            }

            // Bersihkan data dummy blok lama yang tidak valid (Orchid E1 s/d E5 generic)
            MasterBlok::whereIn('nama_blok', ['Orchid E1', 'Orchid E2', 'Orchid E3', 'Orchid E5', 'Blok Orchid E1', 'Blok Orchid E2', 'Blok Orchid E3', 'Blok Orchid E5'])->delete();
        } catch (\Throwable $e) {
            // Ignore error
        }
    }

    /**
     * Halaman Pengaturan Sistem & Daftar Metode Pembayaran
     */
    public function index()
    {
        $this->ensurePaymentMethodsTableExists();
        $this->ensureMasterRtsAndRwsExist();

        $paymentMethods = PaymentMethod::orderBy('order_num', 'asc')->orderBy('id', 'asc')->get();
        $masterRts = MasterRt::with('bloks.rumahs')->orderBy('id', 'asc')->get();
        $masterRws = MasterRw::orderBy('id', 'asc')->get();

        // Data profil RT
        $appSetting = null;
        if (Schema::hasTable('app_settings')) {
            $appSetting = DB::table('app_settings')->first();
        }

        $suratTemplates = Schema::hasTable('surat_templates')
            ? SuratTemplate::orderBy('sort_order')->orderBy('id')->get()
            : collect();
        $availableSuratFields = SuratTemplate::availableFields();

        return view('pengaturan.index', compact(
            'paymentMethods',
            'masterRts',
            'masterRws',
            'appSetting',
            'suratTemplates',
            'availableSuratFields'
        ));
    }

    /**
     * Tambah Metode Pembayaran / Rekening Bank Baru
     */
    public function storeMethod(Request $request)
    {
        $this->ensurePaymentMethodsTableExists();

        $request->validate([
            'category' => 'required|in:Bank,QRIS,E-Wallet,Tunai',
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:30',
            'account_number' => 'nullable|string|max:100',
            'account_name' => 'nullable|string|max:150',
            'qr_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'instructions' => 'nullable|string|max:500',
            'order_num' => 'nullable|integer',
        ]);

        $qrPath = null;
        if ($request->hasFile('qr_image')) {
            $qrPath = $request->file('qr_image')->store('payment-qris', 'public');
        }

        PaymentMethod::create([
            'category' => $request->category,
            'name' => $request->name,
            'code' => strtoupper($request->code ?? substr($request->name, 0, 8)),
            'account_number' => $request->account_number,
            'account_name' => $request->account_name,
            'qr_image' => $qrPath,
            'instructions' => $request->instructions,
            'is_active' => $request->has('is_active'),
            'order_num' => $request->order_num ?? (PaymentMethod::max('order_num') + 1),
        ]);

        return redirect()->route('pengaturan.index')
            ->with('success', 'Metode pembayaran / rekening bank baru berhasil ditambahkan.');
    }

    /**
     * Update Data Metode Pembayaran / Bank
     */
    public function updateMethod(Request $request, $id)
    {
        $method = PaymentMethod::findOrFail($id);

        $request->validate([
            'category' => 'required|in:Bank,QRIS,E-Wallet,Tunai',
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:30',
            'account_number' => 'nullable|string|max:100',
            'account_name' => 'nullable|string|max:150',
            'qr_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'instructions' => 'nullable|string|max:500',
            'order_num' => 'nullable|integer',
        ]);

        $qrPath = $method->qr_image;
        if ($request->hasFile('qr_image')) {
            if ($qrPath && Storage::disk('public')->exists($qrPath)) {
                Storage::disk('public')->delete($qrPath);
            }
            $qrPath = $request->file('qr_image')->store('payment-qris', 'public');
        }

        $method->update([
            'category' => $request->category,
            'name' => $request->name,
            'code' => strtoupper($request->code ?? substr($request->name, 0, 8)),
            'account_number' => $request->account_number,
            'account_name' => $request->account_name,
            'qr_image' => $qrPath,
            'instructions' => $request->instructions,
            'is_active' => $request->has('is_active'),
            'order_num' => $request->order_num ?? $method->order_num,
        ]);

        return redirect()->route('pengaturan.index')
            ->with('success', 'Data metode pembayaran berhasil diperbarui.');
    }

    /**
     * Toggle Status Aktif / Nonaktif
     */
    public function toggleMethodStatus($id)
    {
        $method = PaymentMethod::findOrFail($id);
        $method->update(['is_active' => !$method->is_active]);

        $statusLabel = $method->is_active ? 'Diaktifkan' : 'Dinonaktifkan';
        return redirect()->route('pengaturan.index')
            ->with('success', "Metode pembayaran '{$method->name}' berhasil {$statusLabel}.");
    }

    /**
     * Hapus Metode Pembayaran
     */
    public function destroyMethod($id)
    {
        $method = PaymentMethod::findOrFail($id);

        if ($method->qr_image && Storage::disk('public')->exists($method->qr_image)) {
            Storage::disk('public')->delete($method->qr_image);
        }

        $name = $method->name;
        $method->delete();

        return redirect()->route('pengaturan.index')
            ->with('success', "Metode pembayaran '{$name}' berhasil dihapus.");
    }

    /**
     * Simpan / Perbarui Profil RT
     */
    public function updateRtProfile(Request $request)
    {
        $request->validate([
            'rt_number' => 'nullable|string|max:10',
            'rw_number' => 'nullable|string|max:10',
            'ketua_name' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'kelurahan' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota_kabupaten' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        if (Schema::hasTable('app_settings')) {
            $existing = DB::table('app_settings')->first();
            $data = [
                'address' => $request->address,
                'kelurahan' => $request->kelurahan,
                'kecamatan' => $request->kecamatan,
                'kota_kabupaten' => $request->kota_kabupaten,
                // provinsi NOT NULL di DB: form tidak mengirim field ini
                'provinsi' => $request->filled('provinsi') ? $request->provinsi : ($existing->provinsi ?? 'Jawa Barat'),
                'notes' => $request->notes,
                'updated_at' => now(),
            ];

            if ($request->filled('ketua_name')) {
                $data['ketua_name'] = $request->ketua_name;
            }
            if ($request->filled('phone')) {
                $data['phone'] = $request->phone;
            }
            if ($request->filled('rt_number')) {
                $data['rt_number'] = $request->rt_number;
            }
            if ($request->filled('rw_number')) {
                $data['rw_number'] = $request->rw_number;
            }

            if ($existing) {
                DB::table('app_settings')->where('id', $existing->id)->update($data);
            } else {
                $data['created_at'] = now();
                DB::table('app_settings')->insert($data);
            }
        }

        return redirect()->route('pengaturan.index', ['tab' => 'profil'])
            ->with('success', 'Profil informasi lingkungan RT berhasil diperbarui.');
    }

    /**
     * Tambah Master RT Baru
     */
    public function storeMasterRt(Request $request)
    {
        $this->ensureMasterRtsAndRwsExist();

        $request->validate([
            'nama_rt' => 'required|string|max:50',
        ]);

        $raw = trim($request->nama_rt);
        if (is_numeric($raw)) {
            $raw = 'RT ' . str_pad($raw, 2, '0', STR_PAD_LEFT);
        } elseif (!str_starts_with(strtoupper($raw), 'RT')) {
            $raw = 'RT ' . $raw;
        }

        MasterRt::firstOrCreate(['nama_rt' => $raw]);

        return redirect()->route('pengaturan.index', ['tab' => 'wilayah'])
            ->with('success', "{$raw} berhasil ditambahkan ke daftar RT.");
    }

    /**
     * Hapus Master RT
     */
    public function destroyMasterRt($id)
    {
        $this->ensureMasterRtsAndRwsExist();
        $rt = MasterRt::findOrFail($id);
        $name = $rt->nama_rt;
        $rt->delete();

        return redirect()->route('pengaturan.index', ['tab' => 'wilayah'])
            ->with('success', "{$name} berhasil dihapus dari daftar RT.");
    }

    /**
     * Tambah Master RW Baru
     */
    public function storeMasterRw(Request $request)
    {
        $this->ensureMasterRtsAndRwsExist();

        $request->validate([
            'nama_rw' => 'required|string|max:50',
        ]);

        $raw = trim($request->nama_rw);
        if (is_numeric($raw)) {
            $raw = 'RW ' . str_pad($raw, 2, '0', STR_PAD_LEFT);
        } elseif (!str_starts_with(strtoupper($raw), 'RW')) {
            $raw = 'RW ' . $raw;
        }

        MasterRw::firstOrCreate(['nama_rw' => $raw]);

        return redirect()->route('pengaturan.index', ['tab' => 'wilayah'])
            ->with('success', "{$raw} berhasil ditambahkan ke daftar RW.");
    }

    /**
     * Hapus Master RW
     */
    public function destroyMasterRw($id)
    {
        $this->ensureMasterRtsAndRwsExist();
        $rw = MasterRw::findOrFail($id);
        $name = $rw->nama_rw;
        $rw->delete();

        return redirect()->route('pengaturan.index', ['tab' => 'wilayah'])
            ->with('success', "{$name} berhasil dihapus dari daftar RW.");
    }

    /**
     * Tambah Master Blok Baru ke RT Tertentu
     */
    public function storeMasterBlok(Request $request)
    {
        $this->ensureMasterRtsAndRwsExist();

        $request->validate([
            'master_rt_id' => 'required|exists:master_rts,id',
            'nama_blok' => 'required|string|max:50',
        ], [
            'master_rt_id.required' => 'Pilih RT terlebih dahulu.',
            'master_rt_id.exists' => 'RT tidak valid.',
            'nama_blok.required' => 'Nama blok wajib diisi.',
        ]);

        $rt = MasterRt::findOrFail($request->master_rt_id);
        
        // Simpan langsung kode blok murni tanpa kata Blok (misal: E1, E13)
        $namaBlok = preg_replace('/^Blok\s+/i', '', trim($request->nama_blok));

        MasterBlok::firstOrCreate([
            'master_rt_id' => $rt->id,
            'nama_blok' => $namaBlok,
        ]);

        return redirect()->route('pengaturan.index', ['tab' => 'wilayah'])
            ->with('success', "{$namaBlok} berhasil ditambahkan ke {$rt->nama_rt}.");
    }

    /**
     * Hapus Master Blok
     */
    public function destroyMasterBlok($id)
    {
        $this->ensureMasterRtsAndRwsExist();
        $blok = MasterBlok::findOrFail($id);
        $namaBlok = $blok->nama_blok;
        $blok->delete();

        return redirect()->route('pengaturan.index', ['tab' => 'wilayah'])
            ->with('success', "{$namaBlok} berhasil dihapus.");
    }

    /**
     * Tambah Master Nomor Rumah ke dalam Blok
     */
    public function storeMasterRumah(Request $request)
    {
        $this->ensureMasterRtsAndRwsExist();

        $request->validate([
            'master_blok_id' => 'required|exists:master_bloks,id',
            'nomor_rumah' => 'required|string|max:1000',
        ], [
            'master_blok_id.required' => 'Pilih blok terlebih dahulu.',
            'master_blok_id.exists' => 'Blok tidak valid.',
            'nomor_rumah.required' => 'Nomor rumah wajib diisi.',
        ]);

        $blok = MasterBlok::findOrFail($request->master_blok_id);
        $items = array_filter(array_map('trim', preg_split('/[,\r\n]+/', $request->nomor_rumah)));

        $added = 0;
        foreach ($items as $rawNomor) {
            $nomorRumah = preg_replace_callback('/^(\d+)/', fn ($m) => str_pad($m[1], 2, '0', STR_PAD_LEFT), $rawNomor);
            $rumah = MasterRumah::firstOrCreate([
                'master_blok_id' => $blok->id,
                'nomor_rumah' => $nomorRumah,
            ]);
            if ($rumah->wasRecentlyCreated) {
                $added++;
            }
        }

        $msg = $added > 0
            ? "{$added} nomor rumah berhasil disimpan ke Blok {$blok->nama_blok}."
            : "Nomor rumah tersebut sudah ada di Blok {$blok->nama_blok}.";

        return redirect()->route('pengaturan.index', ['tab' => 'wilayah'])
            ->with('success', $msg);
    }

    /**
     * Hapus Master Nomor Rumah
     */
    public function destroyMasterRumah($id)
    {
        $this->ensureMasterRtsAndRwsExist();
        $rumah = MasterRumah::findOrFail($id);
        $nomorRumah = $rumah->nomor_rumah;
        $rumah->delete();

        return redirect()->route('pengaturan.index', ['tab' => 'wilayah'])
            ->with('success', "No. {$nomorRumah} berhasil dihapus.");
    }

    /**
     * Tambah Template Daftar Surat Baru
     */
    public function storeSuratTemplate(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'code' => 'required|string|max:30',
            'title' => 'required|string|max:191',
            'kop_header' => 'nullable|string',
            'opening_text' => 'nullable|string',
            'body_text' => 'nullable|string',
            'closing_text' => 'nullable|string',
            'visible_fields' => 'nullable|array',
            'rt_name' => 'nullable|string|max:120',
            'rw_name' => 'nullable|string|max:120',
            'city_name' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
        ]);

        SuratTemplate::create([
            'name' => $validated['name'],
            'code' => strtoupper(trim($validated['code'])),
            'title' => strtoupper(trim($validated['title'])),
            'kop_header' => $validated['kop_header'] ?? null,
            'opening_text' => $validated['opening_text'] ?? null,
            'body_text' => $validated['body_text'] ?? null,
            'closing_text' => $validated['closing_text'] ?? null,
            'visible_fields' => $request->input('visible_fields', []),
            'show_pemohon_ttd' => $request->boolean('show_pemohon_ttd'),
            'show_rt_ttd' => $request->boolean('show_rt_ttd'),
            'show_rw_ttd' => $request->boolean('show_rw_ttd'),
            'rt_name' => $validated['rt_name'] ?? null,
            'rw_name' => $validated['rw_name'] ?? null,
            'city_name' => $validated['city_name'] ?? 'Bekasi',
            'is_active' => true,
            'sort_order' => $validated['sort_order'] ?? (SuratTemplate::max('sort_order') + 1),
        ]);

        return redirect()->route('pengaturan.index', ['tab' => 'surat'])
            ->with('success', "Template surat '{$validated['name']}' berhasil ditambahkan.");
    }

    /**
     * Update Template Daftar Surat
     */
    public function updateSuratTemplate(Request $request, $id)
    {
        $template = SuratTemplate::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'code' => 'required|string|max:30',
            'title' => 'required|string|max:191',
            'kop_header' => 'nullable|string',
            'opening_text' => 'nullable|string',
            'body_text' => 'nullable|string',
            'closing_text' => 'nullable|string',
            'visible_fields' => 'nullable|array',
            'rt_name' => 'nullable|string|max:120',
            'rw_name' => 'nullable|string|max:120',
            'city_name' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
        ]);

        $template->update([
            'name' => $validated['name'],
            'code' => strtoupper(trim($validated['code'])),
            'title' => strtoupper(trim($validated['title'])),
            'kop_header' => $validated['kop_header'] ?? null,
            'opening_text' => $validated['opening_text'] ?? null,
            'body_text' => $validated['body_text'] ?? null,
            'closing_text' => $validated['closing_text'] ?? null,
            'visible_fields' => $request->input('visible_fields', []),
            'show_pemohon_ttd' => $request->boolean('show_pemohon_ttd'),
            'show_rt_ttd' => $request->boolean('show_rt_ttd'),
            'show_rw_ttd' => $request->boolean('show_rw_ttd'),
            'rt_name' => $validated['rt_name'] ?? null,
            'rw_name' => $validated['rw_name'] ?? null,
            'city_name' => $validated['city_name'] ?? 'Bekasi',
            'sort_order' => $validated['sort_order'] ?? $template->sort_order,
        ]);

        return redirect()->route('pengaturan.index', ['tab' => 'surat'])
            ->with('success', "Template surat '{$template->name}' berhasil diperbarui.");
    }

    /**
     * Toggle status aktif/nonaktif Template Surat
     */
    public function toggleSuratTemplate($id)
    {
        $template = SuratTemplate::findOrFail($id);
        $template->update(['is_active' => !$template->is_active]);

        $statusText = $template->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('pengaturan.index', ['tab' => 'surat'])
            ->with('success', "Template surat '{$template->name}' berhasil {$statusText}.");
    }

    /**
     * Hapus Template Surat
     */
    public function destroySuratTemplate($id)
    {
        $template = SuratTemplate::findOrFail($id);
        $name = $template->name;
        $template->delete();

        return redirect()->route('pengaturan.index', ['tab' => 'surat'])
            ->with('success', "Template surat '{$name}' berhasil dihapus.");
    }
}
