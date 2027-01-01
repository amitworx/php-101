<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
require __DIR__ . '/../../tools/Site.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

$shop = new Site(__DIR__ . '/site', __DIR__ . '/site/shop.php');
$http = new Client([
    'base_uri' => "http://$shop->host",
    'timeout' => 5,
    'connect_timeout' => 2,
    'headers' => ['Accept' => 'application/json', 'User-Agent' => 'BookDemo/1.0'],
]);

$answer = $http->get('/products', ['query' => ['color' => 'red & white']]);
echo $answer->getStatusCode(), ' ', $answer->getBody(), "\n";

$answer = $http->post('/orders', ['json' => ['product' => 3, 'quantity' => 2]]);
$order = json_decode((string) $answer->getBody(), true, flags: JSON_THROW_ON_ERROR);
echo "Order number {$order['id']}\n";

try {
    $http->get('/products/99');
} catch (ClientException $problem) {
    echo $problem->getResponse()->getStatusCode(), ' ', $problem->getResponse()->getBody(), "\n";
}
