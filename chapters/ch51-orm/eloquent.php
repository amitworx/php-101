<?php

declare(strict_types=1);

require __DIR__ . '/src/eloquent.php';

$asha = Customer::create(['name' => 'Asha', 'city' => 'Pune']);
$asha->orders()->create(['total' => 799, 'paid' => true]);
$asha->orders()->create(['total' => 250]);
Customer::create(['name' => 'Ben', 'city' => 'Leeds'])->orders()->create(['total' => 4500]);

$asha->city = 'Mumbai';
$asha->save();

echo Customer::find(1)->city, "\n";
echo Customer::where('city', 'Mumbai')->count(), " customer in Mumbai\n";
echo 'Asha owes ', $asha->orders()->where('paid', false)->sum('total'), "\n";

$big = Order::where('total', '>', 500)->orderByDesc('total')->get();
foreach ($big as $order) {
    echo "$order->total by {$order->customer->name}\n";
}
