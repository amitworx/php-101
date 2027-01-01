<?php

declare(strict_types=1);

// 1. a) Hash, with password_hash  b) Sign  c) Encrypt  d) Hash, with SHA-256

// 2. getBytesFromString chooses fairly from the letters.
function inviteCode(): string
{
    $part = fn (): string => new Random\Randomizer()->getBytesFromString('ABCDEFGHJKLMNPQRSTUVWXYZ23456789', 4);

    return 'TEA-' . $part() . '-' . $part();
}
assert(preg_match('/^TEA-[A-HJ-NP-Z2-9]{4}-[A-HJ-NP-Z2-9]{4}$/', inviteCode()) === 1 && inviteCode() !== inviteCode());

// 3. hash_file reads piece by piece, so even large files are no problem.
function fileFingerprint(string $path): string
{
    return hash_file('sha256', $path);
}
function isGenuine(string $path, string $expected): bool
{
    return hash_equals(strtolower($expected), fileFingerprint($path));
}
assert(isGenuine(__FILE__, strtoupper(hash('sha256', file_get_contents(__FILE__)))) && !isGenuine(__FILE__, 'abc'));

// 4. The salt isn't secret, but we need it again for the same key.
function keyFromPassword(#[SensitiveParameter] string $password, string $salt): string
{
    return sodium_crypto_pwhash(
        SODIUM_CRYPTO_SECRETBOX_KEYBYTES,
        $password,
        $salt,
        SODIUM_CRYPTO_PWHASH_OPSLIMIT_INTERACTIVE,
        SODIUM_CRYPTO_PWHASH_MEMLIMIT_INTERACTIVE,
    );
}
function encryptWithPassword(#[SensitiveParameter] string $text, #[SensitiveParameter] string $password): string
{
    $salt = random_bytes(SODIUM_CRYPTO_PWHASH_SALTBYTES);
    $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);

    return $salt . $nonce . sodium_crypto_secretbox($text, $nonce, keyFromPassword($password, $salt));
}
function decryptWithPassword(string $bytes, #[SensitiveParameter] string $password): ?string
{
    $salt = substr($bytes, 0, SODIUM_CRYPTO_PWHASH_SALTBYTES);
    $nonce = substr($bytes, strlen($salt), SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
    $plain = sodium_crypto_secretbox_open(substr($bytes, strlen($salt . $nonce)), $nonce, keyFromPassword($password, $salt));

    return $plain === false ? null : $plain;
}
$box = encryptWithPassword('the recipe', 'seven green teapots');
assert(decryptWithPassword($box, 'seven green teapots') === 'the recipe' && decryptWithPassword($box, 'wrong') === null);

echo "All checks passed.\n";
