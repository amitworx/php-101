<?php

declare(strict_types=1);

require __DIR__ . '/../../../vendor/autoload.php';

use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7Server\ServerRequestCreator;

$factory = new Psr17Factory();
$request = new ServerRequestCreator($factory, $factory, $factory, $factory)->fromGlobals();

$response = $factory->createResponse(200)->withHeader('X-Path', $request->getUri()->getPath());
$response->getBody()->write('Method: ' . $request->getMethod());

http_response_code($response->getStatusCode());
foreach ($response->getHeaders() as $name => $values) {
    foreach ($values as $value) {
        header("$name: $value", replace: false);
    }
}
echo $response->getBody();
