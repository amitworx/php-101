<?php

declare(strict_types=1);

final readonly class Request
{
    public function __construct(public string $method, public string $path) {}
}

final class Response
{
    /** @param array<string, string> $headers */
    public function __construct(public string $body, public int $status = 200, public array $headers = []) {}
}

#[Attribute(Attribute::TARGET_METHOD)]
final readonly class Route
{
    public function __construct(public string $method, public string $path) {}
}

final class Kernel
{
    /** @var array<string, array{class-string, string}> */
    private array $routes = [];

    /** @var list<callable(Request, callable): Response> */
    private array $middleware = [];

    /** @param list<class-string> $controllers */
    public function __construct(private readonly Container $container, array $controllers)
    {
        foreach ($controllers as $class) {
            foreach (new ReflectionClass($class)->getMethods() as $method) {
                foreach ($method->getAttributes(Route::class) as $attribute) {
                    $route = $attribute->newInstance();
                    $this->routes["$route->method $route->path"] = [$class, $method->getName()];
                }
            }
        }
    }

    public function add(callable $middleware): void
    {
        $this->middleware[] = $middleware;
    }

    public function handle(Request $request): Response
    {
        $next = $this->dispatch(...);
        foreach (array_reverse($this->middleware) as $middleware) {
            $next = fn (Request $request): Response => $middleware($request, $next);
        }
        try {
            return $next($request);
        } catch (Throwable $problem) {
            return new Response('Something went wrong', 500);
        }
    }

    private function dispatch(Request $request): Response
    {
        [$class, $method] = $this->routes["$request->method $request->path"] ?? [null, null];
        if ($class === null) {
            return new Response('Not found', 404);
        }
        $result = $this->container->get($class)->$method($request);

        return $result instanceof Response
            ? $result
            : new Response(json_encode($result, JSON_THROW_ON_ERROR), 200, ['Content-Type' => 'application/json']);
    }
}
