import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../services/api.dart';
import '../theme.dart';
import '../l10n/web_dict.dart';
import '../widgets/common.dart';
import 'reserve_table_screen.dart';

/// Restaurant tab: the menu (with ordering) and table reservation, as on the website.
class MenuScreen extends StatelessWidget {
  const MenuScreen({super.key});

  @override
  Widget build(BuildContext context) => DefaultTabController(
        length: 2,
        child: Scaffold(
          appBar: AppBar(
            title: Text(wt(context, 'restaurant.title')),
            actions: const [LanguageButton()],
            bottom: TabBar(tabs: [
              Tab(icon: const Icon(Icons.restaurant_menu), text: wt(context, 'restaurant.menu.title')),
              Tab(icon: const Icon(Icons.table_restaurant_outlined), text: wt(context, 'nav.reserve_table')),
            ]),
          ),
          body: const TabBarView(children: [MenuList(), ReserveTableForm()]),
        ),
      );
}

/// Restaurant menu, basket and sending the order to the kitchen.
class MenuList extends StatefulWidget {
  const MenuList({super.key});
  @override
  State<MenuList> createState() => _MenuListState();
}

class _MenuListState extends State<MenuList> with AutomaticKeepAliveClientMixin, ReloadOnLanguageChange {
  List<dynamic> _categories = [];
  final Map<int, int> _cart = {}; // menu_item_id → quantity
  final Map<int, Map<String, dynamic>> _items = {}; // quick access to dish details
  bool _loading = true;
  String? _error;
  int? _category; // null = all categories

  @override
  bool get wantKeepAlive => true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  // Allergen names come from the server in the current language.
  @override
  void onLanguageChanged() => _load();

  Future<void> _load() async {
    try {
      final res = await Api.get('/menu') as List;
      for (final c in res) {
        for (final i in c['items']) {
          _items[i['id']] = Map<String, dynamic>.from(i);
        }
      }
      if (mounted) setState(() { _categories = res; _loading = false; _error = null; });
    } on ApiException catch (e) {
      if (mounted) setState(() { _error = e.firstError; _loading = false; });
    } catch (_) {
      if (mounted) setState(() { _error = tr(context, 'error.connection'); _loading = false; });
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

  /// Basket sheet: order type and charging to the room.
  Future<void> _openCart() async {
    // Ordering needs an account; browsing the menu does not.
    if (!await ensureSignedIn(context) || !mounted) return;
    // Room service is only for guests staying with us right now.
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
      showDragHandle: true,
      backgroundColor: Brand.cream,
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheet) => Padding(
          padding: EdgeInsets.only(left: 16, right: 16, bottom: MediaQuery.of(ctx).viewInsets.bottom + 16),
          child: SingleChildScrollView(
            child: Column(mainAxisSize: MainAxisSize.min, crossAxisAlignment: CrossAxisAlignment.stretch, children: [
              Text(tr(ctx, 'menu.cart'), style: Theme.of(ctx).textTheme.headlineSmall),
              ..._cart.entries.map((e) => ListTile(
                    dense: true,
                    contentPadding: EdgeInsets.zero,
                    title: Text('${e.value} × ${trField(ctx, _items[e.key], 'name')}'),
                    trailing: Text(money(toD(_items[e.key]!['price']) * e.value)),
                  )),
              const Divider(),
              SegmentedButton<String>(
                segments: [
                  ButtonSegment(value: 'table', label: Text(tr(ctx, 'menu.type_table')), icon: const Icon(Icons.table_restaurant)),
                  ButtonSegment(value: 'room_service', label: Text(tr(ctx, 'menu.type_room')), icon: const Icon(Icons.room_service), enabled: active != null),
                ],
                selected: {type},
                onSelectionChanged: (s) => setSheet(() => type = s.first),
              ),
              if (active == null)
                Padding(
                  padding: const EdgeInsets.only(top: 6),
                  child: Text(tr(ctx, 'menu.room_service_hint'), style: const TextStyle(color: Brand.muted, fontSize: 12)),
                ),
              const SizedBox(height: 12),
              if (type == 'table') ...[
                TextField(controller: tableCtrl, decoration: InputDecoration(labelText: tr(ctx, 'menu.table_number'))),
                const SizedBox(height: 12),
              ],
              TextField(controller: notesCtrl, decoration: InputDecoration(labelText: tr(ctx, 'menu.notes'))),
              if (active != null)
                SwitchListTile(
                  contentPadding: EdgeInsets.zero,
                  value: chargeToRoom,
                  onChanged: (v) => setSheet(() => chargeToRoom = v),
                  title: Text(tr(ctx, 'menu.charge_room', {'number': active['room']['number']})),
                ),
              const SizedBox(height: 8),
              FilledButton(
                onPressed: () async {
                  Navigator.pop(ctx);
                  await _submit(type: type, table: tableCtrl.text, notes: notesCtrl.text, chargeToRoom: chargeToRoom);
                },
                child: Text(tr(ctx, 'menu.send', {'total': money(_total)})),
              ),
            ]),
          ),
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
      if (mounted) _snack(tr(context, 'menu.sent'));
    } on ApiException catch (e) {
      // Allergy warning: ask the guest to confirm before sending.
      if (e.errors.containsKey('allergy') && mounted) {
        final ok = await showDialog<bool>(
          context: context,
          builder: (ctx) => AlertDialog(
            icon: const Icon(Icons.warning_amber_rounded, color: Brand.burgundy, size: 40),
            title: Text(tr(ctx, 'menu.allergy_title')),
            content: Text(e.firstError),
            actions: [
              TextButton(onPressed: () => Navigator.pop(ctx, false), child: Text(tr(ctx, 'common.back'))),
              FilledButton(onPressed: () => Navigator.pop(ctx, true), child: Text(tr(ctx, 'menu.allergy_continue'))),
            ],
          ),
        );
        if (ok == true) {
          await _submit(type: type, table: table, notes: notes, chargeToRoom: chargeToRoom, confirmAllergy: true);
        }
      } else {
        _snack(e.firstError);
      }
    } catch (_) {
      if (mounted) _snack(tr(context, 'error.connection'));
    }
  }

  void _snack(String msg) {
    if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(msg)));
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    final text = Theme.of(context).textTheme;
    final shown = _category == null ? _categories : _categories.where((c) => c['id'] == _category).toList();
    final featured = [for (final c in _categories) for (final i in c['items']) if (i['is_featured'] == true) Map<String, dynamic>.from(i)];
    return Scaffold(
      floatingActionButton: _count == 0
          ? null
          : FloatingActionButton.extended(
              onPressed: _openCart,
              icon: Badge(label: Text('$_count'), backgroundColor: Brand.beige, textColor: Brand.deepBurgundy,
                  child: const Icon(Icons.shopping_bag_outlined)),
              label: Text(money(_total)),
            ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? ErrorRetry(message: _error, onRetry: () { setState(() => _loading = true); _load(); })
              : _categories.isEmpty
                  ? Center(child: Text(wt(context, 'restaurant.menu.empty')))
                  : RefreshIndicator(
                      onRefresh: _load,
                      child: ListView(
                        padding: const EdgeInsets.only(bottom: 96),
                        children: [
                          Padding(
                            padding: const EdgeInsets.fromLTRB(16, 18, 16, 4),
                            child: SectionHeading(
                              eyebrow: wt(context, 'restaurant.menu.eyebrow'),
                              title: tr(context, 'menu.order_title'),
                              text: '${wt(context, 'restaurant.menu.text')} ${tr(context, 'menu.order_hint')}',
                            ),
                          ),
                          // Category filter, like the website's menu tabs.
                          SizedBox(
                            height: 52,
                            child: ListView(
                              scrollDirection: Axis.horizontal,
                              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                              children: [
                                _chip(wt(context, 'gallery.cat.all'), _category == null, () => setState(() => _category = null)),
                                for (final c in _categories)
                                  _chip(trField(context, c, 'name'), _category == c['id'], () => setState(() => _category = c['id'])),
                              ],
                            ),
                          ),
                          if (_category == null && featured.isNotEmpty) ...[
                            Padding(
                              padding: const EdgeInsets.fromLTRB(16, 12, 16, 6),
                              child: Eyebrow(wt(context, 'restaurant.featured.title')),
                            ),
                            for (final item in featured) _dish(context, item),
                          ],
                          for (final cat in shown) ...[
                            Padding(
                              padding: const EdgeInsets.fromLTRB(16, 20, 16, 6),
                              child: Row(children: [
                                Container(width: 22, height: 1, color: Brand.burgundy),
                                const SizedBox(width: 10),
                                Text(trField(context, cat, 'name'), style: text.titleLarge),
                              ]),
                            ),
                            for (final item in cat['items']) _dish(context, item),
                          ],
                          Padding(
                            padding: const EdgeInsets.all(16),
                            child: Text(wt(context, 'restaurant.menu.note'), style: text.bodySmall?.copyWith(color: Brand.muted)),
                          ),
                        ],
                      ),
                    ),
    );
  }

  Widget _chip(String label, bool selected, VoidCallback onTap) => Padding(
        padding: const EdgeInsetsDirectional.only(end: 8),
        child: ChoiceChip(label: Text(label), selected: selected, onSelected: (_) => onTap()),
      );

  Widget _dish(BuildContext context, Map<String, dynamic> item) {
    final text = Theme.of(context).textTheme;
    final qty = _cart[item['id']] ?? 0;
    final allergens = (item['localized_allergens'] ?? '').toString();
    return Card(
      margin: const EdgeInsets.symmetric(horizontal: 12, vertical: 5),
      child: Padding(
        padding: const EdgeInsets.all(10),
        child: Row(crossAxisAlignment: CrossAxisAlignment.start, children: [
          ClipRRect(
            borderRadius: BorderRadius.circular(10),
            child: BrandImage(item['image_url'], width: 64, height: 64, icon: Icons.restaurant),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
              Text(trField(context, item, 'name'), style: text.titleMedium?.copyWith(fontWeight: FontWeight.w600)),
              if (trField(context, item, 'description').isNotEmpty)
                Text(trField(context, item, 'description'), maxLines: 2, overflow: TextOverflow.ellipsis,
                    style: text.bodySmall?.copyWith(color: Brand.muted)),
              const SizedBox(height: 4),
              Text(money(item['price']), style: text.titleSmall?.copyWith(color: Brand.burgundy, fontWeight: FontWeight.w700)),
              if (allergens.isNotEmpty)
                Text('⚠ ${tr(context, 'menu.contains', {'list': allergens})}', style: text.labelSmall?.copyWith(color: Brand.muted)),
            ]),
          ),
          Column(mainAxisSize: MainAxisSize.min, children: [
            IconButton(onPressed: () => _add(item['id']), icon: const Icon(Icons.add_circle, color: Brand.burgundy)),
            if (qty > 0) ...[
              Text('$qty', style: text.titleMedium),
              IconButton(onPressed: () => _remove(item['id']), icon: const Icon(Icons.remove_circle_outline)),
            ],
          ]),
        ]),
      ),
    );
  }
}
