@extends('admin.layouts.app')

@section('title', 'Night Shift Pending Leaves')

@section('content')

<div class="leaves-page">

    @include('admin.layouts.sessionmessage')

    <!-- HEADER -->
    <div class="leave-count-box d-flex justify-content-between align-items-center mb-4 p-3">

        <div>
            <h2 class="mb-0">
                {{ $totalPending }}
            </h2>

            <p class="mb-0">
                Evening & Night Shift Pending Leaves
            </p>
        </div>

    </div>

    <!-- TABLE -->
    <div class="table-responsive">

        <table class="table table-striped table-bordered align-middle">

            <thead class="table-dark">

                <tr>
                    <th>#</th>
                    <th>Employee</th>
                    <th>Shift</th>
                    <th>Company</th>
                    <th>Leave Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Requested At</th>
                    <th>Duration</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($leaves as $index => $leave)

                    @php

                        $startDate = !empty($leave['start_date'])
                            ? \Carbon\Carbon::parse($leave['start_date'])->format('d M Y')
                            : '-';

                        $endDate = !empty($leave['end_date'])
                            ? \Carbon\Carbon::parse($leave['end_date'])->format('d M Y')
                            : '-';

                        $requestedAt = !empty($leave['requested_at'])
                            ? \Carbon\Carbon::parse($leave['requested_at'])->format('d M Y h:i A')
                            : '-';

                        $status = strtolower(
                            $leave['status'] ?? 'pending'
                        );

                        $leaveTypeName =
                            $leave['leave_type_name']
                            ?? ($leave['leave_type'] ?? '-');

                        $days =
                            $leave['leave_duration_days']
                            ?? null;

                        $half =
                            $leave['leave_duration_type']
                            ?? null;

                        if ($days && $half) {

                            $leaveDuration =
                                ($days == 1
                                    ? '1 Day'
                                    : $days . ' Days')
                                . ' + ' . $half;

                        } elseif ($days) {

                            $leaveDuration =
                                $days == 1
                                    ? '1 Day'
                                    : $days . ' Days';

                        } elseif ($half) {

                            $leaveDuration = $half;

                        } else {

                            $leaveDuration = 'Full Day';
                        }

                        $shiftName = match($leave['shift_id'] ?? 0) {
                            2 => 'Evening Shift',
                            3 => 'Night Shift',
                            default => 'Unknown',
                        };

                    @endphp

                    <tr>

                        <!-- SR -->
                        <td>
                            {{ $index + 1 }}
                        </td>

                        <!-- EMPLOYEE -->
                        <td>
                            {{ $leave['employee_name'] ?? 'N/A' }}
                        </td>

                        <!-- SHIFT -->
                        <td>

                            <span class="badge bg-dark">

                                {{ $shiftName }}

                            </span>

                        </td>

                        <!-- COMPANY -->
                        <td>
                            {{ $leave['company_name'] ?? 'N/A' }}
                        </td>

                        <!-- LEAVE TYPE -->
                        <td>
                            {{ ucfirst($leaveTypeName) }}
                        </td>

                        <!-- START DATE -->
                        <td>
                            {{ $startDate }}
                        </td>

                        <!-- END DATE -->
                        <td>
                            {{ $endDate }}
                        </td>

                        <!-- REQUESTED -->
                        <td>
                            {{ $requestedAt }}
                        </td>

                        <!-- DURATION -->
                        <td>
                            {{ $leaveDuration }}
                        </td>

                        <!-- REASON -->
                        <td>
                            {{ $leave['reason'] ?? '-' }}
                        </td>

                        <!-- STATUS -->
                        <td>

                            <span class="badge bg-warning text-dark">

                                {{ ucfirst($status) }}

                            </span>

                        </td>

                        <!-- ACTION -->
                        <td class="text-center">

                            <!-- VIEW -->
<a href="{{ route('night.employee.levaves.detail', $leave['id']) }}"
   class="btn btn-info btn-sm me-1"
   title="View">

    <i class="fas fa-eye"></i>

</a>

                            <!-- APPROVE -->
                            {{-- <form action="{{ route('leave.status') }}"
                                  method="POST"
                                  style="display:inline-block;">

                                @csrf

                                <input type="hidden"
                                       name="leave_id"
                                       value="{{ $leave['id'] ?? 0 }}">

                                <input type="hidden"
                                       name="status"
                                       value="approved">

                                <button type="submit"
                                        class="btn btn-success btn-sm me-1"
                                        title="Approve">

                                    <i class="fas fa-check"></i>

                                </button>

                            </form> --}}

                            <!-- REJECT -->
                            {{-- <button type="button"
                                    class="btn btn-danger btn-sm"
                                    title="Reject"
                                    data-bs-toggle="modal"
                                    data-bs-target="#rejectModal"
                                    data-leave-id="{{ $leave['id'] ?? 0 }}">

                                <i class="fas fa-times"></i>

                            </button> --}}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="12" class="text-center text-muted">

                            No pending leave requests found
                            for evening/night shift employees.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- REJECT MODAL -->
{{-- <div class="modal fade"
     id="rejectModal"
     tabindex="-1"
     aria-labelledby="rejectModalLabel"
     aria-hidden="true">

    <div class="modal-dialog">

        <form id="rejectForm"
              action="{{ route('leave.status') }}"
              method="POST">

            @csrf

            <input type="hidden"
                   name="leave_id"
                   id="modal_leave_id">

            <input type="hidden"
                   name="status"
                   value="rejected">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title"
                        id="rejectModalLabel">

                        Reject Leave

                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label for="reject_reason"
                               class="form-label">

                            Reason for rejection

                        </label>

                        <textarea class="form-control"
                                  id="reject_reason"
                                  name="reason"
                                  rows="4"
                                  required></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit"
                            class="btn btn-danger">

                        Reject Leave

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<script>

    document.addEventListener('DOMContentLoaded', function () {

        var rejectModal =
            document.getElementById('rejectModal');

        rejectModal.addEventListener(
            'show.bs.modal',
            function (event) {

                var button =
                    event.relatedTarget;

                var leaveId =
                    button.getAttribute(
                        'data-leave-id'
                    );

                document.getElementById(
                    'modal_leave_id'
                ).value = leaveId;

                document.getElementById(
                    'reject_reason'
                ).value = '';

            }
        );

    });

</script> --}}

@endsection