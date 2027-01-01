<?php

declare(strict_types=1);

namespace App\Room;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

final class RoomFinder
{
    /** @var array<string, Room> */
    public private(set) array $rooms = [];

    /**
     * @param array<string, array{name: string, seats: int, screen: bool}> $rooms
     * @param iterable<RoomRule> $rules
     */
    public function __construct(
        #[Autowire(param: 'app.rooms')] array $rooms,
        #[AutowireIterator(RoomRule::class)] private readonly iterable $rules,
    ) {
        foreach ($rooms as $slug => $room) {
            $this->rooms[$slug] = new Room($slug, $room['name'], $room['seats'], $room['screen']);
        }
        uasort($this->rooms, fn (Room $a, Room $b): int => $a->seats <=> $b->seats);
    }

    /** @return array<string, Room> the smallest one that fits comes first */
    public function find(Wish $wish): array
    {
        return array_filter($this->rooms, fn (Room $room): bool => $this->fits($room, $wish));
    }

    private function fits(Room $room, Wish $wish): bool
    {
        foreach ($this->rules as $rule) {
            if (!$rule->allows($room, $wish)) {
                return false;
            }
        }

        return true;
    }
}
