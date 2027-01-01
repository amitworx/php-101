<?php

declare(strict_types=1);

final readonly class Settings
{
    private function __construct(
        public string $databaseUrl,
        public string $environment,
        public int $mailPort,
        #[SensitiveParameter] public string $appKey,
    ) {}

    /** @param array<string, string> $env */
    public static function fromEnvironment(array $env): self
    {
        $missing = array_diff(['DATABASE_URL', 'APP_ENV', 'APP_KEY'], array_keys(array_filter($env, fn (string $v): bool => $v !== '')));
        if ($missing !== []) {
            throw new RuntimeException('These settings are missing: ' . implode(', ', $missing));
        }
        if (!in_array($env['APP_ENV'], ['dev', 'test', 'prod'], true)) {
            throw new RuntimeException("APP_ENV can't be \"{$env['APP_ENV']}\".");
        }

        return new self($env['DATABASE_URL'], $env['APP_ENV'], (int) ($env['MAIL_PORT'] ?? 587), $env['APP_KEY']);
    }
}
