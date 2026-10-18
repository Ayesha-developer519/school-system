@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')

    <h4 class="mb-1">Welcome, {{ auth()->user()->name }}</h4>
    <p class="text-muted mb-4">Here's a summary of your attendance, results, and fee status.</p>

    @if ($attendanceLow)
        <div class="d-flex align-items-center flex-wrap gap-3 mb-4 p-3"
             style="background:#fff4e5;border:1px solid #ffd9a0;border-radius:14px;">
            <i class="bi bi-exclamation-triangle" style="color:#d97706;font-size:24px;"></i>
            <div>
                <strong>Your attendance is {{ $attendancePercentage }}%</strong>
                <div class="small text-muted">This is below the required {{ $attendanceThreshold }}%. Please attend school regularly.</div>
            </div>
            <a href="{{ route('student.attendance') }}" class="btn btn-sm btn-outline-secondary ms-auto text-nowrap">View record</a>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Attendance</p>
                            <h4 class="fw-bold mb-0 {{ $attendanceLow ? 'text-danger' : '' }}">{{ $attendancePercentage }}%</h4>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px;background:#eafaf3;">
                            <i class="bi bi-calendar-check text-success"></i>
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
                            <p class="text-muted small mb-1">Latest Result</p>
                            <h4 class="fw-bold mb-0">{{ $latestResult !== null ? $latestResult . '%' : '—' }}</h4>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px;background:#eafaf3;">
                            <i class="bi bi-journal-text text-success"></i>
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
                            <p class="text-muted small mb-1">Fee Status</p>
                            <h4 class="fw-bold mb-0">
                                <span class="badge {{ $feeStatus == 'paid' ? 'bg-success' : ($feeStatus == 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                    {{ ucfirst($feeStatus) }}
                                </span>
                            </h4>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px;background:#eafaf3;">
                            <i class="bi bi-cash-coin text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.announcements')

@endsection