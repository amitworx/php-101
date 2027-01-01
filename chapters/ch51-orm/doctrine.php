<?php

declare(strict_types=1);

require __DIR__ . '/src/doctrine.php';

$manager = entityManager();

$asha = new Customer('Asha', 'Pune');
$asha->order(799)->pay();
$asha->order(250);
$manager->persist($asha);
$manager->flush();
$manager->clear(); // forget everything, so that we really read from the database

$asha = $manager->find(Customer::class, 1);
echo "$asha->name owes {$asha->owes()}\n";

$asha->moveTo('Mumbai');
$manager->flush();
$manager->clear();
echo $manager->find(Customer::class, 1)->city, "\n";

$query = $manager->createQuery('SELECT o FROM Order o JOIN o.customer c WHERE c.city = :city AND o.total > 500');
foreach ($query->setParameter('city', 'Mumbai')->getResult() as $order) {
    echo "$order->total by {$order->customer->name}\n";
}
