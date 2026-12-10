<?php

declare(strict_types=1);

return [
    'host' => '127.0.0.1',
    'puerto' => $_ENV['POSTGRES_HOST_PORT'] ?? '5546',
    'base' => $_ENV['POSTGRES_DB'],
    'usuario' => $_ENV['POSTGRES_USER'],
    'contrasena' => $_ENV['POSTGRES_PASSWORD'],
];
