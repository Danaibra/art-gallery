# Art Gallery

Web application for exploring classical paintings and artists, saving favourites, playing interactive art games, and getting artwork recommendations powered by Google Gemini.

**Tech stack:** PHP 8 · MySQL / MariaDB (PDO) · Bootstrap 5 · Vanilla JavaScript (ES Modules / AJAX) · OpenSeadragon · HTML5 Canvas & CSS3 · Google Gemini API

## Features

- **Artists & Artworks Catalog:** Browse painters, view biographies and embedded YouTube videos, search artworks by title or artist, and inspect paintings with a deep-zoom OpenSeadragon viewer.
- **Gemini AI Recommendations:** Describe artwork preferences on the Artworks page to get curated recommendations from the gallery catalogue, with a privacy notice and server-side ID validation.
- **User Accounts & Favourites:** Register, log in (with password visibility toggle), reset forgotten passwords via email (SMTP), and save favourite artworks to your Profile.
- **Interactive Games:**
<<<<<<< HEAD
  - **Puzzle:** Flip and rotate 4×4 painting tiles into the correct orientation (HTML5 Canvas & CSS3 3D transforms).
  - **Zoom:** Pan around a zoomed-in painting and find its centre (OpenSeadragon).
- **Admin Panel:** Create, edit, and delete artists and artworks with image upload validation (JPG/PNG, max 5 MB) and source/licence fields.
- **Credits & Sources:** Display image/text sources and licences on artist and artwork pages and on the dedicated Credits page.
- **Validation & Security:** Real-time client-side and server-side UTF-8 validation, PDO prepared statements, `HttpOnly` / `SameSite=Lax` session cookies, CSRF token verification, and IP-based rate limiting on login, password reset, and the Gemini AI endpoint.
=======
  - **Puzzle:** Flip and rotate painting (16 pieces) tiles into the correct orientation.
  - **Zoom:** Pan around a zoomed-in painting and find its centre.
- **Admin Panel:** Create, edit, and delete artists and artworks with image upload validation (JPG/PNG, max 5 MB).
>>>>>>> 53454a496177ae54506f84b93c5216fcba3a9a16

## Configuration & Setup

1. Import `database/schema.sql` and `database/seed.sql` into MySQL / MariaDB.
2. Set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, and `GEMINI_API_KEY` via environment variables or create `config/config.local.php` (ignored by Git):
   ```php
   <?php
   return [
       'db' => [
           'user' => 'artuser',
           'pass' => 'YOUR_DB_PASSWORD',
       ],
       'gemini' => [
           'key' => 'YOUR_GEMINI_API_KEY',
       ],
   ];
   ```
3. Create an admin account from the command line:
   ```bash
   php bin/create-admin.php "Admin" admin@example.com "YourStrongPassword"
   ```
4. Serve `public/` via Apache (e.g. on a GCP VM) or locally with `php -S localhost:8000 -t public`.

## Project Structure

```
art-gallery/
├── config/
│   ├── config.php                app settings (database, Gemini AI, mail, uploads, games)
│   └── listOfPages.php           page titles, navigation mapping, and access rules
├── views/
│   ├── layout.php                shared page layout (header, navigation, footer)
│   └── structureOfPages/         HTML templates for each page (including credits.php)
├── public/
│   ├── index.php                 page entry point
│   ├── api.php                   AJAX API entry point (CSRF & rate limiting)
│   ├── css/style.css             custom styles
│   ├── uploads/                  uploaded images (ignored by Git except .htaccess and .gitkeep)
│   └── js/
│       ├── main.js               header/footer setup, search validation, dynamic page loader
│       ├── api.js                fetch/XHR API client with CSRF header
│       ├── ui.js                 shared UI components, field validation, async state handler
│       ├── fillingOfPages/       per-page scripts (including credits.js)
│       └── interactive/          favourites, zoom viewer, puzzle game, zoom game
├── database/
│   ├── schema.sql, seed.sql      MySQL/MariaDB schema and sample artists
│   ├── Database.php              PDO database wrapper
│   └── *Repository.php           SQL queries per table
├── src/
│   ├── bootstrap.php             session setup, config loading, and DB initialization
│   ├── helpers.php               validation, CSRF, rate limiting, upload, YouTube, SMTP helpers
│   ├── routes.php                API action-to-controller route table
│   ├── controllers/              artist, artwork, auth, and admin controllers
│   └── interactive/              favourites, games, and Gemini recommendation controller
├── bin/create-admin.php          CLI script to create an administrator account
└── Dockerfile                    container image for PHP 8.2 + Apache
```
