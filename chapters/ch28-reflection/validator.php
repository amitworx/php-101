<?php

declare(strict_types=1);

#[Attribute(Attribute::TARGET_PROPERTY)]
final readonly class Length
{
    public function __construct(public int $min = 0, public int $max = PHP_INT_MAX) {}

    public function check(mixed $value): ?string
    {
        $length = mb_strlen((string) $value);

        return match (true) {
            $length < $this->min => "needs at least $this->min characters",
            $length > $this->max => "can have at most $this->max characters",
            default => null,
        };
    }
}

final readonly class Review
{
    public function __construct(
        #[Length(min: 2, max: 20)]
        public string $name,
        #[Length(min: 10)]
        public string $text,
    ) {}
}

/** @return array<string, string> */
function validate(object $thing): array
{
    $problems = [];
    foreach (new ReflectionObject($thing)->getProperties() as $property) {
        foreach ($property->getAttributes(Length::class) as $attribute) {
            $problem = $attribute->newInstance()->check($property->getValue($thing));
            if ($problem !== null) {
                $problems[$property->getName()] = $problem;
            }
        }
    }

    return $problems;
}

print_r(validate(new Review('Jo', 'Nice!')));
echo count(validate(new Review('Asha', 'Very good soup, friendly people.'))), " problems\n";
