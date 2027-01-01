<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
require __DIR__ . '/src/Router.php';
require __DIR__ . '/src/middleware.php';

use Nyholm\Psr7\Factory\Psr17Factory;

$router = new Router();
$router->add('GET', '/hello/{name}', fn (string $name): string => "Hello $name!");
$router->add('GET', '/crash', fn () => throw new LogicException('The password is "swordfish".'));

$factory = new Psr17Factory();
$log = [];
$app = new Pipeline([
    new SecurityHeaders(),
    new ErrorHandler($factory, function (string $line) use (&$log): void {
        $log[] = $line;
    }),
], new RouterHandler($router, $factory));

foreach (['GET /hello/Asha', 'GET /nowhere', 'POST /hello/Asha', 'GET /crash'] as $line) {
    $response = $app->handle($factory->createServerRequest(...explode(' ', $line)));
    $text = preg_replace('/[a-f0-9]{8}/', '(id)', (string) $response->getBody());
    echo "$line\n  {$response->getStatusCode()} $text\n";
}
echo "\nReferrer-Policy: ", $response->getHeaderLine('Referrer-Policy'), "\n";
echo 'In our log: ', preg_replace('/[a-f0-9]{8}/', '(id)', $log[0]), "\n";
