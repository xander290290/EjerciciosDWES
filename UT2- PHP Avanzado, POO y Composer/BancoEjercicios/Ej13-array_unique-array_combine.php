<?php
$generos = ['terror','fantasia','comedia','comedia','terror','comedia'];
$generosUnicos = array_unique($generos); 
$claves = ['tr','fa','co'];
$arrayCombinado = array_combine($claves, $generosUnicos); 
print_r($arrayCombinado); 
