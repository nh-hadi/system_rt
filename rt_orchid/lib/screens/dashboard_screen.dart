import 'package:flutter/material.dart';
import '../services/mock_data_service.dart';
import '../theme.dart';
import 'warga_page.dart';
import 'pengurus_page.dart';
import 'iuran_page.dart';
import 'kas_page.dart';
import 'pengumuman_page.dart';
import 'surat_page.dart';
import 'aspirasi_page.dart';
import 'notifikasi_page.dart';
import 'profil_ktw_page.dart';
import 'pengaturan_page.dart';

class DashboardScreen extends StatefulWidget {
  final Function(int) onTabSelect;
  const DashboardScreen({super.key, required this.onTabSelect});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  final dataService = MockDataService();

  String _formatCurrency(int amount) {
    return 'Rp ${amount.toString().replaceAllMapped(RegExp(r'(\d{1,3})(?=(\d{3})+(?!\d))'), (Match m) => '${m[1]}.')}';
  }

  @override
  Widget build(BuildContext context) {
    final isPengurus = dataService.currentRole == 'Pengurus';

    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: PreferredSize(
        preferredSize: const Size.fromHeight(62),
        child: Container(
          decoration: const BoxDecoration(
            color: Colors.white,
            border: Border(bottom: BorderSide(color: AppTheme.border, width: 1)),
          ),
          child: SafeArea(
            bottom: false,
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 14.0),
              child: Row(
                children: [
                  Container(
                    width: 36,
                    height: 36,
                    decoration: BoxDecoration(
                      color: AppTheme.primary,
                      borderRadius: AppTheme.radius,
                      border: Border.all(color: const Color(0xFF1E176B)),
                    ),
                    child: const Center(
                      child: Text(
                        'RT',
                        style: TextStyle(color: Colors.white, fontWeight: FontWeight.w900, fontSize: 13),
                      ),
                    ),
                  ),
                  const SizedBox(width: 10),
                  Expanded(
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'CLUSTER ORCHID E',
                          style: TextStyle(
                            fontSize: 14,
                            fontWeight: FontWeight.w900,
                            letterSpacing: -0.2,
                            color: Color(0xFF0F172A),
                          ),
                        ),
                        Text(
                          'HARVEST CITY • RT 02 / RW 09 (${dataService.currentRole.toUpperCase()})',
                          style: const TextStyle(
                            fontSize: 9.5,
                            fontWeight: FontWeight.w700,
                            letterSpacing: 0.5,
                            color: Color(0xFF64748B),
                          ),
                        ),
                      ],
                    ),
                  ),
                  IconButton(
                    icon: const Icon(Icons.notifications_none_rounded, color: Color(0xFF0F172A), size: 22),
                    onPressed: () {
                      Navigator.push(context, MaterialPageRoute(builder: (_) => const NotifikasiPage()));
                    },
                  ),
                  InkWell(
                    onTap: () {
                      setState(() {
                        dataService.toggleRole();
                      });
                      ScaffoldMessenger.of(context).showSnackBar(
                        SnackBar(
                          content: Text('Beralih ke: Mode ${dataService.currentRole}'),
                          duration: const Duration(seconds: 1),
                          behavior: SnackBarBehavior.floating,
                          shape: RoundedRectangleBorder(borderRadius: AppTheme.radius),
                        ),
                      );
                    },
                    borderRadius: AppTheme.radius,
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4.5),
                      decoration: BoxDecoration(
                        color: isPengurus ? const Color(0xFF2A2185).withOpacity(0.1) : const Color(0xFFFEF3C7),
                        borderRadius: AppTheme.radius,
                        border: Border.all(
                          color: isPengurus ? const Color(0xFF2A2185) : const Color(0xFFF59E0B),
                          width: 1,
                        ),
                      ),
                      child: Row(
                        children: [
                          Icon(
                            isPengurus ? Icons.admin_panel_settings : Icons.person,
                            size: 13,
                            color: isPengurus ? const Color(0xFF2A2185) : const Color(0xFFB45309),
                          ),
                          const SizedBox(width: 4),
                          Text(
                            dataService.currentRole,
                            style: TextStyle(
                              fontSize: 10,
                              fontWeight: FontWeight.w800,
                              color: isPengurus ? const Color(0xFF2A2185) : const Color(0xFFB45309),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ),
      ),
      body: RefreshIndicator(
        color: AppTheme.primary,
        onRefresh: () async => setState(() {}),
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(14.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // 1. EXACT WEB HERO BANNER (Selamat Datang, Hadi Prasetyo)
              _buildWebHeroBanner(isPengurus),
              const SizedBox(height: 14),

              // 2. 4 METRIC CARDS PERSIS WEB SISTEM RT (Kependudukan, Pengurus, Saldo Kas, Kepatuhan)
              _buildWeb4MetricCards(),
              const SizedBox(height: 14),

              // 3. FULL ANALYTICS GRAPH & DEMOGRAPHY
              _buildTrendArusKasCard(),
              const SizedBox(height: 14),
              _buildStatusHunianCard(),
              const SizedBox(height: 14),

              // 4. PANEL MENU LENGKAP RT (FITUR KHUSUS MOBILE APP)
              _buildSectionHeader('Menu Layanan Administrasi & Warga Lengkap', Icons.grid_view_rounded),
              const SizedBox(height: 10),
              _buildQuickModulesGrid(context),
              const SizedBox(height: 16),

              // 5. PENGUMUMAN & AGENDA TERBARU (WEB REPLICA)
              _buildSectionHeader('Pengumuman & Agenda Penting Cluster', Icons.campaign_rounded),
              const SizedBox(height: 8),
              _buildWebPengumumanCard(context),
              const SizedBox(height: 16),

              // 6. TAGIHAN SAYA & IURAN BULAN BERJALAN
              _buildSectionHeader('Status Pembayaran Iuran Bulan Ini', Icons.receipt_long_rounded),
              const SizedBox(height: 8),
              _buildWebIuranStatusList(context),
              const SizedBox(height: 20),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildSectionHeader(String title, IconData icon) {
    return Row(
      children: [
        Icon(icon, size: 16, color: AppTheme.primary),
        const SizedBox(width: 6),
        Text(
          title,
          style: const TextStyle(
            fontSize: 13,
            fontWeight: FontWeight.w800,
            color: Color(0xFF0F172A),
            letterSpacing: -0.2,
          ),
        ),
      ],
    );
  }

  // REPLIKA EXACT DARI HERO BANNER WEB SISTEM RT (welcome.blade.php Line 36-93)
  Widget _buildWebHeroBanner(bool isPengurus) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [Color(0xFF020617), Color(0xFF1E176B), Color(0xFF172554)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: AppTheme.radius,
        border: Border.all(color: const Color(0xFF312E81).withOpacity(0.6), width: 1.0),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF1E176B).withOpacity(0.25),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                decoration: BoxDecoration(
                  color: const Color(0xFFFBBF24),
                  borderRadius: AppTheme.radius,
                ),
                child: Row(
                  children: [
                    Container(
                      width: 5,
                      height: 5,
                      decoration: const BoxDecoration(
                        color: Color(0xFF020617),
                        shape: BoxShape.circle,
                      ),
                    ),
                    const SizedBox(width: 5),
                    Text(
                      isPengurus ? 'PANEL EKSEKUTIF PENGURUS RT' : 'PORTAL LAYANAN WARGA',
                      style: const TextStyle(
                        color: Color(0xFF020617),
                        fontSize: 9,
                        fontWeight: FontWeight.w900,
                        letterSpacing: 0.6,
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(width: 8),
              const Row(
                children: [
                  Icon(Icons.wifi_tethering, color: Color(0xFF34D399), size: 12),
                  SizedBox(width: 4),
                  Text('RT 02 / RW 09 Online', style: TextStyle(color: Color(0xFFC7D2FE), fontSize: 10, fontWeight: FontWeight.w600)),
                ],
              ),
            ],
          ),
          const SizedBox(height: 12),
          Text(
            'Selamat Datang, ${dataService.userName} 👋',
            style: const TextStyle(
              color: Colors.white,
              fontSize: 18,
              fontWeight: FontWeight.w900,
              letterSpacing: -0.4,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            isPengurus
                ? 'Pusat komando dan monitoring real-time keuangan kas, kependudukan, serta pelayanan administrasi RT 02.'
                : 'Akses cepat pelayanan mandiri warga, pengecekan riwayat iuran, serta pengajuan surat pengantar resmi.',
            style: TextStyle(
              color: const Color(0xFFC7D2FE).withOpacity(0.85),
              fontSize: 11,
              height: 1.4,
            ),
          ),
          const SizedBox(height: 14),
          // Action Buttons Bar (Sama seperti Web)
          Row(
            children: [
              if (isPengurus) ...[
                Expanded(
                  child: OutlinedButton.icon(
                    style: OutlinedButton.styleFrom(
                      foregroundColor: Colors.white,
                      backgroundColor: Colors.white.withOpacity(0.1),
                      side: BorderSide(color: Colors.white.withOpacity(0.2)),
                    ),
                    icon: const Icon(Icons.person_add_alt_1, size: 14, color: Color(0xFFFDE047)),
                    label: const Text('+ Warga', style: TextStyle(fontSize: 11, fontWeight: FontWeight.bold)),
                    onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const WargaPage())),
                  ),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: ElevatedButton.icon(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: const Color(0xFFF59E0B),
                      foregroundColor: const Color(0xFF0F172A),
                    ),
                    icon: const Icon(Icons.add_circle, size: 14, color: Color(0xFF0F172A)),
                    label: const Text('+ IURAN BARU', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w900)),
                    onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const IuranPage())),
                  ),
                ),
              ] else ...[
                Expanded(
                  child: ElevatedButton.icon(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: const Color(0xFFF59E0B),
                      foregroundColor: const Color(0xFF0F172A),
                    ),
                    icon: const Icon(Icons.description, size: 14, color: Color(0xFF0F172A)),
                    label: const Text('AJUKAN SURAT', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w900)),
                    onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const SuratPage())),
                  ),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: OutlinedButton.icon(
                    style: OutlinedButton.styleFrom(
                      foregroundColor: Colors.white,
                      backgroundColor: Colors.white.withOpacity(0.1),
                      side: BorderSide(color: Colors.white.withOpacity(0.2)),
                    ),
                    icon: const Icon(Icons.chat_bubble_outline, size: 14, color: Color(0xFFFDE047)),
                    label: const Text('Aspirasi Warga', style: TextStyle(fontSize: 11, fontWeight: FontWeight.bold)),
                    onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const AspirasiPage())),
                  ),
                ),
              ],
            ],
          ),
        ],
      ),
    );
  }

  // 4 KARTU METRIK PERSIS SEPERTI DI WEB SISTEM RT (Line 96-169)
  Widget _buildWeb4MetricCards() {
    return GridView.count(
      crossAxisCount: 2,
      crossAxisSpacing: 8,
      mainAxisSpacing: 8,
      shrinkWrap: true,
      physics: const NeverScrollableScrollPhysics(),
      childAspectRatio: 1.55,
      children: [
        _buildSingleMetricCard(
          badgeTitle: 'KEPENDUDUKAN',
          mainValue: '${dataService.totalJiwa}',
          unit: 'Jiwa',
          icon: Icons.groups_rounded,
          iconColor: const Color(0xFF4F46E5),
          iconBg: const Color(0xFFEEF2FF),
          footerText: '${dataService.totalKk} Kepala Keluarga',
          footerIcon: Icons.check_circle_outline,
          footerColor: const Color(0xFF10B981),
        ),
        _buildSingleMetricCard(
          badgeTitle: 'PENGURUS AKTIF',
          mainValue: '${dataService.pengurusList.length}',
          unit: 'Personil',
          icon: Icons.shield_outlined,
          iconColor: const Color(0xFF2563EB),
          iconBg: const Color(0xFFEFF6FF),
          footerText: 'Aparatur RT 02',
          footerIcon: Icons.verified_user_outlined,
          footerColor: const Color(0xFF2563EB),
        ),
        _buildSingleMetricCard(
          badgeTitle: 'SALDO KAS RT',
          mainValue: _formatCurrency(dataService.saldoKasAktif),
          unit: '',
          icon: Icons.account_balance_wallet_outlined,
          iconColor: const Color(0xFF059669),
          iconBg: const Color(0xFFECFDF5),
          footerText: 'Kas Berjalan',
          footerIcon: Icons.trending_up,
          footerColor: const Color(0xFF059669),
          isCurrency: true,
        ),
        _buildSingleMetricCard(
          badgeTitle: 'KEPATUHAN IURAN',
          mainValue: '91%',
          unit: '',
          icon: Icons.pie_chart_outline_rounded,
          iconColor: const Color(0xFF7C3AED),
          iconBg: const Color(0xFFF5F3FF),
          footerText: '38/42 KK Lunas',
          footerIcon: Icons.done_all,
          footerColor: const Color(0xFF7C3AED),
        ),
      ],
    );
  }

  Widget _buildSingleMetricCard({
    required String badgeTitle,
    required String mainValue,
    required String unit,
    required IconData icon,
    required Color iconColor,
    required Color iconBg,
    required String footerText,
    required IconData footerIcon,
    required Color footerColor,
    bool isCurrency = false,
  }) {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: AppTheme.radius,
        border: Border.all(color: const Color(0xFFE2E8F0)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(badgeTitle, style: const TextStyle(fontSize: 8.5, fontWeight: FontWeight.w900, color: Color(0xFF94A3B8), letterSpacing: 0.5)),
              Container(
                width: 30,
                height: 30,
                decoration: BoxDecoration(
                  color: iconBg,
                  borderRadius: AppTheme.radius,
                  border: Border.all(color: iconColor.withOpacity(0.2)),
                ),
                child: Icon(icon, color: iconColor, size: 16),
              ),
            ],
          ),
          Row(
            crossAxisAlignment: CrossAxisAlignment.baseline,
            textBaseline: TextBaseline.alphabetic,
            children: [
              Flexible(
                child: Text(
                  mainValue,
                  style: TextStyle(
                    fontSize: isCurrency ? 13.5 : 18,
                    fontWeight: FontWeight.w900,
                    color: isCurrency ? const Color(0xFF059669) : const Color(0xFF0F172A),
                    letterSpacing: -0.3,
                  ),
                  overflow: TextOverflow.ellipsis,
                ),
              ),
              if (unit.isNotEmpty) ...[
                const SizedBox(width: 4),
                Text(unit, style: const TextStyle(fontSize: 10, fontWeight: FontWeight.w700, color: Color(0xFF94A3B8))),
              ],
            ],
          ),
          Container(
            padding: const EdgeInsets.only(top: 6),
            decoration: const BoxDecoration(
              border: Border(top: BorderSide(color: Color(0xFFF1F5F9), width: 1)),
            ),
            child: Row(
              children: [
                Icon(footerIcon, size: 11, color: footerColor),
                const SizedBox(width: 4),
                Expanded(
                  child: Text(
                    footerText,
                    style: TextStyle(fontSize: 9.5, fontWeight: FontWeight.w700, color: footerColor),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  // GRAFIK & ANALITIK KAS (welcome.blade.php Line 174-209)
  Widget _buildTrendArusKasCard() {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: AppTheme.radius,
        border: Border.all(color: const Color(0xFFE2E8F0)),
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
                  Text('TREND ARUS KAS (2026)', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w900, color: Color(0xFF0F172A))),
                  Text('Perbandingan Pemasukan Iuran vs Pengeluaran', style: TextStyle(fontSize: 9.5, color: Color(0xFF64748B))),
                ],
              ),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 3),
                decoration: BoxDecoration(
                  color: const Color(0xFFECFDF5),
                  borderRadius: AppTheme.radius,
                  border: Border.all(color: const Color(0xFF10B981).withOpacity(0.3)),
                ),
                child: const Text('SURPLUS AKTIF', style: TextStyle(color: Color(0xFF059669), fontSize: 9, fontWeight: FontWeight.w900)),
              ),
            ],
          ),
          const SizedBox(height: 12),
          // Bar Visualizer
          Row(
            children: [
              Expanded(
                flex: dataService.totalKasPemasukan,
                child: Container(
                  height: 10,
                  decoration: BoxDecoration(
                    color: const Color(0xFF10B981),
                    borderRadius: BorderRadius.horizontal(left: Radius.circular(AppTheme.radiusVal)),
                  ),
                ),
              ),
              Expanded(
                flex: dataService.totalKasPengeluaran,
                child: Container(
                  height: 10,
                  decoration: BoxDecoration(
                    color: const Color(0xFFEF4444),
                    borderRadius: BorderRadius.horizontal(right: Radius.circular(AppTheme.radiusVal)),
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              Expanded(
                child: Container(
                  padding: const EdgeInsets.all(8),
                  decoration: BoxDecoration(
                    color: const Color(0xFFECFDF5),
                    borderRadius: AppTheme.radius,
                    border: Border.all(color: const Color(0xFFA7F3D0)),
                  ),
                  child: Column(
                    children: [
                      const Text('TOTAL MASUK', style: TextStyle(fontSize: 8.5, fontWeight: FontWeight.w900, color: Color(0xFF059669))),
                      const SizedBox(height: 2),
                      Text(_formatCurrency(dataService.totalKasPemasukan), style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w900, color: Color(0xFF065F46))),
                    ],
                  ),
                ),
              ),
              const SizedBox(width: 8),
              Expanded(
                child: Container(
                  padding: const EdgeInsets.all(8),
                  decoration: BoxDecoration(
                    color: const Color(0xFFFEF2F2),
                    borderRadius: AppTheme.radius,
                    border: Border.all(color: const Color(0xFFFECACA)),
                  ),
                  child: Column(
                    children: [
                      const Text('TOTAL KELUAR', style: TextStyle(fontSize: 8.5, fontWeight: FontWeight.w900, color: Color(0xFFDC2626))),
                      const SizedBox(height: 2),
                      Text(_formatCurrency(dataService.totalKasPengeluaran), style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w900, color: Color(0xFF991B1B))),
                    ],
                  ),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  // STATUS HUNIAN RUMAH CLUSTER (welcome.blade.php Line 228-278)
  Widget _buildStatusHunianCard() {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: AppTheme.radius,
        border: Border.all(color: const Color(0xFFE2E8F0)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text('STATUS HUNIAN RUMAH', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w900, color: Color(0xFF0F172A))),
              Text('${dataService.totalKk} KK Terdata', style: const TextStyle(fontSize: 10, fontWeight: FontWeight.w800, color: Color(0xFF4338CA))),
            ],
          ),
          const SizedBox(height: 10),
          // Milik Sendiri (Tetap)
          Container(
            padding: const EdgeInsets.all(10),
            decoration: BoxDecoration(
              color: const Color(0xFFEEF2FF),
              borderRadius: AppTheme.radius,
              border: Border.all(color: const Color(0xFFC7D2FE)),
            ),
            child: Column(
              children: [
                const Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text('Rumah Milik Sendiri (Tetap)', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w800, color: Color(0xFF1E176B))),
                    Text('2 KK (67%)', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w900, color: Color(0xFF2A2185))),
                  ],
                ),
                const SizedBox(height: 6),
                ClipRRect(
                  borderRadius: AppTheme.radius,
                  child: const LinearProgressIndicator(value: 0.67, minHeight: 6, backgroundColor: Colors.white, color: Color(0xFF2A2185)),
                ),
              ],
            ),
          ),
          const SizedBox(height: 8),
          // Kontrak / Sewa
          Container(
            padding: const EdgeInsets.all(10),
            decoration: BoxDecoration(
              color: const Color(0xFFFFFBEB),
              borderRadius: AppTheme.radius,
              border: Border.all(color: const Color(0xFFFDE68A)),
            ),
            child: Column(
              children: [
                const Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text('Sewa / Kontrak', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w800, color: Color(0xFF92400E))),
                    Text('1 KK (33%)', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w900, color: Color(0xFFD97706))),
                  ],
                ),
                const SizedBox(height: 6),
                ClipRRect(
                  borderRadius: AppTheme.radius,
                  child: const LinearProgressIndicator(value: 0.33, minHeight: 6, backgroundColor: Colors.white, color: Color(0xFFD97706)),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  // 9 MODUL PANEL LENGKAP SISTEM RT
  Widget _buildQuickModulesGrid(BuildContext context) {
    final List<Map<String, dynamic>> modules = [
      {'title': 'Data Warga', 'sub': 'KK & Anggota', 'icon': Icons.groups_2_rounded, 'page': const WargaPage(), 'color': const Color(0xFF2A2185)},
      {'title': 'Iuran RT', 'sub': 'Tagihan & QRIS', 'icon': Icons.payments_rounded, 'page': const IuranPage(), 'color': const Color(0xFF0284C7)},
      {'title': 'Surat Online', 'sub': 'Pengantar RT', 'icon': Icons.mark_email_unread_rounded, 'page': const SuratPage(), 'color': const Color(0xFF7C3AED)},
      {'title': 'Buku Kas RT', 'sub': 'Keuangan Umum', 'icon': Icons.account_balance_wallet_rounded, 'page': const KasPage(), 'color': const Color(0xFF059669)},
      {'title': 'Pengurus RT', 'sub': 'Bagan Struktur', 'icon': Icons.badge_rounded, 'page': const PengurusPage(), 'color': const Color(0xFFD97706)},
      {'title': 'Pengumuman', 'sub': 'Edaran Warga', 'icon': Icons.campaign_rounded, 'page': const PengumumanPage(), 'color': const Color(0xFFDC2626)},
      {'title': 'Aspirasi', 'sub': 'Aduan & Saran', 'icon': Icons.chat_bubble_rounded, 'page': const AspirasiPage(), 'color': const Color(0xFF4F46E5)},
      {'title': 'Kartu KTW', 'sub': 'ID Digital Warga', 'icon': Icons.credit_card_rounded, 'page': const ProfilKtwPage(), 'color': const Color(0xFF334155)},
      {'title': 'Pengaturan', 'sub': 'Rekening Bank', 'icon': Icons.settings_rounded, 'page': const PengaturanPage(), 'color': const Color(0xFF475569)},
    ];

    return GridView.builder(
      shrinkWrap: true,
      physics: const NeverScrollableScrollPhysics(),
      gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
        crossAxisCount: 3,
        crossAxisSpacing: 8,
        mainAxisSpacing: 8,
        childAspectRatio: 1.05,
      ),
      itemCount: modules.length,
      itemBuilder: (context, index) {
        final item = modules[index];
        final col = item['color'] as Color;

        return InkWell(
          onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => item['page'] as Widget)),
          borderRadius: AppTheme.radius,
          child: Container(
            padding: const EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: AppTheme.radius,
              border: Border.all(color: const Color(0xFFE2E8F0)),
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Container(
                  width: 36,
                  height: 36,
                  decoration: BoxDecoration(
                    color: col.withOpacity(0.08),
                    borderRadius: AppTheme.radius,
                    border: Border.all(color: col.withOpacity(0.2)),
                  ),
                  child: Icon(item['icon'] as IconData, color: col, size: 19),
                ),
                const SizedBox(height: 6),
                Text(
                  item['title'] as String,
                  textAlign: TextAlign.center,
                  maxLines: 1,
                  style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w800, color: Color(0xFF0F172A)),
                ),
                Text(
                  item['sub'] as String,
                  textAlign: TextAlign.center,
                  maxLines: 1,
                  style: const TextStyle(fontSize: 8.5, color: Color(0xFF64748B)),
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  Widget _buildWebPengumumanCard(BuildContext context) {
    final pinned = dataService.pengumumanList.first;
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: AppTheme.radius,
        border: Border.all(color: const Color(0xFFE2E8F0)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
                decoration: BoxDecoration(
                  color: const Color(0xFFFEF2F2),
                  borderRadius: AppTheme.radius,
                  border: Border.all(color: const Color(0xFFEF4444).withOpacity(0.3)),
                ),
                child: const Text('DISEMATKAN', style: TextStyle(color: Color(0xFFDC2626), fontSize: 8.5, fontWeight: FontWeight.w900)),
              ),
              Text(
                '${pinned.tanggal.day}/${pinned.tanggal.month}/${pinned.tanggal.year}',
                style: const TextStyle(fontSize: 10, color: Color(0xFF64748B), fontWeight: FontWeight.w600),
              ),
            ],
          ),
          const SizedBox(height: 8),
          Text(pinned.judul, style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 13, color: Color(0xFF0F172A))),
          const SizedBox(height: 4),
          Text(pinned.isi, maxLines: 2, overflow: TextOverflow.ellipsis, style: const TextStyle(color: Color(0xFF64748B), fontSize: 11, height: 1.4)),
        ],
      ),
    );
  }

  Widget _buildWebIuranStatusList(BuildContext context) {
    return Column(
      children: dataService.iuranList.map((iuran) {
        final isLunas = iuran.status == 'Lunas';
        return Container(
          margin: const EdgeInsets.only(bottom: 8),
          padding: const EdgeInsets.all(12),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: AppTheme.radius,
            border: Border.all(color: const Color(0xFFE2E8F0)),
          ),
          child: Row(
            children: [
              Container(
                width: 34,
                height: 34,
                decoration: BoxDecoration(
                  color: isLunas ? const Color(0xFFECFDF5) : const Color(0xFFFFFBEB),
                  borderRadius: AppTheme.radius,
                ),
                child: Icon(
                  isLunas ? Icons.check_circle_outline : Icons.pending_actions,
                  color: isLunas ? const Color(0xFF10B981) : const Color(0xFFF59E0B),
                  size: 20,
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(iuran.judul, style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w800, color: Color(0xFF0F172A))),
                    const SizedBox(height: 2),
                    Text(
                      '${_formatCurrency(iuran.nominal)} • Periode: ${iuran.periode}',
                      style: const TextStyle(fontSize: 11, color: Color(0xFF64748B)),
                    ),
                  ],
                ),
              ),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                decoration: BoxDecoration(
                  color: isLunas ? const Color(0xFFECFDF5) : const Color(0xFFFFFBEB),
                  borderRadius: AppTheme.radius,
                  border: Border.all(color: (isLunas ? const Color(0xFF10B981) : const Color(0xFFF59E0B)).withOpacity(0.3)),
                ),
                child: Text(
                  iuran.status,
                  style: TextStyle(
                    fontSize: 10,
                    fontWeight: FontWeight.w900,
                    color: isLunas ? const Color(0xFF10B981) : const Color(0xFFD97706),
                  ),
                ),
              ),
            ],
          ),
        );
      }).toList(),
    );
  }
}
