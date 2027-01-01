<?php

declare(strict_types=1);

// 1. One contract, two clocks.
interface Clock
{
    public function now(): DateTimeImmutable;
}
final class SystemClock implements Clock
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }
}
final readonly class FrozenClock implements Clock
{
    public function __construct(private DateTimeImmutable $time) {}

    public function now(): DateTimeImmutable
    {
        return $this->time;
    }
}

// 2. Testing the morning at any time of the day.
function greeting(Clock $clock): string
{
    return (int) $clock->now()->format('G') < 12 ? 'Good morning' : 'Good day';
}
assert(greeting(new FrozenClock(new DateTimeImmutable('2027-01-15 08:00'))) === 'Good morning');
assert(greeting(new FrozenClock(new DateTimeImmutable('2027-01-15 12:00'))) === 'Good day');
assert(str_starts_with(greeting(new SystemClock()), 'Good'));

// 3. Tags as keys can't appear twice.
trait HasTags
{
    /** @var array<string, true> */
    private array $tags = [];

    public function addTag(string $tag): void
    {
        $this->tags[mb_strtolower(trim($tag))] = true;
    }

    /** @return list<string> */
    public function tags(): array
    {
        return array_map(strval(...), array_keys($this->tags));
    }
}
final class Note
{
    use HasTags;
}
$note = new Note();
$note->addTag('PHP');
$note->addTag('php ');
$note->addTag('books');
assert($note->tags() === ['php', 'books']);

// 4. Two of PHP's own contracts.
final readonly class Shelf implements Countable, IteratorAggregate
{
    /** @param list<string> $books */
    public function __construct(private array $books) {}

    public function count(): int
    {
        return count($this->books);
    }

    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->books);
    }
}
$shelf = new Shelf(['River Songs', 'Night Train']);
assert(count($shelf) === 2 && iterator_to_array($shelf)[1] === 'Night Train');

echo "All checks passed.\n";
