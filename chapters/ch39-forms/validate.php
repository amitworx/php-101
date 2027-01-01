<?php

declare(strict_types=1);

require __DIR__ . '/src/ContactForm.php';

$good = new ContactForm([
    'name' => "  Asha \t Nair", 'email' => ' asha@example.com', 'topic' => 'order',
    'message' => 'When will my lamp arrive?',
]);
var_dump($good->isValid(), $good->name);

$bad = new ContactForm(['name' => '', 'email' => 'asha@', 'topic' => 'hacking', 'message' => ['x']]);
print_r($bad->errors);
