import 'package:flutter/material.dart';
import 'package:qr_flutter/qr_flutter.dart';
import '../l10n/l10n.dart';
import '../services/api.dart';
import '../theme.dart';
import 'bookings_screen.dart' show bookingStatusColor;

/// Booking details: digital key (QR) and the unified bill.
class BookingDetailScreen extends StatefulWidget {
  final int bookingId;
  const BookingDetailScreen({super.key, required this.bookingId});
  @override
  State<BookingDetailScreen> createState() => _BookingDetailScreenState();
}

class _BookingDetailScreenState extends State<BookingDetailScreen> with ReloadOnLanguageChange {
  late Future<dynamic> _future;

  @override
  void initState() {
    super.initState();
    _load();
  }

  void _load() => _future = Api.get('/bookings/${widget.bookingId}');

  // Bill lines are written by the server in the current language.
  @override
  void onLanguageChanged() => setState(_load);

  Future<void> _cancel() async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text(tr(ctx, 'bookings.cancel')),
        content: Text(tr(ctx, 'bookings.cancel_q')),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: Text(tr(ctx, 'common.back'))),
          FilledButton(
            style: FilledButton.styleFrom(backgroundColor: Brand.danger),
            onPressed: () => Navigator.pop(ctx, true),
            child: Text(tr(ctx, 'bookings.cancel_yes')),
          ),
        ],
      ),
    );
    if (ok != true || !mounted) return;
    try {
      await Api.post('/bookings/${widget.bookingId}/cancel');
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(tr(context, 'bookings.cancelled'))));
      setState(_load);
    } on ApiException catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.firstError)));
    } catch (_) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(tr(context, 'error.connection'))));
    }
  }

  IconData _icon(String source) => switch (source) {
        'room' => Icons.hotel_outlined,
        'restaurant' => Icons.restaurant,
        _ => Icons.room_service_outlined,
      };

  @override
  Widget build(BuildContext context) {
    final text = Theme.of(context).textTheme;
    return Scaffold(
      appBar: AppBar(title: Text(tr(context, 'bookings.detail')), actions: const [LanguageButton()]),
      body: FutureBuilder(
        future: _future,
        builder: (context, snap) {
          if (snap.connectionState != ConnectionState.done) return const Center(child: CircularProgressIndicator());
          if (snap.hasError) {
            final msg = snap.error is ApiException ? (snap.error as ApiException).firstError : tr(context, 'error.connection');
            return Center(child: Padding(padding: const EdgeInsets.all(24), child: Text(msg, textAlign: TextAlign.center)));
          }
          final b = snap.data as Map<String, dynamic>;
          final items = b['folio_items'] as List;
          final status = b['status'] as String;
          final active = status == 'confirmed' || status == 'checked_in';

          return ListView(
            padding: const EdgeInsets.all(16),
            children: [
              // ===== Digital key =====
              Card(
                child: Padding(
                  padding: const EdgeInsets.all(20),
                  child: Column(children: [
                    Text(tr(context, 'bookings.key'), style: text.titleLarge),
                    const SizedBox(height: 12),
                    Opacity(
                      opacity: active ? 1 : 0.25,
                      child: Container(
                        padding: const EdgeInsets.all(10),
                        decoration: BoxDecoration(border: Border.all(color: Brand.sand), borderRadius: BorderRadius.circular(12)),
                        child: QrImageView(data: b['code'], size: 180, eyeStyle: const QrEyeStyle(eyeShape: QrEyeShape.square, color: Brand.deepBurgundy),
                            dataModuleStyle: const QrDataModuleStyle(dataModuleShape: QrDataModuleShape.square, color: Brand.deepBurgundy)),
                      ),
                    ),
                    const SizedBox(height: 10),
                    Text(b['code'], textDirection: TextDirection.ltr,
                        style: text.titleLarge?.copyWith(letterSpacing: 4, color: Brand.burgundy)),
                    const SizedBox(height: 6),
                    StatusChip(tr(context, 'status.booking.$status'), color: bookingStatusColor(status)),
                    if (status == 'checked_in')
                      Padding(
                        padding: const EdgeInsets.only(top: 10),
                        child: Text(tr(context, 'bookings.key_hint'), textAlign: TextAlign.center, style: text.bodySmall?.copyWith(color: Brand.muted)),
                      ),
                  ]),
                ),
              ),
              Card(
                child: ListTile(
                  leading: const Icon(Icons.meeting_room_outlined, color: Brand.burgundy),
                  title: Text('${trField(context, b['room']['room_type'], 'name')} · ${tr(context, 'common.room_n', {'number': b['room']['number']})}',
                      style: text.titleMedium?.copyWith(fontWeight: FontWeight.w600)),
                  subtitle: Text([
                    '${ltr(b['check_in'])} ${dateArrow(context)} ${ltr(b['check_out'])}',
                    tr(context, 'common.nights_n', {'n': b['nights']}),
                    tr(context, 'common.guests_n', {'n': b['guests']}),
                  ].join('  ·  ')),
                ),
              ),
              // ===== Unified bill =====
              Card(
                child: Padding(
                  padding: const EdgeInsets.all(12),
                  child: Column(children: [
                    ListTile(
                      leading: const Icon(Icons.receipt_long_outlined, color: Brand.burgundy),
                      title: Text(tr(context, 'bookings.bill'), style: text.titleLarge),
                    ),
                    ...items.map((it) => ListTile(
                          dense: true,
                          leading: Icon(_icon(it['source']), color: Brand.muted),
                          title: Text((it['label'] ?? it['description']).toString()),
                          trailing: Text(money(it['amount'])),
                        )),
                    const Divider(),
                    ListTile(
                      title: Text(tr(context, 'common.total'), style: const TextStyle(fontWeight: FontWeight.bold)),
                      trailing: Text(money(b['folio_total']), style: text.titleLarge?.copyWith(color: Brand.burgundy)),
                    ),
                    if (b['paid'] == true) StatusChip('✔ ${tr(context, 'bookings.paid')}', color: Brand.success),
                  ]),
                ),
              ),
              if (status == 'confirmed')
                Padding(
                  padding: const EdgeInsets.only(top: 8),
                  child: OutlinedButton.icon(
                    style: OutlinedButton.styleFrom(foregroundColor: Brand.danger, side: const BorderSide(color: Brand.danger)),
                    onPressed: _cancel,
                    icon: const Icon(Icons.cancel_outlined),
                    label: Text(tr(context, 'bookings.cancel')),
                  ),
                ),
            ],
          );
        },
      ),
    );
  }
}
