<?php

require_once __DIR__ . '/controllers/ArtistController.php';
require_once __DIR__ . '/controllers/ArtworkController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/interactive/FavoriteController.php';
require_once __DIR__ . '/interactive/GameController.php';
require_once __DIR__ . '/interactive/RecommendationController.php';

$artists = new ArtistRepository($database);
$artworks = new ArtworkRepository($database);
$favorites = new FavoriteRepository($database);
$users = new UserRepository($database);

$artistController = new ArtistController($artists);
$artworkController = new ArtworkController($artworks);
$authController = new AuthController($users, $favorites, $config['mail']);
$adminController = new AdminController($artworks, $artists, $config['upload']);
$favoriteController = new FavoriteController($favorites, $artworks);
$gameController = new GameController($artworks, $config['games']);
$recommendationController = new RecommendationController($artworks, $config['gemini']);

// Maps each ?action= name to a controller function, HTTP method (GET/POST), and who can use it
function route($handler, $method = 'GET', $access = 'public')
{
    return ['handler' => $handler, 'method' => $method, 'access' => $access];
}

return [
    'artists.list' => route([$artistController, 'index']),
    'artists.popular' => route([$artistController, 'popular']),
    'artists.get' => route([$artistController, 'show']),
    'artworks.list' => route([$artworkController, 'index']),
    'artworks.get' => route([$artworkController, 'show']),
    'games.list' => route([$gameController, 'index']),
    'games.round' => route([$gameController, 'round']),
    'recommend' => route([$recommendationController, 'create'], 'POST'),

    'auth.register' => route([$authController, 'register'], 'POST'),
    'auth.login' => route([$authController, 'login'], 'POST'),
    'auth.forgot' => route([$authController, 'forgot'], 'POST'),
    'auth.reset' => route([$authController, 'reset'], 'POST'),
    'auth.logout' => route([$authController, 'logout'], 'POST'),
    'auth.me' => route([$authController, 'me'], 'GET', 'user'),

    'favorites.list' => route([$favoriteController, 'index'], 'GET', 'user'),
    'favorites.toggle' => route([$favoriteController, 'toggle'], 'POST', 'user'),

    'admin.artwork.save' => route([$adminController, 'saveArtwork'], 'POST', 'admin'),
    'admin.artwork.delete' => route([$adminController, 'deleteArtwork'], 'POST', 'admin'),
    'admin.artist.save' => route([$adminController, 'saveArtist'], 'POST', 'admin'),
    'admin.artist.delete' => route([$adminController, 'deleteArtist'], 'POST', 'admin'),
];
