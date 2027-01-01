<?php

declare(strict_types=1);

require __DIR__ . '/src/eloquent.php';

use Illuminate\Database\Capsule\Manager as Database;

foreach (range(1, 10) as $i) {
    Customer::create(['name' => "Customer $i", 'city' => 'Pune'])->orders()->create(['total' => $i * 100]);
}

Database::connection()->enableQueryLog();
$count = function (callable $work): int {
    Database::connection()->flushQueryLog();
    $work();

    return count(Database::connection()->getQueryLog());
};

echo 'Lazy:  ', $count(function (): void {
    foreach (Customer::all() as $customer) {
        $customer->orders->sum('total');
    }
}), " queries\n";

echo 'Eager: ', $count(function (): void {
    foreach (Customer::with('orders')->get() as $customer) {
        $customer->orders->sum('total');
    }
}), " queries\n";

echo 'Count: ', $count(function (): void {
    foreach (Customer::withSum('orders', 'total')->get() as $customer) {
        $customer->orders_sum_total;
    }
}), " query\n";

Illuminate\Database\Eloquent\Model::preventLazyLoading();
try {
    Customer::all()->first()->orders;
} catch (Illuminate\Database\LazyLoadingViolationException $problem) {
    echo $problem->getMessage(), "\n";
}
