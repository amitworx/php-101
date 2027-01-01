<?php

declare(strict_types=1);

class Ticket
{
    public function __construct(protected readonly int $price) {}

    public function price(): int
    {
        return $this->price;
    }

    public function label(): string
    {
        return "Ticket: {$this->price()} rupees";
    }
}

class StudentTicket extends Ticket
{
    public function price(): int
    {
        return intdiv($this->price, 2);
    }
}

class VipTicket extends Ticket
{
    public function __construct(int $price, private readonly string $lounge)
    {
        parent::__construct($price);
    }

    public function label(): string
    {
        return parent::label() . ", with the $this->lounge lounge";
    }
}

foreach ([new Ticket(400), new StudentTicket(400), new VipTicket(900, 'Blue')] as $ticket) {
    echo $ticket->label(), "\n";
}
