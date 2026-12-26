# Art Gallery

Web application for exploring classical paintings and artists, saving favourites, playing interactive art games, and getting artwork recommendations powered by Google Gemini.

**Tech stack:** PHP 8 · MySQL (PDO) · Bootstrap 5 · Vanilla JavaScript (ES Modules / AJAX) · OpenSeadragon · Google Gemini API

## Features

- **Artists & Artworks Catalog:** Browse painters, view biographies and embedded YouTube videos, search artworks by title or artist, and inspect paintings with a deep-zoom OpenSeadragon viewer.
- **Gemini AI Recommendations:** Describe what kind of art you like on the Artworks page and get curated recommendations from the gallery catalogue.
- **User Accounts & Favourites:** Register, log in, reset forgotten passwords via email (SMTP), and save favourite artworks to your Profile.
- **Interactive Games:**
  - **Puzzle:** Flip and rotate painting (16 pieces) tiles into the correct orientation.
  - **Zoom:** Pan around a zoomed-in painting and find its centre.
- **Admin Panel:** Create, edit, and delete artists and artworks with image upload validation (JPG/PNG, max 5 MB).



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
