<?php

declare(strict_types=1);

final class Temperature
{
    public const float ABSOLUTE_ZERO = -273.15;

    private function __construct(public readonly float $celsius) {}

    public static function fromCelsius(float $degrees): self
    {
        if ($degrees < self::ABSOLUTE_ZERO) {
            throw new InvalidArgumentException('Nothing is that cold.');
        }

        return new self($degrees);
    }

    public static function fromFahrenheit(float $degrees): self
    {
        return self::fromCelsius(($degrees - 32) * 5 / 9);
    }
}

echo Temperature::fromFahrenheit(212)->celsius, "\n";
echo Temperature::fromCelsius(21.5)->celsius, "\n";
echo Temperature::ABSOLUTE_ZERO, "\n";
