<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Support\Collection;

class ClassRanking
{
    // Ek exam ki poori ranking: [student_id => ['obtained', 'total', 'percentage', 'rank', ...]]
    public static function forExam(Exam $exam): Collection
    {
        $subjectCount = Subject::where('class_id', $exam->class_id)->count();

        if ($subjectCount === 0) {
            return collect();
        }

        $rows = Result::where('exam_id', $exam->id)
            ->selectRaw('student_id, COUNT(*) as subjects_done, SUM(marks_obtained) as obtained, SUM(total_marks) as total')
            ->groupBy('student_id')
            ->get()
            ->filter(fn ($row) => $row->subjects_done >= $subjectCount && $row->total > 0)
            ->map(fn ($row) => [
                'student_id' => $row->student_id,
                'obtained' => (int) $row->obtained,
                'total' => (int) $row->total,
                'ratio' => $row->obtained / $row->total,
                'percentage' => round(($row->obtained / $row->total) * 100, 1),
            ])
            ->sortByDesc('ratio')
            ->values();

        $rank = 0;
        $previousRatio = null;

        return $rows->map(function ($row, $index) use (&$rank, &$previousRatio) {
            // Barabar marks ho to wahi purani position, warna apni jagah
            if ($previousRatio === null || $row['ratio'] < $previousRatio) {
                $rank = $index + 1;
            }

            $previousRatio = $row['ratio'];
            $row['rank'] = $rank;

            return $row;
        })->keyBy('student_id');
    }

    // Ek student ki position (Student aur Parent pages ke liye)
    public static function positionFor(Exam $exam, int $studentId): ?array
    {
        $ranking = self::forExam($exam);
        $row = $ranking->get($studentId);

        if (!$row) {
            return null;
        }

        $classSize = Student::where('class_id', $exam->class_id)->count();

        return [
            'rank' => $row['rank'],
            'label' => self::ordinal($row['rank']),
            'out_of' => $ranking->count(),
            'complete' => $ranking->count() === $classSize,
        ];
    }

    // 1 -> 1st, 2 -> 2nd, 3 -> 3rd, 11 -> 11th
    public static function ordinal(int $number): string
    {
        if (in_array($number % 100, [11, 12, 13])) {
            return $number . 'th';
        }

        return $number . match ($number % 10) {
            1 => 'st',
            2 => 'nd',
            3 => 'rd',
            default => 'th',
        };
    }
}