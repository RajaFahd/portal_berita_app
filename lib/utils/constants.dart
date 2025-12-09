class AppConstants {
  // API Configuration - Update with your Laravel API URL
  static const String baseUrl = 'http://10.0.2.2:8000/api'; // For Android Emulator
  // static const String baseUrl = 'http://localhost:8000/api'; // For iOS Simulator
  // static const String baseUrl = 'http://YOUR_IP:8000/api'; // For Physical Device
  
  // API Endpoints
  static const String profileEndpoint = '/profile';
  static const String newsEndpoint = '/news';
  
  // Shared Preferences Keys
  static const String keyFirebaseToken = 'firebase_token';
  static const String keyUserId = 'user_id';
  static const String keyUserEmail = 'user_email';
  
  // App Info
  static const String appName = 'Portal Berita';
  static const String appVersion = '1.0.0';
}
