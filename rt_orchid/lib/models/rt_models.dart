class WargaModel {
  final String id;
  final String noKk;
  final String namaKepalaKeluarga;
  final String nik;
  final String noRumah;
  final String noHp;
  final String statusDomisili; // Tetap, Kontrak
  final String statusEkonomi; // Mampu, Kurang Mampu
  final int jumlahAnggota;
  final List<AnggotaKeluargaModel> anggota;
  final bool tunggakanIuran;
  final int nominalTunggakan;

  WargaModel({
    required this.id,
    required this.noKk,
    required this.namaKepalaKeluarga,
    required this.nik,
    required this.noRumah,
    required this.noHp,
    required this.statusDomisili,
    required this.statusEkonomi,
    required this.jumlahAnggota,
    required this.anggota,
    this.tunggakanIuran = false,
    this.nominalTunggakan = 0,
  });
}

class AnggotaKeluargaModel {
  final String id;
  final String nama;
  final String nik;
  final String hubungan; // Kepala Keluarga, Istri, Anak, Orang Tua
  final String jenisKelamin; // L, P
  final String pekerjaan;
  final String agama;

  AnggotaKeluargaModel({
    required this.id,
    required this.nama,
    required this.nik,
    required this.hubungan,
    required this.jenisKelamin,
    required this.pekerjaan,
    required this.agama,
  });
}

class PengurusModel {
  final String id;
  final String nama;
  final String jabatan;
  final String noHp;
  final String periode;
  final String foto;
  final bool statusAktif;

  PengurusModel({
    required this.id,
    required this.nama,
    required this.jabatan,
    required this.noHp,
    required this.periode,
    required this.foto,
    this.statusAktif = true,
  });
}

class IuranModel {
  final String id;
  final String judul;
  final String periode;
  final int nominal;
  final String jenis; // Wajib Bulanan, Sampah, Keamanan, Khusus
  final String status; // Lunas, Belum Bayar, Menunggu Verifikasi
  final DateTime jatuhTempo;
  final String? buktiBayar;

  IuranModel({
    required this.id,
    required this.judul,
    required this.periode,
    required this.nominal,
    required this.jenis,
    required this.status,
    required this.jatuhTempo,
    this.buktiBayar,
  });
}

class KasModel {
  final String id;
  final String judul;
  final String tipe; // Pemasukan, Pengeluaran
  final int nominal;
  final String kategori;
  final DateTime tanggal;
  final String keterangan;
  final String? buktiNota;

  KasModel({
    required this.id,
    required this.judul,
    required this.tipe,
    required this.nominal,
    required this.kategori,
    required this.tanggal,
    required this.keterangan,
    this.buktiNota,
  });
}

class PengumumanModel {
  final String id;
  final String judul;
  final String isi;
  final DateTime tanggal;
  final String kategori;
  final bool isPinned;
  final String penulis;

  PengumumanModel({
    required this.id,
    required this.judul,
    required this.isi,
    required this.tanggal,
    required this.kategori,
    this.isPinned = false,
    required this.penulis,
  });
}

class SuratModel {
  final String id;
  final String nomorSurat;
  final String jenisSurat;
  final String pemohon;
  final String nik;
  final String keperluan;
  final DateTime tanggalPengajuan;
  final String status; // Menunggu, Disetujui, Ditolak
  final String? catatan;

  SuratModel({
    required this.id,
    required this.nomorSurat,
    required this.jenisSurat,
    required this.pemohon,
    required this.nik,
    required this.keperluan,
    required this.tanggalPengajuan,
    required this.status,
    this.catatan,
  });
}

class AspirasiModel {
  final String id;
  final String pengirim;
  final String judul;
  final String pesan;
  final String kategori;
  final DateTime tanggal;
  final String status; // Menunggu Respon, Ditindaklanjuti, Selesai
  final List<BalasanAspirasiModel> balasan;

  AspirasiModel({
    required this.id,
    required this.pengirim,
    required this.judul,
    required this.pesan,
    required this.kategori,
    required this.tanggal,
    required this.status,
    required this.balasan,
  });
}

class BalasanAspirasiModel {
  final String pengirim;
  final String pesan;
  final DateTime tanggal;
  final bool isPengurus;

  BalasanAspirasiModel({
    required this.pengirim,
    required this.pesan,
    required this.tanggal,
    required this.isPengurus,
  });
}

class NotifikasiModel {
  final String id;
  final String judul;
  final String pesan;
  final String tipe;
  final DateTime waktu;
  final bool dibaca;

  NotifikasiModel({
    required this.id,
    required this.judul,
    required this.pesan,
    required this.tipe,
    required this.waktu,
    this.dibaca = false,
  });
}
