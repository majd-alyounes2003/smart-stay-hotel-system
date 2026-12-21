import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import 'rooms_screen.dart';
import 'menu_screen.dart';
import 'bookings_screen.dart';
import 'orders_screen.dart';
import 'profile_screen.dart';

/// Main screen with five tabs in the bottom bar.
class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});
  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  int _index = 0;

  final _pages = const [
    RoomsScreen(),
    MenuScreen(),
    BookingsScreen(),
    OrdersScreen(),
    ProfileScreen(),
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: IndexedStack(index: _index, children: _pages),
      bottomNavigationBar: NavigationBar(
        selectedIndex: _index,
        onDestinationSelected: (i) => setState(() => _index = i),
        destinations: [
          NavigationDestination(icon: const Icon(Icons.hotel_outlined), selectedIcon: const Icon(Icons.hotel), label: tr(context, 'nav.rooms')),
          NavigationDestination(icon: const Icon(Icons.restaurant_menu_outlined), selectedIcon: const Icon(Icons.restaurant_menu), label: tr(context, 'nav.restaurant')),
          NavigationDestination(icon: const Icon(Icons.event_note_outlined), selectedIcon: const Icon(Icons.event_note), label: tr(context, 'nav.bookings')),
          NavigationDestination(icon: const Icon(Icons.receipt_long_outlined), selectedIcon: const Icon(Icons.receipt_long), label: tr(context, 'nav.orders')),
          NavigationDestination(icon: const Icon(Icons.person_outline), selectedIcon: const Icon(Icons.person), label: tr(context, 'nav.profile')),
        ],
      ),
    );
  }
}
