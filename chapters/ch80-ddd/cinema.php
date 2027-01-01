<?php

declare(strict_types=1);

use Cinema\{Seat, Showing, Visitor};

require __DIR__ . '/src/values.php';
require __DIR__ . '/src/Showing.php';

$at = fn (string $time): DateTimeImmutable => new DateTimeImmutable("2027-01-15 $time");
$try = function (string $what, Closure $action): void {
    try {
        $action();
        echo "ok   $what\n";
    } catch (DomainException $problem) {
        echo "no   $what: {$problem->getMessage()}\n";
    }
};

$showing = new Showing('S-1', 'The Lighthouse Keeper');
[$asha, $ben] = [new Visitor('asha'), new Visitor('ben')];

$try('Asha holds C7 and C8', fn () => $showing->hold($asha, $at('18:00'), Seat::parse('C7'), Seat::parse('C8')));
$try('Ben wants C8 and C9', fn () => $showing->hold($ben, $at('18:05'), Seat::parse('C8'), Seat::parse('C9')));
$try('Ben waits and tries again', fn () => $showing->hold($ben, $at('18:11'), Seat::parse('C8'), Seat::parse('C9')));
$try('Asha pays too late', fn () => $showing->book($asha, $at('18:12')));
$try('Ben pays', fn () => $showing->book($ben, $at('18:15')));
$try('Ben wants five more', fn () => $showing->hold($ben, $at('18:20'), ...array_map(Seat::parse(...), ['A1', 'A2', 'A3', 'A4', 'A5'])));
$try('Somebody wants Z99', fn () => Seat::parse('Z99'));

echo 'Free seats: ', $showing->freeSeats($at('19:00')), "\n";
echo json_encode($showing->takeEvents()), "\n";
