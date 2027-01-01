<?php

declare(strict_types=1);

/** @return array{name: string, price: int} */
function readProduct(string $json): array
{
    $data = json_decode($json, associative: true, flags: JSON_THROW_ON_ERROR);

    if (!is_array($data) || !is_string($data['name'] ?? null) || !is_int($data['price'] ?? null)) {
        throw new UnexpectedValueException('A product needs a name and a whole-number price.');
    }

    return ['name' => $data['name'], 'price' => $data['price']];
}

foreach (['{"name": "Lamp", "price": 799, "admin": true}', '{"name": "Lamp", "price": "free"}'] as $json) {
    try {
        echo json_encode(readProduct($json)), "\n";
    } catch (UnexpectedValueException $problem) {
        echo 'Refused: ', $problem->getMessage(), "\n";
    }
}
