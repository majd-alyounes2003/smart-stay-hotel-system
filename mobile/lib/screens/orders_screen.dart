import 'dart:async';
import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../services/api.dart';
import '../theme.dart';

/// Order tracking; refreshes by itself every 10 seconds.
class OrdersScreen extends StatefulWidget {
  const OrdersScreen({super.key, this.embedded = false});

  /// Inside the "My stay" tab the page has no app bar of its own.
  final bool embedded;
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

  Color _color(String s) => switch (s) {
        'ready' || 'delivered' => Brand.success,
        'cancelled' => Brand.danger,
        _ => Brand.burgundy,
      };

  @override
  Widget build(BuildContext context) {
    final text = Theme.of(context).textTheme;
    return Scaffold(
      appBar: widget.embedded ? null : AppBar(title: Text(tr(context, 'orders.title')), actions: const [LanguageButton()]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _load,
              child: _orders.isEmpty
                  ? ListView(children: [Padding(padding: const EdgeInsets.all(40), child: Center(child: Text(tr(context, 'orders.none'))))])
                  : ListView.builder(
                      padding: const EdgeInsets.all(12),
                      itemCount: _orders.length,
                      itemBuilder: (_, i) {
                        final o = _orders[i];
                        final status = o['status'] as String;
                        final step = _steps.indexOf(status);
                        final items = (o['items'] as List)
                            .map((it) => '${it['quantity']} × ${trField(context, it['menu_item'], 'name')}')
                            .join(Localizations.localeOf(context).languageCode == 'en' ? ', ' : '، ');
                        final typeLabel = tr(context, o['type'] == 'room_service' ? 'menu.type_room' : 'menu.type_table');
                        return Card(
                          child: Padding(
                            padding: const EdgeInsets.all(14),
                            child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                              Row(children: [
                                Expanded(
                                  child: Text('${tr(context, 'orders.order_n', {'id': o['id']})} · $typeLabel',
                                      style: text.titleMedium?.copyWith(fontWeight: FontWeight.w600)),
                                ),
                                StatusChip(tr(context, 'status.order.$status'), color: _color(status)),
                              ]),
                              const SizedBox(height: 4),
                              Text(items, style: text.bodySmall?.copyWith(color: Brand.muted)),
                              const SizedBox(height: 10),
                              if (status != 'cancelled')
                                LinearProgressIndicator(value: (step + 1) / _steps.length, minHeight: 6, borderRadius: BorderRadius.circular(4)),
                              const SizedBox(height: 8),
                              Row(children: [
                                Text(money(o['total']), style: text.titleSmall?.copyWith(color: Brand.burgundy, fontWeight: FontWeight.w700)),
                                const SizedBox(width: 8),
                                if (o['charge_to_room'] == true)
                                  Text('(${tr(context, 'orders.on_bill')})', style: text.bodySmall?.copyWith(color: Brand.muted)),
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
