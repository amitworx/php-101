<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class TicketWasClosed extends Notification
{
    public function __construct(public readonly Ticket $ticket) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject("Ticket {$this->ticket->id} is closed")
            ->greeting("Hello {$notifiable->name}!")
            ->line("We have closed your ticket \"{$this->ticket->title}\".")
            ->line('If the problem comes back, please open a new one.');
    }
}
