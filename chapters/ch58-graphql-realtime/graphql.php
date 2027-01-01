<?php

declare(strict_types=1);

require __DIR__ . '/src/shop_schema.php';

use GraphQL\GraphQL;

$ask = function (string $query, ?array $user): void {
    $data = new ShopData();
    $result = GraphQL::executeQuery(shopSchema($data), $query, contextValue: $user)->toArray();
    echo json_encode($result['data'] ?? $result['errors'][0]['message']), "\n";
    echo '  database: ', $data->queries === [] ? 'nothing' : implode(' | ', $data->queries), "\n";
};
$admin = ['id' => 9, 'admin' => true];
$asha = ['id' => 1, 'admin' => false];

$ask('{ orders(first: 2) { total } }', $admin);
$ask('{ orders { id customer { name email } } }', $admin);
$ask('{ orders { id customer { name } } }', $asha);
$ask('{ orders { id } }', null);
$ask('{ orders { secret } }', $admin);
