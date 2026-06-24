<?php

/**
 * catalogo_combos.php
 * Catálogo de combos disponibles para el desafío "Anotador de Combos".
 * Devuelve un arreglo asociativo id => datos del combo.
 */

declare(strict_types=1);

return [
    'combo-clasico' => [
        'nombre' => 'Combo Clásico',
        'detalle' => 'Hamburguesa simple + papas medianas + gaseosa',
        'precio' => 4500,
    ],
    'combo-doble' => [
        'nombre' => 'Combo Doble',
        'detalle' => 'Hamburguesa doble + papas grandes + gaseosa',
        'precio' => 6200,
    ],
    'combo-veggie' => [
        'nombre' => 'Combo Veggie',
        'detalle' => 'Medallón de garbanzos + papas medianas + limonada',
        'precio' => 5300,
    ],
    'combo-pollo' => [
        'nombre' => 'Combo Pollo Crispy',
        'detalle' => 'Sándwich de pollo crispy + papas medianas + gaseosa',
        'precio' => 5800,
    ],
];
