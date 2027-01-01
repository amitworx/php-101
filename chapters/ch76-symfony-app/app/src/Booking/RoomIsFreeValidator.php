<?php

declare(strict_types=1);

namespace App\Booking;

use App\Repository\BookingRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

final class RoomIsFreeValidator extends ConstraintValidator
{
    public function __construct(private readonly BookingRepository $bookings) {}

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$value instanceof BookingDraft || !$constraint instanceof RoomIsFree
            || $value->room === null || $value->startsAt === null || $value->endsAt === null) {
            return; // other rules complain about missing values
        }
        if (!$this->bookings->isFree($value->room, $value->startsAt, $value->endsAt)) {
            $this->context->buildViolation($constraint->message)->atPath('room')->addViolation();
        }
    }
}
