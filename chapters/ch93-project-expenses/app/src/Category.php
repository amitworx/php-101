<?php

declare(strict_types=1);

namespace Expenses;

use InvalidArgumentException;

enum Category: string
{
    case Food = 'food';
    case Home = 'home';
    case Transport = 'transport';
    case Fun = 'fun';
    case Other = 'other';

    public static function parse(string $text): self
    {
        return self::tryFrom(strtolower(trim($text)))
            ?? throw new InvalidArgumentException("\"$text\" is not a category. Choose from: " . implode(', ', array_column(self::cases(), 'value')) . '.');
    }

    /** Guesses from the text that the bank sends. */
    public static function guess(string $text): self
    {
        return match (1) {
            preg_match('/market|bakery|restaurant|cafe/i', $text) => self::Food,
            preg_match('/rent|electric|water/i', $text) => self::Home,
            preg_match('/metro|taxi|fuel|rail/i', $text) => self::Transport,
            preg_match('/cinema|books|music/i', $text) => self::Fun,
            default => self::Other,
        };
    }
}
