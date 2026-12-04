<?php

declare(strict_types=1);

use Archivo\Controlador\ExpedicionesControlador;
use Archivo\Repositorio\CatalogoRepository;
use Archivo\Repositorio\ExpedicionRepository;

require dirname(__DIR__) . '/config/arranque.php';
$pdo = require dirname(__DIR__) . '/config/conexion.php';

(new ExpedicionesControlador(new ExpedicionRepository($pdo), new CatalogoRepository($pdo)))->registrar($_SERVER['REQUEST_METHOD'], $_POST);
