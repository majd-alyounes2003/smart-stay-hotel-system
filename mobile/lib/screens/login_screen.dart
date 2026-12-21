import 'package:flutter/material.dart';
import '../services/api.dart';
import 'home_screen.dart';
import 'register_screen.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});
  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _email = TextEditingController(text: 'guest@smartstay.test');
  final _password = TextEditingController(text: 'password');
  bool _loading = false;
  String? _error;

  Future<void> _login() async {
    setState(() { _loading = true; _error = null; });
    try {
      await Api.login(_email.text.trim(), _password.text);
      if (!mounted) return;
      Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => const HomeScreen()));
    } on ApiException catch (e) {
      setState(() => _error = e.firstError);
    } catch (e) {
      setState(() => _error = 'ما قدرنا نتصل بالسيرفر. تأكد إنو Laravel شغّال.');
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final color = Theme.of(context).colorScheme;
    return Scaffold(
      body: Center(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24),
          child: Column(
            children: [
              Icon(Icons.apartment, size: 80, color: color.primary),
              const SizedBox(height: 8),
              Text('Smart Stay', style: Theme.of(context).textTheme.headlineMedium?.copyWith(fontWeight: FontWeight.bold)),
              const Text('فندقك ومطعمك بتطبيق واحد'),
              const SizedBox(height: 32),
              TextField(controller: _email, keyboardType: TextInputType.emailAddress,
                  decoration: const InputDecoration(labelText: 'الإيميل', prefixIcon: Icon(Icons.email))),
              const SizedBox(height: 12),
              TextField(controller: _password, obscureText: true,
                  decoration: const InputDecoration(labelText: 'كلمة السر', prefixIcon: Icon(Icons.lock))),
              if (_error != null) Padding(
                padding: const EdgeInsets.only(top: 12),
                child: Text(_error!, style: const TextStyle(color: Colors.red)),
              ),
              const SizedBox(height: 20),
              SizedBox(
                width: double.infinity,
                height: 50,
                child: FilledButton(
                  onPressed: _loading ? null : _login,
                  child: _loading ? const CircularProgressIndicator(color: Colors.white) : const Text('تسجيل الدخول'),
                ),
              ),
              TextButton(
                onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const RegisterScreen())),
                child: const Text('ما عندك حساب؟ سجّل هلّق'),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
