<?php

declare(strict_types=1);

namespace App\Enums;

enum LanguageLevelPoints: string
{
    case B2 = 'B2';
    case C1 = 'C1';

    public function points(): int
    {
        return match ($this) {
            self::B2 => 28,
            self::C1 => 40,
        };
    }
}
