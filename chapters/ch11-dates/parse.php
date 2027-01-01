<?php

declare(strict_types=1);

function readDate(string $text): ?DateTimeImmutable
{
    $date = DateTimeImmutable::createFromFormat('!d/m/Y', $text);

    if ($date === false || $date->format('d/m/Y') !== $text) {
        return null;
    }

    return $date;
}

foreach (['28/02/2027', '31/02/2027', 'soon'] as $text) {
    echo $text, ' => ', readDate($text)?->format('Y-m-d H:i') ?? 'not a date', "\n";
}
