<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\FeePayment;
use App\Models\Result;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Announcement;


class HomeController extends Controller
{
    public function index()
    {
        // Logged-in user ko seedha uske dashboard pe bhej do
        if (auth()->check()) {
            return redirect('/' . auth()->user()->role . '/dashboard');
        }

        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();
        $totalClasses = ClassRoom::count();

        // Attendance rate: present records / total records
        $totalAttendance = Attendance::count();
        $presentAttendance = Attendance::where('status', 'present')->count();
        $attendanceRate = $totalAttendance > 0
            ? round(($presentAttendance / $totalAttendance) * 100)
            : 0;

        // Fee collection: jitna collect hua / jitna expected tha (class ki monthly fee ke hisab se)
        $feeRecords = FeePayment::with('student.classRoom.feeStructure')->get();
        $expectedFee = $feeRecords->sum(fn ($payment) => $payment->student->classRoom->feeStructure->amount ?? 0);
        $collectedFee = $feeRecords->sum('amount_paid');
        $feeRate = $expectedFee > 0
            ? min(round(($collectedFee / $expectedFee) * 100), 100)
            : 0;

        // Average result: total obtained marks / total marks
        $totalMarks = Result::sum('total_marks');
        $obtainedMarks = Result::sum('marks_obtained');
        $averageResult = $totalMarks > 0
            ? round(($obtainedMarks / $totalMarks) * 100)
            : 0;


        $announcements = Announcement::where('audience', 'public')->latest()->take(6)->get();

        return view('home', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'attendanceRate',
            'feeRate',
            'averageResult',
            'announcements'
        ));
    }
}

