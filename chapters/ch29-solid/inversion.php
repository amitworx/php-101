<?php

declare(strict_types=1);

interface OrderStore
{
    public function save(string $email, int $total): void;
}

interface CustomerMessages
{
    public function thank(string $email, int $total): void;
}

final readonly class PlaceOrder
{
    public function __construct(
        private OrderStore $store,
        private CustomerMessages $messages,
    ) {}

    public function __invoke(string $email, int $total): void
    {
        $this->store->save($email, $total);
        $this->messages->thank($email, $total);
    }
}

final class MemoryStore implements OrderStore
{
    /** @var array<string, int> */
    public array $saved = [];

    public function save(string $email, int $total): void { $this->saved[$email] = $total; }
}

final class ConsoleMessages implements CustomerMessages
{
    public function thank(string $email, int $total): void
    {
        echo "To $email: thank you for your order of $total rupees!\n";
    }
}

$store = new MemoryStore();
$placeOrder = new PlaceOrder($store, new ConsoleMessages());
$placeOrder('asha@example.com', 989);
echo count($store->saved), " order saved\n";
