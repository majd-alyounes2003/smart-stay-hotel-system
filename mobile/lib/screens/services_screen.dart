import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../l10n/web_dict.dart';
import '../services/hotel.dart';
import '../theme.dart';
import '../widgets/common.dart';
import 'contact_screen.dart';

/// Services & facilities, from the same list the website shows.
class ServicesScreen extends StatelessWidget {
  const ServicesScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final t = Theme.of(context).textTheme;
    return ListenableBuilder(
      listenable: Hotel.instance,
      builder: (context, _) {
        final hotel = Hotel.instance;
        final r = hotel.restaurant;
        Widget time(IconData icon, String label, String value) => ListTile(
              leading: Icon(icon, color: Brand.beige),
              title: Text(label, style: const TextStyle(color: Brand.sand)),
              trailing: Text(ltr(value), style: t.titleMedium?.copyWith(color: Brand.cream)),
            );
        return Scaffold(
          appBar: AppBar(title: Text(wt(context, 'nav.services')), actions: const [LanguageButton()]),
          body: ListView(padding: EdgeInsets.zero, children: [
            PageBanner(image: hotel.images['services'], eyebrow: wt(context, 'services.eyebrow'), title: wt(context, 'services.title'), subtitle: wt(context, 'services.subtitle')),
            Padding(
              padding: const EdgeInsets.fromLTRB(16, 26, 16, 8),
              child: SectionHeading(eyebrow: wt(context, 'services.list.eyebrow'), title: wt(context, 'services.list.title'), text: wt(context, 'services.list.text')),
            ),
            for (final key in hotel.services)
              Card(
                margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 6),
                child: Padding(
                  padding: const EdgeInsets.all(14),
                  child: Row(crossAxisAlignment: CrossAxisAlignment.start, children: [
                    Container(
                      width: 46, height: 46,
                      decoration: BoxDecoration(color: Brand.cream, borderRadius: BorderRadius.circular(12), border: Border.all(color: Brand.sand)),
                      child: Icon(serviceIcon(key), color: Brand.burgundy),
                    ),
                    const SizedBox(width: 14),
                    Expanded(
                      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                        Text(wt(context, 'service.$key.title'), style: t.titleMedium),
                        const SizedBox(height: 4),
                        Text(wt(context, 'service.$key.text'), style: const TextStyle(color: Brand.muted, height: 1.5)),
                      ]),
                    ),
                  ]),
                ),
              ),
            Container(
              margin: const EdgeInsets.fromLTRB(16, 20, 16, 28),
              padding: const EdgeInsets.symmetric(vertical: 18, horizontal: 6),
              decoration: BoxDecoration(color: Brand.deepBurgundy, borderRadius: BorderRadius.circular(16)),
              child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 14),
                  child: SectionHeading(eyebrow: wt(context, 'services.times.eyebrow'), title: wt(context, 'services.times.title'), text: wt(context, 'services.times.text'), light: true),
                ),
                const SizedBox(height: 8),
                time(Icons.login, wt(context, 'services.times.check_in'), hotel.checkIn),
                time(Icons.logout, wt(context, 'services.times.check_out'), hotel.checkOut),
                time(Icons.restaurant, wt(context, 'services.times.restaurant'), '${r['opens'] ?? ''} – ${r['closes'] ?? ''}'),
                Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 14),
                  child: OutlinedButton.icon(
                    style: OutlinedButton.styleFrom(foregroundColor: Brand.cream, side: const BorderSide(color: Brand.beige)),
                    onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const ContactScreen())),
                    icon: const Icon(Icons.support_agent),
                    label: Text(wt(context, 'services.times.ask')),
                  ),
                ),
              ]),
            ),
          ]),
        );
      },
    );
  }
}
