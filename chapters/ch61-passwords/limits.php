<?php

declare(strict_types=1);

final class LoginLimit
{
    /** @var array<string, list<int>> the times of the failures */
    private array $failures = [];

    public function __construct(private readonly int $perAccount = 5, private readonly int $perAddress = 20, private readonly int $window = 900) {}

    public function secondsToWait(string $account, string $address, int $now): int
    {
        return max(
            $this->check("account:$account", $this->perAccount, $now),
            $this->check("address:$address", $this->perAddress, $now),
        );
    }

    public function failed(string $account, string $address, int $now): void
    {
        $this->failures["account:$account"][] = $now;
        $this->failures["address:$address"][] = $now;
    }

    public function succeeded(string $account): void
    {
        unset($this->failures["account:$account"]);
    }

    private function check(string $key, int $max, int $now): int
    {
        $recent = array_values(array_filter($this->failures[$key] ?? [], fn (int $t): bool => $t > $now - $this->window));
        $this->failures[$key] = $recent;

        return count($recent) < $max ? 0 : $recent[count($recent) - $max] + $this->window - $now;
    }
}

$limit = new LoginLimit(perAccount: 3);
foreach ([0, 10, 20, 30, 900, 911] as $now) {
    $wait = $limit->secondsToWait('asha', '203.0.113.5', $now);
    echo "$now s: ", $wait === 0 ? 'you may try' : "please wait $wait s", "\n";
    if ($wait === 0) {
        $limit->failed('asha', '203.0.113.5', $now);
    }
}
