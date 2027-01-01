<?php

// Called by jit.php
declare(strict_types=1);

function calculate(): int
{
    $inside = 0;
    for ($y = -39; $y < 39; $y++) {
        for ($x = -39; $x < 39; $x++) {
            $real = $y / 40.0 - 0.5;
            $imaginary = $x / 40.0;
            $a = $b = 0.0;
            for ($i = 0; $i < 600 && $a * $a + $b * $b < 4; $i++) {
                $next = $a * $a - $b * $b + $real;
                $b = 2 * $a * $b + $imaginary;
                $a = $next;
            }
            $inside += $i === 600 ? 1 : 0;
        }
    }

    return $inside;
}

function webPage(): int
{
    $html = '';
    for ($i = 0; $i < 60_000; $i++) {
        $row = json_decode('{"name": "Lamp <b>", "price": 799, "tags": ["light", "home"]}', true);
        $html .= '<li>' . htmlspecialchars($row['name']) . ' ' . number_format($row['price'] / 100, 2) . implode(',', $row['tags']) . '</li>';
    }

    return strlen($html);
}

foreach (['calculate' => calculate(...), 'webPage' => webPage(...)] as $name => $work) {
    $start = hrtime(true);
    $work();
    printf("  %-10s %4d ms\n", $name, (hrtime(true) - $start) / 1e6);
}
