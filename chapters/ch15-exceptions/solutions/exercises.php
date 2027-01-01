<?php

declare(strict_types=1);

// 1. Refuse what makes no sense.
function divide(float $a, float $b): float
{
    if ($b === 0.0) {
        throw new InvalidArgumentException("You can't divide by zero.");
    }

    return $a / $b;
}
assert(divide(9, 2) === 4.5);
try {
    divide(1, 0);
    assert(false, 'It should have thrown.');
} catch (InvalidArgumentException $e) {
    assert($e->getMessage() === "You can't divide by zero.");
}

// 2. ACD. The throw skips B, and finally always runs.
ob_start();
try {
    echo 'A';
    throw new Exception();
} catch (Exception) {
    echo 'C';
} finally {
    echo 'D';
}
assert(ob_get_clean() === 'ACD');

// 3. Keep the last exception until we know that nothing worked.
function retry(int $times, callable $work): mixed
{
    $last = new LogicException('Try at least once.');
    for ($i = 0; $i < $times; $i++) {
        try {
            return $work();
        } catch (Exception $problem) {
            $last = $problem;
        }
    }
    throw $last;
}
$calls = 0;
$result = retry(3, function () use (&$calls): string {
    return ++$calls < 3 ? throw new RuntimeException('not yet') : 'done';
});
assert($result === 'done' && $calls === 3);

// 4. The exception knows which code was wrong.
final class UnknownVoucher extends RuntimeException
{
    public function __construct(public readonly string $voucher)
    {
        parent::__construct("There's no voucher \"$voucher\".");
    }
}
function voucherValue(string $code): int
{
    return ['SPRING' => 100][$code] ?? throw new UnknownVoucher($code);
}
assert(voucherValue('SPRING') === 100);
try {
    voucherValue('WINTER');
    assert(false);
} catch (UnknownVoucher $e) {
    assert($e->voucher === 'WINTER');
}

echo "All checks passed.\n";
