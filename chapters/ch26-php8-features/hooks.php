<?php

declare(strict_types=1);

final class Member
{
    public string $email {
        set(string $value) {
            if (!str_contains($value, '@')) {
                throw new InvalidArgumentException("\"$value\" isn't an email address.");
            }
            $this->email = strtolower(trim($value));
        }
    }

    public string $fullName {
        get => "$this->first $this->last";
    }

    public function __construct(
        public string $first,
        public string $last,
        string $email,
    ) {
        $this->email = $email;
    }
}

$member = new Member('Asha', 'Nair', ' Asha@Example.com ');
echo "$member->fullName <$member->email>\n";

$member->last = 'Menon';
echo $member->fullName, "\n";

try {
    $member->email = 'nonsense';
} catch (InvalidArgumentException $problem) {
    echo $problem->getMessage(), "\n";
}
