import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../l10n/web_dict.dart';
import '../services/api.dart';
import '../services/hotel.dart';
import '../theme.dart';
import '../widgets/common.dart';

/// Contact details (tap to call, write or open the map) and the contact form.
class ContactScreen extends StatefulWidget {
  const ContactScreen({super.key});
  @override
  State<ContactScreen> createState() => _ContactScreenState();
}

class _ContactScreenState extends State<ContactScreen> {
  final _form = GlobalKey<FormState>();
  final _name = TextEditingController();
  final _email = TextEditingController();
  final _phone = TextEditingController();
  final _subject = TextEditingController();
  final _message = TextEditingController();
  bool _busy = false;
  Map<String, List<String>> _errors = {};

  @override
  void initState() {
    super.initState();
    if (Api.isLoggedIn) {
      Api.me().then((me) {
        final u = me['user'] ?? {};
        if (!mounted) return;
        _name.text = (u['name'] ?? '').toString();
        _email.text = (u['email'] ?? '').toString();
        _phone.text = (u['phone'] ?? '').toString();
      }).catchError((_) {});
    }
  }

  @override
  void dispose() {
    for (final c in [_name, _email, _phone, _subject, _message]) {
      c.dispose();
    }
    super.dispose();
  }

  Future<void> _send() async {
    setState(() => _errors = {});
    if (!_form.currentState!.validate()) return;
    setState(() => _busy = true);
    final messenger = ScaffoldMessenger.of(context);
    try {
      final res = await Api.post('/contact', {
        'name': _name.text.trim(),
        'email': _email.text.trim(),
        'phone': _phone.text.trim(),
        'subject': _subject.text.trim(),
        'message': _message.text.trim(),
      });
      _subject.clear();
      _message.clear();
      if (!mounted) return;
      await showDialog(
        context: context,
        builder: (ctx) => AlertDialog(
          icon: const Icon(Icons.mark_email_read_outlined, color: Brand.success, size: 46),
          content: Text('${res['message']}', textAlign: TextAlign.center),
          actions: [FilledButton(onPressed: () => Navigator.pop(ctx), child: Text(tr(ctx, 'reserve.done')))],
        ),
      );
    } on ApiException catch (e) {
      setState(() => _errors = e.errors.map((k, v) => MapEntry(k, List<String>.from(v))));
      if (e.errors.isEmpty) messenger.showSnackBar(SnackBar(content: Text(e.firstError)));
    } catch (_) {
      if (mounted) messenger.showSnackBar(SnackBar(content: Text(tr(context, 'error.connection'))));
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  String? _err(String f) => _errors[f]?.first;

  @override
  Widget build(BuildContext context) {
    return ListenableBuilder(
      listenable: Hotel.instance,
      builder: (context, _) {
        final hotel = Hotel.instance;
        final c = hotel.contact;
        final lat = c['lat'], lng = c['lng'];
        final mapUri = Uri.parse(lat != null && lng != null
            ? 'https://www.google.com/maps/search/?api=1&query=$lat,$lng'
            : 'https://www.google.com/maps/search/?api=1&query=${Uri.encodeComponent(hotel.address)}');
        Widget row(IconData icon, String label, String value, Uri uri) => Card(
              margin: const EdgeInsets.only(bottom: 8),
              child: ListTile(
                leading: CircleAvatar(backgroundColor: Brand.cream, child: Icon(icon, color: Brand.burgundy)),
                title: Text(label, style: const TextStyle(color: Brand.muted, fontSize: 13)),
                subtitle: Text(value, style: Theme.of(context).textTheme.titleMedium),
                trailing: const Icon(Icons.open_in_new, size: 18, color: Brand.muted),
                onTap: () => openLink(context, uri),
              ),
            );
        return Scaffold(
          appBar: AppBar(title: Text(wt(context, 'nav.contact')), actions: const [LanguageButton()]),
          body: ListView(padding: EdgeInsets.zero, children: [
            PageBanner(image: hotel.images['contact'], eyebrow: wt(context, 'contact.eyebrow'), title: wt(context, 'contact.title'), subtitle: wt(context, 'contact.subtitle')),
            Padding(
              padding: const EdgeInsets.fromLTRB(16, 24, 16, 0),
              child: Column(crossAxisAlignment: CrossAxisAlignment.stretch, children: [
                SectionHeading(eyebrow: wt(context, 'contact.info.eyebrow'), title: wt(context, 'contact.info.title'), text: wt(context, 'contact.info.text')),
                const SizedBox(height: 14),
                if ((c['phone'] ?? '').toString().isNotEmpty)
                  row(Icons.phone_outlined, wt(context, 'contact.phone'), ltr('${c['phone']}'), Uri(scheme: 'tel', path: '${c['phone']}'.replaceAll(' ', ''))),
                if ((c['email'] ?? '').toString().isNotEmpty)
                  row(Icons.mail_outline, wt(context, 'contact.email'), '${c['email']}', Uri(scheme: 'mailto', path: '${c['email']}')),
                if ((c['reservations'] ?? '').toString().isNotEmpty)
                  row(Icons.event_note_outlined, wt(context, 'contact.reservations'), '${c['reservations']}', Uri(scheme: 'mailto', path: '${c['reservations']}')),
                if (hotel.address.isNotEmpty) row(Icons.place_outlined, wt(context, 'contact.address'), hotel.address, mapUri),
                const SizedBox(height: 4),
                OutlinedButton.icon(onPressed: () => openLink(context, mapUri), icon: const Icon(Icons.map_outlined), label: Text(wt(context, 'contact.directions'))),
                if (hotel.social.isNotEmpty) ...[
                  const SizedBox(height: 16),
                  Text(wt(context, 'footer.follow'), style: Theme.of(context).textTheme.titleMedium),
                  const SizedBox(height: 6),
                  Wrap(spacing: 8, children: [
                    for (final e in hotel.social.entries)
                      ActionChip(
                        avatar: Icon(e.key == 'whatsapp' ? Icons.chat_outlined : Icons.public, size: 18, color: Brand.burgundy),
                        label: Text(e.key[0].toUpperCase() + e.key.substring(1)),
                        onPressed: () => openLink(context, Uri.parse('${e.value}')),
                      ),
                  ]),
                ],
              ]),
            ),
            Container(
              margin: const EdgeInsets.fromLTRB(16, 26, 16, 28),
              padding: const EdgeInsets.all(18),
              decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(16), border: Border.all(color: Brand.sand)),
              child: Form(
                key: _form,
                child: Column(crossAxisAlignment: CrossAxisAlignment.stretch, children: [
                  SectionHeading(title: wt(context, 'contact.form.title'), text: wt(context, 'contact.form.text')),
                  const SizedBox(height: 16),
                  TextFormField(
                    controller: _name,
                    textInputAction: TextInputAction.next,
                    decoration: InputDecoration(labelText: wt(context, 'form.full_name'), errorText: _err('name')),
                    validator: (v) => (v ?? '').trim().length < 2 ? tr(context, 'auth.required') : null,
                  ),
                  const SizedBox(height: 12),
                  TextFormField(
                    controller: _email,
                    keyboardType: TextInputType.emailAddress,
                    textInputAction: TextInputAction.next,
                    decoration: InputDecoration(labelText: wt(context, 'form.email'), errorText: _err('email')),
                    validator: (v) => RegExp(r'^[^@\s]+@[^@\s]+\.[^@\s]+$').hasMatch((v ?? '').trim()) ? null : tr(context, 'auth.email_invalid'),
                  ),
                  const SizedBox(height: 12),
                  TextFormField(
                    controller: _phone,
                    keyboardType: TextInputType.phone,
                    textInputAction: TextInputAction.next,
                    decoration: InputDecoration(labelText: wt(context, 'form.phone_optional'), errorText: _err('phone')),
                  ),
                  const SizedBox(height: 12),
                  TextFormField(
                    controller: _subject,
                    textInputAction: TextInputAction.next,
                    decoration: InputDecoration(labelText: wt(context, 'form.subject'), errorText: _err('subject')),
                    validator: (v) => (v ?? '').trim().length < 3 ? tr(context, 'auth.required') : null,
                  ),
                  const SizedBox(height: 12),
                  TextFormField(
                    controller: _message,
                    maxLines: 5,
                    maxLength: 2000,
                    decoration: InputDecoration(labelText: wt(context, 'form.message'), alignLabelWithHint: true, errorText: _err('message')),
                    validator: (v) => (v ?? '').trim().length < 10 ? tr(context, 'auth.required') : null,
                  ),
                  const SizedBox(height: 8),
                  FilledButton.icon(
                    onPressed: _busy ? null : _send,
                    icon: _busy
                        ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                        : const Icon(Icons.send),
                    label: Text(wt(context, 'contact.form.send')),
                  ),
                ]),
              ),
            ),
          ]),
        );
      },
    );
  }
}
