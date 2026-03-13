<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class FacultySubjectsSeeder extends Seeder
{
    public function run(): void
    {
        // mindenhol kötelező tárgyak:
        foreach (['magyar nyelv és irodalom', 'történelem', 'matematika'] as $subject) {
            Subject::create([
                'faculty_id' => null,
                'name' => $subject,
                'type' => 'required',
            ]);
        }

        // ELTE IK - Programtervező informatikus
        $elteIK = Faculty::create([
            'university' => 'ELTE',
            'faculty' => 'IK',
            'major' => 'Programtervező informatikus',
        ]);

        // Kötelező tárgyak
        Subject::create([
            'faculty_id' => $elteIK->id,
            'name' => 'matematika',
            'type' => 'required',
        ]);

        // Választható tárgyak
        foreach (['biológia', 'fizika', 'informatika', 'kémia'] as $subject) {
            Subject::create([
                'faculty_id' => $elteIK->id,
                'name' => $subject,
                'type' => 'optional',
            ]);
        }

        // PPKE BTK - Anglisztika
        $ppkeBTK = Faculty::create([
            'university' => 'PPKE',
            'faculty' => 'BTK',
            'major' => 'Anglisztika',
        ]);

        Subject::create([
            'faculty_id' => $ppkeBTK->id,
            'name' => 'angol',
            'type' => 'required',
            'level' => 'emelt',
        ]);

        foreach (['francia', 'német', 'olasz', 'orosz', 'spanyol', 'történelem'] as $subject) {
            Subject::create([
                'faculty_id' => $ppkeBTK->id,
                'name' => $subject,
                'type' => 'optional',
            ]);
        }
    }
}
