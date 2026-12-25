import 'package:flutter/material.dart';
import '../config.dart';
import '../l10n/l10n.dart';
import '../services/api.dart';
import '../services/hotel.dart';
import '../theme.dart';

/// Lets the guest set the computer's address when it changes (e.g. a new Wi-Fi or hotspot).
Future<void> showServerDialog(BuildContext context) async {
  final ctrl = TextEditingController(text: Config.display);
  String? message;
  bool ok = false;
  bool busy = false;

  await showDialog<void>(
    context: context,
    builder: (ctx) => StatefulBuilder(
      builder: (ctx, setState) {
        Future<void> test({bool thenSave = false}) async {
          final url = Config.normalize(ctrl.text);
          if (url == null) {
            setState(() { message = tr(ctx, 'server.invalid'); ok = false; });
            return;
          }
          setState(() { busy = true; message = tr(ctx, 'server.testing'); });
          final reachable = await Api.ping(url);
          if (!ctx.mounted) return;
          setState(() { busy = false; ok = reachable; message = tr(ctx, reachable ? 'server.ok' : 'server.fail'); });
          if (thenSave) {
            await Config.save(ctrl.text);
            refreshServerData(AppLanguage.instance.value); // texts and hotel details from the new server
            if (!ctx.mounted) return;
            Navigator.pop(ctx);
            ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(tr(context, 'server.saved'))));
          }
        }

        return AlertDialog(
          icon: const Icon(Icons.dns_outlined, color: Brand.burgundy),
          title: Text(tr(ctx, 'server.title')),
          content: SingleChildScrollView(
            child: Column(mainAxisSize: MainAxisSize.min, crossAxisAlignment: CrossAxisAlignment.stretch, children: [
              Text(tr(ctx, 'server.help'), style: const TextStyle(color: Brand.muted, fontSize: 13)),
              const SizedBox(height: 14),
              TextField(
                controller: ctrl,
                textDirection: TextDirection.ltr,
                keyboardType: TextInputType.url,
                autocorrect: false,
                decoration: InputDecoration(labelText: tr(ctx, 'server.label'), hintText: '192.168.43.79'),
              ),
              if (message != null)
                Padding(
                  padding: const EdgeInsets.only(top: 10),
                  child: Text(message!, style: TextStyle(color: busy ? Brand.muted : (ok ? Brand.success : Brand.danger), fontSize: 13)),
                ),
            ]),
          ),
          actions: [
            TextButton(onPressed: busy ? null : () => test(), child: Text(tr(ctx, 'server.test'))),
            FilledButton(onPressed: busy ? null : () => test(thenSave: true), child: Text(tr(ctx, 'common.save'))),
          ],
        );
      },
    ),
  );
}
