<?php

namespace App\Console\Commands;

use App\Services\ApplicantConverterService;
use App\Services\PointCalculatorService;
use Illuminate\Console\Command;

class CalculatePoints extends Command
{
    protected $signature = 'calculate_points {file}';

    protected $description = 'Calculate points from input JSON file';

    public function handle(PointCalculatorService $service, ApplicantConverterService $converter)
    {
        $file = $this->argument('file');

        if (! file_exists($file)) {
            $this->error("File not found: {$file}");

            return Command::FAILURE;
        }

        $json = file_get_contents($file);
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error('Invalid JSON');

            return Command::FAILURE;
        }

        try {
            $applicant = $converter->fromArray($data);
            $result = $service->calculate($applicant);
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            return Command::FAILURE;
        }

        $this->info(sprintf('%d (%d alappont + %d többletpont)', $result->totalPoint, $result->basePoint, $result->extraPoint));

        return Command::SUCCESS;
    }
}
