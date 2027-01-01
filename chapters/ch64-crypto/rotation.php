<?php

declare(strict_types=1);

final readonly class KeyRing
{
    /** @param non-empty-array<string, string> $keys The last one is used for new things. */
    public function __construct(#[SensitiveParameter] private array $keys) {}

    public function encrypt(#[SensitiveParameter] string $plain): string
    {
        $name = array_key_last($this->keys);
        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);

        return "$name:" . base64_encode($nonce . sodium_crypto_secretbox($plain, $nonce, $this->keys[$name]));
    }

    public function decrypt(string $text): string
    {
        [$name, $body] = explode(':', $text, 2) + ['', ''];
        $key = $this->keys[$name] ?? throw new RuntimeException("The key \"$name\" is unknown.");
        $bytes = (string) base64_decode($body, true);
        $plain = sodium_crypto_secretbox_open(substr($bytes, 24), substr($bytes, 0, 24), $key);

        return $plain === false ? throw new RuntimeException('This can\'t be decrypted.') : $plain;
    }

    public function isOld(string $text): bool
    {
        return !str_starts_with($text, array_key_last($this->keys) . ':');
    }
}

$k2026 = sodium_crypto_secretbox_keygen();
$rows = ['Asha' => new KeyRing(['2026' => $k2026])->encrypt('IBAN 1'), 'Ben' => new KeyRing(['2026' => $k2026])->encrypt('IBAN 2')];

$ring = new KeyRing(['2026' => $k2026, '2027' => sodium_crypto_secretbox_keygen()]);
$rows['Cleo'] = $ring->encrypt('IBAN 3');

foreach ($rows as $name => $text) {
    $old = $ring->isOld($text);
    echo "$name: ", $ring->decrypt($text), ', key ', strtok($text, ':'), $old ? ', renewing' : '', "\n";
    $rows[$name] = $old ? $ring->encrypt($ring->decrypt($text)) : $text;
}
echo implode(' ', array_map(fn (string $text): string => strtok($text, ':'), $rows)), "\n";
