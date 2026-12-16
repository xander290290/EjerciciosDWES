<?php
declare(strict_types=1);

use Parque\Controlador\RutasControlador;

require dirname(__DIR__) . '/vendor/autoload.php';

(new RutasControlador())->ejecutar();
