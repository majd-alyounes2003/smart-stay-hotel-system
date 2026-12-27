import 'package:flutter/material.dart';
import '../config.dart';
import '../l10n/l10n.dart';
import '../l10n/web_dict.dart';
import '../services/api.dart';
import '../theme.dart';
import '../widgets/common.dart';
import 'about_screen.dart';
import 'contact_screen.dart';
import 'gallery_screen.dart';
import 'register_screen.dart';
import 'server_dialog.dart';
import 'services_screen.dart';

/// Account tab: the guest's details, language, the hotel's pages and settings.
/// Visitors who have not signed in see the same pages and a sign-in button.
class ProfileScreen extends StatefulWidget {
  const ProfileScreen({super.key});
  @override
  State<ProfileScreen> createState() => _ProfileScreenState();
}

class _ProfileScreenState extends State<ProfileScreen> {
  final _name = TextEditingController();
  final _phone = TextEditingController();
  final _allergies = TextEditingController();
  Map<String, dynamic>? _user;
  Map<String, dynamic>? _active;
  bool _loading = false;

  @override
  void initState() {
    super.initState();
    Api.session.addListener(_load);
    _load();
  }

  @override
  void dispose() {
    Api.session.removeListener(_load);
    for (final c in [_name, _phone, _allergies]) {
      c.dispose();
    }
    super.dispose();
  }

  Future<void> _load() async {
    if (!Api.isLoggedIn) {
      if (mounted) setState(() { _user = null; _active = null; });
      return;
    }
    setState(() => _loading = true);
    try {
      final res = await Api.me();
      final u = Map<String, dynamic>.from(res['user']);
      _name.text = u['name'] ?? '';
      _phone.text = u['phone'] ?? '';
      _allergies.text = u['allergies'] ?? '';
      if (mounted) setState(() { _user = u; _active = res['active_booking']; });
    } catch (_) {
      // Shown again on the next try; the rest of the page still works.
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _save() async {
    final messenger = ScaffoldMessenger.of(context);
    try {
      await Api.put('/me', {'name': _name.text, 'phone': _phone.text, 'allergies': _allergies.text});
      if (mounted) messenger.showSnackBar(SnackBar(content: Text(tr(context, 'profile.saved'))));
    } on ApiException catch (e) {
      messenger.showSnackBar(SnackBar(content: Text(e.firstError)));
    } catch (_) {
      if (mounted) messenger.showSnackBar(SnackBar(content: Text(tr(context, 'error.connection'))));
    }
  }

  Future<void> _logout() async {
    await Api.logout();
    if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(wt(context, 'msg.logged_out'))));
  }

  void _open(Widget page) => Navigator.push(context, MaterialPageRoute(builder: (_) => page));

  @override
  Widget build(BuildContext context) {
    final t = Theme.of(context).textTheme;
    final current = Localizations.localeOf(context).languageCode;
    final signedIn = Api.isLoggedIn;
    final role = '${_user?['role'] ?? 'guest'}';
    final isStaff = signedIn && role != 'guest';

    Widget link(IconData icon, String label, VoidCallback onTap) => ListTile(
          leading: Icon(icon, color: Brand.burgundy),
          title: Text(label),
          trailing: Icon(Directionality.of(context) == TextDirection.rtl ? Icons.chevron_left : Icons.chevron_right),
          onTap: onTap,
        );

    return Scaffold(
      appBar: AppBar(
        title: Text(wt(context, 'nav.account')),
        actions: [
          if (signedIn) IconButton(tooltip: tr(context, 'auth.logout'), onPressed: _logout, icon: const Icon(Icons.logout)),
        ],
      ),
      body: ListView(padding: const EdgeInsets.all(16), children: [
        // ===== Who is using the app =====
        Container(
          padding: const EdgeInsets.all(18),
          decoration: BoxDecoration(
            gradient: const LinearGradient(colors: [Brand.burgundy, Brand.deepBurgundy]),
            borderRadius: BorderRadius.circular(16),
          ),
          child: Row(children: [
            Container(
              width: 54, height: 54,
              alignment: Alignment.center,
              decoration: BoxDecoration(shape: BoxShape.circle, border: Border.all(color: Brand.beige, width: 1.5)),
              child: Text(
                signedIn && (_user?['name'] ?? '').toString().isNotEmpty ? '${_user!['name']}'.characters.first.toUpperCase() : 'S',
                style: t.headlineSmall?.copyWith(color: Brand.cream),
              ),
            ),
            const SizedBox(width: 14),
            Expanded(
              child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                Text(signedIn ? '${_user?['name'] ?? ''}' : tr(context, 'account.guest'), style: t.titleLarge?.copyWith(color: Brand.cream)),
                const SizedBox(height: 2),
                Text(signedIn ? '${_user?['email'] ?? ''}' : tr(context, 'account.guest_text'), style: const TextStyle(color: Brand.sand, fontSize: 13)),
              ]),
            ),
          ]),
        ),
        if (!signedIn) ...[
          const SizedBox(height: 12),
          Row(children: [
            Expanded(child: FilledButton(onPressed: () => ensureSignedIn(context), child: Text(wt(context, 'nav.login')))),
            const SizedBox(width: 10),
            Expanded(child: OutlinedButton(onPressed: () => _open(const RegisterScreen()), child: Text(wt(context, 'nav.register')))),
          ]),
        ],
        if (_loading) const Padding(padding: EdgeInsets.all(12), child: LinearProgressIndicator()),
        if (_active != null) ...[
          const SizedBox(height: 12),
          Card(
            color: Brand.sand,
            child: ListTile(
              leading: const Icon(Icons.hotel, color: Brand.burgundy),
              title: Text(tr(context, 'profile.staying', {'number': _active!['room']['number']}), style: const TextStyle(fontWeight: FontWeight.w600)),
              subtitle: Text(tr(context, 'profile.checkout', {'date': ltr(_active!['check_out'])})),
            ),
          ),
        ],
        if (isStaff) ...[
          const SizedBox(height: 12),
          Card(
            child: ListTile(
              leading: const Icon(Icons.admin_panel_settings_outlined, color: Brand.burgundy),
              title: Text(tr(context, 'account.staff_note')),
              trailing: const Icon(Icons.open_in_new, size: 18),
              onTap: () => openLink(context, Uri.parse('${Config.siteRoot}/${role == 'chef' ? 'kitchen' : 'admin'}')),
            ),
          ),
        ],

        // ===== Language =====
        const SizedBox(height: 22),
        Text(tr(context, 'common.language'), style: t.titleLarge),
        const SizedBox(height: 8),
        SegmentedButton<String>(
          segments: [for (final code in kLanguages) ButtonSegment(value: code, label: Text(kLanguageNames[code]!))],
          selected: {current},
          showSelectedIcon: false,
          onSelectionChanged: (s) => AppLanguage.instance.set(s.first),
        ),

        // ===== The hotel's pages (same as the website) =====
        const SizedBox(height: 22),
        Text(tr(context, 'account.hotel'), style: t.titleLarge),
        const SizedBox(height: 6),
        Card(
          child: Column(children: [
            link(Icons.info_outline, wt(context, 'nav.about'), () => _open(const AboutScreen())),
            link(Icons.room_service_outlined, wt(context, 'nav.services'), () => _open(const ServicesScreen())),
            link(Icons.photo_library_outlined, wt(context, 'nav.gallery'), () => _open(const GalleryScreen())),
            link(Icons.mail_outline, wt(context, 'nav.contact'), () => _open(const ContactScreen())),
            link(Icons.language, tr(context, 'account.website'), () => openLink(context, Uri.parse('${Config.siteRoot}/?lang=$current'))),
          ]),
        ),

        // ===== Personal details =====
        if (signedIn && _user != null) ...[
          const SizedBox(height: 22),
          Text(tr(context, 'profile.details'), style: t.titleLarge),
          const SizedBox(height: 8),
          TextField(controller: _name, decoration: InputDecoration(labelText: tr(context, 'profile.name'))),
          const SizedBox(height: 12),
          TextField(
            controller: _phone,
            keyboardType: TextInputType.phone,
            textDirection: TextDirection.ltr,
            decoration: InputDecoration(labelText: tr(context, 'auth.phone')),
          ),
          const SizedBox(height: 12),
          TextField(
            controller: _allergies,
            decoration: InputDecoration(labelText: tr(context, 'auth.allergies'), hintText: tr(context, 'auth.allergies_hint')),
          ),
          const SizedBox(height: 6),
          Text(wt(context, 'form.allergies_help'), style: const TextStyle(color: Brand.muted, fontSize: 12)),
          const SizedBox(height: 12),
          FilledButton(onPressed: _save, child: Text(tr(context, 'common.save'))),
        ],

        // ===== Settings =====
        const SizedBox(height: 22),
        Text(tr(context, 'account.settings'), style: t.titleLarge),
        const SizedBox(height: 6),
        Card(
          child: ListTile(
            leading: const Icon(Icons.dns_outlined, color: Brand.burgundy),
            title: Text(tr(context, 'server.title')),
            subtitle: Text(Config.display, textDirection: TextDirection.ltr),
            trailing: const Icon(Icons.edit_outlined),
            onTap: () async {
              await showServerDialog(context);
              if (mounted) setState(() {});
            },
          ),
        ),
        if (signedIn) ...[
          const SizedBox(height: 16),
          OutlinedButton.icon(onPressed: _logout, icon: const Icon(Icons.logout), label: Text(tr(context, 'auth.logout'))),
        ],
        const SizedBox(height: 24),
      ]),
    );
  }
}
