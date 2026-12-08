import 'package:flutter/material.dart';
import '../services/mock_data_service.dart';
import '../models/rt_models.dart';
import '../theme.dart';

class IuranPage extends StatefulWidget {
  const IuranPage({super.key});

  @override
  State<IuranPage> createState() => _IuranPageState();
}

class _IuranPageState extends State<IuranPage> with SingleTickerProviderStateMixin {
  final dataService = MockDataService();
  late TabController _tabController;

  String _formatCurrency(int amount) {
    return 'Rp ${amount.toString().replaceAllMapped(RegExp(r'(\d{1,3})(?=(\d{3})+(?!\d))'), (Match m) => '${m[1]}.')}';
  }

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
        title: const Text('Iuran & Keuangan Warga'),
        bottom: TabBar(
          controller: _tabController,
          labelColor: AppTheme.primary,
          unselectedLabelColor: AppTheme.textMuted,
          indicatorColor: AppTheme.primary,
          tabs: const [
            Tab(text: 'Tagihan Saya'),
            Tab(text: 'Semua Iuran RT'),
          ],
        ),
      ),
      body: TabBarView(
        controller: _tabController,
        children: [
          _buildTagihanSayaTab(),
          _buildSemuaIuranTab(),
        ],
      ),
      floatingActionButton: FloatingActionButton.extended(
        heroTag: 'fab_iuran',
        backgroundColor: AppTheme.primary,
        shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
        icon: const Icon(Icons.add, color: Colors.white),
        label: const Text('Buat Tagihan Baru', style: TextStyle(color: Colors.white)),
        onPressed: () => _showCreateIuranDialog(context),
      ),
    );
  }

  Widget _buildTagihanSayaTab() {
    return ListView(
      padding: const EdgeInsets.all(14),
      children: [
        // Summary Card
        Container(
          padding: const EdgeInsets.all(14),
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
                  color: AppTheme.primary.withOpacity(0.1),
                  borderRadius: AppTheme.radius,
                ),
                child: const Icon(Icons.account_balance_wallet, color: AppTheme.primary, size: 24),
              ),
              const SizedBox(width: 12),
              const Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text('Status Tagihan Keluarga', style: TextStyle(fontSize: 12, color: AppTheme.textMuted)),
                    SizedBox(height: 2),
                    Text('1 Tagihan Menunggu Pembayaran', style: TextStyle(fontSize: 13, fontWeight: FontWeight.bold, color: AppTheme.danger)),
                  ],
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 14),

        // List Tagihan
        ...dataService.iuranList.map((iuran) {
          final isLunas = iuran.status == 'Lunas';
          return Container(
            margin: const EdgeInsets.only(bottom: 10),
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
                      child: Text(iuran.jenis, style: const TextStyle(fontSize: 10, color: AppTheme.primary, fontWeight: FontWeight.bold)),
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                      decoration: BoxDecoration(
                        color: isLunas ? AppTheme.success.withOpacity(0.1) : AppTheme.warning.withOpacity(0.1),
                        borderRadius: AppTheme.radius,
                      ),
                      child: Text(
                        iuran.status,
                        style: TextStyle(
                          fontSize: 10,
                          fontWeight: FontWeight.bold,
                          color: isLunas ? AppTheme.success : AppTheme.warning,
                        ),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                Text(iuran.judul, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.bold, color: AppTheme.textDark)),
                const SizedBox(height: 4),
                Text(
                  'Nominal: ${_formatCurrency(iuran.nominal)} • Jatuh tempo: ${iuran.jatuhTempo.day}/${iuran.jatuhTempo.month}/${iuran.jatuhTempo.year}',
                  style: const TextStyle(fontSize: 12, color: AppTheme.textMuted),
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    if (!isLunas) ...[
                      Expanded(
                        child: ElevatedButton.icon(
                          icon: const Icon(Icons.qr_code_scanner, size: 16),
                          label: const Text('Bayar Sekarang (QRIS / Bank)'),
                          onPressed: () => _showPaymentModal(context, iuran),
                        ),
                      ),
                    ] else ...[
                      Expanded(
                        child: OutlinedButton.icon(
                          icon: const Icon(Icons.receipt, size: 16),
                          label: const Text('Unduh Kuitansi Digital'),
                          onPressed: () {
                            ScaffoldMessenger.of(context).showSnackBar(
                              SnackBar(
                                content: Text('Kuitansi digital untuk ${iuran.judul} berhasil diunduh.'),
                                shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                              ),
                            );
                          },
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
    );
  }

  Widget _buildSemuaIuranTab() {
    return ListView(
      padding: const EdgeInsets.all(14),
      children: [
        Container(
          padding: const EdgeInsets.all(14),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: AppTheme.radius,
            border: Border.all(color: AppTheme.border),
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text('Rekapitulasi Penagihan RT 02', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 13, color: AppTheme.textDark)),
              const SizedBox(height: 8),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text('Total Target Iuran Bulan Ini', style: TextStyle(fontSize: 12, color: AppTheme.textMuted)),
                  Text(_formatCurrency(4200000), style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 12)),
                ],
              ),
              const SizedBox(height: 4),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text('Sudah Terbayar / Verifikasi', style: TextStyle(fontSize: 12, color: AppTheme.textMuted)),
                  Text(_formatCurrency(3850000), style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 12, color: AppTheme.success)),
                ],
              ),
              const SizedBox(height: 8),
              LinearProgressIndicator(
                value: 0.91,
                backgroundColor: AppTheme.border,
                color: AppTheme.success,
                minHeight: 6,
                borderRadius: AppTheme.radius,
              ),
            ],
          ),
        ),
        const SizedBox(height: 14),
        const Text('Daftar Iuran Aktif Lingkungan', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 14, color: AppTheme.textDark)),
        const SizedBox(height: 8),
        ...dataService.iuranList.map((iuran) => Container(
          margin: const EdgeInsets.only(bottom: 8),
          padding: const EdgeInsets.all(12),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: AppTheme.radius,
            border: Border.all(color: AppTheme.border),
          ),
          child: Row(
            children: [
              const Icon(Icons.folder_shared_outlined, color: AppTheme.primary),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(iuran.judul, style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600)),
                    Text('${_formatCurrency(iuran.nominal)} • ${iuran.jenis}', style: const TextStyle(fontSize: 11, color: AppTheme.textMuted)),
                  ],
                ),
              ),
              ElevatedButton(
                style: ElevatedButton.styleFrom(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                  minimumSize: Size.zero,
                ),
                child: const Text('Verifikasi', style: TextStyle(fontSize: 11)),
                onPressed: () {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(content: const Text('Membuka panel verifikasi warga...'), shape: RoundedRectangleBorder(borderRadius: AppTheme.radius)),
                  );
                },
              ),
            ],
          ),
        )),
      ],
    );
  }

  void _showPaymentModal(BuildContext context, IuranModel iuran) {
    showModalBottomSheet(
      context: context,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(AppTheme.radiusVal))),
      builder: (ctx) => Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Konfirmasi Pembayaran: ${iuran.judul}', style: const TextStyle(fontSize: 15, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Text('Nominal Transfer: ${_formatCurrency(iuran.nominal)}', style: const TextStyle(fontSize: 13, color: AppTheme.primary, fontWeight: FontWeight.bold)),
            const Divider(height: 20),
            const Text('Metode Pembayaran Resmi RT 02:', style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold)),
            const SizedBox(height: 6),
            const Text('• Bank BCA: 873-019-2819 (a/n KAS RT 02 CLUSTER ORCHID E)'),
            const Text('• Bank Mandiri: 133-00-1928371-2 (a/n RT 02 RW 09 HARVEST CITY)'),
            const Text('• QRIS Dinamis Terpasang di Pos Satpam Utama'),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                icon: const Icon(Icons.upload_file),
                label: const Text('Unggah Bukti Struk / Transfer'),
                onPressed: () {
                  Navigator.pop(ctx);
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(
                      content: const Text('Bukti pembayaran berhasil dikirim! Menunggu verifikasi Bendahara.'),
                      shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                    ),
                  );
                },
              ),
            ),
          ],
        ),
      ),
    );
  }

  void _showCreateIuranDialog(BuildContext context) {
    final judulCtrl = TextEditingController();
    final nominalCtrl = TextEditingController();

    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
        title: const Text('Buat Tagihan Iuran Baru', style: TextStyle(fontSize: 15, fontWeight: FontWeight.bold)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(controller: judulCtrl, decoration: const InputDecoration(labelText: 'Judul Iuran (cth: Kas November 2026)')),
            const SizedBox(height: 8),
            TextField(controller: nominalCtrl, keyboardType: TextInputType.number, decoration: const InputDecoration(labelText: 'Nominal (Rp)')),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Batal')),
          ElevatedButton(
            onPressed: () {
              if (judulCtrl.text.isNotEmpty && nominalCtrl.text.isNotEmpty) {
                final nom = int.tryParse(nominalCtrl.text) ?? 50000;
                setState(() {
                  dataService.iuranList.insert(0, IuranModel(
                    id: DateTime.now().millisecondsSinceEpoch.toString(),
                    judul: judulCtrl.text,
                    periode: 'Bulan Berjalan',
                    nominal: nom,
                    jenis: 'Wajib Bulanan',
                    status: 'Belum Bayar',
                    jatuhTempo: DateTime.now().add(const Duration(days: 14)),
                  ));
                });
                Navigator.pop(ctx);
              }
            },
            child: const Text('Terbitkan Tagihan'),
          ),
        ],
      ),
    );
  }
}
