@extends('admin.layouts.app')

@section('title', 'Edit Attendance')
@section('page-title', 'Edit Attendance')

@php
    use Carbon\Carbon;

    function secondsToHM($seconds) {
        if ($seconds === null) return '00:00:00';
        return gmdate('H:i:s', $seconds);
    }

    $status = strtoupper($attendance['status'] ?? '');

    $attendanceDate = '';
    if (!empty($attendance['date'])) {
        try { $attendanceDate = Carbon::parse($attendance['date'])->format('Y-m-d'); } catch (\Exception $e) {}
    }

    $checkIn = '';
    if (!empty($attendance['check_in'])) {
        try { $checkIn = Carbon::parse($attendance['check_in'])->format('Y-m-d\TH:i'); } catch (\Exception $e) {}
    }

    $checkOut = '';
    if (!empty($attendance['check_out'])) {
        try { $checkOut = Carbon::parse($attendance['check_out'])->format('Y-m-d\TH:i'); } catch (\Exception $e) {}
    }

    $pillClass = match ($status) {
        'PRESENT'        => 's-present',
        'ABSENT'         => 's-absent',
        'LATE'           => 's-late',
        'EARLY_OUT'      => 's-early-out',
        'LATE_EARLY_OUT' => 's-late-early-out',
        'ON_LEAVE'       => 's-leave',
        'SHORT_LEAVE'    => 's-short-leave',
        '1ST_HALF_DAY'   => 's-halfday',
        '2ND_HALF_DAY'   => 's-halfday',
        'HOLIDAY'        => 's-holiday',
        default          => 's-neutral',
    };
@endphp

@section('content')
<div class="container-fluid py-3">

    {{-- ══════════════════════════════════════════════════
         Stat Cards
    ══════════════════════════════════════════════════ --}}
    <div class="row mb-1">

        <div class="col-xl-3 col-md-4 col-6">
            <div class="stat-card card-indigo">
                <i class="fas fa-id-badge bg-icon"></i>
                <div class="stat-label">Employee ID</div>
                <div class="stat-number" style="font-size:20px">{{ $attendance['employee_id'] ?? '—' }}</div>
                <div class="stat-sub">Record owner</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-6">
            <div class="stat-card card-teal">
                <i class="fas fa-calendar-day bg-icon"></i>
                <div class="stat-label">Attendance Date</div>
                <div class="stat-number" style="font-size:20px">
                    {{ !empty($attendance['date']) ? Carbon::parse($attendance['date'])->format('d M Y') : '—' }}
                </div>
                <div class="stat-sub">{{ !empty($attendance['date']) ? Carbon::parse($attendance['date'])->format('l') : '' }}</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-6">
            <div class="stat-card card-amber">
                <i class="fas fa-clock bg-icon"></i>
                <div class="stat-label">Total Hours</div>
                <div class="stat-number">{{ secondsToHM($attendance['duration_seconds'] ?? 0) }}</div>
                <div class="stat-sub">Duration on record</div>
            </div>
        </div>

    </div>{{-- /stat cards --}}

    {{-- ══════════════════════════════════════════════════
         Validation Errors
    ══════════════════════════════════════════════════ --}}
    @if ($errors->any())
        <div class="dash-panel">
            <div class="alert-errors">
                <strong><i class="fas fa-triangle-exclamation me-1"></i> Please fix the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <div style="height:16px"></div>
        </div>
    @endif

    {{-- ══════════════════════════════════════════════════
         Edit Form Panel
    ══════════════════════════════════════════════════ --}}
    <div class="dash-panel">

        <div class="panel-header">
            <div class="ph-left">
                <span class="ph-icon"><i class="fas fa-pen"></i></span>
                <div>
                    <h3>Edit Attendance Record</h3>
                    <div class="ph-sub">
                        Record #{{ $attendance['id'] ?? '' }} &mdash;
                        Current status: <span class="s-pill {{ $pillClass }}" style="font-size:10.5px; padding:2px 8px;">{{ str_replace('_', ' ', $status) }}</span>
                    </div>
                </div>
            </div>
<a href="{{ url()->previous() }}" class="btn-back">
    <i class="fas fa-arrow-left"></i> Back
</a>
        </div>

        <form action="{{ route('update.employee.attendance', $attendance['id']) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="redirect_back" value="{{ url()->previous() }}">

            <div class="form-body">

                {{-- Section: Identity (read-only) --}}
                <span class="form-section-label"><i class="fas fa-lock me-1"></i> Record Identity</span>
                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="field-label">Employee ID</label>
                        <input type="text" name="employee_id" class="field-control"
                               value="{{ $attendance['employee_id'] ?? '' }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Company ID</label>
                        <input type="text" name="company_id" class="field-control"
                               value="{{ $attendance['company_id'] ?? '' }}" readonly>
                    </div>

                </div>

                {{-- Section: Time --}}
                <span class="form-section-label"><i class="fas fa-calendar-clock me-1"></i> Date &amp; Time</span>
                <div class="row g-3 mb-4">

                    <div class="col-md-4">
                        <label class="field-label">Attendance Date</label>
                        <input type="date" name="date" class="field-control"
                               value="{{ $attendanceDate }}">
                    </div>

                    <div class="col-md-4">
                        <label class="field-label">Punch In</label>
                        <input type="datetime-local" name="check_in" class="field-control"
                               value="{{ $checkIn }}">
                    </div>

                    <div class="col-md-4">
                        <label class="field-label">Punch Out</label>
                        <input type="datetime-local" name="check_out" class="field-control"
                               value="{{ $checkOut }}">
                    </div>

                    <div class="col-md-4">
                        <label class="field-label">Total Hours</label>
                        <input type="text" class="field-control"
                               value="{{ secondsToHM($attendance['duration_seconds'] ?? 0) }}" readonly>
                    </div>

                </div>

                {{-- Section: Classification --}}
                <span class="form-section-label"><i class="fas fa-tag me-1"></i> Classification</span>
                <div class="row g-3 mb-2">

                    <div class="col-md-6">
                        <label class="field-label">Source</label>
                        <select name="source" class="field-control">
                            <option value="WEB"       {{ ($attendance['source'] ?? '') == 'WEB'       ? 'selected' : '' }}>Web</option>
                            <option value="BIOMETRIC" {{ ($attendance['source'] ?? '') == 'BIOMETRIC' ? 'selected' : '' }}>Biometric</option>
                            <option value="MANUAL"    {{ ($attendance['source'] ?? '') == 'MANUAL'    ? 'selected' : '' }}>Manual</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Status</label>
                        <select name="status" class="field-control">
                            <option value="PRESENT"        {{ $status == 'PRESENT'        ? 'selected' : '' }}>Present</option>
                            <option value="ABSENT"         {{ $status == 'ABSENT'         ? 'selected' : '' }}>Absent</option>
                            <option value="LATE"           {{ $status == 'LATE'           ? 'selected' : '' }}>Late</option>
                            <option value="EARLY_OUT"      {{ $status == 'EARLY_OUT'      ? 'selected' : '' }}>Early Out</option>
                            <option value="LATE_EARLY_OUT" {{ $status == 'LATE_EARLY_OUT' ? 'selected' : '' }}>Late + Early Out</option>
                            <option value="ON_LEAVE"       {{ $status == 'ON_LEAVE'       ? 'selected' : '' }}>On Leave</option>
                            <option value="SHORT_LEAVE"    {{ $status == 'SHORT_LEAVE'    ? 'selected' : '' }}>Short Leave</option>
                            <option value="1ST_HALF_DAY"   {{ $status == '1ST_HALF_DAY'   ? 'selected' : '' }}>1st Half Day</option>
                            <option value="2ND_HALF_DAY"   {{ $status == '2ND_HALF_DAY'   ? 'selected' : '' }}>2nd Half Day</option>
                            <option value="HOLIDAY"        {{ $status == 'HOLIDAY'        ? 'selected' : '' }}>Holiday</option>
                        </select>
                    </div>

                </div>

            </div>{{-- /form-body --}}

            <div class="form-footer">
                <button type="submit" class="btn-save">
                    <i class="fas fa-floppy-disk"></i> Update Attendance
                </button>
<a href="{{ url()->previous() }}" class="btn-back">
    <i class="fas fa-arrow-left"></i> Back
</a>
            </div>

        </form>
    </div>{{-- /dash-panel --}}

</div>
@endsection