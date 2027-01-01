<?php

declare(strict_types=1);

$day = new DateTimeImmutable('2027-08-15');

foreach (['en_IN', 'hi_IN', 'fr_FR', 'ja_JP'] as $locale) {
    $formatter = new IntlDateFormatter($locale, IntlDateFormatter::LONG, IntlDateFormatter::NONE);
    echo $locale, ': ', $formatter->format($day), "\n";
}
