# Portal Berita - Flutter Firebase Auth App

Portal Berita adalah aplikasi mobile untuk membaca berita dengan sistem autentikasi Firebase dan backend Laravel API.

## 🚀 Quick Start

### Prerequisites
- Flutter SDK ^3.10.3
- Dart SDK
- Android Studio / VS Code
- PHP 8.2+
- Composer
- MySQL 8.0+
- Firebase Account

### Installation

1. **Clone repository**
```bash
git clone <your-repo-url>
cd portal_berita_app
```

2. **Install Flutter dependencies**
```bash
flutter pub get
```

3. **Setup Laravel Backend**
```bash
cd portal_berita_api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

4. **Configure Firebase**
- Buat project di Firebase Console
- Download `google-services.json` untuk Android
- Letakkan di `android/app/`
- Update `lib/firebase_options.dart` dengan config Anda

5. **Run App**
```bash
flutter run
```

## 📱 Fitur

- ✅ Firebase Authentication (Email & Password)
- ✅ Login & Register
- ✅ Home Dashboard dengan nama user
- ✅ Daftar Berita dari API
- ✅ Detail Berita
- ✅ Profile Management (CRUD)
- ✅ Auto-login dengan auth state management

## 🛠 Tech Stack

**Frontend:**
- Flutter 3.10.3
- Firebase Auth
- HTTP Client
- Google Fonts

**Backend:**
- Laravel 11.x
- MySQL
- Firebase JWT

## 📖 Dokumentasi Lengkap

Lihat [DOCUMENTATION.md](DOCUMENTATION.md) untuk dokumentasi lengkap termasuk:
- Setup detail
- Penjelasan kode
- Screenshot
- Troubleshooting

Lihat [SETUP_GUIDE.md](SETUP_GUIDE.md) untuk panduan setup step-by-step.

## 📦 Build APK

```bash
# Debug APK
flutter build apk --debug

# Release APK
flutter build apk --release
```

## 🔗 Links
- Repository: https://github.com/yourusername/portal_berita_app
- Dokumentasi: [DOCUMENTATION.md](DOCUMENTATION.md)
- Setup Guide: [SETUP_GUIDE.md](SETUP_GUIDE.md)

## 👨‍💻 Author
[Your Name] - [Your NPM]

---
Created for Mobile Programming Course
