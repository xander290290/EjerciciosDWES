<?php
require_once __DIR__ . '/Ej38-Convertir registros en objetos.php';
function filtrar (array $array) {
    return array_filter($array,
        fn (Libro $l): bool =>
        $l->disponible === true
    );
}
$disponibles = filtrar($objetosLibro);
$objeto10 = array_find($disponibles,
    fn (Libro $l): bool =>
    $l->id === 10
);
print_r($disponibles);
if (!empty($objeto10)){
    $objeto10->prestar();
    echo ($objeto10->disponible? 'true' : 'false') . PHP_EOL; 
}
echo $objetosLibro[0]->disponible? 'true' : 'false' . PHP_EOL;
$disponibles = filtrar($disponibles); 
print_r($disponibles); 
$objeto99 = array_find($disponibles,
    fn (Libro $l): bool =>
    $l->id === 99
);
echo ($objeto99?->titulo?? 'Libro no encontrado');
