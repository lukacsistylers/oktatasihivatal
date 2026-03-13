<?php

declare(strict_types=1);

namespace App\Models;

class ExamResultDto
{
    public string $name;

    public string $level; // 'közép' vagy 'emelt'

    public int $score;    // 0-100

    public function __construct(string $name, string $level, int $score)
    {
        $this->name = strtolower($name);
        $this->level = strtolower($level);
        $this->score = $score;
    }
}
