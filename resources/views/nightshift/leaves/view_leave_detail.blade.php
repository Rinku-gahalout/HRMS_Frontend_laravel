@extends('admin.layouts.app')

@section('title', 'Leave Details')

@section('content')

@php
    use Carbon\Carbon;

    $role = session('user.role');
@endphp

<div class="container-fluid py-4">

    @include('admin.layouts.sessionmessage')

    <!-- PAGE HEADER -->
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body d-flex justify-content-between align-items-center">

            <div>

                <h3 class="mb-1">

                    <i class="fas fa-calendar-alt text-primary me-2"></i>

                    Leave Request Details

                </h3>

                <small class="text-muted">

                    Detailed leave information and balances

                </small>

            </div>

            <div>

                <a
                    href="{{ $role === 'night-manager'
                        ? route('night.employee.leaves')
                        : route('approved.leaves') }}"
                    class="btn btn-secondary"
                >

                    <i class="fas fa-arrow-left me-1"></i>

                    Back

                </a>

            </div>

        </div>

    </div>

    <!-- EMPLOYEE INFORMATION -->
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">

                <i class="fas fa-user me-2"></i>

                Employee Information

            </h5>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4 mb-3">

                    <strong>Name :</strong><br>

                    {{ $data['employee']['name'] ?? 'N/A' }}

                </div>

                <div class="col-md-4 mb-3">

                    <strong>Employee Code :</strong><br>

                    {{ $data['employee']['code'] ?? 'N/A' }}

                </div>

                <div class="col-md-4 mb-3">

                    <strong>Department :</strong><br>

                    {{ $data['employee']['department'] ?? 'N/A' }}

                </div>

                <div class="col-md-4 mb-3">

                    <strong>Designation :</strong><br>

                    {{ $data['employee']['designation'] ?? 'N/A' }}

                </div>

                <div class="col-md-4 mb-3">

                    <strong>Email :</strong><br>

                    {{ $data['employee']['email'] ?? 'N/A' }}

                </div>

                <div class="col-md-4 mb-3">

                    <strong>Phone :</strong><br>

                    {{ $data['employee']['phone'] ?? 'N/A' }}

                </div>

            </div>

        </div>

    </div>

    <!-- LEAVE REQUEST -->
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-info text-white">

            <h5 class="mb-0">

                <i class="fas fa-file-alt me-2"></i>

                Leave Request

            </h5>

        </div>

        <div class="card-body">

            @php

                $days = 0;

                if (
                    !empty($data['leave_request']['start_date']) &&
                    !empty($data['leave_request']['end_date'])
                ) {

                    $start = Carbon::parse(
                        $data['leave_request']['start_date']
                    );

                    $end = Carbon::parse(
                        $data['leave_request']['end_date']
                    );

                    $days = $end->diffInDays($start) + 1;
                }

                $status = strtolower(
                    $data['leave_request']['status'] ?? ''
                );

                $badgeClass = match($status) {

                    'approved' => 'success',

                    'pending' => 'warning',

                    'rejected' => 'danger',

                    default => 'secondary',

                };

            @endphp

            <div class="row">

                <div class="col-md-4 mb-3">

                    <strong>Leave Type :</strong><br>

                    {{ $data['leave_request']['leave_type_name'] ?? 'N/A' }}

                </div>

                <div class="col-md-4 mb-3">

                    <strong>Start Date :</strong><br>

                    {{
                        !empty($data['leave_request']['start_date'])
                        ? Carbon::parse(
                            $data['leave_request']['start_date']
                        )->format('d M Y')
                        : 'N/A'
                    }}

                </div>

                <div class="col-md-4 mb-3">

                    <strong>End Date :</strong><br>

                    {{
                        !empty($data['leave_request']['end_date'])
                        ? Carbon::parse(
                            $data['leave_request']['end_date']
                        )->format('d M Y')
                        : 'N/A'
                    }}

                </div>

                <div class="col-md-4 mb-3">

                    <strong>Applied On :</strong><br>

                    {{
                        !empty($data['leave_request']['requested_at'])
                        ? Carbon::parse(
                            $data['leave_request']['requested_at']
                        )->format('d M Y')
                        : 'N/A'
                    }}

                </div>

                @php

                    $duration = $data['leave_request']['leave_duration_days'] ?? 0;

                    if ($duration == 0.5) {

                        $durationText = 'Half Day';

                    } elseif ($duration == 1) {

                        $durationText = '1 Day';

                    } else {

                        $durationText = $duration . ' Days';
                    }

                @endphp

                <div class="col-md-4 mb-3">

                    <strong>Duration :</strong><br>

                    {{ $durationText }}

                </div>

                <div class="col-md-4 mb-3">

                    <strong>Status :</strong><br>

                    <span class="badge bg-{{ $badgeClass }}">

                        {{ ucfirst($status) }}

                    </span>

                </div>

                <div class="col-md-12 mb-2">

                    <strong>Reason :</strong><br>

                    {{ $data['leave_request']['reason'] ?? 'N/A' }}

                </div>

            </div>

        </div>

    </div>

    <!-- LEAVE BALANCES -->
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0">

                <i class="fas fa-balance-scale me-2"></i>

                Leave Balances

            </h5>

            @if($role !== 'night-manager')

                <a
                    href="{{ route('edit.leave', ['id' => $data['leave_request']['id'] ?? 0]) }}"
                    class="btn btn-light btn-sm"
                >

                    <i class="fas fa-edit"></i>

                    Edit

                </a>

            @endif

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>Leave Type</th>

                            <th>Total</th>

                            <th>Used</th>

                            <th>Remaining</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($data['balances'] ?? [] as $balance)

                            <tr>

                                <td>

                                    {{ $balance['leave_type_name'] ?? 'N/A' }}

                                </td>

                                <td>

                                    {{ $balance['total'] ?? 0 }}

                                </td>

                                <td>

                                    {{ $balance['used'] ?? 0 }}

                                </td>

                                <td>

                                    {{ $balance['remaining'] ?? 0 }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center">

                                    No balance data available

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- LEAVE HISTORY -->
    <div class="card shadow-sm border-0">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">

                <i class="fas fa-history me-2"></i>

                Leave History

            </h5>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover table-bordered mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>Leave Type</th>

                            <th>Start Date</th>

                            <th>End Date</th>

                            <th>Reason</th>

                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($data['history'] ?? [] as $history)

                            @php

                                $hst = strtolower(
                                    $history['status'] ?? ''
                                );

                                $historyBadge = match($hst) {

                                    'approved' => 'success',

                                    'pending' => 'warning',

                                    'rejected' => 'danger',

                                    default => 'secondary',

                                };

                            @endphp

                            <tr>

                                <td>

                                    {{ $history['leave_type_name'] ?? 'N/A' }}

                                </td>

                                <td>

                                    {{
                                        !empty($history['start_date'])
                                        ? Carbon::parse(
                                            $history['start_date']
                                        )->format('d M Y')
                                        : 'N/A'
                                    }}

                                </td>

                                <td>

                                    {{
                                        !empty($history['end_date'])
                                        ? Carbon::parse(
                                            $history['end_date']
                                        )->format('d M Y')
                                        : 'N/A'
                                    }}

                                </td>

                                <td>

                                    {{ $history['reason'] ?? 'N/A' }}

                                </td>

                                <td>

                                    <span class="badge bg-{{ $historyBadge }}">

                                        {{ ucfirst($hst) }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center">

                                    No leave history available

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection