import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

/// Smart Stay brand colours (shared with the website).
class Brand {
  static const burgundy = Color(0xFF641E2B);
  static const deepBurgundy = Color(0xFF42121D);
  static const cream = Color(0xFFF7F1E7);
  static const beige = Color(0xFFD8C3A5);
  static const sand = Color(0xFFE8DCCB);
  static const ink = Color(0xFF2B1A1D);
  static const muted = Color(0xFF7A6A66);
  static const success = Color(0xFF3F7D5A);
  static const danger = Color(0xFFB3261E);
}

/// Body and display fonts per language, matching the website:
/// Arabic: Tajawal + Amiri, English: Jost + Cormorant Garamond, Persian: Vazirmatn.
TextTheme _textTheme(String lang, TextTheme base) {
  final body = switch (lang) {
    'en' => GoogleFonts.jostTextTheme(base),
    'fa' => GoogleFonts.vazirmatnTextTheme(base),
    _ => GoogleFonts.tajawalTextTheme(base),
  };
  TextStyle? display(TextStyle? s) => switch (lang) {
        'en' => GoogleFonts.cormorantGaramond(textStyle: s, fontWeight: FontWeight.w600),
        'fa' => GoogleFonts.vazirmatn(textStyle: s, fontWeight: FontWeight.w600),
        _ => GoogleFonts.amiri(textStyle: s, fontWeight: FontWeight.w700),
      };
  return body.copyWith(
    displaySmall: display(body.displaySmall),
    headlineLarge: display(body.headlineLarge),
    headlineMedium: display(body.headlineMedium),
    headlineSmall: display(body.headlineSmall),
    titleLarge: display(body.titleLarge),
  ).apply(bodyColor: Brand.ink, displayColor: Brand.deepBurgundy);
}

ThemeData buildTheme(String lang) {
  final scheme = ColorScheme.fromSeed(
    seedColor: Brand.burgundy,
    primary: Brand.burgundy,
    onPrimary: Colors.white,
    secondary: Brand.beige,
    onSecondary: Brand.deepBurgundy,
    surface: Colors.white,
    onSurface: Brand.ink,
    error: Brand.danger,
  );
  final base = ThemeData(useMaterial3: true, colorScheme: scheme);
  final text = _textTheme(lang, base.textTheme);
  final shape = RoundedRectangleBorder(borderRadius: BorderRadius.circular(10));

  return base.copyWith(
    scaffoldBackgroundColor: Brand.cream,
    textTheme: text,
    // Tabs sit on the dark burgundy app bar.
    tabBarTheme: TabBarThemeData(
      labelColor: Brand.cream,
      unselectedLabelColor: Brand.beige.withValues(alpha: .75),
      indicatorColor: Brand.beige,
      dividerColor: Colors.transparent,
      labelStyle: text.labelLarge?.copyWith(fontWeight: FontWeight.w600),
    ),
    appBarTheme: AppBarTheme(
      backgroundColor: Brand.deepBurgundy,
      foregroundColor: Brand.cream,
      centerTitle: true,
      elevation: 0,
      titleTextStyle: text.titleLarge?.copyWith(color: Brand.cream, fontSize: 22),
    ),
    cardTheme: CardThemeData(
      color: Colors.white,
      elevation: 0,
      margin: const EdgeInsets.symmetric(vertical: 6),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(14),
        side: const BorderSide(color: Brand.sand),
      ),
    ),
    filledButtonTheme: FilledButtonThemeData(
      style: FilledButton.styleFrom(
        backgroundColor: Brand.burgundy,
        foregroundColor: Colors.white,
        minimumSize: const Size(64, 50),
        shape: shape,
        textStyle: text.labelLarge?.copyWith(fontWeight: FontWeight.w600, letterSpacing: .5),
      ),
    ),
    outlinedButtonTheme: OutlinedButtonThemeData(
      style: OutlinedButton.styleFrom(
        foregroundColor: Brand.burgundy,
        minimumSize: const Size(64, 48),
        side: const BorderSide(color: Brand.burgundy),
        shape: shape,
      ),
    ),
    textButtonTheme: TextButtonThemeData(style: TextButton.styleFrom(foregroundColor: Brand.burgundy)),
    inputDecorationTheme: InputDecorationTheme(
      filled: true,
      fillColor: Colors.white,
      labelStyle: const TextStyle(color: Brand.muted),
      floatingLabelStyle: const TextStyle(color: Brand.burgundy),
      border: OutlineInputBorder(borderRadius: BorderRadius.circular(10), borderSide: const BorderSide(color: Brand.sand)),
      enabledBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(10), borderSide: const BorderSide(color: Brand.sand)),
      focusedBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(10), borderSide: const BorderSide(color: Brand.burgundy, width: 1.4)),
    ),
    chipTheme: base.chipTheme.copyWith(
      backgroundColor: Brand.sand,
      side: BorderSide.none,
      labelStyle: text.labelMedium?.copyWith(color: Brand.deepBurgundy, fontWeight: FontWeight.w600),
      shape: const StadiumBorder(),
    ),
    navigationBarTheme: NavigationBarThemeData(
      backgroundColor: Colors.white,
      indicatorColor: Brand.sand,
      surfaceTintColor: Colors.transparent,
      iconTheme: WidgetStateProperty.resolveWith((s) => IconThemeData(
            color: s.contains(WidgetState.selected) ? Brand.burgundy : Brand.muted,
          )),
      labelTextStyle: WidgetStateProperty.resolveWith((s) => text.labelSmall?.copyWith(
            color: s.contains(WidgetState.selected) ? Brand.burgundy : Brand.muted,
            fontWeight: s.contains(WidgetState.selected) ? FontWeight.w700 : FontWeight.w500,
          )),
    ),
    floatingActionButtonTheme: const FloatingActionButtonThemeData(
      backgroundColor: Brand.burgundy,
      foregroundColor: Colors.white,
    ),
    segmentedButtonTheme: SegmentedButtonThemeData(
      style: ButtonStyle(
        backgroundColor: WidgetStateProperty.resolveWith((s) => s.contains(WidgetState.selected) ? Brand.burgundy : Colors.white),
        foregroundColor: WidgetStateProperty.resolveWith((s) => s.contains(WidgetState.selected) ? Colors.white : Brand.deepBurgundy),
      ),
    ),
    snackBarTheme: const SnackBarThemeData(backgroundColor: Brand.deepBurgundy, behavior: SnackBarBehavior.floating),
    dividerTheme: const DividerThemeData(color: Brand.sand),
    progressIndicatorTheme: const ProgressIndicatorThemeData(color: Brand.burgundy, linearTrackColor: Brand.sand),
  );
}

/// Small burgundy status pill.
class StatusChip extends StatelessWidget {
  const StatusChip(this.label, {super.key, this.color = Brand.burgundy});
  final String label;
  final Color color;

  @override
  Widget build(BuildContext context) => Container(
        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
        decoration: BoxDecoration(color: color.withValues(alpha: .1), borderRadius: BorderRadius.circular(20)),
        child: Text(label, style: TextStyle(color: color, fontWeight: FontWeight.w600, fontSize: 12)),
      );
}

/// Image with a branded placeholder when it cannot load.
class BrandImage extends StatelessWidget {
  const BrandImage(this.url, {super.key, this.height, this.width, this.icon = Icons.image_outlined});
  final String? url;
  final double? height;
  final double? width;
  final IconData icon;

  @override
  Widget build(BuildContext context) {
    final placeholder = Container(
      height: height,
      width: width,
      decoration: const BoxDecoration(
        gradient: LinearGradient(colors: [Brand.burgundy, Brand.deepBurgundy], begin: Alignment.topLeft, end: Alignment.bottomRight),
      ),
      child: Icon(icon, color: Brand.beige.withValues(alpha: .6), size: (height ?? 56) / 3),
    );
    if (url == null || url!.isEmpty) return placeholder;
    return Image.network(url!, height: height, width: width, fit: BoxFit.cover, errorBuilder: (_, __, ___) => placeholder);
  }
}
