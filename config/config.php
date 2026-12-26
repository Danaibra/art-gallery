<?php

$config = [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'name' => getenv('DB_NAME') ?: 'art_gallery',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],

    'gemini' => [
        'key' => getenv('GEMINI_API_KEY') ?: '',
        'model' => 'gemini-3.1-flash-lite',
    ],

    'mail' => [
            'app_url' => getenv('APP_URL') ?: 'http://localhost/art-gallery/public',
            'host' => getenv('MAIL_HOST') ?: '',
            'port' => 587,
            'encryption' => 'tls',
            'username' => getenv('MAIL_USERNAME') ?: '',
            'password' => getenv('MAIL_PASSWORD') ?: '',
            'from_email' => getenv('MAIL_FROM') ?: 'no-reply@artgallery.local',
            'from_name' => 'Art Gallery',
            'reset_minutes' => 60,
        ],

    'upload' => [
        'dir' => __DIR__ . '/../public/uploads',
        'max_bytes' => 5 * 1024 * 1024,
        'types' => [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        ],
    ],

    'games' => [
        [
            'id' => 'puzzle',
            'title' => 'Puzzle',
            'description' => 'Flip and rotate the 16 tiles until the painting is right side up.',
            'difficulty' => 'Easy',
        ],
        [
            'id' => 'zoom',
            'title' => 'Zoom: find the centre',
            'description' => 'Tap the centre of the zoomed-in painting. Found it? Well done!',
            'difficulty' => null,
        ],
    ],
];
$localConfig = __DIR__ . '/config.local.php';
if (file_exists($localConfig)) {
    $config = array_replace_recursive($config, require $localConfig);
}

return $config;
