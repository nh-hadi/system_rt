import 'package:flutter/material.dart';
import '../services/mock_data_service.dart';
import '../theme.dart';

class NotifikasiPage extends StatefulWidget {
  const NotifikasiPage({super.key});

  @override
  State<NotifikasiPage> createState() => _NotifikasiPageState();
}

class _NotifikasiPageState extends State<NotifikasiPage> {
  final dataService = MockDataService();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Pusat Notifikasi'),
        actions: [
          TextButton(
            onPressed: () {
              setState(() {
                for (var n in dataService.notifikasiList) {
                  // Mark all read
                }
              });
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(
                  content: const Text('Semua notifikasi ditandai sudah dibaca.'),
                  shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                ),
              );
            },
            child: const Text('Tandai Dibaca', style: TextStyle(fontSize: 12)),
          ),
        ],
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(14),
        itemCount: dataService.notifikasiList.length,
        itemBuilder: (context, index) {
          final notif = dataService.notifikasiList[index];

          return Container(
            margin: const EdgeInsets.only(bottom: 10),
            padding: const EdgeInsets.all(14),
            decoration: BoxDecoration(
              color: notif.dibaca ? Colors.white : const Color(0xFFF0FDFA),
              borderRadius: AppTheme.radius,
              border: Border.all(color: notif.dibaca ? AppTheme.border : AppTheme.primaryLight),
            ),
            child: Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Icon(
                  notif.tipe == 'Keuangan' ? Icons.payment : (notif.tipe == 'Administrasi' ? Icons.article_outlined : Icons.forum_outlined),
                  color: AppTheme.primary,
                  size: 24,
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(notif.judul, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13, color: AppTheme.textDark)),
                          Text(
                            '${notif.waktu.hour.toString().padLeft(2, '0')}:${notif.waktu.minute.toString().padLeft(2, '0')}',
                            style: const TextStyle(fontSize: 11, color: AppTheme.textMuted),
                          ),
                        ],
                      ),
                      const SizedBox(height: 4),
                      Text(notif.pesan, style: const TextStyle(fontSize: 12, color: AppTheme.textDark)),
                    ],
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }
}
