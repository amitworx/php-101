<?php

declare(strict_types=1);

$timer = function (string $request, Closure $next): string {
    echo "timer: start\n";
    $response = $next($request);
    echo "timer: stop\n";

    return $response;
};

$guard = function (string $request, Closure $next): string {
    echo "guard: checking\n";

    return str_contains($request, 'secret') ? '403 Go away' : $next($request);
};

$handler = function (string $request): string {
    echo "handler: working\n";

    return "200 Here is $request";
};

$pipeline = array_reduce(
    array_reverse([$timer, $guard]),
    fn (Closure $next, Closure $station): Closure => fn (string $request): string => $station($request, $next),
    $handler,
);

echo $pipeline('/products'), "\n\n", $pipeline('/secret'), "\n";
