<?php

declare(strict_types=1);

foreach (['en_IN' => 'INR', 'de_DE' => 'EUR', 'en_US' => 'USD'] as $locale => $currency) {
    $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
    echo $locale, ': ', $formatter->formatCurrency(1234567.5, $currency), "\n";
}
