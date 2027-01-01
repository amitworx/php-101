<?php

declare(strict_types=1);

$messages = [
    'feat: discount codes can have an end date',
    'fix: round the tax per line',
    'chore: update the tools',
    'feat!: remove the old CSV export',
];

$groups = [];
$bump = 'patch';
foreach ($messages as $message) {
    if (!preg_match('/^(?<kind>\w+)(?<breaks>!?): (?<text>.+)$/', $message, $m)) {
        continue;
    }
    $title = match ($m['kind']) {
        'feat' => 'Added',
        'fix' => 'Fixed',
        default => null,
    };
    if ($title !== null) {
        $groups[$title][] = '- ' . ucfirst($m['text']) . ($m['breaks'] === '!' ? ' (BREAKING)' : '');
    }
    $bump = match (true) {
        $m['breaks'] === '!' => 'major',
        $m['kind'] === 'feat' && $bump === 'patch' => 'minor',
        default => $bump,
    };
}

echo "Next version: $bump\n";
foreach ($groups as $title => $lines) {
    echo "\n### $title\n", implode("\n", $lines), "\n";
}
