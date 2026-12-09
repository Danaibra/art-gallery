<?php

require __DIR__ . '/../src/bootstrap.php';

if ($argc !== 4) {
    echo "Usage: php bin/create-admin.php \"Name\" email password\n";
    exit(1);
}

$name = $argv[1];
$email = strtolower($argv[2]);
$password = $argv[3];

$users = new UserRepository($database);
$users->create($name, $email, password_hash($password, PASSWORD_DEFAULT), 'admin');

echo "Admin account created.\n";
