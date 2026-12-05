@extends('admin.layouts.app')

@section('title', 'Employee Details')

@section('content')

@php
    use Carbon\Carbon;

    $role = session('user.role');
@endphp

<div class="container py-5">

    <div class="card shadow-lg border-0 rounded-4">

        <!-- Header -->
        <div class="card-header text-white"
             style="background:#17a2b8;">

            <h4 class="mb-0">
                <i class="fas fa-user me-2"></i>
                Employee Details
            </h4>

        </div>

        <div class="card-body p-4">

            <!-- TOP SECTION -->
            <div class="row mb-4">

                <!-- IMAGE -->
                <div class="col-md-3 text-center">

                    <img
                        src="{{ asset('img/user1.jpg') }}"
                        class="img-fluid rounded-circle mb-3"
                        style="width:160px;height:160px;object-fit:cover;"
                        alt="Employee Photo"
                    >

                    <h5 class="mt-2">

                        {{ $employee['first_name'] ?? '' }}
                        {{ $employee['last_name'] ?? '' }}

                    </h5>

                    <span class="badge {{ strtoupper($employee['status'] ?? '') === 'ACTIVE' ? 'bg-success' : 'bg-danger' }}">

                        {{ ucfirst($employee['status'] ?? '-') }}

                    </span>

                </div>

                <!-- BASIC INFO -->
                <div class="col-md-9">

                    <div class="row mb-3">

                        <div class="col-md-4">
                            <strong>Employee Code:</strong><br>
                            {{ $employee['employee_code'] ?? '-' }}
                        </div>

                        <div class="col-md-4">
                            <strong>Email:</strong><br>
                            {{ $employee['email'] ?? '-' }}
                        </div>

                        <div class="col-md-4">
                            <strong>Phone:</strong><br>
                            {{ $employee['phone'] ?? '-' }}
                        </div>

                    </div>

                    <div class="row mb-3">

                        <div class="col-md-4">
                            <strong>Designation:</strong><br>
                            {{ $employee['designation'] ?? '-' }}
                        </div>

                        <div class="col-md-4">
                            <strong>Department:</strong><br>
                            {{ $employee['department_name'] ?? '-' }}
                        </div>

                        <div class="col-md-4">
                            <strong>Date of Joining:</strong><br>

                            @if(!empty($employee['date_of_joining']))

                                {{ Carbon::parse($employee['date_of_joining'])->format('d M Y') }}

                            @else

                                -

                            @endif
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-4">
                            <strong>Date of Birth:</strong><br>

                            @if(!empty($employee['date_of_birth']))

                                {{ Carbon::parse($employee['date_of_birth'])->format('d M Y') }}

                            @else

                                -

                            @endif
                        </div>

                        <div class="col-md-4">
                            <strong>Status:</strong><br>
                            {{ ucfirst($employee['status'] ?? '-') }}
                        </div>

                        <div class="col-md-4">
                            <strong>Last Working Day:</strong><br>

                            @if(!empty($employee['more_info']['last_working_day']))

                                {{ Carbon::parse($employee['more_info']['last_working_day'])->format('d M Y') }}

                            @else

                                N/A

                            @endif
                        </div>

                    </div>

                </div>

            </div>

            <!-- SHIFT DETAILS -->
            <div class="card mb-4 shadow-sm border-0">

                <div class="card-header text-white"
                     style="background:#17a2b8;">

                    <i class="fas fa-business-time me-2"></i>
                    Shift Details

                </div>

                <div class="card-body">

                    @if(isset($employee['shift']) && $employee['shift'])

                        <div class="row">

                            <div class="col-md-3">
                                <strong>Shift Name:</strong><br>
                                {{ $employee['shift']['shift_name'] ?? '-' }}
                            </div>

                            <div class="col-md-3">
                                <strong>Shift Code:</strong><br>
                                {{ $employee['shift']['shift_code'] ?? '-' }}
                            </div>

                            <div class="col-md-3">
                                <strong>Start Time:</strong><br>

                                @if(!empty($employee['shift']['start_time']))

                                    {{
                                        Carbon::createFromFormat(
                                            'H:i:s',
                                            $employee['shift']['start_time']
                                        )->format('h:i A')
                                    }}

                                @else

                                    -

                                @endif
                            </div>

                            <div class="col-md-3">
                                <strong>End Time:</strong><br>

                                @if(!empty($employee['shift']['end_time']))

                                    {{
                                        Carbon::createFromFormat(
                                            'H:i:s',
                                            $employee['shift']['end_time']
                                        )->format('h:i A')
                                    }}

                                @else

                                    -

                                @endif
                            </div>

                        </div>

                        <hr>

                        <div class="row">

                            <div class="col-md-6">
                                <strong>Grace Minutes:</strong>
                                {{ $employee['shift']['grace_minutes'] ?? 0 }} mins
                            </div>

                            <div class="col-md-6">

                                <strong>Night Shift:</strong>

                                @if(($employee['shift']['is_night_shift'] ?? 0) == 1)

                                    <span class="badge bg-dark">
                                        Yes
                                    </span>

                                @else

                                    <span class="badge bg-success">
                                        No
                                    </span>

                                @endif

                            </div>

                        </div>

                    @else

                        <div class="text-muted">
                            No shift assigned.
                        </div>

                    @endif

                </div>

            </div>

            <!-- ADDRESS -->
            <div class="card mb-4 shadow-sm border-0">

                <div class="card-header text-white"
                     style="background:#17a2b8;">

                    <i class="fas fa-map-marker-alt me-2"></i>
                    Address

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6">
                            <strong>Current Address:</strong><br>
                            {{ $employee['more_info']['current_address'] ?? '-' }}
                        </div>

                        <div class="col-md-6">
                            <strong>Permanent Address:</strong><br>
                            {{ $employee['more_info']['permanent_address'] ?? '-' }}
                        </div>

                    </div>

                </div>

            </div>

            <!-- FAMILY -->
            <div class="card mb-4 shadow-sm border-0">

                <div class="card-header text-white"
                     style="background:#17a2b8;">

                    <i class="fas fa-users me-2"></i>
                    Contact & Family

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-4">
                            <strong>Father's Name:</strong><br>
                            {{ $employee['more_info']['father_name'] ?? '-' }}
                        </div>

                        <div class="col-md-4">
                            <strong>Mother's Name:</strong><br>
                            {{ $employee['more_info']['mother_name'] ?? '-' }}
                        </div>

                        <div class="col-md-4">
                            <strong>Alternate Phone:</strong><br>
                            {{ $employee['more_info']['alternate_phone_number'] ?? '-' }}
                        </div>

                    </div>

                </div>

            </div>

            <!-- BANK DETAILS -->
            <div class="card shadow-sm border-0">

                <div class="card-header text-white"
                     style="background:#17a2b8;">

                    <i class="fas fa-university me-2"></i>
                    Bank Details

                </div>

                <div class="card-body table-responsive">

                    <table class="table table-striped table-bordered mb-0">

                        <thead class="table-light">

                            <tr>

                                <th>Bank Name</th>
                                <th>IFSC Code</th>
                                <th>Account Number</th>
                                <th>Aadhaar Number</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($employee['bank_details'] ?? [] as $bank)

                                <tr>

                                    <td>{{ $bank['bank_name'] ?? '-' }}</td>
                                    <td>{{ $bank['ifsc_code'] ?? '-' }}</td>
                                    <td>{{ $bank['account_number'] ?? '-' }}</td>
                                    <td>{{ $bank['aadhaar_number'] ?? '-' }}</td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4" class="text-center">
                                        No bank details available
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- BACK BUTTON -->
            <div class="text-end mt-4">

                <a href="{{
                        $role === 'night-manager'
                            ? route('night.employee')
                            : route('employee')
                    }}"
                   class="btn btn-light btn-sm">

                    <i class="fas fa-arrow-left me-1"></i>
                    Back to List

                </a>

            </div>

        </div>

    </div>

</div>

@endsection