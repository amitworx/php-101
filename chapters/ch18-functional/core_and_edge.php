<?php

declare(strict_types=1);

/** Pure: decides, but doesn't do anything. */
function remindersFor(array $invoices, DateTimeImmutable $today): array
{
    $late = array_filter($invoices, fn (array $i): bool => !$i['paid'] && $i['due'] < $today);

    return array_map(
        fn (array $i): string => "Dear {$i['name']}, invoice {$i['id']} was due on {$i['due']->format('j F')}.",
        array_values($late),
    );
}

// The edge: collect the facts, call the core, do something with the result.
$invoices = [
    ['id' => 11, 'name' => 'Asha', 'paid' => false, 'due' => new DateTimeImmutable('2027-01-05')],
    ['id' => 12, 'name' => 'Ben', 'paid' => true, 'due' => new DateTimeImmutable('2027-01-02')],
    ['id' => 13, 'name' => 'Chitra', 'paid' => false, 'due' => new DateTimeImmutable('2027-02-01')],
];

foreach (remindersFor($invoices, new DateTimeImmutable('2027-01-15')) as $letter) {
    echo $letter, "\n";
}
