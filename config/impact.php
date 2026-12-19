<?php

return [
    'factors' => [
        // water = m3 per kg, co2 = kg CO2e per kg
        'cotton'    => ['water' => 10.0, 'co2' => 5.9],
        'denim'     => ['water' => 12.0, 'co2' => 9.5],
        'polyester' => ['water' => 0.07, 'co2' => 5.5],
        'wool'      => ['water' => 2.0,  'co2' => 25.0],
        'other'     => ['water' => 5.0,  'co2' => 10.0],
        'default'   => ['water' => 8.0,  'co2' => 10.0],
    ],
    'pathway_multiplier' => [
        'donation' => 1.0,
        'upcycle'  => 0.6,
    ],
];
