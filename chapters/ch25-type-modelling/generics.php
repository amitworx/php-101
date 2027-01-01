<?php

declare(strict_types=1);

/**
 * @template T
 */
final class TypedList
{
    /** @var list<T> */
    private array $items = [];

    /** @param T $item */
    public function add(mixed $item): void
    {
        $this->items[] = $item;
    }

    /** @return T|null */
    public function first(): mixed
    {
        return $this->items[0] ?? null;
    }

    /**
     * @template R
     * @param callable(T): R $change
     * @return list<R>
     */
    public function map(callable $change): array
    {
        return array_map($change, $this->items);
    }
}

/** @var TypedList<DateTimeImmutable> $holidays */
$holidays = new TypedList();
$holidays->add(new DateTimeImmutable('2027-01-26'));
$holidays->add(new DateTimeImmutable('2027-08-15'));

echo implode(', ', $holidays->map(fn (DateTimeImmutable $d): string => $d->format('j F'))), "\n";
