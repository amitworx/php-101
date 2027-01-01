<?php

declare(strict_types=1);

require __DIR__ . '/../src/PhotoStore.php';

header('Content-Type: text/plain; charset=UTF-8');

try {
    $store = new PhotoStore(__DIR__ . '/../out_photos');
    $name = $store->save($_FILES['photo'] ?? null);
    http_response_code(201);
    echo "/photo.php?name=$name";
} catch (DomainException $problem) {
    http_response_code(422);
    echo $problem->getMessage();
}
