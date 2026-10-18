@extends('layouts.app')

@section('title', 'New Announcement')

@section('content')

    @php
        $audienceLabels = [
            'public' => 'Public (Everyone)',
            'students' => 'Students',
            'teachers' => 'Teachers',
            'parents' => 'Parents',
        ];
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">New Announcement</h5>
            <p class="text-muted small mb-0">Choose who should be able to see this notice</p>
        </div>
        <a href="{{ route('announcements.index') }}" class="btn btn-outline-secondary btn-sm">Back to List</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('announcements.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label small">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="e.g. Winter vacations notice" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label small">Audience</label>
                        <div class="dropdown">
                            <button class="form-select text-start dropdown-toggle-custom" type="button" id="audienceDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                <span id="audienceSelectedText">{{ $audienceLabels[old('audience')] ?? '-- Select Audience --' }}</span>
                            </button>
                            <ul class="dropdown-menu w-100 custom-role-menu" aria-labelledby="audienceDropdownBtn">
                                @foreach ($audienceLabels as $value => $label)
                                    <li><a class="dropdown-item role-item {{ old('audience') == $value ? 'active' : '' }}" href="#" data-value="{{ $value }}">{{ $label }}</a></li>
                                @endforeach
                            </ul>
                            <input type="hidden" name="audience" id="audienceInput" value="{{ old('audience') }}" required>
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label small">Message</label>
                        <textarea name="body" class="form-control" rows="6" placeholder="Write the announcement here..." required>{{ old('body') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="btn mt-2" style="background:#1a9c6d;color:#fff;">Post Announcement</button>
            </form>

        </div>
    </div>

@endsection