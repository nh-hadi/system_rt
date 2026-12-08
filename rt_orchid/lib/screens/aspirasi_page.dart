import 'package:flutter/material.dart';
import '../services/mock_data_service.dart';
import '../models/rt_models.dart';
import '../theme.dart';

class AspirasiPage extends StatefulWidget {
  const AspirasiPage({super.key});

  @override
  State<AspirasiPage> createState() => _AspirasiPageState();
}

class _AspirasiPageState extends State<AspirasiPage> {
  final dataService = MockDataService();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Aspirasi & Aduan Fasilitas Lingkungan'),
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(14),
        itemCount: dataService.aspirasiList.length,
        itemBuilder: (context, index) {
          final item = dataService.aspirasiList[index];
          final isDone = item.status == 'Selesai';

          return Container(
            margin: const EdgeInsets.only(bottom: 14),
            padding: const EdgeInsets.all(14),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: AppTheme.radius,
              border: Border.all(color: AppTheme.border),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                      decoration: BoxDecoration(
                        color: AppTheme.primary.withOpacity(0.1),
                        borderRadius: AppTheme.radius,
                      ),
                      child: Text(item.kategori, style: const TextStyle(fontSize: 10, color: AppTheme.primary, fontWeight: FontWeight.bold)),
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                      decoration: BoxDecoration(
                        color: isDone ? AppTheme.success.withOpacity(0.1) : AppTheme.warning.withOpacity(0.1),
                        borderRadius: AppTheme.radius,
                      ),
                      child: Text(
                        item.status,
                        style: TextStyle(
                          fontSize: 10,
                          fontWeight: FontWeight.bold,
                          color: isDone ? AppTheme.success : AppTheme.warning,
                        ),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                Text(item.judul, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.bold, color: AppTheme.textDark)),
                const SizedBox(height: 2),
                Text('Dari: ${item.pengirim} • ${item.tanggal.day}/${item.tanggal.month}/${item.tanggal.year}', style: const TextStyle(fontSize: 11, color: AppTheme.textMuted)),
                const SizedBox(height: 6),
                Text(item.pesan, style: const TextStyle(fontSize: 12, color: AppTheme.textDark)),
                
                // Balasan dari pengurus
                if (item.balasan.isNotEmpty) ...[
                  const Divider(height: 18, color: AppTheme.border),
                  const Text('Tanggapan Pengurus RT:', style: TextStyle(fontSize: 11, fontWeight: FontWeight.bold, color: AppTheme.textDark)),
                  const SizedBox(height: 6),
                  ...item.balasan.map((b) => Container(
                    padding: const EdgeInsets.all(8),
                    decoration: BoxDecoration(
                      color: const Color(0xFFF1F5F9),
                      borderRadius: AppTheme.radius,
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(b.pengirim, style: const TextStyle(fontSize: 11, fontWeight: FontWeight.bold, color: AppTheme.primaryDark)),
                        const SizedBox(height: 2),
                        Text(b.pesan, style: const TextStyle(fontSize: 11, color: AppTheme.textDark)),
                      ],
                    ),
                  )),
                ],
              ],
            ),
          );
        },
      ),
      floatingActionButton: FloatingActionButton.extended(
        backgroundColor: AppTheme.primary,
        shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
        icon: const Icon(Icons.edit_note, color: Colors.white),
        label: const Text('Kirim Aduan / Saran', style: TextStyle(color: Colors.white)),
        onPressed: () => _showAddAspirasiDialog(context),
      ),
    );
  }

  void _showAddAspirasiDialog(BuildContext context) {
    final judulCtrl = TextEditingController();
    final pesanCtrl = TextEditingController();
    String kategori = 'Fasilitas Umum';

    showDialog(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (context, setModalState) => AlertDialog(
          shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
          title: const Text('Tulis Aspirasi / Aduan Warga', style: TextStyle(fontSize: 15, fontWeight: FontWeight.bold)),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                DropdownButtonFormField<String>(
                  value: kategori,
                  decoration: const InputDecoration(labelText: 'Kategori Laporan'),
                  items: ['Fasilitas Umum', 'Kebersihan', 'Keamanan', 'Kegiatan Warga', 'Lainnya'].map((k) => DropdownMenuItem(value: k, child: Text(k, style: const TextStyle(fontSize: 12)))).toList(),
                  onChanged: (val) => setModalState(() => kategori = val!),
                ),
                const SizedBox(height: 8),
                TextField(controller: judulCtrl, decoration: const InputDecoration(labelText: 'Judul Laporan / Topik')),
                const SizedBox(height: 8),
                TextField(
                  controller: pesanCtrl,
                  maxLines: 3,
                  decoration: const InputDecoration(labelText: 'Isi aduan / saran secara lengkap'),
                ),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Batal')),
            ElevatedButton(
              onPressed: () {
                if (judulCtrl.text.isNotEmpty && pesanCtrl.text.isNotEmpty) {
                  setState(() {
                    dataService.addAspirasi(AspirasiModel(
                      id: DateTime.now().millisecondsSinceEpoch.toString(),
                      pengirim: '${dataService.userName} (${dataService.userNoRumah})',
                      judul: judulCtrl.text,
                      pesan: pesanCtrl.text,
                      kategori: kategori,
                      tanggal: DateTime.now(),
                      status: 'Menunggu Respon',
                      balasan: [],
                    ));
                  });
                  Navigator.pop(ctx);
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(
                      content: const Text('Aspirasi berhasil dikirim ke pengurus RT!'),
                      shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                    ),
                  );
                }
              },
              child: const Text('Kirim'),
            ),
          ],
        ),
      ),
    );
  }
}
