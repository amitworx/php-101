<?php

declare(strict_types=1);

final readonly class Route
{
    /** @param list<string> $roles */
    public function __construct(public string $path, public bool $public = false, public array $roles = ['admin']) {}
}

/** @param list<string> $userRoles */
function mayOpen(Route $route, array $userRoles): bool
{
    return $route->public || array_intersect($route->roles, $userRoles) !== [];
}

$routes = [
    new Route('/', public: true),
    new Route('/orders', roles: ['customer', 'admin']),
    new Route('/reports'), // somebody forgot to think about rights
];
foreach ($routes as $route) {
    echo str_pad($route->path, 10), 'visitor: ', mayOpen($route, []) ? 'yes' : 'no ',
        '  customer: ', mayOpen($route, ['customer']) ? 'yes' : 'no', "\n";
}
