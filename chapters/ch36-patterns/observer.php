<?php

declare(strict_types=1);

final readonly class OrderPlaced
{
    public function __construct(public int $id, public string $email, public int $total) {}
}

final class Events
{
    /** @var array<class-string, list<Closure>> */
    private array $listeners = [];

    /** @param class-string $event */
    public function listen(string $event, Closure $listener): void
    {
        $this->listeners[$event][] = $listener;
    }

    public function dispatch(object $event): void
    {
        foreach ($this->listeners[$event::class] ?? [] as $listener) {
            $listener($event);
        }
    }
}

$events = new Events();
$events->listen(OrderPlaced::class, function (OrderPlaced $event): void {
    echo "Mail to $event->email: thank you!\n";
});
$events->listen(OrderPlaced::class, function (OrderPlaced $event): void {
    echo "Warehouse: please pack order $event->id.\n";
});

$events->dispatch(new OrderPlaced(17, 'asha@example.com', 1099));
