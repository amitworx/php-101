<?php

declare(strict_types=1);

final class OrderProcessor
{
    public function process(array $lines, string $customerType, string $email): int
    {
        $total = 0;
        foreach ($lines as [$price, $quantity]) {
            $total += $price * $quantity;
        }

        if ($customerType === 'student') {
            $total = (int) round($total * 0.9);
        } elseif ($customerType === 'vip') {
            $total = (int) round($total * 0.8);
        }

        file_put_contents(__DIR__ . '/out_orders.txt', "$email;$total\n", FILE_APPEND);
        echo "Mail to $email: thank you for your order of $total rupees!\n";

        return $total;
    }
}

new OrderProcessor()->process([[799, 1], [30, 10]], 'student', 'asha@example.com');
unlink(__DIR__ . '/out_orders.txt');
