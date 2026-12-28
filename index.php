<?php

declare(strict_types=1);
use Learn\Php\Database;

require __DIR__ . '/vendor/autoload.php';

use Learn\Php\User;

$user = new User();

echo $user->hello('Hoang') . PHP_EOL;

$database = new Database();

$pdo = $database->getConnection();

echo "Database connected successfully!" . PHP_EOL;
