import 'package:flutter_test/flutter_test.dart';
import 'package:smart_stay_app/l10n/l10n.dart';
import 'package:smart_stay_app/l10n/strings.dart';

void main() {
  test('every key has a non-empty Arabic, English and Persian text', () {
    kStrings.forEach((key, values) {
      expect(values.length, 3, reason: key);
      for (final v in values) {
        expect(v.trim(), isNotEmpty, reason: key);
      }
    });
  });

  test('placeholders are the same in every language', () {
    final re = RegExp(r'\{(\w+)\}');
    kStrings.forEach((key, values) {
      final sets = values.map((v) => re.allMatches(v).map((m) => m.group(1)).toSet()).toList();
      expect(sets[1], sets[0], reason: key);
      expect(sets[2], sets[0], reason: key);
    });
  });

  test('translates with parameters and falls back to the key', () {
    expect(trFor('en', 'common.room_n', {'number': 103}), 'Room 103');
    expect(trFor('fa', 'common.room_n', {'number': 103}), 'اتاق 103');
    expect(trFor('ar', 'nav.rooms'), 'الغرف');
    expect(trFor('en', 'missing.key'), 'missing.key');
  });
}
