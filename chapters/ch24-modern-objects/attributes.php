<?php

declare(strict_types=1);

#[Attribute(Attribute::TARGET_METHOD)]
final readonly class Route
{
    public function __construct(
        public string $path,
        public string $method = 'GET',
    ) {}
}

final class ShopController
{
    #[Route('/products')]
    public function list(): string
    {
        return 'All products';
    }

    #[Route('/products', method: 'POST')]
    public function create(): string
    {
        return 'Product created';
    }

    #[\Deprecated('use list() instead')]
    public function index(): string
    {
        return $this->list();
    }
}

foreach (new ReflectionClass(ShopController::class)->getMethods() as $method) {
    foreach ($method->getAttributes(Route::class) as $attribute) {
        $route = $attribute->newInstance();
        echo "$route->method $route->path => {$method->getName()}\n";
    }
}
