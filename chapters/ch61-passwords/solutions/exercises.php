<?php

declare(strict_types=1);

// 1. Length first. bcrypt reads only 72 bytes, so we say so, and don't cut in silence.
function passwordProblem(#[SensitiveParameter] string $password, string $email): ?string
{
    $popular = ['123456789012', 'passwordpassword', 'qwertyuiopas', 'iloveyouiloveyou', 'password1234',
        'administrator', 'welcome12345', 'letmeinletmein', '111111111111', 'abcdefghijkl'];

    return match (true) {
        mb_strlen($password) < 12 => 'Please use at least 12 characters. A short sentence is fine.',
        strlen($password) > 72 => 'Please use at most 72 bytes.',
        mb_strtolower($password) === mb_strtolower($email) => 'Please don\'t use your email address.',
        in_array(mb_strtolower($password), $popular, true) => 'This is one of the first that everybody tries.',
        default => null,
    };
}
assert(passwordProblem('seven green teapots', 'a@example.com') === null);
assert(passwordProblem('teapot', 'a@example.com') !== null);
assert(passwordProblem('Asha.Nair@example.com', 'asha.nair@example.com') !== null);

// 2. Store password_hash() of each, and delete a code once it has been used.
/** @return list<string> */
function recoveryCodes(int $count = 10): array
{
    $random = new Random\Randomizer();
    $letters = 'abcdefghjkmnpqrstuvwxyz23456789';

    return array_map(fn (): string => implode('-', str_split($random->getBytesFromString($letters, 8), 4)), range(1, $count));
}
$codes = recoveryCodes();
assert(count(array_unique($codes)) === 10 && preg_match('/^[a-z2-9]{4}-[a-z2-9]{4}$/', $codes[0]) === 1);

// 3. The same calculation as in the chapter.
function totp(string $secret, int $time): string
{
    $hash = hash_hmac('sha1', pack('J', intdiv($time, 30)), $secret, true);
    $number = unpack('N', $hash, ord($hash[19]) & 15)[1] & 0x7FFFFFFF;

    return str_pad((string) ($number % 1_000_000), 6, '0', STR_PAD_LEFT);
}
assert(totp('12345678901234567890', 59) === '287082');

// 4. Every page looks only at user_id. If it's set, the person is in, whatever we planned.
//    Use another name, such as $_SESSION['waiting_for_code'] = $user->id, with a time limit of some minutes.

echo "All checks passed.\n";
