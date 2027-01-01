<?php

declare(strict_types=1);

final readonly class Email
{
    public string $address;

    public function __construct(string $text)
    {
        $clean = mb_strtolower(trim($text));
        if (filter_var($clean, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException("\"$text\" isn't an email address.");
        }
        $this->address = $clean;
    }

    public function domain(): string
    {
        return substr(strrchr($this->address, '@'), 1);
    }

    public function equals(self $other): bool
    {
        return $this->address === $other->address;
    }
}

function invite(Email $to): string
{
    return "Invitation sent to $to->address";
}

echo invite(new Email('  Asha@Example.com ')), "\n";
var_dump(new Email('a@b.example')->equals(new Email('A@B.example')));
