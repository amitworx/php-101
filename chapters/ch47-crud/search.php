<?php

declare(strict_types=1);

require __DIR__ . '/src/database.php';
require __DIR__ . '/src/ContactSearch.php';

$pdo = contactsDatabase();
$contacts = new Contacts($pdo);
foreach (['Asha Nair' => 'Pune', 'Ben Cole' => 'Leeds', 'Cleo Roy' => 'Pune', 'Dev Rao' => 'Pune', 'Eva Cohen' => 'Leeds'] as $name => $city) {
    $contacts->create(new Contact(null, $name, strtolower(strtok($name, ' ')) . '@example.com', $city));
}

$search = new ContactSearch($pdo);
$show = fn (array $r): string => $r['total'] . ' found: ' . implode(', ', array_column($r['rows'], 'name')) . "\n";

echo $show($search->find());
echo $show($search->find(words: 'ev'));
echo $show($search->find(city: 'Pune', sort: '-name'));
echo $show($search->find(city: 'Pune', page: 2, perPage: 2));
echo $show($search->find(words: '%'));
