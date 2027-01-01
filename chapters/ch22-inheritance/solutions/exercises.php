<?php

declare(strict_types=1);

// 1. Each child knows how it's paid.
abstract class Employee
{
    public function __construct(public readonly string $name) {}

    abstract public function monthlyPay(): int;

    public function kind(): string
    {
        return static::class;
    }
}

final class Salaried extends Employee
{
    public function __construct(string $name, private readonly int $salary)
    {
        parent::__construct($name);
    }

    #[\Override]
    public function monthlyPay(): int
    {
        return $this->salary;
    }
}

final class Hourly extends Employee
{
    public function __construct(string $name, private readonly int $hours, private readonly int $rate)
    {
        parent::__construct($name);
    }

    #[\Override]
    public function monthlyPay(): int
    {
        return $this->hours * $this->rate;
    }
}

// 2. It never asks which kind it has.
function payroll(Employee ...$staff): int
{
    return array_sum(array_map(fn (Employee $e): int => $e->monthlyPay(), $staff));
}
assert(payroll(new Salaried('Ana', 50_000), new Hourly('Bo', 80, 300)) === 74_000);

// 3. The child's name.
assert(new Hourly('Bo', 1, 1)->kind() === 'Hourly');

// 4. An order service isn't a logger. It has one.
final class MemoryLogger
{
    /** @var list<string> */
    public array $lines = [];

    public function log(string $line): void
    {
        $this->lines[] = $line;
    }
}
final class OrderService
{
    public function __construct(private readonly MemoryLogger $logger) {}

    public function place(int $id): void
    {
        $this->logger->log("Order $id placed");
    }
}
$logger = new MemoryLogger();
new OrderService($logger)->place(7);
assert($logger->lines === ['Order 7 placed']);

echo "All checks passed.\n";
