<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Reply;
use App\Models\Ticket;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

final class ArchiveTicket implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    /** @var list<int> */
    public array $backoff = [10, 60, 300];

    public function __construct(public readonly Ticket $ticket) {}

    public function handle(): void
    {
        $this->ticket->load('replies.user');
        Storage::put("archive/{$this->ticket->id}.json", json_encode([
            'title' => $this->ticket->title,
            'replies' => $this->ticket->replies->map(fn (Reply $reply): string => "{$reply->user->name}: $reply->text"),
        ], JSON_THROW_ON_ERROR));
    }
}
