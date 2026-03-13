<?php

declare(strict_types=1);

namespace App\Models;

class PointResultDto
{
    public function __construct(
        public readonly int $basePoint,
        public readonly int $extraPoint,
        public readonly int $totalPoint,
    ) {}
}
