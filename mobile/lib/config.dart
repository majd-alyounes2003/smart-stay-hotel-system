import 'package:flutter/foundation.dart';

/// عنوان السيرفر (Laravel)
/// - إذا شغّلت التطبيق على Chrome: 127.0.0.1
/// - إذا على محاكي أندرويد: 10.0.2.2 (هاد عنوان الكمبيوتر من جوّا المحاكي)
/// - إذا على موبايل حقيقي: حط IP الكمبيوتر، مثلاً 192.168.1.5
class Config {
  static String get baseUrl {
    if (kIsWeb) return 'http://127.0.0.1:8000/api';
    return 'http://10.0.2.2:8000/api';
  }
}
