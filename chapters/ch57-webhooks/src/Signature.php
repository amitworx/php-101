<?php

declare(strict_types=1);

final class BadSignature extends RuntimeException {}

final readonly class Signature
{
    /** @param non-empty-list<string> $secrets The first is for signing. All are accepted, so you can change them. */
    public function __construct(#[SensitiveParameter] private array $secrets, private int $tolerance = 300) {}

    public function header(string $body, int $time): string
    {
        return "t=$time,v1=" . hash_hmac('sha256', "$time.$body", $this->secrets[0]);
    }

    public function verify(string $body, string $header, int $now): void
    {
        if (preg_match('/^t=(\d{1,12}),v1=([0-9a-f]{64})$/D', $header, $m) !== 1) {
            throw new BadSignature('The signature header is missing or broken.');
        }
        $genuine = false;
        foreach ($this->secrets as $secret) {
            $genuine = hash_equals(hash_hmac('sha256', "$m[1].$body", $secret), $m[2]) || $genuine;
        }
        if (!$genuine) {
            throw new BadSignature('The signature is wrong.');
        }
        if (abs($now - (int) $m[1]) > $this->tolerance) {
            throw new BadSignature('The message is too old.');
        }
    }
}
