import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import 'discover_screen.dart';
import 'rooms_screen.dart';
import 'menu_screen.dart';
import 'my_stay_screen.dart';
import 'profile_screen.dart';

/// The app's five tabs: Home, Rooms, Restaurant, My stay, Account.
class ShellScreen extends StatefulWidget {
  const ShellScreen({super.key});

  /// Switch tab from anywhere (e.g. the "Book a room" button on Home).
  static final tab = ValueNotifier<int>(0);
  static const home = 0, rooms = 1, restaurant = 2, stay = 3, account = 4;

  @override
  State<ShellScreen> createState() => _ShellScreenState();
}

class _ShellScreenState extends State<ShellScreen> {
  final _pages = const [
    DiscoverScreen(),
    RoomsScreen(),
    MenuScreen(),
    MyStayScreen(),
    ProfileScreen(),
  ];

  @override
  Widget build(BuildContext context) {
    return ValueListenableBuilder<int>(
      valueListenable: ShellScreen.tab,
      builder: (context, index, _) => Scaffold(
        body: IndexedStack(index: index, children: _pages),
        bottomNavigationBar: NavigationBar(
          selectedIndex: index,
          onDestinationSelected: (i) => ShellScreen.tab.value = i,
          destinations: [
            NavigationDestination(icon: const Icon(Icons.home_outlined), selectedIcon: const Icon(Icons.home), label: tr(context, 'nav.home')),
            NavigationDestination(icon: const Icon(Icons.hotel_outlined), selectedIcon: const Icon(Icons.hotel), label: tr(context, 'nav.rooms')),
            NavigationDestination(icon: const Icon(Icons.restaurant_menu_outlined), selectedIcon: const Icon(Icons.restaurant_menu), label: tr(context, 'nav.restaurant')),
            NavigationDestination(icon: const Icon(Icons.event_note_outlined), selectedIcon: const Icon(Icons.event_note), label: tr(context, 'nav.stay')),
            NavigationDestination(icon: const Icon(Icons.person_outline), selectedIcon: const Icon(Icons.person), label: tr(context, 'nav.profile')),
          ],
        ),
      ),
    );
  }
}
