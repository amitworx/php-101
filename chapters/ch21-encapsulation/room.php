<?php

declare(strict_types=1);

final class Room
{
    private int $guests = 0;

    public function __construct(private readonly int $beds)
    {
        if ($beds < 1) {
            throw new InvalidArgumentException('A room needs at least one bed.');
        }
    }

    public function checkIn(int $people): void
    {
        if ($people < 1 || $people > $this->freeBeds()) {
            throw new DomainException("No room for $people, only {$this->freeBeds()} free.");
        }
        $this->guests += $people;
    }

    public function checkOut(): void
    {
        $this->guests = 0;
    }

    public function freeBeds(): int
    {
        return $this->beds - $this->guests;
    }
}

$room = new Room(beds: 3);
$room->checkIn(2);
echo "Free beds: {$room->freeBeds()}\n";

try {
    $room->checkIn(2);
} catch (DomainException $problem) {
    echo $problem->getMessage(), "\n";
}
