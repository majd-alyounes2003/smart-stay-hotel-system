import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../services/api.dart';
import '../theme.dart';
import '../config.dart';
import 'server_dialog.dart';
import 'register_screen.dart';

/// Sign-in screen. It opens over the app and closes itself once the guest is signed in.
class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key, this.popOnSuccess = true});
  final bool popOnSuccess;
  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  // The demo account is filled in only for debug builds.
  final _email = TextEditingController(text: kDebugMode ? 'guest@smartstay.test' : '');
  final _password = TextEditingController(text: kDebugMode ? 'password' : '');
  final _form = GlobalKey<FormState>();
  bool _loading = false;
  String? _error;

  Future<void> _login() async {
    if (!_form.currentState!.validate()) return;
    setState(() { _loading = true; _error = null; });
    try {
      await Api.login(_email.text.trim(), _password.text);
      if (!mounted) return;
      if (widget.popOnSuccess && Navigator.canPop(context)) Navigator.pop(context);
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
    final text = Theme.of(context).textTheme;
    return Scaffold(
      backgroundColor: Brand.deepBurgundy,
      body: SafeArea(
        child: Column(children: [
          Row(children: [
            if (Navigator.canPop(context)) const BackButton(color: Brand.cream),
            IconButton(
              tooltip: tr(context, 'server.title'),
              icon: const Icon(Icons.dns_outlined, color: Brand.cream),
              onPressed: () async { await showServerDialog(context); if (mounted) setState(() {}); },
            ),
            const Spacer(),
            const LanguageButton(color: Brand.cream),
          ]),
          Expanded(
            child: Center(
              child: SingleChildScrollView(
                padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
                child: Column(children: [
                  Container(
                    width: 76, height: 76,
                    alignment: Alignment.center,
                    decoration: BoxDecoration(shape: BoxShape.circle, border: Border.all(color: Brand.beige, width: 1.2)),
                    child: Text('S', style: text.headlineLarge?.copyWith(color: Brand.cream, fontSize: 40)),
                  ),
                  const SizedBox(height: 14),
                  Text('Smart Stay', style: text.headlineMedium?.copyWith(color: Brand.cream, letterSpacing: 1.5)),
                  Text(tr(context, 'app.subtitle').toUpperCase(),
                      style: text.labelSmall?.copyWith(color: Brand.beige, letterSpacing: 3)),
                  const SizedBox(height: 8),
                  Text(tr(context, 'app.tagline'), textAlign: TextAlign.center, style: text.bodyMedium?.copyWith(color: Brand.sand)),
                  const SizedBox(height: 28),
                  Card(
                    child: Padding(
                      padding: const EdgeInsets.all(20),
                      child: Form(
                        key: _form,
                        child: Column(crossAxisAlignment: CrossAxisAlignment.stretch, children: [
                          Text(tr(context, 'auth.welcome'), style: text.headlineSmall, textAlign: TextAlign.center),
                          const SizedBox(height: 18),
                          TextFormField(
                            controller: _email,
                            keyboardType: TextInputType.emailAddress,
                            textDirection: TextDirection.ltr,
                            autofillHints: const [AutofillHints.email],
                            decoration: InputDecoration(labelText: tr(context, 'auth.email'), prefixIcon: const Icon(Icons.mail_outline)),
                            validator: (v) => (v == null || !v.contains('@')) ? tr(context, 'auth.email_invalid') : null,
                          ),
                          const SizedBox(height: 12),
                          TextFormField(
                            controller: _password,
                            obscureText: true,
                            autofillHints: const [AutofillHints.password],
                            decoration: InputDecoration(labelText: tr(context, 'auth.password'), prefixIcon: const Icon(Icons.lock_outline)),
                            validator: (v) => (v == null || v.isEmpty) ? tr(context, 'auth.required') : null,
                            onFieldSubmitted: (_) => _login(),
                          ),
                          if (_error != null)
                            Padding(
                              padding: const EdgeInsets.only(top: 12),
                              child: Text(_error!, style: const TextStyle(color: Brand.danger)),
                            ),
                          const SizedBox(height: 18),
                          FilledButton(
                            onPressed: _loading ? null : _login,
                            child: _loading
                                ? const SizedBox(width: 22, height: 22, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                                : Text(tr(context, 'auth.login')),
                          ),
                          TextButton(
                            onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const RegisterScreen())),
                            child: Text(tr(context, 'auth.no_account')),
                          ),
                          TextButton.icon(
                            onPressed: () async { await showServerDialog(context); if (mounted) setState(() {}); },
                            icon: const Icon(Icons.dns_outlined, size: 16, color: Brand.muted),
                            label: Text(tr(context, 'server.current', {'address': ltr(Config.display)}),
                                style: const TextStyle(color: Brand.muted, fontSize: 12)),
                          ),
                        ]),
                      ),
                    ),
                  ),
                ]),
              ),
            ),
          ),
        ]),
      ),
    );
  }
}
