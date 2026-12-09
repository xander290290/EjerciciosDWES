<?php
$catalogo = [
    10 => [
        'titulo' => 'El Quijote',
        'autor' => 'Cervantes'
    ],
    20 => [
        'titulo' => '1984',
        'autor' => 'George Orwell'
    ],
    30 => [
        'titulo' => 'Cien aÃ±os de soledad',
        'autor' => 'GarcÃ­a MÃ¡rquez'
    ]
];
uasort(
    $catalogo,
    fn (array $a, array $b): int => $a['titulo'] <=> $b['titulo']
);
print_r($catalogo); 
