<?php

declare(strict_types=1);

final class Ticket
{
    private string $status = 'open';
    private ?string $solution = null;

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): void { $this->status = $status; }
    public function getSolution(): ?string { return $this->solution; }
    public function setSolution(?string $solution): void { $this->solution = $solution; }
}

$ticket = new Ticket();
$ticket->setStatus('closed');

echo $ticket->getStatus(), ', solution: ', $ticket->getSolution() ?? 'none', "\n";
