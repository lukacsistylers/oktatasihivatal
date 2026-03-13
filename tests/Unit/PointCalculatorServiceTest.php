<?php

namespace Tests\Unit;

use App\Services\ApplicantConverterService;
use App\Services\PointCalculatorService;
use Database\Seeders\FacultySubjectsSeeder;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PointCalculatorServiceTest extends TestCase
{
    use RefreshDatabase;

    private PointCalculatorService $service;

    private ApplicantConverterService $converter;

    protected function setUp(): void
    {
        parent::setUp();

        // seed a tesztadatokkal
        $this->seed(FacultySubjectsSeeder::class);

        $this->service = new PointCalculatorService;
        $this->converter = new ApplicantConverterService;
    }

    #[DataProvider('pointsDataProvider')]
    public function test_calculate_points(array $input, int|string $expected)
    {
        // Tömb -> DTO
        $applicantDto = $this->converter->fromArray($input);

        if (is_string($expected)) {
            $this->expectException(Exception::class);
            $this->expectExceptionMessageMatches('/'.$expected.'/');
            $this->service->calculate($applicantDto);
        } else {
            $result = $this->service->calculate($applicantDto);
            $this->assertEquals($expected, $result->totalPoint);
        }
    }

    public static function pointsDataProvider(): array
    {
        return [
            'basic points 470' => [
                [
                    'valasztott-szak' => [
                        'egyetem' => 'ELTE',
                        'kar' => 'IK',
                        'szak' => 'Programtervező informatikus',
                    ],
                    'erettsegi-eredmenyek' => [
                        ['nev' => 'magyar nyelv és irodalom', 'tipus' => 'közép', 'eredmeny' => '70%'],
                        ['nev' => 'történelem', 'tipus' => 'közép', 'eredmeny' => '80%'],
                        ['nev' => 'matematika', 'tipus' => 'emelt', 'eredmeny' => '90%'],
                        ['nev' => 'angol nyelv', 'tipus' => 'közép', 'eredmeny' => '94%'],
                        ['nev' => 'informatika', 'tipus' => 'közép', 'eredmeny' => '95%'],
                    ],
                    'tobbletpontok' => [
                        ['kategoria' => 'Nyelvvizsga', 'tipus' => 'B2', 'nyelv' => 'angol'],
                        ['kategoria' => 'Nyelvvizsga', 'tipus' => 'C1', 'nyelv' => 'német'],
                    ],
                ],
                470,
            ],
            'extra subject 476' => [
                [
                    'valasztott-szak' => [
                        'egyetem' => 'ELTE',
                        'kar' => 'IK',
                        'szak' => 'Programtervező informatikus',
                    ],
                    'erettsegi-eredmenyek' => [
                        ['nev' => 'magyar nyelv és irodalom', 'tipus' => 'közép', 'eredmeny' => '70%'],
                        ['nev' => 'történelem', 'tipus' => 'közép', 'eredmeny' => '80%'],
                        ['nev' => 'matematika', 'tipus' => 'emelt', 'eredmeny' => '90%'],
                        ['nev' => 'angol nyelv', 'tipus' => 'közép', 'eredmeny' => '94%'],
                        ['nev' => 'informatika', 'tipus' => 'közép', 'eredmeny' => '95%'],
                        ['nev' => 'fizika', 'tipus' => 'közép', 'eredmeny' => '98%'],
                    ],
                    'tobbletpontok' => [
                        ['kategoria' => 'Nyelvvizsga', 'tipus' => 'B2', 'nyelv' => 'angol'],
                        ['kategoria' => 'Nyelvvizsga', 'tipus' => 'C1', 'nyelv' => 'német'],
                    ],
                ],
                476,
            ],
            'missing required subjects' => [
                [
                    'valasztott-szak' => [
                        'egyetem' => 'ELTE',
                        'kar' => 'IK',
                        'szak' => 'Programtervező informatikus',
                    ],
                    'erettsegi-eredmenyek' => [
                        ['nev' => 'matematika', 'tipus' => 'emelt', 'eredmeny' => '90%'],
                        ['nev' => 'angol nyelv', 'tipus' => 'közép', 'eredmeny' => '94%'],
                        ['nev' => 'informatika', 'tipus' => 'közép', 'eredmeny' => '95%'],
                    ],
                    'tobbletpontok' => [
                        ['kategoria' => 'Nyelvvizsga', 'tipus' => 'B2', 'nyelv' => 'angol'],
                        ['kategoria' => 'Nyelvvizsga', 'tipus' => 'C1', 'nyelv' => 'német'],
                    ],
                ],
                // string jelzi, hogy exceptiont várunk
                'Hiányzó kötelező érettségi tárgy: magyar nyelv és irodalom',

            ],
            'magyar eredmeny below 20%' => [
                [
                    'valasztott-szak' => [
                        'egyetem' => 'ELTE',
                        'kar' => 'IK',
                        'szak' => 'Programtervező informatikus',
                    ],
                    'erettsegi-eredmenyek' => [
                        ['nev' => 'magyar nyelv és irodalom', 'tipus' => 'közép', 'eredmeny' => '15%'],
                        ['nev' => 'történelem', 'tipus' => 'közép', 'eredmeny' => '80%'],
                        ['nev' => 'matematika', 'tipus' => 'emelt', 'eredmeny' => '90%'],
                        ['nev' => 'angol nyelv', 'tipus' => 'közép', 'eredmeny' => '94%'],
                        ['nev' => 'informatika', 'tipus' => 'közép', 'eredmeny' => '95%'],
                    ],
                    'tobbletpontok' => [
                        ['kategoria' => 'Nyelvvizsga', 'tipus' => 'B2', 'nyelv' => 'angol'],
                        ['kategoria' => 'Nyelvvizsga', 'tipus' => 'C1', 'nyelv' => 'német'],
                    ],
                ],
                'Érettségi eredmény túl alacsony: magyar nyelv és irodalom',
            ],
            'not_enough_level' => [
                [
                    'valasztott-szak' => [
                        'egyetem' => 'PPKE',
                        'kar' => 'BTK',
                        'szak' => 'Anglisztika',
                    ],
                    'erettsegi-eredmenyek' => [
                        ['nev' => 'magyar nyelv és irodalom', 'tipus' => 'közép', 'eredmeny' => '70%'],
                        ['nev' => 'történelem', 'tipus' => 'közép', 'eredmeny' => '80%'],
                        ['nev' => 'matematika', 'tipus' => 'emelt', 'eredmeny' => '90%'],
                        ['nev' => 'angol', 'tipus' => 'közép', 'eredmeny' => '94%'],
                    ],
                    'tobbletpontok' => [
                        ['kategoria' => 'Nyelvvizsga', 'tipus' => 'B2', 'nyelv' => 'angol'],
                        ['kategoria' => 'Nyelvvizsga', 'tipus' => 'C1', 'nyelv' => 'német'],
                    ],
                ],
                'Hiányzó kötelező érettségi tárgy: angol',
            ],
        ];
    }
}
