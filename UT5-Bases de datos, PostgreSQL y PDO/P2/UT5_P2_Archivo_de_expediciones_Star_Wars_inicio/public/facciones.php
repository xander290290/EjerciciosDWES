<?php

declare(strict_types=1);

use Archivo\Controlador\FaccionesControlador;

require dirname(__DIR__) . '/config/arranque.php';
$factoria = require dirname(__DIR__) . '/config/factoria.php';

(new FaccionesControlador($factoria))->mostrar($_SERVER['REQUEST_METHOD'], $_GET, $_POST);
