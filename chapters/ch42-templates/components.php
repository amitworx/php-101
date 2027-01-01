<?php

declare(strict_types=1);

require __DIR__ . '/src/View.php';

function price(int $paise, ?int $oldPaise = null): string
{
    $show = fn (int $p): string => '₹' . number_format($p / 100, 2);
    $old = $oldPaise === null ? '' : '<s aria-label="Old price">' . $show($oldPaise) . '</s> ';

    return "<span class=\"price\">$old{$show($paise)}</span>";
}

function notice(string $text, string $kind = 'info'): string
{
    $role = $kind === 'error' ? 'alert' : 'status';

    return sprintf('<div class="notice notice-%s" role="%s">%s</div>', e($kind), $role, e($text));
}

echo price(79900), "\n", price(69900, oldPaise: 79900), "\n";
echo notice('Saved & sent!'), "\n", notice('The card was declined.', 'error'), "\n";
