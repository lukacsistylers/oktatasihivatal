<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ExamLevel;
use App\Enums\LanguageLevelPoints;
use App\Models\ApplicantDto;
use App\Models\ExamResultDto;
use App\Models\ExtraPointDto;
use App\Models\PointResultDto;
use App\Repositories\FacultySubjectsRepository;
use Exception;

class PointCalculatorService
{
    private FacultySubjectsRepository $repository;

    private const LANG_EXAM_ID = 'nyelvvizsga';

    private const EXTRA_POINTS_MAX = 100;

    private const EXTRA_POINTS_HIGH_LEVEL = 50;

    private const VALID_SCORE_MIN = 20;

    private array $globallyRequiredSubjects;

    public function __construct()
    {
        $this->repository = new FacultySubjectsRepository;
        $this->globallyRequiredSubjects = $this->repository->getGloballyRequiredSubjects()->pluck('level', 'name')->toArray();
    }

    /**
     * @throws Exception
     */
    public function calculate(ApplicantDto $applicant): PointResultDto
    {
        [$requiredSubjects, $optionalSubjects] = $this->repository->getSubjects(
            $applicant->university,
            $applicant->faculty,
            $applicant->major
        );

        $pointsBySubject = $this->getPointsBySubject($applicant->examResults);
        $basePoint = $this->getBasePoints($requiredSubjects, $pointsBySubject, $optionalSubjects);
        $extraPoint = $this->getExtraPoints($applicant->extraPoints, $pointsBySubject);

        $totalPoint = $basePoint + $extraPoint;

        return new PointResultDto($basePoint, $extraPoint, $totalPoint);
    }

    /**
     * @throws Exception
     */
    private function getPointsBySubject(array $graduationResults): array
    {
        $pointsBySubject = [];
        foreach ($graduationResults as $subject) {
            if (! $subject instanceof ExamResultDto) {
                continue;
            }

            if ($subject->score < self::VALID_SCORE_MIN) {
                throw new Exception("Érettségi eredmény túl alacsony: {$subject->name}");
            }

            $pointsBySubject[$subject->name] = $subject;
        }

        return $pointsBySubject;
    }

    /**
     * @throws Exception
     */
    private function getBasePoints(array $requiredSubjects, array $pointsBySubject, array $optionalSubjects): int
    {
        $mandatorySubjects = array_merge($requiredSubjects, $this->globallyRequiredSubjects);
        foreach ($mandatorySubjects as $mandatorySubject => $mandatoryLevel) {
            $subjectKey = strtolower($mandatorySubject);
            $subject = $pointsBySubject[$subjectKey] ?? null;
            if (! $this->isSubjectEligible($subject, $mandatoryLevel)) {
                throw new Exception("Hiányzó kötelező érettségi tárgy: {$mandatorySubject}");
            }
        }

        $optionalPoints = [];
        foreach ($optionalSubjects as $opt) {
            if (isset($pointsBySubject[strtolower($opt)])) {
                $optionalPoints[] = $pointsBySubject[strtolower($opt)]->score;
            }
        }

        if (empty($optionalPoints)) {
            throw new Exception('Hiányzó kötelezően választható tárgy');
        }

        $requiredPointsSum = 0;
        foreach ($requiredSubjects as $req => $level) {
            $requiredPointsSum += $pointsBySubject[strtolower($req)]->score;
        }

        $bestOptional = max($optionalPoints);

        return ($requiredPointsSum + $bestOptional) * 2;
    }

    private function getExtraPoints(array $extraPointData, array $pointsBySubject): int
    {
        $languagePoints = [];
        foreach ($extraPointData as $extra) {
            if (! $extra instanceof ExtraPointDto) {
                continue;
            }
            if ($extra->category === self::LANG_EXAM_ID) {
                $point = LanguageLevelPoints::tryFrom($extra->type)?->points() ?? 0;

                if (! isset($languagePoints[$extra->language]) || $languagePoints[$extra->language] < $point) {
                    $languagePoints[$extra->language] = $point;
                }
            }
        }

        $extraPoints = array_sum($languagePoints);

        foreach ($pointsBySubject as $subject) {
            if ($subject->level === ExamLevel::HIGH->value) {
                $extraPoints += self::EXTRA_POINTS_HIGH_LEVEL;
            }
        }

        return min($extraPoints, self::EXTRA_POINTS_MAX);
    }

    private function isSubjectEligible(?object $subject, ?string $mandatoryLevel): bool
    {
        if (! $subject) {
            return false;
        }
        if (! $mandatoryLevel) {
            return true;
        }

        return ! ($subject->level === ExamLevel::MEDIUM->value && $mandatoryLevel === ExamLevel::HIGH->value);
    }
}
