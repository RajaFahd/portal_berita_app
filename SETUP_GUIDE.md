# Panduan Setup Project Portal Berita

## Langkah 1: Setup Firebase

### 1.1 Buat Project Firebase
1. Buka https://console.firebase.google.com/
2. Klik "Add project"
3. Nama project: "Portal Berita" (atau sesuai keinginan)
4. Disable Google Analytics (optional)
5. Klik "Create project"

### 1.2 Enable Authentication
1. Di sidebar, pilih **Authentication**
2. Klik tab **Sign-in method**
3. Enable **Email/Password**
4. Klik **Save**

### 1.3 Register Android App
1. Di Project Overview, klik icon Android
2. Android package name: `com.example.portal_berita_app`
3. App nickname: Portal Berita (optional)
4. Klik "Register app"
5. Download `google-services.json`
6. Letakkan di `android/app/google-services.json`

### 1.4 Update Android Configuration

Edit `android/build.gradle.kts`:
```kotlin
buildscript {
    dependencies {
        classpath("com.google.gms:google-services:4.4.0")
    }
}
```

Edit `android/app/build.gradle.kts`, tambahkan di bagian plugins:
```kotlin
plugins {
    id("com.android.application")
    id("kotlin-android")
    id("dev.flutter.flutter-gradle-plugin")
    id("com.google.gms.google-services")  // Tambahkan ini
}
```

### 1.5 Update Firebase Options

Jalankan FlutterFire CLI (recommended):
```bash
# Install FlutterFire CLI
dart pub global activate flutterfire_cli

# Configure Firebase
flutterfire configure
```

ATAU update manual `lib/firebase_options.dart` dengan config dari Firebase Console.

## Langkah 2: Setup Laravel Backend

### 2.1 Setup Database
```bash
mysql -u root -p
```

```sql
CREATE DATABASE portal_berita;
EXIT;
```

### 2.2 Install Dependencies
```bash
cd portal_berita_api
composer install
```

### 2.3 Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
APP_NAME="Portal Berita API"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portal_berita
DB_USERNAME=root
DB_PASSWORD=your_password

# Dapatkan dari Firebase Console > Project Settings
FIREBASE_PROJECT_ID=your-firebase-project-id
```

### 2.4 Install Firebase PHP JWT
```bash
composer require firebase/php-jwt
```

### 2.5 Run Migrations
```bash
php artisan migrate
```

### 2.6 (Optional) Seed Data Berita
Buat seeder untuk data dummy berita:
```bash
php artisan make:seeder NewsSeeder
```

Edit `database/seeders/NewsSeeder.php`:
```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $newsList = [
            [
                'title' => 'Teknologi AI Terbaru Mengubah Industri',
                'content' => 'Perkembangan kecerdasan buatan (AI) terus mengalami kemajuan pesat. Berbagai industri mulai mengadopsi teknologi AI untuk meningkatkan efisiensi dan produktivitas. Dari sektor kesehatan hingga pendidikan, AI memberikan solusi inovatif yang mengubah cara kerja tradisional.',
                'image' => 'https://picsum.photos/800/600?random=1',
            ],
            [
                'title' => 'Ekonomi Digital Indonesia Tumbuh Signifikan',
                'content' => 'Ekonomi digital Indonesia mengalami pertumbuhan yang sangat signifikan di tahun ini. E-commerce, fintech, dan platform digital lainnya mencatat peningkatan transaksi yang luar biasa. Hal ini menunjukkan semakin tingginya adopsi teknologi oleh masyarakat Indonesia.',
                'image' => 'https://picsum.photos/800/600?random=2',
            ],
            [
                'title' => 'Inovasi Pendidikan dengan Teknologi',
                'content' => 'Dunia pendidikan mengalami transformasi besar dengan hadirnya berbagai teknologi pembelajaran. Platform e-learning, virtual classroom, dan aplikasi edukasi membuat proses belajar mengajar menjadi lebih fleksibel dan accessible bagi semua kalangan.',
                'image' => 'https://picsum.photos/800/600?random=3',
            ],
            [
                'title' => 'Tren Startup di Indonesia',
                'content' => 'Ekosistem startup di Indonesia terus berkembang pesat. Banyak startup lokal yang berhasil mendapatkan pendanaan besar dan ekspansi ke berbagai negara. Ini menunjukkan potensi besar Indonesia dalam industri teknologi global.',
                'image' => 'https://picsum.photos/800/600?random=4',
            ],
            [
                'title' => 'Keamanan Siber Menjadi Prioritas',
                'content' => 'Dengan meningkatnya digitalisasi, keamanan siber menjadi isu yang semakin penting. Perusahaan dan individu perlu meningkatkan awareness terhadap ancaman cyber dan menerapkan protokol keamanan yang kuat untuk melindungi data dan privasi.',
                'image' => 'https://picsum.photos/800/600?random=5',
            ],
        ];

        foreach ($newsList as $news) {
            News::create($news);
        }
    }
}
```

Jalankan seeder:
```bash
php artisan db:seed --class=NewsSeeder
```

### 2.7 Start Laravel Server
```bash
php artisan serve
```
Server akan berjalan di `http://localhost:8000`

## Langkah 3: Setup Flutter App

### 3.1 Install Dependencies
```bash
cd portal_berita_app
flutter pub get
```

### 3.2 Update API Configuration

Edit `lib/utils/constants.dart`:

Untuk **Android Emulator**:
```dart
static const String baseUrl = 'http://10.0.2.2:8000/api';
```

Untuk **iOS Simulator**:
```dart
static const String baseUrl = 'http://localhost:8000/api';
```

Untuk **Physical Device**:
```dart
// Ganti dengan IP address komputer Anda
static const String baseUrl = 'http://192.168.1.100:8000/api';
```

Cara cek IP komputer:
- Windows: `ipconfig`
- Mac/Linux: `ifconfig` atau `ip addr`

### 3.3 Run Flutter App
```bash
flutter run
```

Pilih device (emulator/simulator/physical device).

## Langkah 4: Testing

### 4.1 Test Registrasi
1. Buka app
2. Klik "Daftar"
3. Isi form:
   - Nama: John Doe
   - Email: john@example.com
   - Password: password123
   - Konfirmasi Password: password123
4. Klik "Daftar"
5. Seharusnya berhasil dan masuk ke Home

### 4.2 Test Login
1. Logout dari app
2. Klik "Masuk"
3. Isi email dan password yang tadi didaftarkan
4. Klik "Masuk"
5. Seharusnya masuk ke Home

### 4.3 Test Berita
1. Di Home, klik menu "Berita"
2. Seharusnya muncul list berita
3. Klik salah satu berita
4. Seharusnya muncul detail berita

### 4.4 Test Profile
1. Di Home, klik menu "Profil"
2. Klik icon Edit
3. Ubah nama atau bio
4. Klik "Simpan"
5. Seharusnya data berhasil diupdate

## Troubleshooting

### Error: Failed to load profile
**Solusi:**
- Pastikan Laravel server running
- Cek API URL di `constants.dart` sudah benar
- Pastikan tidak ada firewall yang block koneksi
- Cek log Laravel: `tail -f storage/logs/laravel.log`

### Error: Firebase initialization failed
**Solusi:**
- Pastikan `google-services.json` ada di `android/app/`
- Run: `flutter clean && flutter pub get`
- Rebuild app: `flutter run`

### Error: Token verification failed
**Solusi:**
- Pastikan `FIREBASE_PROJECT_ID` di `.env` Laravel sudah benar
- Cek middleware `FirebaseAuth` sudah terdaftar
- Install ulang firebase JWT: `composer require firebase/php-jwt`

### Cannot connect to API from physical device
**Solusi:**
- Ganti `10.0.2.2` dengan IP komputer Anda
- Pastikan device dan komputer dalam satu network WiFi
- Disable firewall atau allow port 8000

## Build APK

### Debug APK
```bash
flutter build apk --debug
```
Output: `build/app/outputs/flutter-apk/app-debug.apk`

### Release APK
```bash
flutter build apk --release
```
Output: `build/app/outputs/flutter-apk/app-release.apk`

### APK per Architecture (Recommended - size lebih kecil)
```bash
flutter build apk --split-per-abi
```
Output:
- `app-armeabi-v7a-release.apk` (32-bit ARM)
- `app-arm64-v8a-release.apk` (64-bit ARM)
- `app-x86_64-release.apk` (Intel 64-bit)

## Selesai!

Aplikasi Portal Berita sudah siap digunakan. Untuk dokumentasi lengkap, lihat [DOCUMENTATION.md](DOCUMENTATION.md).
