import 'package:flutter/material.dart';
import '../services/mock_data_service.dart';
import '../theme.dart';

class PengaturanPage extends StatefulWidget {
  const PengaturanPage({super.key});

  @override
  State<PengaturanPage> createState() => _PengaturanPageState();
}

class _PengaturanPageState extends State<PengaturanPage> {
  final dataService = MockDataService();
  bool notifTagihan = true;
  bool notifPengumuman = true;
  bool biometricAuth = false;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Pengaturan & Master Sistem RT'),
      ),
      body: ListView(
        padding: const EdgeInsets.all(14),
        children: [
          _buildSectionTitle('Profil Lingkungan RT'),
          _buildInfoItem('Cluster / Wilayah', 'Cluster Orchid E – RT 02 / RW 09'),
          _buildInfoItem('Kawasan', 'Perumahan Harvest City'),
          _buildInfoItem('Desa / Kelurahan', 'Ragemanunggal, Setu, Kab. Bekasi'),
          _buildInfoItem('Alamat Sekretariat', 'Pos Satpam Utama Cluster Orchid E'),
          const SizedBox(height: 16),

          _buildSectionTitle('Rekening Bank Resmi Kas RT'),
          _buildInfoItem('BCA Kas RT', '873-019-2819 (a/n KAS RT 02 ORCHID)'),
          _buildInfoItem('Mandiri Operasional', '133-00-1928371-2 (a/n RT 02 RW 09)'),
          _buildInfoItem('QRIS Dinamis', 'Aktif Terverifikasi (NMID: ID1029381)'),
          const SizedBox(height: 16),

          _buildSectionTitle('Preferensi Notifikasi & Keamanan'),
          Container(
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: AppTheme.radius,
              border: Border.all(color: AppTheme.border),
            ),
            child: Column(
              children: [
                SwitchListTile(
                  title: const Text('Notifikasi Iuran Baru', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600)),
                  subtitle: const Text('Terima pengingat jatuh tempo setiap awal bulan', style: TextStyle(fontSize: 11)),
                  value: notifTagihan,
                  onChanged: (val) => setState(() => notifTagihan = val),
                ),
                const Divider(height: 1, color: AppTheme.border),
                SwitchListTile(
                  title: const Text('Notifikasi Edaran Penting', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600)),
                  subtitle: const Text('Peringatan broadcast rapat dan kerja bakti', style: TextStyle(fontSize: 11)),
                  value: notifPengumuman,
                  onChanged: (val) => setState(() => notifPengumuman = val),
                ),
                const Divider(height: 1, color: AppTheme.border),
                SwitchListTile(
                  title: const Text('Biometrik / Fingerprint Login', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600)),
                  subtitle: const Text('Masuk lebih cepat menggunakan sidik jari', style: TextStyle(fontSize: 11)),
                  value: biometricAuth,
                  onChanged: (val) => setState(() => biometricAuth = val),
                ),
              ],
            ),
          ),
          const SizedBox(height: 20),

          // Logout Button
          SizedBox(
            width: double.infinity,
            child: OutlinedButton.icon(
              icon: const Icon(Icons.logout, color: AppTheme.danger),
              label: const Text('Keluar dari Akun', style: TextStyle(color: AppTheme.danger)),
              style: OutlinedButton.styleFrom(side: const BorderSide(color: AppTheme.danger)),
              onPressed: () {
                ScaffoldMessenger.of(context).showSnackBar(
                  SnackBar(
                    content: const Text('Sesi berhasil diakhiri.'),
                    shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                  ),
                );
              },
            ),
          ),
          const SizedBox(height: 20),
          const Center(
            child: Text(
              'Sistem RT Mobile v1.0.0 (Cluster Orchid E Edition)\nDikembangkan untuk Tata Kelola Kependudukan Digital',
              textAlign: TextAlign.center,
              style: TextStyle(fontSize: 11, color: AppTheme.textMuted),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildSectionTitle(String title) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8.0, left: 4.0),
      child: Text(
        title,
        style: const TextStyle(fontSize: 13, fontWeight: FontWeight.bold, color: AppTheme.textDark),
      ),
    );
  }

  Widget _buildInfoItem(String title, String val) {
    return Container(
      margin: const EdgeInsets.only(bottom: 8),
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: AppTheme.radius,
        border: Border.all(color: AppTheme.border),
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(title, style: const TextStyle(fontSize: 12, color: AppTheme.textMuted)),
          Text(val, style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: AppTheme.textDark)),
        ],
      ),
    );
  }
}
