import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config.dart';
import 'l10n.dart';
import 'strings.dart';

/// The website's own dictionaries (/i18n/{lang}.json), so the app shows
/// exactly the same texts as the website. A copy is kept on the phone and
/// refreshed from the server whenever possible.
class WebDict extends ChangeNotifier {
  WebDict._();
  static final instance = WebDict._();

  final Map<String, Map<String, String>> _dicts = {};

  Future<void> load(String lang) async {
    final prefs = await SharedPreferences.getInstance();
    final cached = prefs.getString('webdict_$lang');
    if (cached != null && !_dicts.containsKey(lang)) {
      _dicts[lang] = Map<String, String>.from(jsonDecode(cached));
      notifyListeners();
    }
    try {
      final res = await http
          .get(Uri.parse('${Config.siteRoot}/i18n/$lang.json'))
          .timeout(const Duration(seconds: 10));
      if (res.statusCode == 200) {
        final body = utf8.decode(res.bodyBytes);
        _dicts[lang] = Map<String, String>.from(jsonDecode(body));
        await prefs.setString('webdict_$lang', body);
        notifyListeners();
      }
    } catch (_) {
      // Offline: keep the cached copy.
    }
  }

  String? lookup(String lang, String key) => _dicts[lang]?[key];
}

/// Makes every widget that shows website texts rebuild when they arrive.
class WebDictScope extends InheritedNotifier<WebDict> {
  WebDictScope({super.key, required super.child}) : super(notifier: WebDict.instance);
}

/// Translate a website key (Laravel style `:param` placeholders).
/// Falls back to the app's own dictionary, then to an empty string.
String wt(BuildContext context, String key, [Map<String, Object?> params = const {}]) {
  context.dependOnInheritedWidgetOfExactType<WebDictScope>();
  final code = Localizations.localeOf(context).languageCode;
  var text = WebDict.instance.lookup(code, key) ?? (kStrings.containsKey(key) ? trFor(code, key) : '');
  final names = params.keys.toList()..sort((a, b) => b.length.compareTo(a.length));
  for (final k in names) {
    text = text.replaceAll(':$k', '${params[k]}');
  }
  return text;
}
