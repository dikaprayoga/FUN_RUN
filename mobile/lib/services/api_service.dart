import 'dart:convert';
import 'dart:io';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class ApiService {
  static final ApiService _instance = ApiService._internal();
  factory ApiService() => _instance;
  ApiService._internal();

  static const String _defaultPort = '8001';

  // Smart default base URL
  static String get defaultBaseUrl {
    if (kIsWeb) {
      return 'http://127.0.0.1:$_defaultPort/api';
    }
    try {
      if (Platform.isAndroid) {
        // Android Emulator loopback
        return 'http://10.0.2.2:$_defaultPort/api';
      }
    } catch (_) {}
    return 'http://127.0.0.1:$_defaultPort/api';
  }

  String? _customBaseUrl;

  Future<String> get baseUrl async {
    if (_customBaseUrl != null) return _customBaseUrl!;
    final prefs = await SharedPreferences.getInstance();
    final saved = prefs.getString('custom_api_url');
    _customBaseUrl = saved ?? defaultBaseUrl;
    return _customBaseUrl!;
  }

  Future<void> setBaseUrl(String url) async {
    _customBaseUrl = url.trim();
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('custom_api_url', _customBaseUrl!);
  }

  Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('auth_token');
  }

  Future<void> saveToken(String token) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('auth_token', token);
  }

  Future<void> removeToken() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
  }

  Future<Map<String, String>> _headers({bool withAuth = true}) async {
    final map = <String, String>{
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    };
    if (withAuth) {
      final token = await getToken();
      if (token != null && token.isNotEmpty) {
        map['Authorization'] = 'Bearer $token';
      }
    }
    return map;
  }

  // --- Auth Endpoints ---

  Future<Map<String, dynamic>> login(String email, String password) async {
    final url = Uri.parse('${await baseUrl}/login');
    final res = await http.post(
      url,
      headers: await _headers(withAuth: false),
      body: jsonEncode({'email': email, 'password': password}),
    );
    final data = jsonDecode(res.body);
    if (res.statusCode == 200 && data['success'] == true) {
      final token = data['data']['token'];
      if (token != null) {
        await saveToken(token);
      }
      return data;
    } else {
      throw Exception(data['message'] ?? 'Login gagal.');
    }
  }

  Future<Map<String, dynamic>> register(
      String name, String email, String phone, String password) async {
    final url = Uri.parse('${await baseUrl}/register');
    final res = await http.post(
      url,
      headers: await _headers(withAuth: false),
      body: jsonEncode({
        'name': name,
        'email': email,
        'phone': phone,
        'password': password,
        'password_confirmation': password,
      }),
    );
    final data = jsonDecode(res.body);
    if ((res.statusCode == 200 || res.statusCode == 201) &&
        data['success'] == true) {
      final token = data['data']['token'];
      if (token != null) {
        await saveToken(token);
      }
      return data;
    } else {
      throw Exception(data['message'] ?? 'Registrasi gagal.');
    }
  }

  Future<Map<String, dynamic>> getProfile() async {
    final url = Uri.parse('${await baseUrl}/profile');
    final res = await http.get(url, headers: await _headers());
    final data = jsonDecode(res.body);
    if (res.statusCode == 200 && data['success'] == true) {
      return data['data'];
    } else {
      throw Exception(data['message'] ?? 'Gagal mengambil profil.');
    }
  }

  Future<void> logout() async {
    try {
      final url = Uri.parse('${await baseUrl}/logout');
      await http.post(url, headers: await _headers());
    } catch (_) {}
    await removeToken();
  }

  // --- Event Endpoints ---

  Future<Map<String, dynamic>> getActiveEvent() async {
    final url = Uri.parse('${await baseUrl}/event/active');
    final res = await http.get(url, headers: await _headers(withAuth: false));
    final data = jsonDecode(res.body);
    if (res.statusCode == 200 && data['success'] == true) {
      return data['data'];
    } else {
      throw Exception(data['message'] ?? 'Gagal memuat event.');
    }
  }

  // --- Order & Registration Checkout ---

  Future<Map<String, dynamic>> checkout({
    required List<Map<String, dynamic>> participants,
    String? notes,
  }) async {
    final url = Uri.parse('${await baseUrl}/orders/checkout');
    final body = jsonEncode({
      'participants': participants,
      'notes': notes,
    });
    final res = await http.post(url, headers: await _headers(), body: body);
    final data = jsonDecode(res.body);
    if ((res.statusCode == 200 || res.statusCode == 201) &&
        data['success'] == true) {
      return data['data'];
    } else {
      throw Exception(data['message'] ?? 'Gagal membuat pesanan pendaftaran.');
    }
  }

  // --- E-Tickets Endpoints ---

  Future<List<dynamic>> getMyTickets() async {
    final url = Uri.parse('${await baseUrl}/tickets');
    final res = await http.get(url, headers: await _headers());
    final data = jsonDecode(res.body);
    if (res.statusCode == 200 && data['success'] == true) {
      return data['data'] as List<dynamic>;
    } else {
      throw Exception(data['message'] ?? 'Gagal memuat tiket.');
    }
  }

  Future<Map<String, dynamic>> getTicketDetail(int id) async {
    final url = Uri.parse('${await baseUrl}/tickets/$id');
    final res = await http.get(url, headers: await _headers());
    final data = jsonDecode(res.body);
    if (res.statusCode == 200 && data['success'] == true) {
      return data['data'];
    } else {
      throw Exception(data['message'] ?? 'Gagal memuat detail tiket.');
    }
  }

  // --- Simulation Payment ---

  Future<Map<String, dynamic>> simulatePayment(String orderNumber) async {
    final url = Uri.parse('${await baseUrl}/payment/simulate-success/$orderNumber');
    final res = await http.post(url, headers: await _headers());
    final data = jsonDecode(res.body);
    if (res.statusCode == 200 && data['success'] == true) {
      return data;
    } else {
      throw Exception(data['message'] ?? 'Gagal memproses simulasi pembayaran.');
    }
  }
}
