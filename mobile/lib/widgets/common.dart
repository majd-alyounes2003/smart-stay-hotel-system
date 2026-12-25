import 'package:flutter/material.dart';
import 'package:url_launcher/url_launcher.dart';
import '../l10n/l10n.dart';
import '../l10n/web_dict.dart';
import '../screens/login_screen.dart';
import '../services/api.dart';
import '../theme.dart';

/// Small uppercase label with a line before it (the website's "eyebrow").
class Eyebrow extends StatelessWidget {
  const Eyebrow(this.text, {super.key, this.color = Brand.burgundy, this.center = false});
  final String text;
  final Color color;
  final bool center;

  @override
  Widget build(BuildContext context) {
    final isEn = Localizations.localeOf(context).languageCode == 'en';
    final line = Container(width: 26, height: 1, color: color.withValues(alpha: .7));
    return Row(
      mainAxisSize: center ? MainAxisSize.min : MainAxisSize.max,
      mainAxisAlignment: center ? MainAxisAlignment.center : MainAxisAlignment.start,
      children: [
        line,
        const SizedBox(width: 10),
        Flexible(
          child: Text(isEn ? text.toUpperCase() : text,
              style: TextStyle(color: color, fontSize: 12, fontWeight: FontWeight.w600, letterSpacing: isEn ? 2.4 : 0)),
        ),
        if (center) ...[const SizedBox(width: 10), line],
      ],
    );
  }
}

/// Eyebrow + title (+ text), as at the top of each website section.
class SectionHeading extends StatelessWidget {
  const SectionHeading({super.key, this.eyebrow, required this.title, this.text, this.light = false, this.center = false});
  final String? eyebrow;
  final String title;
  final String? text;
  final bool light;
  final bool center;

  @override
  Widget build(BuildContext context) {
    final t = Theme.of(context).textTheme;
    final align = center ? CrossAxisAlignment.center : CrossAxisAlignment.start;
    return Column(crossAxisAlignment: align, children: [
      if (eyebrow != null && eyebrow!.isNotEmpty) ...[
        Eyebrow(eyebrow!, color: light ? Brand.beige : Brand.burgundy, center: center),
        const SizedBox(height: 8),
      ],
      Text(title,
          textAlign: center ? TextAlign.center : TextAlign.start,
          style: t.headlineSmall?.copyWith(color: light ? Brand.cream : Brand.deepBurgundy, height: 1.2)),
      if (text != null && text!.isNotEmpty) ...[
        const SizedBox(height: 8),
        Text(text!,
            textAlign: center ? TextAlign.center : TextAlign.start,
            style: t.bodyMedium?.copyWith(color: light ? Brand.sand : Brand.muted, height: 1.6)),
      ],
    ]);
  }
}

/// Paragraph in the website's reading style.
class Para extends StatelessWidget {
  const Para(this.text, {super.key, this.light = false});
  final String text;
  final bool light;

  @override
  Widget build(BuildContext context) => Padding(
        padding: const EdgeInsets.only(top: 10),
        child: Text(text,
            style: Theme.of(context).textTheme.bodyMedium?.copyWith(color: light ? Brand.sand : Brand.ink, height: 1.7)),
      );
}

/// Big picture with a dark veil and a title, used at the top of pages.
class PageBanner extends StatelessWidget {
  const PageBanner({super.key, required this.image, required this.title, this.eyebrow, this.subtitle, this.height = 220});
  final String? image;
  final String title;
  final String? eyebrow;
  final String? subtitle;
  final double height;

  @override
  Widget build(BuildContext context) {
    final t = Theme.of(context).textTheme;
    return SizedBox(
      height: height,
      child: Stack(fit: StackFit.expand, children: [
        BrandImage(image, height: height, width: double.infinity),
        const DecoratedBox(
          decoration: BoxDecoration(
            gradient: LinearGradient(
              begin: Alignment.topCenter,
              end: Alignment.bottomCenter,
              colors: [Color(0x5542121D), Color(0xE642121D)],
            ),
          ),
        ),
        Padding(
          padding: const EdgeInsets.all(20),
          child: Column(mainAxisAlignment: MainAxisAlignment.end, crossAxisAlignment: CrossAxisAlignment.start, children: [
            if (eyebrow != null) Eyebrow(eyebrow!, color: Brand.beige),
            const SizedBox(height: 6),
            Text(title, style: t.headlineMedium?.copyWith(color: Brand.cream, height: 1.15)),
            if (subtitle != null && subtitle!.isNotEmpty) ...[
              const SizedBox(height: 6),
              Text(subtitle!, style: t.bodyMedium?.copyWith(color: Brand.sand)),
            ],
          ]),
        ),
      ]),
    );
  }
}

/// Message with a retry button, shown when the server cannot be reached.
class ErrorRetry extends StatelessWidget {
  const ErrorRetry({super.key, this.message, required this.onRetry});
  final String? message;
  final VoidCallback onRetry;

  @override
  Widget build(BuildContext context) => Center(
        child: Padding(
          padding: const EdgeInsets.all(28),
          child: Column(mainAxisSize: MainAxisSize.min, children: [
            const Icon(Icons.wifi_off_rounded, size: 42, color: Brand.muted),
            const SizedBox(height: 12),
            Text(message ?? tr(context, 'error.connection'), textAlign: TextAlign.center),
            const SizedBox(height: 14),
            OutlinedButton(onPressed: onRetry, child: Text(tr(context, 'common.retry'))),
          ]),
        ),
      );
}

/// Friendly empty state.
class EmptyState extends StatelessWidget {
  const EmptyState({super.key, required this.icon, required this.text});
  final IconData icon;
  final String text;

  @override
  Widget build(BuildContext context) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 48, horizontal: 28),
        child: Column(children: [
          Icon(icon, size: 44, color: Brand.beige),
          const SizedBox(height: 12),
          Text(text, textAlign: TextAlign.center, style: const TextStyle(color: Brand.muted)),
        ]),
      );
}

/// Shown instead of personal content when nobody is signed in.
class SignInPrompt extends StatelessWidget {
  const SignInPrompt({super.key});

  @override
  Widget build(BuildContext context) => Center(
        child: Padding(
          padding: const EdgeInsets.all(28),
          child: Column(mainAxisSize: MainAxisSize.min, children: [
            const Icon(Icons.lock_person_outlined, size: 48, color: Brand.burgundy),
            const SizedBox(height: 14),
            Text(tr(context, 'auth.login_needed'), style: Theme.of(context).textTheme.titleLarge, textAlign: TextAlign.center),
            const SizedBox(height: 8),
            Text(tr(context, 'auth.login_needed_text'), textAlign: TextAlign.center, style: const TextStyle(color: Brand.muted)),
            const SizedBox(height: 18),
            FilledButton(onPressed: () => ensureSignedIn(context), child: Text(wt(context, 'nav.login'))),
          ]),
        ),
      );
}

/// Opens the sign-in screen when needed. Returns true once a guest is signed in.
Future<bool> ensureSignedIn(BuildContext context) async {
  if (Api.isLoggedIn) return true;
  await Navigator.push(context, MaterialPageRoute(builder: (_) => const LoginScreen(popOnSuccess: true)));
  return Api.isLoggedIn;
}

/// Open a phone number, an email, a map or a web page in the right app.
Future<void> openLink(BuildContext context, Uri uri) async {
  final messenger = ScaffoldMessenger.of(context);
  final failed = tr(context, 'error.open_link');
  try {
    if (await launchUrl(uri, mode: LaunchMode.externalApplication)) return;
  } catch (_) {}
  messenger.showSnackBar(SnackBar(content: Text(failed)));
}

/// Material icons for the website's service and amenity keys.
IconData serviceIcon(String key) => switch (key) {
      'wifi' => Icons.wifi,
      'room_service' => Icons.room_service_outlined,
      'restaurant' => Icons.restaurant,
      'reception' => Icons.support_agent,
      'housekeeping' => Icons.cleaning_services_outlined,
      'digital_key' => Icons.qr_code_2,
      'unified_bill' => Icons.receipt_long_outlined,
      'allergy' => Icons.health_and_safety_outlined,
      'mobile_app' => Icons.smartphone,
      'breakfast' => Icons.free_breakfast_outlined,
      'parking' => Icons.local_parking,
      'pool' => Icons.pool,
      'airport' => Icons.flight,
      'laundry' => Icons.local_laundry_service_outlined,
      _ => Icons.star_outline,
    };

IconData amenityIcon(String key) => switch (key) {
      'wifi' => Icons.wifi,
      'tv' => Icons.tv,
      'single_bed' => Icons.single_bed_outlined,
      'double_bed' => Icons.bed_outlined,
      'balcony' => Icons.balcony_outlined,
      'city_view' => Icons.location_city,
      'sea_view' => Icons.waves,
      'two_bedrooms' => Icons.bedroom_parent_outlined,
      'living_room' => Icons.weekend_outlined,
      'jacuzzi' => Icons.hot_tub_outlined,
      'room_service' => Icons.room_service_outlined,
      'digital_key' => Icons.qr_code_2,
      _ => Icons.check_circle_outline,
    };

/// Status colour for bookings and reservations.
Color statusColor(String s) => switch (s) {
      'confirmed' => Brand.burgundy,
      'checked_in' || 'ready' || 'delivered' => Brand.success,
      'pending' || 'new' || 'preparing' => const Color(0xFF9A6B1F),
      'checked_out' => Brand.muted,
      _ => Brand.danger,
    };
