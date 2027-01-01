<?php

declare(strict_types=1);

$products = [1 => 'Lamp', 2 => 'Desk'];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!is_int($id)) {
    http_response_code(400);
    exit('The id must be a number.');
}
if (!isset($products[$id])) {
    http_response_code(404);
    exit('There\'s no such product.');
}

echo $products[$id];
