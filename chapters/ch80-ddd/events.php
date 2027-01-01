<?php

declare(strict_types=1);

use Cinema\{Seat, SeatsBooked, Showing, Visitor};

require __DIR__ . '/src/values.php';
require __DIR__ . '/src/Showing.php';

$listeners = [
    SeatsBooked::class => [
        fn (SeatsBooked $e) => print("Tickets for $e->visitor: " . implode(', ', $e->seats) . "\n"),
        fn (SeatsBooked $e) => print('Popcorn stand: ' . count($e->seats) . " more people are coming\n"),
    ],
];

$now = new DateTimeImmutable('2027-01-15 18:00');
$showing = new Showing('S-1', 'The Lighthouse Keeper');
$showing->hold(new Visitor('asha'), $now, Seat::parse('C7'), Seat::parse('C8'));
$showing->book(new Visitor('asha'), $now);
// 1. Save the showing here. 2. Only then pass the events on:
foreach ($showing->takeEvents() as $event) {
    foreach ($listeners[$event::class] ?? [] as $listener) {
        $listener($event);
    }
}
