import 'dart:convert';
import 'package:crypto/crypto.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:local_auth/local_auth.dart';

class AdminAuthService {
  static const _storage = FlutterSecureStorage();
  static const _keyHash = 'admin_pw_hash';
  static const _keySalt = 'admin_pw_salt';
  static const _keyToken = 'admin_token';

  static String _hash(String pw, String salt) {
    final bytes = utf8.encode(pw + salt);
    return sha256.convert(bytes).toString();
  }

  static Future<void> setPassword(String pw) async {
    final salt = _randomSalt();
    final hash = _hash(pw, salt);
    await _storage.write(key: _keyHash, value: hash);
    await _storage.write(key: _keySalt, value: salt);
  }

  static Future<bool> checkPassword(String pw) async {
    final hash = await _storage.read(key: _keyHash);
    final salt = await _storage.read(key: _keySalt);
    // No hardcoded fallback: if no password is set, access is denied.
    // First-time setup must go through setPassword().
    if (hash == null || salt == null) return false;
    return _hash(pw, salt) == hash;
  }

  /// Returns true if the password meets minimum requirements:
  /// at least 8 characters and at least one digit.
  static bool isPasswordStrong(String pw) {
    if (pw.length < 8) return false;
    return pw.contains(RegExp(r'\d'));
  }

  static Future<bool> hasPassword() async {
    return await _storage.containsKey(key: _keyHash);
  }

  static Future<void> setLoggedIn() async {
    final token = _randomToken();
    await _storage.write(key: _keyToken, value: token);
  }

  static Future<bool> isLoggedIn() async {
    return await _storage.containsKey(key: _keyToken);
  }

  static Future<void> logout() async {
    await _storage.delete(key: _keyToken);
  }

  static Future<bool> canUseBiometric() async {
    final auth = LocalAuthentication();
    final avail = await auth.canCheckBiometrics;
    if (!avail) return false;
    try {
      return await auth.isDeviceSupported();
    } catch (_) {
      return false;
    }
  }

  static Future<bool> authenticateBiometric() async {
    final auth = LocalAuthentication();
    try {
      return await auth.authenticate(
        localizedReason: 'Sblocca admin con impronta o Face ID',
        options: const AuthenticationOptions(biometricOnly: true, stickyAuth: true),
      );
    } catch (_) {
      return false;
    }
  }

  /// Validates a video URL: must be https and from youtube.com or youtu.be.
  /// Empty string is allowed (means no video configured).
  static bool isValidUrl(String url) {
    if (url.isEmpty) return true;
    final uri = Uri.tryParse(url);
    if (uri == null) return false;
    if (uri.scheme != 'https') return false;
    final host = uri.host.toLowerCase();
    return host == 'youtube.com' ||
        host == 'www.youtube.com' ||
        host == 'youtu.be' ||
        host == 'm.youtube.com';
  }

  static String _randomSalt() {
    final r = List<int>.generate(16, (_) => DateTime.now().microsecondsSinceEpoch % 256);
    return base64Encode(r);
  }

  static String _randomToken() {
    final r = List<int>.generate(32, (_) => DateTime.now().microsecondsSinceEpoch % 256);
    return sha256.convert(r).toString();
  }
}
