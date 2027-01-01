<?php

declare(strict_types=1);

final readonly class Input
{
    /** @param array<mixed> $values */
    public function __construct(private array $values) {}

    public function text(string $name, string $default = ''): string
    {
        $value = $this->values[$name] ?? null;

        return is_string($value) ? trim($value) : $default;
    }

    public function int(string $name, int $default, int $min = PHP_INT_MIN, int $max = PHP_INT_MAX): int
    {
        $value = filter_var($this->values[$name] ?? null, FILTER_VALIDATE_INT);

        return is_int($value) ? max($min, min($max, $value)) : $default;
    }
}

// In a web page, this would be new Input($_GET).
$query = new Input(['q' => '  tea ', 'page' => '-4', 'sort' => ['nasty']]);

var_dump($query->text('q'), $query->int('page', default: 1, min: 1));
var_dump($query->text('sort', 'name'), $query->int('size', default: 20));
