<?php

declare(strict_types=1);

require __DIR__ . '/../../../vendor/autoload.php';
require __DIR__ . '/../src/app.php';

use Nyholm\Psr7\ServerRequest;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;

$pdo = new PDO('sqlite::memory:');
$app = makeApp($pdo);

// 1. A route of its own. In a larger application, the SQL would be in Links.
$app->get('/links/{code}', function (Request $request, Response $response, array $args) use ($pdo): Response {
    $query = $pdo->prepare('SELECT clicks FROM links WHERE code = ?');
    $query->execute([$args['code']]);
    $clicks = $query->fetchColumn();
    $response->getBody()->write(json_encode(['clicks' => $clicks === false ? null : (int) $clicks], JSON_THROW_ON_ERROR));

    return $response->withStatus($clicks === false ? 404 : 200)->withHeader('Content-Type', 'application/json');
});

// 2. Responses can't be changed, so withHeader returns a new one.
$app->add(fn (Request $request, Handler $next): Response => $next->handle($request)->withHeader('X-Content-Type-Options', 'nosniff'));

$code = new Links($pdo)->add('https://example.com/');
$app->handle(new ServerRequest('GET', "/$code"));
$answer = $app->handle(new ServerRequest('GET', "/links/$code"));
assert((string) $answer->getBody() === '{"clicks":1}' && $answer->getHeaderLine('X-Content-Type-Options') === 'nosniff');

// 3. a) Slim  b) Laravel or Symfony  c) WordPress  d) symfony/console

// 4. Now, the second address is lost without a word, and the code leads to the first one. So look at what's
//    stored, and try again with something added if it's a different address.
/** @param array<string, string> $links */
function addLink(array &$links, string $url, Closure $hash): string
{
    for ($attempt = 0; ; $attempt++) {
        $code = $hash($url . ($attempt > 0 ? "#$attempt" : ''));
        $links[$code] ??= $url;
        if ($links[$code] === $url) {
            return $code;
        }
    }
}
$links = [];
$badHash = fn (string $text): string => (string) (strlen($text) % 5);
$first = addLink($links, 'https://a.example', $badHash);
$second = addLink($links, 'https://b.example', $badHash);
assert($first !== $second && addLink($links, 'https://b.example', $badHash) === $second);

echo "All checks passed.\n";
