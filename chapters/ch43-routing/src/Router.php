<?php

declare(strict_types=1);

final class NotFound extends RuntimeException {}

final class WrongMethod extends RuntimeException
{
    /** @param list<string> $allowed */
    public function __construct(public readonly array $allowed)
    {
        parent::__construct('This address works only with ' . implode(', ', $allowed) . '.');
    }
}

final class Router
{
    /** @var list<array{method: string, pattern: string, handler: Closure}> */
    private array $routes = [];

    public function add(string $method, string $path, Closure $handler): void
    {
        // "/products/{id:\d+}" becomes a pattern with a named group.
        $pattern = preg_replace_callback(
            '/\{(\w+)(?::([^{}]+))?\}/',
            fn (array $m): string => "(?<$m[1]>" . ($m[2] ?? '[^/]+') . ')',
            $path,
        );
        $this->routes[] = ['method' => $method, 'pattern' => "~^$pattern$~D", 'handler' => $handler];
    }

    /** @return array{Closure, array<string, string>} the handler and the parameters */
    public function match(string $method, string $path): array
    {
        $allowed = [];
        foreach ($this->routes as $route) {
            if (preg_match($route['pattern'], $path, $m) !== 1) {
                continue;
            }
            if ($route['method'] === $method) {
                $parameters = array_filter($m, is_string(...), ARRAY_FILTER_USE_KEY);

                return [$route['handler'], array_map(rawurldecode(...), $parameters)];
            }
            $allowed[] = $route['method'];
        }

        throw $allowed === [] ? new NotFound("Nothing at $path.") : new WrongMethod($allowed);
    }
}
