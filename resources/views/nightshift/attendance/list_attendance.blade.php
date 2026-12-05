@extends('admin.layouts.app')

@section('title', 'Night Shift Attendance')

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

    .attendance-page {
        width: 100%;
        max-width: 1800px;
        margin: 0 auto;
        padding-bottom: 30px;
    }

    /* HEADER */

    .att-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .att-heading h1 {
        margin: 0;
        color: var(--dash-text);
        font-size: clamp(22px, 3vw, 30px);
        font-weight: 800;
        letter-spacing: -0.03em;
    }

    .att-heading p { margin: 5px 0 0; color: var(--dash-muted); font-size: 14px; }

    .att-cards { display: flex; gap: 12px; flex-wrap: wrap; }

    .att-count {
        position: relative;
        min-width: 170px;
        padding: 16px 22px;
        overflow: hidden;
        border-radius: var(--radius);
        color: #fff;
        box-shadow: var(--shadow);
    }

    .att-count.teal   { background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); }
    .att-count.indigo { background: linear-gradient(135deg, #3730a3 0%, #6366f1 100%); }

    .att-count::after {
        content: "";
        position: absolute;
        width: 110px;
        height: 110px;
        right: -35px;
        bottom: -45px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
    }

    .att-count h2 {
        margin: 0;
        font-size: 32px;
        font-weight: 800;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }

    .att-count p {
        margin: 3px 0 0;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        color: rgba(255, 255, 255, 0.85);
    }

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
        border-bottom: 1px solid var(--dash-border);
        flex-wrap: wrap;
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
        background: linear-gradient(135deg, #0f766e, #14b8a6);
    }

    .panel-title { flex: 1; min-width: 0; }
    .panel-title h3 { margin: 0; font-size: 16px; font-weight: 750; color: var(--dash-text); }
    .panel-title p { margin: 3px 0 0; font-size: 12px; color: #94a3b8; }

    /* VIEW TOGGLE */

    .view-toggle {
        display: inline-flex;
        padding: 3px;
        border-radius: 12px;
        background: #f1f5f9;
    }

    .view-toggle button {
        height: 34px;
        padding: 0 16px;
        border: 0;
        border-radius: 9px;
        background: transparent;
        color: #64748b;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .view-toggle button.active {
        background: #fff;
        color: #0d9488;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);
    }

    /* FILTERS */

    .filter-bar {
        padding: 16px 18px;
        display: grid;
        grid-template-columns: minmax(220px, 2fr) repeat(4, minmax(120px, 1fr)) auto;
        gap: 10px;
        align-items: center;
        background: #fafbfc;
        border-bottom: 1px solid var(--dash-border);
    }

    .filter-bar .form-control,
    .filter-bar .form-select {
        height: 40px;
        border-radius: 10px;
        border: 1px solid var(--dash-border);
        font-size: 13px;
        box-shadow: none;
    }

    .filter-bar .form-control:focus,
    .filter-bar .form-select:focus {
        border-color: #14b8a6;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.15);
    }

    .filter-actions { display: flex; gap: 8px; }

    .is-hidden { display: none !important; }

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
    .btn-att.teal   { background: #0d9488; }
    .btn-att.slate  { background: #64748b; }
    .btn-att.indigo { background: #4f46e5; }

    /* STATUS CHIPS */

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

    .chip:hover { border-color: #14b8a6; }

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
        min-width: 1000px;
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

    .emp-link { color: #0f172a; font-weight: 700; text-decoration: none; }
    .emp-link:hover { color: #0d9488; }

    .shift-name { color: #0f172a; font-weight: 650; }
    .shift-time { display: block; margin-top: 2px; color: #94a3b8; font-size: 11px; }

    .num-cell { font-variant-numeric: tabular-nums; font-weight: 700; color: #0f172a; }
    .num-zero { color: #cbd5e1; font-weight: 600; }

    /* PILLS */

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

    /* PAGINATION */

    .panel-footer {
        padding: 12px 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        background: #fafbfc;
        border-top: 1px solid var(--dash-border);
    }

    .panel-footer .pagination { margin: 0; }
    .panel-footer .page-item.active .page-link { background: #0d9488; border-color: #0d9488; color: #fff; }
    .panel-footer .page-link { color: #0f766e; font-size: 13px; }
    .panel-footer .page-item.disabled .page-link { color: #94a3b8; }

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
        .filter-bar { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .filter-bar .search-field,
        .filter-actions { grid-column: 1 / -1; }
    }

    @media (max-width: 768px) {

        .att-top { gap: 12px; }
        .att-cards { width: 100%; }
        .att-count { flex: 1; min-width: 0; padding: 14px 16px; }
        .att-count h2 { font-size: 26px; }

        .filter-bar { grid-template-columns: repeat(2, minmax(0, 1fr)); padding: 12px; }
        .filter-actions .btn-att { flex: 1; }

        .chip-row { padding: 10px 12px; flex-wrap: nowrap; overflow-x: auto; }
        .chip { flex: 0 0 auto; }

        .dash-panel { border-radius: 19px; }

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
    $mode           = $mode ?? 'daily';
    $isMonthly      = $mode === 'monthly';
    $presentCount   = $presentCount ?? 0;
    $totalRecords   = $totalRecords ?? 0;
    $statusCounts   = $statusCounts ?? [];
    $isNight        = session('user.role') === 'night-manager';

    $currentStatus  = request('status', '');
    $currentShift   = request('shift', 'evening');

    $monthLabel     = \Carbon\Carbon::create($year ?? now()->year, $month ?? now()->month, 1)->format('F Y');
    $dateLabel      = \Carbon\Carbon::parse($date ?? now())->format('d M Y');

    $halfDayCount   = ($statusCounts['HALF_DAY'] ?? 0)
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

    $exportUrl = request()->fullUrlWithQuery(['export' => 'csv', 'page' => null]);

    $currentPage = $paginator->currentPage();
    $lastPage    = $paginator->lastPage();
    $winStart    = max($currentPage - 2, 1);
    $winEnd      = min($currentPage + 2, $lastPage);

    $zero = fn ($n) => $n > 0
        ? '<span class="num-cell">' . $n . '</span>'
        : '<span class="num-zero">0</span>';
@endphp

<div class="attendance-page">

    {{-- HEADER --}}
    <div class="att-top">

        <div class="att-heading">
            <h1>Evening &amp; Night Shift Attendance</h1>
            <p>
                {{ $isMonthly ? 'Monthly summary for ' . $monthLabel : 'Daily attendance for ' . $dateLabel }}
            </p>
        </div>

        <div class="att-cards">

            <div class="att-count teal">
                <h2>{{ $presentCount }}</h2>
                <p>{{ $isMonthly ? 'Present Days' : 'Employees Present' }}</p>
            </div>

            <div class="att-count indigo">
                <h2>{{ $totalRecords }}</h2>
                <p>{{ $isMonthly ? 'Employees' : 'Records' }}</p>
            </div>

        </div>

    </div>

    <div class="dash-panel">

        {{-- PANEL HEADER --}}
        <div class="panel-header">

            <span class="ph-icon"><i class="fas fa-user-check"></i></span>

            <div class="panel-title">
                <h3>{{ $isMonthly ? 'Monthly Summary' : 'Attendance Records' }}</h3>
                <p>{{ $totalRecords }} {{ $isMonthly ? 'employee(s)' : 'record(s)' }} found</p>
            </div>

            <div class="view-toggle" id="viewToggle">
                <button type="button" data-view="daily" class="{{ !$isMonthly ? 'active' : '' }}">Daily</button>
                <button type="button" data-view="monthly" class="{{ $isMonthly ? 'active' : '' }}">Monthly</button>
            </div>

            <a href="{{ $exportUrl }}" class="btn-att indigo">
                <i class="fas fa-download"></i> Export CSV
            </a>

        </div>

        {{-- FILTERS --}}
        <form action="{{ route('night.employee.attandance') }}" method="GET" class="filter-bar" id="filterForm">

            <input type="hidden" name="view" id="viewInput" value="{{ $mode }}">

            <input
                type="search"
                name="query"
                value="{{ request('query') }}"
                placeholder="Search employee, company, date..."
                class="form-control search-field"
            />

            {{-- DAILY: single date --}}
            <input
                type="date"
                name="date"
                value="{{ $date }}"
                max="{{ now()->format('Y-m-d') }}"
                class="form-control js-daily-field {{ $isMonthly ? 'is-hidden' : '' }}"
                onchange="this.form.submit()"
            />

            {{-- MONTHLY: month + year --}}
            <select name="month" class="form-select js-monthly-field {{ !$isMonthly ? 'is-hidden' : '' }}" onchange="this.form.submit()">
                @foreach (range(1, 12) as $m)
                    <option value="{{ $m }}" {{ (int) $month === $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                    </option>
                @endforeach
            </select>

            <select name="year" class="form-select js-monthly-field {{ !$isMonthly ? 'is-hidden' : '' }}" onchange="this.form.submit()">
                @foreach (range(now()->year, now()->year - 5) as $y)
                    <option value="{{ $y }}" {{ (int) $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>

            <select name="shift" class="form-select" onchange="this.form.submit()">
                <option value="evening" {{ $currentShift === 'evening' ? 'selected' : '' }}>Evening Shift</option>
                <option value="night" {{ $currentShift === 'night' ? 'selected' : '' }}>Night Shift</option>
                <option value="all" {{ $currentShift === 'all' ? 'selected' : '' }}>Evening + Night</option>
            </select>

            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="present" {{ $currentStatus === 'present' ? 'selected' : '' }}>Present</option>
                <option value="late" {{ $currentStatus === 'late' ? 'selected' : '' }}>Late</option>
                <option value="absent" {{ $currentStatus === 'absent' ? 'selected' : '' }}>Absent</option>
                <option value="on_leave" {{ $currentStatus === 'on_leave' ? 'selected' : '' }}>On Leave</option>
                <option value="half_day" {{ $currentStatus === 'half_day' ? 'selected' : '' }}>Half Day</option>
                <option value="early_out" {{ $currentStatus === 'early_out' ? 'selected' : '' }}>Early Out</option>
                <option value="short_leave" {{ $currentStatus === 'short_leave' ? 'selected' : '' }}>Short Leave</option>
            </select>

            <div class="filter-actions">
                <button type="submit" class="btn-att teal"><i class="fas fa-search"></i> Search</button>
                <a href="{{ route('night.employee.attandance') }}" class="btn-att slate">Reset</a>
            </div>

        </form>

        {{-- STATUS CHIPS --}}
        <div class="chip-row">
            @foreach ($chips as $key => $chip)
                <a
                    href="{{ request()->fullUrlWithQuery(['status' => $key ?: null, 'page' => null]) }}"
                    class="chip {{ $currentStatus === (string) $key ? 'active' : '' }}"
                >
                    {{ $chip['label'] }} <b>{{ $chip['count'] }}</b>
                </a>
            @endforeach
        </div>

        {{-- =================== TABLES =================== --}}

        @if ($totalRecords === 0)

            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-calendar-times"></i></div>
                <p>No evening/night attendance records found.</p>
            </div>

        @elseif ($isMonthly)

            {{-- MONTHLY SUMMARY --}}
            <div class="table-responsive-wrap">

                <table class="data-table" id="attendance-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Code</th>
                            <th>Company</th>
                            <th>Shift</th>
                            <th>Days Marked</th>
                            <th>Present</th>
                            <th>Late</th>
                            <th>Absent</th>
                            <th>On Leave</th>
                            <th>Half Day</th>
                            <th>Total Hours</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($monthlySummary as $index => $r)

                            @php
                                $employeeUrl = null;
                                if (!empty($r['employee_id'])) {
                                    $employeeUrl = $isNight
                                        ? route('night.employees.attandance', $r['employee_id'])
                                        : route('employee.attendance', $r['employee_id']);
                                }
                            @endphp

                            <tr>
                                <td data-label="#" class="mobile-hide">{{ $paginator->firstItem() + $index }}</td>

                                <td data-label="Employee" class="mobile-full">
                                    @if ($employeeUrl && !empty($r['employee_name']))
                                        <a href="{{ $employeeUrl }}" class="emp-link">{{ $r['employee_name'] }}</a>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td data-label="Code">{{ $r['employee_code'] ?? '—' }}</td>
                                <td data-label="Company">{{ $r['company_name'] ?? '—' }}</td>

                                <td data-label="Shift">
                                    @if (!empty($r['shift']))
                                        <span class="shift-name">{{ $r['shift']['shift_name'] ?? '-' }}</span>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td data-label="Days Marked"><span class="num-cell">{{ $r['days_marked'] }}</span></td>
                                <td data-label="Present">{!! $zero($r['counts']['PRESENT']) !!}</td>
                                <td data-label="Late">{!! $zero($r['counts']['LATE']) !!}</td>
                                <td data-label="Absent">{!! $zero($r['counts']['ABSENT']) !!}</td>
                                <td data-label="On Leave">{!! $zero($r['counts']['ON_LEAVE']) !!}</td>
                                <td data-label="Half Day">{!! $zero($r['half_days']) !!}</td>
                                <td data-label="Total Hours"><span class="num-cell">{{ $r['total_hours'] }}</span></td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            {{-- DAILY RECORDS --}}
            <div class="table-responsive-wrap">

                <table class="data-table" id="attendance-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Code</th>
                            <th>Company</th>
                            <th>Shift</th>
                            <th>Date</th>
                            <th>Punch In</th>
                            <th>Punch Out</th>
                            <th>Total Hours</th>
                            <th>Source</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($attendances as $index => $a)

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

                                $employeeUrl = null;
                                if (!empty($a['employee_id'])) {
                                    $employeeUrl = $isNight
                                        ? route('night.employees.attandance', $a['employee_id'])
                                        : route('employee.attendance', $a['employee_id']);
                                }
                            @endphp

                            <tr>
                                <td data-label="#" class="mobile-hide">{{ $paginator->firstItem() + $index }}</td>

                                <td data-label="Employee" class="mobile-full">
                                    @if ($employeeUrl && !empty($a['employee_name']))
                                        <a href="{{ $employeeUrl }}" class="emp-link">{{ $a['employee_name'] }}</a>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td data-label="Code">{{ $a['employee_code'] ?? '—' }}</td>
                                <td data-label="Company">{{ $a['company_name'] ?? '—' }}</td>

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

                                <td data-label="Date">{{ $a['display_date'] ?: '—' }}</td>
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

        {{-- PAGINATION --}}
        @if ($lastPage > 1)

            <div class="panel-footer">

                <small class="text-muted">
                    Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }}
                </small>

                <nav aria-label="Attendance pagination">
                    <ul class="pagination justify-content-center flex-wrap">

                        <li class="page-item {{ $currentPage <= 1 ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $currentPage > 1 ? $paginator->url($currentPage - 1) : '#' }}">&laquo;</a>
                        </li>

                        @if ($winStart > 1)
                            <li class="page-item"><a class="page-link" href="{{ $paginator->url(1) }}">1</a></li>
                            @if ($winStart > 2)
                                <li class="page-item disabled"><span class="page-link">&hellip;</span></li>
                            @endif
                        @endif

                        @for ($i = $winStart; $i <= $winEnd; $i++)
                            <li class="page-item {{ $i === $currentPage ? 'active' : '' }}">
                                <a class="page-link" href="{{ $paginator->url($i) }}">{{ $i }}</a>
                            </li>
                        @endfor

                        @if ($winEnd < $lastPage)
                            @if ($winEnd < $lastPage - 1)
                                <li class="page-item disabled"><span class="page-link">&hellip;</span></li>
                            @endif
                            <li class="page-item"><a class="page-link" href="{{ $paginator->url($lastPage) }}">{{ $lastPage }}</a></li>
                        @endif

                        <li class="page-item {{ $currentPage >= $lastPage ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $currentPage < $lastPage ? $paginator->url($currentPage + 1) : '#' }}">&raquo;</a>
                        </li>

                    </ul>
                </nav>

            </div>

        @endif

    </div>

</div>

<script>
    // Daily / Monthly toggle: switches the visible date fields, then reloads with the chosen view
    (function () {
        const form      = document.getElementById('filterForm');
        const viewInput = document.getElementById('viewInput');
        const toggle    = document.getElementById('viewToggle');

        if (!form || !viewInput || !toggle) return;

        toggle.querySelectorAll('button').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const view = btn.dataset.view;
                if (view === viewInput.value) return;

                viewInput.value = view;

                toggle.querySelectorAll('button').forEach(function (b) {
                    b.classList.toggle('active', b === btn);
                });

                form.querySelectorAll('.js-daily-field').forEach(function (el) {
                    el.classList.toggle('is-hidden', view === 'monthly');
                });

                form.querySelectorAll('.js-monthly-field').forEach(function (el) {
                    el.classList.toggle('is-hidden', view !== 'monthly');
                });

                form.submit();
            });
        });
    })();
</script>

@endsection