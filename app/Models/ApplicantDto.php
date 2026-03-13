<?php

declare(strict_types=1);

namespace App\Models;

class ApplicantDto
{

    /** @var ExamResultDto[] */
    public array $examResults;

    /** @var ExtraPointDto[] */
    public array $extraPoints;

    public function __construct(
        public string $university,
        public string $faculty,
        public string $major,
        array $examResults = [],
        array $extraPoints = []
    ) {
        $this->examResults = $examResults;
        $this->extraPoints = $extraPoints;
    }
}
