@extends('admin.layouts.app')

@section('title', 'Employee Attendance')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Helper Closures
    |--------------------------------------------------------------------------
    */

    $textKeys = [
        'name', 'title', 'label', 'value', 'text', 'display', 'time', 'datetime',
        'date', 'shift_name', 'company_name', 'employee_name', 'code', 'status',
    ];

    /* Safely convert arrays / objects / scalars to a string (prevents htmlspecialchars array errors). */
    $safeText = function ($value, $default = '-') use (&$safeText, $textKeys) {
        if ($value === null || $value === '') {
            return $default;
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }

        if (is_array($value)) {
            foreach ($textKeys as $key) {
                if (array_key_exists($key, $value)) {
                    $result = $safeText($value[$key], null);

                    if ($result !== null && $result !== '') {
                        return $result;
                    }
                }
            }

            return $default;
        }

        if (is_object($value)) {
            foreach ($textKeys as $key) {
                try {
                    $property = data_get($value, $key);

                    if ($property !== null && $property !== '') {
                        $result = $safeText($property, null);

                        if ($result !== null && $result !== '') {
                            return $result;
                        }
                    }
                } catch (\Throwable $e) {
                    // Ignore invalid object properties.
                }
            }
        }

        return $default;
    };

    /* Return the first non-null value found under any of the given keys. */
    $pick = function ($row, array $keys) {
        foreach ($keys as $key) {
            $found = data_get($row, $key);

            if ($found !== null) {
                return $found;
            }
        }

        return null;
    };

    /* Safely convert number values. */
    $safeNumber = function ($value, $default = 0) {
        if (is_numeric($value)) {
            return (float) $value;
        }

        if (is_array($value)) {
            foreach (['value', 'count', 'total', 'number'] as $key) {
                if (isset($value[$key]) && is_numeric($value[$key])) {
                    return (float) $value[$key];
                }
            }
        }

        if (is_object($value)) {
            foreach (['value', 'count', 'total', 'number'] as $key) {
                try {
                    $item = data_get($value, $key);

                    if (is_numeric($item)) {
                        return (float) $item;
                    }
                } catch (\Throwable $e) {
                    // Ignore.
                }
            }
        }

        return $default;
    };

    /* Seconds -> HH:MM */
    $secondsToHM = function ($seconds) {
        $seconds = max(0, (int) $seconds);

        return sprintf('%02d:%02d', floor($seconds / 3600), floor(($seconds % 3600) / 60));
    };

    /* 3600 | "3600" | "01:30" | "01:30:00" | array | object -> seconds */
    $toSeconds = function ($value) use (&$toSeconds) {
        if ($value === null || $value === '') {
            return 0;
        }

        if (is_numeric($value)) {
            return (int) round((float) $value);
        }

        if (is_array($value) || is_object($value)) {
            foreach (['seconds', 'duration', 'total_seconds', 'value'] as $key) {
                try {
                    $item = data_get($value, $key);

                    if ($item !== null) {
                        return $toSeconds($item);
                    }
                } catch (\Throwable $e) {
                    // Ignore.
                }
            }

            return 0;
        }

        $value = trim((string) $value);

        if (preg_match('/^(\d+):(\d{1,2})(?::(\d{1,2}))?$/', $value, $m)) {
            return ((int) $m[1] * 3600) + ((int) $m[2] * 60) + (isset($m[3]) ? (int) $m[3] : 0);
        }

        return 0;
    };

    /* Punch in / out formatter -> "08:30 AM" or "-" */
    $punchKeys = ['display', 'time', 'value', 'datetime', 'date', 'check_in', 'check_out', 'punch_in', 'punch_out'];

    $formatPunchTime = function ($value) use ($safeText, $punchKeys, &$formatPunchTime) {
        if ($value === null || $value === '') {
            return '-';
        }

        if (is_numeric($value) && (float) $value <= 0) {
            return '-';
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('h:i A');
        }

        if (is_array($value) || is_object($value)) {
            foreach ($punchKeys as $key) {
                try {
                    $nested = data_get($value, $key);

                    if ($nested !== null && $nested !== '') {
                        $result = $formatPunchTime($nested);

                        if ($result !== '-') {
                            return $result;
                        }
                    }
                } catch (\Throwable $e) {
                    // Ignore invalid properties.
                }
            }

            return '-';
        }

        $value = trim((string) $value);

        if ($value === '') {
            return '-';
        }

        // 08:30 AM / 08:30:00 PM
        if (preg_match('/^(0?[1-9]|1[0-2]):[0-5][0-9](?::[0-5][0-9])?\s?(AM|PM)$/i', $value)) {
            try {
                return \Carbon\Carbon::parse($value)->format('h:i A');
            } catch (\Throwable $e) {
                return $value;
            }
        }

        // 08:30 / 08:30:00
        if (preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/', $value)) {
            try {
                return \Carbon\Carbon::createFromFormat(strlen($value) === 5 ? 'H:i' : 'H:i:s', $value)->format('h:i A');
            } catch (\Throwable $e) {
                return $value;
            }
        }

        try {
            return \Carbon\Carbon::parse($value)->format('h:i A');
        } catch (\Throwable $e) {
            return $safeText($value, '-');
        }
    };


    /*
    |--------------------------------------------------------------------------
    | Employee Information
    |--------------------------------------------------------------------------
    */

    $emp = $employee ?? [];

    $employeeId = $pick($emp, ['employee_id', 'id', 'employee.id']);

    $employeeName = $safeText($pick($emp, ['employee_name', 'name', 'full_name', 'employee.name']), 'Employee');
    $employeeCode = $safeText($pick($emp, ['employee_code', 'code', 'employee.code']), '-');
    $department   = $safeText($pick($emp, ['department', 'department_name', 'employee.department']), '-');
    $designation  = $safeText($pick($emp, ['designation', 'designation_name', 'employee.designation']), '-');
    $email        = $safeText($pick($emp, ['email', 'employee.email']), '-');
    $phone        = $safeText($pick($emp, ['phone', 'mobile', 'phone_number', 'employee.phone']), '-');


    /*
    |--------------------------------------------------------------------------
    | Month / Year
    |--------------------------------------------------------------------------
    */

    $currentMonth = now()->month;
    $currentYear  = now()->year;

    $selectedMonth = (int) ($month ?? request('month', $currentMonth));
    $selectedYear  = (int) ($year ?? request('year', $currentYear));

    if ($selectedMonth < 1 || $selectedMonth > 12) {
        $selectedMonth = $currentMonth;
    }

    if ($selectedYear < 2000 || $selectedYear > ($currentYear + 10)) {
        $selectedYear = $currentYear;
    }

    $monthStart    = \Carbon\Carbon::create($selectedYear, $selectedMonth, 1)->startOfMonth();
    $previousMonth = $monthStart->copy()->subMonth();
    $nextMonth     = $monthStart->copy()->addMonth();

    $isCurrentMonth = $selectedYear === $currentYear && $selectedMonth === $currentMonth;
    $canGoNext      = $nextMonth->lte(\Carbon\Carbon::create($currentYear, $currentMonth, 1));


    /*
    |--------------------------------------------------------------------------
    | Attendance Records (sorted by date)
    |--------------------------------------------------------------------------
    */

    $dateKeys     = ['date', 'attendance_date', 'work_date', 'punch_date'];
    $inKeys       = ['display_check_in', 'display_punch_in', 'check_in', 'punch_in', 'in_time', 'clock_in', 'checkIn', 'punchIn', 'punches.check_in', 'punches.punch_in', 'attendance.check_in', 'attendance.punch_in'];
    $outKeys      = ['display_check_out', 'display_punch_out', 'check_out', 'punch_out', 'out_time', 'clock_out', 'checkOut', 'punchOut', 'punches.check_out', 'punches.punch_out', 'attendance.check_out', 'attendance.punch_out'];
    $durationKeys = ['display_hours', 'total_hours', 'worked_hours', 'duration', 'total_seconds', 'worked_seconds', 'duration_seconds'];
    $statusKeys   = ['status', 'attendance_status', 'day_status'];

    $attendanceRows = collect($attendances ?? [])
        ->sortBy(function ($row) use ($pick, $safeText, $dateKeys) {
            $date = $pick($row, $dateKeys);

            if ($date === null || $date === '' || $date === 0 || $date === '0') {
                return 0;
            }

            $date = $safeText($date, '');

            try {
                return $date === '' ? 0 : \Carbon\Carbon::parse($date)->timestamp;
            } catch (\Throwable $e) {
                return 0;
            }
        })
        ->values();


    /*
    |--------------------------------------------------------------------------
    | Status Counts
    |--------------------------------------------------------------------------
    */

    $calculatedCounts = [
        'PRESENT' => 0, 'ABSENT' => 0, '1ST_HALF_DAY' => 0, '2ND_HALF_DAY' => 0,
        'ON_LEAVE' => 0, 'LATE' => 0, 'EARLY_OUT' => 0, 'SHORT_LEAVE' => 0,
        'LATE_EARLY_OUT' => 0, 'HOLIDAY' => 0, 'HALF_DAY' => 0, 'LEAVE' => 0,
    ];

    foreach ($attendanceRows as $attendance) {
        $status = strtoupper(trim($safeText($pick($attendance, $statusKeys) ?? '', '')));
        $status = preg_replace('/[\s-]+/', '_', $status);
        $normalizedStatus = str_replace('_', '', $status);

        $status = [
            'P'       => 'PRESENT',
            'A'       => 'ABSENT',
            'L'       => 'LEAVE',
            'LATEIN'  => 'LATE',
            'HALFDAY' => 'HALF_DAY',
            'HALF'    => 'HALF_DAY',
            'EARLY'   => 'EARLY_OUT',
        ][$normalizedStatus] ?? $status;

        if (array_key_exists($status, $calculatedCounts)) {
            $calculatedCounts[$status]++;
        }
    }

    $controllerStatusCounts = is_array($statusCounts ?? null) ? $statusCounts : [];

    $getStatusCount = function ($status) use ($controllerStatusCounts, $calculatedCounts, $safeNumber) {
        $key = strtoupper($status);

        if (array_key_exists($key, $controllerStatusCounts)) {
            return $safeNumber($controllerStatusCounts[$key]);
        }

        if (array_key_exists(strtolower($key), $controllerStatusCounts)) {
            return $safeNumber($controllerStatusCounts[strtolower($key)]);
        }

        return $calculatedCounts[$key] ?? 0;
    };

    $presentCount  = $getStatusCount('PRESENT');
    $lateCount     = $getStatusCount('LATE') + $getStatusCount('LATE_EARLY_OUT');
    $absentCount   = $getStatusCount('ABSENT');
    $leaveCount    = $getStatusCount('ON_LEAVE') + $getStatusCount('SHORT_LEAVE') + $getStatusCount('LEAVE');
    $halfDayCount  = $getStatusCount('1ST_HALF_DAY') + $getStatusCount('2ND_HALF_DAY') + $getStatusCount('HALF_DAY');
    $earlyOutCount = $getStatusCount('EARLY_OUT');
    $holidayCount  = $getStatusCount('HOLIDAY');


    /*
    |--------------------------------------------------------------------------
    | Total / Average Hours
    |--------------------------------------------------------------------------
    */

    $controllerTotalSeconds = 0;
    $controllerAverageSeconds = 0;

    if (isset($summary)) {
        $controllerTotalSeconds =
            $safeNumber(data_get($summary, 'total_seconds'))
            ?: $safeNumber(data_get($summary, 'total_work_seconds'))
            ?: $safeNumber(data_get($summary, 'worked_seconds'));

        $controllerAverageSeconds =
            $safeNumber(data_get($summary, 'average_seconds'))
            ?: $safeNumber(data_get($summary, 'avg_seconds'));
    }

    $calculatedTotalSeconds = 0;

    foreach ($attendanceRows as $attendance) {
        $duration = $pick($attendance, [
            'total_seconds', 'worked_seconds', 'duration_seconds', 'total_hours',
            'worked_hours', 'duration', 'display_hours',
        ]);

        $calculatedTotalSeconds += $toSeconds($duration);
    }

    $totalSeconds      = $controllerTotalSeconds > 0 ? $controllerTotalSeconds : $calculatedTotalSeconds;
    $totalHoursDisplay = $secondsToHM($totalSeconds);

    $allAttendanceCount = isset($allAttendanceCount)
        ? $safeNumber($allAttendanceCount)
        : $attendanceRows->count();

    $workingDays = $presentCount + $lateCount + $earlyOutCount + $halfDayCount;

    if ($controllerAverageSeconds > 0) {
        $averageSeconds = $controllerAverageSeconds;
    } elseif ($workingDays > 0) {
        $averageSeconds = (int) round($totalSeconds / $workingDays);
    } else {
        $averageSeconds = 0;
    }

    $averageHoursDisplay = $secondsToHM($averageSeconds);


    /*
    |--------------------------------------------------------------------------
    | Attendance Rate
    |--------------------------------------------------------------------------
    */

    $attendanceRate = null;

    if (isset($summary)) {
        $attendanceRate = data_get($summary, 'attendance_rate') ?? data_get($summary, 'rate');
    }

    if (!is_numeric($attendanceRate)) {
        $eligibleDays = $presentCount + $lateCount + $absentCount + $leaveCount + $earlyOutCount + $halfDayCount;

        $attendanceRate = $eligibleDays > 0
            ? (($presentCount + $lateCount + $earlyOutCount + ($halfDayCount * 0.5)) / $eligibleDays) * 100
            : 0;
    }

    $attendanceRate = min(100, max(0, (float) $attendanceRate));


    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

    $selectedStatus = request('status', '');

    $statusFilterOptions = [
        'present'        => ['statuses' => ['PRESENT'], 'label' => 'Present', 'class' => 'chip-present', 'icon' => 'fa-check-circle'],
        'absent'         => ['statuses' => ['ABSENT'], 'label' => 'Absent', 'class' => 'chip-absent', 'icon' => 'fa-times-circle'],
        'half_day'       => ['statuses' => ['1ST_HALF_DAY', '2ND_HALF_DAY', 'HALF_DAY'], 'label' => 'Half Day', 'class' => 'chip-halfday', 'icon' => 'fa-adjust'],
        'on_leave'       => ['statuses' => ['ON_LEAVE', 'LEAVE', 'L'], 'label' => 'On Leave', 'class' => 'chip-leave', 'icon' => 'fa-plane'],
        'late'           => ['statuses' => ['LATE'], 'label' => 'Late', 'class' => 'chip-late', 'icon' => 'fa-clock'],
        'early_out'      => ['statuses' => ['EARLY_OUT'], 'label' => 'Early Out', 'class' => 'chip-early', 'icon' => 'fa-running'],
        'late_early_out' => ['statuses' => ['LATE_EARLY_OUT'], 'label' => 'Late / Early Out', 'class' => 'chip-late', 'icon' => 'fa-clock'],
        'short_leave'    => ['statuses' => ['SHORT_LEAVE'], 'label' => 'Short Leave', 'class' => 'chip-leave', 'icon' => 'fa-plane'],
        'holiday'        => ['statuses' => ['HOLIDAY'], 'label' => 'Holiday', 'class' => 'chip-neutral', 'icon' => 'fa-calendar-day'],
    ];


    /*
    |--------------------------------------------------------------------------
    | Status Badge Meta
    |--------------------------------------------------------------------------
    */

    $getStatusMeta = function ($status) use ($safeText) {
        $label = $safeText($status, 'Unknown');

        $normalized = strtolower(str_replace(['-', '_', ' '], '', $label));

        $map = [
            'present'      => ['Present', 'status-present', 'fa-check-circle'],
            'p'            => ['Present', 'status-present', 'fa-check-circle'],
            'late'         => ['Late', 'status-late', 'fa-clock'],
            'latein'       => ['Late', 'status-late', 'fa-clock'],
            'absent'       => ['Absent', 'status-absent', 'fa-times-circle'],
            'a'            => ['Absent', 'status-absent', 'fa-times-circle'],
            'leave'        => ['On Leave', 'status-leave', 'fa-plane'],
            'l'            => ['On Leave', 'status-leave', 'fa-plane'],
            'onleave'      => ['On Leave', 'status-leave', 'fa-plane'],
            'shortleave'   => ['Short Leave', 'status-leave', 'fa-plane'],
            'halfday'      => ['Half Day', 'status-halfday', 'fa-adjust'],
            'half'         => ['Half Day', 'status-halfday', 'fa-adjust'],
            '1sthalfday'   => ['Half Day', 'status-halfday', 'fa-adjust'],
            '2ndhalfday'   => ['Half Day', 'status-halfday', 'fa-adjust'],
            'earlyout'     => ['Early Out', 'status-early', 'fa-running'],
            'early'        => ['Early Out', 'status-early', 'fa-running'],
            'lateearlyout' => ['Late / Early Out', 'status-late', 'fa-clock'],
            'holiday'      => ['Holiday', 'status-holiday', 'fa-calendar-day'],
        ];

        if (isset($map[$normalized])) {
            [$mapLabel, $mapClass, $mapIcon] = $map[$normalized];

            return ['label' => $mapLabel, 'class' => $mapClass, 'icon' => $mapIcon];
        }

        return ['label' => $label ?: 'Unknown', 'class' => 'status-neutral', 'icon' => 'fa-circle'];
    };


    /*
    |--------------------------------------------------------------------------
    | Prepare every row ONCE (used by both desktop table and mobile cards)
    |--------------------------------------------------------------------------
    */

    $preparedRows = $attendanceRows->map(function ($attendance) use (
        $pick, $safeText, $formatPunchTime, $secondsToHM, $toSeconds, $getStatusMeta,
        $dateKeys, $inKeys, $outKeys, $durationKeys, $statusKeys
    ) {
        $attendanceDate = $pick($attendance, $dateKeys);
        $dateObject = null;

        if ($attendanceDate) {
            try {
                $dateObject = \Carbon\Carbon::parse($safeText($attendanceDate));
            } catch (\Throwable $e) {
                $dateObject = null;
            }
        }

        $rowDuration = $pick($attendance, $durationKeys);

        if (is_numeric($rowDuration)) {
            $hoursDisplay = (float) $rowDuration > 0 ? $secondsToHM($toSeconds($rowDuration)) : '-';
        } else {
            $hoursDisplay = $safeText($rowDuration, '-');

            if (preg_match('/^\d+:\d{1,2}(?::\d{1,2})?$/', $hoursDisplay)) {
                $hoursDisplay = $secondsToHM($toSeconds($hoursDisplay));
            }
        }

        $rowId = $pick($attendance, ['id', 'attendance_id', 'row_id']);

        return [
            'dateRaw'  => $safeText($attendanceDate, '-'),
            'date'     => $dateObject,
            'shift'    => $safeText($pick($attendance, ['shift_name', 'shift', 'shift_title', 'shift.name']), '—'),
            'punchIn'  => $formatPunchTime($pick($attendance, $inKeys)),
            'punchOut' => $formatPunchTime($pick($attendance, $outKeys)),
            'hours'    => $hoursDisplay,
            'source'   => $safeText($pick($attendance, ['source', 'attendance_source', 'device', 'punch_source']), '—'),
            'status'   => $getStatusMeta($pick($attendance, $statusKeys) ?? ''),
            'rowId'    => (is_scalar($rowId) && (string) $rowId !== '') ? $rowId : null,
        ];
    });


    /*
    |--------------------------------------------------------------------------
    | Misc URLs
    |--------------------------------------------------------------------------
    */

    $exportUrl = is_scalar($employeeId) && (string) $employeeId !== ''
        ? route('employee.attendance.export', $employeeId)
        : null;

    $backUrl = session('user.role') === 'night-manager'
        ? route('night.employee.attandance')
        : route('employees.attendance');

    $rateRing = round($attendanceRate, 1);
@endphp


<style>

    /*
    |--------------------------------------------------------------------------
    | Page
    |--------------------------------------------------------------------------
    |
    | If your admin layout has a FIXED top navbar, set its height here so the
    | sticky header sits right below it (e.g. 70px).
    |
    */

    .attendance-page {
        --att-sticky-top: 0px;
        --att-bg: #f5f7fb;

        background: var(--att-bg);
        min-height: calc(100vh - 70px);
        padding: 0 18px 18px;
    }

    .attendance-container {
        max-width: 1600px;
        margin: 0 auto;
    }


    /*
    |--------------------------------------------------------------------------
    | STICKY ZONE  (employee header + summary cards)
    |--------------------------------------------------------------------------
    */

    .sticky-zone {
        position: sticky;
        top: var(--att-sticky-top);
        z-index: 40;
        margin: 0 -18px 16px;
        padding: 14px 18px 10px;
        background: rgba(245, 247, 251, .88);
        -webkit-backdrop-filter: blur(14px);
        backdrop-filter: blur(14px);
        transition: box-shadow .25s ease, padding .25s ease;
    }

    .sticky-zone.is-stuck {
        padding-top: 70px;
        padding-bottom: 8px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .10);
        border-bottom: 1px solid #e3e8f0;
    }

    .sticky-sentinel {
        height: 1px;
        margin-bottom: -1px;
        pointer-events: none;
    }


    /*
    |--------------------------------------------------------------------------
    | Employee Header
    |--------------------------------------------------------------------------
    */

    .employee-header {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        padding: 18px 22px;
        margin-bottom: 12px;
        color: #fff;
        background:
            radial-gradient(circle at 95% -10%, rgba(255,255,255,.22), transparent 38%),
            radial-gradient(circle at 0% 120%, rgba(56,189,248,.20), transparent 40%),
            linear-gradient(135deg, #1e1b4b 0%, #3730a3 50%, #4f46e5 100%);
        box-shadow: 0 12px 32px rgba(55, 48, 163, .25);
        transition: padding .25s ease, border-radius .25s ease, margin .25s ease;
    }

    .employee-header::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: -70px;
        bottom: -120px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        pointer-events: none;
    }

    .employee-header-inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .employee-profile {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
    }

    .employee-avatar {
        position: relative;
        width: 60px;
        height: 60px;
        min-width: 60px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        background: linear-gradient(145deg, rgba(255,255,255,.28), rgba(255,255,255,.08));
        border: 1px solid rgba(255,255,255,.28);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.25), 0 6px 16px rgba(15,23,42,.25);
        transition: all .25s ease;
    }

    .employee-avatar::after {
        content: "";
        position: absolute;
        right: -3px;
        bottom: -3px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #22c55e;
        border: 3px solid #3730a3;
    }

    .employee-info {
        min-width: 0;
    }

    .employee-name {
        margin: 0;
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.01em;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: font-size .25s ease;
    }

    .employee-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
        max-height: 80px;
        overflow: hidden;
        transition: max-height .25s ease, margin .25s ease, opacity .2s ease;
    }

    .employee-meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        color: rgba(255,255,255,.94);
        background: rgba(255,255,255,.14);
        border: 1px solid rgba(255,255,255,.14);
        backdrop-filter: blur(6px);
    }

    .employee-meta span i {
        font-size: 11px;
        opacity: .8;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .header-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 0 16px;
        border-radius: 11px;
        border: 1px solid rgba(255,255,255,.25);
        text-decoration: none;
        color: #fff;
        background: rgba(255,255,255,.14);
        font-size: 13px;
        font-weight: 700;
        transition: .2s ease;
    }

    .header-btn:hover {
        color: #fff;
        background: rgba(255,255,255,.26);
        transform: translateY(-1px);
    }

    /* Compact header while stuck */
    .sticky-zone.is-stuck .employee-header {
        padding: 9px 16px;
        border-radius: 14px;
        margin-bottom: 8px;
    }

    .sticky-zone.is-stuck .employee-avatar {
        width: 38px;
        height: 38px;
        min-width: 38px;
        border-radius: 12px;
        font-size: 16px;
    }

    .sticky-zone.is-stuck .employee-avatar::after {
        width: 10px;
        height: 10px;
        border-width: 2px;
    }

    .sticky-zone.is-stuck .employee-name {
        font-size: 16px;
    }

    .sticky-zone.is-stuck .employee-meta {
        max-height: 0;
        margin-top: 0;
        opacity: 0;
    }

    .sticky-zone.is-stuck .header-btn {
        min-height: 34px;
        padding: 0 13px;
    }


    /*
    |--------------------------------------------------------------------------
    | Summary Cards
    |--------------------------------------------------------------------------
    */

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 12px;
    }

    .summary-card {
        --card-a: #334155;
        --card-b: #64748b;

        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 16px;
        color: #fff;
        background: linear-gradient(135deg, var(--card-a), var(--card-b));
        box-shadow: 0 8px 20px -8px var(--card-a);
        transition: transform .2s ease, box-shadow .2s ease, padding .25s ease;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px -8px var(--card-a);
    }

    .summary-card::after {
        content: "";
        position: absolute;
        width: 90px;
        height: 90px;
        right: -30px;
        top: -40px;
        border-radius: 50%;
        background: rgba(255,255,255,.12);
        pointer-events: none;
    }

    .summary-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #fff;
        background: rgba(255,255,255,.2);
        border: 1px solid rgba(255,255,255,.22);
        transition: all .25s ease;
    }

    .summary-body {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .summary-label {
        color: rgba(255,255,255,.85);
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        white-space: nowrap;
    }

    .summary-value {
        color: #fff;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
        transition: font-size .25s ease;
    }

    .summary-value small {
        font-size: 14px;
        font-weight: 700;
        opacity: .75;
    }

    .summary-sub {
        margin-top: 2px;
        color: rgba(255,255,255,.82);
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        max-height: 20px;
        overflow: hidden;
        transition: max-height .25s ease, opacity .2s ease, margin .25s ease;
    }

    .summary-progress {
        height: 4px;
        margin-top: 6px;
        border-radius: 99px;
        background: rgba(255,255,255,.25);
        overflow: hidden;
        max-height: 4px;
        transition: max-height .25s ease, margin .25s ease, opacity .2s ease;
    }

    .summary-progress span {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: #fff;
    }

    .summary-present { --card-a: #047857; --card-b: #10b981; }
    .summary-late    { --card-a: #b45309; --card-b: #f59e0b; }
    .summary-absent  { --card-a: #be123c; --card-b: #f43f5e; }
    .summary-leave   { --card-a: #1d4ed8; --card-b: #60a5fa; }
    .summary-hours   { --card-a: #0f766e; --card-b: #14b8a6; }
    .summary-rate    { --card-a: #6d28d9; --card-b: #a78bfa; }

    /* Compact cards while stuck */
    .sticky-zone.is-stuck .summary-grid {
        gap: 8px;
    }

    .sticky-zone.is-stuck .summary-card {
        padding: 8px 12px;
        gap: 9px;
        border-radius: 12px;
    }

    .sticky-zone.is-stuck .summary-icon {
        width: 28px;
        height: 28px;
        min-width: 28px;
        border-radius: 9px;
        font-size: 12px;
    }

    .sticky-zone.is-stuck .summary-value {
        font-size: 18px;
    }

    .sticky-zone.is-stuck .summary-sub,
    .sticky-zone.is-stuck .summary-progress {
        max-height: 0;
        margin-top: 0;
        opacity: 0;
    }


    /*
    |--------------------------------------------------------------------------
    | Main Panel
    |--------------------------------------------------------------------------
    */

    .attendance-panel {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15,23,42,.06);
        overflow: hidden;
    }

    .panel-top {
        padding: 14px 18px;
        border-bottom: 1px solid #eef1f5;
    }

    .month-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 14px;
    }

    .month-title {
        margin: 0;
        color: #111827;
        font-size: 16px;
        font-weight: 800;
    }

    .month-subtitle {
        margin-top: 3px;
        color: #94a3b8;
        font-size: 12px;
    }

    .month-navigation {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .month-nav-btn {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        color: #475569;
        background: #fff;
        text-decoration: none;
        transition: .2s ease;
    }

    .month-nav-btn:hover {
        color: #4f46e5;
        border-color: #c7d2fe;
        background: #eef2ff;
    }

    .month-nav-btn.disabled {
        opacity: .4;
        pointer-events: none;
    }

    .today-badge {
        padding: 8px 11px;
        border-radius: 9px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 11px;
        font-weight: 800;
    }


    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

    .filters-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin: 0 -18px -14px;
        padding: 14px 18px;
        background: #fafbfc;
        border-top: 1px solid #e8edf3;
    }

    .filter-left {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .filter-label {
        color: #64748b;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .filter-select {
        min-width: 130px;
        height: 40px;
        padding: 0 34px 0 11px;
        border: 1px solid #e8edf3;
        border-radius: 10px;
        color: #334155;
        background: #fff;
        font-size: 13px;
        font-weight: 600;
        outline: none;
    }

    .filter-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,.15);
    }

    .filter-btn,
    .reset-btn,
    .export-btn {
        height: 40px;
        padding: 0 13px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .filter-btn {
        border: 0;
        color: #fff;
        background: #4f46e5;
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    .filter-btn:hover {
        color: #fff;
        background: #4338ca;
    }

    .reset-btn {
        color: #64748b;
        border: 1px solid #e2e8f0;
        background: #fff;
    }

    .reset-btn:hover {
        color: #334155;
        background: #f8fafc;
    }

    .export-btn {
        color: #047857;
        border: 1px solid #a7f3d0;
        background: #ecfdf5;
    }

    .export-btn:hover {
        color: #047857;
        background: #d1fae5;
    }


    /*
    |--------------------------------------------------------------------------
    | Status Chips
    |--------------------------------------------------------------------------
    */

    .status-filters {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 18px;
        border-bottom: 1px solid #eef1f5;
        overflow-x: auto;
    }

    .status-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 32px;
        padding: 5px 12px;
        border: 1px solid #e8edf3;
        border-radius: 50px;
        background: #fff;
        text-decoration: none;
        white-space: nowrap;
        font-size: 12px;
        font-weight: 800;
        transition: .2s ease;
    }

    .status-chip strong { font-weight: 900; }
    .status-chip:hover  { transform: translateY(-1px); }

    .chip-present { color: #15803d; background: #f0fdf4; border-color: #bbf7d0; }
    .chip-late    { color: #c2410c; background: #fff7ed; border-color: #fed7aa; }
    .chip-absent  { color: #be123c; background: #fff1f2; border-color: #fecdd3; }
    .chip-leave   { color: #b45309; background: #fffbeb; border-color: #fde68a; }
    .chip-halfday { color: #1d4ed8; background: #eff6ff; border-color: #bfdbfe; }
    .chip-early   { color: #7c3aed; background: #f5f3ff; border-color: #ddd6fe; }
    .chip-neutral { color: #475569; background: #fff;    border-color: #e8edf3; }

    .status-chip.active {
        color: #fff;
        background: #0f172a;
        border-color: #0f172a;
        box-shadow: none;
    }


    /*
    |--------------------------------------------------------------------------
    | Table
    |--------------------------------------------------------------------------
    */

    .table-wrap {
        overflow-x: auto;
    }

    .attendance-table {
        width: 100%;
        min-width: 820px;
        border-collapse: collapse;
    }

    .attendance-table thead th {
        padding: 11px 16px;
        text-align: left;
        background: #f8fafc;
        border-bottom: 1px solid #eef1f5;
        color: #64748b;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
        white-space: nowrap;
    }

    .attendance-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f3f6;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
    }

    .attendance-table tbody tr {
        transition: .15s ease;
    }

    .attendance-table tbody tr:hover {
        background: #f8fafc;
    }

    .row-number  { color: #94a3b8; font-weight: 700; }
    .date-main   { color: #1e293b; font-weight: 800; }
    .date-day    { margin-top: 2px; color: #94a3b8; font-size: 10px; }
    .shift-name  { display: inline-flex; align-items: center; gap: 5px; color: #475569; font-weight: 700; }
    .time-value  { color: #1e293b; font-weight: 800; white-space: nowrap; }
    .time-empty  { color: #cbd5e1; font-weight: 700; }
    .hours-value { color: #2563eb; font-weight: 800; white-space: nowrap; }
    .source-text { color: #64748b; font-size: 11px; font-weight: 700; }

    .icon-in  { color: #16a34a; margin-right: 5px; }
    .icon-out { color: #e11d48; margin-right: 5px; }


    /*
    |--------------------------------------------------------------------------
    | Status Badges
    |--------------------------------------------------------------------------
    */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        min-height: 25px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-present { color: #15803d; background: #dcfce7; }
    .status-late    { color: #c2410c; background: #ffedd5; }
    .status-absent  { color: #be123c; background: #ffe4e6; }
    .status-leave   { color: #b45309; background: #fef3c7; }
    .status-halfday { color: #1d4ed8; background: #dbeafe; }
    .status-early   { color: #7c3aed; background: #ede9fe; }
    .status-holiday { color: #0369a1; background: #e0f2fe; }
    .status-neutral { color: #475569; background: #f1f5f9; }


    /*
    |--------------------------------------------------------------------------
    | Edit Button
    |--------------------------------------------------------------------------
    */

    .edit-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        color: #4f46e5;
        background: #eef2ff;
        text-decoration: none;
        transition: .2s ease;
    }

    .edit-btn:hover {
        color: #fff;
        background: #4f46e5;
    }


    /*
    |--------------------------------------------------------------------------
    | Empty State
    |--------------------------------------------------------------------------
    */

    .empty-state {
        padding: 60px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 22px;
    }

    .empty-title {
        margin-bottom: 5px;
        color: #1e293b;
        font-size: 15px;
        font-weight: 800;
    }

    .empty-text {
        color: #94a3b8;
        font-size: 12px;
    }


    /*
    |--------------------------------------------------------------------------
    | Mobile Attendance Cards
    |--------------------------------------------------------------------------
    */

    .mobile-attendance {
        display: none;
    }

    .mobile-card {
        padding: 12px 13px;
        border-bottom: 1px solid #eef1f5;
    }

    .mobile-card:last-child {
        border-bottom: 0;
    }

    .mobile-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .mobile-date { color: #111827; font-size: 14px; font-weight: 800; }
    .mobile-day  { margin-top: 3px; color: #94a3b8; font-size: 10px; }

    .mobile-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 8px;
    }

    .mobile-detail {
        padding: 7px 5px;
    }

    .mobile-label {
        margin-bottom: 4px;
        color: #94a3b8;
        font-size: 8.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .mobile-value {
        color: #334155;
        font-size: 12px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }


    /*
    |--------------------------------------------------------------------------
    | Responsive
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1250px) {
        .summary-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        /* 3 columns = 2 rows; keep the stuck bar short by hiding the 2nd row of detail */
        .sticky-zone.is-stuck .summary-label {
            font-size: 9px;
        }
    }

    @media (max-width: 768px) {

        .attendance-page {
            padding: 0 12px 14px;
        }

        .sticky-zone {
            margin: 0 -12px 12px;
            padding: 10px 12px 8px;
        }

        .employee-header {
            padding: 14px;
            border-radius: 16px;
            margin-bottom: 10px;
        }

        .employee-header-inner {
            align-items: center;
            gap: 10px;
        }

        .employee-avatar {
            width: 46px;
            height: 46px;
            min-width: 46px;
            border-radius: 14px;
            font-size: 19px;
        }

        .employee-name {
            font-size: 17px;
        }

        .employee-meta span {
            font-size: 11px;
            padding: 3px 9px;
        }

        /* Back button becomes an icon-only round button */
        .header-btn {
            width: 40px;
            min-height: 40px;
            padding: 0;
            font-size: 0;
            gap: 0;
            border-radius: 12px;
        }

        .header-btn i {
            font-size: 14px;
        }

        /* Summary cards become a swipeable strip (saves vertical space) */
        .summary-grid {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            scroll-snap-type: x proximity;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding-bottom: 2px;
        }

        .summary-grid::-webkit-scrollbar {
            display: none;
        }

        .summary-card {
            flex: 0 0 auto;
            min-width: 138px;
            padding: 10px 12px;
            gap: 9px;
            border-radius: 14px;
            scroll-snap-align: start;
        }

        .summary-icon {
            width: 32px;
            height: 32px;
            min-width: 32px;
            border-radius: 10px;
            font-size: 13px;
        }

        .summary-value {
            font-size: 20px;
        }

        .summary-sub,
        .summary-progress {
            display: none;
        }

        /* Stuck on mobile: only the slim header + strip */
        .sticky-zone.is-stuck .employee-header {
            padding: 8px 12px;
        }

        .sticky-zone.is-stuck .summary-card {
            padding: 6px 10px;
            min-width: 118px;
        }

        .sticky-zone.is-stuck .summary-label {
            font-size: 8.5px;
        }

        .sticky-zone.is-stuck .summary-value {
            font-size: 16px;
        }

        .sticky-zone.is-stuck .summary-icon {
            display: none;
        }

        .panel-top {
            padding: 12px;
        }

        .month-row {
            align-items: flex-start;
        }

        .filters-row {
            align-items: stretch;
            flex-direction: column;
            margin: 0 -12px -12px;
            padding: 12px;
        }

        .filter-left {
            width: 100%;
        }

        .filter-group {
            flex: 1;
        }

        .filter-select {
            width: 100%;
            min-width: 0;
        }

        .export-btn {
            width: 100%;
        }

        .status-filters {
            flex-wrap: nowrap;
            padding: 10px 12px;
        }

        .status-chip {
            flex: 0 0 auto;
        }

        .table-wrap {
            display: none;
        }

        .mobile-attendance {
            display: block;
        }
    }

    @media (max-width: 480px) {
        .month-navigation .today-badge {
            display: none;
        }
    }

</style>


<div class="attendance-page">

    <div class="attendance-container">

        {{-- Sentinel: when it scrolls out of view, the sticky zone shrinks --}}
        <div class="sticky-sentinel" id="stickySentinel"></div>


        {{-- ============================================================
             STICKY ZONE: EMPLOYEE HEADER + SUMMARY CARDS
        ============================================================= --}}

        <div class="sticky-zone" id="stickyZone">

            {{-- Employee header --}}
            <div class="employee-header">

                <div class="employee-header-inner">

                    <div class="employee-profile">

                        <div class="employee-avatar">
                            {{ strtoupper(mb_substr($employeeName, 0, 1)) }}
                        </div>

                        <div class="employee-info">

                            <h1 class="employee-name" title="{{ $employeeName }}">
                                {{ $employeeName }}
                            </h1>

                            <div class="employee-meta">

                                @if($employeeCode !== '-')
                                    <span><i class="fas fa-id-badge"></i> {{ $employeeCode }}</span>
                                @endif

                                @if($department !== '-')
                                    <span><i class="fas fa-building"></i> {{ $department }}</span>
                                @endif

                                @if($designation !== '-')
                                    <span><i class="fas fa-briefcase"></i> {{ $designation }}</span>
                                @endif

                                @if($email !== '-')
                                    <span><i class="fas fa-envelope"></i> {{ $email }}</span>
                                @endif

                                @if($phone !== '-')
                                    <span><i class="fas fa-phone"></i> {{ $phone }}</span>
                                @endif

                            </div>

                        </div>

                    </div>

                    <div class="header-actions">
                        <a href="{{ $backUrl }}" class="header-btn" title="Back">
                            <i class="fas fa-arrow-left"></i>
                            Back
                        </a>
                    </div>

                </div>

            </div>


            {{-- Summary cards --}}
            <div class="summary-grid">

                {{-- Present --}}
                <div class="summary-card summary-present">
                    <div class="summary-icon"><i class="fas fa-check"></i></div>
                    <div class="summary-body">
                        <div class="summary-label">Present Days</div>
                        <div class="summary-value">{{ number_format($presentCount) }}</div>
                        <div class="summary-sub">{{ $monthStart->format('F') }}</div>
                    </div>
                </div>

                {{-- Late --}}
                <div class="summary-card summary-late">
                    <div class="summary-icon"><i class="fas fa-clock"></i></div>
                    <div class="summary-body">
                        <div class="summary-label">Late</div>
                        <div class="summary-value">{{ number_format($lateCount) }}</div>
                        <div class="summary-sub">Early out: {{ number_format($earlyOutCount) }}</div>
                    </div>
                </div>

                {{-- Absent --}}
                <div class="summary-card summary-absent">
                    <div class="summary-icon"><i class="fas fa-times"></i></div>
                    <div class="summary-body">
                        <div class="summary-label">Absent</div>
                        <div class="summary-value">{{ number_format($absentCount) }}</div>
                        <div class="summary-sub">Holidays: {{ number_format($holidayCount) }}</div>
                    </div>
                </div>

                {{-- Leave / Half Day --}}
                <div class="summary-card summary-leave">
                    <div class="summary-icon"><i class="fas fa-calendar-minus"></i></div>
                    <div class="summary-body">
                        <div class="summary-label">Leave / Half Day</div>
                        <div class="summary-value">
                            {{ number_format($leaveCount) }}<small> / </small>{{ number_format($halfDayCount) }}
                        </div>
                        <div class="summary-sub">Leave &amp; half days</div>
                    </div>
                </div>

                {{-- Hours --}}
                <div class="summary-card summary-hours">
                    <div class="summary-icon"><i class="fas fa-business-time"></i></div>
                    <div class="summary-body">
                        <div class="summary-label">Total Hours</div>
                        <div class="summary-value">{{ $totalHoursDisplay }}</div>
                        <div class="summary-sub">Avg {{ $averageHoursDisplay }} / day</div>
                    </div>
                </div>

                {{-- Rate --}}
                <div class="summary-card summary-rate">
                    <div class="summary-icon"><i class="fas fa-chart-pie"></i></div>
                    <div class="summary-body">
                        <div class="summary-label">Attendance Rate</div>
                        <div class="summary-value">{{ number_format($attendanceRate, 1) }}%</div>
                        <div class="summary-progress"><span style="width: {{ $rateRing }}%"></span></div>
                    </div>
                </div>

            </div>

        </div>


        {{-- ============================================================
             MAIN ATTENDANCE PANEL
        ============================================================= --}}

        <div class="attendance-panel">

            {{-- Month + Filters --}}
            <div class="panel-top">

                <div class="month-row">

                    <div>
                        <h2 class="month-title">{{ $monthStart->format('F Y') }}</h2>
                        <div class="month-subtitle">Employee attendance overview</div>
                    </div>

                    <div class="month-navigation">

                        <a
                            href="{{ request()->fullUrlWithQuery(['month' => $previousMonth->month, 'year' => $previousMonth->year]) }}"
                            class="month-nav-btn"
                            title="Previous month"
                        >
                            <i class="fas fa-chevron-left"></i>
                        </a>

                        <span class="today-badge">
                            {{ $isCurrentMonth ? 'Current Month' : $monthStart->format('M Y') }}
                        </span>

                        @if($canGoNext)
                            <a
                                href="{{ request()->fullUrlWithQuery(['month' => $nextMonth->month, 'year' => $nextMonth->year]) }}"
                                class="month-nav-btn"
                                title="Next month"
                            >
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        @else
                            <span class="month-nav-btn disabled" title="Future month unavailable">
                                <i class="fas fa-chevron-right"></i>
                            </span>
                        @endif

                    </div>

                </div>


                <div class="filters-row">

                    <form method="GET" action="{{ url()->current() }}" class="filter-left">

                        <div class="filter-group">
                            <span class="filter-label">Month</span>
                            <select name="month" class="filter-select">
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="filter-group">
                            <span class="filter-label">Year</span>
                            <select name="year" class="filter-select">
                                @for($y = $currentYear - 3; $y <= $currentYear; $y++)
                                    <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="filter-group">
                            <span class="filter-label">Status</span>
                            <select name="status" class="filter-select">
                                <option value="">All Status</option>
                                @foreach($statusFilterOptions as $statusValue => $statusOption)
                                    <option value="{{ $statusValue }}" {{ $selectedStatus === $statusValue ? 'selected' : '' }}>
                                        {{ $statusOption['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="filter-btn">
                            <i class="fas fa-filter"></i>
                            Filter
                        </button>

                        <a href="{{ url()->current() }}" class="reset-btn">
                            <i class="fas fa-undo"></i>
                            Reset
                        </a>

                    </form>

                    @if($exportUrl)
                        <a
                            href="{{ $exportUrl }}?month={{ $selectedMonth }}&year={{ $selectedYear }}"
                            class="export-btn"
                        >
                            <i class="fas fa-file-csv"></i>
                            Export CSV
                        </a>
                    @endif

                </div>

            </div>


            {{-- Status chips --}}
            <div class="status-filters">

                <a
                    href="{{ request()->fullUrlWithQuery(['status' => null]) }}"
                    class="status-chip chip-neutral {{ $selectedStatus === '' ? 'active' : '' }}"
                >
                    <i class="fas fa-list"></i>
                    All
                    <strong>{{ number_format($allAttendanceCount) }}</strong>
                </a>

                @foreach($statusFilterOptions as $statusValue => $statusOption)
                    <a
                        href="{{ request()->fullUrlWithQuery(['status' => $statusValue]) }}"
                        class="status-chip {{ $statusOption['class'] }} {{ $selectedStatus === $statusValue ? 'active' : '' }}"
                    >
                        <i class="fas {{ $statusOption['icon'] }}"></i>
                        {{ $statusOption['label'] }}
                        <strong>{{ number_format(array_sum(array_map($getStatusCount, $statusOption['statuses']))) }}</strong>
                    </a>
                @endforeach

            </div>


            @if($preparedRows->count())

                {{-- ====================== DESKTOP TABLE ====================== --}}
                <div class="table-wrap">

                    <table class="attendance-table">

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
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($preparedRows as $index => $row)

                                <tr>

                                    <td><span class="row-number">{{ $index + 1 }}</span></td>

                                    <td>
                                        @if($row['date'])
                                            <div class="date-main">{{ $row['date']->format('d M Y') }}</div>
                                            <div class="date-day">{{ $row['date']->format('l') }}</div>
                                        @else
                                            <div class="date-main">{{ $row['dateRaw'] }}</div>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="shift-name">
                                            <i class="fas fa-business-time"></i>
                                            {{ $row['shift'] }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($row['punchIn'] !== '-')
                                            <span class="time-value">
                                                <i class="fas fa-sign-in-alt icon-in"></i>{{ $row['punchIn'] }}
                                            </span>
                                        @else
                                            <span class="time-empty">—</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($row['punchOut'] !== '-')
                                            <span class="time-value">
                                                <i class="fas fa-sign-out-alt icon-out"></i>{{ $row['punchOut'] }}
                                            </span>
                                        @else
                                            <span class="time-empty">—</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($row['hours'] !== '-')
                                            <span class="hours-value">{{ $row['hours'] }}</span>
                                        @else
                                            <span class="time-empty">—</span>
                                        @endif
                                    </td>

                                    <td><span class="source-text">{{ $row['source'] }}</span></td>

                                    <td>
                                        <span class="status-badge {{ $row['status']['class'] }}">
                                            <i class="fas {{ $row['status']['icon'] }}"></i>
                                            {{ $row['status']['label'] }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($row['rowId'])
                                            <a
                                                href="{{ route('edit.employee.attendance', $row['rowId']) }}"
                                                class="edit-btn"
                                                title="Edit attendance"
                                            >
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @else
                                            <span class="time-empty">—</span>
                                        @endif
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- ======================= MOBILE CARDS ======================= --}}
                <div class="mobile-attendance">

                    @foreach($preparedRows as $row)

                        <div class="mobile-card">

                            <div class="mobile-card-top">

                                <div>
                                    <div class="mobile-date">
                                        {{ $row['date'] ? $row['date']->format('d M Y') : $row['dateRaw'] }}
                                    </div>

                                    @if($row['date'])
                                        <div class="mobile-day">{{ $row['date']->format('l') }}</div>
                                    @endif
                                </div>

                                <span class="status-badge {{ $row['status']['class'] }}">
                                    <i class="fas {{ $row['status']['icon'] }}"></i>
                                    {{ $row['status']['label'] }}
                                </span>

                            </div>

                            <div class="mobile-details">

                                <div class="mobile-detail">
                                    <div class="mobile-label">Shift</div>
                                    <div class="mobile-value">{{ $row['shift'] }}</div>
                                </div>

                                <div class="mobile-detail">
                                    <div class="mobile-label">Source</div>
                                    <div class="mobile-value">{{ $row['source'] }}</div>
                                </div>

                                <div class="mobile-detail">
                                    <div class="mobile-label">Punch In</div>
                                    <div class="mobile-value">
                                        @if($row['punchIn'] !== '-')
                                            <i class="fas fa-sign-in-alt" style="color:#16a34a;"></i>
                                            {{ $row['punchIn'] }}
                                        @else
                                            —
                                        @endif
                                    </div>
                                </div>

                                <div class="mobile-detail">
                                    <div class="mobile-label">Punch Out</div>
                                    <div class="mobile-value">
                                        @if($row['punchOut'] !== '-')
                                            <i class="fas fa-sign-out-alt" style="color:#e11d48;"></i>
                                            {{ $row['punchOut'] }}
                                        @else
                                            —
                                        @endif
                                    </div>
                                </div>

                                <div class="mobile-detail">
                                    <div class="mobile-label">Total Hours</div>
                                    <div class="mobile-value">{{ $row['hours'] }}</div>
                                </div>

                                <div class="mobile-detail">
                                    <div class="mobile-label">Action</div>
                                    <div class="mobile-value">
                                        @if($row['rowId'])
                                            <a href="{{ route('edit.employee.attendance', $row['rowId']) }}" class="edit-btn">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @else
                                            —
                                        @endif
                                    </div>
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty-state">

                    <div class="empty-icon">
                        <i class="fas fa-calendar-times"></i>
                    </div>

                    <div class="empty-title">No attendance records found</div>

                    <div class="empty-text">
                        There are no attendance records for {{ $monthStart->format('F Y') }}.
                    </div>

                </div>

            @endif

        </div>

    </div>

</div>


<script>
    /*
     * Shrinks the sticky header + summary cards once the page is scrolled.
     */
    (function () {
        var zone     = document.getElementById('stickyZone');
        var sentinel = document.getElementById('stickySentinel');

        if (!zone || !sentinel) {
            return;
        }

        // Use the same offset as the CSS variable (fixed navbar height, if any).
        var offset = parseInt(
            getComputedStyle(zone).getPropertyValue('--att-sticky-top') ||
            getComputedStyle(document.querySelector('.attendance-page')).getPropertyValue('--att-sticky-top'),
            10
        ) || 0;

        if ('IntersectionObserver' in window) {
            // The scroll container might not be the window (admin layouts often scroll an inner div).
            new IntersectionObserver(function (entries) {
                zone.classList.toggle('is-stuck', !entries[0].isIntersecting);
            }, { rootMargin: '-' + (offset + 1) + 'px 0px 0px 0px', threshold: 0 }).observe(sentinel);
        } else {
            window.addEventListener('scroll', function () {
                zone.classList.toggle('is-stuck', window.scrollY > 10);
            }, { passive: true });
        }
    })();
</script>

@endsection