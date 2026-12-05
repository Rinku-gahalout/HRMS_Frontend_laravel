@extends('admin.layouts.app')

@section('title', 'Reset Employee Password')
@section('page-title', 'Reset Employee Password')

@section('content')
<div class="container-fluid py-4">

    @include('admin.layouts.sessionmessage')

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card border-0 shadow-sm" style="border-radius:14px;">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-1">Reset Password</h4>
                    <p class="text-muted mb-4">
                        Setting a new password for
                        <strong>{{ $employee['first_name'] ?? '' }} {{ $employee['last_name'] ?? '' }}</strong>
                        ({{ $employee['employee_code'] ?? '' }}).
                        The employee will be notified by email once this is saved.
                    </p>

                    <form action="{{ route('admin.employee.password.reset', $employee['id']) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">New Password</label>
                            <input type="password"
                                   name="new_password"
                                   class="form-control @error('new_password') is-invalid @enderror"
                                   minlength="8"
                                   required>
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Confirm Password</label>
                            <input type="password"
                                   name="confirm_password"
                                   class="form-control @error('confirm_password') is-invalid @enderror"
                                   minlength="8"
                                   required>
                            @error('confirm_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('employee.detail', $employee['id']) }}" class="btn btn-light w-50 fw-semibold" style="border-radius:10px;">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary w-50 fw-bold" style="border-radius:10px; background:#4F46E5; border:none;">
                                Reset &amp; Notify
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection