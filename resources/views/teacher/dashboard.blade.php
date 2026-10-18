@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')

    <h4 class="mb-1">Welcome, {{ auth()->user()->name }}</h4>
    <p class="text-muted mb-4">Here's a summary of your classes and students.</p>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">My Classes</p>
                            <h4 class="fw-bold mb-0">{{ $totalClasses }}</h4>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px;background:#eafaf3;">
                            <i class="bi bi-collection text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">My Students</p>
                            <h4 class="fw-bold mb-0">{{ $totalStudents }}</h4>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px;background:#eafaf3;">
                            <i class="bi bi-people text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Today's Attendance</p>
                            <h4 class="fw-bold mb-0">
                                @if ($todayMarked)
                                    <span class="badge bg-success">Marked</span>
                                @else
                                    <span class="badge bg-warning text-dark">Not marked</span>
                                @endif
                            </h4>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px;background:#eafaf3;">
                            <i class="bi bi-calendar-check text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h6 class="fw-bold mb-3">Quick Actions</h6>
            <div class="d-flex gap-2">
                <a href="{{ route('attendance.select') }}" class="btn btn-sm" style="background:#1a9c6d;color:#fff;">Mark Attendance</a>
                <a href="{{ route('results.select') }}" class="btn btn-sm btn-outline-secondary">Enter Marks</a>
            </div>
        </div>
    </div>

    @if ($lowStudents->isNotEmpty())
        <div class="mt-4">
            <div class="card border-0 shadow-sm" style="border-radius:16px;">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center shrink-0"
                             style="width:44px;height:44px;background:#fff4e5;color:#d97706;font-size:20px;">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Attendance Alerts</h6>
                            <small class="text-muted">
                                {{ $lowStudents->count() }} {{ \Illuminate\Support\Str::plural('student', $lowStudents->count()) }}
                                below {{ $attendanceThreshold }}% in your classes
                            </small>
                        </div>
                    </div>

                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr class="text-muted small">
                                <th>Class</th>
                                <th>Roll</th>
                                <th>Name</th>
                                <th style="min-width:150px;">Attendance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lowStudents->take(6) as $student)
                                @php
                                    $pct = $student->attendance_percentage;
                                    $color = $pct < 50 ? 'danger' : 'warning';
                                @endphp
                                <tr>
                                    <td>{{ $student->classRoom->class_name }}-{{ $student->classRoom->section }}</td>
                                    <td>{{ $student->roll_number }}</td>
                                    <td>{{ $student->user->name }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress grow" style="height:7px;">
                                                <div class="progress-bar bg-{{ $color }}" style="width: {{ $pct }}%"></div>
                                            </div>
                                            <span class="small fw-semibold text-{{ $color }}">{{ $pct }}%</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($lowStudents->count() > 6)
                        <p class="text-muted small mb-0 mt-2">and {{ $lowStudents->count() - 6 }} more students.</p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="mt-4">
        @include('partials.announcements')
    </div>

@endsection