import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../l10n/web_dict.dart';
import '../services/api.dart';
import '../services/hotel.dart';
import '../theme.dart';
import '../widgets/common.dart';

/// Restaurant table reservation: the same form and checks as the website.
/// Visitors can reserve without an account; signed-in guests get their details filled in.
class ReserveTableForm extends StatefulWidget {
  const ReserveTableForm({super.key});
  @override
  State<ReserveTableForm> createState() => _ReserveTableFormState();
}

class _ReserveTableFormState extends State<ReserveTableForm> with AutomaticKeepAliveClientMixin {
  final _form = GlobalKey<FormState>();
  final _name = TextEditingController();
  final _email = TextEditingController();
  final _phone = TextEditingController();
  final _notes = TextEditingController();
  DateTime _date = DateUtils.dateOnly(DateTime.now());
  String? _time;
  int _party = 2;
  bool _busy = false;
  Map<String, List<String>> _errors = {};

  @override
  bool get wantKeepAlive => true;

  @override
  void initState() {
    super.initState();
    _prefill();
    Api.session.addListener(_prefill);
  }

  @override
  void dispose() {
    Api.session.removeListener(_prefill);
    for (final c in [_name, _email, _phone, _notes]) {
      c.dispose();
    }
    super.dispose();
  }

  Future<void> _prefill() async {
    if (!Api.isLoggedIn) return;
    try {
      final me = await Api.me();
      final u = me['user'] ?? {};
      if (!mounted) return;
      setState(() {
        if (_name.text.isEmpty) _name.text = (u['name'] ?? '').toString();
        if (_email.text.isEmpty) _email.text = (u['email'] ?? '').toString();
        if (_phone.text.isEmpty) _phone.text = (u['phone'] ?? '').toString();
      });
    } catch (_) {}
  }

  String _fmt(DateTime d) => '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  /// Times from the restaurant's opening hours; today's past times are hidden.
  List<String> _slots() {
    final now = DateTime.now();
    final today = DateUtils.isSameDay(_date, now);
    return Hotel.instance.slots.where((s) {
      if (!today) return true;
      final p = s.split(':');
      return DateTime(now.year, now.month, now.day, int.parse(p[0]), int.parse(p[1])).isAfter(now);
    }).toList();
  }

  Future<void> _pickDate() async {
    final today = DateUtils.dateOnly(DateTime.now());
    final maxDays = (Hotel.instance.restaurant['max_days_ahead'] as num?)?.toInt() ?? 90;
    final picked = await showDatePicker(
      context: context, firstDate: today, lastDate: today.add(Duration(days: maxDays)), initialDate: _date);
    if (picked != null) {
      setState(() {
        _date = picked;
        if (_time != null && !_slots().contains(_time)) _time = null;
      });
    }
  }

  Future<void> _submit() async {
    setState(() => _errors = {});
    if (!_form.currentState!.validate()) return;
    if (_time == null) {
      setState(() => _errors = {'time': [tr(context, 'auth.required')]});
      return;
    }
    setState(() => _busy = true);
    try {
      final r = await Api.post('/reservations', {
        'name': _name.text.trim(),
        'email': _email.text.trim(),
        'phone': _phone.text.trim(),
        'date': _fmt(_date),
        'time': _time,
        'party_size': _party,
        'notes': _notes.text.trim(),
      });
      if (!mounted) return;
      await _confirmation(Map<String, dynamic>.from(r));
      setState(() { _time = null; _notes.clear(); });
    } on ApiException catch (e) {
      setState(() => _errors = e.errors.map((k, v) => MapEntry(k, List<String>.from(v))));
      if (e.errors.isEmpty && mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.firstError)));
      }
    } catch (_) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(tr(context, 'error.connection'))));
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  Future<void> _confirmation(Map<String, dynamic> r) => showDialog(
        context: context,
        builder: (ctx) => AlertDialog(
          icon: const Icon(Icons.check_circle, color: Brand.success, size: 48),
          title: Text(wt(ctx, 'reservation.thanks', {'name': r['name']})),
          content: Column(mainAxisSize: MainAxisSize.min, children: [
            Text(wt(ctx, 'reservation.received'), textAlign: TextAlign.center),
            const SizedBox(height: 16),
            Text(wt(ctx, 'reservation.code'), style: const TextStyle(color: Brand.muted)),
            SelectableText(ltr('${r['code']}'),
                style: Theme.of(ctx).textTheme.headlineSmall?.copyWith(color: Brand.burgundy, letterSpacing: 2)),
            const SizedBox(height: 10),
            Text('${ltr('${r['date']}')}  ·  ${ltr('${r['time']}')}  ·  ${tr(ctx, 'tables.party_n', {'n': r['party_size']})}'),
            const SizedBox(height: 12),
            Text(wt(ctx, 'reservation.next', {'phone': ltr('${r['phone']}')}), textAlign: TextAlign.center,
                style: const TextStyle(color: Brand.muted, fontSize: 13)),
          ]),
          actions: [FilledButton(onPressed: () => Navigator.pop(ctx), child: Text(tr(ctx, 'reserve.done')))],
        ),
      );

  String? _err(String field) => _errors[field]?.first;

  @override
  Widget build(BuildContext context) {
    super.build(context);
    final t = Theme.of(context).textTheme;
    return ListenableBuilder(
      listenable: Hotel.instance,
      builder: (context, _) {
        final hotel = Hotel.instance;
        final r = hotel.restaurant;
        final maxParty = (r['max_party'] as num?)?.toInt() ?? 12;
        final slots = _slots();
        return Form(
          key: _form,
          child: ListView(padding: const EdgeInsets.fromLTRB(16, 18, 16, 32), children: [
            SectionHeading(
              eyebrow: wt(context, 'restaurant.reserve.eyebrow'),
              title: wt(context, 'restaurant.reserve.title'),
              text: wt(context, 'restaurant.reserve.text'),
            ),
            const SizedBox(height: 12),
            Wrap(spacing: 8, runSpacing: 8, children: [
              StatusChip('${wt(context, 'restaurant.hours.daily')} ${ltr('${r['opens'] ?? ''} – ${r['closes'] ?? ''}')}'),
              StatusChip(wt(context, 'restaurant.hours.party_value', {'count': maxParty})),
            ]),
            const SizedBox(height: 18),
            TextFormField(
              controller: _name,
              textInputAction: TextInputAction.next,
              decoration: InputDecoration(labelText: wt(context, 'form.full_name'), prefixIcon: const Icon(Icons.person_outline), errorText: _err('name')),
              validator: (v) => (v ?? '').trim().length < 2 ? tr(context, 'auth.required') : null,
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _email,
              keyboardType: TextInputType.emailAddress,
              textInputAction: TextInputAction.next,
              decoration: InputDecoration(labelText: wt(context, 'form.email'), prefixIcon: const Icon(Icons.mail_outline), errorText: _err('email')),
              validator: (v) => RegExp(r'^[^@\s]+@[^@\s]+\.[^@\s]+$').hasMatch((v ?? '').trim()) ? null : tr(context, 'auth.email_invalid'),
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _phone,
              keyboardType: TextInputType.phone,
              textInputAction: TextInputAction.next,
              decoration: InputDecoration(labelText: wt(context, 'form.phone'), prefixIcon: const Icon(Icons.phone_outlined), errorText: _err('phone')),
              validator: (v) => RegExp(r'^[0-9+()\-\s]{6,30}$').hasMatch((v ?? '').trim()) ? null : tr(context, 'auth.required'),
            ),
            const SizedBox(height: 12),
            Card(
              margin: EdgeInsets.zero,
              child: ListTile(
                leading: const Icon(Icons.event, color: Brand.burgundy),
                title: Text(wt(context, 'form.date'), style: t.labelMedium?.copyWith(color: Brand.muted)),
                subtitle: Text(ltr(_fmt(_date)), style: t.titleMedium),
                trailing: const Icon(Icons.edit_calendar_outlined),
                onTap: _pickDate,
              ),
            ),
            if (_err('date') != null) Padding(padding: const EdgeInsets.only(top: 4), child: Text(_err('date')!, style: const TextStyle(color: Brand.danger, fontSize: 12))),
            const SizedBox(height: 16),
            Text(wt(context, 'form.time'), style: t.titleSmall),
            const SizedBox(height: 8),
            if (slots.isEmpty)
              Text(wt(context, 'msg.time_in_past'), style: const TextStyle(color: Brand.muted))
            else
              Wrap(spacing: 8, runSpacing: 8, children: [
                for (final s in slots)
                  ChoiceChip(label: Text(ltr(s)), selected: _time == s, onSelected: (_) => setState(() => _time = s)),
              ]),
            if (DateUtils.isSameDay(_date, DateTime.now()))
              Padding(padding: const EdgeInsets.only(top: 6), child: Text(tr(context, 'reserve.past_times'), style: const TextStyle(color: Brand.muted, fontSize: 12))),
            if (_err('time') != null) Padding(padding: const EdgeInsets.only(top: 4), child: Text(_err('time')!, style: const TextStyle(color: Brand.danger, fontSize: 12))),
            const SizedBox(height: 16),
            Card(
              margin: EdgeInsets.zero,
              child: Padding(
                padding: const EdgeInsets.symmetric(horizontal: 12),
                child: Row(children: [
                  const Icon(Icons.groups_outlined, color: Brand.burgundy),
                  const SizedBox(width: 16),
                  Expanded(child: Text(wt(context, 'form.party_size'))),
                  IconButton(onPressed: _party > 1 ? () => setState(() => _party--) : null, icon: const Icon(Icons.remove_circle_outline)),
                  Text('$_party', style: t.titleMedium),
                  IconButton(onPressed: _party < maxParty ? () => setState(() => _party++) : null, icon: const Icon(Icons.add_circle_outline)),
                ]),
              ),
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _notes,
              maxLines: 3,
              maxLength: 500,
              decoration: InputDecoration(labelText: wt(context, 'form.notes_optional'), hintText: wt(context, 'booking.table.notes_hint'), errorText: _err('notes')),
            ),
            const SizedBox(height: 8),
            FilledButton.icon(
              onPressed: _busy ? null : _submit,
              icon: _busy
                  ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                  : const Icon(Icons.event_available),
              label: Text(wt(context, 'booking.table.submit')),
            ),
            const SizedBox(height: 8),
            Text(wt(context, 'booking.table.text'), textAlign: TextAlign.center, style: const TextStyle(color: Brand.muted, fontSize: 12)),
          ]),
        );
      },
    );
  }
}
