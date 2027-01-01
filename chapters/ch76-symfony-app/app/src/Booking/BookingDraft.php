<?php

declare(strict_types=1);

namespace App\Booking;

use DateTimeImmutable;
use Symfony\Component\Validator\Constraints as Assert;

#[RoomIsFree]
final class BookingDraft
{
    #[Assert\NotBlank]
    public ?string $room = null;

    #[Assert\NotBlank(message: 'What is the meeting about?')]
    #[Assert\Length(max: 120)]
    public ?string $title = null;

    #[Assert\NotNull]
    #[Assert\GreaterThan('now', message: 'This time has already passed.')]
    public ?DateTimeImmutable $startsAt = null;

    #[Assert\NotNull]
    #[Assert\GreaterThan(propertyPath: 'startsAt', message: 'The end must be after the start.')]
    public ?DateTimeImmutable $endsAt = null;
}
