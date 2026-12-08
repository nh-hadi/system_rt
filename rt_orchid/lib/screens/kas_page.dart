import 'package:flutter/material.dart';
import '../services/mock_data_service.dart';
import '../models/rt_models.dart';
import '../theme.dart';

class KasPage extends StatefulWidget {
  const KasPage({super.key});

  @override
  State<KasPage> createState() => _KasPageState();
}

class _KasPageState extends State<KasPage> {
  final dataService = MockDataService();
  String _filterTipe = 'Semua';

  String _formatCurrency(int amount) {
    return 'Rp ${amount.toString().replaceAllMapped(RegExp(r'(\d{1,3})(?=(\d{3})+(?!\d))'), (Match m) => '${m[1]}.')}';
  }

  @override
  Widget build(BuildContext context) {
    final filtered = dataService.kasList.where((k) {
      if (_filterTipe == 'Semua') return true;
      return k.tipe == _filterTipe;
    }).toList();

    return Scaffold(
      appBar: AppBar(
        title: const Text('Buku Kas Umum Digital RT'),
        actions: [
          IconButton(
            icon: const Icon(Icons.picture_as_pdf_outlined),
            tooltip: 'Cetak Laporan Kas (PDF)',
            onPressed: () {
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(
                  content: const Text('Laporan PDF Buku Kas Umum sedang diexport...'),
                  shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                ),
              );
            },
          ),
        ],
      ),
      body: Column(
        children: [
          // Saldo Header Card
          Container(
            width: double.infinity,
            margin: const EdgeInsets.all(14),
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: AppTheme.primaryDark,
              borderRadius: AppTheme.radius,
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('Total Saldo Kas Berjalan', style: TextStyle(color: Colors.white70, fontSize: 12)),
                const SizedBox(height: 4),
                Text(
                  _formatCurrency(dataService.saldoKasAktif),
                  style: const TextStyle(color: Colors.white, fontSize: 22, fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 12),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Row(
                      children: [
                        const Icon(Icons.arrow_downward, color: Colors.greenAccent, size: 16),
                        const SizedBox(width: 4),
                        Text('Masuk: ${_formatCurrency(dataService.totalKasPemasukan)}', style: const TextStyle(color: Colors.white, fontSize: 11)),
                      ],
                    ),
                    Row(
                      children: [
                        const Icon(Icons.arrow_upward, color: Colors.orangeAccent, size: 16),
                        const SizedBox(width: 4),
                        Text('Keluar: ${_formatCurrency(dataService.totalKasPengeluaran)}', style: const TextStyle(color: Colors.white, fontSize: 11)),
                      ],
                    ),
                  ],
                ),
              ],
            ),
          ),

          // Filter bar
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 14),
            child: Row(
              children: ['Semua', 'Pemasukan', 'Pengeluaran'].map((tipe) {
                final isSelected = _filterTipe == tipe;
                return Padding(
                  padding: const EdgeInsets.only(right: 8),
                  child: ChoiceChip(
                    label: Text(tipe),
                    selected: isSelected,
                    onSelected: (_) => setState(() => _filterTipe = tipe),
                    selectedColor: AppTheme.primary.withOpacity(0.15),
                    labelStyle: TextStyle(
                      color: isSelected ? AppTheme.primary : AppTheme.textDark,
                      fontWeight: isSelected ? FontWeight.bold : FontWeight.normal,
                      fontSize: 12,
                    ),
                    shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                  ),
                );
              }).toList(),
            ),
          ),
          const SizedBox(height: 8),

          // List Transaksi
          Expanded(
            child: ListView.builder(
              padding: const EdgeInsets.all(14),
              itemCount: filtered.length,
              itemBuilder: (context, index) {
                final item = filtered[index];
                final isMasuk = item.tipe == 'Pemasukan';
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
                      Container(
                        padding: const EdgeInsets.all(10),
                        decoration: BoxDecoration(
                          color: (isMasuk ? AppTheme.success : AppTheme.danger).withOpacity(0.1),
                          borderRadius: AppTheme.radius,
                        ),
                        child: Icon(
                          isMasuk ? Icons.arrow_downward : Icons.arrow_upward,
                          color: isMasuk ? AppTheme.success : AppTheme.danger,
                          size: 20,
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(item.judul, style: const TextStyle(fontSize: 13, fontWeight: FontWeight.bold, color: AppTheme.textDark)),
                            const SizedBox(height: 2),
                            Text(
                              '${item.kategori} • ${item.tanggal.day}/${item.tanggal.month}/${item.tanggal.year}',
                              style: const TextStyle(fontSize: 11, color: AppTheme.textMuted),
                            ),
                            const SizedBox(height: 2),
                            Text(item.keterangan, style: const TextStyle(fontSize: 11, color: AppTheme.textDark), maxLines: 1, overflow: TextOverflow.ellipsis),
                          ],
                        ),
                      ),
                      Text(
                        '${isMasuk ? '+' : '-'} ${_formatCurrency(item.nominal)}',
                        style: TextStyle(
                          fontSize: 13,
                          fontWeight: FontWeight.bold,
                          color: isMasuk ? AppTheme.success : AppTheme.danger,
                        ),
                      ),
                    ],
                  ),
                );
              },
            ),
          ),
        ],
      ),
      floatingActionButton: FloatingActionButton.extended(
        backgroundColor: AppTheme.primary,
        shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
        icon: const Icon(Icons.add_card, color: Colors.white),
        label: const Text('Catat Kas Baru', style: TextStyle(color: Colors.white)),
        onPressed: () => _showAddKasDialog(context),
      ),
    );
  }

  void _showAddKasDialog(BuildContext context) {
    final judulCtrl = TextEditingController();
    final nominalCtrl = TextEditingController();
    final ketCtrl = TextEditingController();
    String tipe = 'Pengeluaran';
    String kategori = 'Operasional';

    showDialog(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (context, setModalState) => AlertDialog(
          shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
          title: const Text('Pencatatan Transaksi Kas RT', style: TextStyle(fontSize: 15, fontWeight: FontWeight.bold)),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                Row(
                  children: [
                    Expanded(
                      child: RadioListTile<String>(
                        contentPadding: EdgeInsets.zero,
                        title: const Text('Pemasukan', style: TextStyle(fontSize: 12)),
                        value: 'Pemasukan',
                        groupValue: tipe,
                        onChanged: (val) => setModalState(() => tipe = val!),
                      ),
                    ),
                    Expanded(
                      child: RadioListTile<String>(
                        contentPadding: EdgeInsets.zero,
                        title: const Text('Pengeluaran', style: TextStyle(fontSize: 12)),
                        value: 'Pengeluaran',
                        groupValue: tipe,
                        onChanged: (val) => setModalState(() => tipe = val!),
                      ),
                    ),
                  ],
                ),
                TextField(controller: judulCtrl, decoration: const InputDecoration(labelText: 'Uraian / Keterangan Singkat')),
                const SizedBox(height: 8),
                TextField(controller: nominalCtrl, keyboardType: TextInputType.number, decoration: const InputDecoration(labelText: 'Nominal (Rp)')),
                const SizedBox(height: 8),
                TextField(controller: ketCtrl, decoration: const InputDecoration(labelText: 'Catatan Tambahan / Bukti Nota')),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Batal')),
            ElevatedButton(
              onPressed: () {
                if (judulCtrl.text.isNotEmpty && nominalCtrl.text.isNotEmpty) {
                  final nom = int.tryParse(nominalCtrl.text) ?? 0;
                  setState(() {
                    dataService.addKas(KasModel(
                      id: DateTime.now().millisecondsSinceEpoch.toString(),
                      judul: judulCtrl.text,
                      tipe: tipe,
                      nominal: nom,
                      kategori: kategori,
                      tanggal: DateTime.now(),
                      keterangan: ketCtrl.text.isNotEmpty ? ketCtrl.text : '-',
                    ));
                  });
                  Navigator.pop(ctx);
                }
              },
              child: const Text('Simpan'),
            ),
          ],
        ),
      ),
    );
  }
}
