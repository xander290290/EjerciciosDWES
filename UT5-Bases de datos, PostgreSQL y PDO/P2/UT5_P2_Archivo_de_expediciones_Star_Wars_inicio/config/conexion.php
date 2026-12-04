<?php

declare(strict_types=1);

use Archivo\Infraestructura\ConnectionFactory;

$configuracion = require __DIR__ . '/base_datos.php';

return (new ConnectionFactory($configuracion))->crear();
