<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\BookingRepository;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use DomainException;

#[ORM\Entity(repositoryClass: BookingRepository::class)]
#[ORM\Index(columns: ['room', 'starts_at'])]
class Booking
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    public private(set) ?int $id = null;

    #[ORM\Column]
    public private(set) bool $cancelled = false;

    public function __construct(
        #[ORM\Column(length: 40)]
        public private(set) string $room,
        #[ORM\Column(length: 120)]
        public private(set) string $title,
        #[ORM\Column(length: 180)]
        public private(set) string $owner,
        #[ORM\Column]
        public private(set) DateTimeImmutable $startsAt,
        #[ORM\Column]
        public private(set) DateTimeImmutable $endsAt,
    ) {
        if ($endsAt <= $startsAt) {
            throw new DomainException('A booking must end after it starts.');
        }
    }

    public function cancel(): void
    {
        $this->cancelled = true;
    }
}
