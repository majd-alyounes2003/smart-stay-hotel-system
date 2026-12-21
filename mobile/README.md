# Smart Stay — guest app (Flutter)

Guest app for the Smart Stay hotel and restaurant. Its five tabs are:

1. Rooms (search and book)
2. Dining (menu and ordering)
3. My bookings (digital key and unified bill)
4. My orders (live status)
5. Account

## Languages

The app is available in Arabic, English and Persian:

- **Texts:** they live in `lib/l10n/strings.dart`, with the three translations of each key side by side. `test/l10n_test.dart` checks that none is missing.
- **Switching:** use the 文A button in the app bar or the selector on the Account tab. The language changes at once (right to left for Arabic and Persian) and is saved.
- **Server data:** every request sends `Accept-Language`, so server messages, status labels and bill lines come back in the same language.

## Run

```bash
flutter pub get
flutter run
```

By default the app talks to `http://10.0.2.2:8000/api` on the Android emulator and `http://127.0.0.1:8000/api` on the web.

To use another server:

```bash
flutter run --dart-define=API_URL=https://your-domain/api
```

To check the code:

```bash
flutter analyze
flutter test
```
