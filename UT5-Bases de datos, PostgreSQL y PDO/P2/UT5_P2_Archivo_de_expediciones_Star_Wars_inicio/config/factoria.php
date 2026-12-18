<?php

declare(strict_types=1);

use Archivo\Infraestructura\FactoriaPDO;

// Cargar después de config/arranque.php, que deja las variables de .env en $_ENV.
return new FactoriaPDO([
    'host' => $_ENV['DB_HOST'],
    'puerto' => $_ENV['DB_PORT'],
    'base' => $_ENV['DB_NAME'],
    'usuario' => $_ENV['DB_USER'],
    'contrasena' => $_ENV['DB_PASSWORD'],
]);
