<?php

declare(strict_types=1);

require __DIR__ . '/../../../vendor/autoload.php';
require __DIR__ . '/../src/Router.php';
require __DIR__ . '/../src/middleware.php';

use Nyholm\Psr7\Factory\Psr17Factory;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

// 1. 405, because the path exists, but only for GET.

// 2. The pattern allows no braces inside a parameter, so \d{4} isn't recognised. \d\d\d\d works.
//    (Or change [^{}]+ in the router to (?:[^{}]|\{\d+\})+ to allow counts.)
$router = new Router();
$router->add('GET', '/posts/{year:\d\d\d\d}/{slug:[a-z0-9-]+}', fn (string $year, string $slug): string => "$slug in $year");
[$handler, $parameters] = $router->match('GET', '/posts/2027/hello-world');
assert($handler(...$parameters) === 'hello-world in 2027');

// 3. It doesn't call $next once the limit is reached.
$count = ['total' => 0];
$limit = function (string $request, Closure $next) use (&$count): string {
    return ++$count['total'] > 3 ? '429 Slow down' : $next($request);
};
$answers = array_map(fn (int $i): string => $limit("/$i", fn (string $r): string => "200 $r"), range(1, 4));
assert($answers === ['200 /1', '200 /2', '200 /3', '429 Slow down']);

// 4. Something on the way in, and something on the way out.
final readonly class RequestId implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $id = bin2hex(random_bytes(8));

        return $handler->handle($request->withAttribute('id', $id))->withHeader('X-Request-Id', $id);
    }
}
$factory = new Psr17Factory();
$app = new Pipeline([new RequestId()], new RouterHandler($router, $factory));
$response = $app->handle($factory->createServerRequest('GET', '/posts/2027/tea'));
assert(preg_match('/^[a-f0-9]{16}$/', $response->getHeaderLine('X-Request-Id')) === 1);

echo "All checks passed.\n";
