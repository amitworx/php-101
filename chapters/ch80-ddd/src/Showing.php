<?php

declare(strict_types=1);

namespace Cinema;

use DateTimeImmutable;
use DomainException;

final class Showing
{
    private const int MOST_SEATS = 6;
    private const string HOLD_TIME = '+10 minutes';

    /** @var array<string, array{visitor: string, until: ?DateTimeImmutable}> "until" is null when booked */
    private array $seats = [];

    /** @var list<object> */
    private array $events = [];

    public function __construct(public readonly string $id, public readonly string $film) {}

    public function hold(Visitor $visitor, DateTimeImmutable $now, Seat ...$seats): void
    {
        $this->releaseExpired($now);
        $already = count(array_filter($this->seats, fn (array $s): bool => $s['visitor'] === $visitor->id));
        if ($already + count($seats) > self::MOST_SEATS) {
            throw new DomainException('At most ' . self::MOST_SEATS . ' seats per visitor.');
        }
        foreach ($seats as $seat) {
            if (isset($this->seats[$seat->name()])) {
                throw new DomainException("Seat {$seat->name()} is already taken.");
            }
        }
        foreach ($seats as $seat) {
            $this->seats[$seat->name()] = ['visitor' => $visitor->id, 'until' => $now->modify(self::HOLD_TIME)];
        }
    }

    public function book(Visitor $visitor, DateTimeImmutable $now): void
    {
        $this->releaseExpired($now);
        $held = array_filter($this->seats, fn (array $s): bool => $s['visitor'] === $visitor->id && $s['until'] !== null);
        if ($held === []) {
            throw new DomainException('You are not holding any seats.');
        }
        foreach (array_keys($held) as $name) {
            $this->seats[$name]['until'] = null;
        }
        $this->events[] = new SeatsBooked($this->id, $visitor->id, array_keys($held));
    }

    public function freeSeats(DateTimeImmutable $now): int
    {
        $this->releaseExpired($now);

        return 8 * 12 - count($this->seats);
    }

    /** @return list<object> */
    public function takeEvents(): array
    {
        [$events, $this->events] = [$this->events, []];

        return $events;
    }

    private function releaseExpired(DateTimeImmutable $now): void
    {
        $this->seats = array_filter($this->seats, fn (array $s): bool => $s['until'] === null || $s['until'] > $now);
    }
}

final readonly class SeatsBooked
{
    /** @param list<string> $seats */
    public function __construct(public string $showing, public string $visitor, public array $seats) {}
}
