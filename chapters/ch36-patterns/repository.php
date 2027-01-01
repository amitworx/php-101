<?php

declare(strict_types=1);

final readonly class Customer
{
    public function __construct(public int $id, public string $name, public string $city) {}
}

interface Customers
{
    public function find(int $id): ?Customer;

    /** @return list<Customer> */
    public function inCity(string $city): array;

    public function save(Customer $customer): void;
}

final class CustomersInMemory implements Customers
{
    /** @var array<int, Customer> */
    private array $all = [];

    public function find(int $id): ?Customer { return $this->all[$id] ?? null; }

    public function inCity(string $city): array
    {
        return array_values(array_filter($this->all, fn (Customer $c): bool => $c->city === $city));
    }

    public function save(Customer $customer): void { $this->all[$customer->id] = $customer; }
}

$customers = new CustomersInMemory();
$customers->save(new Customer(1, 'Asha', 'Pune'));
$customers->save(new Customer(2, 'Ben', 'Leeds'));
$customers->save(new Customer(3, 'Cleo', 'Pune'));

echo $customers->find(2)?->name ?? 'nobody', ', ', count($customers->inCity('Pune')), " in Pune\n";
