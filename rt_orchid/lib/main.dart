import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'theme.dart';
import 'screens/dashboard_screen.dart';
import 'screens/warga_page.dart';
import 'screens/iuran_page.dart';
import 'screens/surat_page.dart';
import 'screens/profil_ktw_page.dart';
import 'screens/pengurus_page.dart';
import 'services/mock_data_service.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  
  SystemChrome.setEnabledSystemUIMode(SystemUiMode.edgeToEdge);

  SystemChrome.setSystemUIOverlayStyle(const SystemUiOverlayStyle(
    statusBarColor: Colors.transparent,
    statusBarIconBrightness: Brightness.dark,
    systemNavigationBarColor: Colors.transparent,
    systemNavigationBarDividerColor: Colors.transparent,
    systemNavigationBarIconBrightness: Brightness.dark,
    systemNavigationBarContrastEnforced: false,
  ));
  runApp(const RtOrchidApp());
}

class RtOrchidApp extends StatelessWidget {
  const RtOrchidApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Sistem RT Cluster Orchid E',
      debugShowCheckedModeBanner: false,
      theme: AppTheme.theme,
      home: const MainNavigationShell(),
    );
  }
}

class MainNavigationShell extends StatefulWidget {
  const MainNavigationShell({super.key});

  @override
  State<MainNavigationShell> createState() => _MainNavigationShellState();
}

class _MainNavigationShellState extends State<MainNavigationShell> {
  int _currentIndex = 0;
  final dataService = MockDataService();

  late final List<Widget> _pages;

  @override
  void initState() {
    super.initState();
    _pages = [
      DashboardScreen(onTabSelect: (index) {
        setState(() => _currentIndex = index);
      }),
      const WargaPage(),
      const IuranPage(),
      const SuratPage(),
      const PengurusPage(),
      const ProfilKtwPage(),
    ];
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.background,
      body: Stack(
        children: [
          // Content Area
          Positioned.fill(
            bottom: 74, // beri ruang agar tidak tertutup floating dock
            child: IndexedStack(
              index: _currentIndex,
              children: _pages,
            ),
          ),

          // REPLIKA ULTRA-MODERN PREMIUM FLOATING DOCK (Sistem RT Orchid)
          Positioned(
            left: 14,
            right: 14,
            bottom: 12,
            child: SafeArea(
              top: false,
              child: Container(
                height: 64,
                decoration: BoxDecoration(
                  gradient: const LinearGradient(
                    colors: [
                      Color(0xFF1E1766), // Deep Navy Pekat
                      Color(0xFF2A2185), // Biru Dongker Utama
                      Color(0xFF1E1766), // Deep Navy Pekat
                    ],
                    begin: Alignment.topLeft,
                    end: Alignment.bottomRight,
                  ),
                  borderRadius: AppTheme.radius,
                  border: Border.all(
                    color: const Color(0xFF818CF8).withOpacity(0.35),
                    width: 1.2,
                  ),
                  boxShadow: [
                    BoxShadow(
                      color: const Color(0xFF1E1766).withOpacity(0.6),
                      blurRadius: 18,
                      offset: const Offset(0, 6),
                    ),
                    BoxShadow(
                      color: Colors.black.withOpacity(0.2),
                      blurRadius: 8,
                      offset: const Offset(0, 2),
                    ),
                  ],
                ),
                padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 4),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceAround,
                  children: [
                    _buildDockItem(index: 0, label: 'Beranda', icon: Icons.roofing_rounded),
                    _buildDockItem(index: 1, label: 'Warga', icon: Icons.groups_2_rounded),
                    _buildDockItem(index: 2, label: 'Tagihan', icon: Icons.receipt_long_rounded),
                    _buildDockItem(index: 3, label: 'Surat', icon: Icons.description_rounded),
                    _buildDockItem(index: 4, label: 'Bagan RT', icon: Icons.account_tree_rounded),
                    _buildDockItem(index: 5, label: 'Profil KTW', icon: Icons.badge_rounded),
                  ],
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDockItem({
    required int index,
    required String label,
    required IconData icon,
  }) {
    final isSelected = _currentIndex == index;

    return Expanded(
      child: GestureDetector(
        behavior: HitTestBehavior.opaque,
        onTap: () {
          HapticFeedback.lightImpact();
          setState(() => _currentIndex = index);
        },
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 220),
          curve: Curves.easeOutCubic,
          padding: const EdgeInsets.symmetric(vertical: 3),
          decoration: BoxDecoration(
            color: isSelected ? const Color(0xFFFBBF24).withOpacity(0.18) : Colors.transparent,
            borderRadius: AppTheme.radius,
            border: isSelected
                ? Border.all(color: const Color(0xFFFBBF24).withOpacity(0.4), width: 1.0)
                : Border.all(color: Colors.transparent, width: 1.0),
          ),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              AnimatedScale(
                scale: isSelected ? 1.15 : 1.0,
                duration: const Duration(milliseconds: 200),
                child: Icon(
                  icon,
                  size: 20,
                  color: isSelected ? const Color(0xFFFDE047) : const Color(0xFFC7D2FE).withOpacity(0.7),
                ),
              ),
              const SizedBox(height: 3),
              Text(
                label,
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                style: TextStyle(
                  fontSize: 9,
                  fontWeight: isSelected ? FontWeight.w900 : FontWeight.w600,
                  color: isSelected ? const Color(0xFFFDE047) : const Color(0xFFC7D2FE).withOpacity(0.75),
                  letterSpacing: -0.2,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
