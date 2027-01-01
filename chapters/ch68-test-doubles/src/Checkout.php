<?php

declare(strict_types=1);

final class CardRefused extends RuntimeException {}

interface Bank
{
    /** @throws CardRefused */
    public function charge(string $card, int $amount): string;
}

interface Mailer
{
    public function send(string $to, string $subject): void;
}

interface Orders
{
    public function save(string $receipt, int $amount): void;

    /** @return array<string, int> */
    public function all(): array;
}

final readonly class Checkout
{
    public function __construct(private Bank $bank, private Mailer $mailer, private Orders $orders) {}

    public function pay(string $email, string $card, int $amount): bool
    {
        try {
            $receipt = $this->bank->charge($card, $amount);
        } catch (CardRefused) {
            $this->mailer->send($email, 'Your card was refused');

            return false;
        }
        $this->orders->save($receipt, $amount);
        $this->mailer->send($email, "Thank you! Receipt $receipt");

        return true;
    }
}
