<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Student;

class AttendanceAlert
{
    public static function threshold(): int
    {
        return (int) config('school.attendance_alert.threshold', 75);
    }

    public static function minDays(): int
    {
        return (int) config('school.attendance_alert.min_days', 5);
    }

    // Ek student ki attendance %, record kam ho to null
    public static function percentageFor(int $studentId): ?float
    {
        $total = Attendance::where('student_id', $studentId)->count();

        if ($total < self::minDays()) {
            return null;
        }

        $present = Attendance::where('student_id', $studentId)->where('status', 'present')->count();

        return round(($present / $total) * 100, 1);
    }

    public static function isLow(?float $percentage): bool
    {
        return $percentage !== null && $percentage < self::threshold();
    }

    // Limit se kam attendance wale students (optional: sirf kuch classes ke)
    public static function lowStudents(?array $classIds = null)
    {
        $students = Student::with(['user', 'classRoom'])
            ->when($classIds !== null, fn ($query) => $query->whereIn('class_id', $classIds))
            ->get();

        $stats = Attendance::selectRaw("student_id, COUNT(*) as total_days, SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days")
            ->whereIn('student_id', $students->pluck('id'))
            ->groupBy('student_id')
            ->get()
            ->keyBy('student_id');

        return $students
            ->map(function ($student) use ($stats) {
                $row = $stats->get($student->id);

                if (!$row || $row->total_days < self::minDays()) {
                    return null;
                }

                $percentage = round(($row->present_days / $row->total_days) * 100, 1);

                if ($percentage >= self::threshold()) {
                    return null;
                }

                $student->setAttribute('attendance_percentage', $percentage);
                $student->setAttribute('present_days', (int) $row->present_days);
                $student->setAttribute('total_days', (int) $row->total_days);

                return $student;
            })
            ->filter()
            ->sortBy('attendance_percentage')
            ->values();
    }
}