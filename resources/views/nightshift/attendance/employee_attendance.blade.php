@extends('admin.layouts.app')

@section('title', 'Employee Attendance')

@push('styles')
<style>
    :root {
        --dash-bg: #f5f7fb;
        --dash-card: #ffffff;
        --dash-text: #0f172a;
        --dash-muted: #64748b;
        --dash-border: #e8edf3;
        --radius: 16px;
        --shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
    }

    body { background: var(--dash-bg); }
    .content-wrapper { background: var(--dash-bg) !important; }

    .emp-att-page {
        width: 100%;
        max-width: 1600px;
        margin: 0 auto;
        padding-bottom: 30px;
    }

    /* PROFILE HEADER */

    .profile-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 22px 24px;
        margin-bottom: 18px;
        overflow: hidden;
        border-radius: var(--radius);
        color: #fff;
        background:
            radial-gradient(circle at 92% 0%, rgba(255, 255, 255, 0.2), transparent 32%),
            linear-gradient(135deg, #312e81 0%, #4f46e5 55%, #6366f1 100%);
        box-shadow: 0 10px 30px rgba(79, 70, 229, 0.2);
    }

    .profile-avatar {
        width: 64px;
        height: 64px;
        flex: 0 0 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.2);
        font-size: 22px;
        font-weight: 800;
    }

    .profile-info { min-width: 0; flex: 1; }

    .profile-info h1 {
        margin: 0;
        font-size: clamp(20px, 3vw, 28px);
        font-weight: 800;
        letter-spacing: -0.03em;
        color: #fff;
    }

    .profile-meta {
        margin-top: 8px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .meta-chip {
        padding: 4px 11px;
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.15);
        font-size: 12px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.92);
    }

    .profile-period {
        text-align: right;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        color: rgba(255, 255, 255, 0.75);
    }

    .profile-period strong {
        display: block;
        margin-top: 4px;
        font-size: 20px;
        letter-spacing: -0.02em;
        text-transform: none;
        color: #fff;
    }

    /* STAT TILES */

    .stat-tiles {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .stat-tile {
        position: relative;
        padding: 16px 18px;
        overflow: hidden;
        border-radius: var(--radius);
        color: #fff;
        box-shadow: var(--shadow);
    }

    .stat-tile::after {
        content: "";
        position: absolute;
        width: 90px;
        height: 90px;
        right: -30px;
        bottom: -38px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
    }

    .stat-tile .num {
        font-size: 28px;
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        font-variant-numeric: tabular-nums;
    }

    .stat-tile .lbl {
        margin-top: 4px;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        color: rgba(255, 255, 255, 0.82);
    }

    .t-emerald { background: linear-gradient(135deg, #047857 0%, #10b981 100%); }
    .t-amber   { background: linear-gradient(135deg, #b45309 0%, #f59e0b 100%); }
    .t-rose    { background: linear-gradient(135deg, #be123c 0%, #f43f5e 100%); }
    .t-blue    { background: linear-gradient(135deg, #1d4ed8 0%, #60a5fa 100%); }
    .t-teal    { background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); }
    .t-slate   { background: linear-gradient(135deg, #334155 0%, #64748b 100%); }

    /* PANEL */

    .dash-panel {
        border: 1px solid var(--dash-border);
        border-radius: var(--radius);
        background: var(--dash-card);
        box-shadow: var(--shadow);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .panel-header {
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        border-bottom: 1px solid var(--dash-border);
    }

    .ph-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: #fff;
        font-size: 15px;
        background: linear-gradient(135deg, #4338ca, #6366f1);
    }

    .panel-title { flex: 1; min-width: 0; }
    .panel-title h3 { margin: 0; font-size: 16px; font-weight: 750; color: var(--dash-text); }
    .panel-title p { margin: 3px 0 0; font-size: 12px; color: #94a3b8; }

    /* MONTH NAV */

    .month-nav {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px;
        border-radius: 12px;
        background: #f1f5f9;
    }

    .month-nav a,
    .month-nav span {
        height: 34px;
        min-width: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 800;
        color: #475569 !important;
        text-decoration: none !important;
    }

    .month-nav a:hover { background: #fff; }
    .month-nav .label { background: #fff; color: #0f172a !important; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08); }
    .month-nav .disabled { opacity: 0.35; pointer-events: none; }

    /* FILTERS */

    .filter-bar {
        padding: 14px 18px;
        display: grid;
        grid-template-columns: repeat(3, minmax(140px, 1fr)) auto;
        gap: 10px;
        align-items: end;
        background: #fafbfc;
        border-bottom: 1px solid var(--dash-border);
    }

    .filter-bar label {
        display: block;
        margin-bottom: 4px;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: #64748b;
    }

    .filter-bar .form-select {
        height: 40px;
        border-radius: 10px;
        border: 1px solid var(--dash-border);
        font-size: 13px;
        box-shadow: none;
    }

    .filter-bar .form-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    .btn-att {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 40px;
        padding: 0 16px;
        border: 0;
        border-radius: 10px;
        color: #fff !important;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        text-decoration: none !important;
        cursor: pointer;
        white-space: nowrap;
        transition: opacity 0.15s ease, transform 0.15s ease;
    }

    .btn-att:hover { opacity: 0.9; transform: translateY(-1px); }
    .btn-att.slate  { background: #64748b; }
    .btn-att.indigo { background: #4f46e5; }

    /* CHIPS */

    .chip-row {
        padding: 12px 18px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        border-bottom: 1px solid var(--dash-border);
    }

    .chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 50px;
        border: 1px solid var(--dash-border);
        background: #fff;
        color: #475569 !important;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }

    .chip:hover { border-color: #6366f1; }

    .chip b {
        min-width: 22px;
        padding: 1px 7px;
        border-radius: 50px;
        background: #f1f5f9;
        font-size: 11px;
        text-align: center;
    }

    .chip.active { background: #0f172a; border-color: #0f172a; color: #fff !important; }
    .chip.active b { background: rgba(255, 255, 255, 0.2); color: #fff; }

    /* TABLE */

    .table-responsive-wrap { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }

    .data-table {
        width: 100%;
        min-width: 820px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13.5px;
    }

    .data-table thead th {
        padding: 11px 16px;
        background: #f8fafc;
        border-bottom: 1px solid var(--dash-border);
        color: #64748b;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        white-space: nowrap;
    }

    .data-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        vertical-align: middle;
        white-space: nowrap;
    }

    .data-table tbody tr:last-child td { border-bottom: none; }
    .data-table tbody tr:hover td { background: #f8fafc; }

    .date-main { color: #0f172a; font-weight: 700; }
    .date-sub  { display: block; margin-top: 2px; color: #94a3b8; font-size: 11px; }

    .shift-name { color: #0f172a; font-weight: 650; }
    .shift-time { display: block; margin-top: 2px; color: #94a3b8; font-size: 11px; }

    .s-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 25px;
        padding: 3px 10px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-present { background: #dcfce7; color: #166534; }
    .status-absent  { background: #ffe4e6; color: #be123c; }
    .status-leave   { background: #fef3c7; color: #92400e; }
    .status-halfday { background: #dbeafe; color: #1d4ed8; }
    .status-late    { background: #ffedd5; color: #c2410c; }
    .status-neutral { background: #f1f5f9; color: #475569; }
    .source-pill    { background: #f1f5f9; color: #475569; text-transform: capitalize; }

    .panel-footer {
        padding: 12px 18px;
        display: flex;
        justify-content: flex-end;
        background: #fafbfc;
        border-top: 1px solid var(--dash-border);
    }

    /* EMPTY */

    .empty-state {
        min-height: 180px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 30px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .empty-state-icon {
        width: 46px;
        height: 46px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f1f5f9;
        font-size: 18px;
    }

    .empty-state p { margin: 0; font-size: 14px; }

    /* RESPONSIVE */

    @media (max-width: 1200px) {
        .stat-tiles { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    @media (max-width: 768px) {

        .profile-card { flex-wrap: wrap; padding: 18px; border-radius: 22px; }
        .profile-avatar { width: 52px; height: 52px; flex-basis: 52px; font-size: 18px; border-radius: 15px; }
        .profile-period { width: 100%; text-align: left; }

        .stat-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .stat-tile { padding: 14px; border-radius: 18px; }
        .stat-tile .num { font-size: 24px; }

        .dash-panel { border-radius: 19px; }
        .filter-bar { grid-template-columns: repeat(2, minmax(0, 1fr)); padding: 12px; }
        .filter-bar .filter-actions { grid-column: 1 / -1; }
        .filter-bar .btn-att { width: 100%; }

        .chip-row { padding: 10px 12px; flex-wrap: nowrap; overflow-x: auto; }
        .chip { flex: 0 0 auto; }

        .table-responsive-wrap { overflow: visible; }

        .data-table,
        .data-table tbody { display: block; width: 100%; min-width: 0; }

        .data-table thead { display: none; }

        .data-table tbody tr {
            display: grid;
            grid-template-columns: 1fr 1fr;
            padding: 12px 13px;
            border-bottom: 1px solid #eef2f7;
        }

        .data-table tbody tr:last-child { border-bottom: none; }
        .data-table tbody tr:hover td { background: transparent; }

        .data-table tbody td {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            min-width: 0;
            padding: 7px 5px;
            border: none;
            white-space: normal;
            font-size: 12px;
        }

        .data-table tbody td[data-label]::before {
            content: attr(data-label);
            margin-bottom: 3px;
            color: #94a3b8;
            font-size: 8.5px;
            line-height: 1;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .data-table tbody td.mobile-full { grid-column: 1 / -1; }
        .data-table tbody td.mobile-hide { display: none; }
    }
</style>
@endpush


@section('content')

@php
    $employee     = $employee ?? null;
    $summary      = $summary ?? [];
    $statusCounts = $statusCounts ?? [];
    $attendances  = collect($attendances ?? []);

    $role         = session('user.role');
    $backUrl      = $role === 'night-manager'
        ? route('night.employee.attandance')
        : route('employees.attendance');

    $currentStatus = request('status', '');

    // Header
    $name     = $employee['employee_name'] ?? 'Employee Attendance';
    $initials = collect(preg_split('/\s+/', trim($name)))
        ->filter()->take(2)
        ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
        ->implode('');

    $monthDate  = \Carbon\Carbon::create($year, $month, 1);
    $prevDate   = $monthDate->copy()->subMonth();
    $nextDate   = $monthDate->copy()->addMonth();
    $nextLocked = $nextDate->greaterThan(now()->endOfMonth());

    $halfDayCount = ($statusCounts['HALF_DAY'] ?? 0)
                  + ($statusCounts['1ST_HALF_DAY'] ?? 0)
                  + ($statusCounts['2ND_HALF_DAY'] ?? 0);

    $chips = [
        ''         => ['label' => 'All',      'count' => array_sum($statusCounts)],
        'present'  => ['label' => 'Present',  'count' => $statusCounts['PRESENT'] ?? 0],
        'late'     => ['label' => 'Late',     'count' => $statusCounts['LATE'] ?? 0],
        'absent'   => ['label' => 'Absent',   'count' => $statusCounts['ABSENT'] ?? 0],
        'on_leave' => ['label' => 'On Leave', 'count' => $statusCounts['ON_LEAVE'] ?? 0],
        'half_day' => ['label' => 'Half Day', 'count' => $halfDayCount],
    ];

    $exportUrl = request()->fullUrlWithQuery(['export' => 'csv']);
@endphp

<div class="emp-att-page">

    @include('admin.layouts.sessionmessage')

    {{-- PROFILE HEADER --}}
    <div class="profile-card">

        <div class="profile-avatar">{{ $initials ?: '?' }}</div>

        <div class="profile-info">

            <h1>{{ $name }}</h1>

            <div class="profile-meta">
                <span class="meta-chip"><i class="fas fa-id-badge"></i> {{ $employee['employee_code'] ?? 'N/A' }}</span>
                <span class="meta-chip"><i class="fas fa-building"></i> {{ $employee['company_name'] ?? 'N/A' }}</span>

                @if (!empty($employee['shift']['shift_name']))
                    <span class="meta-chip"><i class="fas fa-clock"></i> {{ $employee['shift']['shift_name'] }}</span>
                @endif
            </div>

        </div>

        <div class="profile-period">
            Attendance for
            <strong>{{ $monthDate->format('F Y') }}</strong>
        </div>

    </div>

    {{-- SUMMARY TILES --}}
    <div class="stat-tiles">

        <div class="stat-tile t-emerald">
            <div class="num">{{ $summary['present'] ?? 0 }}</div>
            <div class="lbl">Present Days</div>
        </div>

        <div class="stat-tile t-amber">
            <div class="num">{{ $summary['late'] ?? 0 }}</div>
            <div class="lbl">Late</div>
        </div>

        <div class="stat-tile t-rose">
            <div class="num">{{ $summary['absent'] ?? 0 }}</div>
            <div class="lbl">Absent</div>
        </div>

        <div class="stat-tile t-blue">
            <div class="num">{{ ($summary['on_leave'] ?? 0) + ($summary['half_days'] ?? 0) }}</div>
            <div class="lbl">Leave / Half Day</div>
        </div>

        <div class="stat-tile t-teal">
            <div class="num">{{ $summary['total_hours'] ?? '00:00:00' }}</div>
            <div class="lbl">Total Hours &middot; Avg {{ $summary['avg_hours'] ?? '00:00:00' }}</div>
        </div>

        <div class="stat-tile t-slate">
            <div class="num">{{ $summary['attendance_rate'] ?? 0 }}%</div>
            <div class="lbl">Attendance Rate</div>
        </div>

    </div>

    {{-- RECORDS PANEL --}}
    <div class="dash-panel">

        <div class="panel-header">

            <span class="ph-icon"><i class="fas fa-calendar-check"></i></span>

            <div class="panel-title">
                <h3>Attendance Records</h3>
                <p>{{ $attendances->count() }} record(s) shown &middot; {{ $summary['days_marked'] ?? 0 }} day(s) marked this month</p>
            </div>

            {{-- MONTH NAVIGATION --}}
            <div class="month-nav">
                <a href="{{ request()->fullUrlWithQuery(['month' => $prevDate->month, 'year' => $prevDate->year]) }}" title="Previous month">
                    <i class="fas fa-chevron-left"></i>
                </a>

                <span class="label">{{ $monthDate->format('M Y') }}</span>

                @if ($nextLocked)
                    <span class="disabled"><i class="fas fa-chevron-right"></i></span>
                @else
                    <a href="{{ request()->fullUrlWithQuery(['month' => $nextDate->month, 'year' => $nextDate->year]) }}" title="Next month">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @endif
            </div>

            @if ($employee)
                <a href="{{ $exportUrl }}" class="btn-att indigo">
                    <i class="fas fa-download"></i> Export CSV
                </a>
            @endif

        </div>

        {{-- FILTERS --}}
        <form method="GET" class="filter-bar">

            <div>
                <label>Month</label>
                <select name="month" class="form-select" onchange="this.form.submit()">
                    @foreach (range(1, 12) as $m)
                        <option value="{{ $m }}" {{ (int) $month === $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Year</label>
                <select name="year" class="form-select" onchange="this.form.submit()">
                    @foreach (range(now()->year, now()->year - 5) as $y)
                        <option value="{{ $y }}" {{ (int) $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Status</label>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="present" {{ $currentStatus === 'present' ? 'selected' : '' }}>Present</option>
                    <option value="late" {{ $currentStatus === 'late' ? 'selected' : '' }}>Late</option>
                    <option value="absent" {{ $currentStatus === 'absent' ? 'selected' : '' }}>Absent</option>
                    <option value="on_leave" {{ $currentStatus === 'on_leave' ? 'selected' : '' }}>Leave</option>
                    <option value="half_day" {{ $currentStatus === 'half_day' ? 'selected' : '' }}>Half Day</option>
                    <option value="early_out" {{ $currentStatus === 'early_out' ? 'selected' : '' }}>Early Out</option>
                    <option value="short_leave" {{ $currentStatus === 'short_leave' ? 'selected' : '' }}>Short Leave</option>
                </select>
            </div>

            <div class="filter-actions">
                <a href="{{ url()->current() }}" class="btn-att slate">Reset</a>
            </div>

        </form>

        {{-- STATUS CHIPS --}}
        <div class="chip-row">
            @foreach ($chips as $key => $chip)
                <a
                    href="{{ request()->fullUrlWithQuery(['status' => $key ?: null]) }}"
                    class="chip {{ $currentStatus === (string) $key ? 'active' : '' }}"
                >
                    {{ $chip['label'] }} <b>{{ $chip['count'] }}</b>
                </a>
            @endforeach
        </div>

        {{-- TABLE --}}
        @if (!$employee)

            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-user-slash"></i></div>
                <p>No evening/night attendance records found for this employee.</p>
            </div>

        @elseif ($attendances->isEmpty())

            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-calendar-times"></i></div>
                <p>No attendance records found for the selected filters.</p>
            </div>

        @else

            <div class="table-responsive-wrap">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Shift</th>
                            <th>Punch In</th>
                            <th>Punch Out</th>
                            <th>Total Hours</th>
                            <th>Source</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($attendances as $i => $a)

                            @php
                                $st = strtoupper($a['status'] ?? '');

                                $statusClass = match ($st) {
                                    'PRESENT'                                  => 'status-present',
                                    'LATE', 'LATE_EARLY_OUT'                   => 'status-late',
                                    'ABSENT'                                   => 'status-absent',
                                    'ON_LEAVE', 'SHORT_LEAVE'                  => 'status-leave',
                                    'HALF_DAY', '1ST_HALF_DAY', '2ND_HALF_DAY' => 'status-halfday',
                                    default                                    => 'status-neutral',
                                };

                                $statusLabel = $st !== ''
                                    ? ucwords(strtolower(str_replace('_', ' ', $st)))
                                    : '—';

                                $dateText = !empty($a['date'])
                                    ? \Carbon\Carbon::parse($a['date'])->format('d M Y')
                                    : '—';
                            @endphp

                            <tr>

                                <td data-label="#" class="mobile-hide">{{ $i + 1 }}</td>

                                <td data-label="Date" class="mobile-full">
                                    <span class="date-main">{{ $dateText }}</span>
                                    <span class="date-sub">{{ $a['display_weekday'] ?? '' }}</span>
                                </td>

                                <td data-label="Shift">
                                    @if (!empty($a['shift']))
                                        <span class="shift-name">{{ $a['shift']['shift_name'] ?? '-' }}</span>
                                        <span class="shift-time">
                                            {{ $a['shift']['start_time'] ?? '' }} - {{ $a['shift']['end_time'] ?? '' }}
                                        </span>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td data-label="Punch In">{{ $a['display_check_in'] ?: '—' }}</td>
                                <td data-label="Punch Out">{{ $a['display_check_out'] ?: '—' }}</td>
                                <td data-label="Total Hours">{{ $a['display_hours'] ?: '—' }}</td>

                                <td data-label="Source">
                                    <span class="s-pill source-pill">{{ $a['source'] ?? '-' }}</span>
                                </td>

                                <td data-label="Status">
                                    <span class="s-pill {{ $statusClass }}">{{ $statusLabel }}</span>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

        <div class="panel-footer">
            <a href="{{ $backUrl }}" class="btn-att slate">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

    </div>

</div>

@endsection