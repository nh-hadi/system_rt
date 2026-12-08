import '../models/rt_models.dart';

class MockDataService {
  static final MockDataService _instance = MockDataService._internal();
  factory MockDataService() => _instance;
  MockDataService._internal();

  // Current User Session
  String currentRole = 'Warga'; // 'Warga' or 'Pengurus'
  String userName = 'Hadi Prasetyo';
  String userNik = '3201198804120005';
  String userNoRumah = 'Blok E2 No. 14';
  String userNoKk = '3201191002200001';

  void toggleRole() {
    currentRole = (currentRole == 'Warga') ? 'Pengurus' : 'Warga';
  }

  // List Data Warga / KK
  List<WargaModel> wargaList = [
    WargaModel(
      id: '1',
      noKk: '3201191002200001',
      namaKepalaKeluarga: 'Hadi Prasetyo',
      nik: '3201198804120005',
      noRumah: 'Blok E2 No. 14',
      noHp: '081234567890',
      statusDomisili: 'Tetap',
      statusEkonomi: 'Mampu',
      jumlahAnggota: 3,
      tunggakanIuran: false,
      nominalTunggakan: 0,
      anggota: [
        AnggotaKeluargaModel(id: '1', nama: 'Hadi Prasetyo', nik: '3201198804120005', hubungan: 'Kepala Keluarga', jenisKelamin: 'L', pekerjaan: 'Software Engineer', agama: 'Islam'),
        AnggotaKeluargaModel(id: '2', nama: 'Siti Rahmawati', nik: '3201199005150002', hubungan: 'Istri', jenisKelamin: 'P', pekerjaan: 'Guru', agama: 'Islam'),
        AnggotaKeluargaModel(id: '3', nama: 'Alvaro Prasetyo', nik: '3201192008180003', hubungan: 'Anak', jenisKelamin: 'L', pekerjaan: 'Pelajar', agama: 'Islam'),
      ],
    ),
    WargaModel(
      id: '2',
      noKk: '3201191002200002',
      namaKepalaKeluarga: 'Budi Santoso',
      nik: '3201198501010001',
      noRumah: 'Blok E1 No. 03',
      noHp: '081398765432',
      statusDomisili: 'Tetap',
      statusEkonomi: 'Mampu',
      jumlahAnggota: 4,
      tunggakanIuran: true,
      nominalTunggakan: 100000,
      anggota: [
        AnggotaKeluargaModel(id: '4', nama: 'Budi Santoso', nik: '3201198501010001', hubungan: 'Kepala Keluarga', jenisKelamin: 'L', pekerjaan: 'Wiraswasta', agama: 'Islam'),
        AnggotaKeluargaModel(id: '5', nama: 'Dewi Lestari', nik: '3201198702020002', hubungan: 'Istri', jenisKelamin: 'P', pekerjaan: 'Ibu Rumah Tangga', agama: 'Islam'),
        AnggotaKeluargaModel(id: '6', nama: 'Rian Santoso', nik: '3201191203030003', hubungan: 'Anak', jenisKelamin: 'L', pekerjaan: 'Mahasiswa', agama: 'Islam'),
        AnggotaKeluargaModel(id: '7', nama: 'Nadia Santoso', nik: '3201191504040004', hubungan: 'Anak', jenisKelamin: 'P', pekerjaan: 'Pelajar', agama: 'Islam'),
      ],
    ),
    WargaModel(
      id: '3',
      noKk: '3201191002200003',
      namaKepalaKeluarga: 'Agus Setiawan',
      nik: '3201199106100007',
      noRumah: 'Blok E3 No. 08',
      noHp: '085711223344',
      statusDomisili: 'Kontrak',
      statusEkonomi: 'Kurang Mampu',
      jumlahAnggota: 2,
      tunggakanIuran: false,
      nominalTunggakan: 0,
      anggota: [
        AnggotaKeluargaModel(id: '8', nama: 'Agus Setiawan', nik: '3201199106100007', hubungan: 'Kepala Keluarga', jenisKelamin: 'L', pekerjaan: 'Karyawan Swasta', agama: 'Kristen'),
        AnggotaKeluargaModel(id: '9', nama: 'Maria Magdalena', nik: '3201199307110008', hubungan: 'Istri', jenisKelamin: 'P', pekerjaan: 'Pegawai Toko', agama: 'Kristen'),
      ],
    ),
  ];

  // List Pengurus RT
  List<PengurusModel> pengurusList = [
    PengurusModel(id: '1', nama: 'Drs. H. Mulyono', jabatan: 'Ketua RT 02', noHp: '081299887766', periode: '2024 - 2027', foto: 'assets/pengurus1.png'),
    PengurusModel(id: '2', nama: 'Bambang Tri', jabatan: 'Wakil Ketua RT', noHp: '081388776655', periode: '2024 - 2027', foto: 'assets/pengurus2.png'),
    PengurusModel(id: '3', nama: 'Ahmad Faisal, S.Kom', jabatan: 'Sekretaris RT', noHp: '081577665544', periode: '2024 - 2027', foto: 'assets/pengurus3.png'),
    PengurusModel(id: '4', nama: 'Dedi Kusuma, S.E.', jabatan: 'Bendahara RT', noHp: '081866554433', periode: '2024 - 2027', foto: 'assets/pengurus4.png'),
    PengurusModel(id: '5', nama: 'Supriyanto', jabatan: 'Seksi Keamanan & Ketertiban', noHp: '081955443322', periode: '2024 - 2027', foto: 'assets/pengurus5.png'),
    PengurusModel(id: '6', nama: 'Ir. Hendra Gunawan', jabatan: 'Seksi Pembangunan & Lingkungan', noHp: '081144332211', periode: '2024 - 2027', foto: 'assets/pengurus6.png'),
  ];

  // Tagihan Iuran
  List<IuranModel> iuranList = [
    IuranModel(id: '1', judul: 'Iuran Kas & Kebersihan Oktober 2026', periode: 'Oktober 2026', nominal: 50000, jenis: 'Wajib Bulanan', status: 'Lunas', jatuhTempo: DateTime(2026, 10, 20)),
    IuranModel(id: '2', judul: 'Iuran Keamanan & Ronda November 2026', periode: 'November 2026', nominal: 50000, jenis: 'Keamanan', status: 'Belum Bayar', jatuhTempo: DateTime(2026, 11, 10)),
    IuranModel(id: '3', judul: 'Donasi PHBI Maulid Nabi 1448 H', periode: 'September 2026', nominal: 100000, jenis: 'Khusus', status: 'Lunas', jatuhTempo: DateTime(2026, 9, 15)),
  ];

  // Buku Kas Umum
  List<KasModel> kasList = [
    KasModel(id: '1', judul: 'Penerimaan Iuran Warga Blok E (42 KK)', tipe: 'Pemasukan', nominal: 4200000, kategori: 'Iuran Bulanan', tanggal: DateTime(2026, 10, 10), keterangan: 'Iuran periode Oktober lunas via transfer & tunai'),
    KasModel(id: '2', judul: 'Honor Petugas Keamanan & Satpam', tipe: 'Pengeluaran', nominal: 2500000, kategori: 'Operasional', tanggal: DateTime(2026, 10, 1), keterangan: 'Gaji 2 petugas satpam shift pagi & malam'),
    KasModel(id: '3', judul: 'Pengangkutan Sampah Warga Harvest City', tipe: 'Pengeluaran', nominal: 850000, kategori: 'Kebersihan', tanggal: DateTime(2026, 10, 5), keterangan: 'Retribusi truk sampah dinas DLH'),
    KasModel(id: '4', judul: 'Sumbangan Donatur Pembangunan Gapura', tipe: 'Pemasukan', nominal: 1500000, kategori: 'Donasi', tanggal: DateTime(2026, 10, 14), keterangan: 'Donasi sukarela peremajaan portal pos satpam'),
  ];

  // Pengumuman RT
  List<PengumumanModel> pengumumanList = [
    PengumumanModel(
      id: '1',
      judul: 'Kerja Bakti Bersama Pembersihan Saluran Air & Fogging',
      isi: 'Diberitahukan kepada seluruh warga RT 02 / RW 09 Cluster Orchid E, agenda kerja bakti massal menjelang musim hujan akan diadakan pada hari Minggu, 25 Oktober 2026 pukul 07.30 WIB di bundaran utama.',
      tanggal: DateTime(2026, 10, 18),
      kategori: 'Kegiatan Warga',
      isPinned: true,
      penulis: 'Sekretariat RT 02',
    ),
    PengumumanModel(
      id: '2',
      judul: 'Pemberitahuan Jadwal Ronda Malam & Pengamanan Gerbang Portal',
      isi: 'Mulai 1 November 2026, portal barat Cluster Orchid E akan ditutup pukul 23.00 WIB untuk meningkatkan keamanan klaster. Tamu luar wajib lapor pos satpam.',
      tanggal: DateTime(2026, 10, 15),
      kategori: 'Keamanan',
      isPinned: false,
      penulis: 'Seksi Keamanan RT',
    ),
  ];

  // Surat Pengantar
  List<SuratModel> suratList = [
    SuratModel(id: '1', nomorSurat: '042/SP-RT02/X/2026', jenisSurat: 'Surat Keterangan Domisili', pemohon: 'Hadi Prasetyo', nik: '3201198804120005', keperluan: 'Pembukaan Rekening Tabungan Payroll Kantor', tanggalPengajuan: DateTime(2026, 10, 12), status: 'Disetujui', catatan: 'Surat telah ditandatangani Ketua RT'),
    SuratModel(id: '2', nomorSurat: '043/SP-RT02/X/2026', jenisSurat: 'Surat Pengantar SKCK', pemohon: 'Rian Santoso', nik: '3201191203030003', keperluan: 'Pendaftaran CPNS / BUMN', tanggalPengajuan: DateTime(2026, 10, 19), status: 'Menunggu', catatan: 'Sedang diverifikasi berkas KTP'),
  ];

  // Aspirasi & Aduan
  List<AspirasiModel> aspirasiList = [
    AspirasiModel(
      id: '1',
      pengirim: 'Hadi Prasetyo (E2/14)',
      judul: 'Lampu Jalan Dekat Taman Orchid E2 Padam',
      pesan: 'Mohon bantuannya pengurus, lampu penerangan jalan di depan taman blok E2 sudah 3 hari mati. Kondisi cukup gelap saat malam.',
      kategori: 'Fasilitas Umum',
      tanggal: DateTime(2026, 10, 16),
      status: 'Ditindaklanjuti',
      balasan: [
        BalasanAspirasiModel(pengirim: 'Ir. Hendra (Seksi Pembangunan)', pesan: 'Terima kasih laporannya Pak Hadi, teknisi PLN / rekanan RT sudah dijadwalkan mengganti bohlam LED esok siang.', tanggal: DateTime(2026, 10, 17), isPengurus: true),
      ],
    ),
    AspirasiModel(
      id: '2',
      pengirim: 'Budi Santoso (E1/03)',
      judul: 'Usulan Pengadaan Bak Sampah Khusus Daun Kering',
      pesan: 'Usul diadakan bak kompos komunal di ujung blok agar daun taman tidak dibakar warga.',
      kategori: 'Kebersihan',
      tanggal: DateTime(2026, 10, 08),
      status: 'Selesai',
      balasan: [
        BalasanAspirasiModel(pengirim: 'Ahmad Faisal (Sekretaris RT)', pesan: 'Usulan sangat bagus dan sudah disetujui dalam rapat bulanan. Lokasi komposting sedang disiapkan di belakang pos.', tanggal: DateTime(2026, 10, 09), isPengurus: true),
      ],
    ),
  ];

  // Notifikasi
  List<NotifikasiModel> notifikasiList = [
    NotifikasiModel(id: '1', judul: 'Iuran November Telah Terbit', pesan: 'Tagihan Iuran Kas RT & Keamanan untuk periode November 2026 telah tersedia.', tipe: 'Keuangan', waktu: DateTime(2026, 10, 21, 8, 30)),
    NotifikasiModel(id: '2', judul: 'Surat Pengantar Disetujui', pesan: 'Pengajuan Surat Keterangan Domisili No. 042 telah disetujui oleh Ketua RT.', tipe: 'Administrasi', waktu: DateTime(2026, 10, 13, 14, 0), dibaca: true),
    NotifikasiModel(id: '3', judul: 'Aspirasi Ditanggapi', pesan: 'Pengurus RT telah membalas aduan mengenai penerangan jalan blok E2.', tipe: 'Aspirasi', waktu: DateTime(2026, 10, 17, 10, 15), dibaca: true),
  ];

  // Helper Methods
  int get totalKasPemasukan => kasList.where((k) => k.tipe == 'Pemasukan').fold(0, (sum, k) => sum + k.nominal);
  int get totalKasPengeluaran => kasList.where((k) => k.tipe == 'Pengeluaran').fold(0, (sum, k) => sum + k.nominal);
  int get saldoKasAktif => totalKasPemasukan - totalKasPengeluaran;

  int get totalJiwa => wargaList.fold(0, (sum, w) => sum + w.jumlahAnggota);
  int get totalKk => wargaList.length;
  int get totalMampu => wargaList.where((w) => w.statusEkonomi == 'Mampu').length;
  int get totalKurangMampu => wargaList.where((w) => w.statusEkonomi == 'Kurang Mampu').length;
  int get totalTunggakan => wargaList.where((w) => w.tunggakanIuran).fold(0, (sum, w) => sum + w.nominalTunggakan);

  void addWarga(WargaModel warga) {
    wargaList.insert(0, warga);
  }

  void addPengumuman(PengumumanModel p) {
    pengumumanList.insert(0, p);
  }

  void addSurat(SuratModel s) {
    suratList.insert(0, s);
  }

  void addAspirasi(AspirasiModel a) {
    aspirasiList.insert(0, a);
  }

  void addKas(KasModel k) {
    kasList.insert(0, k);
  }
}
