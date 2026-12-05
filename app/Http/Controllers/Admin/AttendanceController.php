<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class AttendanceController extends Controller
{

public function list_attendance(Request $request)
{
    $token = session('token');
    if (!$token) {
        return redirect()->route('admin.login')->with('error', 'Please login first.');
    }
    try {
        $response = Http::withToken($token)
            ->get(config('services.api.base_url') . '/api/attendance');
 
        if ($response->failed()) {
            return back()->with('error', 'Failed to fetch attendance data.');
        }
 
        $attendances  = collect($response->json());
        $today        = now()->format('Y-m-d');
        $currentMonth = now()->month;
        $currentYear  = now()->year;
 
        $query  = trim(strtolower($request->query('query', '')));
        $status = trim(strtolower($request->query('status', '')));
        $shift  = trim(strtolower($request->query('shift', '')));
 
        $attendances = $attendances
            ->groupBy(fn ($a) => ($a['employee_id'] ?? 'x') . '_' . ($a['date'] ?? 'x'))
            ->map(function ($group) {
                return $group->sortByDesc(function ($a) {
                    $completeness = (!empty($a['check_in']) ? 1 : 0) + (!empty($a['check_out']) ? 1 : 0);
                    $checkInTime  = !empty($a['check_in']) ? strtotime($a['check_in']) : 0;
                    return $completeness * 10000000000 + $checkInTime;
                })->first();
            })
            ->values();
 
        $hasDate        = $request->filled('date');
        $hasMonthOrYear = $request->filled('month') || $request->filled('year');
 
        if ($hasDate) {
            $mode = 'date';
            $date = $request->query('date');
        } elseif ($hasMonthOrYear) {
            $mode = 'month';
            $date = null;
        } else {
            $mode = 'date';
            $date = $today;
        }
 
        $month = $request->filled('month') ? (int) $request->query('month') : $currentMonth;
        $year  = $request->filled('year')  ? (int) $request->query('year')  : $currentYear;
 
        if ($mode === 'date') {
            $attendances = $attendances->filter(function ($a) use ($date) {
                return isset($a['date']) &&
                       \Carbon\Carbon::parse($a['date'])->format('Y-m-d') === $date;
            })->values();
        } else {
            $attendances = $attendances->filter(function ($a) use ($month, $year) {
                if (empty($a['date'])) return false;
                $d = \Carbon\Carbon::parse($a['date']);
                return $d->month === $month && $d->year === $year;
            })->values();
        }
 
        // ────────────────────────────────────────────────
        // Shift filter (UPDATED)
        // "flexible" is a special pseudo-shift meaning the
        // employee has no shift assigned at all (shift is
        // null/empty in the API payload). Everything else
        // falls back to the original name/code substring match.
        // ────────────────────────────────────────────────
        if (!empty($shift)) {
            if ($shift === 'flexible') {
                $attendances = $attendances->filter(function ($a) {
                    return empty($a['shift']);
                })->values();
            } else {
                $attendances = $attendances->filter(function ($a) use ($shift) {
                    $shiftName = strtolower($a['shift']['shift_name'] ?? '');
                    $shiftCode = strtolower($a['shift']['shift_code'] ?? '');
                    return str_contains($shiftName, $shift) || str_contains($shiftCode, $shift);
                })->values();
            }
        }
 
        if (!empty($status) && $mode === 'date') {
            $attendances = $attendances->filter(function ($a) use ($status) {
                return strtolower($a['status'] ?? '') === strtolower($status);
            })->values();
        }
 
        if (!empty($query)) {
            $attendances = $attendances->filter(function ($a) use ($query) {
                $employeeCode     = strtolower($a['employee_code']      ?? '');
                $employeeName     = strtolower($a['employee_name']      ?? '');
                $companyName      = strtolower($a['company_name']       ?? '');
                $shiftName        = strtolower($a['shift']['shift_name'] ?? '');
                $shiftCode        = strtolower($a['shift']['shift_code'] ?? '');
                $attendanceStatus = strtolower($a['status']             ?? '');
                $dateMatch        = false;
 
                if (!empty($a['date'])) {
                    try {
                        $formattedDate = \Carbon\Carbon::parse($a['date'])->format('d-m-Y');
                        $dateMatch     = str_contains(strtolower($formattedDate), $query);
                    } catch (\Exception $e) {
                        $dateMatch = false;
                    }
                }
 
                return
                    str_contains($employeeCode,     $query) ||
                    str_contains($employeeName,     $query) ||
                    str_contains($companyName,      $query) ||
                    str_contains($shiftName,        $query) ||
                    str_contains($shiftCode,        $query) ||
                    str_contains($attendanceStatus, $query) ||
                    $dateMatch;
            })->values();
        }
 
        $presentCount = $attendances->filter(function ($a) {
            return in_array(strtoupper($a['status'] ?? ''), ['PRESENT', 'LATE']);
        })->count();
 
        $monthlySummary = null;
 
        if ($mode === 'month') {
            $blankCounts = [
                'PRESENT' => 0, 'ABSENT' => 0, 'LATE' => 0, 'EARLY_OUT' => 0,
                'LATE_EARLY_OUT' => 0, 'ON_LEAVE' => 0, 'SHORT_LEAVE' => 0,
                '1ST_HALF_DAY' => 0, '2ND_HALF_DAY' => 0, 'HOLIDAY' => 0, 'WEEK_OFF' => 0,
            ];
 
            $monthlySummary = $attendances
                ->groupBy('employee_id')
                ->map(function ($records) use ($blankCounts) {
                    $first  = $records->first();
                    $counts = $blankCounts;
 
                    foreach ($records as $r) {
                        $s = strtoupper($r['status'] ?? '');
                        if (isset($counts[$s])) {
                            $counts[$s]++;
                        }
                    }
 
                    return [
                        'employee_id'    => $first['employee_id']   ?? null,
                        'employee_name'  => $first['employee_name'] ?? null,
                        'employee_code'  => $first['employee_code'] ?? null,
                        'company_name'   => $first['company_name']  ?? null,
                        'shift'          => $first['shift']         ?? null,
                        'days_marked'    => $records->count(),
                        'total_seconds'  => $records->sum(fn ($a) => $a['duration_seconds'] ?? 0),
                        'counts'         => $counts,
                    ];
                })
                ->values();
 
            if (!empty($status)) {
                $statusKey = strtoupper($status);
                $monthlySummary = $monthlySummary->filter(function ($row) use ($statusKey) {
                    return ($row['counts'][$statusKey] ?? 0) > 0;
                })->values();
            }
 
            $monthlySummary = $monthlySummary->sortBy('employee_name')->values();
        } else {
            // FIX: split into two explicit groups instead of sorting on one shared
            // numeric key (the previous -1/timestamp trick could misbehave if
            // check_in ever came back as a falsy-but-present value like "00:00:00").
            // Group 1 — no punch-in at all (ABSENT, ON_LEAVE, SHORT_LEAVE, HOLIDAY,
            // WEEK_OFF, etc.) — stays in whatever order it arrives in, pinned to the
            // top. Group 2 — everything with a real check_in (PRESENT, LATE,
            // EARLY_OUT, LATE_EARLY_OUT, 1ST_HALF_DAY, 2ND_HALF_DAY, ...) — is sorted
            // underneath by punch-in time, earliest first. Concatenating the two
            // guarantees the grouping regardless of sort-key edge cases.
            $noPunch = $attendances->filter(function ($a) {
                return empty($a['check_in']);
            })->values();
 
            $hasPunch = $attendances->filter(function ($a) {
                return !empty($a['check_in']);
            })->sortBy(function ($a) {
                return strtotime(($a['date'] ?? '1970-01-01') . ' ' . $a['check_in']);
            })->values();
 
            $attendances = $noPunch->concat($hasPunch)->values();
        }
 
        $totalRecords = $mode === 'month' ? $monthlySummary->count() : $attendances->count();
 
        return view('admin.attendance.list_attendance', [
            'attendances'    => $attendances,
            'monthlySummary' => $monthlySummary,
            'totalRecords'   => $totalRecords,
            'presentCount'   => $presentCount,
            'mode'           => $mode,
            'date'           => $date,
            'month'          => $month,
            'year'           => $year,
            'query'          => $query,
            'shift'          => $shift,
            'status'         => $status,
        ]);
 
    } catch (\Exception $e) {
        \Log::error('Attendance List Error: ' . $e->getMessage());
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}
  
  public function past_attendance(Request $request)
    {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }

        try {
            $response = Http::withToken($token)->get(config('services.api.base_url') . '/api/attendance');
            if ($response->failed()) {
                return back()->with('error', 'Failed to fetch attendance data.');
            }

            $attendances = collect($response->json());
            $month = (int) $request->query('month', now()->subMonth()->month);
            $year  = (int) $request->query('year', now()->subMonth()->year);

            $filtered = $attendances->filter(function ($a) use ($month, $year) {
                if (empty($a['date'])) {
                    return false;
                }
                $d = Carbon::parse($a['date']);
                return $d->month === $month && $d->year === $year;
            })->values();

            $grouped = $filtered->groupBy(function ($a) {
                return $a['employee_id'] ?? 'unknown';
            })->map(function ($records) {
                $first = $records->first();
                return [
                    'employee_id' => $first['employee_id'] ?? null,
                    'employee_name' => $first['employee_name'] ?? 'N/A',
                    'employee_code' => $first['employee_code'] ?? 'N/A',
                    'company_name' => $first['company_name'] ?? 'N/A',
                    'status' => $first['status'] ?? 'N/A',
                    'date' => $first['date'] ?? null,
                    'records' => $records,
                ];
            })->values();

            return view('admin.attendance.past_attendance', [
                'records' => $grouped,
                'month' => $month,
                'year' => $year,
            ]);
        } catch (\Exception $e) {
            \Log::error('Past attendance error: ' . $e->getMessage());
            return back()->with('error', 'Failed to load past attendance.');
        }
    }

    public function past_employee_attendance($id, Request $request)
    {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }

        try {
            $response = Http::withToken($token)->get(config('services.api.base_url') . '/api/attendance');
            if ($response->failed()) {
                return back()->with('error', 'Failed to fetch attendance data.');
            }

            $employeeResponse = Http::withToken($token)
                ->get(config('services.api.base_url') . "/api/employees/{$id}");
            $employee = $employeeResponse->successful() ? $employeeResponse->json() : null;

            $attendances = collect($response->json());
            $employeeAttendances = $attendances->filter(function ($a) use ($id) {
                return isset($a['employee_id']) && $a['employee_id'] == $id;
            })->values();

            $lastWorkingDate = null;
            if (!empty($employee['last_working_day'] ?? $employee['last_working_date'] ?? null)) {
                $lastWorkingDate = Carbon::parse($employee['last_working_day'] ?? $employee['last_working_date']);
            }

            $months = collect();
            if ($lastWorkingDate) {
                $months->push($lastWorkingDate->copy()->subMonthNoOverflow());
                $months->push($lastWorkingDate->copy());
            } else {
                $months->push(Carbon::now()->subMonth());
                $months->push(Carbon::now());
            }

            $monthGroups = $months->unique(fn ($item) => $item->format('Y-m'))->map(function ($monthDate) use ($employeeAttendances) {
                $monthAttendances = $employeeAttendances->filter(function ($a) use ($monthDate) {
                    if (empty($a['date'])) {
                        return false;
                    }
                    $d = Carbon::parse($a['date']);
                    return $d->month === $monthDate->month && $d->year === $monthDate->year;
                })->sortByDesc(function ($a) {
                    return strtotime(($a['date'] ?? '1970-01-01') . ' ' . ($a['check_in'] ?? '00:00:00'));
                })->values();

                return [
                    'label' => $monthDate->translatedFormat('F Y'),
                    'month' => $monthDate->month,
                    'year' => $monthDate->year,
                    'attendances' => $monthAttendances,
                ];
            })->values();

            return view('admin.attendance.past_employee_attendance', [
                'monthGroups' => $monthGroups,
                'employee' => $employee,
                'lastWorkingDate' => $lastWorkingDate,
            ]);
        } catch (\Exception $e) {
            \Log::error('Past employee attendance error: ' . $e->getMessage());
            return back()->with('error', 'Failed to load the attendance.');
        }
    }

    public function employee_attendance($id, Request $request) {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }

        try {
            $currentMonth = now()->month;
            $currentYear  = now()->year;

            $month = (int) $request->query('month', $currentMonth);
            $year  = (int) $request->query('year', $currentYear);
            $status = trim(strtolower($request->query('status', '')));

            $response = Http::withToken($token)
                ->get(config('services.api.base_url') . '/api/attendance');
            if ($response->failed()) {
                return back()->with('error','Failed to fetch attendance data.');
            }

            $attendances = collect($response->json());
            $employeeAttendances = $attendances->filter(function ($a) use ($id) {
                return isset($a['employee_id']) &&
                    $a['employee_id'] == $id;
            });

            if (!empty($month)) {
                $employeeAttendances = $employeeAttendances->filter(function ($a) use ($month) {
                    return isset($a['date']) && \Carbon\Carbon::parse( $a['date'] )->month == (int)$month;
                });
            }

            if (!empty($year)) {
                $employeeAttendances = $employeeAttendances->filter(function ($a) use ($year) {
                    return isset($a['date']) && \Carbon\Carbon::parse( $a['date'] )->year == (int)$year;
                });
            }

            $allAttendanceCount = $employeeAttendances->count();
            $statusCounts = $employeeAttendances->countBy(function ($attendance) {
                $rawStatus = $attendance['status'] ?? '';

                return is_scalar($rawStatus)
                    ? strtoupper(trim((string) $rawStatus))
                    : '';
            })->all();

            if (!empty($status)) {
                $statusGroups = [
                    'half_day' => ['1st_half_day', '2nd_half_day', 'half_day'],
                    'on_leave' => ['on_leave', 'leave', 'l'],
                ];
                $matchingStatuses = $statusGroups[$status] ?? [$status];

                $employeeAttendances = $employeeAttendances->filter(function ($attendance) use ($matchingStatuses) {
                    $attendanceStatus = $attendance['status'] ?? '';

                    return is_scalar($attendanceStatus)
                        && in_array(strtolower(trim((string) $attendanceStatus)), $matchingStatuses, true);
                });
            }

            $employeeAttendances = $employeeAttendances->sortByDesc(function ($a) {
                return strtotime(($a['date'] ?? '1970-01-01') . ' ' .($a['check_in'] ?? '00:00:00'));
            })->values();

            $groupedAttendances = $employeeAttendances->groupBy(function ($a) {
                return \Carbon\Carbon::parse($a['date'])->format('d-m-Y');
            });

            $employee = $employeeAttendances->first();
            $presentCount = $employeeAttendances->filter(function ($a) {
                return in_array(strtoupper($a['status'] ?? ''),['PRESENT', 'LATE']);
            })->count();

            return view(
                'admin.attendance.employee_attendance',
                [
                    'attendances' => $employeeAttendances,
                    'groupedAttendances' => $groupedAttendances,
                    'employee' => $employee,
                    'presentCount' => $presentCount,
                    'statusCounts' => $statusCounts,
                    'allAttendanceCount' => $allAttendanceCount,
                    'month' => $month,
                    'year' => $year,
                    'status' => $status,
                ]
            );

        } catch (\Exception $e) {

            \Log::error(
                'Employee Attendance Error: ' .
                $e->getMessage()
            );

            return back()->with(
                'error',
                'Something went wrong: ' .
                $e->getMessage()
            );
        }
    }

    public function edit_attendance($id) {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }

        try {
            $response = Http::withToken($token)
                ->get(config('services.api.base_url') . "/api/attendance/{$id}");
            if ($response->failed()) {
                return back()->with('error','Failed to fetch attendance details.');
            }

            $attendance = $response->json();
            return view('admin.attendance.edit',compact('attendance'));
        } catch (\Exception $e) {
            \Log::error('Edit Attendance Error: ' . $e->getMessage());
            return back()->with('error','Something went wrong: ' . $e->getMessage()
            );
        }
    }

    public function update_attendance(Request $request, $id)
{
    $token = session('token');
    if (!$token) {
        return redirect()->route('admin.login')->with('error', 'Please login first.');
    }

    try {
        $durationSeconds = null;
        if ($request->check_in && $request->check_out) {
            $durationSeconds =
                strtotime($request->check_out) -
                strtotime($request->check_in);
        }

        $data = [
            'employee_id' => $request->employee_id,
            'company_id' => $request->company_id,
            'date' => $request->date,
            'check_in' => $request->check_in
                ? date('Y-m-d H:i:s', strtotime($request->check_in))
                : null,
            'check_out' => $request->check_out
                ? date('Y-m-d H:i:s', strtotime($request->check_out))
                : null,
            'duration_seconds' => $durationSeconds,
            'source' => $request->source,
            'status' => $request->status,
        ];

        $response = Http::withToken($token)
            ->put(
                config('services.api.base_url') . "/api/attendance/{$id}",
                $data
            );

        if ($response->failed()) {
            \Log::error('Attendance Update API Error', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);
            return back()->with('error', 'Failed to update attendance.');
        }

        // Redirect to wherever the user came from (list with filters/pagination),
        // falling back to the attendance list if nothing was captured.
        $redirectTo = $request->input('redirect_back') ?: route('employees.attendance');

        return redirect($redirectTo)->with('success', 'Attendance updated successfully.');

    } catch (\Exception $e) {
        \Log::error('Update Attendance Error: ' . $e->getMessage());
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}

    /**
     * Summary export (one row per employee, totals only).
     * Kept for backward compatibility / quick overview.
     */
    public function exportMonthlyAttendanceExcel(Request $request)
    {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }

        try {
            $month = (int) $request->query('month', now()->month);
            $year  = (int) $request->query('year', now()->year);

            $monthlySummary = $this->buildMonthlySummary($token, $month, $year);

            $filename = 'Attendance_Summary_' . Carbon::create()->month($month)->format('F') . '_' . $year . '.csv';

            $headers = [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                'Pragma'              => 'no-cache',
                'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
                'Expires'             => '0',
            ];

            $callback = function () use ($monthlySummary) {
                $out = fopen('php://output', 'w');
                fwrite($out, "\xEF\xBB\xBF");

                fputcsv($out, [
                    '#', 'Employee Name', 'Employee Code', 'Company', 'Shift',
                    'Present', 'Absent', 'Late', 'Early Out', 'Late+Early Out',
                    'Half Day', 'Short Leave', 'On Leave', 'Holiday', 'Week Off',
                    'Days Marked', 'Total Hours',
                ]);

                foreach ($monthlySummary as $i => $r) {
                    $c        = $r['counts'];
                    $halfDay  = $c['1ST_HALF_DAY'] + $c['2ND_HALF_DAY'];
                    $late     = $c['LATE'] + $c['LATE_EARLY_OUT'];
                    $earlyOut = $c['EARLY_OUT'] + $c['LATE_EARLY_OUT'];

                    fputcsv($out, [
                        $i + 1,
                        $r['employee_name'] ?? '-',
                        $r['employee_code'] ?? '-',
                        $r['company_name'] ?? '-',
                        $r['shift']['shift_name'] ?? 'Flexible',
                        $c['PRESENT'],
                        $c['ABSENT'],
                        $late,
                        $earlyOut,
                        $c['LATE_EARLY_OUT'],
                        $halfDay,
                        $c['SHORT_LEAVE'],
                        $c['ON_LEAVE'],
                        $c['HOLIDAY'],
                        $c['WEEK_OFF'],
                        $r['days_marked'],
                        gmdate('H:i:s', $r['total_seconds'] ?? 0),
                    ]);
                }

                fclose($out);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            \Log::error('Attendance CSV Export Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to export: ' . $e->getMessage());
        }
    }

    /**
     * ✅ DAY-WISE MONTHLY EXPORT
     * One row per employee, one column per DATE of the month (1..28/29/30/31).
     * Each cell shows that day's status (P, A, L, HD, WO, H, ON, SL, EO, LEO, or - if no record).
     * This is the "full month attendance calendar" view.
     */
    public function exportMonthlyAttendanceMatrix(Request $request)
{
    $token = session('token');
    if (!$token) {
        return redirect()->route('admin.login')->with('error', 'Please login first.');
    }
 
    try {
        $month = (int) $request->query('month', now()->month);
        $year  = (int) $request->query('year', now()->year);
 
        $monthAttendances = $this->fetchMonthAttendance($token, $month, $year);
        $daysInMonth      = Carbon::create($year, $month, 1)->daysInMonth;
 
        // Short codes so columns stay narrow and readable in Excel
        $statusCodeMap = [
            'PRESENT'        => 'P',
            'ABSENT'         => 'A',
            'LATE'           => 'L',
            'EARLY_OUT'      => 'EO',
            'LATE_EARLY_OUT' => 'LEO',
            'ON_LEAVE'       => 'ON',
            'SHORT_LEAVE'    => 'SL',
            '1ST_HALF_DAY'   => 'HD1',
            '2ND_HALF_DAY'   => 'HD2',
            'HOLIDAY'        => 'H',
            'WEEK_OFF'       => 'WO',
        ];
 
        // Human readable labels for the summary count columns, in a fixed order
        $summaryLabels = [
            'P'   => 'Present',
            'L'   => 'Late',
            'EO'  => 'Early Out',
            'LEO' => 'Late+Early Out',
            'ON'  => 'On Leave',
            'SL'  => 'Short Leave',
            'HD1' => 'Half Day 1',
            'HD2' => 'Half Day 2',
            'H'   => 'Holiday',
            'WO'  => 'Week Off',
            'A'   => 'Absent',
        ];
 
        // Codes that count towards the combined "Present" total.
        // Present days, Late arrivals, and Early Outs are all attendance days,
        // so they all count as "present" in the summary total.
        $presentCodes = ['P', 'L', 'EO'];
 
        // employee_id => ['day' => status_code, ... , 'meta' => [...]]
        $employeeGrid = [];
 
        foreach ($monthAttendances as $a) {
            $empId = $a['employee_id'] ?? null;
            if (!$empId) continue;
 
            if (!isset($employeeGrid[$empId])) {
                $employeeGrid[$empId] = [
                    'employee_name' => $a['employee_name'] ?? '-',
                    'employee_code' => $a['employee_code'] ?? '-',
                    'company_name'  => $a['company_name']  ?? '-',
                    'shift_name'    => $a['shift']['shift_name'] ?? 'Flexible',
                    'days'          => [],
                ];
            }
 
            $day    = (int) Carbon::parse($a['date'])->format('j');
            $status = strtoupper($a['status'] ?? '');
            $code   = $statusCodeMap[$status] ?? ($status ?: '-');
 
            $employeeGrid[$empId]['days'][$day] = $code;
        }
 
        // sort employees alphabetically by name
        uasort($employeeGrid, fn ($x, $y) => strcmp($x['employee_name'], $y['employee_name']));
 
        $filename = 'Attendance_FullMonth_' . Carbon::create()->month($month)->format('F') . '_' . $year . '.csv';
 
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];
 
        $callback = function () use ($employeeGrid, $daysInMonth, $month, $year, $summaryLabels, $presentCodes) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
 
            // Legend row so the sheet is self-explanatory
            fputcsv($out, ['Legend:', 'P=Present', 'A=Absent', 'L=Late', 'EO=Early Out', 'LEO=Late+Early Out',
                'ON=On Leave', 'SL=Short Leave', 'HD1/HD2=Half Day', 'H=Holiday', 'WO=Week Off', '-=No Record']);
            fputcsv($out, []); // blank spacer row
 
            // Header row: Employee info + one column per date (with weekday)
            $header = ['#', 'Employee Name', 'Employee Code', 'Company', 'Shift'];
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dateObj = Carbon::create($year, $month, $d);
                $header[] = $d . ' ' . $dateObj->format('D'); // e.g. "1 Wed"
            }
 
            // One summary column per status type, in the order defined in $summaryLabels
            foreach ($summaryLabels as $label) {
                $header[] = $label;
            }
            $header[] = 'Days Marked';
            fputcsv($out, $header);
 
            $i = 1;
            foreach ($employeeGrid as $emp) {
                $row = [
                    $i++,
                    $emp['employee_name'],
                    $emp['employee_code'],
                    $emp['company_name'],
                    $emp['shift_name'],
                ];
 
                // Raw counts per status code, e.g. counts['P'], counts['L'], counts['EO'] ...
                $counts = array_fill_keys(array_keys($summaryLabels), 0);
                $markedCount = 0;
 
                for ($d = 1; $d <= $daysInMonth; $d++) {
                    $code = $emp['days'][$d] ?? '-';
                    $row[] = $code;
 
                    if ($code !== '-') {
                        $markedCount++;
                        if (isset($counts[$code])) {
                            $counts[$code]++;
                        }
                    }
                }
 
                // Combined "Present" total = Present + Late + Early Out days
                $presentTotal = 0;
                foreach ($presentCodes as $pc) {
                    $presentTotal += $counts[$pc];
                }
 
                foreach ($summaryLabels as $code => $label) {
                    // The "Present" column shows the combined total (P+L+EO),
                    // every other column shows its own raw count.
                    $row[] = $code === 'P' ? $presentTotal : $counts[$code];
                }
                $row[] = $markedCount;
 
                fputcsv($out, $row);
            }
 
            fclose($out);
        };
 
        return response()->stream($callback, 200, $headers);
 
    } catch (\Exception $e) {
        \Log::error('Attendance Matrix Export Error: ' . $e->getMessage());
        return back()->with('error', 'Failed to export: ' . $e->getMessage());
    }
}

    /**
     * Fetches + dedupes + filters attendance for ALL employees for a
     * given month/year. Shared by both the summary export and the
     * day-wise matrix export. No pagination, no query/status filters.
     */
    private function fetchMonthAttendance($token, int $month, int $year)
    {
        $response = Http::withToken($token)->get(config('services.api.base_url') . '/api/attendance');

        if ($response->failed()) {
            throw new \Exception('Failed to fetch attendance data from API.');
        }

        return collect($response->json())
            ->groupBy(fn ($a) => ($a['employee_id'] ?? 'x') . '_' . ($a['date'] ?? 'x'))
            ->map(function ($group) {
                return $group->sortByDesc(function ($a) {
                    $completeness = (!empty($a['check_in']) ? 1 : 0) + (!empty($a['check_out']) ? 1 : 0);
                    $checkInTime  = !empty($a['check_in']) ? strtotime($a['check_in']) : 0;
                    return $completeness * 10000000000 + $checkInTime;
                })->first();
            })
            ->values()
            ->filter(function ($a) use ($month, $year) {
                if (empty($a['date'])) return false;
                $d = Carbon::parse($a['date']);
                return $d->month === $month && $d->year === $year;
            })
            ->values();
    }

    /**
     * Aggregates the deduped month attendance into one summary row
     * per employee (used by exportMonthlyAttendanceExcel).
     */
    private function buildMonthlySummary($token, int $month, int $year)
    {
        $attendances = $this->fetchMonthAttendance($token, $month, $year);

        $blankCounts = [
            'PRESENT' => 0, 'ABSENT' => 0, 'LATE' => 0, 'EARLY_OUT' => 0,
            'LATE_EARLY_OUT' => 0, 'ON_LEAVE' => 0, 'SHORT_LEAVE' => 0,
            '1ST_HALF_DAY' => 0, '2ND_HALF_DAY' => 0, 'HOLIDAY' => 0, 'WEEK_OFF' => 0,
        ];

        return $attendances
            ->groupBy('employee_id')
            ->map(function ($records) use ($blankCounts) {
                $first  = $records->first();
                $counts = $blankCounts;

                foreach ($records as $r) {
                    $s = strtoupper($r['status'] ?? '');
                    if (isset($counts[$s])) $counts[$s]++;
                }

                return [
                    'employee_id'   => $first['employee_id']   ?? null,
                    'employee_name' => $first['employee_name'] ?? null,
                    'employee_code' => $first['employee_code'] ?? null,
                    'company_name'  => $first['company_name']  ?? null,
                    'shift'         => $first['shift']          ?? null,
                    'days_marked'   => $records->count(),
                    'total_seconds' => $records->sum(fn ($a) => $a['duration_seconds'] ?? 0),
                    'counts'        => $counts,
                ];
            })
            ->sortBy('employee_name')
            ->values();
    }

    /**
 * ✅ DAILY EXPORT
 * All employees for a SINGLE date — punch in, punch out, shift, status.
 * Ignores pagination completely; always pulls fresh from the API.
 */
public function exportDailyAttendance(Request $request)
{
    $token = session('token');
    if (!$token) {
        return redirect()->route('admin.login')->with('error', 'Please login first.');
    }

    try {
        $date = $request->query('date', now()->format('Y-m-d'));

        $response = Http::withToken($token)->get(config('services.api.base_url') . '/api/attendance');
        if ($response->failed()) {
            throw new \Exception('Failed to fetch attendance data from API.');
        }

        $dayAttendances = collect($response->json())
            ->groupBy(fn ($a) => ($a['employee_id'] ?? 'x') . '_' . ($a['date'] ?? 'x'))
            ->map(function ($group) {
                return $group->sortByDesc(function ($a) {
                    $completeness = (!empty($a['check_in']) ? 1 : 0) + (!empty($a['check_out']) ? 1 : 0);
                    $checkInTime  = !empty($a['check_in']) ? strtotime($a['check_in']) : 0;
                    return $completeness * 10000000000 + $checkInTime;
                })->first();
            })
            ->values()
            ->filter(function ($a) use ($date) {
                return isset($a['date']) &&
                       Carbon::parse($a['date'])->format('Y-m-d') === $date;
            })
            ->sortBy('employee_name')
            ->values();

        $filename = 'Attendance_Daily_' . $date . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($dayAttendances, $date) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                '#', 'Employee Name', 'Employee Code', 'Company',
                'Shift', 'Shift Timing', 'Date', 'Punch In', 'Punch Out',
                'Total Hours', 'Source', 'Status',
            ]);

            foreach ($dayAttendances as $i => $a) {
                $shiftName   = $a['shift']['shift_name'] ?? 'Flexible';
                $shiftTiming = isset($a['shift'])
                    ? (($a['shift']['start_time'] ?? '') . ' - ' . ($a['shift']['end_time'] ?? ''))
                    : '-';

                $checkIn  = !empty($a['check_in'])  ? Carbon::parse($a['check_in'])->format('h:i A')  : '-';
                $checkOut = !empty($a['check_out']) ? Carbon::parse($a['check_out'])->format('h:i A') : '-';
                $totalHrs = $a['total_hours'] ?? gmdate('H:i:s', $a['duration_seconds'] ?? 0);
                $status   = str_replace('_', ' ', strtoupper($a['status'] ?? '-'));

                fputcsv($out, [
                    $i + 1,
                    $a['employee_name'] ?? '-',
                    $a['employee_code'] ?? '-',
                    $a['company_name'] ?? '-',
                    $shiftName,
                    $shiftTiming,
                    !empty($a['date']) ? Carbon::parse($a['date'])->format('d-m-Y') : $date,
                    $checkIn,
                    $checkOut,
                    $totalHrs,
                    $a['source'] ?? '-',
                    $status,
                ]);
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);

    } catch (\Exception $e) {
        \Log::error('Daily Attendance Export Error: ' . $e->getMessage());
        return back()->with('error', 'Failed to export: ' . $e->getMessage());
    }
}
  
  /**
 * ✅ SINGLE EMPLOYEE — full month export.
 * Pulls fresh from the API (ignores pagination) and includes
 * every record for that employee for the given month/year.
 */
public function exportEmployeeAttendance($id, Request $request)
{
    $token = session('token');
    if (!$token) {
        return redirect()->route('admin.login')->with('error', 'Please login first.');
    }

    try {
        $month  = (int) $request->query('month', now()->month);
        $year   = (int) $request->query('year', now()->year);
        $status = trim(strtolower($request->query('status', '')));

        $response = Http::withToken($token)->get(config('services.api.base_url') . '/api/attendance');
        if ($response->failed()) {
            throw new \Exception('Failed to fetch attendance data from API.');
        }

        $employeeAttendances = collect($response->json())
            ->filter(fn ($a) => isset($a['employee_id']) && $a['employee_id'] == $id)
            ->filter(fn ($a) => isset($a['date']) && Carbon::parse($a['date'])->month === $month)
            ->filter(fn ($a) => isset($a['date']) && Carbon::parse($a['date'])->year === $year);

        if (!empty($status)) {
            $employeeAttendances = $employeeAttendances->filter(
                fn ($a) => strtolower($a['status'] ?? '') === $status
            );
        }

        $employeeAttendances = $employeeAttendances
            ->sortBy(fn ($a) => strtotime($a['date'] ?? '1970-01-01'))
            ->values();

        $employeeName = $employeeAttendances->first()['employee_name'] ?? 'Employee';
        $employeeCode = $employeeAttendances->first()['employee_code'] ?? '';

        $safeName = preg_replace('/[^A-Za-z0-9_-]+/', '_', $employeeName);
        $filename = "Attendance_{$safeName}_" . Carbon::create()->month($month)->format('F') . "_{$year}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($employeeAttendances, $employeeName, $employeeCode, $month, $year) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            // Header info rows
            fputcsv($out, ['Employee Name:', $employeeName]);
            fputcsv($out, ['Employee Code:', $employeeCode]);
            fputcsv($out, ['Period:', Carbon::create()->month($month)->format('F') . ' ' . $year]);
            fputcsv($out, []); // spacer

            fputcsv($out, ['#', 'Date', 'Shift', 'Punch In', 'Punch Out', 'Total Hours', 'Source', 'Status']);

            foreach ($employeeAttendances as $i => $a) {
                $shiftName = $a['shift']['shift_name'] ?? 'Flexible';
                $checkIn   = !empty($a['check_in'])  ? Carbon::parse($a['check_in'])->format('h:i A')  : '-';
                $checkOut  = !empty($a['check_out']) ? Carbon::parse($a['check_out'])->format('h:i A') : '-';
                $totalHrs  = $a['total_hours'] ?? gmdate('H:i:s', $a['duration_seconds'] ?? 0);
                $status    = str_replace('_', ' ', strtoupper($a['status'] ?? '-'));

                fputcsv($out, [
                    $i + 1,
                    !empty($a['date']) ? Carbon::parse($a['date'])->format('d-m-Y') : '-',
                    $shiftName,
                    $checkIn,
                    $checkOut,
                    $totalHrs,
                    $a['source'] ?? '-',
                    $status,
                ]);
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);

    } catch (\Exception $e) {
        \Log::error('Employee Attendance Export Error: ' . $e->getMessage());
        return back()->with('error', 'Failed to export: ' . $e->getMessage());
    }
}
  
  public function exportEmployeeAttendanceEvs($id, Request $request)
{
    $token = session('token');

    if (!$token) {
        return redirect()->route('admin.login')
            ->with('error', 'Please login first.');
    }

    try {
        $dateFrom = $request->query('date_from');
        $dateTo   = $request->query('date_to');
        $status   = trim(strtolower($request->query('status', '')));

        // Validate date range
        if (!$dateFrom || !$dateTo) {
            return back()->with(
                'error',
                'Please select both From Date and To Date.'
            );
        }

        $from = Carbon::parse($dateFrom)->startOfDay();
        $to   = Carbon::parse($dateTo)->endOfDay();

        if ($from->gt($to)) {
            return back()->with(
                'error',
                'From Date must be before To Date.'
            );
        }

        // Get attendance from API
        $response = Http::withToken($token)
            ->get(config('services.api.base_url') . '/api/attendance');

        if ($response->failed()) {
            throw new \Exception(
                'Failed to fetch attendance data from API.'
            );
        }

        /*
         * Get only this employee
         * and only the selected date range.
         */
        $employeeAttendances = collect($response->json())
            ->filter(function ($a) use ($id) {
                return isset($a['employee_id'])
                    && $a['employee_id'] == $id;
            })
            ->filter(function ($a) use ($from, $to) {
                if (empty($a['date'])) {
                    return false;
                }

                $attendanceDate = Carbon::parse($a['date']);

                return $attendanceDate->betweenIncluded(
                    $from->copy()->startOfDay(),
                    $to->copy()->startOfDay()
                );
            });

        // Optional status filter
        if (!empty($status)) {
            $employeeAttendances = $employeeAttendances->filter(
                function ($a) use ($status) {
                    return strtolower($a['status'] ?? '') === $status;
                }
            );
        }

        /*
         * Remove duplicate records for the same employee/date.
         * Keep the most complete record.
         */
        $employeeAttendances = $employeeAttendances
            ->groupBy(function ($a) {
                return ($a['employee_id'] ?? 'x')
                    . '_'
                    . ($a['date'] ?? 'x');
            })
            ->map(function ($group) {
                return $group
                    ->sortByDesc(function ($a) {
                        $completeness =
                            (!empty($a['check_in']) ? 1 : 0) +
                            (!empty($a['check_out']) ? 1 : 0);

                        $checkInTime = !empty($a['check_in'])
                            ? strtotime($a['check_in'])
                            : 0;

                        return
                            $completeness * 10000000000
                            + $checkInTime;
                    })
                    ->first();
            })
            ->sortBy(function ($a) {
                return strtotime($a['date'] ?? '1970-01-01');
            })
            ->values();

        // Employee information
        $employeeName =
            $employeeAttendances->first()['employee_name']
            ?? 'Employee';

        $employeeCode =
            $employeeAttendances->first()['employee_code']
            ?? '';

        $companyName =
            $employeeAttendances->first()['company_name']
            ?? '';

        /*
         * EVS filename
         */
        $safeName = preg_replace(
            '/[^A-Za-z0-9_-]+/',
            '_',
            $employeeName
        );

        $filename =
            'EVS_Attendance_' .
            $safeName .
            '_' .
            Carbon::parse($dateFrom)->format('d-m-Y') .
            '_to_' .
            Carbon::parse($dateTo)->format('d-m-Y') .
            '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' =>
                "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' =>
                'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        /*
         * Generate EVS CSV
         */
        $callback = function () use (
            $employeeAttendances,
            $employeeName,
            $employeeCode,
            $companyName,
            $dateFrom,
            $dateTo
        ) {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM for Excel
            fwrite($out, "\xEF\xBB\xBF");

            /*
             * EVS information
             */
            fputcsv($out, [
                'EVS Attendance Report'
            ]);

            fputcsv($out, [
                'Employee Name',
                $employeeName
            ]);

            fputcsv($out, [
                'Employee Code',
                $employeeCode
            ]);

            fputcsv($out, [
                'Company',
                $companyName
            ]);

            fputcsv($out, [
                'From Date',
                Carbon::parse($dateFrom)->format('d-m-Y')
            ]);

            fputcsv($out, [
                'To Date',
                Carbon::parse($dateTo)->format('d-m-Y')
            ]);

            fputcsv($out, []);

            /*
             * Attendance table
             */
            fputcsv($out, [
                '#',
                'Employee Name',
                'Employee Code',
                'Company',
                'Date',
                'Shift',
                'Shift Timing',
                'Punch In',
                'Punch Out',
                'Total Hours',
                'Source',
                'Status',
            ]);

            foreach ($employeeAttendances as $i => $a) {

                $shiftName =
                    $a['shift']['shift_name']
                    ?? 'Flexible';

                $shiftTiming = isset($a['shift'])
                    ? (
                        ($a['shift']['start_time'] ?? '')
                        . ' - ' .
                        ($a['shift']['end_time'] ?? '')
                    )
                    : '-';

                $checkIn = !empty($a['check_in'])
                    ? Carbon::parse($a['check_in'])->format('h:i A')
                    : '-';

                $checkOut = !empty($a['check_out'])
                    ? Carbon::parse($a['check_out'])->format('h:i A')
                    : '-';

                $totalHours =
                    $a['total_hours']
                    ?? gmdate(
                        'H:i:s',
                        $a['duration_seconds'] ?? 0
                    );

                $status = str_replace(
                    '_',
                    ' ',
                    strtoupper($a['status'] ?? '-')
                );

                fputcsv($out, [
                    $i + 1,
                    $a['employee_name'] ?? '-',
                    $a['employee_code'] ?? '-',
                    $a['company_name'] ?? '-',
                    !empty($a['date'])
                        ? Carbon::parse($a['date'])->format('d-m-Y')
                        : '-',
                    $shiftName,
                    $shiftTiming,
                    $checkIn,
                    $checkOut,
                    $totalHours,
                    $a['source'] ?? '-',
                    $status,
                ]);
            }

            fclose($out);
        };

        return response()->stream(
            $callback,
            200,
            $headers
        );

    } catch (\Exception $e) {

        \Log::error(
            'EVS Attendance Export Error: ' .
            $e->getMessage()
        );

        return back()->with(
            'error',
            'Failed to export EVS attendance: ' .
            $e->getMessage()
        );
    }
}
}