import 'dart:async';
import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../l10n/web_dict.dart';
import '../services/api.dart';
import '../services/hotel.dart';
import '../theme.dart';
import '../widgets/common.dart';
import 'about_screen.dart';
import 'gallery_screen.dart';
import 'room_detail_screen.dart';
import 'services_screen.dart';
import 'shell_screen.dart';

/// Home tab: the same story as the website's home page.
class DiscoverScreen extends StatefulWidget {
  const DiscoverScreen({super.key});
  @override
  State<DiscoverScreen> createState() => _DiscoverScreenState();
}

class _DiscoverScreenState extends State<DiscoverScreen> {
  List<dynamic> _rooms = [];
  List<Map<String, dynamic>> _dishes = [];
  bool _failed = false;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    try {
      final results = await Future.wait([Api.get('/room-types'), Api.get('/menu')]);
      final items = [for (final c in results[1] as List) for (final i in c['items']) Map<String, dynamic>.from(i)];
      var featured = items.where((i) => i['is_featured'] == true).toList();
      if (featured.isEmpty) featured = items.take(3).toList();
      if (mounted) setState(() { _rooms = results[0] as List; _dishes = featured; _failed = false; });
    } catch (_) {
      if (mounted) setState(() => _failed = true);
    }
    if (Hotel.instance.data == null) await Hotel.instance.load();
  }

  @override
  Widget build(BuildContext context) {
    return ListenableBuilder(
      listenable: Hotel.instance,
      builder: (context, _) {
        final hotel = Hotel.instance;
        if (_failed && hotel.data == null) {
          return Scaffold(body: SafeArea(child: ErrorRetry(onRetry: () { setState(() => _failed = false); _load(); })));
        }
        return Scaffold(
          body: RefreshIndicator(
            onRefresh: () async { await Future.wait([_load(), hotel.load()]); },
            child: ListView(padding: EdgeInsets.zero, children: [
              _Hero(images: List<String>.from(hotel.images['hero'] ?? const [])),
              _intro(context, hotel),
              _stats(context, hotel),
              _rooms_(context),
              _dining(context),
              _services(context, hotel),
              _gallery(context, hotel),
              _cta(context),
              const SizedBox(height: 24),
            ]),
          ),
        );
      },
    );
  }

  Widget _section({required Widget child, Color? color, EdgeInsets padding = const EdgeInsets.fromLTRB(20, 32, 20, 8)}) =>
      Container(color: color, padding: padding, child: child);

  Widget _intro(BuildContext context, Hotel hotel) => _section(
        child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
          SectionHeading(eyebrow: wt(context, 'home.intro.eyebrow'), title: wt(context, 'home.intro.title')),
          Para(wt(context, 'home.intro.p1', {'hotel': hotel.name})),
          Para(wt(context, 'home.intro.p2')),
          const SizedBox(height: 8),
          TextButton.icon(
            onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const AboutScreen())),
            icon: const Icon(Icons.arrow_forward, size: 18),
            label: Text(wt(context, 'home.intro.more')),
          ),
        ]),
      );

  Widget _stats(BuildContext context, Hotel hotel) {
    final s = hotel.stats;
    if (s.isEmpty) return const SizedBox.shrink();
    Widget stat(Object? n, String key) => Expanded(
          child: Column(children: [
            Text('${n ?? ''}', style: Theme.of(context).textTheme.headlineMedium?.copyWith(color: Brand.burgundy)),
            Text(wt(context, key), textAlign: TextAlign.center, style: const TextStyle(color: Brand.muted, fontSize: 12)),
          ]),
        );
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 12),
      child: Row(children: [stat(s['rooms'], 'stats.rooms'), stat(s['room_types'], 'stats.room_types'), stat(s['dishes'], 'stats.dishes')]),
    );
  }

  Widget _rooms_(BuildContext context) => _section(
        color: Brand.sand.withValues(alpha: .45),
        padding: const EdgeInsets.fromLTRB(0, 32, 0, 24),
        child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20),
            child: SectionHeading(eyebrow: wt(context, 'home.rooms.eyebrow'), title: wt(context, 'home.rooms.title'), text: wt(context, 'home.rooms.text')),
          ),
          const SizedBox(height: 16),
          SizedBox(
            height: 290,
            child: ListView.separated(
              scrollDirection: Axis.horizontal,
              padding: const EdgeInsets.symmetric(horizontal: 20),
              itemCount: _rooms.length,
              separatorBuilder: (_, __) => const SizedBox(width: 14),
              itemBuilder: (_, i) => SizedBox(width: 250, child: RoomCard(room: Map<String, dynamic>.from(_rooms[i]), compact: true)),
            ),
          ),
          Padding(
            padding: const EdgeInsets.fromLTRB(20, 12, 20, 0),
            child: OutlinedButton(onPressed: () => ShellScreen.tab.value = ShellScreen.rooms, child: Text(wt(context, 'home.rooms.all'))),
          ),
        ]),
      );

  Widget _dining(BuildContext context) => _section(
        color: Brand.deepBurgundy,
        padding: const EdgeInsets.fromLTRB(20, 32, 20, 28),
        child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
          SectionHeading(eyebrow: wt(context, 'home.dining.eyebrow'), title: wt(context, 'home.dining.title'), text: wt(context, 'home.dining.text'), light: true),
          const SizedBox(height: 16),
          for (final d in _dishes)
            Padding(
              padding: const EdgeInsets.only(bottom: 10),
              child: Row(children: [
                ClipRRect(borderRadius: BorderRadius.circular(10), child: BrandImage(d['image_url'], width: 64, height: 64, icon: Icons.restaurant)),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                    Text(trField(context, d, 'name'), style: Theme.of(context).textTheme.titleMedium?.copyWith(color: Brand.cream)),
                    Text(trField(context, d, 'description'), maxLines: 2, overflow: TextOverflow.ellipsis, style: const TextStyle(color: Brand.sand, fontSize: 12)),
                  ]),
                ),
                Text(money(d['price'], decimals: 0), style: const TextStyle(color: Brand.beige, fontWeight: FontWeight.w700)),
              ]),
            ),
          const SizedBox(height: 8),
          Wrap(spacing: 10, runSpacing: 10, children: [
            FilledButton(
              style: FilledButton.styleFrom(backgroundColor: Brand.cream, foregroundColor: Brand.deepBurgundy),
              onPressed: () => ShellScreen.tab.value = ShellScreen.restaurant,
              child: Text(wt(context, 'home.dining.menu')),
            ),
            OutlinedButton(
              style: OutlinedButton.styleFrom(foregroundColor: Brand.cream, side: const BorderSide(color: Brand.beige)),
              onPressed: () => ShellScreen.tab.value = ShellScreen.restaurant,
              child: Text(wt(context, 'nav.reserve_table')),
            ),
          ]),
        ]),
      );

  Widget _services(BuildContext context, Hotel hotel) => _section(
        child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
          SectionHeading(eyebrow: wt(context, 'home.services.eyebrow'), title: wt(context, 'home.services.title'), text: wt(context, 'home.services.text')),
          const SizedBox(height: 16),
          GridView.count(
            crossAxisCount: 3,
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            mainAxisSpacing: 10,
            crossAxisSpacing: 10,
            childAspectRatio: .95,
            children: [
              for (final key in hotel.services.take(6))
                Container(
                  padding: const EdgeInsets.all(8),
                  decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(12), border: Border.all(color: Brand.sand)),
                  child: Column(mainAxisAlignment: MainAxisAlignment.center, children: [
                    Icon(serviceIcon(key), color: Brand.burgundy),
                    const SizedBox(height: 8),
                    Text(wt(context, 'service.$key.title'), textAlign: TextAlign.center, maxLines: 2, overflow: TextOverflow.ellipsis,
                        style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600)),
                  ]),
                ),
            ],
          ),
          const SizedBox(height: 8),
          TextButton.icon(
            onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const ServicesScreen())),
            icon: const Icon(Icons.arrow_forward, size: 18),
            label: Text(wt(context, 'home.services.all')),
          ),
        ]),
      );

  Widget _gallery(BuildContext context, Hotel hotel) {
    final photos = hotel.gallery.take(6).toList();
    if (photos.isEmpty) return const SizedBox.shrink();
    return _section(
      padding: const EdgeInsets.fromLTRB(0, 24, 0, 8),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: 20),
          child: SectionHeading(eyebrow: wt(context, 'home.gallery.eyebrow'), title: wt(context, 'home.gallery.title')),
        ),
        const SizedBox(height: 14),
        SizedBox(
          height: 120,
          child: ListView.separated(
            scrollDirection: Axis.horizontal,
            padding: const EdgeInsets.symmetric(horizontal: 20),
            itemCount: photos.length,
            separatorBuilder: (_, __) => const SizedBox(width: 10),
            itemBuilder: (_, i) => GestureDetector(
              onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => GalleryViewer(photos: photos, initial: i))),
              child: ClipRRect(borderRadius: BorderRadius.circular(12), child: BrandImage(photos[i]['thumb'], width: 150, height: 120)),
            ),
          ),
        ),
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: 12),
          child: TextButton.icon(
            onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const GalleryScreen())),
            icon: const Icon(Icons.arrow_forward, size: 18),
            label: Text(wt(context, 'common.view_all')),
          ),
        ),
      ]),
    );
  }

  Widget _cta(BuildContext context) => Container(
        margin: const EdgeInsets.fromLTRB(20, 16, 20, 0),
        padding: const EdgeInsets.all(22),
        decoration: BoxDecoration(
          gradient: const LinearGradient(colors: [Brand.burgundy, Brand.deepBurgundy]),
          borderRadius: BorderRadius.circular(16),
        ),
        child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
          SectionHeading(eyebrow: wt(context, 'home.cta.eyebrow'), title: wt(context, 'home.cta.title'), text: wt(context, 'home.cta.text'), light: true),
          const SizedBox(height: 16),
          FilledButton(
            style: FilledButton.styleFrom(backgroundColor: Brand.cream, foregroundColor: Brand.deepBurgundy),
            onPressed: () => ShellScreen.tab.value = ShellScreen.rooms,
            child: Text(wt(context, 'nav.book_now')),
          ),
        ]),
      );
}

/// Full-width photo slider with the hotel's welcome, as on the website.
class _Hero extends StatefulWidget {
  const _Hero({required this.images});
  final List<String> images;
  @override
  State<_Hero> createState() => _HeroState();
}

class _HeroState extends State<_Hero> {
  final _page = PageController();
  int _index = 0;
  Timer? _timer;

  @override
  void initState() {
    super.initState();
    _timer = Timer.periodic(const Duration(seconds: 6), (_) {
      if (!mounted || widget.images.length < 2 || !_page.hasClients) return;
      _page.animateToPage((_index + 1) % widget.images.length, duration: const Duration(milliseconds: 900), curve: Curves.easeInOut);
    });
  }

  @override
  void dispose() {
    _timer?.cancel();
    _page.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final t = Theme.of(context).textTheme;
    final height = MediaQuery.of(context).size.height * .62;
    final images = widget.images.isEmpty ? <String?>[null] : widget.images;
    return SizedBox(
      height: height.clamp(420, 620),
      child: Stack(fit: StackFit.expand, children: [
        PageView.builder(
          controller: _page,
          itemCount: images.length,
          onPageChanged: (i) => setState(() => _index = i),
          itemBuilder: (_, i) => BrandImage(images[i], width: double.infinity, height: double.infinity),
        ),
        const IgnorePointer(
          child: DecoratedBox(
            decoration: BoxDecoration(
              gradient: LinearGradient(
                begin: Alignment.topCenter,
                end: Alignment.bottomCenter,
                colors: [Color(0x8842121D), Color(0x5542121D), Color(0xF242121D)],
              ),
            ),
          ),
        ),
        SafeArea(
          child: Padding(
            padding: const EdgeInsets.fromLTRB(22, 8, 22, 26),
            child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
              Row(children: [
                Container(
                  width: 40, height: 40,
                  alignment: Alignment.center,
                  decoration: BoxDecoration(shape: BoxShape.circle, border: Border.all(color: Brand.beige)),
                  child: Text('S', style: t.titleLarge?.copyWith(color: Brand.cream)),
                ),
                const SizedBox(width: 10),
                Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                  Text(Hotel.instance.name, style: t.titleLarge?.copyWith(color: Brand.cream, letterSpacing: 1)),
                  Text(wt(context, 'brand.tagline'), style: const TextStyle(color: Brand.beige, fontSize: 11)),
                ]),
                const Spacer(),
                const LanguageButton(color: Brand.cream),
              ]),
              const Spacer(),
              Eyebrow(wt(context, 'home.hero.eyebrow'), color: Brand.beige),
              const SizedBox(height: 10),
              Text(wt(context, 'home.hero.title'), style: t.headlineLarge?.copyWith(color: Brand.cream, height: 1.15)),
              const SizedBox(height: 10),
              Text(wt(context, 'home.hero.lead', {'hotel': Hotel.instance.name}), style: t.bodyMedium?.copyWith(color: Brand.sand, height: 1.6)),
              const SizedBox(height: 18),
              Row(children: [
                Expanded(
                  child: FilledButton.icon(
                    style: FilledButton.styleFrom(backgroundColor: Brand.cream, foregroundColor: Brand.deepBurgundy),
                    onPressed: () => ShellScreen.tab.value = ShellScreen.rooms,
                    icon: const Icon(Icons.event_available, size: 18),
                    label: Text(wt(context, 'home.hero.book'), overflow: TextOverflow.ellipsis),
                  ),
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: OutlinedButton.icon(
                    style: OutlinedButton.styleFrom(foregroundColor: Brand.cream, side: const BorderSide(color: Brand.beige)),
                    onPressed: () => ShellScreen.tab.value = ShellScreen.restaurant,
                    icon: const Icon(Icons.restaurant, size: 18),
                    label: Text(wt(context, 'home.hero.restaurant'), overflow: TextOverflow.ellipsis),
                  ),
                ),
              ]),
              const SizedBox(height: 16),
              Row(mainAxisAlignment: MainAxisAlignment.center, children: [
                for (var i = 0; i < images.length; i++)
                  AnimatedContainer(
                    duration: const Duration(milliseconds: 300),
                    margin: const EdgeInsets.symmetric(horizontal: 3),
                    width: i == _index ? 28 : 16,
                    height: 3,
                    decoration: BoxDecoration(color: i == _index ? Brand.cream : Brand.cream.withValues(alpha: .35), borderRadius: BorderRadius.circular(2)),
                  ),
              ]),
            ]),
          ),
        ),
      ]),
    );
  }
}
