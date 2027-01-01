<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

interface Greeter
{
    public function greet(string $name): string;
}

final class PoliteGreeter implements Greeter
{
    public function greet(string $name): string { return "Good day, $name."; }
}

final readonly class Reception
{
    public function __construct(private Greeter $greeter) {}

    public function welcome(string $name): string
    {
        return $this->greeter->greet($name) . ' Please take a seat.';
    }
}

// By hand. For small programs, that's all you need.
echo new Reception(new PoliteGreeter())->welcome('Asha'), "\n";

// With a container. It builds the whole chain by itself.
$container = new DI\Container([Greeter::class => DI\autowire(PoliteGreeter::class)]);
echo $container->get(Reception::class)->welcome('Ben'), "\n";
