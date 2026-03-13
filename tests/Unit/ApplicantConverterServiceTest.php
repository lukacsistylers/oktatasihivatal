<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\ApplicantDto;
use App\Models\ExamResultDto;
use App\Models\ExtraPointDto;
use App\Services\ApplicantConverterService;
use Tests\TestCase;

class ApplicantConverterServiceTest extends TestCase
{
    public function test_it_converts_array_to_applicant_dto(): void
    {
        $input = [
            'erettsegi-eredmenyek' => [
                [
                    'nev' => 'matematika',
                    'tipus' => 'emelt',
                    'eredmeny' => '85%',
                ],
                [
                    'nev' => 'magyar',
                    'eredmeny' => '70%',
                ],
            ],
            'tobbletpontok' => [
                [
                    'kategoria' => 'nyelvvizsga',
                    'tipus' => 'C1',
                    'nyelv' => 'angol',
                ],
            ],
            'valasztott-szak' => [
                'egyetem' => 'ELTE',
                'kar' => 'IK',
                'szak' => 'programtervező informatikus',
            ],
        ];

        $service = new ApplicantConverterService;

        $dto = $service->fromArray($input);

        $this->assertInstanceOf(ApplicantDto::class, $dto);

        $this->assertEquals($input['valasztott-szak']['egyetem'], $dto->university);
        $this->assertEquals($input['valasztott-szak']['kar'], $dto->faculty);
        $this->assertEquals($input['valasztott-szak']['szak'], $dto->major);

        $this->assertCount(2, $dto->examResults);
        $this->assertInstanceOf(ExamResultDto::class, $dto->examResults[0]);

        $inputExam = $input['erettsegi-eredmenyek'][0];
        $this->assertEquals($inputExam['nev'], $dto->examResults[0]->name);
        $this->assertEquals($inputExam['tipus'], $dto->examResults[0]->level);
        $this->assertEquals(intval(str_replace('%', '', $inputExam['eredmeny'])), $dto->examResults[0]->score);

        $inputExam = $input['erettsegi-eredmenyek'][1];
        $this->assertEquals($inputExam['nev'], $dto->examResults[1]->name);
        $this->assertEquals('közép', $dto->examResults[1]->level);
        $this->assertEquals(intval(str_replace('%', '', $inputExam['eredmeny'])), $dto->examResults[1]->score);

        $this->assertCount(1, $dto->extraPoints);
        $this->assertInstanceOf(ExtraPointDto::class, $dto->extraPoints[0]);

        $this->assertEquals('nyelvvizsga', $dto->extraPoints[0]->category);
        $this->assertEquals('C1', $dto->extraPoints[0]->type);
        $this->assertEquals('angol', $dto->extraPoints[0]->language);
    }

    public function test_it_handles_missing_fields(): void
    {
        $service = new ApplicantConverterService;

        $dto = $service->fromArray([]);

        $this->assertInstanceOf(ApplicantDto::class, $dto);
        $this->assertEmpty($dto->examResults);
        $this->assertEmpty($dto->extraPoints);
    }
}
