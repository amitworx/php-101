<?php

declare(strict_types=1);

require __DIR__ . '/src/database.php';

$contacts = new Contacts(contactsDatabase());

$asha = $contacts->create(new Contact(null, 'Asha Nair', 'asha@example.com', 'Pune'));
echo "Created number $asha->id\n";

$contacts->update(new Contact($asha->id, 'Asha Nair', 'asha@example.com', 'Mumbai', $asha->version));
echo 'Lives in ', $contacts->find($asha->id)->city, "\n";

var_dump($contacts->delete($asha->id), $contacts->delete($asha->id), $contacts->find($asha->id));
