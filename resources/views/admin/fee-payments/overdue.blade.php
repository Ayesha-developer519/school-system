@extends('layouts.app')

@section('title', 'Overdue Fees')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Overdue Fees</h5>
            <p class="text-muted small mb-0">Fees not paid after the due date ({{ $dueDayLabel }} of every month)</p>
        </div>
        <a href="{{ route('fee-payments.index') }}" class="btn btn-outline-secondary btn-sm">Back to Fee Payments</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;background:#fdecec;color:#dc3545;font-size:22px;">
                        <i class="bi bi-exclamation-circle"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">{{ $payments->count() }}</h4>
                        <p class="text-muted small mb-0">Overdue {{ \Illuminate\Support\Str::plural('record', $payments->count()) }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;background:#fff4e5;color:#d97706;font-size:22px;">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">Rs. {{ number_format($totalRemaining, 0) }}</h4>
                        <p class="text-muted small mb-0">Total amount remaining</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($payments->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="bi bi-check-circle" style="font-size:38px;color:#1a9c6d;"></i>
                    <p class="mt-2 mb-0">No overdue fees. Everyone is up to date.</p>
                </div>
            @else
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#f8f9fa;">
                        <tr>
                            <th class="ps-4">Class</th>
                            <th>Roll No.</th>
                            <th>Student</th>
                            <th>Month</th>
                            <th>Paid</th>
                            <th>Remaining</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr>
                                <td class="ps-4">{{ $payment->student->classRoom->class_name }} - {{ $payment->student->classRoom->section }}</td>
                                <td>{{ $payment->student->roll_number }}</td>
                                <td>{{ $payment->student->user->name }}</td>
                                <td>{{ $payment->month }}</td>
                                <td>Rs. {{ number_format($payment->amount_paid, 0) }}</td>
                                <td><span class="text-danger fw-semibold">Rs. {{ number_format($payment->remaining, 0) }}</span></td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('fee-payments.by-class', ['classRoom' => $payment->student->class_id, 'month' => $payment->month]) }}"
                                       class="btn btn-sm" style="background:#1a9c6d;color:#fff;">Record Payment</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

@endsection