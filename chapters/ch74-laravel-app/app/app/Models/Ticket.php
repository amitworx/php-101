<?php

declare(strict_types=1);

namespace App\Models;

use App\Events\TicketClosed;
use Database\Factories\TicketFactory;
use DomainException;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title'])]
final class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory;

    protected $attributes = ['status' => 'open'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['status' => TicketStatus::class];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Reply, $this> */
    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class);
    }

    /** @param Builder<self> $query */
    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        $query->when(!$user->is_agent, fn (Builder $q) => $q->whereBelongsTo($user));
    }

    public function close(): void
    {
        if ($this->status === TicketStatus::Closed) {
            throw new DomainException('This ticket is already closed.');
        }
        $this->status = TicketStatus::Closed;
        $this->save();
        TicketClosed::dispatch($this);
    }
}
