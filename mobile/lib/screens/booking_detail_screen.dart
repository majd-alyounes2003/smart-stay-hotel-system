import 'package:flutter/material.dart';
import 'package:qr_flutter/qr_flutter.dart';
import '../services/api.dart';

/// تفاصيل الحجز: المفتاح الرقمي (QR) + الفاتورة الموحّدة
class BookingDetailScreen extends StatefulWidget {
  final int bookingId;
  const BookingDetailScreen({super.key, required this.bookingId});
  @override
  State<BookingDetailScreen> createState() => _BookingDetailScreenState();
}

class _BookingDetailScreenState extends State<BookingDetailScreen> {
  late Future<dynamic> _future;

  @override
  void initState() {
    super.initState();
    _load();
  }

  void _load() => _future = Api.get('/bookings/${widget.bookingId}');

  Future<void> _cancel() async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (_) => AlertDialog(
        title: const Text('إلغاء الحجز'),
        content: const Text('متأكد؟'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context, false), child: const Text('لا')),
          FilledButton(onPressed: () => Navigator.pop(context, true), child: const Text('إي، ألغي')),
        ],
      ),
    );
    if (ok != true) return;
    try {
      await Api.post('/bookings/${widget.bookingId}/cancel');
      setState(_load);
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('$e')));
    }
  }

  IconData _icon(String source) => switch (source) {
        'room' => Icons.hotel,
        'restaurant' => Icons.restaurant,
        _ => Icons.room_service,
      };

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('تفاصيل الحجز')),
      body: FutureBuilder(
        future: _future,
        builder: (context, snap) {
          if (snap.connectionState != ConnectionState.done) return const Center(child: CircularProgressIndicator());
          if (snap.hasError) return Center(child: Text('${snap.error}'));
          final b = snap.data as Map<String, dynamic>;
          final items = b['folio_items'] as List;
          final active = b['status'] == 'confirmed' || b['status'] == 'checked_in';

          return ListView(
            padding: const EdgeInsets.all(16),
            children: [
              // ===== المفتاح الرقمي =====
              Card(
                child: Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(children: [
                    const Text('المفتاح الرقمي', style: TextStyle(fontWeight: FontWeight.bold)),
                    const SizedBox(height: 8),
                    Opacity(
                      opacity: active ? 1 : 0.25,
                      child: QrImageView(data: b['code'], size: 180),
                    ),
                    Text(b['code'], style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold, letterSpacing: 2)),
                    Chip(label: Text(b['status_label'])),
                    if (b['status'] == 'checked_in') const Text('وجّه الـ QR عالقفل لتفتح غرفتك', style: TextStyle(color: Colors.grey)),
                  ]),
                ),
              ),
              Card(
                child: ListTile(
                  leading: const Icon(Icons.meeting_room),
                  title: Text('غرفة ${b['room']['number']} · ${b['room']['room_type']['name']}'),
                  subtitle: Text('${b['check_in']} ← ${b['check_out']} · ${b['nights']} ليالي · ${b['guests']} أشخاص'),
                ),
              ),
              // ===== الفاتورة الموحّدة =====
              Card(
                child: Padding(
                  padding: const EdgeInsets.all(12),
                  child: Column(children: [
                    const ListTile(leading: Icon(Icons.receipt_long), title: Text('الفاتورة الموحّدة', style: TextStyle(fontWeight: FontWeight.bold))),
                    ...items.map((it) => ListTile(
                          dense: true,
                          leading: Icon(_icon(it['source'])),
                          title: Text(it['description']),
                          trailing: Text('\$${toD(it['amount']).toStringAsFixed(2)}'),
                        )),
                    const Divider(),
                    ListTile(
                      title: const Text('المجموع', style: TextStyle(fontWeight: FontWeight.bold)),
                      trailing: Text('\$${toD(b['folio_total']).toStringAsFixed(2)}',
                          style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                    ),
                    if (b['paid'] == true) const Chip(label: Text('✔ تم الدفع'), backgroundColor: Color(0xFFD7F5DD)),
                  ]),
                ),
              ),
              if (b['status'] == 'confirmed')
                OutlinedButton.icon(onPressed: _cancel, icon: const Icon(Icons.cancel, color: Colors.red), label: const Text('إلغاء الحجز')),
            ],
          );
        },
      ),
    );
  }
}
