<?php

declare(strict_types=1);

final readonly class Totp
{
    public function __construct(#[SensitiveParameter] private string $secret) {}

    public function code(int $time): string
    {
        $hash = hash_hmac('sha1', pack('J', intdiv($time, 30)), $this->secret, true);
        $offset = ord($hash[19]) & 15;
        $number = unpack('N', $hash, $offset)[1] & 0x7FFFFFFF;

        return str_pad((string) ($number % 1_000_000), 6, '0', STR_PAD_LEFT);
    }

    /** Returns the number of the time step, so that each code can be used only once. */
    public function check(string $code, int $now, int $lastStep): ?int
    {
        foreach ([0, -1, 1] as $drift) {
            $step = intdiv($now, 30) + $drift;
            if ($step > $lastStep && hash_equals($this->code($step * 30), $code)) {
                return $step;
            }
        }

        return null;
    }
}

$totp = new Totp('a secret of 20 bytes');
$now = 1_800_000_000;
$code = $totp->code($now);
echo "$code, then ", $totp->code($now + 30), "\n";

$step = $totp->check($code, $now + 20, lastStep: 0);
var_dump($step !== null);
var_dump($totp->check($code, $now + 21, lastStep: $step));
var_dump($totp->check($code, $now + 120, lastStep: 0));
