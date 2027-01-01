<?php

declare(strict_types=1);

require __DIR__ . '/src/Router.php';

$router = new Router();
$router->add('GET', '/', fn (): string => 'Welcome!');
$router->add('GET', '/products/{id:\d+}', fn (string $id): string => "Product number $id");
$router->add('POST', '/products', fn (): string => 'A new product');
$router->add('GET', '/authors/{name}/books', fn (string $name): string => "Books by $name");

$requests = [
    'GET /', 'GET /products/17', 'GET /products/lamp', 'POST /products', 'GET /products',
    'GET /authors/Mira%20Sen/books',
];
foreach ($requests as $request) {
    [$method, $path] = explode(' ', $request);
    try {
        [$handler, $parameters] = $router->match($method, $path);
        echo "$request => ", $handler(...$parameters), "\n";
    } catch (NotFound | WrongMethod $problem) {
        echo "$request => {$problem->getMessage()}\n";
    }
}
