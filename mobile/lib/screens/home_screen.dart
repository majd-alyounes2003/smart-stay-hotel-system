import 'package:flutter/material.dart';
import 'rooms_screen.dart';
import 'menu_screen.dart';
import 'bookings_screen.dart';
import 'orders_screen.dart';
import 'profile_screen.dart';

/// الشاشة الرئيسية فيها شريط تنقل سفلي بخمس تبويبات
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
        destinations: const [
          NavigationDestination(icon: Icon(Icons.hotel), label: 'الغرف'),
          NavigationDestination(icon: Icon(Icons.restaurant_menu), label: 'المطعم'),
          NavigationDestination(icon: Icon(Icons.event_note), label: 'حجوزاتي'),
          NavigationDestination(icon: Icon(Icons.receipt_long), label: 'طلباتي'),
          NavigationDestination(icon: Icon(Icons.person), label: 'حسابي'),
        ],
      ),
    );
  }
}
