<?php

declare(strict_types=1);

// 1. $logger->warning('Payment failed', ['user' => $userId, 'amount' => $amount, 'exception' => $problem]);
//    A fixed text, no email address, and above all no card number.

// 2. The budget is what's left to 100 percent.
function minutesDown(float $percent, int $days = 30): float
{
    return round($days * 24 * 60 * (100 - $percent) / 100, 1);
}
assert(array_map(minutesDown(...), [99.0, 99.9, 99.99]) === [432.0, 43.2, 4.3]);

// 3. json_decode returns null for broken lines.
/**
 * @param list<string> $lines
 * @return list<string>
 */
function correlate(array $lines, string $request): array
{
    $messages = [];
    foreach ($lines as $line) {
        $entry = json_decode($line, true);
        if (is_array($entry) && ($entry['request'] ?? null) === $request) {
            $messages[] = (string) ($entry['message'] ?? '');
        }
    }

    return $messages;
}
assert(correlate(['{"request":"a","message":"one"}', '{"request":"b","message":"two"}', '{broken', '{"request":"a","message":"three"}'], 'a') === ['one', 'three']);

// 4. Tomorrow, wake (or at least during the day, at once), tomorrow, wake.

echo "All checks passed.\n";
