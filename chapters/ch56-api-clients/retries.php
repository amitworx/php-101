<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

function shouldRetry(int $retries, RequestInterface $request, ?ResponseInterface $response, ?Throwable $problem): bool
{
    $repeatable = in_array($request->getMethod(), ['GET', 'HEAD', 'PUT', 'DELETE'], true)
        || $request->hasHeader('Idempotency-Key');
    $temporary = $problem instanceof ConnectException
        || in_array($response?->getStatusCode(), [429, 502, 503, 504], true);

    return $retries < 3 && $repeatable && $temporary;
}

function pauseMs(int $retries, ?ResponseInterface $response): int
{
    $wish = $response?->getHeaderLine('Retry-After') ?? '';
    if (ctype_digit($wish)) {
        return min(30, (int) $wish) * 1000;
    }
    $max = 100 * 2 ** $retries;

    return random_int(intdiv($max, 2), $max);
}

// Pretend answers, in this order
$mock = new MockHandler([
    new ConnectException('Nobody there', new Request('GET', '/stock')),
    new Response(503),
    new Response(200, [], '{"lamps": 4}'),
    new Response(503),
]);
$stack = HandlerStack::create($mock);
$stack->push(Middleware::retry(shouldRetry(...), pauseMs(...)));
$http = new Client(['handler' => $stack, 'http_errors' => false]);

echo $http->get('https://shop.example/stock')->getBody(), ", and {$mock->count()} answer is left\n";
echo $http->post('https://shop.example/orders')->getStatusCode(), ", and {$mock->count()} are left\n";
echo pauseMs(1, new Response(429, ['Retry-After' => '7'])), " ms, because they asked for it\n";
