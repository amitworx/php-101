<?php

declare(strict_types=1);

require __DIR__ . '/src/NewOrder.php';

// From openapi.yaml. In a real test, a YAML parser would read the file.
$described = ['product_id' => 'integer', 'quantity' => 'integer'];

$actual = [];
foreach (new ReflectionClass(NewOrderLine::class)->getConstructor()->getParameters() as $parameter) {
    $name = strtolower((string) preg_replace('/(?<!^)[A-Z]/', '_$0', $parameter->getName()));
    $actual[$name] = ['int' => 'integer', 'string' => 'string', 'bool' => 'boolean'][(string) $parameter->getType()];
}
echo $actual === $described ? "Code and description agree.\n" : "They have drifted apart!\n";
