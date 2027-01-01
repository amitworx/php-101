<?php

declare(strict_types=1);

const SECURITY_UNTIL = ['8.2' => '2026-12-31', '8.3' => '2027-12-31', '8.4' => '2028-12-31', '8.5' => '2029-12-31', '8.6' => '2030-12-31'];

function advice(string $version, DateTimeImmutable $today): string
{
    $end = SECURITY_UNTIL[$version] ?? null;
    if ($end === null || $today > new DateTimeImmutable($end)) {
        return 'no longer supported, upgrade now';
    }
    $months = (int) floor($today->diff(new DateTimeImmutable($end))->days / 30.4);

    return $months < 12 ? "plan the upgrade, $months months left" : "fine for $months months";
}

foreach (['7.4', '8.2', '8.3', '8.4', '8.6'] as $version) {
    echo "$version: ", advice($version, new DateTimeImmutable('2027-01-15')), "\n";
}
