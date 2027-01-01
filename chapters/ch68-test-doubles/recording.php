<?php

declare(strict_types=1);

require __DIR__ . '/src/Checkout.php';

final class RecordingMailer implements Mailer
{
    /** @var list<string> */
    public array $sent = [];

    public function send(string $to, string $subject): void
    {
        $this->sent[] = "$to: $subject";
    }
}

final class PretendBank implements Bank
{
    private int $number = 0;

    public function charge(string $card, int $amount): string
    {
        return $card === 'refused-card' ? throw new CardRefused() : 'R-' . ++$this->number;
    }
}

final class OrdersInMemory implements Orders
{
    /** @var array<string, int> */
    private array $orders = [];

    public function save(string $receipt, int $amount): void
    {
        $this->orders[$receipt] = $amount;
    }

    public function all(): array
    {
        return $this->orders;
    }
}

$checkout = new Checkout(new PretendBank(), $mailer = new RecordingMailer(), $orders = new OrdersInMemory());
$checkout->pay('asha@example.com', 'good-card', 500);
$checkout->pay('ben@example.com', 'refused-card', 900);
$checkout->pay('cleo@example.com', 'good-card', 700);

echo implode("\n", $mailer->sent), "\n";
echo json_encode($orders->all()), "\n";
