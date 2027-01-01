<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Nyholm\Psr7\Factory\Psr17Factory;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final readonly class GreetingPage
{
    public function __construct(private ResponseFactoryInterface $responses) {}

    public function __invoke(ServerRequestInterface $request): ResponseInterface
    {
        $name = $request->getQueryParams()['name'] ?? 'stranger';
        $response = $this->responses->createResponse(200)
            ->withHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->getBody()->write("Hello $name!");

        return $response;
    }
}

$factory = new Psr17Factory();
$page = new GreetingPage($factory);

$request = $factory->createServerRequest('GET', '/hello')->withQueryParams(['name' => 'Asha']);
$response = $page($request);

echo $response->getStatusCode(), ' ', $response->getHeaderLine('Content-Type'), "\n";
echo $response->getBody(), "\n";
