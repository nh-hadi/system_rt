import 'package:flutter/material.dart';
import '../services/mock_data_service.dart';
import '../models/rt_models.dart';
import '../theme.dart';

class PengumumanPage extends StatefulWidget {
  const PengumumanPage({super.key});

  @override
  State<PengumumanPage> createState() => _PengumumanPageState();
}

class _PengumumanPageState extends State<PengumumanPage> {
  final dataService = MockDataService();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Pengumuman & Agenda RT'),
        actions: [
          IconButton(
            icon: const Icon(Icons.add_alert_outlined),
            tooltip: 'Buat Pengumuman Baru',
            onPressed: () => _showAddPengumumanDialog(context),
          ),
        ],
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(14),
        itemCount: dataService.pengumumanList.length,
        itemBuilder: (context, index) {
          final p = dataService.pengumumanList[index];

          return Container(
            margin: const EdgeInsets.only(bottom: 12),
            padding: const EdgeInsets.all(14),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: AppTheme.radius,
              border: Border.all(color: p.isPinned ? AppTheme.primary.withOpacity(0.5) : AppTheme.border),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Row(
                      children: [
                        if (p.isPinned) ...[
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                            decoration: BoxDecoration(
                              color: AppTheme.danger.withOpacity(0.1),
                              borderRadius: AppTheme.radius,
                            ),
                            child: const Row(
                              children: [
                                Icon(Icons.push_pin, size: 12, color: AppTheme.danger),
                                SizedBox(width: 2),
                                Text('PINNED', style: TextStyle(color: AppTheme.danger, fontSize: 10, fontWeight: FontWeight.bold)),
                              ],
                            ),
                          ),
                          const SizedBox(width: 6),
                        ],
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                          decoration: BoxDecoration(
                            color: AppTheme.primary.withOpacity(0.1),
                            borderRadius: AppTheme.radius,
                          ),
                          child: Text(p.kategori, style: const TextStyle(color: AppTheme.primary, fontSize: 10, fontWeight: FontWeight.bold)),
                        ),
                      ],
                    ),
                    Text(
                      '${p.tanggal.day}/${p.tanggal.month}/${p.tanggal.year}',
                      style: const TextStyle(fontSize: 11, color: AppTheme.textMuted),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                Text(p.judul, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.bold, color: AppTheme.textDark)),
                const SizedBox(height: 6),
                Text(p.isi, style: const TextStyle(fontSize: 12, color: AppTheme.textDark, height: 1.4)),
                const SizedBox(height: 10),
                Row(
                  children: [
                    const Icon(Icons.person_pin, size: 14, color: AppTheme.textMuted),
                    const SizedBox(width: 4),
                    Text('Diterbitkan oleh: ${p.penulis}', style: const TextStyle(fontSize: 11, color: AppTheme.textMuted)),
                  ],
                ),
              ],
            ),
          );
        },
      ),
    );
  }

  void _showAddPengumumanDialog(BuildContext context) {
    final judulCtrl = TextEditingController();
    final isiCtrl = TextEditingController();
    String kategori = 'Kegiatan Warga';
    bool isPinned = false;

    showDialog(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (context, setModalState) => AlertDialog(
          shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
          title: const Text('Buat Pengumuman Baru', style: TextStyle(fontSize: 15, fontWeight: FontWeight.bold)),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                DropdownButtonFormField<String>(
                  value: kategori,
                  decoration: const InputDecoration(labelText: 'Kategori'),
                  items: ['Kegiatan Warga', 'Keamanan', 'Kebersihan', 'Edaran Resmi', 'Info Darurat'].map((k) => DropdownMenuItem(value: k, child: Text(k, style: const TextStyle(fontSize: 12)))).toList(),
                  onChanged: (val) => setModalState(() => kategori = val!),
                ),
                const SizedBox(height: 8),
                TextField(controller: judulCtrl, decoration: const InputDecoration(labelText: 'Judul Pengumuman')),
                const SizedBox(height: 8),
                TextField(
                  controller: isiCtrl,
                  maxLines: 4,
                  decoration: const InputDecoration(labelText: 'Isi lengkap edaran / pengumuman'),
                ),
                const SizedBox(height: 8),
                CheckboxListTile(
                  contentPadding: EdgeInsets.zero,
                  title: const Text('Sematkan di bagian atas portal (PIN)', style: TextStyle(fontSize: 12)),
                  value: isPinned,
                  onChanged: (val) => setModalState(() => isPinned = val ?? false),
                ),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Batal')),
            ElevatedButton(
              onPressed: () {
                if (judulCtrl.text.isNotEmpty && isiCtrl.text.isNotEmpty) {
                  setState(() {
                    dataService.addPengumuman(PengumumanModel(
                      id: DateTime.now().millisecondsSinceEpoch.toString(),
                      judul: judulCtrl.text,
                      isi: isiCtrl.text,
                      tanggal: DateTime.now(),
                      kategori: kategori,
                      isPinned: isPinned,
                      penulis: 'Sekretariat RT 02',
                    ));
                  });
                  Navigator.pop(ctx);
                }
              },
              child: const Text('Terbitkan'),
            ),
          ],
        ),
      ),
    );
  }
}
