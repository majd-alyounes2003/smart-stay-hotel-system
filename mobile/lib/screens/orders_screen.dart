import 'dart:async';
import 'package:flutter/material.dart';
import '../services/api.dart';

/// تتبّع حالة الطلبات، وبيتحدّث لحالو كل 10 ثواني
class OrdersScreen extends StatefulWidget {
  const OrdersScreen({super.key});
  @override
  State<OrdersScreen> createState() => _OrdersScreenState();
}

class _OrdersScreenState extends State<OrdersScreen> {
  List<dynamic> _orders = [];
  bool _loading = true;
  Timer? _timer;

  static const _steps = ['new', 'preparing', 'ready', 'delivered'];

  @override
  void initState() {
    super.initState();
    _load();
    _timer = Timer.periodic(const Duration(seconds: 10), (_) => _load());
  }

  @override
  void dispose() {
    _timer?.cancel();
    super.dispose();
  }

  Future<void> _load() async {
    if (!Api.isLoggedIn) return;
    try {
      final res = await Api.get('/orders');
      if (mounted) setState(() { _orders = res; _loading = false; });
    } catch (_) {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('طلباتي')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _load,
              child: _orders.isEmpty
                  ? ListView(children: const [Padding(padding: EdgeInsets.all(40), child: Center(child: Text('ما عندك طلبات')))])
                  : ListView.builder(
                      padding: const EdgeInsets.all(12),
                      itemCount: _orders.length,
                      itemBuilder: (_, i) {
                        final o = _orders[i];
                        final step = _steps.indexOf(o['status']);
                        final items = (o['items'] as List).map((it) => '${it['quantity']}× ${it['menu_item']['name']}').join('، ');
                        return Card(
                          child: Padding(
                            padding: const EdgeInsets.all(12),
                            child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                              Row(children: [
                                Text('طلب #${o['id']} · ${o['type_label']}', style: const TextStyle(fontWeight: FontWeight.bold)),
                                const Spacer(),
                                Chip(label: Text(o['status_label'])),
                              ]),
                              Text(items, style: const TextStyle(color: Colors.grey)),
                              const SizedBox(height: 8),
                              // شريط تقدّم الطلب
                              if (o['status'] != 'cancelled')
                                LinearProgressIndicator(value: (step + 1) / _steps.length, minHeight: 6, borderRadius: BorderRadius.circular(4)),
                              const SizedBox(height: 6),
                              Row(children: [
                                Text('\$${toD(o['total']).toStringAsFixed(2)}', style: const TextStyle(fontWeight: FontWeight.bold)),
                                const SizedBox(width: 8),
                                if (o['charge_to_room'] == true) const Text('(عفاتورة الغرفة)', style: TextStyle(color: Colors.grey)),
                              ]),
                            ]),
                          ),
                        );
                      },
                    ),
            ),
    );
  }
}
