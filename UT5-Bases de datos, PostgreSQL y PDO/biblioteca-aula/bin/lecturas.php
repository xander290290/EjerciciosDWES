<?php

declare(strict_types=1);


$pdo = require dirname(__DIR__) . '/config/pdo.php';

echo "== query() + fetchAll(): todos los libros ==\n";
$consulta = $pdo->query('SELECT id, titulo FROM libros ORDER BY id');
$filas = $consulta->fetchAll();
print_r($filas);

echo "== prepare() + execute() + fetchAll(): libro 1 ==\n";
$consulta = $pdo->prepare('SELECT id, titulo FROM libros WHERE id = :id');
$consulta->execute(['id' => 1]);
print_r($consulta->fetchAll());

echo "== fetch() y luego fetchAll() sobre el mismo resultado ==\n";
$consulta = $pdo->query('SELECT id, titulo FROM libros ORDER BY id');
$primera = $consulta->fetch();
$resto = $consulta->fetchAll();
echo 'Primera: ' . $primera['titulo'] . ' · quedan ' . count($resto) . " filas\n";
var_export($consulta->fetch());
echo PHP_EOL;
var_export($consulta->fetchAll());
echo PHP_EOL;

echo "== Modos de lectura con los géneros ==\n";
$sql = 'SELECT id, nombre FROM generos ORDER BY nombre';
$filas = $pdo->query($sql)->fetchAll();
$porId = $pdo->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
print_r($filas);
print_r($porId);
