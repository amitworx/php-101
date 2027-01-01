<?php

declare(strict_types=1);

require __DIR__ . '/src/database.php';

$contacts = new Contacts(contactsDatabase());
$id = $contacts->create(new Contact(null, 'Cleo Roy', 'cleo@example.com', 'Agra'))->id;

$ashasForm = $contacts->find($id);
$bensForm = $contacts->find($id);

$contacts->update(new Contact($id, 'Cleo Roy', 'cleo@example.com', 'Delhi', $ashasForm->version));
echo "Asha saved.\n";

try {
    $contacts->update(new Contact($id, 'Cleopatra Roy', 'cleo@example.com', $bensForm->city, $bensForm->version));
} catch (ContactChanged $problem) {
    echo "Ben: {$problem->getMessage()}\n";
}
