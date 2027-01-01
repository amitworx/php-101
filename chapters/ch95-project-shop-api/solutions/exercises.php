<?php

declare(strict_types=1);

// 1. The API checks it while placing the order, in the same transaction. A table voucher_uses with
//    UNIQUE (voucher, customer_id) makes sure that it works only once. And we round in whole paise.
function withVoucher(int $total, int $percent): int
{
    return $total - intdiv($total * $percent, 100);
}
assert(withVoucher(79900, 10) === 71910 && withVoucher(99, 10) === 90);

// 2. A new method: public function status(string $paymentId): PaymentStatus (an enum: open, succeeded, failed).
//    Only "open" and "failed" are cancelled. For "open", also cancel the payment at the provider, so that
//    nobody can pay any more.

// 3. paid -> refund_requested -> refunded. The second step comes by webhook again.
const ALLOWED = ['pending' => ['paid', 'cancelled'], 'paid' => ['refund_requested'], 'refund_requested' => ['refunded', 'paid']];
function mayChange(string $from, string $to): bool
{
    return in_array($to, ALLOWED[$from] ?? [], true);
}
assert(mayChange('paid', 'refund_requested') && !mayChange('cancelled', 'paid') && !mayChange('pending', 'refunded'));

// 4. Two lists, payment ID => amount.
/**
 * @param array<string, int> $ours
 * @param array<string, int> $theirs
 * @return list<string>
 */
function compareLists(array $ours, array $theirs): array
{
    $differences = [];
    foreach ($ours + $theirs as $id => $_) {
        $differences[] = match (true) {
            !isset($theirs[$id]) => "$id: paid here, but unknown to the provider",
            !isset($ours[$id]) => "$id: paid there, but not here",
            $ours[$id] !== $theirs[$id] => "$id: $ours[$id] here, $theirs[$id] there",
            default => null,
        };
    }

    return array_values(array_filter($differences));
}
assert(compareLists(['a' => 1, 'b' => 2, 'c' => 3], ['a' => 1, 'b' => 5, 'd' => 4]) === [
    'b: 2 here, 5 there',
    'c: paid here, but unknown to the provider',
    'd: paid there, but not here',
]);

echo "All checks passed.\n";
