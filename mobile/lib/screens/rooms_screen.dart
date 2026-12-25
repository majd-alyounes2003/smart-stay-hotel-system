import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../services/api.dart';
import '../theme.dart';
import '../l10n/web_dict.dart';
import '../services/hotel.dart';
import '../widgets/common.dart';
import 'booking_detail_screen.dart';
import 'room_detail_screen.dart';

/// Rooms tab: every room category (as on the website), plus a date search
/// that shows what is free and books it.
class RoomsScreen extends StatefulWidget {
  const RoomsScreen({super.key});
  @override
  State<RoomsScreen> createState() => _RoomsScreenState();
}

class _RoomsScreenState extends State<RoomsScreen> {
  List<dynamic> _types = [];
  bool _typesFailed = false;

  @override
  void initState() {
    super.initState();
    _loadTypes();
  }

  Future<void> _loadTypes() async {
    try {
      final res = await Api.get('/room-types') as List;
      if (mounted) {
        setState(() {
          _types = res;
          _typesFailed = false;
        });
      }
    } catch (_) {
      if (mounted) setState(() => _typesFailed = true);
    }
  }

  DateTimeRange _range = DateTimeRange(
    start: DateUtils.dateOnly(DateTime.now()),
    end: DateUtils.dateOnly(DateTime.now()).add(const Duration(days: 2)),
  );
  int _guests = 2;
  List<dynamic> _results = [];
  bool _loading = false;
  bool _searched = false;

  String _fmt(DateTime d) =>
      '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';
  int get _nights => _range.duration.inDays;

  Future<void> _pickDates() async {
    final today = DateUtils.dateOnly(DateTime.now());
    final picked = await showDateRangePicker(
      context: context,
      firstDate: today,
      lastDate: today.add(const Duration(days: 365)),
      initialDateRange: _range,
    );
    if (picked != null && picked.duration.inDays >= 1) {
      setState(() => _range = picked);
    }
  }

  Future<void> _search() async {
    setState(() => _loading = true);
    try {
      final res = await Api.get('/rooms/available', {
        'check_in': _fmt(_range.start),
        'check_out': _fmt(_range.end),
        'guests': '$_guests',
      });
      setState(() {
        _results = res;
        _searched = true;
      });
    } on ApiException catch (e) {
      _snack(e.firstError);
    } catch (_) {
      if (mounted) _snack(tr(context, 'error.connection'));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _book(Map<String, dynamic> type) async {
    if (!await ensureSignedIn(context) || !mounted) return;
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text(tr(ctx, 'rooms.confirm_title')),
        content: Text([
          trField(ctx, type, 'name'),
          '${ltr(_fmt(_range.start))} ${dateArrow(ctx)} ${ltr(_fmt(_range.end))}',
          tr(ctx, 'common.guests_n', {'n': _guests}),
          '${tr(ctx, 'rooms.total_for', {
                'n': _nights
              })}: ${money(type['total_price'])}',
        ].join('\n')),
        actions: [
          TextButton(
              onPressed: () => Navigator.pop(ctx, false),
              child: Text(tr(ctx, 'common.cancel'))),
          FilledButton(
              onPressed: () => Navigator.pop(ctx, true),
              child: Text(tr(ctx, 'rooms.confirm_book'))),
        ],
      ),
    );
    if (ok != true || !mounted) return;

    try {
      final booking = await Api.post('/bookings', {
        'room_type_id': type['id'],
        'check_in': _fmt(_range.start),
        'check_out': _fmt(_range.end),
        'guests': _guests,
      });
      if (!mounted) return;
      _snack(tr(context, 'rooms.booked', {'code': ltr(booking['code'])}));
      Navigator.push(
          context,
          MaterialPageRoute(
              builder: (_) => BookingDetailScreen(bookingId: booking['id'])));
      _search();
    } on ApiException catch (e) {
      _snack(e.firstError);
    } catch (_) {
      if (mounted) _snack(tr(context, 'error.connection'));
    }
  }

  void _snack(String msg) {
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(msg)));
    }
  }

  @override
  Widget build(BuildContext context) {
    final text = Theme.of(context).textTheme;
    return Scaffold(
      appBar: AppBar(
          title: Text(wt(context, 'rooms.title')),
          actions: const [LanguageButton()]),
      body: RefreshIndicator(
        onRefresh: () async {
          await _loadTypes();
          if (_searched) await _search();
        },
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            SectionHeading(
                eyebrow: wt(context, 'rooms.eyebrow'),
                title: wt(context, 'booking.room.title'),
                text: wt(context, 'booking.room.text')),
            const SizedBox(height: 12),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(12),
                child: Column(children: [
                  ListTile(
                    contentPadding: EdgeInsets.zero,
                    leading:
                        const Icon(Icons.date_range, color: Brand.burgundy),
                    title: Text(tr(context, 'rooms.dates'),
                        style: text.labelMedium?.copyWith(color: Brand.muted)),
                    subtitle: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                              '${ltr(_fmt(_range.start))}  ${dateArrow(context)}  ${ltr(_fmt(_range.end))}',
                              style: text.bodyLarge),
                          Text(tr(context, 'common.nights_n', {'n': _nights}),
                              style: text.bodySmall
                                  ?.copyWith(color: Brand.burgundy)),
                        ]),
                    trailing: const Icon(Icons.edit_calendar_outlined),
                    onTap: _pickDates,
                  ),
                  const Divider(),
                  Row(children: [
                    const Icon(Icons.people_outline, color: Brand.burgundy),
                    const SizedBox(width: 16),
                    Expanded(child: Text(tr(context, 'rooms.guests'))),
                    IconButton(
                        onPressed: _guests > 1
                            ? () => setState(() => _guests--)
                            : null,
                        icon: const Icon(Icons.remove_circle_outline)),
                    Text('$_guests', style: text.titleMedium),
                    IconButton(
                        onPressed: _guests < 10
                            ? () => setState(() => _guests++)
                            : null,
                        icon: const Icon(Icons.add_circle_outline)),
                  ]),
                  const SizedBox(height: 8),
                  SizedBox(
                    width: double.infinity,
                    child: FilledButton.icon(
                      onPressed: _loading ? null : _search,
                      icon: const Icon(Icons.search),
                      label: Text(tr(context, 'rooms.search')),
                    ),
                  ),
                ]),
              ),
            ),
            if (_loading)
              const Padding(
                  padding: EdgeInsets.all(24),
                  child: Center(child: CircularProgressIndicator())),
            if (_searched && !_loading)
              Align(
                alignment: AlignmentDirectional.centerEnd,
                child: TextButton.icon(
                  onPressed: () => setState(() {
                    _searched = false;
                    _results = [];
                  }),
                  icon: const Icon(Icons.close, size: 18),
                  label: Text(wt(context, 'rooms.list.title')),
                ),
              ),
            if (_searched && _results.isEmpty && !_loading)
              Padding(
                  padding: const EdgeInsets.all(24),
                  child: Center(
                      child: Text(tr(context, 'rooms.none'),
                          textAlign: TextAlign.center))),
            ..._results.map((t) => Card(
                clipBehavior: Clip.antiAlias,
                margin: const EdgeInsets.only(top: 14),
                child: InkWell(
                  onTap: () => Navigator.push(
                      context,
                      MaterialPageRoute(
                          builder: (_) => RoomDetailScreen(
                              room: Map<String, dynamic>.from(t)))),
                  child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Stack(children: [
                          BrandImage(t['image_url'],
                              height: 170,
                              width: double.infinity,
                              icon: Icons.bed_outlined),
                          PositionedDirectional(
                            top: 12,
                            end: 12,
                            child: Container(
                              padding: const EdgeInsets.symmetric(
                                  horizontal: 10, vertical: 5),
                              decoration: BoxDecoration(
                                  color: Brand.cream,
                                  borderRadius: BorderRadius.circular(6)),
                              child: Text(
                                  '${money(t['price_per_night'], decimals: 0)} / ${tr(context, 'common.per_night')}',
                                  style: text.labelMedium?.copyWith(
                                      color: Brand.deepBurgundy,
                                      fontWeight: FontWeight.w700)),
                            ),
                          ),
                        ]),
                        Padding(
                          padding: const EdgeInsets.all(16),
                          child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(trField(context, t, 'name'),
                                    style: text.titleLarge),
                                const SizedBox(height: 4),
                                Text(trField(context, t, 'description'),
                                    style: text.bodyMedium
                                        ?.copyWith(color: Brand.muted)),
                                const SizedBox(height: 10),
                                Wrap(spacing: 8, runSpacing: 6, children: [
                                  StatusChip(
                                      tr(context, 'rooms.free_n',
                                          {'n': t['free_rooms']}),
                                      color: Brand.success),
                                  StatusChip(tr(context, 'rooms.capacity_n',
                                      {'n': t['capacity']})),
                                ]),
                                const SizedBox(height: 12),
                                Row(children: [
                                  Expanded(
                                    child: Column(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        children: [
                                          Text(
                                              tr(context, 'rooms.total_for',
                                                  {'n': _nights}),
                                              style: text.labelMedium?.copyWith(
                                                  color: Brand.muted)),
                                          Text(
                                              money(t['total_price'],
                                                  decimals: 0),
                                              style: text.headlineSmall
                                                  ?.copyWith(
                                                      color: Brand.burgundy)),
                                        ]),
                                  ),
                                  FilledButton(
                                      onPressed: () =>
                                          _book(Map<String, dynamic>.from(t)),
                                      child: Text(tr(context, 'rooms.book'))),
                                ]),
                              ]),
                        ),
                      ]),
                ))),
            // Without a search: all room categories with tonight's availability.
            if (!_searched) ...[
              const SizedBox(height: 26),
              SectionHeading(
                  eyebrow: wt(context, 'rooms.list.eyebrow'),
                  title: wt(context, 'rooms.list.title'),
                  text: wt(context, 'rooms.list.text')),
              const SizedBox(height: 14),
              if (_typesFailed) ErrorRetry(onRetry: _loadTypes),
              for (final t in _types)
                Padding(
                    padding: const EdgeInsets.only(bottom: 14),
                    child: RoomCard(room: Map<String, dynamic>.from(t))),
              if (_types.isNotEmpty)
                Text(
                    wt(context, 'rooms.compare.note', {
                      'in': Hotel.instance.checkIn,
                      'out': Hotel.instance.checkOut
                    }),
                    style: text.bodySmall?.copyWith(color: Brand.muted)),
            ],
          ],
        ),
      ),
    );
  }
}
