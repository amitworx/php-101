<?php

declare(strict_types=1);

// 1. a) A stub  b) A fake, because it has to remember something  c) A mock or a recording fake

// 2. A fake with a table of rates.
interface Exchange
{
    public function rate(string $from, string $to): float;
}
final readonly class FrozenExchange implements Exchange
{
    /** @param array<string, float> $rates */
    public function __construct(private array $rates) {}

    public function rate(string $from, string $to): float
    {
        return $this->rates["$from-$to"] ?? throw new DomainException("No rate for $from-$to.");
    }
}
function convert(Exchange $exchange, int $amount, string $from, string $to): int
{
    return $from === $to ? $amount : (int) round($amount * $exchange->rate($from, $to));
}
$exchange = new FrozenExchange(['EUR-INR' => 90.5]);
assert(convert($exchange, 200, 'EUR', 'INR') === 18100 && convert($exchange, 200, 'EUR', 'EUR') === 200);

// 3. The bank needs a refund(). Here's the heart of it, with fakes.
final class BankWithRefund
{
    /** @var list<string> */
    public array $log = [];

    public function charge(int $amount): string
    {
        $this->log[] = "charge $amount";

        return 'R-1';
    }

    public function refund(string $receipt): void
    {
        $this->log[] = "refund $receipt";
    }
}
function pay(BankWithRefund $bank, callable $save, int $amount): bool
{
    $receipt = $bank->charge($amount);
    try {
        $save($receipt);

        return true;
    } catch (RuntimeException) {
        $bank->refund($receipt);

        return false;
    }
}
$bank = new BankWithRefund();
assert(pay($bank, fn () => throw new RuntimeException('disk full'), 500) === false);
assert($bank->log === ['charge 500', 'refund R-1']);

// 4. Money is a simple value. Use a real one: new Money(5). A mock of it proves nothing.

echo "All checks passed.\n";
