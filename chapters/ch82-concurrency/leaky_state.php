<?php

declare(strict_types=1);

final class CurrentUser
{
    public static ?string $name = null;
}

final class Cart
{
    /** @var list<string> */
    public array $items = [];
}

/** @param array<string, string> $request */
function handle(array $request, Cart $cart): string
{
    if (isset($request['user'])) {
        CurrentUser::$name = $request['user'];
    }
    if (isset($request['add'])) {
        $cart->items[] = $request['add'];
    }

    return 'Hello ' . (CurrentUser::$name ?? 'stranger') . ', your basket: ' . (implode(', ', $cart->items) ?: 'empty');
}

echo "One process, many requests, and everything is remembered:\n";
$cart = new Cart(); // a "service" that exists once
echo '  ', handle(['user' => 'Asha', 'add' => 'lamp'], $cart), "\n";
echo '  ', handle([], $cart), "\n";

echo "A new start for each request:\n";
foreach ([['user' => 'Asha', 'add' => 'lamp'], []] as $request) {
    CurrentUser::$name = null;
    echo '  ', handle($request, new Cart()), "\n";
}
