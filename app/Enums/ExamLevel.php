<?php

declare(strict_types=1);

namespace App\Enums;

enum ExamLevel: string
{
    case MEDIUM = 'közép';
    case HIGH = 'emelt';
}
