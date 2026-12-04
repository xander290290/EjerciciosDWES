<?php

declare(strict_types=1);


use App\Model\NuevoLibro;
use App\Repository\PdoLibroRepository;

$pdo = require dirname(__DIR__) . '/config/pdo.php';

$libros = new PdoLibroRepository($pdo);

$pdo->beginTransaction();

try {
    $id = $libros->guardar(new NuevoLibro('Ensayo de aula', 1, 1, 96, false));
    echo "Nuevo ID: $id\n";

    var_dump($libros->buscarPorId($id));

    var_dump($libros->actualizar($id, 'Ensayo revisado', 100));
    var_dump($libros->buscarPorId($id));
    var_dump($libros->actualizar(999999, 'No existe', 10));

    var_dump($libros->eliminar($id));
    var_dump($libros->buscarPorId($id));
    var_dump($libros->eliminar($id));

    try {
        $libros->eliminar(2);
    } catch (PDOException $e) {
        echo "Borrado bloqueado (SQLSTATE {$e->getCode()}): el libro 2 tiene préstamos\n";
    }
} finally {
    $pdo->rollBack();
}

echo "rollBack(): la tabla libros vuelve a tener " . count($libros->buscarTodos()) . " libros\n";
