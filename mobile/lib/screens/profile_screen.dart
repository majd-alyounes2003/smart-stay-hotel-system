import 'package:flutter/material.dart';
import '../services/api.dart';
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
      setState(() { _active = res['active_booking']; _loading = false; });
    } catch (_) {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _save() async {
    try {
      await Api.put('/me', {'name': _name.text, 'phone': _phone.text, 'allergies': _allergies.text});
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('انحفظت التعديلات')));
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('$e')));
    }
  }

  Future<void> _logout() async {
    await Api.logout();
    if (!mounted) return;
    Navigator.pushAndRemoveUntil(context, MaterialPageRoute(builder: (_) => const LoginScreen()), (_) => false);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('حسابي'), actions: [IconButton(onPressed: _logout, icon: const Icon(Icons.logout))]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : ListView(padding: const EdgeInsets.all(16), children: [
              if (_active != null)
                Card(
                  color: const Color(0xFFE3F4F1),
                  child: ListTile(
                    leading: const Icon(Icons.hotel, color: Colors.teal),
                    title: Text('إنت ساكن هلّق بالغرفة ${_active!['room']['number']}'),
                    subtitle: Text('المغادرة: ${_active!['check_out']}'),
                  ),
                ),
              const SizedBox(height: 12),
              TextField(controller: _name, decoration: const InputDecoration(labelText: 'الاسم')),
              const SizedBox(height: 12),
              TextField(controller: _phone, decoration: const InputDecoration(labelText: 'الموبايل')),
              const SizedBox(height: 12),
              TextField(controller: _allergies, decoration: const InputDecoration(labelText: 'الحساسيات الغذائية', hintText: 'مكسرات,حليب')),
              const SizedBox(height: 16),
              FilledButton(onPressed: _save, child: const Text('حفظ')),
            ]),
    );
  }
}
