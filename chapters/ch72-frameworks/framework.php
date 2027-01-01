<?php

declare(strict_types=1);

require __DIR__ . '/src/Container.php';
require __DIR__ . '/src/Kernel.php';

interface Greetings
{
    public function greet(string $name): string;
}
final readonly class EnglishGreetings implements Greetings
{
    public function greet(string $name): string
    {
        return "Hello, $name!";
    }
}
final readonly class HomeController
{
    public function __construct(private Greetings $greetings) {}

    #[Route('GET', '/')]
    public function home(): Response
    {
        return new Response($this->greetings->greet('visitor'));
    }

    /** @return array<string, mixed> */
    #[Route('GET', '/api/status')]
    public function status(): array
    {
        return ['ok' => true];
    }

    #[Route('GET', '/broken')]
    public function broken(): never
    {
        throw new RuntimeException('The database password is wrong');
    }
}

$kernel = new Kernel(new Container([Greetings::class => EnglishGreetings::class]), [HomeController::class]);
$kernel->add(function (Request $request, callable $next): Response {
    $response = $next($request);
    $response->headers['X-Path'] = $request->path;

    return $response;
});

foreach (['/', '/api/status', '/missing', '/broken'] as $path) {
    $response = $kernel->handle(new Request('GET', $path));
    echo "$response->status $response->body ", json_encode($response->headers, JSON_UNESCAPED_SLASHES), "\n";
}
