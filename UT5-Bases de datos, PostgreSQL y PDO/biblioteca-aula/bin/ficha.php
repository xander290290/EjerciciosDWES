<?php

declare(strict_types=1);


use App\Repository\PdoCatalogoAulaRepository;

$id = filter_var($argv[1] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 2147483647],
]);
if ($id === false) {
    fwrite(STDERR, "Uso: php bin/ficha.php <id positivo>\n");
    exit(1);
}

$pdo = require dirname(__DIR__) . '/config/pdo.php';

$catalogo = new PdoCatalogoAulaRepository($pdo);
$ficha = $catalogo->buscarPorId($id);

var_dump($ficha);
echo $ficha === null ? "No existe el libro $id\n" : "Título: {$ficha->titulo}\n";
