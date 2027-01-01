<?php

declare(strict_types=1);

$lamp = ['name' => 'Lamp', 'price' => 799];
header('Vary: Accept');

if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
    header('Content-Type: application/json');
    echo json_encode($lamp, JSON_THROW_ON_ERROR);
} else {
    echo "<h1>{$lamp['name']}</h1><p>{$lamp['price']} rupees</p>";
}
