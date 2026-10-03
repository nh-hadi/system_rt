# Dokumentasi Struktur Database Sistem RT

Dokumen ini berisi spesifikasi skema database untuk **Sistem Manajemen RT** yang disesuaikan dengan seluruh tampilan antarmuka (UI/Views) yang telah dibangun.

---

## 🗺️ Ringkasan Relasi (ERD Summary)

```
[users] ──(1:1)──> [warga] ──(N:1)──> [kartu_keluarga]
  │                    │                    │
  ├──(1:N)──> [pengumuman]                  ├──(1:N)──> [pembayaran_iuran] <──(N:1)── [iuran]
  ├──(1:N)──> [riwayat_kas]                 │
  └──(1:N)──> [surat (Approved By)]         └──(1:N)──> [surat (Warga Pemohon)]
                       │
                       └──(1:1)──> [pengurus]
```

---

## 🔒 Data Sensitif & Enkripsi (PII Protection)

Untuk mematuhi **UU Perlindungan Data Pribadi (UU PDP)**, kolom berisikan informasi pribadi berikut wajib dienkripsi di level aplikasi (Laravel Model Casting `'encrypted'`):

| Tabel | Kolom | Alasan & Metode Enkripsi |
|---|---|---|
| `users` | `password` | **Hashed** (`bcrypt` / `argon2`) |
| `warga` | `nik` | **Encrypted** (`Crypt::encryptString` / Cast `'encrypted'`) - NIK KTP |
| `warga` | `phone` | **Encrypted** - Nomor Telepon / WA Warga |
| `kartu_keluarga` | `no_kk` | **Encrypted** - Nomor Kartu Keluarga (16 Digit) |

---

## 📋 Detail Tabel Database

### 1. Tabel `users` (Autentikasi & Akun Pengguna)
Digunakan untuk login ke dalam sistem bagi Pengurus maupun Warga.

| Nama Kolom | Tipe Data | Keterangan / Constraint |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `name` | `VARCHAR(255)` | Nama pengguna |
| `email` | `VARCHAR(255)` | Unique |
| `password` | `VARCHAR(255)` | Hashed password |
| `role` | `ENUM('Admin', 'Pengurus', 'Warga')` | Role hak akses (Default: `'Warga'`) |
| `warga_id` | `BIGINT UNSIGNED` | Foreign Key ke `warga.id` (Nullable) |
| `remember_token` | `VARCHAR(100)` | Token sesi login |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu diperbarui |

---

### 2. Tabel `kartu_keluarga` (Data KK & Domisili Rumah)
Menampung grup Kartu Keluarga (KK) dan informasi tempat tinggal beserta pemetaan wilayah Blok dan RT.

| Nama Kolom | Tipe Data | Keterangan / Constraint |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `residence_status` | `ENUM('Tetap', 'Kontrak')` | Status tempat tinggal (Rumah Sendiri / Kontrak) |
| `status_ekonomi` | `ENUM('Mampu', 'Kurang Mampu')` | Kategori status ekonomi warga (Default: `'Mampu'`) |
| `house_number` | `VARCHAR(50)` | Nomor rumah / Blok gabungan (misal: `Blok E4 No. 01`) |
| `blok` | `VARCHAR(50)` | Nama Blok rumah (misal: `E4`, `E10`, `E1a`) |
| `nomor_rumah` | `VARCHAR(50)` | Nomor fisik rumah (misal: `No. 01`, `No. 02`) |
| `rt` | `VARCHAR(20)` | Wilayah RT domisili (misal: `RT 02`, `RT 04`, `RT 05`) |
| `rw` | `VARCHAR(20)` | Wilayah RW induk (Default: `RW 09`) |
| `address` | `TEXT` | Alamat jalan & keterangan domisili |
| `rt_rw` | `VARCHAR(20)` | Label gabungan RT/RW (misal: `RT 02 / RW 09`) |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu diperbarui |

---

### 3. Tabel `warga` (Data Penduduk & Anggota Keluarga)
Menampung seluruh data individu warga dan hubungannya dalam Kartu Keluarga.

| Nama Kolom | Tipe Data | Keterangan / Constraint |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `kartu_keluarga_id` | `BIGINT UNSIGNED` | Foreign Key ke `kartu_keluarga.id` |
| `nik` | `VARCHAR(16)` | Unique, 16 digit NIK KTP |
| `name` | `VARCHAR(255)` | Nama lengkap beserta gelar |
| `gender` | `ENUM('L', 'P')` | Laki-laki / Perempuan |
| `birthdate` | `DATE` | Tanggal lahir |
| `religion` | `VARCHAR(50)` | Islam, Kristen, Katolik, Hindu, Buddha, Khonghucu |
| `job` | `VARCHAR(100)` | Pekerjaan utama |
| `phone` | `VARCHAR(20)` | Nomor telepon / WhatsApp |
| `blok` | `VARCHAR(50)` | Kode blok rumah warga (misal: `E4`, `E10`, `E1a`) |
| `nomor_rumah` | `VARCHAR(50)` | Nomor fisik rumah warga (misal: `No. 01`, `No. 02`) |
| `rt` | `VARCHAR(20)` | Wilayah RT warga (misal: `RT 02`, `RT 04`, `RT 05`) |
| `rw` | `VARCHAR(20)` | Wilayah RW warga (Default: `RW 09`) |
| `relation` | `ENUM('Kepala Keluarga', 'Istri', 'Anak', 'Orang Tua', 'Lainnya')` | Hubungan dalam keluarga |
| `photo` | `VARCHAR(255)` | Path file foto formal |
| `is_head_of_family`| `BOOLEAN` | `true` jika Kepala Keluarga |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu diperbarui |

---

### 4. Tabel `pengurus` (Struktur Organisasi & Pejabat RT)
Menampung anggota warga yang menjabat sebagai pengurus eksekutif RT.

| Nama Kolom | Tipe Data | Keterangan / Constraint |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `warga_id` | `BIGINT UNSIGNED` | Foreign Key ke `warga.id` |
| `position` | `VARCHAR(100)` | Jabatan (Ketua RT, Sekretaris, Bendahara, Keamanan, Humas) |
| `period_start` | `YEAR` | Tahun mulai masa bakti (misal: `2026`) |
| `period_end` | `YEAR` | Tahun selesai masa bakti (misal: `2029`) |
| `sk_number` | `VARCHAR(100)` | Nomor SK Pengurus RT |
| `status` | `ENUM('Aktif', 'Demisioner')` | Status keaktifan (Default: `'Aktif'`) |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu diperbarui |

---

### 5. Tabel `iuran` (Program & Jenis Iuran RT)
Master data untuk jenis/program iuran warga (Kebersihan, Keamanan, Kas, dll).

| Nama Kolom | Tipe Data | Keterangan / Constraint |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `title` | `VARCHAR(255)` | Nama program iuran (misal: `Iuran Kebersihan & Sampah`) |
| `type` | `ENUM('Bulanan', 'Mingguan', 'Harian', 'Insidental')` | Frekuensi / jenis iuran |
| `amount` | `DECIMAL(12,2)` | Nominal per KK (misal: `50000.00`) |
| `description` | `TEXT` | Rincian peruntukan dana iuran |
| `status` | `ENUM('Aktif', 'Nonaktif')` | Status program iuran (Default: `'Aktif'`) |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu diperbarui |

---

### 6. Tabel `pembayaran_iuran` (Transaksi Iuran Warga)
Catatan transaksi pembayaran iuran tiap Kartu Keluarga (dipicu oleh Kepala Keluarga / Domisili Rumah).

| Nama Kolom | Tipe Data | Keterangan / Constraint |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `iuran_id` | `BIGINT UNSIGNED` | Foreign Key ke `iuran.id` |
| `kartu_keluarga_id` | `BIGINT UNSIGNED` | Foreign Key ke `kartu_keluarga.id` (Pemilik beban iuran) |
| `warga_id` | `BIGINT UNSIGNED` | Foreign Key ke `warga.id` (Warga/Kepala Keluarga yang membayar) |
| `amount_paid` | `DECIMAL(12,2)` | Jumlah dana yang dibayarkan |
| `period_month` | `VARCHAR(20)` | Periode bulan/tahun (misal: `September 2026`) |
| `payment_date` | `DATE` | Tanggal pembayaran dilakukan |
| `payment_method` | `ENUM('Cash', 'Transfer', 'QRIS')` | Metode pembayaran |
| `proof_file` | `VARCHAR(255)` | Upload file bukti transfer (Nullable) |
| `status` | `ENUM('Lunas', 'Pending', 'Belum Lunas')` | Status verifikasi (Default: `'Lunas'`) |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu diperbarui |

---

### 7. Tabel `riwayat_kas` (Buku Kas & Transaksi Keuangan RT)
Pencatatan arus kas masuk (pemasukan) dan kas keluar (pengeluaran) RT.

| Nama Kolom | Tipe Data | Keterangan / Constraint |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `type` | `ENUM('Pemasukan', 'Pengeluaran')` | Jenis transaksi kas |
| `category` | `VARCHAR(100)` | Kategori (Iuran Warga, Donasi, Operasional, Perbaikan, Acara RT) |
| `amount` | `DECIMAL(12,2)` | Nominal transaksi kas |
| `transaction_date` | `DATE` | Tanggal transaksi kas |
| `description` | `TEXT` | Rincian keperluan / sumber dana |
| `iuran_payment_id` | `BIGINT UNSIGNED` | Foreign Key ke `pembayaran_iuran.id` (Nullable) |
| `proof_file` | `VARCHAR(255)` | File nota / kuitansi fisik (Nullable) |
| `created_by` | `BIGINT UNSIGNED` | Foreign Key ke `users.id` (Pengurus pencatat) |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu diperbarui |

---

### 8. Tabel `pengumuman` (Informasi & Acara Warga)
Pengumuman dan kegiatan RT yang dipublikasikan ke warga.

| Nama Kolom | Tipe Data | Keterangan / Constraint |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `title` | `VARCHAR(255)` | Judul pengumuman |
| `category` | `ENUM('Penting', 'Kerja Bakti', 'Rapat', 'Informasi')` | Kategori pengumuman |
| `content` | `TEXT` | Isi pesan / pengumuman lengkap |
| `event_date` | `DATETIME` | Tanggal & waktu acara (Nullable) |
| `attachment` | `VARCHAR(255)` | Lampiran file / banner pengumuman (Nullable) |
| `is_pinned` | `BOOLEAN` | `true` jika disematkan di atas (Default: `false`) |
| `author_id` | `BIGINT UNSIGNED` | Foreign Key ke `users.id` (Pengurus pembuat) |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu diperbarui |

---

### 9. Tabel `surat` (Layanan Surat Pengantar RT)
Pengajuan permohonan surat pengantar dari warga ke Pengurus RT.

| Nama Kolom | Tipe Data | Keterangan / Constraint |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `letter_number` | `VARCHAR(100)` | Nomor resmi surat pengantar (Generated otomatis saat disetujui) |
| `warga_id` | `BIGINT UNSIGNED` | Foreign Key ke `warga.id` (Warga pemohon) |
| `type` | `ENUM('Surat Pengantar KTP / KK', 'Surat Keterangan Domisili', 'Surat Pengantar SKCK', 'Surat Keterangan Usaha (SKU)', 'Lainnya')` | Jenis permohonan surat |
| `reason` | `TEXT` | Keperluan / alasan pembuatan surat |
| `request_date` | `DATE` | Tanggal pengajuan surat |
| `status` | `ENUM('Menunggu', 'Disetujui', 'Ditolak', 'Selesai')` | Status pengajuan (Default: `'Menunggu'`) |
| `rejection_reason` | `TEXT` | Catatan penolakan jika ditolak (Nullable) |
| `approved_by` | `BIGINT UNSIGNED` | Foreign Key ke `users.id` (Pengurus penandatangan, Nullable) |
| `pdf_path` | `VARCHAR(255)` | Path simpan file PDF terbit (Nullable) |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu diperbarui |

---

### 10. Tabel `master_rts` (Daftar Rukun Tetangga)
Master data wilayah RT dalam lingkungan perumahan.

| Nama Kolom | Tipe Data | Keterangan / Constraint |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `nama_rt` | `VARCHAR(50)` | Nama RT (Unique, misal: `RT 02`, `RT 04`, `RT 05`) |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu diperbarui |

---

### 11. Tabel `master_bloks` (Daftar Blok Rumah per RT)
Master data blok perumahan yang dinaungi oleh masing-masing RT (sesuai Cluster Orchid E):

| Nama Kolom | Tipe Data | Keterangan / Constraint |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `master_rt_id` | `BIGINT UNSIGNED` | Foreign Key ke `master_rts.id` |
| `nama_blok` | `VARCHAR(50)` | Kode blok rumah murni (misal: `E4`, `E10`, `E1a`) |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu diperbarui |

#### 🗺️ Data Pemetaan Blok per RT (Cluster Orchid E):
- **RT 02**: `E4`, `E5`, `E6`, `E7`, `E8`, `E9`
- **RT 04**: `E10`, `E11`, `E12`, `E13`
- **RT 05**: `E1a`, `E1b`, `E2a`, `E2b`, `E3b`, `E14`

