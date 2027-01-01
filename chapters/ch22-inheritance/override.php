<?php

// Output varies a little with the PHP version.
declare(strict_types=1);

class Ticket
{
    public function price(): int
    {
        return 400;
    }
}

class StudentTicket extends Ticket
{
    #[\Override]
    public function prize(): int
    {
        return 200;
    }
}
