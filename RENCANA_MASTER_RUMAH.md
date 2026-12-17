# Rencana: Master Rumah & Penagihan Iuran Berbasis Hunian

Dokumen perencanaan untuk memisahkan **objek tagihan (rumah)** dari **penanggung jawab (warga/KK)**, sehingga iuran rumah yang dihuni, disewakan, atau kosong bisa ditagih ke pihak yang benar dan mulai pada periode yang benar.

> [!IMPORTANT]
> Keputusan inti: **iuran tidak lagi menempel pada Kartu Keluarga**, tetapi pada **Rumah** (unit) dan **Hunian** (periode siapa yang menempati). KK tetap menjadi identitas penanggung jawab.

---

## 1. Masalah yang Diselesaikan

| # | Kondisi nyata | Kondisi sistem sekarang | Akibat |
|---|---|---|---|
| 1 | 1 warga punya 3 rumah (1 dihuni, 2 disewakan) | 1 KK = 1 baris tagihan | 2 rumah lain tidak tertagih / tertagih dobel |
| 2 | Rumah sewa tidak ada penyewa | Tidak ada konsep "rumah kosong" | Tagihan penuh atau tidak ada tagihan sama sekali |
| 3 | Rumah kosong hanya bayar 50% | Tarif hanya 1 angka di `iurans.amount` | Tidak bisa beda tarif per status hunian |
| 4 | Penyewa baru masuk Maret 2027 | `billing_start_date` ada di KK, bukan di hunian | Tunggakan 2021–2026 ikut dibebankan ke penyewa |
| 5 | Tunggakan rumah sewa milik pemilik lama | Semua pembayaran per `kartu_keluarga_id` | Tunggakan pemilik tidak bisa dipisah dari penyewa |
| 6 | Warga Non Reguler tarifnya beda | `status_ekonomi` hanya kategori, tidak memengaruhi tarif | Tarif khusus tidak otomatis |
| 7 | Pemilik pindah domisili, rumah disewakan | Klaim rumah = `blok` + `nomor_rumah` di KK | Rumah tidak punya identitas mandiri, rawan duplikat |

**Bukti duplikasi saat ini**: `kartu_keluargas` sudah punya 2 baris dengan `blok = E5` dan `nomor_rumah = null` (total 20 KK), sehingga identitas rumah belum unik dan belum bisa dijadikan acuan tagihan.

---

## 2. Prinsip Desain

1. **Rumah adalah entitas tetap**, warga adalah penghuni yang berganti.
2. **Tagihan lahir dari Rumah + Periode**, bukan dari KK.
3. **Penanggung jawab ditentukan oleh Hunian aktif** pada periode tersebut.
4. **Tunggakan menempel pada periode hunian**, bukan pada orang yang kebetulan sedang tinggal.
5. **Tarif dihitung berlapis**: tarif dasar program × faktor status hunian × faktor kategori warga.

---

## 3. Model Data Baru

```mermaid
erDiagram
    MASTER_RT ||--o{ MASTER_BLOK : "punya"
    MASTER_BLOK ||--o{ MASTER_RUMAH : "punya"
    MASTER_RUMAH ||--o{ HUNIAN : "riwayat huni"
    KARTU_KELUARGA ||--o{ HUNIAN : "menempati"
    MASTER_RUMAH ||--o{ TAGIHAN_IURAN : "ditagihkan"
    HUNIAN ||--o{ TAGIHAN_IURAN : "penanggung jawab"
    IURAN ||--o{ TAGIHAN_IURAN : "program"
    TAGIHAN_IURAN ||--o{ PEMBAYARAN_IURAN : "dibayar"
```

### 3.1 `master_rumahs` (baru) — identitas unit rumah

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | PK |
| `kode_rumah` | string(50) unik | Kanonik, mis. `E05-01` — **kunci tunggal rumah** |
| `master_blok_id` | FK | Relasi ke `master_bloks` |
| `blok` | string(50) | Snapshot kode blok (E5) |
| `nomor_rumah` | string(50) | Nomor fisik |
| `rt`, `rw` | string(20) | Snapshot wilayah |
| `status_kepemilikan` | enum(`Milik`,`Sewa`,`Kosong`) | Status legal unit |
| `pemilik_kk_id` | FK nullable ke `kartu_keluargas` | Pemilik (penanggung jawab tunggakan lama) |
| `is_aktif` | boolean | Nonaktif untuk unit yang tidak dipakai |
| `catatan` | text nullable | |

### 3.2 `hunians` (baru) — riwayat siapa menempati, kapan

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | PK |
| `master_rumah_id` | FK | Rumah yang ditempati |
| `kartu_keluarga_id` | FK nullable | Penghuni (KK). Null = rumah kosong |
| `peran_penghuni` | enum(`Pemilik`,`Penyewa`,`Kosong`) | Menentukan tarif & penanggung jawab |
| `tanggal_mulai` | date | **Awal kewajiban iuran hunian ini** |
| `tanggal_selesai` | date nullable | Null = masih aktif |
| `status_hunian` | enum(`Aktif`,`Selesai`,`Batal`) | Audit |
| `catatan` | text nullable | |

Aturan: **satu rumah hanya boleh punya satu hunian `Aktif`** (validasi di service, bukan hanya DB).

> [!NOTE]
> `billing_start_date` yang sudah ada di `kartu_keluargas` tetap dipertahankan sebagai default, tetapi untuk penagihan baru acuannya `hunians.tanggal_mulai`.

### 3.3 `iuran_tarif_rules` (baru) — tarif berlapis

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | PK |
| `iuran_id` | FK | Program iuran |
| `peran_penghuni` | enum(`Pemilik`,`Penyewa`,`Kosong`,`Semua`) | null = berlaku semua |
| `kategori_warga` | enum(`Regular`,`Non Reguler`,`Semua`) | Pemetaan dari `status_ekonomi` |
| `persentase` | decimal(5,2) | 100, 50, 75, dst |
| `nominal_fixed` | decimal(12,2) nullable | Override nominal, menang atas persentase |
| `prioritas` | int | Rule paling spesifik menang (kategori+peran > peran > semua) |

### 3.4 `tagihan_iurans` (baru) — lembar tagihan per rumah per periode

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | PK |
| `iuran_id` | FK | Program |
| `master_rumah_id` | FK | Objek tagihan |
| `hunian_id` | FK nullable | Snapshot penanggung jawab periode tersebut |
| `kartu_keluarga_id` | FK nullable | Denormalisasi untuk query cepat |
| `periode` | string(20) | `Maret 2027` (kanonik) |
| `periode_year`, `periode_month` | int | Untuk filter & index |
| `tarif_dasar`, `persentase`, `nominal` | decimal | Hasil perhitungan, disimpan sebagai snapshot |
| `status` | enum(`Belum Lunas`,`Cicilan`,`Pending`,`Lunas`,`Ditolak`,`Bebas`) | `Bebas` untuk rumah yang belum wajib |
| `sumber` | enum(`Otomatis`,`Manual`) | |

Unique index: `(iuran_id, master_rumah_id, periode_year, periode_month)` — mencegah tagihan dobel.

### 3.5 Perubahan `pembayaran_iurans`

Tambah kolom: `master_rumah_id` (FK nullable), `tagihan_iuran_id` (FK nullable). `kartu_keluarga_id` tetap disimpan sebagai jejak pembayar, tetapi **penentuan tunggakan memakai `tagihan_iurans`**.

---

## 4. Aturan Bisnis Penagihan

### 4.1 Resolusi tarif

```mermaid
flowchart TD
    A["Tagihan periode X untuk Rumah R"] --> B{"Ada hunian aktif?"}
    B -- tidak --> C["Peran = Kosong"]
    B -- ya --> D["Peran = Pemilik / Penyewa"]
    C --> E["Cari rule: peran Kosong + kategori Rumah"]
    D --> F["Cari rule: peran + kategori KK penghuni"]
    E --> G["Prioritas tertinggi menang"]
    F --> G
    G --> H{"nominal_fixed ada?"}
    H -- ya --> I["Pakai nominal fixed"]
    H -- tidak --> J["tarif_dasar x persentase"]
    I --> K["Simpan snapshot ke tagihan_iurans"]
    J --> K
```

Contoh konfigurasi:

| Program | Peran | Kategori | Persentase |
|---|---|---|---|
| Iuran Kebersihan | Semua | Regular | 100% |
| Iuran Kebersihan | Semua | Non Reguler | 50% |
| Iuran Kebersihan | Kosong | Regular | 50% |
| Iuran Keamanan | Semua | Semua | 100% |

### 4.2 Siapa yang menanggung tunggakan

> [!CAUTION]
> Ini aturan paling penting: **tunggakan mengikuti hunian tempat tunggakan itu lahir**, bukan hunian terbaru.

- Tunggakan periode saat rumah dihuni pemilik → tetap milik **pemilik** (`hunian_id` lama), tidak pindah ke penyewa.
- Penyewa baru mulai Maret 2027 → status `Belum Wajib` untuk semua periode sebelum `tanggal_mulai`, sehingga tidak pernah muncul sebagai tunggakan penyewa.
- Rumah disewakan tapi kosong → tagihan 50% dibebankan pada **pemilik** sebagai peran `Kosong`.
- Pemilik pindah tapi masih punya tunggakan → tunggakan tetap di baris pemilik; saat penyewa masuk, sistem membuat baris tagihan baru mulai bulan penyewa.

### 4.3 Perpindahan penghuni di tengah bulan

- Kebijakan default: **bulan penuh dibebankan ke penghuni yang menempati pada tanggal 1**.
- Jika `tanggal_mulai` > tanggal 1, tagihan bulan tersebut dibebankan ke peran sebelumnya (pemilik/kosong).
- Kebijakan ini disimpan sebagai setting agar bisa diubah ke prorata.

### 4.4 Generasi tagihan

- Perintah `php artisan iuran:generate {periode}` membuat baris `tagihan_iurans` untuk semua rumah aktif.
- Idempoten: pakai unique index + `updateOrCreate` sehingga aman dijalankan ulang.
- Bisa dijadwalkan di `routes/console.php`, atau tombol "Generate Tagihan" di menu iuran.

---

## 5. Rencana Menu: Master Rumah

Menu baru `master_rumah` (kategori **Kependudukan**), permission terpisah agar bisa diberikan ke admin/pengurus tertentu.

| Halaman | Isi |
|---|---|
| `/master-rumah` | Tabel rumah: kode, blok, no, RT, status, penghuni aktif, tunggakan |
| `/master-rumah/create` | Form unit rumah baru |
| `/master-rumah/{id}` | Detail + riwayat hunian + riwayat tagihan per tahun |
| `/master-rumah/{id}/hunian` | Form "Mutasi Penghuni": pilih KK, peran, tanggal mulai, tutup hunian lama |
| `/master-rumah/import` | Opsional: import CSV dari data KK lama |

Aksi penting di detail rumah:
- **Mutasi Penghuni** (tutup hunian lama → buka hunian baru, set `tanggal_mulai`)
- **Kosongkan Rumah** (hunian baru dengan `kartu_keluarga_id = null`, peran `Kosong`)
- **Set Pemilik** (pindahkan `pemilik_kk_id` tanpa mengubah riwayat hunian)
- **Lihat Tunggakan** (dikelompokkan per hunian/penanggung jawab)

Sidebar [sidebar.blade.php](file:///c:/laragon/www/system_rt/resources/views/layouts/sidebar.blade.php) ditambah entri setelah "Data Warga", dan `RolePermission::getSystemMenus()` ditambah key `master_rumah`.

---

## 6. Dampak ke Modul yang Sudah Ada

| File | Perubahan |
|---|---|
| [PortalWargaController::tagihan](file:///c:/laragon/www/system_rt/app/Http/Controllers/PortalWargaController.php) | Sumber tunggakan dari `tagihan_iurans` milik semua rumah tempat KK menjadi penghuni aktif **atau** pemilik yang punya tunggakan. |
| [IuranAllocationService](file:///c:/laragon/www/system_rt/app/Services/IuranAllocationService.php) | `getMonthlySummaryForKk` / `outstandingPeriodsForKk` diganti versi berbasis rumah (`...ForRumah`) agar matriks status memakai hunian, bukan KK. |
| [IuranController::show](file:///c:/laragon/www/system_rt/app/Http/Controllers/IuranController.php#L91-L208) | Baris matriks menjadi **per rumah**, kolom tetap 12 bulan; filter kategori memakai kategori KK penghuni saat ini. |
| [WargaController](file:///c:/laragon/www/system_rt/app/Http/Controllers/WargaController.php) | Form KK tidak lagi menentukan `blok`/`nomor_rumah` sebagai identitas tunggal; dipindahkan atau disinkronkan dari master rumah. |
| [RiwayatKasController](file:///c:/laragon/www/system_rt/app/Http/Controllers/RiwayatKasController.php) | Rekap status warga dikelompokkan per rumah (bukan per KK). |
| Kartu Iuran PDF | Judul kartu menjadi "Kartu Iuran Rumah" dengan daftar hunian + tagihan per periode. |

> [!NOTE]
> `kartu_keluargas.blok` dan `nomor_rumah` **tidak dihapus** pada fase awal. Dipertahankan sebagai snapshot agar fitur lama tidak rusak, dengan sinkronisasi satu arah dari master rumah.

---

## 7. Strategi Migrasi Data

1. Buat `master_rumahs` dari pasangan unik `(blok, nomor_rumah)` yang ada. Untuk KK dengan `nomor_rumah` null (mis. `E5`, `E6`, `E7`), dibuatkan nomor sementara lalu diberi flag `perlu_verifikasi`.
2. Untuk setiap KK yang punya rumah: buat `hunians` awal dengan `peran_penghuni = Pemilik` dan `tanggal_mulai` = `kartu_keluargas.billing_start_date` (jika ada) atau `created_at`.
3. Buat rule tarif default: Semua+Regular 100%, Semua+Non Reguler 50%, Kosong+Semua 50% — angka bisa diubah pengurus.
4. Backfill `tagihan_iurans` **hanya untuk periode berjalan dan ke depan**. Periode historis tetap dibaca dari `pembayaran_iurans` lama agar laporan tidak berubah.
5. Setelah verifikasi, `kartu_keluargas` hanya menyimpan data kependudukan.

---

## 8. Tahapan Implementasi

### Fase 1 — Fondasi data (tanpa mengubah UI lama)
- [ ] Migration `master_rumahs`, `hunians`, `iuran_tarif_rules`, `tagihan_iurans` + kolom baru di `pembayaran_iurans`.
- [ ] Model + relasi + scope (`Hunian::aktif()`, `MasterRumah::penghuniAktif()`).
- [ ] Seeder rule tarif default.
- [ ] Command migrasi data dari KK → rumah/hunian.
- **Selesai bila**: data 20 KK terpetakan ke rumah tanpa kehilangan data, dan `php artisan migrate` bersih.

### Fase 2 — Service penagihan
- [ ] `RumahBillingService::tarifUntuk(rumah, hunian, iuran)`.
- [ ] `RumahBillingService::generateForPeriod($iuran, $year, $month)` idempoten.
- [ ] `RumahBillingService::outstandingForRumah()` dan `outstandingForKk()`.
- [ ] Unit test: tarif kosong 50%, non reguler 50%, tunggakan tidak berpindah penghuni, generate dua kali tidak dobel.
- **Selesai bila**: semua skenario di bagian 4 lolos test.

### Fase 3 — Menu Master Rumah
- [ ] Controller + route + permission `master_rumah`.
- [ ] List, create, detail, mutasi penghuni, kosongkan rumah.
- [ ] Sidebar + `RolePermission::getSystemMenus()`.
- **Selesai bila**: pengurus bisa memindahkan penghuni dan sistem menampilkan periode mulai dengan benar.

### Fase 4 — Integrasi portal warga & iuran pengurus
- [ ] Portal warga membaca `tagihan_iurans` (semua rumah yang menjadi tanggungannya).
- [ ] Matriks iuran pengurus per rumah + filter kategori.
- [ ] Alokasi pembayaran & kuitansi memakai `tagihan_iuran_id`.
- [ ] Kartu iuran PDF per rumah.
- **Selesai bila**: penyewa baru tidak melihat tunggakan lama, pemilik tetap melihat tunggakannya.

### Fase 5 — Otomasi & penyelesaian
- [ ] Scheduler generate tagihan bulanan.
- [ ] Notifikasi tagihan baru ke penanggung jawab.
- [ ] Audit log perubahan hunian.
- [ ] Hapus/bersihkan `billing_start_date` di KK bila sudah tidak dipakai.

---

## 9. Skenario Uji Wajib

| Skenario | Ekspektasi |
|---|---|
| Warga A punya 3 rumah (1 dihuni, 2 kosong) | 1 tagihan 100% + 2 tagihan 50% atas nama pemilik |
| Rumah sewa kosong 6 bulan | 6 tagihan 50%, penanggung jawab pemilik |
| Penyewa masuk Maret 2027 | Tagihan penyewa mulai Maret 2027; Jan–Feb 2027 tetap tanggungan pemilik/kosong |
| Tunggakan 2021 di rumah sewa | Tetap tercatat pada hunian 2021 (pemilik), tidak muncul di portal penyewa |
| Penyewa Non Reguler | Tarif = dasar × 50% (rule kategori) |
| Generate tagihan 2× untuk periode sama | Tidak ada duplikat |
| Penyewa keluar 15 Juni, penyewa baru 20 Juni | Juni dibebankan ke penghuni 1 Juni sesuai kebijakan |

---

## 10. Risiko & Mitigasi

| Risiko | Mitigasi |
|---|---|
| Data rumah lama tidak lengkap (`nomor_rumah` null) | Buat kode sementara + flag verifikasi, jangan blokir migrasi |
| Laporan keuangan historis berubah | Historis tetap dari `pembayaran_iurans`; `tagihan_iurans` hanya periode baru |
| Double tagihan saat generate ulang | Unique index `(iuran, rumah, year, month)` |
| Pengurus salah memilih penanggung jawab | Konfirmasi + tampilkan preview periode sebelum simpan; audit log |
| Kategori Non Reguler dianggap "gratis" | Rule default 50% (bukan 0), dapat diubah eksplisit |

---

## 11. Keputusan yang Perlu Dikonfirmasi

1. **Batas pembebanan bulan berjalan**: bulan penuh ke penghuni tanggal 1, atau prorata per hari?
2. **Rumah kosong**: 50% dari tarif dasar, atau nominal tetap per status?
3. **Batas tunggakan pemilik**: apakah sistem memblokir sewa baru bila tunggakan lama belum lunas, atau hanya memberi peringatan?
4. **Satu rumah lebih dari satu penyewa (kontrakan kamar)**: perlu sub-unit atau cukup satu penanggung jawab?
5. **Sumber tarif Non Reguler**: 50% dari iuran yang sama, atau program iuran terpisah?
