<?php

declare(strict_types=1);

final class RefreshTokens
{
    /** @var array<string, array{family: string, used: bool}> by the hash of the token */
    private array $tokens = [];

    public function start(): string
    {
        return $this->issue(bin2hex(random_bytes(8)));
    }

    public function rotate(string $token): ?string
    {
        $hash = hash('sha256', $token);
        $known = $this->tokens[$hash] ?? null;
        if ($known === null) {
            return null;
        }
        if ($known['used']) {
            // Two people have this token. We can't tell who's the thief, so everyone has to log in again.
            $this->tokens = array_filter($this->tokens, fn (array $t): bool => $t['family'] !== $known['family']);

            return null;
        }
        $this->tokens[$hash]['used'] = true;

        return $this->issue($known['family']);
    }

    private function issue(string $family): string
    {
        $token = bin2hex(random_bytes(32));
        $this->tokens[hash('sha256', $token)] = ['family' => $family, 'used' => false];

        return $token;
    }
}

$tokens = new RefreshTokens();
$first = $tokens->start();
$second = $tokens->rotate($first);
echo 'Asha has a new token: ', $second !== null ? 'yes' : 'no', "\n";
echo 'A thief tries the old one: ', $tokens->rotate($first) !== null ? 'yes' : 'no', "\n";
echo 'Asha\'s token still works: ', $tokens->rotate($second) !== null ? 'yes' : 'no', "\n";
