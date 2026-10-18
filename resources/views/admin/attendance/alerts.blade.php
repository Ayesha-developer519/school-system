@extends('layouts.app')

@section('title', 'Attendance Alerts')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Attendance Alerts</h5>
            <p class="text-muted small mb-0">
                Students below {{ $threshold }}% attendance (minimum {{ $minDays }} days of record)
            </p>
        </div>
        <a href="{{ route('admin.attendance.index') }}" class="btn btn-outline-secondary btn-sm">Back to Attendance</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:48px;height:48px;background:#fff4e5;color:#d97706;font-size:22px;">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0">{{ $students->count() }}</h4>
                <p class="text-muted small mb-0">{{ \Illuminate\Support\Str::plural('student', $students->count()) }} need attention</p>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($students->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="bi bi-check-circle" style="font-size:38px;color:#1a9c6d;"></i>
                    <p class="mt-2 mb-0">All students are above {{ $threshold }}% attendance.</p>
                </div>
            @else
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#f8f9fa;">
                        <tr>
                            <th class="ps-4">Class</th>
                            <th>Roll No.</th>
                            <th>Name</th>
                            <th>Present / Total</th>
                            <th class="pe-4" style="min-width:180px;">Attendance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            @php
                                $pct = $student->attendance_percentage;
                                $color = $pct < 50 ? 'danger' : 'warning';
                            @endphp
                            <tr>
                                <td class="ps-4">{{ $student->classRoom->class_name }} - {{ $student->classRoom->section }}</td>
                                <td>{{ $student->roll_number }}</td>
                                <td>{{ $student->user->name }}</td>
                                <td>{{ $student->present_days }} / {{ $student->total_days }}</td>
                                <td class="pe-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress grow" style="height:8px;">
                                            <div class="progress-bar bg-{{ $color }}" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <span class="fw-semibold small text-{{ $color }}">{{ $pct }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

@endsection