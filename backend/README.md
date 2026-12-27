# Smart Stay — Laravel website and API

## Features

- **Public website**
  - Home
  - About
  - Rooms & Suites, with a details page for each room
  - Restaurant: menu by category, featured dishes and table reservation
  - Gallery with a lightbox
  - Services
  - Contact: form and map
  - A combined booking page
- **Guests**
  - Room booking
  - Digital key (QR code, drawn in the browser)
  - Unified bill
  - Food ordering to the table or as room service, with allergy warnings
- **Staff**
  - Dashboard
  - Bookings with check-in and check-out
  - Room status
  - Menu management in three languages, with featured dishes
  - Table reservations
  - Contact messages
  - Kitchen display
- **API** (Sanctum) for the Flutter app. It answers in the language of the `Accept-Language` header.

## Languages (AR / EN / FA)

- **Interface texts**
  - They live in `lang/{ar,en,fa}.json`.
  - These files are generated from one source, `lang/source/part*.py`, where each key has its three translations side by side.
  - After editing the source, run `python3 lang/source/build.py`.
- **Instant switching**
  - The server renders the chosen language.
  - Every text also carries `data-i18n` keys.
  - `public/js/app.js` downloads the dictionary (`/i18n/{locale}.json`) and translates the page in place. It also swaps RTL/LTR and the fonts, and saves the choice in `localStorage` and in a cookie.
- **Database content** (room types, menu categories, dishes): Arabic is in the main columns, and English and Persian are in the `translations` JSON column.
- **Bill lines** keep a translation key in `folio_items.meta`, so they show in the reader's language.

## Hotel details

The name, phone numbers, email addresses, address (per language), map position, check-in and check-out times, restaurant hours and social links are read from `.env`. The variables are `HOTEL_*` and `RESTAURANT_*`; see `.env.example`.

**Replace the sample values with the hotel's real details before going live.** A social link left empty is hidden.

Only the services the system really provides are shown, in `config/hotel.php` → `services`. Texts for breakfast, parking, a pool, airport transfer and laundry are already translated. To show one, add it to that list.

## Tests

```bash
php artisan test
```

The tests cover:

- every public page in every language
- that the three dictionaries have the same keys
- the contact form, table reservations and room booking
- room-service orders charged to the room
- role protection
- the multilingual API
