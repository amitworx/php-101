<?php

declare(strict_types=1);

require __DIR__ . '/../../../vendor/autoload.php';

use Nyholm\Psr7\Factory\Psr17Factory;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

// 1. $_POST only understands the formats of HTML forms. The raw body is in php://input.

// 2. One slash at the start, and then no second slash or backslash.
function safeRedirect(string $target): string
{
    return preg_match('~^/(?![/\\\\])[^\s\\\\]*$~D', $target) === 1 ? $target : '/';
}
assert(safeRedirect('/basket?step=2') === '/basket?step=2');
assert(safeRedirect('https://evil.example') === '/');
assert(safeRedirect('//evil.example') === '/' && safeRedirect('/\\evil.example') === '/');
assert(safeRedirect("/ok\r\nSet-Cookie: x=1") === '/');

// 3. Only values from your own list get through.
final readonly class Input
{
    /** @param array<mixed> $values */
    public function __construct(private array $values) {}

    /** @param list<string> $allowed */
    public function oneOf(string $name, array $allowed, string $default): string
    {
        $value = $this->values[$name] ?? null;

        return in_array($value, $allowed, true) ? $value : $default;
    }
}
$input = new Input(['sort' => 'price', 'dir' => 'sideways']);
assert($input->oneOf('sort', ['name', 'price'], 'name') === 'price');
assert($input->oneOf('dir', ['up', 'down'], 'up') === 'up');

// 4. Request in, response out.
final readonly class TeapotPage
{
    public function __construct(private ResponseFactoryInterface $responses) {}

    public function __invoke(ServerRequestInterface $request): ResponseInterface
    {
        $response = $this->responses->createResponse(418);
        $response->getBody()->write("I'm a teapot");

        return $response;
    }
}
$factory = new Psr17Factory();
$response = new TeapotPage($factory)($factory->createServerRequest('GET', '/tea'));
assert($response->getStatusCode() === 418 && (string) $response->getBody() === "I'm a teapot");

echo "All checks passed.\n";
