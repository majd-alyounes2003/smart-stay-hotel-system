import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../l10n/web_dict.dart';
import '../services/api.dart';
import '../services/hotel.dart';
import '../theme.dart';
import '../widgets/common.dart';
import 'booking_detail_screen.dart';

/// Room card as on the website: photo, price, capacity, tonight's availability.
class RoomCard extends StatelessWidget {
  const RoomCard({super.key, required this.room, this.compact = false});
  final Map<String, dynamic> room;
  final bool compact;

  @override
  Widget build(BuildContext context) {
    final t = Theme.of(context).textTheme;
    final free = room['free_tonight'];
    void open() => Navigator.push(context, MaterialPageRoute(builder: (_) => RoomDetailScreen(room: room)));
    return Card(
      margin: EdgeInsets.zero,
      clipBehavior: Clip.antiAlias,
      child: InkWell(
        onTap: open,
        child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
          Stack(children: [
            BrandImage(room['image_url'], height: compact ? 140 : 180, width: double.infinity, icon: Icons.bed_outlined),
            PositionedDirectional(
              top: 10, end: 10,
              child: Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                decoration: BoxDecoration(color: Brand.cream, borderRadius: BorderRadius.circular(6)),
                child: Text(wt(context, 'rooms.from_price', {'price': money(room['price_per_night'], decimals: 0)}),
                    style: const TextStyle(color: Brand.deepBurgundy, fontWeight: FontWeight.w700, fontSize: 12)),
              ),
            ),
          ]),
          Padding(
            padding: const EdgeInsets.fromLTRB(14, 12, 14, 12),
            child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
              Text(trField(context, room, 'name'), style: t.titleLarge, maxLines: 1, overflow: TextOverflow.ellipsis),
              const SizedBox(height: 4),
              Text(trField(context, room, 'description'), maxLines: compact ? 2 : 3, overflow: TextOverflow.ellipsis,
                  style: t.bodySmall?.copyWith(color: Brand.muted, height: 1.5)),
              const SizedBox(height: 10),
              Wrap(spacing: 8, runSpacing: 6, children: [
                StatusChip(wt(context, 'rooms.capacity', {'count': room['capacity']})),
                if (free != null)
                  StatusChip(
                    (free as num) > 0 ? wt(context, 'rooms.free_tonight', {'count': free}) : wt(context, 'rooms.full_tonight'),
                    color: free > 0 ? Brand.success : Brand.danger,
                  ),
              ]),
            ]),
          ),
        ]),
      ),
    );
  }
}

class RoomDetailScreen extends StatefulWidget {
  const RoomDetailScreen({super.key, required this.room});
  final Map<String, dynamic> room;
  @override
  State<RoomDetailScreen> createState() => _RoomDetailScreenState();
}

class _RoomDetailScreenState extends State<RoomDetailScreen> {
  late Map<String, dynamic> _room = widget.room;

  @override
  void initState() {
    super.initState();
    // Fresh details (amenities, tonight's availability).
    Api.get('/room-types/${widget.room['id']}').then((r) {
      if (mounted) setState(() => _room = Map<String, dynamic>.from(r));
    }).catchError((_) {});
  }

  @override
  Widget build(BuildContext context) {
    final t = Theme.of(context).textTheme;
    final amenities = List<String>.from(_room['amenities'] ?? const []);
    final free = _room['free_tonight'];
    final hotel = Hotel.instance;
    return Scaffold(
      body: CustomScrollView(slivers: [
        SliverAppBar(
          pinned: true,
          expandedHeight: 280,
          actions: const [LanguageButton()],
          flexibleSpace: FlexibleSpaceBar(
            title: Text(trField(context, _room, 'name'), style: const TextStyle(color: Brand.cream)),
            background: Stack(fit: StackFit.expand, children: [
              BrandImage(_room['image_url'], icon: Icons.bed_outlined),
              const DecoratedBox(
                decoration: BoxDecoration(
                  gradient: LinearGradient(begin: Alignment.topCenter, end: Alignment.bottomCenter, colors: [Color(0x0042121D), Color(0xDD42121D)]),
                ),
              ),
            ]),
          ),
        ),
        SliverPadding(
          padding: const EdgeInsets.fromLTRB(20, 20, 20, 110),
          sliver: SliverList.list(children: [
            Row(children: [
              Text(money(_room['price_per_night'], decimals: 0), style: t.headlineMedium?.copyWith(color: Brand.burgundy)),
              const SizedBox(width: 6),
              Text(wt(context, 'rooms.per_night'), style: const TextStyle(color: Brand.muted)),
              const Spacer(),
              if (free != null)
                StatusChip(
                  (free as num) > 0 ? wt(context, 'rooms.free_tonight', {'count': free}) : wt(context, 'rooms.full_tonight'),
                  color: free > 0 ? Brand.success : Brand.danger,
                ),
            ]),
            const SizedBox(height: 6),
            StatusChip(wt(context, 'rooms.capacity', {'count': _room['capacity']})),
            const SizedBox(height: 22),
            SectionHeading(eyebrow: wt(context, 'rooms.detail.eyebrow'), title: wt(context, 'rooms.detail.about')),
            Para(trField(context, _room, 'description')),
            Para(wt(context, 'rooms.detail.intro')),
            if (amenities.isNotEmpty) ...[
              const SizedBox(height: 24),
              Text(wt(context, 'rooms.detail.amenities'), style: t.titleLarge),
              const SizedBox(height: 10),
              GridView.count(
                crossAxisCount: 2,
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                childAspectRatio: 4.2,
                mainAxisSpacing: 6,
                crossAxisSpacing: 8,
                children: [
                  for (final a in amenities)
                    Row(children: [
                      Icon(amenityIcon(a), size: 20, color: Brand.burgundy),
                      const SizedBox(width: 8),
                      Expanded(child: Text(wt(context, 'amenity.$a'), maxLines: 2, overflow: TextOverflow.ellipsis)),
                    ]),
                ],
              ),
            ],
            const SizedBox(height: 24),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                  Text(wt(context, 'rooms.detail.policies'), style: t.titleLarge),
                  const SizedBox(height: 8),
                  _policy(Icons.login, wt(context, 'services.times.check_in'), hotel.checkIn),
                  _policy(Icons.logout, wt(context, 'services.times.check_out'), hotel.checkOut),
                  _policy(Icons.event_busy_outlined, wt(context, 'rooms.detail.cancellation'), wt(context, 'rooms.detail.cancellation_text')),
                ]),
              ),
            ),
          ]),
        ),
      ]),
      bottomNavigationBar: SafeArea(
        child: Padding(
          padding: const EdgeInsets.fromLTRB(20, 8, 20, 12),
          child: FilledButton.icon(
            onPressed: () => showBookingSheet(context, _room),
            icon: const Icon(Icons.event_available),
            label: Text(wt(context, 'booking.room.title')),
          ),
        ),
      ),
    );
  }

  Widget _policy(IconData icon, String label, String value) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 6),
        child: Row(children: [
          Icon(icon, size: 20, color: Brand.burgundy),
          const SizedBox(width: 10),
          Expanded(child: Text(label)),
          Text(ltr(value), style: const TextStyle(fontWeight: FontWeight.w600)),
        ]),
      );
}

String _fmt(DateTime d) => '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

/// Dates and guests → live availability → confirm (sign in first if needed).
Future<void> showBookingSheet(BuildContext context, Map<String, dynamic> room) async {
  final today = DateUtils.dateOnly(DateTime.now());
  var range = DateTimeRange(start: today, end: today.add(const Duration(days: 2)));
  final capacity = (room['capacity'] as num?)?.toInt() ?? 10;
  var guests = capacity >= 2 ? 2 : 1;
  int? freeRooms;
  num? total;
  bool busy = false;
  String? error;

  await showModalBottomSheet(
    context: context,
    isScrollControlled: true,
    showDragHandle: true,
    backgroundColor: Brand.cream,
    builder: (sheet) => StatefulBuilder(builder: (sheet, setSheet) {
      Future<void> check() async {
        setSheet(() { busy = true; error = null; });
        try {
          final res = await Api.get('/rooms/available', {
            'check_in': _fmt(range.start), 'check_out': _fmt(range.end), 'guests': '$guests',
          }) as List;
          final match = res.cast<Map>().where((r) => r['id'] == room['id']).toList();
          setSheet(() {
            freeRooms = match.isEmpty ? 0 : (match.first['free_rooms'] as num).toInt();
            total = match.isEmpty ? null : match.first['total_price'] as num;
            if (freeRooms == 0) error = wt(sheet, 'msg.no_rooms_for_dates');
          });
        } on ApiException catch (e) {
          setSheet(() => error = e.firstError);
        } catch (_) {
          setSheet(() => error = tr(sheet, 'error.connection'));
        } finally {
          setSheet(() => busy = false);
        }
      }

      Future<void> confirm() async {
        if (!await ensureSignedIn(sheet)) return;
        setSheet(() { busy = true; error = null; });
        try {
          final booking = await Api.post('/bookings', {
            'room_type_id': room['id'], 'check_in': _fmt(range.start), 'check_out': _fmt(range.end), 'guests': guests,
          });
          if (!sheet.mounted) return;
          Navigator.pop(sheet);
          ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(wt(context, 'msg.booking_created', {'code': booking['code']}))));
          Navigator.push(context, MaterialPageRoute(builder: (_) => BookingDetailScreen(bookingId: booking['id'])));
        } on ApiException catch (e) {
          setSheet(() { error = e.firstError; busy = false; });
        } catch (_) {
          setSheet(() { error = tr(sheet, 'error.connection'); busy = false; });
        }
      }

      final t = Theme.of(sheet).textTheme;
      final nights = range.duration.inDays;
      return Padding(
        padding: EdgeInsets.fromLTRB(20, 0, 20, MediaQuery.of(sheet).viewInsets.bottom + 20),
        child: Column(mainAxisSize: MainAxisSize.min, crossAxisAlignment: CrossAxisAlignment.stretch, children: [
          Text(wt(sheet, 'booking.room.title'), style: t.headlineSmall),
          Text(trField(sheet, room, 'name'), style: const TextStyle(color: Brand.muted)),
          const SizedBox(height: 14),
          Card(
            child: ListTile(
              leading: const Icon(Icons.date_range, color: Brand.burgundy),
              title: Text('${ltr(_fmt(range.start))}  ${dateArrow(sheet)}  ${ltr(_fmt(range.end))}'),
              subtitle: Text(wt(sheet, 'common.nights', {'count': nights})),
              trailing: const Icon(Icons.edit_calendar_outlined),
              onTap: () async {
                final picked = await showDateRangePicker(
                  context: sheet, firstDate: today, lastDate: today.add(const Duration(days: 365)), initialDateRange: range);
                if (picked != null && picked.duration.inDays >= 1) setSheet(() { range = picked; freeRooms = null; total = null; });
              },
            ),
          ),
          Card(
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 12),
              child: Row(children: [
                const Icon(Icons.people_outline, color: Brand.burgundy),
                const SizedBox(width: 16),
                Expanded(child: Text(wt(sheet, 'form.guests'))),
                IconButton(onPressed: guests > 1 ? () => setSheet(() { guests--; freeRooms = null; }) : null, icon: const Icon(Icons.remove_circle_outline)),
                Text('$guests', style: t.titleMedium),
                IconButton(onPressed: guests < capacity ? () => setSheet(() { guests++; freeRooms = null; }) : null, icon: const Icon(Icons.add_circle_outline)),
              ]),
            ),
          ),
          Padding(
            padding: const EdgeInsets.symmetric(vertical: 6),
            child: Text(wt(sheet, 'form.max_guests', {'count': capacity}), style: const TextStyle(color: Brand.muted, fontSize: 12)),
          ),
          if (freeRooms != null && freeRooms! > 0)
            Container(
              margin: const EdgeInsets.only(bottom: 10),
              padding: const EdgeInsets.all(14),
              decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(12), border: Border.all(color: Brand.success.withValues(alpha: .4))),
              child: Row(children: [
                const Icon(Icons.check_circle, color: Brand.success),
                const SizedBox(width: 10),
                Expanded(child: Text(tr(sheet, 'rooms.free_for_dates', {'n': freeRooms}))),
                if (total != null) Text(money(total, decimals: 0), style: t.titleLarge?.copyWith(color: Brand.burgundy)),
              ]),
            ),
          if (error != null) Padding(padding: const EdgeInsets.only(bottom: 10), child: Text(error!, style: const TextStyle(color: Brand.danger))),
          Text(wt(sheet, 'booking.room.reassure'), style: const TextStyle(color: Brand.muted, fontSize: 12)),
          const SizedBox(height: 12),
          if (freeRooms == null || freeRooms == 0)
            FilledButton.icon(
              onPressed: busy ? null : check,
              icon: busy ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white)) : const Icon(Icons.search),
              label: Text(tr(sheet, 'rooms.check_dates')),
            )
          else
            FilledButton.icon(
              onPressed: busy ? null : confirm,
              icon: const Icon(Icons.check),
              label: Text(Api.isLoggedIn ? wt(sheet, 'booking.room.confirm') : tr(sheet, 'rooms.signin_to_book')),
            ),
        ]),
      );
    }),
  );
}
