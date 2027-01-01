<?php

declare(strict_types=1);

// 1. array_values makes sure that it stays a list.
final readonly class ProductView implements JsonSerializable
{
    /** @param array<int, string> $tags */
    public function __construct(private int $id, private int $price, private array $tags) {}

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'price' => ['amount' => $this->price, 'currency' => 'INR'],
            'tags' => array_values($this->tags),
        ];
    }
}
$json = json_encode(new ProductView(1, 79900, array_filter(['', 'new', 'red'])));
assert($json === '{"id":1,"price":{"amount":79900,"currency":"INR"},"tags":["new","red"]}');

// 2. array_key_exists sees the difference, and isset doesn't.
final readonly class ChangeProduct
{
    public function __construct(public bool $changesNote, public ?string $note) {}

    /** @param array<string, mixed> $data */
    public static function from(array $data): self
    {
        return new self(array_key_exists('note', $data), $data['note'] ?? null);
    }
}
assert(ChangeProduct::from([])->changesNote === false);
$delete = ChangeProduct::from(['note' => null]);
assert($delete->changesNote && $delete->note === null);

// 3. class NotFound extends DomainException {}, and one more line in the match:
//    $error instanceof NotFound => new self(404, 'not-found', 'There is no such thing.', $error->getMessage()),

// 4. A question mark allows null, and a missing field counts as null.
/**
 * @param array<string, mixed> $data
 * @param array<string, string> $types
 * @return array<string, string>
 */
function typeErrors(array $data, array $types): array
{
    $errors = [];
    foreach ($types as $field => $type) {
        $actual = get_debug_type($data[$field] ?? null);
        $allowed = str_starts_with($type, '?') ? [substr($type, 1), 'null'] : [$type];
        if (!in_array($actual, $allowed, true)) {
            $errors[$field] = "must be $type, not $actual";
        }
    }

    return $errors;
}
$rules = ['name' => 'string', 'age' => 'int', 'city' => '?string'];
assert(typeErrors(['name' => 'Asha', 'age' => 31], $rules) === []);
assert(typeErrors(['name' => 5, 'city' => 'Pune'], $rules) === ['name' => 'must be string, not int', 'age' => 'must be int, not null']);

echo "All checks passed.\n";
