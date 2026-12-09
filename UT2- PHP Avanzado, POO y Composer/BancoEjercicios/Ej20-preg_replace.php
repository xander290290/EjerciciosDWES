<?php
$texto = 'texto   con espacios y   saltos de lÃ­nea';
$normalizado = preg_replace('/\s+/',' ', $texto);
echo $normalizado;
