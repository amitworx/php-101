<?php

declare(strict_types=1);

namespace EventList\Tests;

use DateTimeZone;
use EventList\Event_Details;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/class-event-details.php';

final class EventDetailsTest extends TestCase
{
    public function testWithoutAnEndItTakesTwoHours(): void
    {
        $details = Event_Details::from_input('2027-03-01T19:00', '', ' Town hall ', new DateTimeZone('Asia/Kolkata'));

        self::assertSame('2027-03-01T21:00:00+05:30', $details->end->format('c'));
        self::assertSame('Town hall', $details->place);
    }

    #[TestWith(['2027-02-31T19:00', '', 'Hall', 'start'])]
    #[TestWith(['tomorrow', '', 'Hall', 'start'])]
    #[TestWith(['2027-03-01T19:00', '2027-03-01T19:00', 'Hall', 'end'])]
    #[TestWith(['2027-03-01T19:00', 'later', 'Hall', 'end'])]
    #[TestWith(['2027-03-01T19:00', '', '  ', 'place'])]
    public function testSaysWhichFieldIsWrong(string $start, string $end, string $place, string $field): void
    {
        $this->expectExceptionMessage($field);

        Event_Details::from_input($start, $end, $place, new DateTimeZone('UTC'));
    }
}
