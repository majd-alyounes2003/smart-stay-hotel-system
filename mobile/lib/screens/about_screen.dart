import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../l10n/web_dict.dart';
import '../services/hotel.dart';
import '../theme.dart';
import '../widgets/common.dart';
import 'contact_screen.dart';
import 'shell_screen.dart';

/// "About us", with the same sections as the website.
class AboutScreen extends StatelessWidget {
  const AboutScreen({super.key});

  static const _values = {
    'warmth': Icons.favorite_border,
    'detail': Icons.auto_awesome_outlined,
    'ease': Icons.bolt_outlined,
    'care': Icons.health_and_safety_outlined,
  };
  static const _steps = {
    'book': Icons.event_available,
    'arrive': Icons.qr_code_2,
    'dine': Icons.restaurant,
    'depart': Icons.receipt_long_outlined,
  };

  @override
  Widget build(BuildContext context) {
    final t = Theme.of(context).textTheme;
    return ListenableBuilder(
      listenable: Hotel.instance,
      builder: (context, _) {
        final hotel = Hotel.instance;
        return Scaffold(
          appBar: AppBar(title: Text(wt(context, 'nav.about')), actions: const [LanguageButton()]),
          body: ListView(padding: EdgeInsets.zero, children: [
            PageBanner(image: hotel.images['about'], eyebrow: wt(context, 'about.eyebrow'), title: wt(context, 'about.title'), subtitle: wt(context, 'about.subtitle')),
            Padding(
              padding: const EdgeInsets.fromLTRB(20, 28, 20, 8),
              child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                SectionHeading(eyebrow: wt(context, 'about.story.eyebrow'), title: wt(context, 'about.story.title')),
                Para(wt(context, 'about.story.p1', {'hotel': hotel.name})),
                Para(wt(context, 'about.story.p2')),
                Para(wt(context, 'about.story.p3')),
              ]),
            ),
            Container(
              color: Brand.sand.withValues(alpha: .45),
              margin: const EdgeInsets.only(top: 20),
              padding: const EdgeInsets.fromLTRB(20, 28, 20, 20),
              child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                SectionHeading(eyebrow: wt(context, 'about.mission.eyebrow'), title: wt(context, 'about.mission.title'), text: wt(context, 'about.mission.text')),
                const SizedBox(height: 16),
                for (final e in _values.entries)
                  Card(
                    child: ListTile(
                      leading: CircleAvatar(backgroundColor: Brand.cream, child: Icon(e.value, color: Brand.burgundy)),
                      title: Text(wt(context, 'about.values.${e.key}.title'), style: t.titleMedium),
                      subtitle: Text(wt(context, 'about.values.${e.key}.text')),
                    ),
                  ),
              ]),
            ),
            Padding(
              padding: const EdgeInsets.fromLTRB(20, 28, 20, 8),
              child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                SectionHeading(eyebrow: wt(context, 'about.promise.eyebrow'), title: wt(context, 'about.promise.title'), text: wt(context, 'about.promise.text')),
                const SizedBox(height: 16),
                for (final (i, e) in _steps.entries.indexed)
                  Padding(
                    padding: const EdgeInsets.only(bottom: 16),
                    child: Row(crossAxisAlignment: CrossAxisAlignment.start, children: [
                      Container(
                        width: 44, height: 44,
                        alignment: Alignment.center,
                        decoration: const BoxDecoration(color: Brand.burgundy, shape: BoxShape.circle),
                        child: Text('${i + 1}', style: t.titleMedium?.copyWith(color: Brand.cream)),
                      ),
                      const SizedBox(width: 14),
                      Expanded(
                        child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                          Row(children: [
                            Icon(e.value, size: 18, color: Brand.burgundy),
                            const SizedBox(width: 6),
                            Expanded(child: Text(wt(context, 'about.steps.${e.key}.title'), style: t.titleMedium)),
                          ]),
                          const SizedBox(height: 4),
                          Text(wt(context, 'about.steps.${e.key}.text'), style: const TextStyle(color: Brand.muted, height: 1.5)),
                        ]),
                      ),
                    ]),
                  ),
              ]),
            ),
            Container(
              margin: const EdgeInsets.fromLTRB(20, 8, 20, 28),
              padding: const EdgeInsets.all(22),
              decoration: BoxDecoration(gradient: const LinearGradient(colors: [Brand.burgundy, Brand.deepBurgundy]), borderRadius: BorderRadius.circular(16)),
              child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                SectionHeading(title: wt(context, 'about.cta.title'), text: wt(context, 'about.cta.text'), light: true),
                const SizedBox(height: 14),
                Wrap(spacing: 10, runSpacing: 10, children: [
                  FilledButton(
                    style: FilledButton.styleFrom(backgroundColor: Brand.cream, foregroundColor: Brand.deepBurgundy),
                    onPressed: () { ShellScreen.tab.value = ShellScreen.rooms; Navigator.popUntil(context, (r) => r.isFirst); },
                    child: Text(wt(context, 'nav.book_room')),
                  ),
                  OutlinedButton(
                    style: OutlinedButton.styleFrom(foregroundColor: Brand.cream, side: const BorderSide(color: Brand.beige)),
                    onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const ContactScreen())),
                    child: Text(wt(context, 'nav.contact')),
                  ),
                ]),
              ]),
            ),
          ]),
        );
      },
    );
  }
}
