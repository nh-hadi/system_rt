# 🏡 Sistem Informasi Manajemen RT (Sistem RT)
> **Platform Digital Tata Kelola Kependudukan, Keuangan, dan Layanan Mandiri Warga RT 02 / RW 09 Cluster Orchid E – Harvest City.**

---

## 📖 Tentang Aplikasi

**Sistem RT** adalah platform aplikasi web terpadu yang dirancang untuk mendigitalkan administrasi rukun tetangga secara modern, transparan, dan efisien. Sistem ini menyediakan dua antarmuka utama:
1. **Panel Manajemen Pengurus & Super Admin**: Untuk pengelolaan data warga, keuangan/kas, verifikasi pembayaran, administrasi surat, dan hak akses.
2. **Portal Warga (Layanan Mandiri)**: Untuk memudahkan warga melihat tagihan iuran, melakukan konfirmasi pembayaran, mengajukan surat pengantar, menyampaikan aspirasi, serta melihat KTP/Kartu Digital (KTW).

---

## 🖥️ Daftar Menu & Penjelasan Tampilan Antarmuka

Berikut adalah rincian lengkap seluruh tampilan halaman, modul, dan fitur yang tersedia dalam aplikasi:

---

### 1. 🔐 Modul Autentikasi & Keamanan Pengguna
* **Halaman Login (`/login`)**:
  - Masuk menggunakan NIK / Username dan Password.
  - Dilengkapi fitur keamanan **Captcha Matematika Dinamis** dan tombol *refresh captcha*.
  - Menampilkan *Welcome Toast Notification* saat berhasil masuk.
* **Halaman Registrasi Warga (`/register`)**:
  - Formulir pendaftaran mandiri warga baru (Nama, NIK, No. KK, Alamat, No. HP, No. Rumah/Blok, Password).
  - Verifikasi otomatis atau manual oleh pengurus RT.
* **Fitur Auto-Logout Inactivity (5 Menit)**:
  - Perlindungan otomatis yang mengeluarkan sesi jika tidak ada aktivitas selama 5 menit, dengan modal peringatan hitung mundur 30 detik.
* **Fitur Switch Mode Tampilan (`/switch-mode/{mode}`)**:
  - Tombol di topbar bagi Pengurus & Admin untuk beralih secara instan antara **Mode Pengurus** (Panel Admin) dan **Mode Warga** (Portal Mandiri).

---

### 2. 📊 Dashboard Utama RT (`/dashboard`)
Tampilan pusat eksekutif bagi pengurus RT dengan analitik visual lengkap:
* **Kartu Ringkasan Kependudukan**: Total Jiwa (Warga), Total Kepala Keluarga (KK), Warga Mampu, dan Warga Kurang Mampu.
* **Kartu Saldo & Keuangan Real-Time**: Saldo Kas Aktif, Total Pemasukan Kas, Total Pengeluaran Kas, dan Saldo Rekening Kas Bank.
* **Grafik Pemasukan vs Pengeluaran**: Visualisasi diagram batang bulanan untuk memantau tren arus kas kas RT.
* **Diagram Lingkaran Kependudukan**: Komposisi jenis kelamin (Laki-laki / Perempuan) dan status domisili (Tetap / Kontrak).
* **Rekapitulasi Tunggakan Iuran**: Daftar warga yang memiliki tunggakan iuran aktif dengan nominal total.
* **Feed Aktivitas & Log Terbaru**: Pemantauan transaksi dan aktivitas sistem terkini.

---

### 3. 🌐 Portal Warga (Layanan Mandiri) (`/portal-warga`)
Tampilan beranda ramah pengguna (*user-friendly*) khusus warga RT:
* **Header Personal & Sapaan Waktu**: Sapaan dinamis (Pagi, Siang, Sore, Malam) dengan nama warga dan unit rumah.
* **Status Iuran & Notifikasi Tagihan**: Kartu ringkasan status pembayaran iuran bulan berjalan (Lunas / Menunggu Pembayaran).
* **Menu Cepat (*Quick Actions*)**:
  - 💳 **Bayar Tagihan Iuran**
  - 📝 **Ajukan Surat Pengantar**
  - 💬 **Tulis Aspirasi / Pesan RT**
  - 🪪 **Lihat Kartu Digital (KTW)**
* **Banner Pengumuman & Agenda RT Terkini**: Berita penting dan pengumuman yang disematkan (*pinned*) oleh pengurus.

---

### 4. 🪪 Profil Akun Saya & Kartu Digital KTW (`/portal-warga/profil`)
* **Header Profil Pengguna**: Menampilkan Avatar/Foto Profil, Status Verifikasi, No. Rumah, RT/RW, dan tombol *Chat AI RT*.
* **Kartu Digital KTW (Kartu Tanda Warga Premier Edition)**:
  - Kartu identitas warga digital eksklusif berwarna hitam & emas (*Smart Resident ID*) lengkap dengan QR Code, No. Unit Rumah, dan tombol **Cetak KTW**.
* **Tab Biodata Lengkap**: Rincian data kependudukan resmi (NIK, Nama KTP, Jenis Kelamin, Agama, Pekerjaan, Status Hubungan).
* **Tab Keluarga Saya**: Daftar seluruh anggota keluarga dalam 1 Kartu Keluarga, dengan tombol **Tambah Anggota Keluarga Mandiri**.
* **Tab Edit Data & Ganti Foto Profil**: Pembaruan nomor telepon WhatsApp, alamat, dan unggah pasfoto.
* **Tab Keamanan Akun**: Form penggantian kata sandi / password akun.

---

### 5. 👥 Data Warga & Kartu Keluarga (`/warga`)
* **Halaman Daftar Warga (`/warga`)**:
  - **Banner Hero & Mini Stats**: Total KK, Total Jiwa, Warga Mampu & Kurang Mampu.
  - **Toolbar Pencarian & Filter Cepat**: Pencarian instan (Nama, NIK, Alamat) dengan tombol reset cepat serta filter kategori (*Semua, Mampu, Kurang Mampu, Tetap, Kontrak*).
  - **Smart Family ID Cards (Mobile & Desktop Responsive)**:
    - Informasi Kepala Keluarga & NIK.
    - Status Rumah (Tetap / Kontrak) & Status Ekonomi (Mampu / Kurang Mampu).
    - Tumpukan Avatar (*Avatar Stack*) anggota keluarga.
    - Akordeon rincian anggota keluarga yang dapat dibuka-tutup.
    - Tombol aksi ramah sentuhan (*Touch-Friendly*): **Cetak Kartu Iuran 1 Tahun (PDF)**, **Lihat Detail KK**, **Edit Data**, dan **Hapus KK**.
* **Halaman Tambah KK Baru (`/warga/create`)**: Registrasi kepala keluarga baru beserta pasfoto, pemilihan RT/RW, dan alamat lengkap.
* **Halaman Detail KK (`/warga/show/{id}`)**:
  - Banner informasi KK dan kartu metrik lengkap.
  - Panel **Status & Tunggakan Iuran KK** dengan tombol langsung pencatatan bayar.
  - Grid kartu seluruh anggota keluarga dengan kontak **WhatsApp langsung** (`https://wa.me/...`), data pekerjaan, agama, dan tombol edit/hapus per anggota.
* **Halaman Tambah Anggota Keluarga (`/warga/add-member/{id}`)**: Penambahan anggota keluarga (Istri, Anak, Orang Tua, Famili Lain) ke dalam KK tertentu.
* **Halaman Edit Warga (`/warga/edit/{id}`)**: Pembaruan biodata warga dan kepala keluarga.
* **Cetak Kartu Pembayaran Iuran PDF (`/warga/kartu-iuran-pdf/{id}`)**: Format PDF kartu iuran tahunan resmi siap cetak untuk arsip warga.

---

### 6. 🛡️ Pengurus RT & Bagan Organisasi (`/pengurus`)
* **Daftar Pengurus RT (`/pengurus`)**:
  - Menampilkan daftar pengurus aktif (Ketua RT, Wakil, Sekretaris, Bendahara, Seksi Keamanan, Humas, Kerohanian, dll.).
  - Informasi kontak WhatsApp, periode jabatan, dan status keaktifan.
  - Fitur Tambah Pengurus, Edit Pengurus, dan Hapus Pengurus.
* **Bagan Kepengurusan RT (`/bagan-pengurus` atau `/pengurus/bagan`)**:
  - Tampilan pohon struktur organisasi (*Organizational Hierarchy Tree*) interaktif dengan foto, nama, dan jabatan kepengurusan RT.

---

### 7. 💳 Keuangan & Tagihan Iuran RT (`/iuran`)
* **Daftar Tagihan Iuran (`/iuran`)**:
  - Manajemen jenis tagihan: Iuran Wajib Bulanan, Iuran Sampah & Keamanan, Iuran Khusus PHBI / 17 Agustus.
  - Indikator total target penagihan, total dana terkumpul, dan persentase lunas.
* **Buat Tagihan Baru (`/iuran/create`)**: Pembuatan tagihan masal ke seluruh KK atau kategori warga tertentu.
* **Detail & Verifikasi Iuran (`/iuran/show/{id}`)**:
  - Rincian status pembayaran seluruh warga (Lunas, Belum Bayar, Menunggu Verifikasi).
  - Pemeriksaan bukti transfer pembayaran warga (gambar resi bank / QRIS).
  - Tombol aksi verifikasi: **Setujui (Approve)** atau **Tolak (Reject)** dengan alasan penolakan.
* **Pencatatan Pembayaran Manual**: Input pembayaran tunai langsung di tempat oleh Bendahara RT.

---

### 8. 🧾 Tagihan Saya & Kuitansi Pembayaran (`/tagihan-saya`)
* **Daftar Tagihan Pribadi**: Daftar seluruh iuran yang dibebankan kepada KK pengguna yang sedang login.
* **Modal Bayar Iuran**:
  - Informasi rekening bank & QRIS resmi RT tujuan transfer.
  - Form unggah bukti transfer pembayaran dan catatan pembayaran.
* **Kuitansi Digital PDF (`/portal-warga/kuitansi/{id}`)**: Bukti tanda terima pembayaran iuran resmi dengan stempel digital RT yang dapat diunduh/dicetak.

---

### 9. 📈 Riwayat Kas & Laporan Keuangan (`/riwayat-kas`)
* **Buku Kas Umum Digital (`/riwayat-kas`)**:
  - Pencatatan Pemasukan & Pengeluaran Kas RT (Tanggal, Kategori, Nominal, Keterangan, Bukti Nota/Struk).
  - Saldo berjalan (*running balance*) otomatis.
* **Fitur Cetak Dokumen Laporan (PDF)**:
  - 📄 **Cetak PDF Buku Kas Umum**: Laporan keuangan lengkap periode tertentu.
  - 📊 **Cetak PDF Rekap Pendapatan Iuran**: Rincian pendapatan iuran per kategori.
  - 📋 **Cetak PDF Status Pembayaran Warga**: Rekapitulasi status pembayaran seluruh warga RT.

---

### 10. 📢 Pengumuman & Agenda RT (`/pengumuman`)
* **Daftar Pengumuman**: Daftar berita, edaran resmi, jadwal kerja bakti, dan rapat warga.
* **Fitur Sematkan (*Pin Pengumuman*)**: Menempatkan pengumuman prioritas di bagian teratas portal warga.
* **Form Buat & Edit Pengumuman**: Dukungan lampiran gambar/banner dan teks format lengkap.

---

### 11. ✉️ Layanan Surat Pengantar RT Online (`/surat`)
* **Pengajuan Surat Baru (`/surat/create`)**:
  - Warga dapat memilih jenis surat:
    - *Surat Pengantar KTP / KK*
    - *Surat Keterangan Domisili*
    - *Surat Keterangan Catatan Kepolisian (SKCK)*
    - *Surat Keterangan Usaha (SKU)*
    - *Surat Keterangan Belum Menikah*
    - *Surat Keterangan Tidak Mampu (SKTM)*
    - *Surat Keterangan Kematian / Kelahiran*
    - *Surat Pengantar Pindah Domisili*
  - Input keperluan surat dan lampiran pendukung.
* **Daftar & Verifikasi Surat (`/surat`)**:
  - Pengurus dapat meninjau pengajuan surat, menyetujui (*Approve*), atau menolak (*Reject*).
* **Cetak Surat Pengantar Resmi (`/surat/print/{id}`)**:
  - Cetak otomatis format surat resmi dengan **Kop Surat RT 02 / RW 09 Cluster Orchid E**, nomor surat otomatis, QR Code verifikasi, dan kolom tanda tangan Ketua RT.

---

### 12. 💬 Pesan & Aspirasi Lingkungan (`/pesan`)
* **Kanal Aspirasi Warga**: Warga dapat menyampaikan saran, kritik, aduan fasilitas umum (lampu jalan mati, sampah, keamanan, dll.).
* **Utas Percakapan (*Thread Conversation*)**: Fitur balas pesan dua arah antara pengurus RT dan warga secara terstruktur dan terdokumentasi.

---

### 13. 🔔 Pusat Notifikasi Terpadu (`/notifikasi`)
* **Badge Notifikasi Real-Time**: Ikon lonceng interaktif di topbar dengan jumlah notifikasi belum dibaca.
* **Aksi Cepat dari Notifikasi**:
  - Verifikasi langsung bukti transfer iuran.
  - Verifikasi akun registrasi warga baru.
  - Pemberitahuan status pengajuan surat dan balasan pesan.
* **Tandai Semua Sudah Dibaca & Hapus Riwayat Notifikasi**.

---

### 14. ⚙️ Pengaturan Bank & Profil RT (`/pengaturan`)
* **Profil Wilayah RT**: Pengaturan nama cluster, nomor RT & RW, alamat sekretariat, kontak resmi, dan logo perumahan.
* **Master Wilayah RT & RW**: Kelola data daftar RT dan RW di lingkungan perumahan.
* **Metode Pembayaran & Rekening Bank**:
  - Tambah, edit, dan aktif/nonaktifkan rekening kas RT (BCA, Mandiri, BRI, BNI, QRIS, DANA, GoPay, Tunai).

---

### 15. 🔑 Manajemen Hak Akses & Role Permission (`/hak-akses`)
*(Khusus Super Administrator)*
* **Matriks Hak Akses (*Permission Matrix*)**: Pengaturan centang hak akses per role untuk setiap menu aplikasi.
* **Manajemen Role**: Tambah role kustom baru dan atur hak wewenang.
* **Penetapan Role Pengguna**: Mengubah role user (Super Admin, Ketua RT, Bendahara, Sekretaris, Warga, dll.).
* **Sakelar Mode Pemeliharaan (*Maintenance Mode*)**: Mengaktifkan halaman pemeliharaan sistem dengan 1 klik.

---

### 16. 🔒 Log Keamanan & Audit Login (`/log-keamanan`)
* Catatan audit rekam jejak aktivitas login pengguna (Waktu login, Nama user, Alamat IP, User Agent/Browser, dan Status Login).
* Fitur pembersihan log keamanan berkala.

---

## 📑 Daftar Menu Sidebar (Navigasi Kiri)

Navigasi sidebar aplikasi dirancang dinamis (*Role-Based Navigation*) dengan 2 mode tampilan utama:

```
┌─────────────────────────────────────────────────────────────┐
│ 🏛️ CLUSTER ORCHID E – HARVEST CITY (Sidebar Header)        │
├──────────────────────────────┬──────────────────────────────┤
│ 👑 MODE PENGURUS / ADMIN     │ 👨‍👩‍👧‍👦 MODE WARGA (PORTAL MANDIRI)│
├──────────────────────────────┼──────────────────────────────┤
│ 1. 🏠 Dashboard RT           │ 1. 🏠 Beranda Warga          │
│ 2. 🛡️ Pengurus RT            │ 2. 🧾 Tagihan Saya           │
│ 3. 👥 Data Warga             │ 3. 📢 Pengumuman RT          │
│ 4. 💰 Keuangan & Iuran       │ 4. ✍️ Layanan Surat          │
│ 5. 🧾 Tagihan Saya           │ 5. 💬 Pesan & Aspirasi       │
│ 6. 📜 Riwayat Kas            │ 6. 🪪 Profil Saya (KTW)      │
│ 7. 📢 Pengumuman RT          │ 7. 🌳 Bagan Kepengurusan     │
│ 8. ✍️ Layanan Surat          │ 8. 🚪 Keluar (Sesi Aman)     │
│ 9. 💬 Pesan & Aspirasi       │                              │
│ 10. 🔔 Notifikasi             │                              │
│ 11. 🛡️ Log Keamanan           │                              │
│ 12. ⚙️ Pengaturan Bank & RT   │                              │
│ 13. 🔑 Hak Akses & Role       │                              │
│ 14. 🪪 Profil Saya            │                              │
│ 15. 🌳 Bagan Kepengurusan    │                              │
│ 16. 🚪 Keluar (Sesi Aman)     │                              │
└──────────────────────────────┴──────────────────────────────┘
```

### A. Rincian Menu Sidebar — Mode Pengurus & Super Admin:

| No | Ikon | Nama Menu | Rute URL | Deskripsi Fungsi |
|---|---|---|---|---|
| 1 | 🏠 | **Dashboard RT** | `/` atau `/dashboard` | Panel eksekutif statistik warga, saldo kas, grafik bulanan, dan tunggakan iuran. |
| 2 | 🛡️ | **Pengurus RT** | `/pengurus` | Kelola biodata, foto, nomor kontak WhatsApp, dan jabatan pengurus RT. |
| 3 | 👥 | **Data Warga** | `/warga` | Kelola master data Kartu Keluarga (KK), kepala keluarga, anggota, dan cetak kartu iuran PDF. |
| 4 | 💰 | **Keuangan & Iuran** | `/iuran` | Manajemen tagihan iuran warga, verifikasi bukti transfer pembayaran, dan rekap penagihan. |
| 5 | 🧾 | **Tagihan Saya** | `/tagihan-saya` | Akses pribadi pengurus/admin untuk membayar tagihan iuran rumahnya sendiri. |
| 6 | 📜 | **Riwayat Kas** | `/riwayat-kas` | Buku Kas Umum RT (Pemasukan & Pengeluaran) serta cetak laporan PDF keuangan. |
| 7 | 📢 | **Pengumuman RT** | `/pengumuman` | Publikasi berita, edaran resmi, agenda rapat, dan sematkan (*pin*) pengumuman prioritas. |
| 8 | ✍️ | **Layanan Surat** | `/surat` | Tinjau pengajuan surat warga, persetujuan (*Approve/Reject*), dan cetak surat pengantar resmi. |
| 9 | 💬 | **Pesan & Aspirasi** | `/pesan` | Kotak aspirasi lingkungan dan fitur percakapan langsung dua arah dengan warga. |
| 10 | 🔔 | **Notifikasi** | `/notifikasi` | Pusat pemberitahuan verifikasi pembayaran iuran, pendaftaran warga baru, dan surat masuk. |
| 11 | 🛡️ | **Log Keamanan** | `/log-keamanan` | Rekam jejak audit keamanan login (IP Address, User Agent, Waktu, dan Status). |
| 12 | ⚙️ | **Pengaturan Bank & RT** | `/pengaturan` | Konfigurasi profil RT 02 / RW 09 Cluster Orchid E, master wilayah, serta nomor rekening kas RT & QRIS. |
| 13 | 🔑 | **Hak Akses & Role** | `/hak-akses` | *(Super Admin)* Matriks izin akses menu per role, tambah role kustom, dan sakelar Maintenance Mode. |
| 14 | 🪪 | **Profil Saya** | `/portal-warga/profil` | Biodata pribadi pengguna yang sedang login, Kartu Digital KTW, ganti foto profil, dan ubah password. |
| 15 | 🌳 | **Bagan Kepengurusan** | `/bagan-pengurus` | Visualisasi struktur organisasi kepengurusan RT dalam bentuk bagan hierarki interaktif. |
| 16 | 🚪 | **Keluar (Sesi Aman)** | `/logout` | Logout aman sistem dengan proteksi token CSRF. |

---

### B. Rincian Menu Sidebar — Mode Warga (Portal Layanan Mandiri):

| No | Ikon | Nama Menu | Rute URL | Deskripsi Fungsi |
|---|---|---|---|---|
| 1 | 🏠 | **Beranda Warga** | `/portal-warga` | Dashboard personal warga dengan ringkasan status iuran, tombol layanan cepat, dan berita RT. |
| 2 | 🧾 | **Tagihan Saya** | `/portal-warga/tagihan` | Cek tagihan iuran bulanan, unggah bukti transfer/QRIS, dan unduh Kuitansi Digital PDF. |
| 3 | 📢 | **Pengumuman RT** | `/portal-warga/pengumuman` | Membaca pengumuman resmi, edaran lingkungan, dan jadwal kegiatan kerja bakti/rapat. |
| 4 | ✍️ | **Layanan Surat** | `/surat` | Pengajuan surat pengantar RT online (KTP, SKCK, Domisili, SKU, dll.) dan pantau status persetujuan. |
| 5 | 💬 | **Pesan & Aspirasi** | `/pesan` | Menyampaikan aduan fasilitas lingkungan atau saran kepada pengurus RT secara privat. |
| 6 | 🪪 | **Profil Saya** | `/portal-warga/profil` | Melihat **Kartu Tanda Warga (KTW) Digital**, kelola anggota keluarga KK, dan ubah kata sandi. |
| 7 | 🌳 | **Bagan Kepengurusan** | `/bagan-pengurus` | Melihat bagan kepengurusan RT yang aktif beserta nama dan kontak pengurus. |
| 8 | 🚪 | **Keluar (Sesi Aman)** | `/logout` | Keluar dari akun warga secara aman. |

---

### C. Fitur Khusus Sidebar:
* **Indikator Maintenance Mode (`Maint`)**: Badge oranye otomatis di samping nama menu jika modul tersebut sedang dinonaktifkan oleh Super Admin.
* **Highlight Menu Aktif**: Efek visual penanda menu yang sedang dibuka dengan warna kontras dan latar belakang lembut.
* **Responsif Drawer di Mobile**: Pada perangkat HP/tablet, sidebar otomatis menjadi *sliding drawer* yang dapat dibuka-tutup melalui tombol hamburger di topbar.

---

## 🛠️ Arsitektur & Teknologi

* **Backend Framework**: Laravel 11.x (PHP 8.2+)
* **Database**: MySQL / MariaDB
* **Frontend UI**: Blade Templating + Tailwind CSS + FontAwesome Icons + Google Fonts (Plus Jakarta Sans)
* **Interactive Components**: Vanilla JS, SweetAlert2, HTML5 Canvas QR/Barcode
* **Dokumen PDF**: Laravel DomPDF (Kuitansi, Kartu Iuran, Laporan Kas, Surat Pengantar)
* **Responsivitas**: Desain *Mobile-First* yang nyaman digunakan di Smartphone, Tablet, Laptop, dan Monitor Vertikal.

---

*© 2026 Pengurus RT 02 / RW 09 Cluster Orchid E – Harvest City. Seluruh hak cipta dilindungi.*

