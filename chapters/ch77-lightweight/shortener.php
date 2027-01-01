<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
require __DIR__ . '/src/app.php';

use Nyholm\Psr7\ServerRequest;

$app = makeApp(new PDO('sqlite::memory:'));

function show(Slim\App $app, string $method, string $path, string $json = ''): string
{
    $response = $app->handle(new ServerRequest($method, $path, ['Content-Type' => 'application/json'], $json));
    echo "$method $path\n  ", $response->getStatusCode(), ' ', $response->getHeaderLine('Location') ?: json_encode(json_decode((string) $response->getBody()), JSON_UNESCAPED_SLASHES), "\n";

    return (string) $response->getBody();
}

$short = json_decode(show($app, 'POST', '/links', '{"url": "https://www.php.net/manual/en/"}'))->short;
show($app, 'GET', $short);
show($app, 'GET', '/abcdefg');
show($app, 'POST', '/links', '{"url": "javascript:alert(1)"}');
