import 'package:flutter/foundation.dart';

/// Address of the Laravel server.
/// - Flutter web (Chrome): 127.0.0.1
/// - Android emulator: 10.0.2.2 (the host computer, seen from the emulator)
/// - Real phone: your computer's IP on the same network, e.g. 192.168.1.5
/// Override at build time: flutter run --dart-define=API_URL=https://example.com/api
class Config {
  static const _override = String.fromEnvironment('API_URL');

  static String get baseUrl {
    if (_override.isNotEmpty) return _override;
    if (kIsWeb) return 'http://127.0.0.1:8000/api';
    return 'http://10.0.2.2:8000/api';
  }
}
