<?php

declare(strict_types=1);

final readonly class Customer
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public string $passwordHash,
        public DateTimeImmutable $joined,
    ) {}
}

final readonly class CustomerView implements JsonSerializable
{
    public function __construct(private Customer $customer) {}

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->customer->id,
            'name' => $this->customer->name,
            'joined_at' => $this->customer->joined->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z'),
        ];
    }
}

$asha = new Customer(7, 'Asha Nair', 'asha@example.com', '$argon2id$...', new DateTimeImmutable('2027-01-15 09:30', new DateTimeZone('Asia/Kolkata')));
echo json_encode($asha, JSON_UNESCAPED_SLASHES), "\n\n";
echo json_encode(['data' => new CustomerView($asha)]), "\n";
