import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'strings.dart';

/// The three languages of the app, in the order of [kStrings] values.
const kLanguages = ['ar', 'en', 'fa'];
const kLanguageNames = {'ar': 'العربية', 'en': 'English', 'fa': 'فارسی'};

/// Holds the chosen language and remembers it between launches.
class AppLanguage extends ValueNotifier<String> {
  AppLanguage._() : super('ar');
  static final instance = AppLanguage._();

  static const _prefKey = 'locale';

  /// Saved choice, else the phone's language when we support it, else Arabic.
  Future<void> load() async {
    final prefs = await SharedPreferences.getInstance();
    final saved = prefs.getString(_prefKey);
    final device = WidgetsBinding.instance.platformDispatcher.locale.languageCode;
    value = kLanguages.contains(saved) ? saved! : (kLanguages.contains(device) ? device : 'ar');
  }

  Future<void> set(String code) async {
    if (!kLanguages.contains(code) || code == value) return;
    value = code;
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_prefKey, code);
  }

  /// Text direction of the current language (Arabic and Persian read right to left).
  bool get isRtl => value != 'en';
}

/// Translate a key for the current language.
///
/// Reading the locale from [context] makes the widget rebuild when the
/// language changes, so screens keep their state while their text updates.
String tr(BuildContext context, String key, [Map<String, Object?> params = const {}]) {
  final code = Localizations.localeOf(context).languageCode;
  return trFor(code, key, params);
}

String trFor(String code, String key, [Map<String, Object?> params = const {}]) {
  final values = kStrings[key];
  if (values == null) return key;
  var text = values[kLanguages.indexOf(code).clamp(0, 2)];
  params.forEach((k, v) => text = text.replaceAll('{$k}', '$v'));
  return text;
}

/// Pick a translated field from an API record that carries a `translations` map
/// (room types, menu categories and dishes). Arabic lives in the base field.
String trField(BuildContext context, Map<String, dynamic>? record, String field) {
  if (record == null) return '';
  final code = Localizations.localeOf(context).languageCode;
  final translations = record['translations'];
  if (code != 'ar' && translations is Map) {
    final value = (translations[code] as Map?)?[field];
    if (value is String && value.trim().isNotEmpty) return value;
  }
  return (record[field] ?? '').toString();
}

/// Arrow between two dates that follows the reading direction.
String dateArrow(BuildContext context) => Directionality.of(context) == TextDirection.rtl ? '←' : '→';

/// Format an amount in US dollars (prices on the server are in USD).
String money(dynamic v, {int decimals = 2}) {
  final n = v is num ? v.toDouble() : double.tryParse('$v') ?? 0;
  return '\$${n.toStringAsFixed(decimals)}';
}

/// Lets a screen reload server data (labels, bill lines) when the language changes.
mixin ReloadOnLanguageChange<T extends StatefulWidget> on State<T> {
  String? _lastLanguage;

  void onLanguageChanged();

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    final code = Localizations.localeOf(context).languageCode;
    if (_lastLanguage != null && _lastLanguage != code) onLanguageChanged();
    _lastLanguage = code;
  }
}

/// AR / EN / FA switcher used in app bars.
class LanguageButton extends StatelessWidget {
  const LanguageButton({super.key, this.color});
  final Color? color;

  @override
  Widget build(BuildContext context) {
    final current = Localizations.localeOf(context).languageCode;
    return PopupMenuButton<String>(
      tooltip: tr(context, 'common.language'),
      icon: Icon(Icons.translate, color: color),
      initialValue: current,
      onSelected: AppLanguage.instance.set,
      itemBuilder: (_) => [
        for (final code in kLanguages)
          CheckedPopupMenuItem(
            value: code,
            checked: code == current,
            child: Text(kLanguageNames[code]!, textDirection: code == 'en' ? TextDirection.ltr : TextDirection.rtl),
          ),
      ],
    );
  }
}

/// Keep a left-to-right value (date, code, phone) in order inside RTL text.
String ltr(Object? value) => '\u202A$value\u202C';
