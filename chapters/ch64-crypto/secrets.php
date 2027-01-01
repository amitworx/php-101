<?php

declare(strict_types=1);

final class MissingSecret extends RuntimeException {}

final readonly class Secrets
{
    /** @param array<string, string> $environment */
    public function __construct(#[SensitiveParameter] private array $environment) {}

    /** DB_PASSWORD_FILE=/run/secrets/db wins over DB_PASSWORD. */
    public function get(string $name): string
    {
        $file = $this->environment["{$name}_FILE"] ?? null;
        $value = $file !== null ? @file_get_contents($file) : ($this->environment[$name] ?? false);

        return $value === false || trim($value) === '' ? throw new MissingSecret("The secret $name is missing.") : trim($value);
    }

    /** @return array<string, string> what var_dump() shows */
    public function __debugInfo(): array
    {
        return array_map(fn (): string => '***', $this->environment);
    }
}

file_put_contents(__DIR__ . '/out_secret', "from-a-file\n");
$secrets = new Secrets(['DB_PASSWORD_FILE' => __DIR__ . '/out_secret', 'MAIL_KEY' => 'abc']);
echo $secrets->get('DB_PASSWORD'), "\n";
try {
    $secrets->get('PAYMENT_KEY');
} catch (MissingSecret $problem) {
    echo $problem->getMessage(), "\n";
}
print_r($secrets);
unlink(__DIR__ . '/out_secret');
