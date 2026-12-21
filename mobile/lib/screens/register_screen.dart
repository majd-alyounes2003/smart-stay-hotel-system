import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../services/api.dart';
import '../theme.dart';
import 'home_screen.dart';

class RegisterScreen extends StatefulWidget {
  const RegisterScreen({super.key});
  @override
  State<RegisterScreen> createState() => _RegisterScreenState();
}

class _RegisterScreenState extends State<RegisterScreen> {
  final _name = TextEditingController();
  final _email = TextEditingController();
  final _phone = TextEditingController();
  final _password = TextEditingController();
  final _allergies = TextEditingController();
  bool _loading = false;
  String? _error;

  Future<void> _register() async {
    setState(() { _loading = true; _error = null; });
    try {
      await Api.register({
        'name': _name.text.trim(),
        'email': _email.text.trim(),
        'phone': _phone.text.trim(),
        'password': _password.text,
        'allergies': _allergies.text.trim(),
      });
      if (!mounted) return;
      Navigator.pushAndRemoveUntil(context, MaterialPageRoute(builder: (_) => const HomeScreen()), (_) => false);
    } on ApiException catch (e) {
      setState(() => _error = e.firstError);
    } catch (_) {
      setState(() => _error = tr(context, 'error.connection'));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text(tr(context, 'auth.register_title')), actions: const [LanguageButton()]),
      body: ListView(
        padding: const EdgeInsets.all(20),
        children: [
          TextField(controller: _name, autofillHints: const [AutofillHints.name],
              decoration: InputDecoration(labelText: tr(context, 'auth.full_name'), prefixIcon: const Icon(Icons.person_outline))),
          const SizedBox(height: 12),
          TextField(controller: _email, keyboardType: TextInputType.emailAddress, textDirection: TextDirection.ltr,
              autofillHints: const [AutofillHints.email],
              decoration: InputDecoration(labelText: tr(context, 'auth.email'), prefixIcon: const Icon(Icons.mail_outline))),
          const SizedBox(height: 12),
          TextField(controller: _phone, keyboardType: TextInputType.phone, textDirection: TextDirection.ltr,
              autofillHints: const [AutofillHints.telephoneNumber],
              decoration: InputDecoration(labelText: tr(context, 'auth.phone'), prefixIcon: const Icon(Icons.phone_outlined))),
          const SizedBox(height: 12),
          TextField(controller: _password, obscureText: true, autofillHints: const [AutofillHints.newPassword],
              decoration: InputDecoration(labelText: tr(context, 'auth.password'), helperText: tr(context, 'auth.password_hint'),
                  prefixIcon: const Icon(Icons.lock_outline))),
          const SizedBox(height: 12),
          TextField(controller: _allergies, decoration: InputDecoration(
              labelText: tr(context, 'auth.allergies'), hintText: tr(context, 'auth.allergies_hint'),
              prefixIcon: const Icon(Icons.health_and_safety_outlined))),
          if (_error != null)
            Padding(padding: const EdgeInsets.only(top: 12), child: Text(_error!, style: const TextStyle(color: Brand.danger))),
          const SizedBox(height: 20),
          FilledButton(onPressed: _loading ? null : _register, child: Text(tr(context, 'auth.register'))),
        ],
      ),
    );
  }
}
