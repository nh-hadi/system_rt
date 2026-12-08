import 'package:flutter/material.dart';
import '../services/mock_data_service.dart';
import '../theme.dart';

class ProfilKtwPage extends StatefulWidget {
  const ProfilKtwPage({super.key});

  @override
  State<ProfilKtwPage> createState() => _ProfilKtwPageState();
}

class _ProfilKtwPageState extends State<ProfilKtwPage> with SingleTickerProviderStateMixin {
  final dataService = MockDataService();
  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 3, vsync: this);
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Profil Warga & Kartu Digital KTW'),
        bottom: TabBar(
          controller: _tabController,
          labelColor: AppTheme.primary,
          unselectedLabelColor: AppTheme.textMuted,
          indicatorColor: AppTheme.primary,
          tabs: const [
            Tab(text: 'Kartu KTW'),
            Tab(text: 'Biodata Warga'),
            Tab(text: 'Keluarga'),
          ],
        ),
      ),
      body: TabBarView(
        controller: _tabController,
        children: [
          _buildKtwCardView(context),
          _buildBiodataView(),
          _buildKeluargaView(),
        ],
      ),
    );
  }

  Widget _buildKtwCardView(BuildContext context) {
    return SingleChildScrollView(
      padding: const EdgeInsets.all(16),
      child: Column(
        children: [
          // Kartu Digital KTW (Kartu Tanda Warga Premier Edition)
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: const Color(0xFF1E293B), // Dark Premier Slate
              borderRadius: AppTheme.radius,
              border: Border.all(color: const Color(0xFFD97706), width: 1.5), // Gold Accent Border
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withOpacity(0.15),
                  blurRadius: 10,
                  offset: const Offset(0, 4),
                ),
              ],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          'KARTU TANDA WARGA DIGITAL',
                          style: TextStyle(color: Color(0xFFF59E0B), fontSize: 13, fontWeight: FontWeight.bold, letterSpacing: 0.8),
                        ),
                        Text(
                          'RT 02 / RW 09 Cluster Orchid E – Harvest City',
                          style: TextStyle(color: Colors.white70, fontSize: 10),
                        ),
                      ],
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                      decoration: BoxDecoration(
                        color: const Color(0xFFF59E0B).withOpacity(0.2),
                        borderRadius: AppTheme.radius,
                        border: Border.all(color: const Color(0xFFF59E0B)),
                      ),
                      child: const Text('VERIFIED', style: TextStyle(color: Color(0xFFF59E0B), fontSize: 9, fontWeight: FontWeight.bold)),
                    ),
                  ],
                ),
                const SizedBox(height: 24),
                Row(
                  children: [
                    CircleAvatar(
                      radius: 32,
                      backgroundColor: Colors.white12,
                      child: const Icon(Icons.person, color: Colors.white, size: 42),
                    ),
                    const SizedBox(width: 16),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            dataService.userName.toUpperCase(),
                            style: const TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold),
                          ),
                          const SizedBox(height: 2),
                          Text('NIK: ${dataService.userNik}', style: const TextStyle(color: Colors.white70, fontSize: 11)),
                          const SizedBox(height: 2),
                          Text('No. Rumah: ${dataService.userNoRumah}', style: const TextStyle(color: Color(0xFFF59E0B), fontSize: 12, fontWeight: FontWeight.bold)),
                        ],
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 20),
                const Divider(color: Colors.white24, height: 1),
                const SizedBox(height: 12),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text('STATUS DOMISILI', style: TextStyle(color: Colors.white54, fontSize: 9)),
                        Text('WARGA TETAP', style: TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.bold)),
                      ],
                    ),
                    const Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text('BERLAKU HINGGA', style: TextStyle(color: Colors.white54, fontSize: 9)),
                        Text('SEUMUR HIDUP', style: TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.bold)),
                      ],
                    ),
                    const Icon(Icons.qr_code_2, color: Colors.white, size: 36),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(height: 20),

          // Action Buttons
          Row(
            children: [
              Expanded(
                child: ElevatedButton.icon(
                  icon: const Icon(Icons.print_outlined),
                  label: const Text('Cetak Kartu KTW'),
                  onPressed: () {
                    ScaffoldMessenger.of(context).showSnackBar(
                      SnackBar(
                        content: const Text('Mencetak Kartu Digital KTW format HD...'),
                        shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                      ),
                    );
                  },
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: OutlinedButton.icon(
                  icon: const Icon(Icons.share_outlined),
                  label: const Text('Bagikan KTW'),
                  onPressed: () {
                    ScaffoldMessenger.of(context).showSnackBar(
                      SnackBar(
                        content: const Text('Membuka tautan share KTW...'),
                        shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                      ),
                    );
                  },
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildBiodataView() {
    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        _buildInfoTile('Nama Lengkap', dataService.userName),
        _buildInfoTile('NIK', dataService.userNik),
        _buildInfoTile('No. Kartu Keluarga', dataService.userNoKk),
        _buildInfoTile('Alamat Domisili', '${dataService.userNoRumah}, RT 02 / RW 09 Cluster Orchid E'),
        _buildInfoTile('Kelurahan / Desa', 'Ragemanunggal - Harvest City'),
        _buildInfoTile('Kecamatan', 'Setu, Kab. Bekasi'),
        _buildInfoTile('Pekerjaan', 'Software Engineer'),
        _buildInfoTile('Agama', 'Islam'),
        _buildInfoTile('Nomor WhatsApp', '0812-3456-7890'),
      ],
    );
  }

  Widget _buildKeluargaView() {
    final myKk = dataService.wargaList.first;
    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        Text('Anggota Keluarga Terdaftar di KK (${myKk.anggota.length} Orang)', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13, color: AppTheme.textDark)),
        const SizedBox(height: 10),
        ...myKk.anggota.map((ang) => Container(
          margin: const EdgeInsets.only(bottom: 8),
          padding: const EdgeInsets.all(12),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: AppTheme.radius,
            border: Border.all(color: AppTheme.border),
          ),
          child: Row(
            children: [
              Icon(ang.jenisKelamin == 'L' ? Icons.male : Icons.female, color: ang.jenisKelamin == 'L' ? Colors.blue : Colors.pink),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(ang.nama, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13)),
                    Text('NIK: ${ang.nik} • ${ang.hubungan}', style: const TextStyle(color: AppTheme.textMuted, fontSize: 11)),
                  ],
                ),
              ),
              Text(ang.pekerjaan, style: const TextStyle(fontSize: 11, color: AppTheme.textDark)),
            ],
          ),
        )),
      ],
    );
  }

  Widget _buildInfoTile(String label, String value) {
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
          Text(label, style: const TextStyle(fontSize: 12, color: AppTheme.textMuted)),
          Text(value, style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: AppTheme.textDark)),
        ],
      ),
    );
  }
}
