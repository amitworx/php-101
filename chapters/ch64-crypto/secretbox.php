<?php

declare(strict_types=1);

final readonly class Encryptor
{
    public function __construct(#[SensitiveParameter] private string $key)
    {
        if (strlen($key) !== SODIUM_CRYPTO_SECRETBOX_KEYBYTES) {
            throw new InvalidArgumentException('The key has the wrong length.');
        }
    }

    public function encrypt(#[SensitiveParameter] string $plain): string
    {
        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);

        return base64_encode($nonce . sodium_crypto_secretbox($plain, $nonce, $this->key));
    }

    public function decrypt(string $text): string
    {
        $bytes = (string) base64_decode($text, true);
        $length = SODIUM_CRYPTO_SECRETBOX_NONCEBYTES;
        $plain = strlen($bytes) < $length + SODIUM_CRYPTO_SECRETBOX_MACBYTES
            ? false
            : sodium_crypto_secretbox_open(substr($bytes, $length), substr($bytes, 0, $length), $this->key);

        return $plain === false ? throw new RuntimeException('This can\'t be decrypted.') : $plain;
    }
}

$safe = new Encryptor(sodium_crypto_secretbox_keygen());
$hidden = $safe->encrypt('IBAN XX00 1234');

echo strlen($hidden), " characters, and none of them readable\n";
echo $safe->decrypt($hidden), "\n";
var_dump($safe->encrypt('hello') === $safe->encrypt('hello'));

$hidden[40] = $hidden[40] === 'A' ? 'B' : 'A';
try {
    $safe->decrypt($hidden);
} catch (RuntimeException $problem) {
    echo $problem->getMessage(), "\n";
}
