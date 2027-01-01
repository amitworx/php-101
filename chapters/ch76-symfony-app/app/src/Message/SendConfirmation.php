<?php

declare(strict_types=1);

namespace App\Message;

use App\Repository\BookingRepository;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class SendConfirmation
{
    public function __construct(private BookingRepository $bookings, private LoggerInterface $logger) {}

    public function __invoke(BookingMade $message): void
    {
        $booking = $this->bookings->find($message->bookingId);
        if ($booking === null || $booking->cancelled) {
            return; // a lot can happen before a worker gets here
        }
        // Here you'd send a mail with symfony/mailer.
        $this->logger->info('Confirmation sent', ['booking' => $booking->id]);
    }
}
