<?php

require __DIR__ . '/../src/bootstrap.php';

$listOfPages = require __DIR__ . '/../config/listOfPages.php';

$slug = 'home';
if (isset($_GET['page']) && is_string($_GET['page'])) {
    $slug = $_GET['page'];
}

if (!isset($listOfPages[$slug])) {
    http_response_code(404);
    $slug = 'not-found';
}
if ($slug === 'artwork' || $slug === 'artist') {
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $found = false;
    if ($id !== false) {
        $found = ($slug === 'artwork')
            ? (new ArtworkRepository($database))->find(0, $id) !== null
            : (new ArtistRepository($database))->find($id) !== null;
    }
    if (!$found) {
        http_response_code(404);
        $slug = 'not-found';
    }
}
$page = $listOfPages[$slug];

// Guests get sent to Login; normal users trying to open Admin get sent to Home
$status = accessStatus($page['access']);
if ($status === 401) {
    header('Location: index.php?page=login');
    exit;
}
if ($status === 403) {
    header('Location: index.php?page=home');
    exit;
}

$user = currentUser();
require __DIR__ . '/../views/layout.php';
