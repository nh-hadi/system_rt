import 'package:flutter/material.dart';
import '../services/mock_data_service.dart';
import '../models/rt_models.dart';
import '../theme.dart';

class PengurusPage extends StatefulWidget {
  const PengurusPage({super.key});

  @override
  State<PengurusPage> createState() => _PengurusPageState();
}

class _PengurusPageState extends State<PengurusPage> with SingleTickerProviderStateMixin {
  final dataService = MockDataService();
  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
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
        title: const Text('Pengurus RT & Struktur Organisasi'),
        bottom: TabBar(
          controller: _tabController,
          labelColor: AppTheme.primary,
          unselectedLabelColor: AppTheme.textMuted,
          indicatorColor: AppTheme.primary,
          tabs: const [
            Tab(text: 'Daftar Pengurus'),
            Tab(text: 'Bagan Struktur Organisasi'),
          ],
        ),
      ),
      body: TabBarView(
        controller: _tabController,
        children: [
          _buildDaftarPengurus(),
          _buildBaganStruktur(),
        ],
      ),
    );
  }

  Widget _buildDaftarPengurus() {
    return ListView.builder(
      padding: const EdgeInsets.all(14),
      itemCount: dataService.pengurusList.length,
      itemBuilder: (context, index) {
        final p = dataService.pengurusList[index];

        return Container(
          margin: const EdgeInsets.only(bottom: 10),
          padding: const EdgeInsets.all(12),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: AppTheme.radius,
            border: Border.all(color: AppTheme.border),
          ),
          child: Row(
            children: [
              CircleAvatar(
                radius: 24,
                backgroundColor: AppTheme.primary.withOpacity(0.12),
                child: const Icon(Icons.person, color: AppTheme.primary, size: 28),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(p.nama, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13, color: AppTheme.textDark)),
                    const SizedBox(height: 2),
                    Text(p.jabatan, style: const TextStyle(fontSize: 12, color: AppTheme.primaryDark, fontWeight: FontWeight.w600)),
                    const SizedBox(height: 2),
                    Text('Periode: ${p.periode}', style: const TextStyle(fontSize: 11, color: AppTheme.textMuted)),
                  ],
                ),
              ),
              IconButton(
                icon: const Icon(Icons.chat, color: Color(0xFF25D366)),
                tooltip: 'Hubungi via WhatsApp',
                onPressed: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(
                      content: Text('Menghubungi ${p.nama} (${p.noHp})...'),
                      shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                    ),
                  );
                },
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _buildBaganStruktur() {
    return SingleChildScrollView(
      padding: const EdgeInsets.all(16),
      child: Column(
        children: [
          _buildBaganNode('Ketua RT 02', 'Drs. H. Mulyono', AppTheme.primary, isLeader: true),
          _buildVerticalConnector(),
          _buildBaganNode('Wakil Ketua RT', 'Bambang Tri', AppTheme.primaryLight),
          _buildVerticalConnector(),
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Expanded(child: _buildBaganNode('Sekretaris RT', 'Ahmad Faisal, S.Kom', const Color(0xFF7C3AED))),
              const SizedBox(width: 8),
              Expanded(child: _buildBaganNode('Bendahara RT', 'Dedi Kusuma, S.E.', const Color(0xFF059669))),
            ],
          ),
          _buildVerticalConnector(),
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Expanded(child: _buildBaganNode('Keamanan & Ketertiban', 'Supriyanto', const Color(0xFFDC2626))),
              const SizedBox(width: 8),
              Expanded(child: _buildBaganNode('Pembangunan & Lingkungan', 'Ir. Hendra Gunawan', const Color(0xFFD97706))),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildBaganNode(String title, String name, Color color, {bool isLeader = false}) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: AppTheme.radius,
        border: Border.all(color: color, width: isLeader ? 1.5 : 1.0),
      ),
      child: Column(
        children: [
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
            decoration: BoxDecoration(
              color: color.withOpacity(0.12),
              borderRadius: AppTheme.radius,
            ),
            child: Text(title, style: TextStyle(color: color, fontSize: 10, fontWeight: FontWeight.bold), textAlign: TextAlign.center),
          ),
          const SizedBox(height: 6),
          Text(name, style: TextStyle(fontSize: isLeader ? 13 : 11, fontWeight: FontWeight.bold, color: AppTheme.textDark), textAlign: TextAlign.center),
        ],
      ),
    );
  }

  Widget _buildVerticalConnector() {
    return Container(
      width: 2,
      height: 20,
      color: AppTheme.border,
      margin: const EdgeInsets.symmetric(vertical: 4),
    );
  }
}
