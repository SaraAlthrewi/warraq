<?php

namespace App\Enums;

/**
 * The five chapters of the book. Every quote belongs to exactly one mood.
 */
enum Mood: string
{
    case Motivation = 'motivation';
    case Calm = 'calm';
    case Sadness = 'sadness';
    case Love = 'love';
    case Wisdom = 'wisdom';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function icon(): string
    {
        return match ($this) {
            self::Motivation => '⚡',
            self::Calm => '🍃',
            self::Sadness => '🌧',
            self::Love => '❤',
            self::Wisdom => '🦉',
        };
    }

    /**
     * Ribbon color of the chapter, as a CSS color.
     */
    public function color(): string
    {
        return match ($this) {
            self::Motivation => '#f2a54a',
            self::Calm => '#4fc9b0',
            self::Sadness => '#6b7a99',
            self::Love => '#c0506a',
            self::Wisdom => '#432a80',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
