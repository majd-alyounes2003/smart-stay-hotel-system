# Smart Stay — Hotel & Restaurant

Integrated hotel and restaurant management system: a **Laravel** website and staff back office, plus a **Flutter** guest app. It covers room booking, room service, a unified bill and a kitchen display.

نظام متكامل لإدارة فندق ومطعم: موقع **Laravel** مع لوحة للموظفين، وتطبيق **Flutter** للنزلاء. يشمل حجز الغرف وخدمة الغرف والفاتورة الموحّدة وشاشة المطبخ.

| Folder | What it is |
|---|---|
| [`backend/`](backend/README.md) | Laravel 12 website, admin/reception/kitchen screens and the JSON API |
| [`mobile/`](mobile/README.md) | Flutter guest app (rooms, dining, bookings, orders, account) |

## Languages · اللغات

The website and the app are fully available in **Arabic**, **English** and **Persian**:

- Arabic and Persian read right to left; English reads left to right.
- Each language has its own fonts:
  - Arabic: Amiri and Tajawal
  - English: Cormorant Garamond and Jost
  - Persian: Vazirmatn
- On the website, the AR / EN / FA switcher in the header changes the page instantly, without a reload, and remembers the choice.
- In the app, the language button changes the language in place and saves it.

## Quick start

On Windows, double-click **`start.bat`**. The first time, it installs the
packages, creates `.env` and the database with demo data. After that it just
starts the site, shows the address to use on the phone and opens the browser.
Double-click **`update.bat`** to get the latest version (`git pull`,
packages, database changes).

Website, by hand:

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

App (with the server running):

```bash
cd mobile
flutter pub get
flutter run
```

Demo accounts, all with the password `password`:

- `admin@smartstay.test`
- `reception@smartstay.test`
- `chef@smartstay.test`
- `guest@smartstay.test`
