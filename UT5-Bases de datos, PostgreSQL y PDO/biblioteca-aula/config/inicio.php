<?php

declare(strict_types=1);


use App\Repository\{ArchivoJson, JsonUsuarioRepository, PdoLibroRepository, PdoOpcionesRepository};

require_once dirname(__DIR__) . '/vendor/autoload.php';

\App\Soporte\iniciarSesion();

$pdo = require dirname(__DIR__) . '/config/pdo.php';

$usuarios = new JsonUsuarioRepository(new ArchivoJson(dirname(__DIR__) . '/var/usuarios.json'));

$libros = new PdoLibroRepository($pdo);

$opciones = new PdoOpcionesRepository($pdo);

$usuarioId = $_SESSION['usuario_id'] ?? null;
$usuarioActual = is_int($usuarioId) ? $usuarios->buscarPorId($usuarioId) : null;

return compact('usuarios', 'libros', 'opciones', 'usuarioActual');
