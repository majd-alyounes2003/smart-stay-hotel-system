import 'package:flutter/foundation.dart';
import '../l10n/web_dict.dart';
import 'api.dart';

/// Hotel details shared by every screen (contact, hours, services, gallery).
/// Loaded from /api/info in the current language.
class Hotel extends ChangeNotifier {
  Hotel._();
  static final instance = Hotel._();

  Map<String, dynamic>? data;
  bool failed = false;

  Future<void> load() async {
    try {
      data = Map<String, dynamic>.from(await Api.get('/info'));
      failed = false;
    } catch (_) {
      failed = data == null;
    }
    notifyListeners();
  }

  String get name => (data?['name'] ?? 'Smart Stay').toString();
  Map<String, dynamic> get contact => Map<String, dynamic>.from(data?['contact'] ?? {});
  Map<String, dynamic> get restaurant => Map<String, dynamic>.from(data?['restaurant'] ?? {});
  Map<String, dynamic> get images => Map<String, dynamic>.from(data?['images'] ?? {});
  Map<String, dynamic> get stats => Map<String, dynamic>.from(data?['stats'] ?? {});
  Map<String, dynamic> get social => data?['social'] is Map ? Map<String, dynamic>.from(data!['social']) : {};
  List<String> get services => List<String>.from(data?['services'] ?? const []);
  List<Map<String, dynamic>> get gallery =>
      [for (final g in (data?['gallery'] ?? const [])) Map<String, dynamic>.from(g)];
  List<String> get galleryCategories => List<String>.from(data?['gallery_categories'] ?? const []);
  List<String> get slots => List<String>.from(restaurant['slots'] ?? const []);
  String get address => (data?['address'] ?? '').toString();
  String get checkIn => (data?['check_in'] ?? '14:00').toString();
  String get checkOut => (data?['check_out'] ?? '12:00').toString();
}

/// Reload what comes from the server in the current language
/// (after a language switch or a new server address).
Future<void> refreshServerData(String lang) async {
  await Future.wait([_loadDict(lang), Hotel.instance.load()]);
}

Future<void> _loadDict(String lang) => WebDict.instance.load(lang);
