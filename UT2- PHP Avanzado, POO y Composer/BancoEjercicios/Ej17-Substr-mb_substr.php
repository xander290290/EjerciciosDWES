<?php
$codigo = 'LIB-2026-0042';
$tipo = substr($codigo, 0, 3);
$numero = substr($codigo, -4); 
$titulo = 'DrÃ¡cula';
$inicio = mb_substr($titulo, 0, 3, 'UTF-8'); 
echo $tipo . '<br>';
echo $numero . '<br>';
echo $inicio;
