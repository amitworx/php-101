<?php

declare(strict_types=1);

interface Weather
{
    public function temperature(string $city): int;
}

final class SlowWeather implements Weather
{
    public function temperature(string $city): int
    {
        echo "  (asking the weather service about $city)\n";

        return strlen($city) * 4;
    }
}

final class CachedWeather implements Weather
{
    /** @var array<string, int> */
    private array $known = [];

    public function __construct(private readonly Weather $inner) {}

    public function temperature(string $city): int
    {
        return $this->known[$city] ??= $this->inner->temperature($city);
    }
}

final readonly class LoggedWeather implements Weather
{
    public function __construct(private Weather $inner) {}

    public function temperature(string $city): int
    {
        $result = $this->inner->temperature($city);
        echo "  log: $city has $result degrees\n";

        return $result;
    }
}

$weather = new LoggedWeather(new CachedWeather(new SlowWeather()));
echo $weather->temperature('Shimla'), "\n", $weather->temperature('Shimla'), "\n";
