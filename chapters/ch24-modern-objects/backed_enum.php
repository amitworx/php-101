<?php

declare(strict_types=1);

enum Size: string
{
    case Small = 's';
    case Medium = 'm';
    case Large = 'l';

    public const self DEFAULT = self::Medium;

    public function label(): string
    {
        return match ($this) {
            self::Small => 'Small (up to 36)',
            self::Medium => 'Medium (38 to 40)',
            self::Large => 'Large (42 and up)',
        };
    }

    public static function fromChest(int $cm): self
    {
        return match (true) {
            $cm < 92 => self::Small,
            $cm < 104 => self::Medium,
            default => self::Large,
        };
    }
}

echo Size::from('l')->label(), "\n";
echo Size::tryFrom('xxl')?->label() ?? 'No such size', "\n";
echo Size::fromChest(100)->value, "\n";
echo json_encode(['size' => Size::DEFAULT]), "\n";
echo implode(', ', array_column(Size::cases(), 'value')), "\n";
