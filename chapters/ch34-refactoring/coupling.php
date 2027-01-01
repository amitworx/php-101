<?php

declare(strict_types=1);

final readonly class City { public function __construct(public string $name) {} }
final readonly class Address { public function __construct(public City $city) {} }
final readonly class Customer
{
    public function __construct(public Address $address) {}

    public function livesIn(string $city): bool
    {
        return $this->address->city->name === $city;
    }
}
final readonly class Order
{
    public function __construct(public Customer $customer) {}

    public function goesTo(string $city): bool
    {
        return $this->customer->livesIn($city);
    }
}

$order = new Order(new Customer(new Address(new City('Pune'))));

var_dump($order->customer->address->city->name === 'Pune');
var_dump($order->goesTo('Pune'));
