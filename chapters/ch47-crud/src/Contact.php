<?php

declare(strict_types=1);

final readonly class Contact
{
    public function __construct(
        public ?int $id,
        public string $name,
        public string $email,
        public string $city = '',
        public int $version = 1,
    ) {}
}
