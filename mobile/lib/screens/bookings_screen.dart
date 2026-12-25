import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../services/api.dart';
import '../theme.dart';
import 'booking_detail_screen.dart';

Color bookingStatusColor(String s) => switch (s) {
      'confirmed' => Brand.burgundy,
      'checked_in' => Brand.success,
      'checked_out' => Brand.muted,
      _ => Brand.danger,
    };

class BookingsScreen extends StatefulWidget {
  const BookingsScreen({super.key, this.embedded = false});

  /// Inside the "My stay" tab the page has no app bar of its own.
  final bool embedded;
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

  @override
  Widget build(BuildContext context) {
    final text = Theme.of(context).textTheme;
    return Scaffold(
      appBar: widget.embedded ? null : AppBar(title: Text(tr(context, 'bookings.title')), actions: const [LanguageButton()]),
      body: RefreshIndicator(
        onRefresh: _refresh,
        child: FutureBuilder(
          future: _future,
          builder: (context, snap) {
            if (snap.connectionState != ConnectionState.done) return const Center(child: CircularProgressIndicator());
            if (snap.hasError) {
              final msg = snap.error is ApiException ? (snap.error as ApiException).firstError : tr(context, 'error.connection');
              return ListView(children: [Padding(padding: const EdgeInsets.all(24), child: Text(msg, textAlign: TextAlign.center))]);
            }
            final list = snap.data as List;
            if (list.isEmpty) {
              return ListView(children: [
                Padding(padding: const EdgeInsets.all(40), child: Center(child: Text(tr(context, 'bookings.none')))),
              ]);
            }
            return ListView.builder(
              padding: const EdgeInsets.all(12),
              itemCount: list.length,
              itemBuilder: (_, i) {
                final b = list[i];
                final status = b['status'] as String;
                return Card(
                  child: InkWell(
                    borderRadius: BorderRadius.circular(14),
                    onTap: () async {
                      await Navigator.push(context, MaterialPageRoute(builder: (_) => BookingDetailScreen(bookingId: b['id'])));
                      _refresh();
                    },
                    child: Padding(
                      padding: const EdgeInsets.all(14),
                      child: Row(children: [
                        CircleAvatar(
                          radius: 24,
                          backgroundColor: bookingStatusColor(status).withValues(alpha: .12),
                          child: Text(b['room']['number'], style: TextStyle(fontWeight: FontWeight.w700, color: bookingStatusColor(status))),
                        ),
                        const SizedBox(width: 14),
                        Expanded(
                          child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                            Text(trField(context, b['room']['room_type'], 'name'), style: text.titleMedium?.copyWith(fontWeight: FontWeight.w600)),
                            Text('${ltr(b['check_in'])} ${dateArrow(context)} ${ltr(b['check_out'])}', style: text.bodySmall?.copyWith(color: Brand.muted)),
                            const SizedBox(height: 6),
                            Row(children: [
                              StatusChip(tr(context, 'status.booking.$status'), color: bookingStatusColor(status)),
                              const SizedBox(width: 8),
                              Text(b['code'], style: text.labelSmall?.copyWith(letterSpacing: 1)),
                            ]),
                          ]),
                        ),
                        Text(money(b['folio_total'], decimals: 0), style: text.titleMedium?.copyWith(color: Brand.burgundy, fontWeight: FontWeight.w700)),
                      ]),
                    ),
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
