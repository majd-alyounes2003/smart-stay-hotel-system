import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config.dart';
import '../l10n/l10n.dart';

/// An error returned by the server (for example a 422 validation error).
class ApiException implements Exception {
  final String message;
  final Map<String, dynamic> errors;
  final int statusCode;
  ApiException(this.message, this.statusCode, [this.errors = const {}]);

  /// The first readable error message.
  String get firstError {
    if (errors.isNotEmpty) {
      final first = errors.values.first;
      if (first is List && first.isNotEmpty) return first.first.toString();
    }
    return message;
  }

  @override
  String toString() => firstError;
}

/// Read any JSON number as a double.
double toD(dynamic v) => v is num ? v.toDouble() : double.tryParse('$v') ?? 0;

/// Every call to the Laravel API goes through this class.
class Api {
  static String? _token;
  static Map<String, dynamic>? currentUser;

  /// True while a guest is signed in; screens listen to it to refresh.
  static final session = ValueNotifier<bool>(false);

  static Future<void> loadToken() async {
    final prefs = await SharedPreferences.getInstance();
    _token = prefs.getString('token');
    session.value = _token != null;
  }

  static bool get isLoggedIn => _token != null;
  static String? get token => _token;

  static Future<void> _saveToken(String? token) async {
    _token = token;
    session.value = token != null;
    if (token == null) currentUser = null;
    final prefs = await SharedPreferences.getInstance();
    if (token == null) {
      await prefs.remove('token');
    } else {
      await prefs.setString('token', token);
    }
  }

  static Map<String, String> get _headers => {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        // The server answers (messages, labels, bill lines) in the app's language.
        'Accept-Language': AppLanguage.instance.value,
        if (_token != null) 'Authorization': 'Bearer $_token',
      };

  static Uri _uri(String path, [Map<String, String>? query]) =>
      Uri.parse('${Config.baseUrl}$path').replace(queryParameters: query);

  static dynamic _handle(http.Response res) {
    final body = res.body.isEmpty ? null : jsonDecode(utf8.decode(res.bodyBytes));
    if (res.statusCode >= 200 && res.statusCode < 300) return body;
    if (res.statusCode == 401) _saveToken(null);
    final map = body is Map<String, dynamic> ? body : <String, dynamic>{};
    throw ApiException(
      map['message']?.toString() ?? trFor(AppLanguage.instance.value, 'error.generic', {'code': res.statusCode}),
      res.statusCode,
      (map['errors'] as Map<String, dynamic>?) ?? {},
    );
  }

  // Give up after a while instead of waiting forever on an unreachable server.
  static const _timeout = Duration(seconds: 15);

  static Future<dynamic> get(String path, [Map<String, String>? query]) async =>
      _handle(await http.get(_uri(path, query), headers: _headers).timeout(_timeout));

  static Future<dynamic> post(String path, [Map<String, dynamic>? data]) async =>
      _handle(await http.post(_uri(path), headers: _headers, body: jsonEncode(data ?? {})).timeout(_timeout));

  static Future<dynamic> put(String path, Map<String, dynamic> data) async =>
      _handle(await http.put(_uri(path), headers: _headers, body: jsonEncode(data)).timeout(_timeout));

  /// True when [baseUrl] answers like our API (used by the server address dialog).
  static Future<bool> ping(String baseUrl) async {
    try {
      final res = await http
          .get(Uri.parse('$baseUrl/room-types'), headers: {'Accept': 'application/json'})
          .timeout(const Duration(seconds: 6));
      return res.statusCode == 200;
    } catch (_) {
      return false;
    }
  }

  // ===== Authentication =====
  static Future<void> login(String email, String password) async {
    final res = await post('/login', {'email': email, 'password': password});
    currentUser = res['user'];
    await _saveToken(res['token']);
  }

  static Future<void> register(Map<String, dynamic> data) async {
    final res = await post('/register', data);
    currentUser = res['user'];
    await _saveToken(res['token']);
  }

  static Future<Map<String, dynamic>> me() async {
    final res = await get('/me');
    currentUser = res['user'];
    return res;
  }

  static Future<void> logout() async {
    try {
      await post('/logout');
    } catch (_) {}
    currentUser = null;
    await _saveToken(null);
  }
}
