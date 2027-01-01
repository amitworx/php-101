<?php

declare(strict_types=1);

function isOrderCode(string $text): bool
{
    return preg_match('/\A[A-Z]{2}-\d{4}\z/', $text) === 1;
}

foreach (['AB-1234', 'AB-12345', 'xx AB-1234 xx', "AB-1234\n"] as $text) {
    echo json_encode($text), ' ', isOrderCode($text) ? 'ok' : 'wrong', "\n";
}
