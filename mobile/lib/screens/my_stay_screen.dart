import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../l10n/web_dict.dart';
import '../services/api.dart';
import '../theme.dart';
import '../widgets/common.dart';
import 'bookings_screen.dart';
import 'orders_screen.dart';

/// "My stay": the guest's bookings, food orders and table reservations.
class MyStayScreen extends StatelessWidget {
  const MyStayScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return ValueListenableBuilder<bool>(
      valueListenable: Api.session,
      builder: (context, signedIn, _) => DefaultTabController(
        length: 3,
        child: Scaffold(
          appBar: AppBar(
            title: Text(tr(context, 'nav.stay')),
            actions: const [LanguageButton()],
            bottom: signedIn
                ? TabBar(tabs: [
                    Tab(text: wt(context, 'nav.my_bookings')),
                    Tab(text: wt(context, 'nav.my_orders')),
                    Tab(text: wt(context, 'nav.reserve_table')),
                  ])
                : null,
          ),
          body: !signedIn
              ? const SignInPrompt()
              // A new key per sign-in so the lists load for the new guest.
              : TabBarView(key: ValueKey(Api.token), children: const [
                  BookingsScreen(embedded: true),
                  OrdersScreen(embedded: true),
                  _TableReservations(),
                ]),
        ),
      ),
    );
  }
}

class _TableReservations extends StatefulWidget {
  const _TableReservations();
  @override
  State<_TableReservations> createState() => _TableReservationsState();
}

class _TableReservationsState extends State<_TableReservations> {
  late Future<dynamic> _future = Api.get('/reservations');

  Future<void> _refresh() async {
    setState(() => _future = Api.get('/reservations'));
    await _future;
  }

  @override
  Widget build(BuildContext context) {
    final t = Theme.of(context).textTheme;
    return RefreshIndicator(
      onRefresh: _refresh,
      child: FutureBuilder(
        future: _future,
        builder: (context, snap) {
          if (snap.connectionState != ConnectionState.done) return const Center(child: CircularProgressIndicator());
          if (snap.hasError) return ListView(children: [ErrorRetry(onRetry: _refresh)]);
          final list = snap.data as List;
          if (list.isEmpty) {
            return ListView(children: [EmptyState(icon: Icons.table_restaurant_outlined, text: tr(context, 'tables.none'))]);
          }
          return ListView.builder(
            padding: const EdgeInsets.all(12),
            itemCount: list.length,
            itemBuilder: (_, i) {
              final r = list[i];
              final status = '${r['status']}';
              final time = '${r['time']}'.length >= 5 ? '${r['time']}'.substring(0, 5) : '${r['time']}';
              return Card(
                child: Padding(
                  padding: const EdgeInsets.all(14),
                  child: Row(children: [
                    CircleAvatar(
                      radius: 24,
                      backgroundColor: statusColor(status).withValues(alpha: .12),
                      child: Icon(Icons.table_restaurant, color: statusColor(status)),
                    ),
                    const SizedBox(width: 14),
                    Expanded(
                      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                        Text('${ltr('${r['date']}')}  ·  ${ltr(time)}', style: t.titleMedium?.copyWith(fontWeight: FontWeight.w600)),
                        Text(tr(context, 'tables.party_n', {'n': r['party_size']}), style: t.bodySmall?.copyWith(color: Brand.muted)),
                        const SizedBox(height: 6),
                        Row(children: [
                          StatusChip(wt(context, 'reservation_status.$status'), color: statusColor(status)),
                          const SizedBox(width: 8),
                          Text(ltr('${r['code']}'), style: t.labelSmall?.copyWith(letterSpacing: 1)),
                        ]),
                      ]),
                    ),
                  ]),
                ),
              );
            },
          );
        },
      ),
    );
  }
}
