import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../services/api.dart';
import '../theme.dart';
import 'login_screen.dart';

class ProfileScreen extends StatefulWidget {
  const ProfileScreen({super.key});
  @override
  State<ProfileScreen> createState() => _ProfileScreenState();
}

class _ProfileScreenState extends State<ProfileScreen> {
  final _name = TextEditingController();
  final _phone = TextEditingController();
  final _allergies = TextEditingController();
  Map<String, dynamic>? _active;
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    try {
      final res = await Api.me();
      final u = res['user'];
      _name.text = u['name'] ?? '';
      _phone.text = u['phone'] ?? '';
      _allergies.text = u['allergies'] ?? '';
      if (mounted) setState(() { _active = res['active_booking']; _loading = false; });
    } catch (_) {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _save() async {
    try {
      await Api.put('/me', {'name': _name.text, 'phone': _phone.text, 'allergies': _allergies.text});
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(tr(context, 'profile.saved'))));
    } on ApiException catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.firstError)));
    } catch (_) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(tr(context, 'error.connection'))));
    }
  }

  Future<void> _logout() async {
    await Api.logout();
    if (!mounted) return;
    Navigator.pushAndRemoveUntil(context, MaterialPageRoute(builder: (_) => const LoginScreen()), (_) => false);
  }

  @override
  Widget build(BuildContext context) {
    final text = Theme.of(context).textTheme;
    final current = Localizations.localeOf(context).languageCode;
    return Scaffold(
      appBar: AppBar(
        title: Text(tr(context, 'profile.title')),
        actions: [IconButton(tooltip: tr(context, 'auth.logout'), onPressed: _logout, icon: const Icon(Icons.logout))],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : ListView(padding: const EdgeInsets.all(16), children: [
              if (_active != null)
                Card(
                  color: Brand.deepBurgundy,
                  child: ListTile(
                    leading: const Icon(Icons.hotel, color: Brand.beige),
                    title: Text(tr(context, 'profile.staying', {'number': _active!['room']['number']}),
                        style: const TextStyle(color: Brand.cream, fontWeight: FontWeight.w600)),
                    subtitle: Text(tr(context, 'profile.checkout', {'date': ltr(_active!['check_out'])}), style: const TextStyle(color: Brand.sand)),
                  ),
                ),
              const SizedBox(height: 16),
              // ===== Language =====
              Text(tr(context, 'common.language'), style: text.titleLarge),
              const SizedBox(height: 8),
              SegmentedButton<String>(
                segments: [
                  for (final code in kLanguages) ButtonSegment(value: code, label: Text(kLanguageNames[code]!)),
                ],
                selected: {current},
                showSelectedIcon: false,
                onSelectionChanged: (s) => AppLanguage.instance.set(s.first),
              ),
              const SizedBox(height: 24),
              Text(tr(context, 'profile.details'), style: text.titleLarge),
              const SizedBox(height: 8),
              TextField(controller: _name, decoration: InputDecoration(labelText: tr(context, 'profile.name'))),
              const SizedBox(height: 12),
              TextField(controller: _phone, keyboardType: TextInputType.phone, textDirection: TextDirection.ltr,
                  decoration: InputDecoration(labelText: tr(context, 'auth.phone'))),
              const SizedBox(height: 12),
              TextField(controller: _allergies, decoration: InputDecoration(
                  labelText: tr(context, 'auth.allergies'), hintText: tr(context, 'auth.allergies_hint'))),
              const SizedBox(height: 16),
              FilledButton(onPressed: _save, child: Text(tr(context, 'common.save'))),
              const SizedBox(height: 8),
              OutlinedButton.icon(onPressed: _logout, icon: const Icon(Icons.logout), label: Text(tr(context, 'auth.logout'))),
            ]),
    );
  }
}
