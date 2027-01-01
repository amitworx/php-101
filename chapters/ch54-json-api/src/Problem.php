<?php

declare(strict_types=1);

require_once __DIR__ . '/NewOrder.php';

final readonly class Problem implements JsonSerializable
{
    /** @param array<string, mixed> $extra */
    public function __construct(
        public int $status,
        public string $type,
        public string $title,
        public ?string $detail = null,
        public array $extra = [],
    ) {}

    public static function from(Throwable $error, string $requestId): self
    {
        return match (true) {
            $error instanceof JsonException => new self(400, 'invalid-json', 'The body is not valid JSON.'),
            $error instanceof InvalidInput => new self(422, 'validation', 'Some values are not valid.', extra: [
                'errors' => array_map(
                    fn (string $where, string $what): array => ['pointer' => "#/$where", 'detail' => $what],
                    array_keys($error->errors),
                    $error->errors,
                ),
            ]),
            default => new self(500, 'internal', 'Something went wrong on our side.', "Please mention $requestId.", ['request_id' => $requestId]),
        };
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return array_filter([
            'type' => "https://api.example.com/problems/$this->type",
            'title' => $this->title,
            'status' => $this->status,
            'detail' => $this->detail,
        ], fn (mixed $value): bool => $value !== null) + $this->extra;
    }
}
