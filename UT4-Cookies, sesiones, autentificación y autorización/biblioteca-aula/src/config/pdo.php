<?php

declare(strict_types=1);

use App\Controlador\ConnectionFactory;
use Dotenv\Dotenv;

$raiz = dirname(__DIR__);
require_once $raiz . '/vendor/autoload.php';

$dotenv = Dotenv::createImmutable($raiz);
$dotenv->load();
$defaultConfig = [
    'DB_HOST' => $_ENV['DB_HOST'] ?? 'localhost',
    'DB_PORT' => $_ENV['DB_PORT'] ?? '3306',
    'DB_NAME' => $_ENV['DB_NAME'] ?? 'my_database',
    'DB_USER' => $_ENV['DB_USER'] ?? 'root',
    'DB_PASSWORD' => $_ENV['DB_PASSWORD'] ?? '',
];