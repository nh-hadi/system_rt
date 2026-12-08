import 'package:flutter/material.dart';
import '../services/mock_data_service.dart';
import '../models/rt_models.dart';
import '../theme.dart';

class WargaPage extends StatefulWidget {
  const WargaPage({super.key});

  @override
  State<WargaPage> createState() => _WargaPageState();
}

class _WargaPageState extends State<WargaPage> {
  final dataService = MockDataService();
  String _searchQuery = '';
  String _filterCategory = 'Semua';

  @override
  Widget build(BuildContext context) {
    final filteredWarga = dataService.wargaList.where((w) {
      final matchesSearch = w.namaKepalaKeluarga.toLowerCase().contains(_searchQuery.toLowerCase()) ||
          w.noKk.contains(_searchQuery) ||
          w.noRumah.toLowerCase().contains(_searchQuery.toLowerCase());
      
      if (_filterCategory == 'Semua') return matchesSearch;
      if (_filterCategory == 'Mampu') return matchesSearch && w.statusEkonomi == 'Mampu';
      if (_filterCategory == 'Kurang Mampu') return matchesSearch && w.statusEkonomi == 'Kurang Mampu';
      if (_filterCategory == 'Tetap') return matchesSearch && w.statusDomisili == 'Tetap';
      if (_filterCategory == 'Kontrak') return matchesSearch && w.statusDomisili == 'Kontrak';
      return matchesSearch;
    }).toList();

    return Scaffold(
      appBar: AppBar(
        title: const Text('Data Warga & Kepala Keluarga'),
        actions: [
          IconButton(
            icon: const Icon(Icons.person_add_alt_1),
            tooltip: 'Tambah Kepala Keluarga (KK)',
            onPressed: () => _showAddWargaDialog(context),
          ),
        ],
      ),
      body: Column(
        children: [
          // Search & Filter Bar
          Container(
            padding: const EdgeInsets.all(12),
            color: Colors.white,
            child: Column(
              children: [
                TextField(
                  onChanged: (val) => setState(() => _searchQuery = val),
                  decoration: const InputDecoration(
                    hintText: 'Cari nama kepala keluarga, NIK, blok rumah...',
                    prefixIcon: Icon(Icons.search, size: 20, color: AppTheme.textMuted),
                  ),
                ),
                const SizedBox(height: 10),
                SingleChildScrollView(
                  scrollDirection: Axis.horizontal,
                  child: Row(
                    children: ['Semua', 'Mampu', 'Kurang Mampu', 'Tetap', 'Kontrak'].map((category) {
                      final isSelected = _filterCategory == category;
                      return Padding(
                        padding: const EdgeInsets.only(right: 6.0),
                        child: FilterChip(
                          label: Text(category),
                          selected: isSelected,
                          onSelected: (_) => setState(() => _filterCategory = category),
                          selectedColor: AppTheme.primary.withOpacity(0.15),
                          checkmarkColor: AppTheme.primary,
                          labelStyle: TextStyle(
                            fontSize: 12,
                            color: isSelected ? AppTheme.primary : AppTheme.textDark,
                            fontWeight: isSelected ? FontWeight.bold : FontWeight.normal,
                          ),
                          shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                        ),
                      );
                    }).toList(),
                  ),
                ),
              ],
            ),
          ),
          const Divider(height: 1, color: AppTheme.border),

          // List Warga Cards
          Expanded(
            child: ListView.builder(
              padding: const EdgeInsets.all(14),
              itemCount: filteredWarga.length,
              itemBuilder: (context, index) {
                final warga = filteredWarga[index];
                return _buildWargaCard(warga);
              },
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildWargaCard(WargaModel warga) {
    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: AppTheme.radius,
        border: Border.all(color: AppTheme.border),
      ),
      child: ExpansionTile(
        tilePadding: const EdgeInsets.symmetric(horizontal: 14, vertical: 6),
        leading: CircleAvatar(
          backgroundColor: AppTheme.primary.withOpacity(0.12),
          child: Text(
            warga.namaKepalaKeluarga.substring(0, 1),
            style: const TextStyle(color: AppTheme.primary, fontWeight: FontWeight.bold),
          ),
        ),
        title: Text(
          warga.namaKepalaKeluarga,
          style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14, color: AppTheme.textDark),
        ),
        subtitle: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const SizedBox(height: 2),
            Text('${warga.noRumah} • KK: ${warga.noKk}', style: const TextStyle(fontSize: 12, color: AppTheme.textMuted)),
            const SizedBox(height: 4),
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                  decoration: BoxDecoration(
                    color: warga.statusDomisili == 'Tetap' ? Colors.blue.withOpacity(0.1) : Colors.orange.withOpacity(0.1),
                    borderRadius: AppTheme.radius,
                  ),
                  child: Text(warga.statusDomisili, style: TextStyle(fontSize: 10, color: warga.statusDomisili == 'Tetap' ? Colors.blue : Colors.orange, fontWeight: FontWeight.bold)),
                ),
                const SizedBox(width: 6),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                  decoration: BoxDecoration(
                    color: warga.statusEkonomi == 'Mampu' ? AppTheme.success.withOpacity(0.1) : Colors.purple.withOpacity(0.1),
                    borderRadius: AppTheme.radius,
                  ),
                  child: Text(warga.statusEkonomi, style: TextStyle(fontSize: 10, color: warga.statusEkonomi == 'Mampu' ? AppTheme.success : Colors.purple, fontWeight: FontWeight.bold)),
                ),
              ],
            ),
          ],
        ),
        children: [
          const Divider(height: 1, color: AppTheme.border),
          Container(
            padding: const EdgeInsets.all(12),
            color: const Color(0xFFFAFAFA),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text('Daftar Anggota (${warga.anggota.length} Orang)', style: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: AppTheme.textDark)),
                    InkWell(
                      onTap: () => _showAddAnggotaDialog(context, warga),
                      child: const Row(
                        children: [
                          Icon(Icons.add_circle_outline, size: 14, color: AppTheme.primary),
                          SizedBox(width: 4),
                          Text('Tambah Anggota', style: TextStyle(fontSize: 11, color: AppTheme.primary, fontWeight: FontWeight.bold)),
                        ],
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                ...warga.anggota.map((ang) => Container(
                  margin: const EdgeInsets.only(bottom: 6),
                  padding: const EdgeInsets.all(8),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: AppTheme.radius,
                    border: Border.all(color: AppTheme.border),
                  ),
                  child: Row(
                    children: [
                      Icon(ang.jenisKelamin == 'L' ? Icons.male : Icons.female, size: 18, color: ang.jenisKelamin == 'L' ? Colors.blue : Colors.pink),
                      const SizedBox(width: 8),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(ang.nama, style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600)),
                            Text('${ang.hubungan} • ${ang.pekerjaan}', style: const TextStyle(fontSize: 11, color: AppTheme.textMuted)),
                          ],
                        ),
                      ),
                      Text(ang.agama, style: const TextStyle(fontSize: 10, color: AppTheme.textMuted)),
                    ],
                  ),
                )),
                const SizedBox(height: 8),
                Row(
                  children: [
                    Expanded(
                      child: OutlinedButton.icon(
                        icon: const Icon(Icons.print, size: 16),
                        label: const Text('Kartu Iuran (PDF)', style: TextStyle(fontSize: 11)),
                        onPressed: () {
                          ScaffoldMessenger.of(context).showSnackBar(
                            SnackBar(content: Text('Mengunduh Kartu Iuran KK ${warga.namaKepalaKeluarga}...'), shape: RoundedRectangleBorder(borderRadius: AppTheme.radius)),
                          );
                        },
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: ElevatedButton.icon(
                        icon: const Icon(Icons.chat, size: 16),
                        label: const Text('WhatsApp', style: TextStyle(fontSize: 11)),
                        style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF25D366)),
                        onPressed: () {
                          ScaffoldMessenger.of(context).showSnackBar(
                            SnackBar(content: Text('Membuka WhatsApp ke ${warga.noHp}...'), shape: RoundedRectangleBorder(borderRadius: AppTheme.radius)),
                          );
                        },
                      ),
                    ),
                  ],
                )
              ],
            ),
          )
        ],
      ),
    );
  }

  void _showAddWargaDialog(BuildContext context) {
    final namaCtrl = TextEditingController();
    final noKkCtrl = TextEditingController();
    final nikCtrl = TextEditingController();
    final noRumahCtrl = TextEditingController();
    final hpCtrl = TextEditingController();

    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
        title: const Text('Tambah Kepala Keluarga (KK)', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
        content: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: namaCtrl, decoration: const InputDecoration(labelText: 'Nama Lengkap Kepala Keluarga')),
              const SizedBox(height: 8),
              TextField(controller: noKkCtrl, decoration: const InputDecoration(labelText: 'Nomor Kartu Keluarga (KK)')),
              const SizedBox(height: 8),
              TextField(controller: nikCtrl, decoration: const InputDecoration(labelText: 'NIK')),
              const SizedBox(height: 8),
              TextField(controller: noRumahCtrl, decoration: const InputDecoration(labelText: 'Nomor Unit / Blok Rumah (cth: Blok E2 No. 10)')),
              const SizedBox(height: 8),
              TextField(controller: hpCtrl, decoration: const InputDecoration(labelText: 'Nomor HP / WhatsApp')),
            ],
          ),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Batal')),
          ElevatedButton(
            onPressed: () {
              if (namaCtrl.text.isNotEmpty && noKkCtrl.text.isNotEmpty) {
                final newW = WargaModel(
                  id: DateTime.now().millisecondsSinceEpoch.toString(),
                  noKk: noKkCtrl.text,
                  namaKepalaKeluarga: namaCtrl.text,
                  nik: nikCtrl.text,
                  noRumah: noRumahCtrl.text,
                  noHp: hpCtrl.text,
                  statusDomisili: 'Tetap',
                  statusEkonomi: 'Mampu',
                  jumlahAnggota: 1,
                  anggota: [
                    AnggotaKeluargaModel(
                      id: '1',
                      nama: namaCtrl.text,
                      nik: nikCtrl.text,
                      hubungan: 'Kepala Keluarga',
                      jenisKelamin: 'L',
                      pekerjaan: 'Wiraswasta',
                      agama: 'Islam',
                    )
                  ],
                );
                setState(() {
                  dataService.addWarga(newW);
                });
                Navigator.pop(ctx);
              }
            },
            child: const Text('Simpan'),
          ),
        ],
      ),
    );
  }

  void _showAddAnggotaDialog(BuildContext context, WargaModel warga) {
    final namaCtrl = TextEditingController();
    final nikCtrl = TextEditingController();
    final hubCtrl = TextEditingController(text: 'Anak');
    final pekCtrl = TextEditingController();

    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
        title: Text('Tambah Anggota ke KK ${warga.namaKepalaKeluarga}', style: const TextStyle(fontSize: 15, fontWeight: FontWeight.bold)),
        content: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: namaCtrl, decoration: const InputDecoration(labelText: 'Nama Lengkap')),
              const SizedBox(height: 8),
              TextField(controller: nikCtrl, decoration: const InputDecoration(labelText: 'NIK')),
              const SizedBox(height: 8),
              TextField(controller: hubCtrl, decoration: const InputDecoration(labelText: 'Hubungan (Istri, Anak, Orang Tua)')),
              const SizedBox(height: 8),
              TextField(controller: pekCtrl, decoration: const InputDecoration(labelText: 'Pekerjaan')),
            ],
          ),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Batal')),
          ElevatedButton(
            onPressed: () {
              if (namaCtrl.text.isNotEmpty) {
                setState(() {
                  warga.anggota.add(AnggotaKeluargaModel(
                    id: DateTime.now().millisecondsSinceEpoch.toString(),
                    nama: namaCtrl.text,
                    nik: nikCtrl.text,
                    hubungan: hubCtrl.text,
                    jenisKelamin: 'L',
                    pekerjaan: pekCtrl.text.isNotEmpty ? pekCtrl.text : 'Pelajar',
                    agama: 'Islam',
                  ));
                });
                Navigator.pop(ctx);
              }
            },
            child: const Text('Tambah'),
          ),
        ],
      ),
    );
  }
}
