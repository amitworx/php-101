<?php

declare(strict_types=1);

final class Ticket
{
    private ?string $solution = null;

    public function __construct(private readonly string $question) {}

    public function solve(string $solution): void
    {
        if ($this->isSolved()) {
            throw new DomainException('This ticket is already solved.');
        }
        if (trim($solution) === '') {
            throw new InvalidArgumentException('Please say how you solved it.');
        }
        $this->solution = $solution;
    }

    public function reopen(): void
    {
        $this->solution = null;
    }

    public function isSolved(): bool
    {
        return $this->solution !== null;
    }

    public function summary(): string
    {
        return $this->question . ' ' . ($this->solution ?? '(still open)');
    }
}

$ticket = new Ticket('The printer is on fire.');
echo $ticket->summary(), "\n";

$ticket->solve('Used the extinguisher.');
echo $ticket->summary(), "\n";
