<?php

declare(strict_types=1);

require __DIR__ . '/../src/session.php';

openSession();

// A real check of the password comes in Chapter 61.
$ok = ($_POST['user'] ?? '') === 'asha' && ($_POST['password'] ?? '') === 'test-only-password';
if (!$ok) {
    http_response_code(422);
    exit("Wrong name or password.\n");
}

session_regenerate_id(delete_old_session: true);
$_SESSION = ['user' => 'asha', 'since' => time(), 'last_seen' => time()];

header('Location: /account.php', response_code: 303);
exit;
