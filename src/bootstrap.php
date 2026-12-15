<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../database/Database.php';
require_once __DIR__ . '/../database/ArtistRepository.php';
require_once __DIR__ . '/../database/ArtworkRepository.php';
require_once __DIR__ . '/../database/FavoriteRepository.php';
require_once __DIR__ . '/../database/UserRepository.php';

// Keep the session cookie hidden from JavaScript and safer against cross-site requests
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_set_cookie_params([
    'httponly' => true,
    'lifetime' => 0,
    'path'     => '/',
    'samesite' => 'Lax',
    'secure' => $isHttps,
]);
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_start();
if (isset($_SESSION['last']) && time() - $_SESSION['last'] > 1800) {
    session_unset(); session_destroy(); session_start();
}
$_SESSION['last'] = time();


// Load main settings, then override them with config.local.php if it exists (for API keys/passwords)
$config = require __DIR__ . '/../config/config.php';
$localConfigFile = __DIR__ . '/../config/config.local.php';
if (is_file($localConfigFile)) {
    $config = array_replace_recursive($config, require $localConfigFile);
}

$database = new Database($config['db']);
