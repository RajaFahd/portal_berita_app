# Portal Berita - Flutter App with Firebase Authentication

Portal Berita adalah aplikasi mobile berbasis Flutter yang mengintegrasikan Firebase Authentication dengan Laravel API backend untuk manajemen berita dan profil pengguna.

## 📱 Studi Kasus
**Portal Berita** - Aplikasi untuk membaca berita dengan sistem autentikasi pengguna

## 🎯 Tujuan Aplikasi
- Memberikan platform berita yang mudah diakses dengan autentikasi yang aman
- Memungkinkan pengguna mengelola profil mereka
- Mengintegrasikan Firebase Authentication dengan Laravel API backend
- Memberikan pengalaman user interface yang menarik dan responsif

## ✨ Fitur Utama
1. **Autentikasi Pengguna**
   - Registrasi akun baru dengan email & password
   - Login dengan Firebase Authentication
   - Logout aman
   - Penyimpanan session dengan SharedPreferences

2. **Halaman Berita**
   - Daftar berita dengan lazy loading
   - Detail berita dengan gambar dan konten lengkap
   - Pull-to-refresh untuk update data
   - Hanya bisa diakses setelah login

3. **Halaman Home**
   - Menampilkan nama pengguna yang sedang login
   - Menu navigasi ke berbagai fitur
   - Profil singkat pengguna

4. **Halaman Profil (CRUD)**
   - **Create**: Profil otomatis dibuat saat first login
   - **Read**: Menampilkan data profil (nama, email, bio, foto)
   - **Update**: Edit nama dan bio
   - **Delete**: Opsi hapus profil (perlu implementasi API)

## 🛠 Tech Stack

### Frontend (Flutter)
- **Flutter SDK**: ^3.10.3
- **Firebase Core**: ^4.2.1
- **Firebase Auth**: ^6.1.2
- **Cloud Firestore**: ^6.1.0
- **HTTP**: ^1.1.0
- **SharedPreferences**: ^2.2.2
- **Provider**: ^6.1.1
- **Google Fonts**: ^6.1.0
- **Cached Network Image**: ^3.3.0
- **Intl**: ^0.19.0
- **Image Picker**: ^1.0.5

### Backend (Laravel)
- **Laravel**: 11.x
- **PHP**: 8.2+
- **MySQL**: 8.0+
- **Firebase JWT**: untuk validasi token

## 📋 Persiapan dan Setup

### 1. Pembuatan Project Flutter
```bash
# Buat project baru
flutter create portal_berita_app

# Masuk ke folder project
cd portal_berita_app

# Install dependencies
flutter pub get
```

### 2. Firebase Console Setup

#### a. Buat Project Firebase
1. Buka [Firebase Console](https://console.firebase.google.com/)
2. Klik "Add project"
3. Masukkan nama project: "Portal Berita"
4. Enable Google Analytics (optional)
5. Klik "Create project"

#### b. Setup Authentication
1. Di Firebase Console, buka **Authentication**
2. Klik tab **Sign-in method**
3. Enable **Email/Password** provider
4. Save

#### c. Setup Android App
1. Klik ikon Android di Project Overview
2. Masukkan package name: `com.example.portal_berita_app`
3. Download `google-services.json`
4. Letakkan di `android/app/google-services.json`
5. Update `android/build.gradle.kts`:
```kotlin
dependencies {
    classpath("com.google.gms:google-services:4.4.0")
}
```
6. Update `android/app/build.gradle.kts`:
```kotlin
plugins {
    id("com.google.gms.google-services")
}
```

#### d. Setup iOS App (Optional)
1. Klik ikon iOS di Project Overview
2. Masukkan bundle ID: `com.example.portalBeritaApp`
3. Download `GoogleService-Info.plist`
4. Letakkan di `ios/Runner/GoogleService-Info.plist`

### 3. Laravel Backend Setup

#### a. Setup Database
```bash
# Buat database
mysql -u root -p
CREATE DATABASE portal_berita;
```

#### b. Konfigurasi .env
```bash
cd portal_berita_api
cp .env.example .env
```

Edit `.env`:
```env
APP_NAME="Portal Berita API"
DB_DATABASE=portal_berita
DB_USERNAME=root
DB_PASSWORD=your_password

# Firebase Project ID
FIREBASE_PROJECT_ID=your-firebase-project-id
```

#### c. Install Dependencies
```bash
composer install
php artisan key:generate
```

#### d. Run Migrations
```bash
php artisan migrate
```

#### e. Jalankan Server
```bash
php artisan serve
# Server akan berjalan di http://localhost:8000
```

### 4. Integrasi Firebase dengan Flutter

#### a. Install FlutterFire CLI (Recommended)
```bash
# Install FlutterFire CLI
dart pub global activate flutterfire_cli

# Configure Firebase untuk project
flutterfire configure
```

#### b. Update firebase_options.dart
Jika menggunakan manual configuration, update file `lib/firebase_options.dart` dengan data dari Firebase Console:
- Project Settings > General
- Scroll ke bawah ke "Your apps"
- Pilih platform dan copy configuration

### 5. Konfigurasi API Endpoint

Edit `lib/utils/constants.dart`:
```dart
// Untuk Android Emulator
static const String baseUrl = 'http://10.0.2.2:8000/api';

// Untuk iOS Simulator
// static const String baseUrl = 'http://localhost:8000/api';

// Untuk Physical Device (ganti dengan IP komputer Anda)
// static const String baseUrl = 'http://192.168.1.100:8000/api';
```

## 🔐 Implementasi Firebase Authentication

### Alur Login/Registrasi

#### 1. Registrasi
```
User mengisi form → Firebase Auth membuat akun → 
Firebase mengirim ID Token → Token disimpan di SharedPreferences →
Navigate ke Home
```

#### 2. Login
```
User mengisi email & password → Firebase Auth verifikasi →
Dapat ID Token → Simpan token → Navigate ke Home
```

#### 3. Auto Login
```
App dibuka → Check auth state → Jika ada user →
Navigate ke Home, jika tidak → Navigate ke Login
```

### Cuplikan Kode Penting

#### A. Firebase Authentication Service (`lib/services/auth_service.dart`)
```dart
// Register dengan Email & Password
Future<UserCredential> registerWithEmailPassword({
  required String email,
  required String password,
  required String name,
}) async {
  try {
    final userCredential = await _auth.createUserWithEmailAndPassword(
      email: email,
      password: password,
    );
    await userCredential.user?.updateDisplayName(name);
    await _saveUserData(userCredential.user);
    return userCredential;
  } on FirebaseAuthException catch (e) {
    throw _handleAuthException(e);
  }
}
```
**Penjelasan**: 
- Membuat akun baru di Firebase dengan email dan password
- Update display name user
- Simpan data user ke SharedPreferences
- Handle berbagai error yang mungkin terjadi

#### B. API Service dengan Firebase Token (`lib/services/api_service.dart`)
```dart
// Get Headers dengan Firebase Token
Future<Map<String, String>> _getHeaders() async {
  final token = await _getIdToken();
  return {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    if (token != null) 'Authorization': 'Bearer $token',
  };
}

// Get User Profile dari Laravel API
Future<UserProfile> getProfile() async {
  final headers = await _getHeaders();
  final response = await http.get(
    Uri.parse('${AppConstants.baseUrl}${AppConstants.profileEndpoint}'),
    headers: headers,
  );
  
  if (response.statusCode == 200) {
    return UserProfile.fromJson(jsonDecode(response.body));
  }
  throw Exception('Failed to load profile');
}
```
**Penjelasan**:
- Mengambil Firebase ID Token dari user yang login
- Menambahkan token ke header Authorization
- Mengirim request ke Laravel API dengan token
- Parse response JSON menjadi object UserProfile

#### C. Laravel Middleware Validasi Token (`portal_berita_api/app/Http/Middleware/FirebaseAuth.php`)
```php
public function handle(Request $request, Closure $next)
{
    $token = $request->bearerToken();
    
    // Ambil public key dari Firebase
    $keys = json_decode(file_get_contents(
        'https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com'
    ), true);
    
    // Decode dan verifikasi token
    $decoded = JWT::decode($token, JWK::parseKeySet($keys), ['RS256']);
    $uid = $decoded->sub;
    
    // Attach uid ke request
    $request->attributes->add(['firebase_uid' => $uid]);
    
    return $next($request);
}
```
**Penjelasan**:
- Mengambil token dari header Authorization
- Verifikasi token menggunakan public key dari Firebase
- Extract Firebase UID dari token
- Tambahkan UID ke request untuk digunakan di controller

## 🗂 Perancangan & Implementasi Data

### Struktur Data

#### User Profile Model
```dart
class UserProfile {
  final int? id;
  final String? firebaseUid;
  final String name;
  final String? email;
  final String? bio;
  final String? photo;
}
```
- **id**: Primary key dari database
- **firebaseUid**: Unique ID dari Firebase Auth
- **name**: Nama lengkap pengguna
- **email**: Email pengguna
- **bio**: Biografi singkat (optional)
- **photo**: URL foto profil (optional)

#### News Model
```dart
class News {
  final int id;
  final String title;
  final String content;
  final String? image;
  final DateTime createdAt;
  final DateTime updatedAt;
}
```

### Database Schema (Laravel)

#### Users Table
```sql
- id: bigint (PK)
- firebase_uid: varchar(255) UNIQUE
- name: varchar(255)
- email: varchar(255) UNIQUE
- bio: varchar(255) NULLABLE
- photo: varchar(255) NULLABLE
- created_at: timestamp
- updated_at: timestamp
```

#### News Table
```sql
- id: bigint (PK)
- title: varchar(255)
- content: text
- image: varchar(255) NULLABLE
- created_at: timestamp
- updated_at: timestamp
```

### Cara Penyimpanan dan Pengambilan Data

#### 1. Auto-create Profile saat Login Pertama
```dart
// Di ProfileController.php
public function me(Request $request)
{
    $firebaseUid = $request->attributes->get('firebase_uid');
    
    $user = User::firstOrCreate(
        ['firebase_uid' => $firebaseUid],
        ['name' => 'User Baru', 'email' => null]
    );
    
    return response()->json($user);
}
```
**Penjelasan**: Menggunakan `firstOrCreate` untuk membuat user baru jika belum ada berdasarkan firebase_uid.

#### 2. Update Profile
```dart
// Flutter side
final updatedProfile = await _apiService.updateProfile(
  name: nameController.text,
  bio: bioController.text,
);

// Laravel side (ProfileController.php)
public function update(Request $request)
{
    $user = User::where('firebase_uid', $firebaseUid)->firstOrFail();
    $user->update($request->only('name', 'bio', 'photo'));
    return response()->json($user);
}
```

## 🎨 Implementasi Fitur Utama

### 1. Authentication Flow

#### Login Screen (`lib/screens/auth/login_screen.dart`)
```dart
Future<void> _handleLogin() async {
  if (!_formKey.currentState!.validate()) return;
  
  setState(() => _isLoading = true);
  
  try {
    await _authService.signInWithEmailPassword(
      email: _emailController.text.trim(),
      password: _passwordController.text,
    );
    
    Navigator.pushReplacementNamed(context, '/home');
  } catch (e) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text(e.toString())),
    );
  } finally {
    setState(() => _isLoading = false);
  }
}
```
**Fungsi**: Menangani proses login dengan validasi form, loading state, dan error handling.

### 2. Profile Management (CRUD)

#### Read Profile
```dart
Future<void> _loadProfile() async {
  try {
    final profile = await _apiService.getProfile();
    setState(() {
      _userProfile = profile;
      _nameController.text = profile.name;
      _bioController.text = profile.bio ?? '';
    });
  } catch (e) {
    // Handle error
  }
}
```

#### Update Profile
```dart
Future<void> _saveProfile() async {
  try {
    final updated = await _apiService.updateProfile(
      name: _nameController.text.trim(),
      bio: _bioController.text.trim(),
    );
    setState(() {
      _userProfile = updated;
      _isEditing = false;
    });
  } catch (e) {
    // Handle error
  }
}
```

### 3. News List & Detail

#### Fetch News List
```dart
Future<void> _loadNews() async {
  try {
    final news = await _apiService.getNews();
    setState(() {
      _newsList = news;
      _isLoading = false;
    });
  } catch (e) {
    setState(() => _errorMessage = 'Gagal memuat berita');
  }
}
```

## 🤖 Penggunaan AI dalam Pengembangan

### AI yang Digunakan
1. **GitHub Copilot** - AI code assistant dari Microsoft
2. **ChatGPT** - Untuk brainstorming dan problem solving
3. **Claude** - Untuk dokumentasi dan code review

### Bagian yang Dibantu AI

#### 1. Merancang Struktur Project
- AI membantu merancang folder structure yang clean
- Memberikan rekomendasi arsitektur (services, models, screens)
- Saran best practices untuk Flutter + Firebase

#### 2. Implementasi Kode
- **Authentication Flow**: Template code untuk Firebase Auth
- **API Integration**: Contoh HTTP request dengan proper error handling
- **UI Components**: Boilerplate untuk form validation dan state management
- **Error Handling**: Pattern untuk menangani berbagai edge cases

#### 3. Debugging
- Membantu troubleshoot error koneksi API
- Saran fix untuk Firebase configuration issues
- Optimasi performa dan memory management

#### 4. Dokumentasi
- Generate komentar kode yang jelas
- Membuat README.md yang komprehensif
- Menyusun laporan dengan struktur yang baik

## 📸 Screenshot Aplikasi

### Halaman Login
![Login Screen](screenshots/login.png)
- Form email dan password dengan validasi
- Toggle visibility password
- Link ke halaman registrasi
- Tombol login dengan loading indicator

### Halaman Register
![Register Screen](screenshots/register.png)
- Form nama lengkap, email, password, dan konfirmasi password
- Validasi form real-time
- Password strength indicator
- Link kembali ke login

### Halaman Home
![Home Screen](screenshots/home.png)
- Welcome card dengan nama user yang login
- Menampilkan email user
- Menu grid untuk navigasi (Berita, Profil)
- Tombol logout di app bar

### Halaman Berita
![News List Screen](screenshots/news_list.png)
- List berita dengan gambar thumbnail
- Judul dan excerpt konten
- Timestamp publikasi
- Pull-to-refresh untuk update data

### Halaman Detail Berita
![News Detail Screen](screenshots/news_detail.png)
- Gambar header full-width
- Judul berita lengkap
- Timestamp publikasi dan update
- Konten berita dengan typography yang readable

### Halaman Profil
![Profile Screen](screenshots/profile.png)
- Avatar foto profil
- Email (read-only dari Firebase)
- Form edit nama dan bio
- Tombol edit/save/cancel
- Firebase UID display
- Opsi hapus profil

## 🚀 Cara Menjalankan Aplikasi

### 1. Clone Repository
```bash
git clone https://github.com/yourusername/portal_berita_app.git
cd portal_berita_app
```

### 2. Install Dependencies
```bash
# Flutter dependencies
flutter pub get

# Laravel dependencies
cd portal_berita_api
composer install
```

### 3. Setup Environment
```bash
# Copy .env file
cd portal_berita_api
cp .env.example .env

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# (Optional) Seed database dengan data dummy
php artisan db:seed
```

### 4. Update Configuration
- Update `firebase_options.dart` dengan Firebase config Anda
- Update `lib/utils/constants.dart` dengan API URL
- Update `portal_berita_api/.env` dengan database credentials

### 5. Run Laravel Backend
```bash
cd portal_berita_api
php artisan serve
# Akan berjalan di http://localhost:8000
```

### 6. Run Flutter App
```bash
# Untuk Android
flutter run

# Untuk iOS
flutter run -d ios

# Untuk Web
flutter run -d chrome
```

## 📦 Build APK

### Debug APK
```bash
flutter build apk --debug
# Output: build/app/outputs/flutter-apk/app-debug.apk
```

### Release APK
```bash
flutter build apk --release
# Output: build/app/outputs/flutter-apk/app-release.apk
```

### Split APK per Architecture (Size lebih kecil)
```bash
flutter build apk --split-per-abi
# Output:
# - build/app/outputs/flutter-apk/app-armeabi-v7a-release.apk
# - build/app/outputs/flutter-apk/app-arm64-v8a-release.apk
# - build/app/outputs/flutter-apk/app-x86_64-release.apk
```

## 🔧 Troubleshooting

### 1. Firebase Connection Error
```
Solusi:
- Pastikan google-services.json sudah di tempat yang benar
- Run: flutter clean && flutter pub get
- Cek Firebase Console apakah app sudah terdaftar
```

### 2. API Connection Failed (Android Emulator)
```
Solusi:
- Gunakan IP 10.0.2.2 bukan localhost
- Pastikan Laravel server running di port 8000
- Cek firewall tidak memblokir koneksi
```

### 3. Token Verification Failed
```
Solusi:
- Pastikan Firebase Project ID benar di .env Laravel
- Cek firebase-php/php-jwt sudah terinstall
- Verify middleware sudah terdaftar di routes
```

## 📝 Environment Variables

### Flutter (.env - optional)
```env
API_BASE_URL=http://10.0.2.2:8000/api
```

### Laravel (.env)
```env
APP_NAME="Portal Berita API"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portal_berita
DB_USERNAME=root
DB_PASSWORD=

FIREBASE_PROJECT_ID=your-project-id
```

## 👨‍💻 Author
**Nama**: [NPM Anda]
**NPM**: [NPM Anda]
**Kelas**: [Kelas Anda]
**Mata Kuliah**: Pemrograman Mobile

## 📄 License
This project is created for educational purposes.

## 🔗 Links
- **Repository**: https://github.com/yourusername/portal_berita_app
- **APK Release**: [Google Drive Link]
- **Video Demo**: [YouTube Link]

---

**Catatan**: Pastikan untuk mengupdate semua placeholder seperti `yourusername`, `[NPM Anda]`, dll dengan informasi Anda yang sebenarnya.
