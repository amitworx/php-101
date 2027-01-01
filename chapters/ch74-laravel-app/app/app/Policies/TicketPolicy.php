<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\User;
use Illuminate\Auth\Access\Response;

final class TicketPolicy
{
    public function view(User $user, Ticket $ticket): Response
    {
        return $user->is_agent || $ticket->user()->is($user) ? Response::allow() : Response::denyAsNotFound();
    }

    public function reply(User $user, Ticket $ticket): Response
    {
        return $ticket->status === TicketStatus::Open ? $this->view($user, $ticket) : Response::deny('This ticket is closed.');
    }

    public function close(User $user, Ticket $ticket): bool
    {
        return (bool) $user->is_agent;
    }
}
