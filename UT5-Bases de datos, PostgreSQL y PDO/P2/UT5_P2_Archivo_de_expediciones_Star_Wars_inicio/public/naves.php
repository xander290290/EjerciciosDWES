<?php

declare(strict_types=1);

use Archivo\Controlador\NavesControlador;
use Archivo\Repositorio\NaveRepository;

require dirname(__DIR__) . '/config/arranque.php';
$pdo = require dirname(__DIR__) . '/config/conexion.php';

(new NavesControlador(new NaveRepository($pdo)))->listar($_SERVER['REQUEST_METHOD']);
