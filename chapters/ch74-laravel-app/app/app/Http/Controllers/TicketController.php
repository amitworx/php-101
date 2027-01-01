<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Jobs\ArchiveTicket;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class TicketController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tickets = Ticket::visibleTo($request->user())->with('user')->withCount('replies')->latest('id')->paginate(20);

        return response()->json($tickets->through(fn (Ticket $ticket): array => [
            'id' => $ticket->id,
            'title' => $ticket->title,
            'status' => $ticket->status->value,
            'from' => $ticket->user->name,
            'replies' => $ticket->replies_count,
        ]));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:120']]);
        $ticket = new Ticket($data);
        $ticket->user()->associate($request->user());
        $ticket->save();

        return response()->json(['id' => $ticket->id], 201);
    }

    public function reply(Request $request, Ticket $ticket): JsonResponse
    {
        Gate::authorize('reply', $ticket);
        $data = $request->validate(['text' => ['required', 'string', 'max:5000']]);
        $reply = $ticket->replies()->make($data);
        $reply->user()->associate($request->user());
        $reply->save();

        return response()->json(['id' => $reply->id], 201);
    }

    public function close(Ticket $ticket): Response
    {
        Gate::authorize('close', $ticket);
        $ticket->close();
        ArchiveTicket::dispatch($ticket);

        return response()->noContent();
    }
}
