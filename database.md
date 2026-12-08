# 📐 DOKUMENTASI ARSITEKTUR & KAMUS RELASI BASIS DATA (RnD DATA DICTIONARY)
**Sistem Informasi Manajemen RT Digital (Sistem RT)**  
*Dokumen Spesifikasi Teknis & Relasional Database Engine (MySQL / MariaDB)*

---

## 1. 🗺️ Diagram Relasi Entitas Global (ERD Matrix & Cardinality)

```
                    ┌─────────────────────────┐
                    │      app_settings       │ (Global Config)
                    └─────────────────────────┘
                                 │
  ┌──────────────────────────────┼──────────────────────────────┐
  │                              │                              │
  ▼                              ▼                              ▼
┌──────────────┐         ┌──────────────┐         ┌──────────────┐
│  master_rws  │         │  master_rts  │──(1:N)─>│ master_bloks │
└──────────────┘         └──────────────┘         └──────────────┘
                                 │
                                (1:N)
                                 │
                                 ▼
                    ┌─────────────────────────┐
                    │     kartu_keluargas     │
                    └─────────────────────────┘
                       │ 1                   │ 1
                       │                     │
                      (1:N)                 (1:N)
                       │                     │
                       ▼ N                   ▼ N
┌──────────────┐    ┌─────────────────────────┐    ┌─────────────────────────┐
│    users     │───>│         wargas          │    │    pembayaran_iurans    │<──(N:1)── ┌──────────────┐
└──────────────┘(1:1)└─────────────────────────┘    └─────────────────────────┘          │    iurans    │
  │ 1       │ 1        │ 1                ▲            │ 1                               └──────────────┘
  │         │          │                  │           (1:1/N:1)
 (1:N)     (1:N)      (1:1)               │            │
  │         │          │                  │            ▼
  │         │          ▼                  │         ┌─────────────────────────┐
  │         │       ┌──────────────┐      │         │       riwayat_kas       │
  │         │       │  penguruses  │      │         └─────────────────────────┘
  │         │       └──────────────┘      │                    │ 1
  │         │                             │                   (N:1)
  │         │                             │                    │
  │         │       ┌──────────────┐      │                    ▼
  │         └──────>│    surats    │──────┘ 1 (Pemohon)     ┌──────────────┐
  │(Penandatangan)  └──────────────┘                        │    users     │ (Pencatat)
  │                                                         └──────────────┘
  ├──────(1:N)─────>┌──────────────┐
  │                 │ pengumumans  │
  ├──────(1:N)─────>┌──────────────┐
  │                 │   messages   │<──(N:1)── [pembayaran_iurans]
  ├──────(1:N)─────>┌──────────────┐
  │                 │app_notificat.│
  └──────(1:N)─────>┌──────────────┐
                    │login_activit.│
```

---

## 2. 📑 Ringkasan Relasi Antar Tabel (Foreign Key Reference Matrix)

| Tabel Sumber (Child) | Kolom FK | Tabel Tujuan (Parent) | Kolom Target (PK) | Hubungan (Kardinalitas) | Aksi On Delete | Keterangan Bisnis |
| :--- | :--- | :--- | :--- | :---: | :--- | :--- |
| `users` | `warga_id` | `wargas` | `id` | 1 : 1 (Nullable) | `SET NULL` | Akun login warga tertaut ke profil data kependudukan |
| `wargas` | `kartu_keluarga_id` | `kartu_keluargas` | `id` | N : 1 | `CASCADE` | Setiap individu warga terdaftar dalam 1 Kartu Keluarga |
| `penguruses` | `warga_id` | `wargas` | `id` | 1 : 1 | `CASCADE` | Pengurus RT wajib merupakan warga resmi terdaftar |
| `pembayaran_iurans` | `iuran_id` | `iurans` | `id` | N : 1 | `CASCADE` | Program iuran yang ditagihkan |
| `pembayaran_iurans` | `kartu_keluarga_id` | `kartu_keluargas` | `id` | N : 1 | `CASCADE` | Beban tagihan iuran ditujukan ke satu unit KK / Rumah |
| `pembayaran_iurans` | `warga_id` | `wargas` | `id` | N : 1 (Nullable) | `SET NULL` | Anggota keluarga/kepala keluarga yang mengeksekusi bayar |
| `pembayaran_iurans` | `verified_by` | `users` | `id` | N : 1 (Nullable) | `SET NULL` | Pengurus / Bendahara yang memverifikasi transaksi |
| `riwayat_kas` | `iuran_payment_id` | `pembayaran_iurans`| `id` | 1 : 1 (Nullable) | `SET NULL` | Referensi transaksi jika uang kas bersumber dari iuran |
| `riwayat_kas` | `created_by` | `users` | `id` | N : 1 (Nullable) | `SET NULL` | User pengurus yang menginput mutasi kas |
| `surats` | `warga_id` | `wargas` | `id` | N : 1 | `CASCADE` | Warga yang mengajukan surat pengantar |
| `surats` | `approved_by` | `users` | `id` | N : 1 (Nullable) | `SET NULL` | Ketua RT / Pengurus penandatangan surat |
| `pengumumans` | `author_id` | `users` | `id` | N : 1 (Nullable) | `SET NULL` | Pengurus pembuat pengumuman |
| `messages` | `sender_id` | `users` | `id` | N : 1 | `CASCADE` | Pengguna pengirim pesan / notifikasi sistem |
| `messages` | `recipient_id` | `users` | `id` | N : 1 (Nullable) | `SET NULL` | Pengguna penerima pesan |
| `messages` | `parent_id` | `messages` | `id` | N : 1 (Nullable) | `CASCADE` | Thread induk untuk struktur balasan pesan |
| `messages` | `pembayaran_iuran_id`| `pembayaran_iurans`| `id` | N : 1 (Nullable) | `SET NULL` | Tautan audit chat terhadap pembayaran iuran |
| `app_notifications`| `user_id` | `users` | `id` | N : 1 (Nullable) | `CASCADE` | Pengguna penerima notifikasi popover |
| `login_activities` | `user_id` | `users` | `id` | N : 1 (Nullable) | `SET NULL` | Akun user yang melakukan percobaan autentikasi |
| `master_bloks` | `master_rt_id` | `master_rts` | `id` | N : 1 | `CASCADE` | Pemetaan kode blok hunian ke nomor RT |

---

## 3. 🔒 Standar Keamanan Data Pribadi (UU PDP Compliance & Enkripsi)

| Tabel | Nama Kolom | Tipe Simpan di DB | Lapisan Enkripsi / Hashing | Deskripsi & Regulasi |
| :--- | :--- | :--- | :--- | :--- |
| `users` | `password` | `VARCHAR(255)` | `bcrypt` / `argon2id` | Password login pengguna ter-hash satu arah |
| `wargas` | `nik` | `VARCHAR(255)` / `TEXT` | `AES-256-CBC` (Laravel Model Cast `'encrypted'`) | NIK KTP Warga (Data Sensitif Kependudukan) |
| `wargas` | `phone` | `VARCHAR(255)` / `TEXT` | `AES-256-CBC` (Laravel Model Cast `'encrypted'`) | Nomor Kontak Pribadi / WhatsApp Warga |
| `kartu_keluargas` | `address` | `TEXT` | Plaintext / Sanitized | Alamat detail domisili fisik warga |

---

## 4. 📚 Kamus Data Lengkap (Data Dictionary Per Tabel)

### 4.1. Tabel `users` (Manajemen Autentikasi & Akun)
*Menyimpan akun login seluruh pengguna (Pengurus RT, Administrator, dan Warga).*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Pengguna |
| `name` | `VARCHAR(255)` | ❌ No | - | - | Nama lengkap akun pengguna |
| `email` | `VARCHAR(255)` | ❌ No | - | **UNIQUE** | Email unik untuk login |
| `password` | `VARCHAR(255)` | ❌ No | - | - | Hash kata sandi akun |
| `role` | `VARCHAR(50)` | ❌ No | `'Warga'` | **INDEX** | Role akses (`Admin`, `Super Admin`, `Ketua RT`, `Sekretaris`, `Bendahara`, `Warga`, dll) |
| `warga_id` | `BIGINT UNSIGNED` | ✔️ Yes | `NULL` | **FK, INDEX** | Foreign key ke `wargas.id` jika akun milik warga |
| `blok` | `VARCHAR(50)` | ✔️ Yes | `NULL` | **INDEX** | Kode blok rumah (misal: `E4`, `E10`) |
| `nomor_rumah` | `VARCHAR(50)` | ✔️ Yes | `NULL` | - | Nomor fisik rumah (misal: `01`, `12A`) |
| `rt` | `VARCHAR(20)` | ✔️ Yes | `'02'` | - | Wilayah RT akun (misal: `02`) |
| `rw` | `VARCHAR(20)` | ✔️ Yes | `'09'` | - | Wilayah RW akun (misal: `09`) |
| `remember_token` | `VARCHAR(100)` | ✔️ Yes | `NULL` | - | Token sesi persistent login |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan record |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan record |

---

### 4.2. Tabel `kartu_keluargas` (Data Rumah & Kartu Keluarga)
*Menyimpan entitas Kartu Keluarga (KK) dan unit fisik domisili rumah.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Kartu Keluarga |
| `residence_status` | `ENUM('Tetap', 'Kontrak')` | ❌ No | `'Tetap'` | - | Status kepemilikan domisili rumah |
| `status_ekonomi` | `ENUM('Mampu', 'Kurang Mampu')` | ❌ No | `'Mampu'` | **INDEX** | Klasifikasi sosial-ekonomi bantuan warga |
| `house_number` | `VARCHAR(50)` | ✔️ Yes | `NULL` | **INDEX** | Label gabungan (misal: `E4 No. 01`) |
| `blok` | `VARCHAR(50)` | ✔️ Yes | `NULL` | **INDEX** | Blok murni (misal: `E4`, `E10`) |
| `nomor_rumah` | `VARCHAR(50)` | ✔️ Yes | `NULL` | - | Nomor rumah murni (misal: `01`) |
| `rt` | `VARCHAR(20)` | ✔️ Yes | `'02'` | **INDEX** | Nomor RT domisili (misal: `02`, `04`) |
| `rw` | `VARCHAR(20)` | ✔️ Yes | `'09'` | - | Nomor RW induk (misal: `09`) |
| `rt_rw` | `VARCHAR(20)` | ✔️ Yes | `'RT 02 / RW 09'` | **INDEX** | Label format RT/RW |
| `address` | `TEXT` | ✔️ Yes | `NULL` | - | Alamat jalan detail / catatan domisili |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.3. Tabel `wargas` (Data Pokok Penduduk)
*Menyimpan data seluruh individu warga di lingkungan RT.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Individu Warga |
| `kartu_keluarga_id` | `BIGINT UNSIGNED` | ❌ No | - | **FK, INDEX** | Foreign key ke `kartu_keluargas.id` |
| `nik` | `VARCHAR(255)` | ❌ No | - | **INDEX** | Nomor Induk Kependudukan (16 digit terenkripsi) |
| `name` | `VARCHAR(255)` | ❌ No | - | **INDEX** | Nama lengkap warga |
| `gender` | `ENUM('L', 'P')` | ❌ No | `'L'` | - | Jenis kelamin (L: Laki-laki, P: Perempuan) |
| `birthplace` | `VARCHAR(100)` | ✔️ Yes | `NULL` | - | Tempat kelahiran |
| `birthdate` | `DATE` | ❌ No | - | - | Tanggal lahir |
| `religion` | `VARCHAR(50)` | ❌ No | `'Islam'` | - | Agama warga |
| `job` | `VARCHAR(100)` | ❌ No | `'Karyawan Swasta'`| - | Pekerjaan / Profesi utama |
| `phone` | `VARCHAR(255)` | ✔️ Yes | `NULL` | - | Nomor telepon / WhatsApp (terenkripsi) |
| `blok` | `VARCHAR(50)` | ✔️ Yes | `NULL` | **INDEX** | Kode blok hunian |
| `nomor_rumah` | `VARCHAR(50)` | ✔️ Yes | `NULL` | - | Nomor fisik rumah |
| `rt` | `VARCHAR(20)` | ✔️ Yes | `'02'` | **INDEX** | Wilayah RT |
| `rw` | `VARCHAR(20)` | ✔️ Yes | `'09'` | - | Wilayah RW |
| `relation` | `VARCHAR(50)` | ❌ No | `'Kepala Keluarga'`| - | Hubungan keluarga (`Kepala Keluarga`, `Istri`, `Anak`, `Orang Tua`, dll) |
| `photo` | `VARCHAR(255)` | ✔️ Yes | `NULL` | - | Path file pasfoto formal |
| `is_head_of_family` | `TINYINT(1)` | ❌ No | `0` | **INDEX** | `1` jika menjabat Kepala Keluarga dalam KK |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.4. Tabel `penguruses` (Struktur Organisasi & Pejabat RT)
*Menyimpan data warga yang memegang mandat kepengurusan RT.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Pengurus |
| `warga_id` | `BIGINT UNSIGNED` | ❌ No | - | **FK, INDEX** | Foreign key ke `wargas.id` |
| `position` | `VARCHAR(100)` | ❌ No | - | - | Jabatan (`Ketua RT`, `Sekretaris`, `Bendahara`, `Seksi Keamanan`, dll) |
| `rt` | `VARCHAR(20)` | ✔️ Yes | `'02'` | - | Wilayah mandat RT |
| `period_start` | `YEAR` | ❌ No | - | - | Tahun mulai masa jabatan |
| `period_end` | `YEAR` | ❌ No | - | - | Tahun berakhir masa jabatan |
| `sk_number` | `VARCHAR(100)` | ✔️ Yes | `NULL` | - | Nomor Surat Keputusan (SK) Pengangkatan |
| `status` | `ENUM('Aktif', 'Demisioner')` | ❌ No | `'Aktif'` | **INDEX** | Status keaktifan kepengurusan |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.5. Tabel `iurans` (Master Jenis & Program Iuran)
*Master program tagihan iuran rutin dan insidental warga.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Program Iuran |
| `title` | `VARCHAR(255)` | ❌ No | - | - | Nama program iuran (misal: `Iuran Kebersihan & Keamanan`) |
| `type` | `ENUM('Bulanan', 'Mingguan', 'Harian', 'Insidental')` | ❌ No | `'Bulanan'` | - | Frekuensi penarikan iuran |
| `amount` | `DECIMAL(12,2)` | ❌ No | `0.00` | - | Tarif nominal iuran per KK |
| `description` | `TEXT` | ✔️ Yes | `NULL` | - | Deskripsi peruntukan iuran |
| `status` | `ENUM('Aktif', 'Nonaktif')` | ❌ No | `'Aktif'` | **INDEX** | Status penagihan program |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.6. Tabel `pembayaran_iurans` (Buku Pembayaran & Setoran Iuran Warga)
*Catatan transaksi pembayaran iuran warga per KK/bulan.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Pembayaran Iuran |
| `iuran_id` | `BIGINT UNSIGNED` | ❌ No | - | **FK, INDEX** | Foreign key ke `iurans.id` |
| `kartu_keluarga_id` | `BIGINT UNSIGNED` | ❌ No | - | **FK, INDEX** | Foreign key ke `kartu_keluargas.id` (Beban KK) |
| `warga_id` | `BIGINT UNSIGNED` | ✔️ Yes | `NULL` | **FK, INDEX** | Foreign key ke `wargas.id` (Penyetor) |
| `amount_paid` | `DECIMAL(12,2)` | ❌ No | `0.00` | - | Nominal uang yang dibayarkan |
| `period_month` | `VARCHAR(50)` | ❌ No | - | **INDEX** | Periode tagihan (misal: `Oktober 2026`) |
| `payment_date` | `DATE` | ❌ No | - | **INDEX** | Tanggal transaksi pembayaran |
| `payment_method` | `ENUM('Cash', 'Transfer', 'QRIS')` | ❌ No | `'Cash'` | - | Metode pembayaran |
| `proof_file` | `VARCHAR(255)` | ✔️ Yes | `NULL` | - | Path file gambar struk/bukti transfer |
| `note` | `TEXT` | ✔️ Yes | `NULL` | - | Catatan khusus dari warga / penyetor |
| `status` | `ENUM('Lunas', 'Pending', 'Belum Lunas', 'Ditolak')` | ❌ No | `'Lunas'` | **INDEX** | Status verifikasi transaksi |
| `verified_by` | `BIGINT UNSIGNED` | ✔️ Yes | `NULL` | **FK** | Foreign key ke `users.id` yang memverifikasi |
| `verified_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Waktu verifikasi lunas |
| `rejection_reason` | `TEXT` | ✔️ Yes | `NULL` | - | Alasan jika pembayaran ditolak |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.7. Tabel `riwayat_kas` (Buku Kas Umum & Mutasi Keuangan RT)
*Buku kas besar keuangan RT untuk pemasukan dan pengeluaran.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Mutasi Kas |
| `type` | `ENUM('Pemasukan', 'Pengeluaran')` | ❌ No | - | **INDEX** | Jenis arus kas |
| `category` | `VARCHAR(100)` | ❌ No | - | **INDEX** | Kategori transaksi kas |
| `amount` | `DECIMAL(12,2)` | ❌ No | `0.00` | - | Nominal uang mutasi |
| `transaction_date` | `DATE` | ❌ No | - | **INDEX** | Tanggal transaksi kas |
| `description` | `TEXT` | ✔️ Yes | `NULL` | - | Deskripsi rincian penggunaan/penerimaan dana |
| `iuran_payment_id` | `BIGINT UNSIGNED` | ✔️ Yes | `NULL` | **FK, INDEX** | Foreign key ke `pembayaran_iurans.id` jika otomatis dari iuran |
| `proof_file` | `VARCHAR(255)` | ✔️ Yes | `NULL` | - | Path file nota fisik / kuitansi pengeluaran |
| `created_by` | `BIGINT UNSIGNED` | ✔️ Yes | `NULL` | **FK** | Foreign key ke `users.id` pencatat transaksi |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.8. Tabel `surats` (Layanan Persuratan Mandiri Warga)
*Pengajuan dan penerbitan surat pengantar RT resmi.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Surat |
| `letter_number` | `VARCHAR(100)` | ✔️ Yes | `NULL` | **INDEX** | Nomor resmi surat pengantar (misal: `015/RT.02/X/2026`) |
| `warga_id` | `BIGINT UNSIGNED` | ❌ No | - | **FK, INDEX** | Foreign key ke `wargas.id` (Pemohon) |
| `type` | `VARCHAR(100)` | ❌ No | - | - | Jenis surat pengantar |
| `reason` | `TEXT` | ❌ No | - | - | Keperluan / tujuan pembuatan surat |
| `request_date` | `DATE` | ❌ No | - | **INDEX** | Tanggal diajukan oleh warga |
| `status` | `ENUM('Menunggu', 'Disetujui', 'Ditolak', 'Selesai')` | ❌ No | `'Menunggu'` | **INDEX** | Status persetujuan pengurus |
| `rejection_reason` | `TEXT` | ✔️ Yes | `NULL` | - | Catatan alasan penolakan surat |
| `approved_by` | `BIGINT UNSIGNED` | ✔️ Yes | `NULL` | **FK** | Foreign key ke `users.id` penandatangan |
| `pdf_path` | `VARCHAR(255)` | ✔️ Yes | `NULL` | - | Path file PDF yang digenerate |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.9. Tabel `pengumumans` (Papan Informasi & Pengumuman RT)
*Publikasi agenda, rapat, kerja bakti, dan berita RT.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Pengumuman |
| `title` | `VARCHAR(255)` | ❌ No | - | - | Judul pengumuman |
| `category` | `ENUM('Penting', 'Kerja Bakti', 'Rapat', 'Informasi')` | ❌ No | `'Informasi'` | **INDEX** | Kategori pengumuman |
| `content` | `TEXT` | ❌ No | - | - | Isi pengumuman lengkap |
| `event_date` | `DATETIME` | ✔️ Yes | `NULL` | - | Tanggal pelaksanaan acara |
| `attachment` | `VARCHAR(255)` | ✔️ Yes | `NULL` | - | File banner / lampiran gambar |
| `is_pinned` | `TINYINT(1)` | ❌ No | `0` | **INDEX** | `1` jika disematkan di posisi teratas |
| `author_id` | `BIGINT UNSIGNED` | ✔️ Yes | `NULL` | **FK** | Foreign key ke `users.id` pembuat pengumuman |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.10. Tabel `messages` (Pusat Pesan, Aspirasi & Audit Chat Transaksi)
*Layanan komunikasi dua arah, aspirasi warga, dan log konfirmasi transaksi.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Pesan |
| `sender_id` | `BIGINT UNSIGNED` | ❌ No | - | **FK, INDEX** | Foreign key ke `users.id` pengirim |
| `recipient_id` | `BIGINT UNSIGNED` | ✔️ Yes | `NULL` | **FK, INDEX** | Foreign key ke `users.id` penerima |
| `recipient_role` | `ENUM('Individu', 'Semua Warga', 'Semua Pengurus')` | ❌ No | `'Individu'` | **INDEX** | Target cakupan pesan |
| `category` | `ENUM('Aspirasi', 'Keluhan', 'Pertanyaan', 'Iuran', 'Administrasi', 'Umum')` | ❌ No | `'Umum'` | **INDEX** | Kategori percakapan |
| `subject` | `VARCHAR(255)` | ❌ No | - | - | Subjek percakapan |
| `body` | `TEXT` | ❌ No | - | - | Isi pesan teks |
| `attachment` | `VARCHAR(255)` | ✔️ Yes | `NULL` | - | Path file lampiran |
| `message_type` | `VARCHAR(50)` | ❌ No | `'text'` | **INDEX** | Tipe pesan (`text`, `iuran_submission`, `iuran_verification`, `iuran_rejection`) |
| `meta_data` | `JSON` | ✔️ Yes | `NULL` | - | Payload detail metadata kuitansi / approval |
| `is_read` | `TINYINT(1)` | ❌ No | `0` | **INDEX** | Status telah dibaca |
| `read_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Waktu pesan dibaca |
| `parent_id` | `BIGINT UNSIGNED` | ✔️ Yes | `NULL` | **FK** | Foreign key ke `messages.id` (Induk balasan) |
| `pembayaran_iuran_id`| `BIGINT UNSIGNED`| ✔️ Yes | `NULL` | **FK, INDEX** | Foreign key ke `pembayaran_iurans.id` |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.11. Tabel `app_notifications` (Notifikasi Popover & Push Internal)
*Daftar lonceng notifikasi pengguna sistem.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Notifikasi |
| `user_id` | `BIGINT UNSIGNED` | ✔️ Yes | `NULL` | **FK, INDEX** | Penerima notifikasi spesifik |
| `target_role` | `ENUM('Admin', 'Pengurus', 'Warga', 'Semua')`| ✔️ Yes | `NULL` | **INDEX** | Notifikasi broadcast role |
| `type` | `VARCHAR(50)` | ❌ No | `'pesan'` | **INDEX** | Tipe notifikasi (`iuran`, `surat`, `pengumuman`, `keamanan`) |
| `title` | `VARCHAR(255)` | ❌ No | - | - | Judul notifikasi |
| `message` | `TEXT` | ❌ No | - | - | Ringkasan pesan notifikasi |
| `icon` | `VARCHAR(100)` | ❌ No | `'fas fa-bell'`| - | Kelas icon FontAwesome |
| `action_url` | `VARCHAR(255)` | ✔️ Yes | `NULL` | - | URL redirect saat diklik |
| `is_read` | `TINYINT(1)` | ❌ No | `0` | **INDEX** | Status dibaca |
| `read_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Waktu dibaca |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.12. Tabel `payment_methods` (Master Channel Rekening & Pembayaran RT)
*Daftar nomor rekening bank, QRIS, dan dompet kas penerimaan RT.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Metode Pembayaran |
| `category` | `VARCHAR(50)` | ❌ No | `'Bank'` | - | Kategori channel (`Bank`, `QRIS`, `E-Wallet`, `Tunai`) |
| `name` | `VARCHAR(100)` | ❌ No | - | - | Nama rekening / QRIS (misal: `Bank BCA RT 02`) |
| `code` | `VARCHAR(30)` | ✔️ Yes | `NULL` | - | Kode bank (`BCA`, `MANDIRI`, `BRI`, `QRIS`) |
| `account_number` | `VARCHAR(100)` | ✔️ Yes | `NULL` | - | Nomor rekening / No HP virtual |
| `account_name` | `VARCHAR(150)` | ✔️ Yes | `NULL` | - | Nama pemilik rekening (a.n Kas RT 02) |
| `qr_image` | `VARCHAR(255)` | ✔️ Yes | `NULL` | - | File barcode QRIS statis/dinamis |
| `instructions` | `TEXT` | ✔️ Yes | `NULL` | - | Panduan tata cara transfer bagi warga |
| `is_active` | `TINYINT(1)` | ❌ No | `1` | **INDEX** | `1` jika aktif dapat dipilih warga |
| `order_num` | `INT` | ❌ No | `0` | - | Urutan urutan tampil di UI |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.13. Tabel `role_permissions` (Access Control List & Matrix Menu)
*Konfigurasi hak akses menu dinamis untuk masing-masing role.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Unik Rule |
| `role` | `VARCHAR(50)` | ❌ No | - | **UNIQUE** | Identifier role unik (`Ketua RT`, `Bendahara`, `Warga`) |
| `display_name` | `VARCHAR(100)` | ❌ No | - | - | Nama gelar role di antarmuka |
| `description` | `VARCHAR(255)` | ✔️ Yes | `NULL` | - | Deskripsi wewenang role |
| `permissions` | `JSON` | ✔️ Yes | `NULL` | - | Array JSON berisi daftar menu slug yang diizinkan |
| `is_system` | `TINYINT(1)` | ❌ No | `0` | - | `1` jika role bawaan sistem yang tidak boleh dihapus |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.14. Tabel `app_settings` (Konfigurasi Global Profil Lingkungan RT)
*Data identitas lingkungan RT untuk kop surat dan pengaturan umum.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Pengaturan |
| `rt_number` | `VARCHAR(10)` | ❌ No | `'02'` | - | Nomor RT aktif |
| `rw_number` | `VARCHAR(10)` | ❌ No | `'09'` | - | Nomor RW induk |
| `ketua_name` | `VARCHAR(100)` | ❌ No | - | - | Nama lengkap Ketua RT menjabat |
| `phone` | `VARCHAR(30)` | ❌ No | - | - | Nomor hotline / kontak sekretariat RT |
| `address` | `VARCHAR(255)` | ✔️ Yes | - | - | Alamat fisik kantor sekretariat RT |
| `kelurahan` | `VARCHAR(100)` | ❌ No | - | - | Nama Desa / Kelurahan |
| `kecamatan` | `VARCHAR(100)` | ❌ No | - | - | Nama Kecamatan |
| `kota_kabupaten` | `VARCHAR(100)` | ❌ No | - | - | Nama Kabupaten / Kota |
| `provinsi` | `VARCHAR(100)` | ❌ No | - | - | Nama Provinsi |
| `notes` | `VARCHAR(255)` | ✔️ Yes | - | - | Moto / Slogan lingkungan RT |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Timestamp pembaruan |

---

### 4.15. Tabel `master_rts`, `master_rws`, & `master_bloks` (Master Wilayah Teritorial)

#### A. Tabel `master_rts`
| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID RT |
| `nama_rt` | `VARCHAR(50)` | ❌ No | - | **UNIQUE** | Kode RT (misal: `RT 02`, `RT 04`) |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Dibuat |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Diperbarui |

#### B. Tabel `master_rws`
| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID RW |
| `nama_rw` | `VARCHAR(50)` | ❌ No | - | **UNIQUE** | Kode RW (misal: `RW 09`) |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Dibuat |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Diperbarui |

#### C. Tabel `master_bloks`
| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Blok |
| `master_rt_id` | `BIGINT UNSIGNED` | ❌ No | - | **FK, INDEX** | Foreign key ke `master_rts.id` |
| `nama_blok` | `VARCHAR(50)` | ❌ No | - | - | Kode Blok murni (misal: `E4`, `E10`, `E1a`) |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Dibuat |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Diperbarui |

---

### 4.16. Tabel `login_activities` (Audit Trail Keamanan & Percobaan Login)
*Log pengawasan keamanan, honeypot, bot detector, dan brute-force prevention.*

| Nama Kolom | Tipe Data | Nullable | Default | Indeks / Kunci | Keterangan & Aturan Bisnis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | ❌ No | Auto | **PRIMARY** | ID Log Keamanan |
| `user_id` | `BIGINT UNSIGNED` | ✔️ Yes | `NULL` | **FK, INDEX** | Foreign key ke `users.id` jika teridentifikasi |
| `email` | `VARCHAR(255)` | ✔️ Yes | `NULL` | **INDEX** | Email yang dicoba diinputkan |
| `ip_address` | `VARCHAR(45)` | ✔️ Yes | `NULL` | **INDEX** | IP Address klien (IPv4 / IPv6) |
| `user_agent` | `TEXT` | ✔️ Yes | `NULL` | - | Raw string User Agent browser |
| `status` | `ENUM('SUCCESS', 'FAILED_CREDENTIALS', 'RATE_LIMITED', 'BOT_DETECTED', 'CAPTCHA_FAILED')` | ❌ No | `'FAILED_CREDENTIALS'` | **INDEX** | Status audit percobaan login |
| `failure_reason` | `VARCHAR(255)` | ✔️ Yes | `NULL` | - | Detail penyebab kegagalan |
| `device_info` | `VARCHAR(255)` | ✔️ Yes | `NULL` | - | Tipe perangkat klien |
| `attempted_at` | `TIMESTAMP` | ❌ No | `CURRENT_TIMESTAMP` | **INDEX** | Waktu percobaan dilakukan |
| `created_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Dibuat |
| `updated_at` | `TIMESTAMP` | ✔️ Yes | `NULL` | - | Diperbarui |

---

## 5. ⚡ Indeks Performa Database (Optimization Indexes)

Untuk menjamin kueri tetap cepat (< 50ms) pada volume data besar:

```sql
-- Indeks Mutasi Kas & Laporan Bulanan
ALTER TABLE riwayat_kas ADD INDEX idx_kas_type_date (type, transaction_date);
ALTER TABLE riwayat_kas ADD INDEX idx_kas_category (category);

-- Indeks Verifikasi Pembayaran Iuran
ALTER TABLE pembayaran_iurans ADD INDEX idx_pem_status_period (status, period_month);
ALTER TABLE pembayaran_iurans ADD INDEX idx_pem_date (payment_date);

-- Indeks Kependudukan & Wilayah KK
ALTER TABLE kartu_keluargas ADD INDEX idx_kk_house_number (house_number);
ALTER TABLE kartu_keluargas ADD INDEX idx_kk_rt_rw (rt, rw);
ALTER TABLE wargas ADD INDEX idx_warga_kk_head (kartu_keluarga_id, is_head_of_family);

-- Indeks Audit Keamanan & Notifikasi
ALTER TABLE login_activities ADD INDEX idx_login_ip_status (ip_address, status);
ALTER TABLE app_notifications ADD INDEX idx_notif_user_unread (user_id, is_read);
```
