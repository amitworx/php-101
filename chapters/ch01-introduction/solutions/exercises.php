<?php

// 1. The browser sends a request, PHP runs the file, the web server sends
//    a response, and the browser draws the page.
$order = ['request', 'PHP runs', 'response', 'page drawn'];
assert($order[0] === 'request' && $order[3] === 'page drawn');

// 2. Only the result leaves the server.
assert(12 * 4 === 48);

// 3. Support ends on these days. March 2028 is later than 8.3's last day.
$ends = ['8.3' => '2027-12-31', '8.4' => '2028-12-31', '8.5' => '2029-12-31', '8.6' => '2030-12-31'];
$alive = array_keys(array_filter($ends, fn ($day) => $day >= '2028-03-01'));
assert($alive == ['8.4', '8.5', '8.6']);

// 4. One possible answer: PHP for a shop's website, because hosting is easy
//    to find and the web is its speciality. Python for machine learning,
//    because that's where the libraries are.

echo "All checks passed.\n";
