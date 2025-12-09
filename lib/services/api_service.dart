import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:firebase_auth/firebase_auth.dart';
import '../utils/constants.dart';
import '../models/news.dart';
import '../models/user_profile.dart';

class ApiService {
  final FirebaseAuth _auth = FirebaseAuth.instance;

  // Get Firebase ID Token
  Future<String?> _getIdToken() async {
    final user = _auth.currentUser;
    if (user != null) {
      return await user.getIdToken();
    }
    return null;
  }

  // Get Headers with Firebase Token
  Future<Map<String, String>> _getHeaders() async {
    final token = await _getIdToken();
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
  }

  // Get User Profile
  Future<UserProfile> getProfile() async {
    try {
      final user = _auth.currentUser;
      final headers = await _getHeaders();
      print('🔍 Calling API: ${AppConstants.baseUrl}${AppConstants.profileEndpoint}');
      print('🔑 Headers: $headers');
      print('👤 Current User: ${user?.email}, ${user?.displayName}');
      
      // Kirim data user via POST untuk create, atau GET untuk retrieve
      final body = {
        'name': user?.displayName ?? 'User',
        'email': user?.email ?? '',
      };
      
      final response = await http.post(
        Uri.parse('${AppConstants.baseUrl}${AppConstants.profileEndpoint}'),
        headers: headers,
        body: jsonEncode(body),
      );

      print('📊 Response status: ${response.statusCode}');
      print('📝 Response body: ${response.body}');

      if (response.statusCode == 200 || response.statusCode == 201) {
        final data = jsonDecode(response.body);
        return UserProfile.fromJson(data);
      } else {
        throw Exception('Failed to load profile: ${response.statusCode} - ${response.body}');
      }
    } catch (e) {
      print('❌ Error getting profile: $e');
      throw Exception('Error getting profile: $e');
    }
  }

  // Update User Profile
  Future<UserProfile> updateProfile({
    String? name,
    String? bio,
    String? photo,
  }) async {
    try {
      final headers = await _getHeaders();
      final body = <String, dynamic>{};
      
      if (name != null) body['name'] = name;
      if (bio != null) body['bio'] = bio;
      if (photo != null) body['photo'] = photo;

      final response = await http.put(
        Uri.parse('${AppConstants.baseUrl}${AppConstants.profileEndpoint}'),
        headers: headers,
        body: jsonEncode(body),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        return UserProfile.fromJson(data);
      } else {
        throw Exception('Failed to update profile: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Error updating profile: $e');
    }
  }

  // Delete Profile
  Future<void> deleteProfile() async {
    try {
      final headers = await _getHeaders();
      print('🗑️ Deleting profile from database...');
      
      final response = await http.delete(
        Uri.parse('${AppConstants.baseUrl}${AppConstants.profileEndpoint}'),
        headers: headers,
      );

      if (response.statusCode == 200) {
        print('✅ Profile deleted successfully from database');
      } else {
        throw Exception('Failed to delete profile: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Error deleting profile: $e');
    }
  }

  // Get All News
  Future<List<News>> getNews() async {
    try {
      final headers = await _getHeaders();
      final response = await http.get(
        Uri.parse('${AppConstants.baseUrl}${AppConstants.newsEndpoint}'),
        headers: headers,
      );

      if (response.statusCode == 200) {
        final List<dynamic> data = jsonDecode(response.body);
        return data.map((json) => News.fromJson(json)).toList();
      } else {
        throw Exception('Failed to load news: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Error getting news: $e');
    }
  }

  // Get Single News
  Future<News> getNewsById(int id) async {
    try {
      final headers = await _getHeaders();
      final response = await http.get(
        Uri.parse('${AppConstants.baseUrl}${AppConstants.newsEndpoint}/$id'),
        headers: headers,
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        return News.fromJson(data);
      } else {
        throw Exception('Failed to load news: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Error getting news detail: $e');
    }
  }

  // Create News (Optional - for admin)
  Future<News> createNews({
    required String title,
    required String content,
    String? image,
  }) async {
    try {
      final headers = await _getHeaders();
      final body = {
        'title': title,
        'content': content,
        if (image != null) 'image': image,
      };

      final response = await http.post(
        Uri.parse('${AppConstants.baseUrl}${AppConstants.newsEndpoint}'),
        headers: headers,
        body: jsonEncode(body),
      );

      if (response.statusCode == 201) {
        final data = jsonDecode(response.body);
        return News.fromJson(data);
      } else {
        throw Exception('Failed to create news: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Error creating news: $e');
    }
  }
}
