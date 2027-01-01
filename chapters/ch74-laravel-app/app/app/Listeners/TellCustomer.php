<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\TicketClosed;
use App\Notifications\TicketWasClosed;
use Illuminate\Contracts\Queue\ShouldQueue;

final class TellCustomer implements ShouldQueue
{
    public function handle(TicketClosed $event): void
    {
        $event->ticket->user->notify(new TicketWasClosed($event->ticket));
    }
}
