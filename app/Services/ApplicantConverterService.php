<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ApplicantDto;
use App\Models\ExamResultDto;
use App\Models\ExtraPointDto;

class ApplicantConverterService
{
    /**
     * Átalakítja a tömbös inputot ApplicantDto-vá
     */
    public function fromArray(array $input): ApplicantDto
    {
        $examResults = collect($input['erettsegi-eredmenyek'] ?? [])
            ->map(function ($exam) {
                $score = (int) rtrim($exam['eredmeny'] ?? '0', '%');

                return new ExamResultDto(
                    $exam['nev'] ?? '',
                    $exam['tipus'] ?? 'közép',
                    $score
                );
            })
            ->all();

        $extraPoints = collect($input['tobbletpontok'] ?? [])
            ->map(fn ($extra) => new ExtraPointDto(
                $extra['kategoria'] ?? '',
                $extra['tipus'] ?? '',
                $extra['nyelv'] ?? ''
            ))
            ->all();

        $valasztott = $input['valasztott-szak'] ?? [];

        return new ApplicantDto(
            $valasztott['egyetem'] ?? '',
            $valasztott['kar'] ?? '',
            $valasztott['szak'] ?? '',
            $examResults,
            $extraPoints
        );
    }
}
