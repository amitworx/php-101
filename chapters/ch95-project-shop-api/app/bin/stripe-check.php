<?php

declare(strict_types=1);

// Asks Stripe's test mode for one payment page, and shows that asking twice gives the same one.

require __DIR__ . '/../src/Stripe.php';

use GuzzleHttp\Client;
use Shop\StripePayments;

$key = getenv('STRIPE_TEST_KEY') ?: exit("Please set STRIPE_TEST_KEY first.\n");
$payments = new StripePayments(new Client(['timeout' => 10]), $key, 'check-' . bin2hex(random_bytes(4)), 'http://localhost:8095');

$first = $payments->start(1, 79900);
$second = $payments->start(1, 79900);
echo 'A payment page was made: ', str_starts_with($first->url, 'https://') ? 'yes' : 'no', "\n";
echo 'Asking twice gives the same one: ', $first->id === $second->id ? 'yes' : 'no', "\n";
echo "Open it and pay with the test card 4242 4242 4242 4242:\n$first->url\n";
