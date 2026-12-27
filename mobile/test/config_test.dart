import 'package:flutter_test/flutter_test.dart';
import 'package:smart_stay_app/config.dart';

void main() {
  test('server address accepts an IP, IP:port or a full URL', () {
    expect(Config.normalize('192.168.43.79'), 'http://192.168.43.79:8000/api');
    expect(Config.normalize(' 192.168.43.79:9000 '), 'http://192.168.43.79:9000/api');
    expect(Config.normalize('http://192.168.43.79:8000/api/'), 'http://192.168.43.79:8000/api');
    expect(Config.normalize('https://hotel.example.com'), 'https://hotel.example.com/api');
    expect(Config.normalize(''), isNull);
    expect(Config.normalize('http://'), isNull);
  });
}
