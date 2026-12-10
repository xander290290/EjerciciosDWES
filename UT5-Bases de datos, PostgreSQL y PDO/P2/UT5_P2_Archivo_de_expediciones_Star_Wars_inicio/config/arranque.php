<?php

declare(strict_types=1);

use Archivo\Seguridad\Sesion;

$raiz = dirname(__DIR__);
require_once $raiz . '/vendor/autoload.php';

$archivoEntorno = $raiz . '/.env';
if (is_file($archivoEntorno)) {
    $variablesEntorno = parse_ini_file($archivoEntorno, false, INI_SCANNER_RAW);
    if ($variablesEntorno === false) {
        throw new RuntimeException('No se pudo leer el archivo de configuración .env.');
    }

    foreach ($variablesEntorno as $nombre => $valor) {
        if (!array_key_exists($nombre, $_ENV)) {
            $_ENV[$nombre] = $valor;
        }
    }
}

Sesion::iniciar();
