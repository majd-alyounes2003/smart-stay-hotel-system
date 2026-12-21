import 'package:flutter/material.dart';
import '../services/api.dart';
import 'booking_detail_screen.dart';

/// البحث عن غرف فاضية والحجز
class RoomsScreen extends StatefulWidget {
  const RoomsScreen({super.key});
  @override
  State<RoomsScreen> createState() => _RoomsScreenState();
}

class _RoomsScreenState extends State<RoomsScreen> {
  DateTimeRange _range = DateTimeRange(
    start: DateTime.now(),
    end: DateTime.now().add(const Duration(days: 2)),
  );
  int _guests = 2;
  List<dynamic> _results = [];
  bool _loading = false;
  bool _searched = false;

  String _fmt(DateTime d) => '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  Future<void> _pickDates() async {
    final picked = await showDateRangePicker(
      context: context,
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 365)),
      initialDateRange: _range,
    );
    if (picked != null && picked.duration.inDays >= 1) setState(() => _range = picked);
  }

  Future<void> _search() async {
    setState(() => _loading = true);
    try {
      final res = await Api.get('/rooms/available', {
        'check_in': _fmt(_range.start),
        'check_out': _fmt(_range.end),
        'guests': '$_guests',
      });
      setState(() { _results = res; _searched = true; });
    } catch (e) {
      _snack(e.toString());
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _book(Map<String, dynamic> type) async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (_) => AlertDialog(
        title: const Text('تأكيد الحجز'),
        content: Text('${type['name']}\n${_fmt(_range.start)} ← ${_fmt(_range.end)}\nالمجموع: \$${toD(type['total_price']).toStringAsFixed(2)}'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context, false), child: const Text('إلغاء')),
          FilledButton(onPressed: () => Navigator.pop(context, true), child: const Text('احجز')),
        ],
      ),
    );
    if (ok != true) return;

    try {
      final booking = await Api.post('/bookings', {
        'room_type_id': type['id'],
        'check_in': _fmt(_range.start),
        'check_out': _fmt(_range.end),
        'guests': _guests,
      });
      if (!mounted) return;
      _snack('تم الحجز! رمز الحجز: ${booking['code']}');
      Navigator.push(context, MaterialPageRoute(builder: (_) => BookingDetailScreen(bookingId: booking['id'])));
      _search();
    } catch (e) {
      _snack(e.toString());
    }
  }

  void _snack(String msg) => ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(msg)));

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('احجز غرفتك')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Card(
            child: Padding(
              padding: const EdgeInsets.all(12),
              child: Column(children: [
                ListTile(
                  leading: const Icon(Icons.date_range),
                  title: Text('${_fmt(_range.start)}  ←  ${_fmt(_range.end)}'),
                  subtitle: Text('${_range.duration.inDays} ليالي'),
                  onTap: _pickDates,
                ),
                Row(children: [
                  const Icon(Icons.people),
                  const SizedBox(width: 12),
                  const Text('عدد الأشخاص'),
                  const Spacer(),
                  IconButton(onPressed: _guests > 1 ? () => setState(() => _guests--) : null, icon: const Icon(Icons.remove_circle_outline)),
                  Text('$_guests', style: const TextStyle(fontSize: 18)),
                  IconButton(onPressed: _guests < 10 ? () => setState(() => _guests++) : null, icon: const Icon(Icons.add_circle_outline)),
                ]),
                const SizedBox(height: 8),
                SizedBox(
                  width: double.infinity,
                  child: FilledButton.icon(onPressed: _loading ? null : _search, icon: const Icon(Icons.search), label: const Text('دوّر على غرف فاضية')),
                ),
              ]),
            ),
          ),
          if (_loading) const Padding(padding: EdgeInsets.all(24), child: Center(child: CircularProgressIndicator())),
          if (_searched && _results.isEmpty && !_loading)
            const Padding(padding: EdgeInsets.all(24), child: Center(child: Text('ما في غرف فاضية بهالتواريخ'))),
          ..._results.map((t) => Card(
                clipBehavior: Clip.antiAlias,
                margin: const EdgeInsets.only(top: 12),
                child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                  if (t['image_url'] != null)
                    Image.network(t['image_url'], height: 160, width: double.infinity, fit: BoxFit.cover,
                        errorBuilder: (_, __, ___) => const SizedBox(height: 0)),
                  Padding(
                    padding: const EdgeInsets.all(12),
                    child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                      Text(t['name'], style: Theme.of(context).textTheme.titleLarge),
                      Text(t['description'] ?? '', style: const TextStyle(color: Colors.grey)),
                      const SizedBox(height: 8),
                      Row(children: [
                        Chip(label: Text('${t['free_rooms']} غرف فاضية')),
                        const Spacer(),
                        Text('\$${toD(t['total_price']).toStringAsFixed(0)}',
                            style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
                      ]),
                      SizedBox(width: double.infinity, child: FilledButton(onPressed: () => _book(t), child: const Text('احجز هلّق'))),
                    ]),
                  ),
                ]),
              )),
        ],
      ),
    );
  }
}
