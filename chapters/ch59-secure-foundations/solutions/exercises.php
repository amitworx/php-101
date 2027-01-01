<?php

declare(strict_types=1);

// 1. Sending spam to strangers through us. Writing advertising into the message. Finding out who's
//    a member ("already registered"). Thousands of mails per minute. Header injection in the address.
//    Links in the message that lead to a fake page.

// 2. A second factor at login. Rights: an employee sees only what they need. A limit for exports.
//    A log of who looked at what, and an alarm for unusual amounts. A short session. Login only from
//    certain networks.

// 3. The only way in is through the check.
final readonly class Email
{
    private function __construct(public string $value) {}

    public static function fromInput(mixed $input): self
    {
        $value = is_string($input) ? filter_var(trim($input), FILTER_VALIDATE_EMAIL) : false;

        return $value === false ? throw new InvalidArgumentException('Not an email address.') : new self($value);
    }
}
assert(Email::fromInput(' asha@example.com ')->value === 'asha@example.com');
foreach (['asha', "a@example.com\nBcc: b@example.com", ['a@example.com'], null] as $bad) {
    try {
        Email::fromInput($bad);
        assert(false);
    } catch (InvalidArgumentException) {
    }
}

// 4. A list of forbidden things is never complete. Somebody will name their file shop.sql.old.
//    With a public folder, everything that isn't in there is safe by default.
function isSafePath(string $requested): bool
{
    $path = rawurldecode((string) parse_url($requested, PHP_URL_PATH));

    return preg_match('~(^|/)\.|\.(sql|zip|bak|log)$~i', $path) !== 1;
}
assert(isSafePath('/images/lamp.jpg') && isSafePath('/orders/17'));
assert(!isSafePath('/.env') && !isSafePath('/.git/config') && !isSafePath('/%2eenv') && !isSafePath('/shop.SQL'));
assert(!isSafePath('/images/../../secret'));

echo "All checks passed.\n";
