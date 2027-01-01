<?php

declare(strict_types=1);

use Shop\Billing\CreateInvoice;
use Shop\Catalogue\SqlPriceList;
use Shop\Orders\{OrderPlaced, PlaceOrder};

require __DIR__ . '/src/modules.php';

$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE catalogue_products (slug TEXT PRIMARY KEY, price INTEGER);
    CREATE TABLE orders_orders (id INTEGER PRIMARY KEY, customer TEXT, total INTEGER);
    CREATE TABLE billing_invoices (order_id INTEGER PRIMARY KEY, customer TEXT, amount INTEGER);
    INSERT INTO catalogue_products VALUES ('lamp', 799), ('mug', 250)");

$createInvoice = new CreateInvoice($pdo);
$placeOrder = new PlaceOrder($pdo, new SqlPriceList($pdo), fn (OrderPlaced $event) => $createInvoice($event));
$placeOrder('Asha', ['lamp' => 1, 'mug' => 2]);

echo json_encode($pdo->query('SELECT * FROM billing_invoices')->fetch(PDO::FETCH_ASSOC)), "\n";
