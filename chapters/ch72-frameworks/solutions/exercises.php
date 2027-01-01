<?php

declare(strict_types=1);

require __DIR__ . '/../src/Container.php';
require __DIR__ . '/../src/Kernel.php';

// 1. a) A library  b) A framework: WordPress calls your plugin  c) A framework: it calls your tests  d) A library

// 2. If it doesn't call $next, nothing behind it runs.
$kernel = new Kernel(new Container(), []);
$kernel->add(fn (Request $request, callable $next): Response => str_starts_with($request->path, '/admin')
    ? new Response('No entry', 403)
    : $next($request));
assert($kernel->handle(new Request('GET', '/admin/users'))->status === 403);
assert($kernel->handle(new Request('GET', '/other'))->status === 404);

// 3. PHP would run until the memory is full. Remember what's being built at the moment.
final class CarefulContainer
{
    /** @var array<string, true> */
    private array $building = [];

    public function get(string $name): object
    {
        if (isset($this->building[$name])) {
            throw new LogicException('A circle: ' . implode(' -> ', [...array_keys($this->building), $name]));
        }
        $this->building[$name] = true;
        try {
            $parameters = new ReflectionClass($name)->getConstructor()?->getParameters() ?? [];

            return new $name(...array_map(fn (ReflectionParameter $p): object => $this->get((string) $p->getType()), $parameters));
        } finally {
            unset($this->building[$name]);
        }
    }
}
final class A
{
    public function __construct(public B $b) {}
}
final class B
{
    public function __construct(public A $a) {}
}
try {
    new CarefulContainer()->get(A::class);
    assert(false);
} catch (LogicException $problem) {
    assert($problem->getMessage() === 'A circle: A -> B -> A');
}

// 4. Turn the pattern into a regular expression with named groups.
/** @return array<string, string>|null */
function matchPath(string $pattern, string $path): ?array
{
    $regex = '~^' . preg_replace('/\{(\w+)\}/', '(?<$1>[^/]+)', $pattern) . '$~D';

    return preg_match($regex, $path, $m) === 1 ? array_filter($m, is_string(...), ARRAY_FILTER_USE_KEY) : null;
}
assert(matchPath('/users/{id}', '/users/7') === ['id' => '7']);
assert(matchPath('/users/{id}', '/users/7/edit') === null && matchPath('/', '/') === []);

echo "All checks passed.\n";
