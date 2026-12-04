@extends('layouts.app')

@section('title', 'Change Password')

@section('content')

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Change Password</h5>
        <p class="text-muted small mb-0">Choose a strong password that you do not use anywhere else</p>
    </div>

    <div class="row">
        <div class="col-lg-6">

            @if (session('warning'))
                <div class="alert" style="background:#fff4e5;border:1px solid #ffd9a0;">
                    <i class="bi bi-exclamation-triangle me-1" style="color:#d97706;"></i>
                    {{ session('warning') }}
                </div>
            @endif

            @if (session('status') === 'password-updated')
                <div class="alert alert-success">Your password has been updated.</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ url('/user/password') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label small">Current Password</label>
                            <div class="position-relative">
                                <input type="password" name="current_password" id="current_password" class="form-control pe-5" required>
                                <i class="bi bi-eye-slash position-absolute" id="current_password-icon"
                                   style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888;"
                                   onclick="togglePassword('current_password', 'current_password-icon')"></i>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">New Password</label>
                            <div class="position-relative">
                                <input type="password" name="password" id="password" class="form-control pe-5" required>
                                <i class="bi bi-eye-slash position-absolute" id="password-icon"
                                   style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888;"
                                   onclick="togglePassword('password', 'password-icon')"></i>
                            </div>
                            <p class="text-muted small mt-1 mb-0">At least 8 characters with upper and lower case letters and a number.</p>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small">Confirm New Password</label>
                            <div class="position-relative">
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control pe-5" required>
                                <i class="bi bi-eye-slash position-absolute" id="password_confirmation-icon"
                                   style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888;"
                                   onclick="togglePassword('password_confirmation', 'password_confirmation-icon')"></i>
                            </div>
                        </div>

                        <button type="submit" class="btn" style="background:#1a9c6d;color:#fff;">Update Password</button>
                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection