<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Faculty;
use App\Models\Subject;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class FacultySubjectsRepository
{
    public static function getSubjects(string $university, string $faculty, string $major): array
    {
        $facultyModel = Faculty::where('university', $university)
            ->where('faculty', $faculty)
            ->where('major', $major)
            ->first();

        if (! $facultyModel) {
            throw new ModelNotFoundException("Faculty not found: {$university}|{$faculty}|{$major}");
        }

        $subjects = $facultyModel->subjects()->get();

        $required = $subjects->where('type', 'required')->pluck('level', 'name')->unique()->toArray();
        $optional = $subjects->where('type', 'optional')->pluck('name')->toArray();

        return [$required, $optional];
    }

    public static function getGloballyRequiredSubjects()
    {
        return Subject::query()
            ->where('type', 'required')
            ->whereNull('faculty_id')
            ->get();
    }
}
