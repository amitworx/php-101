<?php

declare(strict_types=1);

final class Login
{
    public function __construct(
        public readonly string $user,
        private readonly string $token,
    ) {}

    /** @return array<string, string> */
    public function __serialize(): array
    {
        return ['user' => $this->user];
    }

    /** @param array<string, string> $data */
    public function __unserialize(array $data): void
    {
        $this->user = $data['user'];
        $this->token = '';
    }
}

$text = serialize(new Login('asha', 'top-secret'));
echo $text, "\n";

$back = unserialize($text, ['allowed_classes' => [Login::class]]);
echo $back->user, "\n";

$stranger = unserialize($text, ['allowed_classes' => false]);
echo $stranger::class, "\n";
