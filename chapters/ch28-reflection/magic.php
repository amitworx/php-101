<?php

declare(strict_types=1);

final class Settings
{
    /** @param array<string, mixed> $values */
    public function __construct(private array $values) {}

    public function __get(string $name): mixed
    {
        return $this->values[$name] ?? throw new OutOfBoundsException("No setting \"$name\".");
    }

    public function __isset(string $name): bool
    {
        return isset($this->values[$name]);
    }

    /** @param list<mixed> $arguments */
    public function __call(string $name, array $arguments): mixed
    {
        if (str_starts_with($name, 'get')) {
            return $this->__get(lcfirst(substr($name, 3)));
        }
        throw new BadMethodCallException("There's no method $name().");
    }
}

$settings = new Settings(['theme' => 'dark', 'fontSize' => 16]);
echo $settings->theme, "\n";
echo $settings->getFontSize(), "\n";
var_dump(isset($settings->language));
