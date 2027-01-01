<?php

declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit("Please use the form.\n");
}

// ... here we'd save the order ...

header('Location: /thanks.php?order=17', response_code: 303);
exit;
