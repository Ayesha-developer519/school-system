<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;
use App\Models\ClassRoom;
use App\Models\FeePayment;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Result;
use App\Models\Announcement;
use App\Services\AttendanceAlert;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalStudents = Student::count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalClasses = ClassRoom::count();
        $feeCollected = FeePayment::where('status', 'paid')->sum('amount_paid');

        $lowAttendanceCount = AttendanceAlert::lowStudents()->count();
        $attendanceThreshold = AttendanceAlert::threshold();
        $overdueCount = FeePayment::where('status', 'overdue')->count();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'feeCollected',
            'lowAttendanceCount',
            'attendanceThreshold',
            'overdueCount'
        ));
    }

    public function teacher()
    {
        $teacher = auth()->user()->teacher;
        $totalClasses = $teacher->classes->count();
        $totalStudents = $teacher->classes->sum(fn($class) => $class->students->count());

        $todayMarked = Attendance::where('marked_by', $teacher->id)
            ->where('date', now()->toDateString())
            ->exists();

        $announcements = Announcement::visibleTo('teachers')->latest()->take(5)->get();

        $classIds = $teacher->classes->pluck('id')->all();
        $lowStudents = AttendanceAlert::lowStudents($classIds);
        $attendanceThreshold = AttendanceAlert::threshold();

        return view('teacher.dashboard', compact(
            'totalClasses',
            'totalStudents',
            'todayMarked',
            'announcements',
            'lowStudents',
            'attendanceThreshold'
        ));
    }

    public function student()
    {
        $student = auth()->user()->student;

        $totalDays = Attendance::where('student_id', $student->id)->count();
        $presentDays = Attendance::where('student_id', $student->id)->where('status', 'present')->count();
        $attendancePercentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 1) : 0;

        $latestExam = Exam::where('class_id', $student->class_id)->latest('exam_date')->first();
        $latestResult = null;
        if ($latestExam) {
            $results = Result::where('exam_id', $latestExam->id)->where('student_id', $student->id)->get();
            $totalObtained = $results->sum('marks_obtained');
            $totalMax = $results->sum('total_marks');
            $latestResult = $totalMax > 0 ? round(($totalObtained / $totalMax) * 100, 1) : null;
        }

        $latestFeePayment = FeePayment::where('student_id', $student->id)->latest('payment_date')->first();
        $feeStatus = $latestFeePayment->status ?? 'pending';

        $announcements = Announcement::visibleTo('students')->latest()->take(5)->get();

        $attendanceLow = AttendanceAlert::isLow(AttendanceAlert::percentageFor($student->id));
        $attendanceThreshold = AttendanceAlert::threshold();

        return view('student.dashboard', compact(
            'attendancePercentage',
            'latestResult',
            'feeStatus',
            'announcements',
            'attendanceLow',
            'attendanceThreshold'
        ));
    }

    public function parent()
    {
        $children = auth()->user()->children()->with(['user', 'classRoom'])->get();

        $summaries = $children->map(function ($child) {
            $totalDays = Attendance::where('student_id', $child->id)->count();
            $presentDays = Attendance::where('student_id', $child->id)->where('status', 'present')->count();
            $attendancePercentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 1) : 0;

            $latestFee = FeePayment::where('student_id', $child->id)->latest('payment_date')->first();

            return [
                'child' => $child,
                'attendancePercentage' => $attendancePercentage,
                'attendanceLow' => AttendanceAlert::isLow(AttendanceAlert::percentageFor($child->id)),
                'feeStatus' => $latestFee->status ?? 'pending',
            ];
        });

        $announcements = Announcement::visibleTo('parents')->latest()->take(5)->get();
        $attendanceThreshold = AttendanceAlert::threshold();

        return view('parent.dashboard', compact('summaries', 'announcements', 'attendanceThreshold'));
    }
}