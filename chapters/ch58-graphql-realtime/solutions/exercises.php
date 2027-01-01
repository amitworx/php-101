<?php

declare(strict_types=1);

require __DIR__ . '/../../../vendor/autoload.php';

use GraphQL\GraphQL;
use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Definition\Type;
use GraphQL\Type\Schema;

// 1. a) REST  b) GraphQL may be worth it  c) REST

// 2. A field that's worked out.
$order = new ObjectType(['name' => 'Order', 'fields' => [
    'total' => Type::nonNull(Type::int()),
    'big' => ['type' => Type::nonNull(Type::boolean()), 'resolve' => fn (array $order): bool => $order['total'] > 1000],
]]);
$schema = new Schema(['query' => new ObjectType(['name' => 'Query', 'fields' => [
    'orders' => ['type' => Type::listOf($order), 'resolve' => fn (): array => [['total' => 799], ['total' => 4500]]],
]])]);
$result = GraphQL::executeQuery($schema, '{ orders { big } }')->toArray();
assert($result === ['data' => ['orders' => [['big' => false], ['big' => true]]]]);

// 3. JSON writes a line break as \n with two characters, so the data stays on one line.
function sseMessage(string $event, mixed $data, ?string $id = null): string
{
    foreach ([$event, $id ?? ''] as $value) {
        if (preg_match('/[\r\n]/', $value) === 1) {
            throw new InvalidArgumentException('No line breaks here, please.');
        }
    }

    return ($id === null ? '' : "id: $id\n") . "event: $event\ndata: " . json_encode($data, JSON_THROW_ON_ERROR) . "\n\n";
}
assert(sseMessage('chat', "two\nlines", '7') === "id: 7\nevent: chat\ndata: \"two\\nlines\"\n\n");

// 4. str_contains would accept https://shop.example.evil.test.
/** @param list<string> $allowed */
function originAllowed(string $origin, array $allowed): bool
{
    return in_array($origin, $allowed, true);
}
assert(originAllowed('https://shop.example', ['https://shop.example']));
assert(!originAllowed('https://shop.example.evil.test', ['https://shop.example']) && !originAllowed('', ['https://shop.example']));

echo "All checks passed.\n";
