<?php

declare(strict_types=1);

// 2. Tidy up first, then check.
function cleanPhone(string $input): ?string
{
    $digits = preg_replace('/[\s\-().\/]/', '', $input);

    return preg_match('/^\+?\d{7,15}$/D', $digits) === 1 ? $digits : null;
}
assert(cleanPhone('+91 (98) 1234-5678') === '+919812345678');
assert(cleanPhone('call me') === null && cleanPhone('123') === null);

// 3. Errors by field. An empty array means that all is well.
/**
 * @param array<mixed> $input
 * @return array<string, string>
 */
function validateSignUp(array $input): array
{
    $text = fn (string $field): string => is_string($input[$field] ?? null) ? $input[$field] : '';

    return array_filter([
        'email' => filter_var(trim($text('email')), FILTER_VALIDATE_EMAIL) === false
            ? 'Please enter your email address.' : null,
        // No trim() here: spaces are allowed in a password.
        'password' => mb_strlen($text('password')) < 12 ? 'Please use at least 12 characters.' : null,
        'terms' => $text('terms') === 'yes' ? null : 'Please accept the terms.',
    ]);
}
assert(validateSignUp(['email' => 'a@b.example', 'password' => 'correct horse', 'terms' => 'yes']) === []);
assert(array_keys(validateSignUp([])) === ['email', 'password', 'terms']);
assert(array_keys(validateSignUp(['email' => 'a@b.example', 'password' => ['x'], 'terms' => 'yes'])) === ['password']);

// 4. Nothing at all! A box that isn't ticked isn't sent, so use: $copy = isset($input['copy']);

echo "All checks passed.\n";
