<?php
$texto = "Desarrollo Web con PHP";
$aparece = str_contains($texto, 'PHP'); 
$posicion = strpos($texto, 'PHP'); 
echo 'Aparece?: ' . ($aparece ? 'true' : 'false') . '<br>';
echo ($aparece ? 'Posicion: ' . $posicion : 'No aparece');
