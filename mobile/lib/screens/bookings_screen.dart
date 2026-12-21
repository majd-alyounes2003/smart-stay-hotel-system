import 'package:flutter/material.dart';
import '../services/api.dart';
import 'booking_detail_screen.dart';

class BookingsScreen extends StatefulWidget {
  const BookingsScreen({super.key});
  @override
  State<BookingsScreen> createState() => _BookingsScreenState();
}

class _BookingsScreenState extends State<BookingsScreen> {
  late Future<dynamic> _future;

  @override
  void initState() {
    super.initState();
    _future = Api.get('/bookings');
  }

  Future<void> _refresh() async {
    setState(() => _future = Api.get('/bookings'));
    await _future;
  }

  Color _statusColor(String s) => switch (s) {
        'confirmed' => Colors.blue,
        'checked_in' => Colors.green,
        'checked_out' => Colors.grey,
        _ => Colors.red,
      };

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('حجوزاتي')),
      body: RefreshIndicator(
        onRefresh: _refresh,
        child: FutureBuilder(
          future: _future,
          builder: (context, snap) {
            if (snap.connectionState != ConnectionState.done) return const Center(child: CircularProgressIndicator());
            if (snap.hasError) return ListView(children: [Padding(padding: const EdgeInsets.all(24), child: Text('${snap.error}'))]);
            final list = snap.data as List;
            if (list.isEmpty) return ListView(children: const [Padding(padding: EdgeInsets.all(40), child: Center(child: Text('ما عندك حجوزات لسا')))]);
            return ListView.builder(
              padding: const EdgeInsets.all(12),
              itemCount: list.length,
              itemBuilder: (_, i) {
                final b = list[i];
                return Card(
                  child: ListTile(
                    leading: CircleAvatar(backgroundColor: _statusColor(b['status']), child: Text(b['room']['number'], style: const TextStyle(fontSize: 12, color: Colors.white))),
                    title: Text('${b['room']['room_type']['name']}'),
                    subtitle: Text('${b['check_in']} ← ${b['check_out']}\n${b['status_label']} · ${b['code']}'),
                    isThreeLine: true,
                    trailing: Text('\$${toD(b['folio_total']).toStringAsFixed(0)}'),
                    onTap: () async {
                      await Navigator.push(context, MaterialPageRoute(builder: (_) => BookingDetailScreen(bookingId: b['id'])));
                      _refresh();
                    },
                  ),
                );
              },
            );
          },
        ),
      ),
    );
  }
}
