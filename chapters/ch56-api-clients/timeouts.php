<?php

// Output varies from run to run.
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
require __DIR__ . '/../../tools/Site.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\TransferException;

$shop = new Site(__DIR__ . '/site', __DIR__ . '/site/shop.php');
$http = new Client(['base_uri' => "http://$shop->host", 'connect_timeout' => 1, 'timeout' => 0.3]);

$start = microtime(true);
try {
    $http->get('/slow');
} catch (TransferException $problem) {
    echo 'We gave up after ', round(microtime(true) - $start, 1), " seconds\n";
}
