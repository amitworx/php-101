<?php

declare(strict_types=1);

// A tiny API. The "login" is a header, to keep it short. Don't do that in real life.
header('Content-Type: application/json');
$users = ['key-asha' => ['id' => 1, 'admin' => false], 'key-ben' => ['id' => 2, 'admin' => false], 'key-admin' => ['id' => 3, 'admin' => true]];
$orders = [10 => ['id' => 10, 'owner' => 1, 'total' => 300], 11 => ['id' => 11, 'owner' => 2, 'total' => 900]];

$user = $users[$_SERVER['HTTP_X_KEY'] ?? ''] ?? null;
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

[$status, $answer] = match (true) {
    $user === null => [401, ['title' => 'Please log in']],
    preg_match('~^/orders/(\d+)$~D', $path, $m) !== 1 => [404, ['title' => 'Not found']],
    !isset($orders[$m[1]]), !$user['admin'] && $orders[$m[1]]['owner'] !== $user['id'] => [404, ['title' => 'Not found']],
    $_SERVER['REQUEST_METHOD'] === 'GET' => [200, $orders[$m[1]]],
    $_SERVER['REQUEST_METHOD'] === 'DELETE' => $user['admin'] ? [204, null] : [403, ['title' => 'Only admins may do that']],
    default => [405, ['title' => 'Method not allowed']],
};
http_response_code($status);
echo $answer === null ? '' : json_encode($answer);
