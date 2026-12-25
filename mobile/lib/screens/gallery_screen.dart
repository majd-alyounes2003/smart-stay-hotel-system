import 'package:flutter/material.dart';
import '../l10n/l10n.dart';
import '../l10n/web_dict.dart';
import '../services/hotel.dart';
import '../theme.dart';
import '../widgets/common.dart';

/// Photo gallery with the website's categories and a full-screen viewer.
class GalleryScreen extends StatefulWidget {
  const GalleryScreen({super.key});
  @override
  State<GalleryScreen> createState() => _GalleryScreenState();
}

class _GalleryScreenState extends State<GalleryScreen> {
  String? _category; // null = all

  @override
  Widget build(BuildContext context) {
    return ListenableBuilder(
      listenable: Hotel.instance,
      builder: (context, _) {
        final hotel = Hotel.instance;
        final photos = hotel.gallery.where((p) => _category == null || p['category'] == _category).toList();
        return Scaffold(
          appBar: AppBar(title: Text(wt(context, 'nav.gallery')), actions: const [LanguageButton()]),
          body: CustomScrollView(slivers: [
            SliverToBoxAdapter(
              child: Padding(
                padding: const EdgeInsets.fromLTRB(16, 20, 16, 4),
                child: SectionHeading(eyebrow: wt(context, 'gallery.eyebrow'), title: wt(context, 'gallery.title'), text: wt(context, 'gallery.subtitle')),
              ),
            ),
            SliverToBoxAdapter(
              child: SizedBox(
                height: 54,
                child: ListView(
                  scrollDirection: Axis.horizontal,
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                  children: [
                    for (final c in [null, ...hotel.galleryCategories])
                      Padding(
                        padding: const EdgeInsetsDirectional.only(end: 8),
                        child: ChoiceChip(
                          label: Text(wt(context, 'gallery.cat.${c ?? 'all'}')),
                          selected: _category == c,
                          onSelected: (_) => setState(() => _category = c),
                        ),
                      ),
                  ],
                ),
              ),
            ),
            SliverPadding(
              padding: const EdgeInsets.fromLTRB(12, 4, 12, 24),
              sliver: SliverGrid.count(
                crossAxisCount: 2,
                mainAxisSpacing: 10,
                crossAxisSpacing: 10,
                children: [
                  for (final (i, p) in photos.indexed)
                    GestureDetector(
                      onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => GalleryViewer(photos: photos, initial: i))),
                      child: ClipRRect(
                        borderRadius: BorderRadius.circular(12),
                        child: Stack(fit: StackFit.expand, children: [
                          BrandImage(p['thumb']),
                          Align(
                            alignment: Alignment.bottomCenter,
                            child: Container(
                              width: double.infinity,
                              padding: const EdgeInsets.fromLTRB(10, 18, 10, 8),
                              decoration: const BoxDecoration(
                                gradient: LinearGradient(begin: Alignment.topCenter, end: Alignment.bottomCenter, colors: [Color(0x0042121D), Color(0xCC42121D)]),
                              ),
                              child: Text(wt(context, '${p['caption']}'), maxLines: 1, overflow: TextOverflow.ellipsis,
                                  style: const TextStyle(color: Brand.cream, fontSize: 12)),
                            ),
                          ),
                        ]),
                      ),
                    ),
                ],
              ),
            ),
          ]),
        );
      },
    );
  }
}

/// Full-screen photos: swipe, pinch to zoom.
class GalleryViewer extends StatefulWidget {
  const GalleryViewer({super.key, required this.photos, this.initial = 0});
  final List<Map<String, dynamic>> photos;
  final int initial;
  @override
  State<GalleryViewer> createState() => _GalleryViewerState();
}

class _GalleryViewerState extends State<GalleryViewer> {
  late final _page = PageController(initialPage: widget.initial);
  late int _index = widget.initial;

  @override
  void dispose() {
    _page.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final p = widget.photos[_index];
    return Scaffold(
      backgroundColor: Colors.black,
      appBar: AppBar(
        backgroundColor: Colors.black,
        foregroundColor: Colors.white,
        title: Text('${_index + 1} / ${widget.photos.length}', style: const TextStyle(color: Colors.white)),
      ),
      body: Column(children: [
        Expanded(
          child: PageView.builder(
            controller: _page,
            itemCount: widget.photos.length,
            onPageChanged: (i) => setState(() => _index = i),
            itemBuilder: (_, i) => InteractiveViewer(
              maxScale: 4,
              child: Center(
                child: Image.network(
                  widget.photos[i]['url'],
                  fit: BoxFit.contain,
                  loadingBuilder: (_, child, progress) =>
                      progress == null ? child : const Center(child: CircularProgressIndicator(color: Brand.beige)),
                  errorBuilder: (_, __, ___) => const Icon(Icons.broken_image_outlined, color: Colors.white54, size: 48),
                ),
              ),
            ),
          ),
        ),
        SafeArea(
          top: false,
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(children: [
              Text(wt(context, '${p['caption']}'), textAlign: TextAlign.center, style: const TextStyle(color: Colors.white, fontSize: 16)),
              const SizedBox(height: 4),
              Text(wt(context, 'gallery.cat.${p['category']}'), style: const TextStyle(color: Brand.beige, fontSize: 12)),
            ]),
          ),
        ),
      ]),
    );
  }
}
