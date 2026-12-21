import 'package:flutter/material.dart';
import '../services/api.dart';

/// منيو المطعم + السلة + إرسال الطلب
class MenuScreen extends StatefulWidget {
  const MenuScreen({super.key});
  @override
  State<MenuScreen> createState() => _MenuScreenState();
}

class _MenuScreenState extends State<MenuScreen> {
  List<dynamic> _categories = [];
  final Map<int, int> _cart = {};              // menu_item_id → العدد
  final Map<int, Map<String, dynamic>> _items = {}; // للوصول السريع لمعلومات الطبق
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    try {
      final res = await Api.get('/menu') as List;
      for (final c in res) {
        for (final i in c['items']) {
          _items[i['id']] = Map<String, dynamic>.from(i);
        }
      }
      setState(() { _categories = res; _loading = false; });
    } catch (e) {
      setState(() { _error = '$e'; _loading = false; });
    }
  }

  double get _total => _cart.entries.fold<double>(0.0, (sum, e) => sum + toD(_items[e.key]!['price']) * e.value);
  int get _count => _cart.values.fold(0, (a, b) => a + b);

  void _add(int id) => setState(() => _cart[id] = (_cart[id] ?? 0) + 1);
  void _remove(int id) => setState(() {
        if ((_cart[id] ?? 0) <= 1) {
          _cart.remove(id);
        } else {
          _cart[id] = _cart[id]! - 1;
        }
      });

  /// شاشة السلة: نوع الطلب + إضافة للفاتورة
  Future<void> _openCart() async {
    // منعرف إذا النزيل ساكن هلّق (مشان الروم سيرفس)
    Map<String, dynamic>? active;
    try {
      final me = await Api.me();
      active = me['active_booking'];
    } catch (_) {}
    if (!mounted) return;

    String type = active != null ? 'room_service' : 'table';
    bool chargeToRoom = active != null;
    final tableCtrl = TextEditingController();
    final notesCtrl = TextEditingController();

    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheet) => Padding(
          padding: EdgeInsets.only(left: 16, right: 16, top: 16, bottom: MediaQuery.of(ctx).viewInsets.bottom + 16),
          child: Column(mainAxisSize: MainAxisSize.min, crossAxisAlignment: CrossAxisAlignment.stretch, children: [
            Text('سلتك', style: Theme.of(ctx).textTheme.titleLarge),
            ..._cart.entries.map((e) => ListTile(
                  dense: true,
                  title: Text('${e.value}× ${_items[e.key]!['name']}'),
                  trailing: Text('\$${(toD(_items[e.key]!['price']) * e.value).toStringAsFixed(2)}'),
                )),
            const Divider(),
            SegmentedButton<String>(
              segments: [
                const ButtonSegment(value: 'table', label: Text('طاولة'), icon: Icon(Icons.table_restaurant)),
                ButtonSegment(value: 'room_service', label: const Text('روم سيرفس'), icon: const Icon(Icons.room_service), enabled: active != null),
              ],
              selected: {type},
              onSelectionChanged: (s) => setSheet(() => type = s.first),
            ),
            const SizedBox(height: 12),
            if (type == 'table') TextField(controller: tableCtrl, decoration: const InputDecoration(labelText: 'رقم الطاولة')),
            if (type == 'table') const SizedBox(height: 12),
            TextField(controller: notesCtrl, decoration: const InputDecoration(labelText: 'ملاحظات (مثلاً: بدون بصل)')),
            if (active != null)
              SwitchListTile(
                value: chargeToRoom,
                onChanged: (v) => setSheet(() => chargeToRoom = v),
                title: Text('أضف إلى فاتورة الغرفة ${active['room']['number']}'),
              ),
            const SizedBox(height: 8),
            FilledButton(
              onPressed: () async {
                Navigator.pop(ctx);
                await _submit(type: type, table: tableCtrl.text, notes: notesCtrl.text, chargeToRoom: chargeToRoom);
              },
              child: Text('أرسل الطلب · \$${_total.toStringAsFixed(2)}'),
            ),
          ]),
        ),
      ),
    );
  }

  Future<void> _submit({required String type, required String table, required String notes,
      required bool chargeToRoom, bool confirmAllergy = false}) async {
    final data = {
      'items': _cart.entries.map((e) => {'menu_item_id': e.key, 'quantity': e.value}).toList(),
      'type': type,
      'table_number': type == 'table' ? table : null,
      'notes': notes,
      'charge_to_room': chargeToRoom,
      'confirm_allergy': confirmAllergy,
    };
    try {
      await Api.post('/orders', data);
      setState(_cart.clear);
      _snack('وصل طلبك للمطبخ! تابعو من "طلباتي"');
    } on ApiException catch (e) {
      // تحذير الحساسية: منسأل النزيل إذا متأكد
      if (e.errors.containsKey('allergy') && mounted) {
        final ok = await showDialog<bool>(
          context: context,
          builder: (_) => AlertDialog(
            icon: const Icon(Icons.warning_amber, color: Colors.orange, size: 40),
            title: const Text('تحذير حساسية'),
            content: Text(e.firstError),
            actions: [
              TextButton(onPressed: () => Navigator.pop(context, false), child: const Text('رجوع')),
              FilledButton(onPressed: () => Navigator.pop(context, true), child: const Text('متأكد، كمّل')),
            ],
          ),
        );
        if (ok == true) {
          await _submit(type: type, table: table, notes: notes, chargeToRoom: chargeToRoom, confirmAllergy: true);
        }
      } else {
        _snack(e.firstError);
      }
    } catch (e) {
      _snack('$e');
    }
  }

  void _snack(String msg) {
    if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(msg)));
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('مطعم الفندق')),
      floatingActionButton: _count == 0
          ? null
          : FloatingActionButton.extended(
              onPressed: _openCart,
              icon: Badge(label: Text('$_count'), child: const Icon(Icons.shopping_bag)),
              label: Text('\$${_total.toStringAsFixed(2)}'),
            ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(child: Text(_error!))
              : ListView(
                  padding: const EdgeInsets.only(bottom: 90),
                  children: [
                    for (final cat in _categories) ...[
                      Padding(
                        padding: const EdgeInsets.fromLTRB(16, 16, 16, 4),
                        child: Text(cat['name'], style: Theme.of(context).textTheme.titleLarge),
                      ),
                      for (final item in cat['items'])
                        Card(
                          margin: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
                          child: ListTile(
                            leading: ClipRRect(
                              borderRadius: BorderRadius.circular(8),
                              child: item['image_url'] != null
                                  ? Image.network(item['image_url'], width: 56, height: 56, fit: BoxFit.cover,
                                      errorBuilder: (_, __, ___) => const Icon(Icons.fastfood, size: 40))
                                  : const Icon(Icons.fastfood, size: 40),
                            ),
                            title: Text(item['name']),
                            subtitle: Text([
                              '\$${toD(item['price']).toStringAsFixed(2)}',
                              if (item['allergens'] != null) '⚠ ${item['allergens']}',
                            ].join('  ·  ')),
                            trailing: Row(mainAxisSize: MainAxisSize.min, children: [
                              if ((_cart[item['id']] ?? 0) > 0) ...[
                                IconButton(onPressed: () => _remove(item['id']), icon: const Icon(Icons.remove_circle_outline)),
                                Text('${_cart[item['id']]}'),
                              ],
                              IconButton(onPressed: () => _add(item['id']), icon: const Icon(Icons.add_circle, color: Color(0xFFE36414))),
                            ]),
                          ),
                        ),
                    ],
                  ],
                ),
    );
  }
}
