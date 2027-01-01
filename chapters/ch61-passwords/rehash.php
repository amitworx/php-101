<?php

declare(strict_types=1);

final class Accounts
{
    private const string ALGORITHM = PASSWORD_BCRYPT;
    private const array OPTIONS = ['cost' => 11];

    /** @param array<string, string> $hashes by name */
    public function __construct(public array $hashes) {}

    public function login(string $name, #[SensitiveParameter] string $password): bool
    {
        static $dummy = null;
        $dummy ??= password_hash(bin2hex(random_bytes(16)), self::ALGORITHM, self::OPTIONS);

        $hash = $this->hashes[$name] ?? $dummy;
        $correct = password_verify($password, $hash) && isset($this->hashes[$name]);
        if ($correct && password_needs_rehash($hash, self::ALGORITHM, self::OPTIONS)) {
            $this->hashes[$name] = password_hash($password, self::ALGORITHM, self::OPTIONS);
        }

        return $correct;
    }
}

$accounts = new Accounts(['asha' => password_hash('seven green teapots', PASSWORD_BCRYPT, ['cost' => 5])]);
echo substr($accounts->hashes['asha'], 0, 7), "\n";
var_dump($accounts->login('asha', 'wrong'), $accounts->login('nobody', 'wrong'), $accounts->login('asha', 'seven green teapots'));
echo substr($accounts->hashes['asha'], 0, 7), "\n";
