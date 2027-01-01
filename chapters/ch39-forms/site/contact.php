<?php

declare(strict_types=1);

require __DIR__ . '/../src/ContactForm.php';

$form = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = new ContactForm($_POST);
    if ($form->isValid()) {
        // ... here we'd send the message ...
        header('Location: /thanks.php', response_code: 303);
        exit;
    }
    http_response_code(422);
}

require __DIR__ . '/../src/contact_view.php';
