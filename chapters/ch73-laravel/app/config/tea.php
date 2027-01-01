<?php

declare(strict_types=1);

return [
    'grams_per_cup' => (float) env('TEA_GRAMS', 2.5),

    'teas' => [
        'assam' => ['name' => 'Assam', 'minutes' => 4, 'caffeine' => true],
        'sencha' => ['name' => 'Sencha', 'minutes' => 2, 'caffeine' => true],
        'rooibos' => ['name' => 'Rooibos', 'minutes' => 7, 'caffeine' => false],
    ],
];
