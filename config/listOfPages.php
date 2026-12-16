<?php

$openSeadragon = 'https://cdn.jsdelivr.net/npm/openseadragon@4.1.0/build/openseadragon/openseadragon.min.js';

return [
    'home' => ['title' => 'Home', 'nav' => 'home', 'access' => 'public', 'scripts' => []],
    'artists' => ['title' => 'Artists', 'nav' => 'artists', 'access' => 'public', 'scripts' => []],
    'artist' => ['title' => 'Artist', 'nav' => 'artists', 'access' => 'public', 'scripts' => []],
    'artworks' => ['title' => 'Artworks', 'nav' => 'artworks', 'access' => 'public', 'scripts' => []],
    'artwork' => ['title' => 'Artwork', 'nav' => 'artworks', 'access' => 'public', 'scripts' => [$openSeadragon]],
    'games' => ['title' => 'Games', 'nav' => 'games', 'access' => 'public', 'scripts' => []],
    'game' => ['title' => 'Game', 'nav' => 'games', 'access' => 'public', 'scripts' => [$openSeadragon]],
    'credits' => ['title' => 'Credits & Sources', 'nav' => 'credits', 'access' => 'public', 'scripts' => []],
    'help' => ['title' => 'Help', 'nav' => 'help', 'access' => 'public', 'scripts' => []],
    'login' => ['title' => 'Login', 'nav' => 'login', 'access' => 'public', 'scripts' => []],
    'profile' => ['title' => 'Profile', 'nav' => 'profile', 'access' => 'user', 'scripts' => []],
    'admin' => ['title' => 'Admin', 'nav' => 'admin', 'access' => 'admin', 'scripts' => []],
    'not-found' => ['title' => 'Page not found', 'nav' => '', 'access' => 'public', 'scripts' => []],
];
