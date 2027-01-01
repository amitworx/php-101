<?php

declare(strict_types=1);

$person = [
    'name' => 'Leena',
    'city' => 'Kochi',
    'age' => 29,
];

$person['job'] = 'nurse';   // add
$person['age'] = 30;        // change
unset($person['city']);     // remove

foreach ($person as $key => $value) {
    echo "$key: $value\n";
}

var_dump(array_key_exists('city', $person));
