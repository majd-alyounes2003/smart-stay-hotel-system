import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';

/// Address of the Laravel server.
/// - Flutter web (Chrome): 127.0.0.1
/// - Android emulator: 10.0.2.2 (the host computer, seen from the emulator)
/// - Real phone: your computer's IP on the same network, e.g. 192.168.1.5
///
/// The default can be set at build time
/// (flutter build apk --dart-define=API_URL=http://192.168.1.5:8000/api),
/// and the guest can change it in the app (login screen → server address),
/// which is handy when the computer's IP changes.
class Config {
  static const _override = String.fromEnvironment('API_URL');
  static const _prefKey = 'server_url';
  static String? _saved;

  static String get defaultUrl {
    if (_override.isNotEmpty) return _override;
    if (kIsWeb) return 'http://127.0.0.1:8000/api';
    return 'http://10.0.2.2:8000/api';
  }

  static String get baseUrl => _saved ?? defaultUrl;

  /// The website itself (the API address without "/api").
  static String get siteRoot => baseUrl.replaceAll(RegExp(r'/api/?$'), '');

  static Future<void> load() async {
    final prefs = await SharedPreferences.getInstance();
    _saved = prefs.getString(_prefKey);
  }

  /// Accepts "192.168.43.79", "192.168.43.79:8000" or a full URL.
  /// Returns false when the text is not a usable address.
  static Future<bool> save(String input) async {
    final url = normalize(input);
    if (url == null) return false;
    _saved = url;
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_prefKey, url);
    return true;
  }

  static String? normalize(String input) {
    var s = input.trim();
    if (s.isEmpty) return null;
    if (!s.startsWith('http://') && !s.startsWith('https://')) s = 'http://$s';
    final uri = Uri.tryParse(s);
    if (uri == null || uri.host.isEmpty) return null;
    final port = uri.hasPort ? uri.port : (uri.scheme == 'http' ? 8000 : 443);
    var path = uri.path.replaceAll(RegExp(r'/+$'), '');
    if (!path.endsWith('/api')) path = '$path/api';
    return Uri(scheme: uri.scheme, host: uri.host, port: port, path: path).toString();
  }

  /// Short form shown to the guest, e.g. "192.168.43.79:8000".
  static String get display {
    final uri = Uri.parse(baseUrl);
    return uri.hasPort ? '${uri.host}:${uri.port}' : uri.host;
  }
}
