<?php

declare(strict_types=1);

$order = [
    'id' => 501,
    'customer' => 'Zoë',
    'paid' => true,
    'items' => ['lamp', 'desk'],
    'note' => null,
    'link' => 'https://example.com/o/501',
];

echo json_encode($order, JSON_THROW_ON_ERROR), "\n\n";

echo json_encode(
    $order,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
), "\n";
