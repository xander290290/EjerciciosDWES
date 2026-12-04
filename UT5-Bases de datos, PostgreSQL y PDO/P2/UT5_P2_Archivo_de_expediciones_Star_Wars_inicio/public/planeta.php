<?php

declare(strict_types=1);

use Archivo\Controlador\PlanetasControlador;
use Archivo\Repositorio\PlanetaRepository;

require dirname(__DIR__) . '/config/arranque.php';
$pdo = require dirname(__DIR__) . '/config/conexion.php';

(new PlanetasControlador(new PlanetaRepository($pdo)))->mostrar($_SERVER['REQUEST_METHOD'], $_GET);
