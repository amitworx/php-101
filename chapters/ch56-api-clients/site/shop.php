<?php

declare(strict_types=1);

// A pretend shop, somewhere on the internet.
header('Content-Type: application/json');
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === '/products') {
    echo json_encode(['color' => $_GET['color'] ?? null, 'products' => ['Mug', 'Scarf']]);
} elseif ($path === '/orders') {
    $order = json_decode((string) file_get_contents('php://input'), true);
    http_response_code(201);
    echo json_encode(['id' => 1000 + $order['product'], 'quantity' => $order['quantity']]);
} elseif ($path === '/slow') {
    sleep(2);
    echo '{"done": true}';
} else {
    http_response_code(404);
    echo '{"title": "No such product"}';
}
