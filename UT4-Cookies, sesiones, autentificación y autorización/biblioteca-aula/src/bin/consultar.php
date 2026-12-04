<?php

declare(strict_types=1);

$id = filter_var($argv[1] ?? null, FILTER_VALIDATE_INT, [
    'options' => [
        'min_range' => 1,
        'max_range' => 298479283749
    ]]);

$pdo = require dirname(__DIR__) . '/config/pdo.php';
$sql = 'SELECT * FROM users WHERE id = :id';
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$file = $stmt->fetch();

var_export($file);