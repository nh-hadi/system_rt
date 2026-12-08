import 'package:flutter/material.dart';
import '../services/mock_data_service.dart';
import '../models/rt_models.dart';
import '../theme.dart';

class SuratPage extends StatefulWidget {
  const SuratPage({super.key});

  @override
  State<SuratPage> createState() => _SuratPageState();
}

class _SuratPageState extends State<SuratPage> {
  final dataService = MockDataService();

  final List<String> _jenisSuratOptions = [
    'Surat Keterangan Domisili',
    'Surat Pengantar SKCK',
    'Surat Pengantar KTP / KK',
    'Surat Keterangan Usaha (SKU)',
    'Surat Keterangan Tidak Mampu (SKTM)',
    'Surat Keterangan Belum Menikah',
    'Surat Kematian / Kelahiran',
    'Surat Pengantar Pindah Domisili',
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Layanan Surat Pengantar Online'),
      ),
      body: ListView(
        padding: const EdgeInsets.all(14),
        children: [
          // Info Banner
          Container(
            padding: const EdgeInsets.all(14),
            decoration: BoxDecoration(
              color: AppTheme.primary.withOpacity(0.08),
              borderRadius: AppTheme.radius,
              border: Border.all(color: AppTheme.primary.withOpacity(0.2)),
            ),
            child: const Row(
              children: [
                Icon(Icons.info_outline, color: AppTheme.primary, size: 22),
                SizedBox(width: 10),
                Expanded(
                  child: Text(
                    'Surat pengantar RT 02 / RW 09 dicetak otomatis dengan format resmi, nomor surat dan QR-Code verifikasi Ketua RT.',
                    style: TextStyle(fontSize: 12, color: AppTheme.primaryDark),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 14),

          // Header List
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text('Riwayat Pengajuan Surat', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 14, color: AppTheme.textDark)),
              Text('${dataService.suratList.length} Pengajuan', style: const TextStyle(fontSize: 12, color: AppTheme.textMuted)),
            ],
          ),
          const SizedBox(height: 10),

          // List Surat
          ...dataService.suratList.map((surat) {
            final isApproved = surat.status == 'Disetujui';
            final isWaiting = surat.status == 'Menunggu';
            final statusColor = isApproved ? AppTheme.success : (isWaiting ? AppTheme.warning : AppTheme.danger);

            return Container(
              margin: const EdgeInsets.only(bottom: 12),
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
                          color: statusColor.withOpacity(0.1),
                          borderRadius: AppTheme.radius,
                        ),
                        child: Text(
                          surat.status.toUpperCase(),
                          style: TextStyle(color: statusColor, fontSize: 10, fontWeight: FontWeight.bold),
                        ),
                      ),
                      Text(
                        '${surat.tanggalPengajuan.day}/${surat.tanggalPengajuan.month}/${surat.tanggalPengajuan.year}',
                        style: const TextStyle(fontSize: 11, color: AppTheme.textMuted),
                      ),
                    ],
                  ),
                  const SizedBox(height: 8),
                  Text(surat.jenisSurat, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.bold, color: AppTheme.textDark)),
                  const SizedBox(height: 2),
                  Text('No: ${surat.nomorSurat} • Pemohon: ${surat.pemohon}', style: const TextStyle(fontSize: 12, color: AppTheme.textMuted)),
                  const SizedBox(height: 6),
                  Container(
                    width: double.infinity,
                    padding: const EdgeInsets.all(8),
                    decoration: BoxDecoration(
                      color: const Color(0xFFF8FAFC),
                      borderRadius: AppTheme.radius,
                    ),
                    child: Text('Keperluan: ${surat.keperluan}', style: const TextStyle(fontSize: 11, color: AppTheme.textDark)),
                  ),
                  if (surat.catatan != null) ...[
                    const SizedBox(height: 6),
                    Text('Catatan RT: ${surat.catatan}', style: const TextStyle(fontSize: 11, color: AppTheme.textMuted, fontStyle: FontStyle.italic)),
                  ],
                  const SizedBox(height: 10),
                  Row(
                    children: [
                      if (isApproved) ...[
                        Expanded(
                          child: ElevatedButton.icon(
                            icon: const Icon(Icons.print, size: 16),
                            label: const Text('Cetak Surat Resmi (PDF)'),
                            onPressed: () {
                              ScaffoldMessenger.of(context).showSnackBar(
                                SnackBar(
                                  content: Text('Mengunduh Surat Resmi: ${surat.nomorSurat}...'),
                                  shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                                ),
                              );
                            },
                          ),
                        ),
                      ] else ...[
                        Expanded(
                          child: OutlinedButton.icon(
                            icon: const Icon(Icons.hourglass_empty, size: 16),
                            label: const Text('Sedang Diproses Pengurus'),
                            onPressed: null,
                          ),
                        ),
                      ],
                    ],
                  ),
                ],
              ),
            );
          }),
        ],
      ),
      floatingActionButton: FloatingActionButton.extended(
        heroTag: 'fab_surat',
        backgroundColor: AppTheme.primary,
        shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
        icon: const Icon(Icons.note_add_outlined, color: Colors.white),
        label: const Text('Ajukan Surat Baru', style: TextStyle(color: Colors.white)),
        onPressed: () => _showAjukanSuratDialog(context),
      ),
    );
  }

  void _showAjukanSuratDialog(BuildContext context) {
    String selectedJenis = _jenisSuratOptions.first;
    final pemohonCtrl = TextEditingController(text: dataService.userName);
    final nikCtrl = TextEditingController(text: dataService.userNik);
    final keperluanCtrl = TextEditingController();

    showDialog(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (context, setModalState) => AlertDialog(
          shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
          title: const Text('Form Pengajuan Surat Pengantar', style: TextStyle(fontSize: 15, fontWeight: FontWeight.bold)),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('Pilih Jenis Surat Pengantar:', style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold)),
                const SizedBox(height: 4),
                DropdownButtonFormField<String>(
                  value: selectedJenis,
                  isExpanded: true,
                  decoration: const InputDecoration(),
                  items: _jenisSuratOptions.map((j) => DropdownMenuItem(value: j, child: Text(j, style: const TextStyle(fontSize: 12)))).toList(),
                  onChanged: (val) => setModalState(() => selectedJenis = val!),
                ),
                const SizedBox(height: 8),
                TextField(controller: pemohonCtrl, decoration: const InputDecoration(labelText: 'Nama Pemohon')),
                const SizedBox(height: 8),
                TextField(controller: nikCtrl, decoration: const InputDecoration(labelText: 'NIK Pemohon')),
                const SizedBox(height: 8),
                TextField(
                  controller: keperluanCtrl,
                  maxLines: 2,
                  decoration: const InputDecoration(labelText: 'Keperluan Surat (Jelaskan secara detail)'),
                ),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Batal')),
            ElevatedButton(
              onPressed: () {
                if (keperluanCtrl.text.isNotEmpty) {
                  final newSurat = SuratModel(
                    id: DateTime.now().millisecondsSinceEpoch.toString(),
                    nomorSurat: '04${dataService.suratList.length + 1}/SP-RT02/X/2026',
                    jenisSurat: selectedJenis,
                    pemohon: pemohonCtrl.text,
                    nik: nikCtrl.text,
                    keperluan: keperluanCtrl.text,
                    tanggalPengajuan: DateTime.now(),
                    status: 'Menunggu',
                    catatan: 'Menunggu verifikasi Ketua / Sekretaris RT',
                  );
                  setState(() {
                    dataService.addSurat(newSurat);
                  });
                  Navigator.pop(ctx);
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(
                      content: const Text('Pengajuan surat berhasil dikirim ke pengurus RT!'),
                      shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                    ),
                  );
                }
              },
              child: const Text('Kirim Pengajuan'),
            ),
          ],
        ),
      ),
    );
  }
}
