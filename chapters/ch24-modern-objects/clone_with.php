<?php

// Needs PHP 8.5
declare(strict_types=1);

final readonly class Address
{
    public function __construct(
        public string $street,
        public string $city,
        public string $country = 'India',
    ) {}

    public function with(string ...$changes): self
    {
        return clone($this, $changes);
    }
}

$home = new Address('Lake Road 4', 'Udaipur');
$moved = $home->with(street: 'Hill View 9', city: 'Shimla');

echo "$moved->street, $moved->city, $moved->country\n";
