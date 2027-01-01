<?php

declare(strict_types=1);

namespace App\Tea;

use Illuminate\Container\Attributes\Config;

final readonly class TeaShelf
{
    /** @param array<string, array{name: string, minutes: int, caffeine: bool}> $teas */
    public function __construct(
        #[Config('tea.teas')] private array $teas,
        #[Config('tea.grams_per_cup')] private float $gramsPerCup,
    ) {}

    /** @return array<string, array{name: string, minutes: int, caffeine: bool}> */
    public function all(bool $withoutCaffeine = false): array
    {
        return array_filter($this->teas, fn (array $tea): bool => !$withoutCaffeine || !$tea['caffeine']);
    }

    /** @return array{name: string, minutes: int, caffeine: bool}|null */
    public function find(string $slug): ?array
    {
        return $this->teas[$slug] ?? null;
    }

    public function gramsFor(int $cups): float
    {
        return $cups * $this->gramsPerCup;
    }
}
