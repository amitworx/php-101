<?php

declare(strict_types=1);

// 1. The number is the value, so from() works with date('N').
enum Weekday: int
{
    case Monday = 1;
    case Tuesday = 2;
    case Wednesday = 3;
    case Thursday = 4;
    case Friday = 5;
    case Saturday = 6;
    case Sunday = 7;

    public function isWeekend(): bool
    {
        return $this === self::Saturday || $this === self::Sunday;
    }
}
$day = new DateTimeImmutable('2027-01-16');
assert(Weekday::from((int) $day->format('N'))->isWeekend());
assert(!Weekday::Monday->isWeekend());

// 2. Each method returns a changed copy.
final readonly class Settings
{
    public function __construct(
        public string $theme = 'light',
        public int $fontSize = 16,
    ) {}

    public function withTheme(string $theme): self
    {
        return new self($theme, $this->fontSize);
    }

    public function withFontSize(int $fontSize): self
    {
        return new self($this->theme, $fontSize);
    }
}
$settings = new Settings();
$mine = $settings->withTheme('dark')->withFontSize(20);
assert($mine->theme === 'dark' && $mine->fontSize === 20 && $settings->theme === 'light');

// 3. The rules live in the enum.
enum Role
{
    case Guest;
    case Editor;
    case Admin;

    public function can(string $action): bool
    {
        return match ($this) {
            self::Guest => $action === 'read',
            self::Editor => in_array($action, ['read', 'write'], true),
            self::Admin => true,
        };
    }
}
assert(Role::Guest->can('read') && !Role::Guest->can('write'));
assert(Role::Editor->can('write') && !Role::Editor->can('delete'));
assert(Role::Admin->can('delete'));

// 4. A function-like object without a class name.
$addOne = new class {
    public function __invoke(int $n): int
    {
        return $n + 1;
    }
};
assert(array_map($addOne, [1, 2]) === [2, 3]);

echo "All checks passed.\n";
