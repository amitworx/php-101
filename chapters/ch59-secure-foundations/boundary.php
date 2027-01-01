<?php

declare(strict_types=1);

final readonly class OrderId
{
    private function __construct(public int $value) {}

    public static function fromInput(mixed $input): self
    {
        $value = filter_var($input, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        return $value === false ? throw new InvalidArgumentException('Not a valid order number.') : new self($value);
    }
}

function showOrder(OrderId $id): string
{
    return "Showing order $id->value"; // nothing to check here any more
}

foreach (['17', '17 OR 1=1', '-3', ['17'], null] as $input) {
    try {
        echo showOrder(OrderId::fromInput($input)), "\n";
    } catch (InvalidArgumentException $problem) {
        echo $problem->getMessage(), "\n";
    }
}
