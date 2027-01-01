<?php

// Output varies a little with the PHP version.
declare(strict_types=1);

foreach (['{"ok": true}', "{'ok': true}", '{"ok": true,}', ''] as $text) {
    try {
        $data = json_decode($text, associative: true, flags: JSON_THROW_ON_ERROR);
        echo $text, ' is fine', "\n";
    } catch (JsonException $problem) {
        echo $text === '' ? '(empty)' : $text, ' => ', $problem->getMessage(), "\n";
    }
}
var_dump(json_validate('[1, 2, 3]'));
