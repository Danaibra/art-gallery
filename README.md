# Art Gallery

Web application for exploring classical paintings and artists, saving favourites, playing interactive art games, and getting artwork recommendations powered by Google Gemini.

**Tech stack:** PHP 8 · MySQL (PDO) · Bootstrap 5 · Vanilla JavaScript (ES Modules / AJAX) · OpenSeadragon · Google Gemini API

## Features

- **Artists & Artworks Catalog:** Browse painters, view biographies and embedded YouTube videos, search artworks by title or artist, and inspect paintings with a deep-zoom OpenSeadragon viewer.
- **Gemini AI Recommendations:** Describe what kind of art you like on the Artworks page and get curated recommendations from the gallery catalogue.
- **User Accounts & Favourites:** Register, log in, reset forgotten passwords via email (SMTP), and save favourite artworks to your Profile.
- **Interactive Games:**
  - **Puzzle:** Flip and rotate painting (9 pieces) tiles into the correct orientation.
  - **Zoom:** Pan around a zoomed-in painting and find its centre.
- **Admin Panel:** Create, edit, and delete artists and artworks with image upload validation (JPG/PNG, max 5 MB).

## Run Locally (PHP + MySQL)

1. Make sure **PHP 8+** (with `pdo_mysql`, `curl`, and `fileinfo` extensions) and **MySQL** are installed.
2. Import `database/schema.sql` and `database/seed.sql` into MySQL:
   ```bash
   mysql -u root -p < database/schema.sql
   mysql -u root -p art_gallery < database/seed.sql
   ```
3. Create `config/config.local.php` (ignored by Git) with your database settings (if different from defaults) and your Gemini API key:
   ```php
   <?php
   return [
       'gemini' => [
           'key' => 'YOUR_GEMINI_API_KEY',
       ],
   ];
   ```
4. Create the first admin account:
   ```bash
   php bin/create-admin.php "Admin" admin@example.com "YourStrongPassword"
   ```
5. Start PHP's built-in server from the project root and open `http://localhost:8000`:
   ```bash
   php -S localhost:8000 -t public
   ```

## Deploying to Google Cloud

Do not commit real passwords or API keys to GitHub. `config/config.php` supports environment variables for cloud deployment:

- `DB_HOST` — Cloud SQL / database host
- `DB_NAME` — database name (`art_gallery`)
- `DB_USER` — database username
- `DB_PASS` — database password
- `GEMINI_API_KEY` — Google Gemini API key

## Planned Improvements

- Deploy the application and MySQL database to Google Cloud.
- Store uploaded artwork images in cloud object storage (e.g., Google Cloud Storage) for stateless hosting.
- Add pagination and category/era filters on the Artworks page.

## Project Structure

```
art-gallery/
├── config/
│   ├── config.php                app settings (database, Gemini AI, mail, uploads, games)
│   └── listOfPages.php           page titles, navigation mapping, and access rules
├── views/
│   ├── layout.php                shared page layout (header, navigation, footer)
│   └── structureOfPages/         HTML templates for each page
├── public/
│   ├── index.php                 page entry point
│   ├── api.php                   AJAX API entry point
│   ├── css/style.css             custom styles
│   ├── uploads/                  uploaded images (ignored by Git except .htaccess and .gitkeep)
│   └── js/
│       ├── main.js               header/footer setup and dynamic page script loader
│       ├── api.js                fetch/XHR API client
│       ├── ui.js                 shared UI components and async state handler
│       ├── fillingOfPages/       per-page scripts
│       └── interactive/          favourites, zoom viewer, puzzle game, zoom game
├── database/
│   ├── schema.sql, seed.sql      MySQL schema and sample artists
│   ├── Database.php              PDO database wrapper
│   └── *Repository.php           SQL queries per table
├── src/
│   ├── bootstrap.php             session setup, config loading, and DB initialization
│   ├── helpers.php               validation, auth, image upload, YouTube, and SMTP helpers
│   ├── routes.php                API action-to-controller route table
│   ├── controllers/              artist, artwork, auth, and admin controllers
│   └── interactive/              favourites, games, and Gemini recommendation controller
└── bin/create-admin.php          CLI script to create an administrator account
```
