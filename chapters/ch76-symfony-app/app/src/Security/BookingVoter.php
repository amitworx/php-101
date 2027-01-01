<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\Booking;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManagerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/** @extends Voter<string, Booking> */
final class BookingVoter extends Voter
{
    public const string CANCEL = 'BOOKING_CANCEL';

    public function __construct(private readonly AccessDecisionManagerInterface $decisions) {}

    protected function supports(string $attribute, mixed $subject): bool
    {
        return $attribute === self::CANCEL && $subject instanceof Booking;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        return $subject->owner === $token->getUserIdentifier()
            || $this->decisions->decide($token, ['ROLE_OFFICE']);
    }
}
