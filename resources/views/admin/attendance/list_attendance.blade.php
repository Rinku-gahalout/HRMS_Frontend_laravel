@extends('admin.layouts.app')

@section('title', 'Attendance')
@section('page-title', 'Attendance Tracking')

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

    /* ───────── HEADER ───────── */

    .attendance-page .att-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .attendance-page .att-heading h1 {
        margin: 0;
        color: var(--dash-text);
        font-size: clamp(22px, 3vw, 30px);
        font-weight: 800;
        letter-spacing: -0.03em;
    }

    .attendance-page .att-heading p { margin: 5px 0 0; color: var(--dash-muted); font-size: 14px; }

    .attendance-page .att-cards { display: flex; gap: 12px; flex-wrap: wrap; }

    .attendance-page .att-count {
        position: relative;
        min-width: 170px;
        padding: 16px 22px;
        overflow: hidden;
        border-radius: var(--radius);
        color: #fff;
        box-shadow: var(--shadow);
    }

    .attendance-page .att-count.teal   { background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); }
    .attendance-page .att-count.indigo { background: linear-gradient(135deg, #3730a3 0%, #6366f1 100%); }
    .attendance-page .att-count.amber  { background: linear-gradient(135deg, #b45309 0%, #f59e0b 100%); }

    .attendance-page .att-count::after {
        content: "";
        position: absolute;
        width: 110px;
        height: 110px;
        right: -35px;
        bottom: -45px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
    }

    .attendance-page .att-count h2 {
        margin: 0;
        font-size: 32px;
        font-weight: 800;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }

    .attendance-page .att-count h2.is-text { font-size: 22px; line-height: 1.25; }

    .attendance-page .att-count p {
        margin: 3px 0 0;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        color: rgba(255, 255, 255, 0.85);
    }

    .attendance-page .att-count small {
        display: block;
        margin-top: 2px;
        font-size: 11px;
        color: rgba(255, 255, 255, 0.8);
    }

    /* ───────── PANEL ───────── */

    .attendance-page .dash-panel {
        border: 1px solid var(--dash-border);
        border-radius: var(--radius);
        background: var(--dash-card);
        box-shadow: var(--shadow);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .attendance-page .panel-header {
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid var(--dash-border);
        flex-wrap: wrap;
    }

    .attendance-page .ph-icon {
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

    .attendance-page .panel-title { flex: 1; min-width: 0; }
    .attendance-page .panel-title h3 { margin: 0; font-size: 16px; font-weight: 750; color: var(--dash-text); }
    .attendance-page .panel-title p { margin: 3px 0 0; font-size: 12px; color: #94a3b8; }

    .attendance-page .panel-actions { display: flex; gap: 8px; flex-wrap: wrap; }

    /* ───────── VIEW TOGGLE ───────── */

    .attendance-page .view-toggle {
        display: inline-flex;
        padding: 3px;
        border-radius: 12px;
        background: #f1f5f9;
    }

    .attendance-page .view-toggle button {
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

    .attendance-page .view-toggle button.active {
        background: #fff;
        color: #0d9488;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);
    }

    /* ───────── FILTERS ───────── */

    .attendance-page .filter-bar {
        padding: 16px 18px;
        display: grid;
        grid-template-columns: minmax(220px, 2fr) repeat(4, minmax(120px, 1fr)) auto;
        gap: 10px;
        align-items: center;
        background: #fafbfc;
        border-bottom: 1px solid var(--dash-border);
    }

    .attendance-page .filter-bar .form-control,
    .attendance-page .filter-bar .form-select {
        height: 40px;
        border-radius: 10px;
        border: 1px solid var(--dash-border);
        font-size: 13px;
        box-shadow: none;
    }

    .attendance-page .filter-bar .form-control:focus,
    .attendance-page .filter-bar .form-select:focus {
        border-color: #14b8a6;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.15);
    }

    .attendance-page .filter-actions { display: flex; gap: 8px; }

    .attendance-page .is-hidden { display: none !important; }

    .attendance-page .btn-att {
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

    .attendance-page .btn-att:hover { opacity: 0.9; transform: translateY(-1px); }
    .attendance-page .btn-att.teal   { background: #0d9488; }
    .attendance-page .btn-att.slate  { background: #64748b; }
    .attendance-page .btn-att.indigo { background: #4f46e5; }

    .attendance-page .btn-att.sm { height: 32px; padding: 0 12px; font-size: 11px; border-radius: 8px; }

    /* ───────── STATUS CHIPS ───────── */

    .attendance-page .chip-row {
        padding: 12px 18px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        border-bottom: 1px solid var(--dash-border);
    }

    .attendance-page .chip {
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

    .attendance-page .chip:hover { border-color: #14b8a6; }

    .attendance-page .chip b {
        min-width: 22px;
        padding: 1px 7px;
        border-radius: 50px;
        background: #f1f5f9;
        font-size: 11px;
        text-align: center;
    }

    .attendance-page .chip.active { background: #0f172a; border-color: #0f172a; color: #fff !important; }
    .attendance-page .chip.active b { background: rgba(255, 255, 255, 0.2); color: #fff; }

    /* ───────── TABLE ───────── */

    .attendance-page .table-responsive-wrap { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }

    .attendance-page .data-table {
        width: 100%;
        min-width: 1000px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13.5px;
    }

    .attendance-page .data-table thead th {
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

    .attendance-page .data-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        vertical-align: middle;
        white-space: nowrap;
    }

    .attendance-page .data-table tbody tr:last-child td { border-bottom: none; }
    .attendance-page .data-table tbody tr:hover td { background: #f8fafc; }

    .attendance-page .emp-link { color: #0f172a; font-weight: 700; text-decoration: none; }
    .attendance-page .emp-link:hover { color: #0d9488; }

    .attendance-page .shift-name { color: #0f172a; font-weight: 650; }
    .attendance-page .shift-time { display: block; margin-top: 2px; color: #94a3b8; font-size: 11px; }

    .attendance-page .num-cell { font-variant-numeric: tabular-nums; font-weight: 700; color: #0f172a; }
    .attendance-page .num-zero { color: #cbd5e1; font-weight: 600; }

    /* ───────── PILLS ───────── */

    .attendance-page .s-pill {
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

    .attendance-page .status-present     { background: #dcfce7; color: #166534; }
    .attendance-page .status-absent      { background: #ffe4e6; color: #be123c; }
    .attendance-page .status-leave       { background: #fef3c7; color: #92400e; }
    .attendance-page .status-short-leave { background: #fae8ff; color: #a21caf; }
    .attendance-page .status-halfday     { background: #dbeafe; color: #1d4ed8; }
    .attendance-page .status-late        { background: #ffedd5; color: #c2410c; }
    .attendance-page .status-early-out   { background: #fef9c3; color: #a16207; }
    .attendance-page .status-late-early  { background: #fee2e2; color: #b91c1c; }
    .attendance-page .status-holiday     { background: #e0e7ff; color: #4338ca; }
    .attendance-page .status-neutral     { background: #f1f5f9; color: #475569; }
    .attendance-page .source-pill        { background: #f1f5f9; color: #475569; text-transform: capitalize; }

    /* ───────── PAGINATION ───────── */

    .attendance-page .panel-footer {
        padding: 12px 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        background: #fafbfc;
        border-top: 1px solid var(--dash-border);
    }

    .attendance-page .panel-footer .pagination { margin: 0; }
    .attendance-page .panel-footer .page-item.active .page-link { background: #0d9488; border-color: #0d9488; color: #fff; }
    .attendance-page .panel-footer .page-link { color: #0f766e; font-size: 13px; }
    .attendance-page .panel-footer .page-item.disabled .page-link { color: #94a3b8; }

    /* ───────── EMPTY ───────── */

    .attendance-page .empty-state {
        min-height: 180px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 30px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .attendance-page .empty-state-icon {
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

    .attendance-page .empty-state p { margin: 0; font-size: 14px; }

    /* ───────── RESPONSIVE ───────── */

    @media (max-width: 1200px) {
        .attendance-page .filter-bar { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .attendance-page .filter-bar .search-field,
        .attendance-page .filter-actions { grid-column: 1 / -1; }
    }

    @media (max-width: 768px) {

        .attendance-page .att-top { gap: 12px; }
        .attendance-page .att-cards { width: 100%; }
        .attendance-page .att-count { flex: 1 1 calc(50% - 12px); min-width: 0; padding: 14px 16px; }
        .attendance-page .att-count h2 { font-size: 26px; }
        .attendance-page .att-count h2.is-text { font-size: 17px; }

        .attendance-page .panel-actions { width: 100%; }
        .attendance-page .panel-actions .btn-att { flex: 1; }

        .attendance-page .filter-bar { grid-template-columns: repeat(2, minmax(0, 1fr)); padding: 12px; }
        .attendance-page .filter-actions .btn-att { flex: 1; }

        .attendance-page .chip-row { padding: 10px 12px; flex-wrap: nowrap; overflow-x: auto; }
        .attendance-page .chip { flex: 0 0 auto; }

        .attendance-page .dash-panel { border-radius: 19px; }

        .attendance-page .table-responsive-wrap { overflow: visible; }

        .attendance-page .data-table,
        .attendance-page .data-table tbody { display: block; width: 100%; min-width: 0; }

        .attendance-page .data-table thead { display: none; }

        .attendance-page .data-table tbody tr {
            display: grid;
            grid-template-columns: 1fr 1fr;
            padding: 12px 13px;
            border-bottom: 1px solid #eef2f7;
        }

        .attendance-page .data-table tbody tr:last-child { border-bottom: none; }
        .attendance-page .data-table tbody tr:hover td { background: transparent; }

        .attendance-page .data-table tbody td {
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

        .attendance-page .data-table tbody td[data-label]::before {
            content: attr(data-label);
            margin-bottom: 3px;
            color: #94a3b8;
            font-size: 8.5px;
            line-height: 1;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .attendance-page .data-table tbody td.mobile-full { grid-column: 1 / -1; }
        .attendance-page .data-table tbody td.mobile-hide { display: none; }
        .attendance-page .data-table tbody td.mobile-full .btn-att { width: 100%; }
    }
</style>
@endpush


@section('content')

@php
    use Carbon\Carbon;

    if (!function_exists('secondsToHM')) {
        function secondsToHM($seconds)
        {
            if ($seconds === null) {
                return '00:00:00';
            }

            return gmdate('H:i:s', $seconds);
        }
    }

    // ── Controller variables (with safe defaults) ──
    $mode           = $mode ?? 'date';
    $isMonthly      = $mode === 'month';
    $presentCount   = $presentCount ?? 0;
    $totalRecords   = $totalRecords ?? 0;
    $query          = $query ?? '';
    $shift          = $shift ?? '';
    $status         = $status ?? '';
    $date           = $date ?? now()->format('Y-m-d');
    $month          = (int) ($month ?? now()->month);
    $year           = (int) ($year ?? now()->year);
    $attendances    = $attendances ?? collect();
    $monthlySummary = $monthlySummary ?? collect();

    $monthLabel = Carbon::create($year, $month, 1)->format('F Y');
    $dateLabel  = Carbon::parse($date)->format('d M Y');

    // ── Status counts for the chips (uses $statusCounts if the controller passes it) ──
    if (!isset($statusCounts)) {
        $statusCounts = [];

        if ($isMonthly) {
            foreach ($monthlySummary as $row) {
                foreach (($row['counts'] ?? []) as $key => $val) {
                    $statusCounts[$key] = ($statusCounts[$key] ?? 0) + (int) $val;
                }
            }
        } else {
            foreach ($attendances as $row) {
                $key = strtoupper($row['status'] ?? '');
                if ($key !== '') {
                    $statusCounts[$key] = ($statusCounts[$key] ?? 0) + 1;
                }
            }
        }
    }

    $chips = [
        ''            => ['label' => 'All',         'count' => $isMonthly ? $totalRecords : array_sum($statusCounts)],
        'present'     => ['label' => 'Present',     'count' => $statusCounts['PRESENT'] ?? 0],
        'late'        => ['label' => 'Late',        'count' => $statusCounts['LATE'] ?? 0],
        'absent'      => ['label' => 'Absent',      'count' => $statusCounts['ABSENT'] ?? 0],
        'on_leave'    => ['label' => 'On Leave',    'count' => $statusCounts['ON_LEAVE'] ?? 0],
        'early_out'   => ['label' => 'Early Out',   'count' => $statusCounts['EARLY_OUT'] ?? 0],
        'short_leave' => ['label' => 'Short Leave', 'count' => $statusCounts['SHORT_LEAVE'] ?? 0],
    ];

    // Export links
    $dailyExportUrl  = route('employees.attendance.export.daily', ['date' => $isMonthly ? now()->format('Y-m-d') : $date]);
    $matrixExportUrl = route('employees.attendance.export.matrix', ['month' => $month, 'year' => $year]);

    // Helper: render a number, dimmed when zero
    $zero = fn ($n) => $n > 0
        ? '<span class="num-cell">' . $n . '</span>'
        : '<span class="num-zero">0</span>';
@endphp

<div class="attendance-page">

    {{-- ═════════════ HEADER + STAT CARDS ═════════════ --}}
    <div class="att-top">

        <div class="att-heading">
            <h1>Attendance Tracking</h1>
            <p>{{ $isMonthly ? 'Monthly summary for ' . $monthLabel : 'Daily attendance for ' . $dateLabel }}</p>
        </div>

        <div class="att-cards">

            <div class="att-count teal">
                <h2>{{ $presentCount }}</h2>
                <p>{{ $isMonthly ? 'Present Days' : 'Employees Present' }}</p>
            </div>

            <div class="att-count indigo">
                <h2>{{ $totalRecords }}</h2>
                <p>{{ $isMonthly ? 'Employees' : 'Records Found' }}</p>
            </div>

            <div class="att-count amber">
                <h2 class="is-text">{{ $isMonthly ? $monthLabel : $dateLabel }}</h2>
                <p>Viewing</p>
                <small>{{ $isMonthly ? 'Whole month' : Carbon::parse($date)->format('l') }}</small>
            </div>

        </div>

    </div>

    <div class="dash-panel">

        {{-- ═════════════ PANEL HEADER ═════════════ --}}
        <div class="panel-header">

            <span class="ph-icon"><i class="fas fa-clock"></i></span>

            <div class="panel-title">
                <h3>{{ $isMonthly ? 'Monthly Summary' : 'Attendance Records' }}</h3>
                <p>{{ $totalRecords }} {{ $isMonthly ? 'employee' . ($totalRecords == 1 ? '' : 's') : 'record' . ($totalRecords == 1 ? '' : 's') }} found</p>
            </div>

            <div class="view-toggle" id="viewToggle">
                <button type="button" data-view="date" class="{{ !$isMonthly ? 'active' : '' }}">Daily</button>
                <button type="button" data-view="month" class="{{ $isMonthly ? 'active' : '' }}">Monthly</button>
            </div>

            <div class="panel-actions">
                <a href="{{ $dailyExportUrl }}" class="btn-att teal">
                    <i class="fas fa-file-csv"></i> Export Today's Attendance
                </a>
                <a href="{{ $matrixExportUrl }}" class="btn-att indigo">
                    <i class="fas fa-calendar-check"></i> Full Month (Day-wise)
                </a>
            </div>

        </div>

        {{-- ═════════════ FILTERS ═════════════ --}}
        <form action="{{ route('employees.attendance') }}" method="GET" class="filter-bar" id="filterForm">

            <input
                type="search"
                name="query"
                value="{{ $query }}"
                placeholder="Search employee, company, date..."
                class="form-control search-field"
            />

            {{-- DAILY: single date (disabled in month mode so it is not submitted) --}}
            <input
                type="date"
                name="date"
                id="dateInput"
                value="{{ $isMonthly ? '' : $date }}"
                class="form-control js-daily-field {{ $isMonthly ? 'is-hidden' : '' }}"
                {{ $isMonthly ? 'disabled' : '' }}
                onchange="this.form.submit()"
            />

            {{-- MONTHLY: month + year (disabled in date mode so they are not submitted) --}}
            <select
                name="month"
                id="monthSelect"
                class="form-select js-monthly-field {{ !$isMonthly ? 'is-hidden' : '' }}"
                {{ !$isMonthly ? 'disabled' : '' }}
                onchange="this.form.submit()"
            >
                @foreach (range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $month === $m ? 'selected' : '' }}>
                        {{ Carbon::create()->month($m)->format('F') }}
                    </option>
                @endforeach
            </select>

            <select
                name="year"
                id="yearSelect"
                class="form-select js-monthly-field {{ !$isMonthly ? 'is-hidden' : '' }}"
                {{ !$isMonthly ? 'disabled' : '' }}
                onchange="this.form.submit()"
            >
                @foreach (range(now()->year, now()->year - 5) as $y)
                    <option value="{{ $y }}" {{ $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>

            {{-- Shift: "flexible" = employee has no shift assigned --}}
            <select name="shift" class="form-select" onchange="this.form.submit()">
                <option value=""         {{ $shift === ''         ? 'selected' : '' }}>All Shifts</option>
                <option value="day"      {{ $shift === 'day'      ? 'selected' : '' }}>Day Shift</option>
                <option value="eve"      {{ $shift === 'eve'      ? 'selected' : '' }}>Evening Shift</option>
                <option value="night"    {{ $shift === 'night'    ? 'selected' : '' }}>Night Shift</option>
                <option value="flexible" {{ $shift === 'flexible' ? 'selected' : '' }}>Flexible (No Shift)</option>
            </select>

            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="present"        {{ $status == 'present'        ? 'selected' : '' }}>Present</option>
                <option value="absent"         {{ $status == 'absent'         ? 'selected' : '' }}>Absent</option>
                <option value="late"           {{ $status == 'late'           ? 'selected' : '' }}>Late</option>
                <option value="early_out"      {{ $status == 'early_out'      ? 'selected' : '' }}>Early Out</option>
                <option value="late_early_out" {{ $status == 'late_early_out' ? 'selected' : '' }}>Late + Early Out</option>
                <option value="on_leave"       {{ $status == 'on_leave'       ? 'selected' : '' }}>On Leave</option>
                <option value="short_leave"    {{ $status == 'short_leave'    ? 'selected' : '' }}>Short Leave</option>
                <option value="1st_half_day"   {{ $status == '1st_half_day'   ? 'selected' : '' }}>1st Half Day</option>
                <option value="2nd_half_day"   {{ $status == '2nd_half_day'   ? 'selected' : '' }}>2nd Half Day</option>
                <option value="holiday"        {{ $status == 'holiday'        ? 'selected' : '' }}>Holiday</option>
            </select>

            <div class="filter-actions">
                <button type="submit" class="btn-att teal"><i class="fas fa-search"></i> Search</button>
                <a href="{{ route('employees.attendance') }}" class="btn-att slate">Reset</a>
            </div>

        </form>

        {{-- ═════════════ STATUS CHIPS ═════════════ --}}
        <div class="chip-row">
            @foreach ($chips as $key => $chip)
                <a
                    href="{{ request()->fullUrlWithQuery(['status' => $key ?: null, 'page' => null]) }}"
                    class="chip {{ (string) $status === (string) $key ? 'active' : '' }}"
                >
                    {{ $chip['label'] }} <b>{{ $chip['count'] }}</b>
                </a>
            @endforeach
        </div>

        {{-- ═════════════ TABLES ═════════════ --}}

        @if ($isMonthly)

            {{-- ───────── MONTH MODE: one summary row per employee ───────── --}}
            @if ($monthlySummary->isEmpty())

                <div class="empty-state">
                    <div class="empty-state-icon"><i class="fas fa-calendar-xmark"></i></div>
                    <p>No attendance records found for {{ $monthLabel }}</p>
                </div>

            @else

                <div class="table-responsive-wrap">
                    <table class="data-table" id="attendance-table">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Code</th>
                                <th>Company</th>
                                <th>Shift</th>
                                <th>Present</th>
                                <th>Absent</th>
                                <th>Late</th>
                                <th>Early Out</th>
                                <th>Half Day</th>
                                <th>Short Leave</th>
                                <th>On Leave</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($monthlySummary as $index => $row)

                                @php
                                    $c        = $row['counts'];
                                    $halfDay  = ($c['1ST_HALF_DAY'] ?? 0) + ($c['2ND_HALF_DAY'] ?? 0);
                                    $late     = ($c['LATE'] ?? 0) + ($c['LATE_EARLY_OUT'] ?? 0);
                                    $earlyOut = ($c['EARLY_OUT'] ?? 0) + ($c['LATE_EARLY_OUT'] ?? 0);

                                    $employeeUrl = !empty($row['employee_id'])
                                        ? route('employee.attendance', $row['employee_id']) . '?month=' . $month . '&year=' . $year
                                        : null;
                                @endphp

                                <tr>
                                    <td data-label="#" class="mobile-hide">{{ $index + 1 }}</td>

                                    <td data-label="Employee" class="mobile-full">
                                        @if ($employeeUrl && !empty($row['employee_name']))
                                            <a href="{{ $employeeUrl }}" class="emp-link">{{ $row['employee_name'] }}</a>
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td data-label="Code">{{ $row['employee_code'] ?? '—' }}</td>
                                    <td data-label="Company">{{ $row['company_name'] ?? '—' }}</td>

                                    <td data-label="Shift">
                                        @if (!empty($row['shift']))
                                            <span class="shift-name">{{ $row['shift']['shift_name'] ?? '-' }}</span>
                                        @else
                                            <span class="text-muted">Flexible</span>
                                        @endif
                                    </td>

                                    <td data-label="Present">{!! $zero($c['PRESENT'] ?? 0) !!}</td>
                                    <td data-label="Absent">{!! $zero($c['ABSENT'] ?? 0) !!}</td>
                                    <td data-label="Late">{!! $zero($late) !!}</td>
                                    <td data-label="Early Out">{!! $zero($earlyOut) !!}</td>
                                    <td data-label="Half Day">{!! $zero($halfDay) !!}</td>
                                    <td data-label="Short Leave">{!! $zero($c['SHORT_LEAVE'] ?? 0) !!}</td>
                                    <td data-label="On Leave">{!! $zero($c['ON_LEAVE'] ?? 0) !!}</td>

                                    <td data-label="Action" class="mobile-full">
                                        @if ($employeeUrl)
                                            <a href="{{ $employeeUrl }}" class="btn-att teal sm">
                                                <i class="fas fa-list"></i> View Days
                                            </a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

            @endif

        @else

            {{-- ───────── DATE MODE: one row per attendance record ───────── --}}
            @if ($attendances->isEmpty())

                <div class="empty-state">
                    <div class="empty-state-icon"><i class="fas fa-calendar-xmark"></i></div>
                    <p>No attendance records found for the selected filters.</p>
                </div>

            @else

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
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody id="attendanceBody">
                            @foreach ($attendances as $index => $a)

                                @php
                                    $st = strtoupper($a['status'] ?? '');

                                    $statusClass = match ($st) {
                                        'PRESENT'                    => 'status-present',
                                        'ABSENT'                     => 'status-absent',
                                        'LATE'                       => 'status-late',
                                        'EARLY_OUT'                  => 'status-early-out',
                                        'LATE_EARLY_OUT'             => 'status-late-early',
                                        'ON_LEAVE'                   => 'status-leave',
                                        'SHORT_LEAVE'                => 'status-short-leave',
                                        '1ST_HALF_DAY', '2ND_HALF_DAY', 'HALF_DAY' => 'status-halfday',
                                        'HOLIDAY'                    => 'status-holiday',
                                        default                      => 'status-neutral',
                                    };

                                    $statusLabel = $st !== ''
                                        ? ucwords(strtolower(str_replace('_', ' ', $st)))
                                        : '—';

                                    $employeeUrl = !empty($a['employee_id'])
                                        ? route('employee.attendance', $a['employee_id'])
                                        : null;
                                @endphp

                                <tr>
                                    <td data-label="#" class="mobile-hide">{{ $index + 1 }}</td>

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
                                            <span class="text-muted">Flexible</span>
                                        @endif
                                    </td>

                                    <td data-label="Date">{{ !empty($a['date']) ? Carbon::parse($a['date'])->format('d-m-Y') : '—' }}</td>
                                    <td data-label="Punch In">{{ !empty($a['check_in']) ? Carbon::parse($a['check_in'])->format('h:i A') : '—' }}</td>
                                    <td data-label="Punch Out">{{ !empty($a['check_out']) ? Carbon::parse($a['check_out'])->format('h:i A') : '—' }}</td>
                                    <td data-label="Total Hours">{{ $a['total_hours'] ?? secondsToHM($a['duration_seconds'] ?? 0) }}</td>

                                    <td data-label="Source">
                                        <span class="s-pill source-pill">{{ $a['source'] ?? '-' }}</span>
                                    </td>

                                    <td data-label="Status">
                                        <span class="s-pill {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </td>

                                    <td data-label="Action" class="mobile-full">
                                        @if (!empty($a['id']))
                                            <a href="{{ route('edit.employee.attendance', $a['id']) }}" class="btn-att teal sm">
                                                <i class="fas fa-pen"></i> Edit
                                            </a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

                {{-- PAGINATION (client-side, 20 rows per page) --}}
                <div class="panel-footer" id="paginationFooter">
                    <small class="text-muted" id="paginationInfo"></small>
                    <nav aria-label="Attendance pagination">
                        <ul class="pagination justify-content-center flex-wrap" id="paginationControls"></ul>
                    </nav>
                </div>

            @endif

        @endif

    </div>{{-- /dash-panel --}}

</div>{{-- /attendance-page --}}

<script>
    // ───────────────────────────────────────────────────────────
    // Daily / Monthly toggle
    // The controller decides the mode by which params arrive:
    //   • `date`          → daily mode
    //   • `month`+`year`  → monthly mode
    // So we enable only the relevant inputs before submitting
    // (disabled inputs are not sent in a GET form).
    // ───────────────────────────────────────────────────────────
    (function () {
        const form   = document.getElementById('filterForm');
        const toggle = document.getElementById('viewToggle');
        if (!form || !toggle) return;

        const dateInput = document.getElementById('dateInput');
        const monthSel  = document.getElementById('monthSelect');
        const yearSel   = document.getElementById('yearSelect');

        const currentMode = '{{ $mode }}';

        toggle.querySelectorAll('button').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const view = btn.dataset.view;
                if (view === currentMode) return;

                toggle.querySelectorAll('button').forEach(function (b) {
                    b.classList.toggle('active', b === btn);
                });

                if (view === 'month') {
                    if (dateInput) { dateInput.value = ''; dateInput.disabled = true; }
                    if (monthSel)  monthSel.disabled = false;
                    if (yearSel)   yearSel.disabled  = false;
                } else {
                    if (dateInput) {
                        dateInput.disabled = false;
                        if (!dateInput.value) dateInput.value = '{{ now()->format('Y-m-d') }}';
                    }
                    if (monthSel) monthSel.disabled = true;
                    if (yearSel)  yearSel.disabled  = true;
                }

                form.submit();
            });
        });
    })();

    // ───────────────────────────────────────────────────────────
    // Client-side pagination (date mode only)
    // ───────────────────────────────────────────────────────────
    (function () {
        const body = document.getElementById('attendanceBody');
        if (!body) return;

        const PER_PAGE = 20;
        const allRows  = Array.from(body.querySelectorAll('tr'));
        let currentPage = 1;

        const totalPages = () => Math.ceil(allRows.length / PER_PAGE);

        window.showPage = function (page) {
            const pages = totalPages();
            if (pages === 0) return;

            page = Math.max(1, Math.min(page, pages));
            currentPage = page;

            const start = (page - 1) * PER_PAGE;
            const end   = start + PER_PAGE;

            allRows.forEach(function (row, i) {
                row.style.display = (i >= start && i < end) ? '' : 'none';
            });

            const from  = allRows.length === 0 ? 0 : start + 1;
            const to    = Math.min(end, allRows.length);
            const info  = document.getElementById('paginationInfo');
            if (info) {
                info.innerHTML = 'Showing <strong>' + from + '–' + to + '</strong> of <strong>' + allRows.length + '</strong> records';
            }

            renderControls();
        };

        function renderControls() {
            const ul = document.getElementById('paginationControls');
            if (!ul) return;

            const tp = totalPages();
            ul.innerHTML = '';
            if (tp <= 1) return;

            const item = function (label, page, opts) {
                opts = opts || {};
                const cls = 'page-item' + (opts.active ? ' active' : '') + (opts.disabled ? ' disabled' : '');
                return '<li class="' + cls + '"><a class="page-link" href="#" onclick="showPage(' + page + '); return false;">' + label + '</a></li>';
            };

            const gap = '<li class="page-item disabled"><span class="page-link">…</span></li>';

            let html = item('«', currentPage - 1, { disabled: currentPage === 1 });

            let start = Math.max(1, currentPage - 2);
            let end   = Math.min(tp, start + 4);
            if (end - start < 4) start = Math.max(1, end - 4);

            if (start > 1) {
                html += item('1', 1);
                if (start > 2) html += gap;
            }

            for (let i = start; i <= end; i++) {
                html += item(i, i, { active: i === currentPage });
            }

            if (end < tp) {
                if (end < tp - 1) html += gap;
                html += item(tp, tp);
            }

            html += item('»', currentPage + 1, { disabled: currentPage === tp });

            ul.innerHTML = html;
        }

        if (allRows.length > 0) window.showPage(1);
    })();
</script>

@endsection