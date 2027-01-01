<?php

declare(strict_types=1);

final readonly class Address
{
    public function __construct(
        public string $street,
        public string $city,
        public string $country = 'India',
    ) {}

    public function withStreet(string $street): self
    {
        return new self($street, $this->city, $this->country);
    }
}

$home = new Address('Lake Road 4', 'Udaipur');
$moved = $home->withStreet('Hill View 9');

echo $home->street, ' => ', $moved->street, ', still in ', $moved->city, "\n";
