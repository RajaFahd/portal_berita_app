# 🚀 Portal Berita - Quick Reference Card

## 📱 Project Info
**Studi Kasus:** Portal Berita  
**Tech Stack:** Flutter + Firebase + Laravel  
**Auth:** Firebase Authentication (Email & Password)

## 🗂 File Structure

```
lib/
├── models/
│   ├── user_profile.dart        # User profile data model
│   └── news.dart                # News article model
├── screens/
│   ├── auth/
│   │   ├── login_screen.dart    # Login page
│   │   └── register_screen.dart # Register page
│   ├── news/
│   │   ├── news_list_screen.dart    # News list
│   │   └── news_detail_screen.dart  # News detail
│   ├── profile/
│   │   └── profile_screen.dart  # Profile with CRUD
│   └── home_screen.dart         # Dashboard/Home
├── services/
│   ├── auth_service.dart        # Firebase Auth logic
│   └── api_service.dart         # Laravel API calls
├── utils/
│   └── constants.dart           # API URL & config
├── firebase_options.dart        # Firebase config
└── main.dart                    # App entry point
```

## ⚙️ Commands Cheat Sheet

### Flutter
```bash
# Install dependencies
flutter pub get

# Run app
flutter run

# Build debug APK
flutter build apk --debug

# Build release APK
flutter build apk --release

# Clean build
flutter clean
```

### Laravel
```bash
# Install dependencies
composer install

# Create .env
cp .env.example .env

# Generate key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed data
php artisan db:seed

# Run server
php artisan serve
```

### Firebase
```bash
# Install FlutterFire CLI
dart pub global activate flutterfire_cli

# Configure Firebase
flutterfire configure
```

## 🔑 Important Constants

### API Endpoints (constants.dart)
```dart
// Android Emulator
'http://10.0.2.2:8000/api'

// iOS Simulator
'http://localhost:8000/api'

// Physical Device
'http://YOUR_IP:8000/api'
```

### Routes
- `/login` - Login page
- `/register` - Register page
- `/home` - Home dashboard
- `/news` - News list
- `/news-detail` - News detail (with ID param)
- `/profile` - Profile page

## 📊 API Endpoints (Laravel)

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/api/profile` | ✅ | Get user profile |
| PUT | `/api/profile` | ✅ | Update profile |
| GET | `/api/news` | ✅ | Get all news |
| GET | `/api/news/{id}` | ✅ | Get news detail |
| POST | `/api/news` | ✅ | Create news |

## 🗄️ Database Schema

### users
- id (bigint, PK)
- firebase_uid (varchar, unique)
- name (varchar)
- email (varchar, nullable)
- bio (varchar, nullable)
- photo (varchar, nullable)
- timestamps

### news
- id (bigint, PK)
- title (varchar)
- content (text)
- image (varchar, nullable)
- timestamps

## 🔐 Authentication Flow

### Register
```
Form Input → Firebase.createUser() → 
Get ID Token → Save to SharedPrefs → 
Navigate to Home
```

### Login
```
Form Input → Firebase.signIn() → 
Get ID Token → Save to SharedPrefs → 
Navigate to Home
```

### Auto-Login
```
App Start → Check AuthState → 
If logged in → Home 
Else → Login
```

### API Request
```
Get Firebase Token → 
Add to Header (Bearer Token) → 
Laravel Middleware validates → 
Extract firebase_uid → 
Process Request
```

## 🎨 UI Theme

### Colors
- Primary: `#1976D2` (Blue)
- Background: White
- Card: Elevated with radius 12

### Fonts
- Google Fonts: Poppins

### Components
- Rounded corners: 12px
- Elevation: 2-4
- Padding: 16-24

## 🧪 Testing Checklist

- [ ] Register new account
- [ ] Login with account
- [ ] View home with user name
- [ ] Browse news list
- [ ] View news detail
- [ ] Edit profile name
- [ ] Edit profile bio
- [ ] Logout

## 🐛 Common Errors & Fixes

### "Failed to load profile"
✅ Check Laravel server running  
✅ Verify API URL correct  
✅ Check network connection

### "Firebase initialization failed"
✅ Check google-services.json exists  
✅ Run `flutter clean`  
✅ Verify firebase_options.dart

### "Token verification failed"
✅ Check FIREBASE_PROJECT_ID in .env  
✅ Install firebase/php-jwt  
✅ Clear Laravel cache

## 📦 Dependencies

### Flutter (pubspec.yaml)
```yaml
firebase_core: ^4.2.1
firebase_auth: ^6.1.2
cloud_firestore: ^6.1.0
http: ^1.1.0
shared_preferences: ^2.2.2
provider: ^6.1.1
google_fonts: ^6.1.0
cached_network_image: ^3.3.0
intl: ^0.19.0
image_picker: ^1.0.5
```

### Laravel (composer.json)
```json
"firebase/php-jwt": "^6.0"
```

## 📱 Build Outputs

### Debug APK
`build/app/outputs/flutter-apk/app-debug.apk`

### Release APK
`build/app/outputs/flutter-apk/app-release.apk`

### Split APK
```
app-armeabi-v7a-release.apk (32-bit ARM)
app-arm64-v8a-release.apk (64-bit ARM)
app-x86_64-release.apk (Intel 64-bit)
```

## 📚 Documentation Files

- `README.md` - Project overview
- `DOCUMENTATION.md` - Full documentation for report
- `SETUP_GUIDE.md` - Step-by-step setup
- `NEXT_STEPS.md` - What to do next
- `QUICK_REFERENCE.md` - This file

## 🎯 Submission Requirements

1. ✅ GitHub Repository
2. ✅ APK File
3. ✅ PDF Report (NPM_Nama_firebase-auth.pdf)
4. ✅ Screenshots

## 💡 Tips

- Use Pull-to-Refresh on lists
- Loading indicators for async operations
- Form validation on all inputs
- Error messages in Indonesian
- Logout confirmation dialog
- Empty state handling

---
**Last Updated:** ${new Date().toLocaleDateString('id-ID')}
