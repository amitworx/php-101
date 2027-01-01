<?php

declare(strict_types=1);

const ALLOWED = [
    'Domain' => [],
    'Application' => ['Domain'],
    'Infrastructure' => ['Application', 'Domain'],
];

/** @return list<string> */
function violations(string $layer, string $code): array
{
    preg_match_all('/^use ([\w\\\\]+)/m', $code, $uses);

    return array_values(array_filter($uses[1], function (string $class) use ($layer): bool {
        if (preg_match('/^Library\\\\(\w+)/', $class, $m) === 1) {
            return $m[1] !== $layer && !in_array($m[1], ALLOWED[$layer], true);
        }

        return $layer !== 'Infrastructure' && in_array($class, ['PDO', 'GuzzleHttp\Client'], true);
    }));
}

foreach (array_keys(ALLOWED) as $layer) {
    foreach (glob(__DIR__ . "/src/$layer/*.php") as $file) {
        echo "$layer/", basename($file), ': ', implode(', ', violations($layer, file_get_contents($file))) ?: 'fine', "\n";
    }
}
echo 'A bad example: ', implode(', ', violations('Domain', "<?php\nuse PDO;\nuse Library\\Infrastructure\\SqlLoans;\n")), "\n";
