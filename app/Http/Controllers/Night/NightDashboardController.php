<?php

namespace App\Http\Controllers\Night;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class NightDashboardController extends Controller
{
    public function NightAdminDashboard(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }

        try {

        /*
        |--------------------------------------------------------------------------
        |   EMPLOYEE
        |--------------------------------------------------------------------------
        */
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/employees', [
        'page'  => 1,
        'limit' => 100,
    ]);
            if (!$response->successful()) {
                \Log::error('Employees API Error', [
                    'status'   => $response->status(),
                    'response' => $response->body(),
                ]);
                return back()->with(
                    'error',
                    'Unable to fetch employees.'
                );
            }

            $data = $response->json();
            $employees = $data['data'] ?? [];
            $filteredEmployees = collect($employees)->filter(function ($emp) {
                return in_array(
                    $emp['shift_id'],
                    [2, 3]
                );
            });

            $totalEmployees = $filteredEmployees->count();
            $latestEmployees = $filteredEmployees->sortByDesc(function ($emp) {
                return Carbon::parse($emp['created_at'] ?? $emp['date_of_joining'] ?? now());
            })->take(5)->values()->all();

            /*
            |--------------------------------------------------------------------------
            |   ATTENDANCE
            |--------------------------------------------------------------------------
            */
            $attendanceResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/attendance');
            $attendances = $attendanceResponse->json();
            $attendances = is_array($attendances) ? $attendances : [$attendances];

            $employeeResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/employees', [
        'page' => 1,
        'limit' => 100,
    ]);
            $employeeData = $employeeResponse->json();
            $employees = $employeeData['data'] ?? [];

            $shiftEmployees = collect($employees)->filter(function ($emp) {
                return in_array((int) $emp['shift_id'],[2, 3]);
            });
            $shiftEmployeeIds = $shiftEmployees->pluck('id')->map(fn($id) => (int) $id)->toArray();

            $today = Carbon::today();

            $todayAttendance = collect($attendances)->filter(function ($record) use ($today) {
                if (empty($record['date'])) {
                    return false;
                }
                return Carbon::parse($record['date'])->isSameDay($today);
            });

            $shiftAttendance = $todayAttendance->filter(function ($record) use ($shiftEmployeeIds) {
                return in_array(
                    (int) ($record['employee_id'] ?? 0),
                    $shiftEmployeeIds
                );
            });

            $presentEmployeesCount = $shiftAttendance->where('status', 'PRESENT')->count();
            $statusesOfInterest = ['ON_LEAVE','HALF_DAY','ABSENT','LATE','1ST_HALF_DAY','2ND_HALF_DAY'];
            $filteredAttendance = $shiftAttendance->filter(function ($rec) use ($statusesOfInterest) {
                return in_array(
                    strtoupper($rec['status']),
                    $statusesOfInterest
                );
            })->map(function ($att) use ($employees) {
                $employee = collect($employees)->firstWhere('id', $att['employee_id']);
                $att['employee_name'] =trim(($employee['first_name'] ?? '') . ' ' .($employee['last_name'] ?? ''));
                $att['shift_id'] =$employee['shift_id'] ?? null;
                return $att;
            })->values()->all();

            /*
            |--------------------------------------------------------------------------
            |   Leaves
            |--------------------------------------------------------------------------
            */
            $leaveResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/leave-requests');
            $leaveData = $leaveResponse->json();
            $leaves = $leaveData['data'] ?? $leaveData;
            $leaves = is_array($leaves)? $leaves: [$leaves];
            $employeeResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/employees', [
        'page'  => 1,
        'limit' => 100,
    ]);
            $employeeData = $employeeResponse->json();
            $employees = $employeeData['data'] ?? [];
            $shiftEmployeeIds = collect($employees)->filter(function ($emp) {
                return in_array(
                    (int) ($emp['shift_id'] ?? 0),[2, 3]
                );
            })->pluck('id')->map(fn($id) => (int) $id)->toArray();

            $shiftLeaves = collect($leaves)->filter(function ($leave) use ($shiftEmployeeIds) {
                return in_array(
                    (int) ($leave['employee_id'] ?? 0),$shiftEmployeeIds
                );
            });
            $pendingLeaves = $shiftLeaves->filter(function ($leave) {
                return strtoupper(
                    $leave['status'] ?? ''
                ) === 'PENDING';
            });

            $pendingLeavesCount = $pendingLeaves->count();
            $latestPendingLeaves = $pendingLeaves->map(function ($leave) use ($employees) {
                $employee = collect($employees)
                    ->firstWhere('id', $leave['employee_id']);
                $leave['employee_name'] = trim(
                    ($employee['first_name'] ?? '') . ' ' .
                    ($employee['last_name'] ?? '')
                );

                $leave['shift_id'] =
                    $employee['shift_id'] ?? null;
                return $leave;
            })->sortByDesc(function ($leave) {
                return Carbon::parse(
                    $leave['requested_at'] ?? now()
                );
            })->take(5)->values()->all();

            /*
            |--------------------------------------------------------------------------
            |   Announcements
            |--------------------------------------------------------------------------
            */
            $announcementResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/announcements');
            $announcements = $announcementResponse->json();
            $announcements = is_array($announcements) ? $announcements : [$announcements];
            $totalAnnouncements = count($announcements);
            $latestAnnouncements = collect($announcements)
                ->sortByDesc(fn($ann) => Carbon::parse($ann['published_at'] ?? now()))->take(5)->values()->all();

            /*
            |--------------------------------------------------------------------------
            |   Company Policies
            |--------------------------------------------------------------------------
            */    
           $policyResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/company-policy');
            $policies = $policyResponse->json();
            $policies = is_array($policies) ? $policies : [$policies];
            $totalPolicies = count($policies);
            $latestPolicies = collect($policies)
                ->sortByDesc(fn($policy) => Carbon::parse($policy['created_at'] ?? now()))->take(5)->values()->all();

            return view('nightshift.dashboard',compact('latestEmployees','totalEmployees', 'presentEmployeesCount', 'filteredAttendance', 'shiftAttendance', 'pendingLeavesCount','latestPendingLeaves','totalAnnouncements','latestAnnouncements','totalPolicies','latestPolicies'));
        } catch (\Exception $e) {
            \Log::error(
                'Night Dashboard Error: ' . $e->getMessage()
            );
            return back()->with('error','Something went wrong.');
        }
    }

    public function list_employee(Request $request)
{
    $token = session('token');
 
    if (!$token) {
        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login to access employees.');
    }
 
    $page    = max((int) $request->query('page', 1), 1);
    $limit   = 10;
    $role    = session('user.role');
    $baseUrl = config('services.api.base_url') . '/api/employees';
 
    try {
 
        /* -----------------------------------------------------
         | NIGHT MANAGER: fetch everything -> filter -> paginate
         ----------------------------------------------------- */
        if ($role === 'night-manager') {
 
            $all        = [];
            $apiPage    = 1;
            $totalPages = 1;
            $fetchLimit = 100; // larger batches = fewer API calls
 
            do {
                $response = Http::withToken($token)->get($baseUrl, [
                    'page'  => $apiPage,
                    'limit' => $fetchLimit,
                ]);
 
                $data = $response->json();
 
                if (($data['error'] ?? null) === 'jwt expired') {
                    session()->forget('token');
 
                    return redirect()
                        ->route('admin.login')
                        ->with('error', 'Session expired. Please login again.');
                }
 
                if (!$response->successful()) {
                    return redirect()
                        ->back()
                        ->with('error', 'Failed to fetch employees. Please try again.');
                }
 
                $all        = array_merge($all, $data['data'] ?? []);
                $totalPages = (int) ($data['pagination']['totalPages'] ?? 1);
                $apiPage++;
 
            } while ($apiPage <= $totalPages);
 
            // Keep only Evening (2) and Night (3) shift employees
            $filtered = collect($all)
                ->filter(fn ($emp) => in_array((int) ($emp['shift_id'] ?? 0), [2, 3], true))
                ->values();
 
            $total          = $filtered->count();
            $lastPage       = max((int) ceil($total / $limit), 1);
            $page           = min($page, $lastPage);
 
            $employees = $filtered
                ->slice(($page - 1) * $limit, $limit)
                ->values()
                ->all();
 
            $pagination = [
                'total'      => $total,
                'page'       => $page,
                'limit'      => $limit,
                'totalPages' => $lastPage,
            ];
 
            return view('nightshift.employee.list_employee', compact('employees', 'pagination'));
        }
 
        /* -----------------------------------------------------
         | HR / ADMIN: normal API pagination
         ----------------------------------------------------- */
        $response = Http::withToken($token)->get($baseUrl, [
            'page'  => $page,
            'limit' => $limit,
        ]);
 
        $data = $response->json();
 
        if (($data['error'] ?? null) === 'jwt expired') {
            session()->forget('token');
 
            return redirect()
                ->route('admin.login')
                ->with('error', 'Session expired. Please login again.');
        }
 
        if ($response->successful()) {
            $employees  = $data['data'] ?? [];
            $pagination = $data['pagination'] ?? [
                'total'      => count($employees),
                'page'       => $page,
                'limit'      => $limit,
                'totalPages' => 1,
            ];
        } else {
            $employees  = [];
            $pagination = [
                'total'      => 0,
                'page'       => 1,
                'limit'      => $limit,
                'totalPages' => 1,
            ];
        }
 
        return view('nightshift.employee.list_employee', compact('employees', 'pagination'));
 
    } catch (\Exception $e) {
        \Log::error('Error fetching employees: ' . $e->getMessage());
 
        return redirect()
            ->back()
            ->with('error', 'Failed to fetch employees. Please try again.');
    }
}

    public function employee_detail($id) {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error','Please login to access employee details.');
        }

        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json'
    ])->get(config('services.api.base_url') . "/api/employees/{$id}");
            if ($response->failed()) {
                return redirect()->back()->with('error','Employee not found.');
            }

            $employee = $response->json();
            return view('admin.employee.detail_page',compact('employee'));

        } catch (\Exception $e) {
            \Log::error(
                'Night Employee Detail Error: ' .
                $e->getMessage()
            );
            return redirect()->back()->with('error','Failed to fetch employee details.');
        }
    }

    public function list_attandance(Request $request)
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
 
        /* -----------------------------------------------------
         | 1. READ + NORMALISE FILTERS
         ----------------------------------------------------- */
        $today = now()->format('Y-m-d');
 
        $query  = trim(strtolower($request->query('query', '')));
        $status = trim(strtolower($request->query('status', '')));
 
        $shift = $request->filled('shift')
            ? trim(strtolower($request->query('shift')))
            : 'evening';
 
        if (!in_array($shift, ['evening', 'night', 'all'], true)) {
            $shift = 'evening';
        }
 
        $mode  = $request->query('view') === 'monthly' ? 'monthly' : 'daily';
        $month = min(max((int) $request->query('month', now()->month), 1), 12);
        $year  = (int) $request->query('year', now()->year) ?: now()->year;
 
        $date = $today;
        if ($request->filled('date')) {
            try {
                $date = Carbon::parse($request->query('date'))->format('Y-m-d');
            } catch (\Exception $e) {
                $date = $today;
            }
        }
 
        // "half_day" is a group; everything else is matched exactly
        $statusGroups = [
            'half_day' => ['HALF_DAY', '1ST_HALF_DAY', '2ND_HALF_DAY'],
        ];
        $wantedStatuses = $status !== ''
            ? ($statusGroups[$status] ?? [strtoupper($status)])
            : [];
 
        /* -----------------------------------------------------
         | 2. DE-DUPLICATE (one record per employee per date)
         ----------------------------------------------------- */
        $attendances = collect($response->json())
            ->groupBy(fn ($a) => ($a['employee_id'] ?? 'x') . '_' . ($a['date'] ?? 'x'))
            ->map(function ($group) {
                return $group->sortByDesc(function ($a) {
                    $completeness = (!empty($a['check_in']) ? 1 : 0) + (!empty($a['check_out']) ? 1 : 0);
                    $checkInTime  = !empty($a['check_in']) ? strtotime($a['check_in']) : 0;
 
                    return $completeness * 10000000000 + $checkInTime;
                })->first();
            })
            ->values();
 
        /* -----------------------------------------------------
         | 3. PERIOD FILTER (daily = one date, monthly = month+year)
         ----------------------------------------------------- */
        $attendances = $attendances->filter(function ($a) use ($mode, $date, $month, $year) {
            if (empty($a['date'])) {
                return false;
            }
 
            try {
                $d = Carbon::parse($a['date']);
            } catch (\Exception $e) {
                return false;
            }
 
            return $mode === 'daily'
                ? $d->format('Y-m-d') === $date
                : ($d->month === $month && $d->year === $year);
        })->values();
 
        /* -----------------------------------------------------
         | 4. NIGHT-MANAGER SCOPE: only Evening (2) and Night (3)
         ----------------------------------------------------- */
        $attendances = $attendances->filter(function ($a) {
            return in_array((int) ($a['shift']['id'] ?? 0), [2, 3], true);
        })->values();
 
        /* -----------------------------------------------------
         | 5. SHIFT FILTER (evening / night / all)
         ----------------------------------------------------- */
        if ($shift !== 'all') {
            $attendances = $attendances->filter(function ($a) use ($shift) {
                $shiftName = strtolower($a['shift']['shift_name'] ?? '');
                $shiftCode = strtolower($a['shift']['shift_code'] ?? '');
 
                return str_contains($shiftName, $shift) || str_contains($shiftCode, $shift);
            })->values();
        }
 
        /* -----------------------------------------------------
         | 6. SEARCH
         ----------------------------------------------------- */
        if ($query !== '') {
            $attendances = $attendances->filter(function ($a) use ($query) {
                $dateMatch = false;
 
                if (!empty($a['date'])) {
                    try {
                        $dateMatch = str_contains(
                            strtolower(Carbon::parse($a['date'])->format('d-m-Y')),
                            $query
                        );
                    } catch (\Exception $e) {
                        $dateMatch = false;
                    }
                }
 
                return
                    str_contains(strtolower($a['employee_code']       ?? ''), $query) ||
                    str_contains(strtolower($a['employee_name']       ?? ''), $query) ||
                    str_contains(strtolower($a['company_name']        ?? ''), $query) ||
                    str_contains(strtolower($a['shift']['shift_name'] ?? ''), $query) ||
                    str_contains(strtolower($a['shift']['shift_code'] ?? ''), $query) ||
                    str_contains(strtolower($a['status']              ?? ''), $query) ||
                    $dateMatch;
            })->values();
        }
 
        /* -----------------------------------------------------
         | 7. STATUS COUNTS (before status filter, for summary chips)
         ----------------------------------------------------- */
        $statusCounts = $attendances
            ->groupBy(fn ($a) => strtoupper($a['status'] ?? 'UNKNOWN'))
            ->map->count()
            ->all();
 
        $presentCount = ($statusCounts['PRESENT'] ?? 0) + ($statusCounts['LATE'] ?? 0);
 
        /* -----------------------------------------------------
         | 8. BUILD ROWS (daily list OR monthly summary)
         ----------------------------------------------------- */
        $monthlySummary = null;
 
        if ($mode === 'monthly') {
 
            $blankCounts = [
                'PRESENT' => 0, 'ABSENT' => 0, 'LATE' => 0, 'EARLY_OUT' => 0,
                'LATE_EARLY_OUT' => 0, 'ON_LEAVE' => 0, 'SHORT_LEAVE' => 0,
                'HALF_DAY' => 0, '1ST_HALF_DAY' => 0, '2ND_HALF_DAY' => 0,
                'HOLIDAY' => 0, 'WEEK_OFF' => 0,
            ];
 
            $rows = $attendances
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
 
                    $totalSeconds = (int) $records->sum(fn ($a) => $a['duration_seconds'] ?? 0);
 
                    return [
                        'employee_id'   => $first['employee_id']   ?? null,
                        'employee_name' => $first['employee_name'] ?? null,
                        'employee_code' => $first['employee_code'] ?? null,
                        'company_name'  => $first['company_name']  ?? null,
                        'shift'         => $first['shift']         ?? null,
                        'days_marked'   => $records->count(),
                        'total_seconds' => $totalSeconds,
                        'total_hours'   => $this->formatSeconds($totalSeconds),
                        'counts'        => $counts,
                        'half_days'     => $counts['HALF_DAY'] + $counts['1ST_HALF_DAY'] + $counts['2ND_HALF_DAY'],
                    ];
                })
                ->values();
 
            if (!empty($wantedStatuses)) {
                $rows = $rows->filter(function ($row) use ($wantedStatuses) {
                    foreach ($wantedStatuses as $s) {
                        if (($row['counts'][$s] ?? 0) > 0) {
                            return true;
                        }
                    }
                    return false;
                })->values();
            }
 
            $rows = $rows->sortBy(fn ($r) => strtolower($r['employee_name'] ?? ''))->values();
 
        } else {
 
            if (!empty($wantedStatuses)) {
                $attendances = $attendances->filter(
                    fn ($a) => in_array(strtoupper($a['status'] ?? ''), $wantedStatuses, true)
                )->values();
            }
 
            // Group 1: no punch-in (absent / leave / holiday ...) pinned on top
            $noPunch = $attendances->filter(fn ($a) => empty($a['check_in']))->values();
 
            // Group 2: has punch-in, earliest first
            $hasPunch = $attendances
                ->filter(fn ($a) => !empty($a['check_in']))
                ->sortBy(fn ($a) => strtotime(($a['date'] ?? '1970-01-01') . ' ' . $a['check_in']))
                ->values();
 
            // Pre-format display values once (used by the blade AND the CSV export)
            $rows = $noPunch->concat($hasPunch)->values()->map(function ($a) {
                $a['display_date']      = $this->formatDate($a['date'] ?? null);
                $a['display_check_in']  = $this->formatTime($a['check_in'] ?? null);
                $a['display_check_out'] = $this->formatTime($a['check_out'] ?? null);
                $a['display_hours']     = $a['total_hours']
                    ?? $this->formatSeconds((int) ($a['duration_seconds'] ?? 0));
 
                return $a;
            });
        }
 
        $totalRecords = $rows->count();
 
        /* -----------------------------------------------------
         | 9. CSV EXPORT (full filtered result, not just one page)
         ----------------------------------------------------- */
        if ($request->query('export') === 'csv') {
            return $this->exportAttendanceCsv($rows, $mode, $date, $month, $year, $shift);
        }
 
        /* -----------------------------------------------------
         | 10. PAGINATION (25 per page, filters kept in URL)
         ----------------------------------------------------- */
        $perPage   = 25;
        $page      = max((int) $request->query('page', 1), 1);
        $lastPage  = max((int) ceil($totalRecords / $perPage), 1);
        $page      = min($page, $lastPage);
 
        $paginator = new LengthAwarePaginator(
            $rows->forPage($page, $perPage)->values(),
            $totalRecords,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
 
        return view('nightshift.attendance.list_attendance', [
            'mode'           => $mode,
            'attendances'    => $mode === 'daily'   ? $paginator : collect(),
            'monthlySummary' => $mode === 'monthly' ? $paginator : null,
            'paginator'      => $paginator,
            'totalRecords'   => $totalRecords,
            'presentCount'   => $presentCount,
            'statusCounts'   => $statusCounts,
            'date'           => $date,
            'month'          => $month,
            'year'           => $year,
            'query'          => $query,
            'shift'          => $shift,
            'status'         => $status,
        ]);
 
    } catch (\Exception $e) {
        \Log::error('Night Attendance Error: ' . $e->getMessage());
 
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}
 
/* =========================================================
 | CSV EXPORT
 ========================================================= */
private function exportAttendanceCsv(Collection $rows, string $mode, string $date, int $month, int $year, string $shift)
{
    $period   = $mode === 'daily' ? $date : sprintf('%d-%02d', $year, $month);
    $filename = "night_attendance_{$mode}_{$period}_{$shift}.csv";
 
    return response()->streamDownload(function () use ($rows, $mode) {
 
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel opens it correctly
 
        if ($mode === 'daily') {
 
            fputcsv($out, [
                '#', 'Employee', 'Code', 'Company', 'Shift', 'Date',
                'Punch In', 'Punch Out', 'Total Hours', 'Source', 'Status',
            ]);
 
            foreach ($rows as $i => $a) {
                fputcsv($out, [
                    $i + 1,
                    $a['employee_name'] ?? '',
                    $a['employee_code'] ?? '',
                    $a['company_name'] ?? '',
                    $a['shift']['shift_name'] ?? '',
                    $a['display_date'] ?? '',
                    $a['display_check_in'] ?? '',
                    $a['display_check_out'] ?? '',
                    $a['display_hours'] ?? '',
                    $a['source'] ?? '',
                    ucwords(strtolower(str_replace('_', ' ', $a['status'] ?? ''))),
                ]);
            }
 
        } else {
 
            fputcsv($out, [
                '#', 'Employee', 'Code', 'Company', 'Shift', 'Days Marked',
                'Present', 'Late', 'Absent', 'On Leave', 'Half Day', 'Total Hours',
            ]);
 
            foreach ($rows as $i => $r) {
                fputcsv($out, [
                    $i + 1,
                    $r['employee_name'] ?? '',
                    $r['employee_code'] ?? '',
                    $r['company_name'] ?? '',
                    $r['shift']['shift_name'] ?? '',
                    $r['days_marked'],
                    $r['counts']['PRESENT'],
                    $r['counts']['LATE'],
                    $r['counts']['ABSENT'],
                    $r['counts']['ON_LEAVE'],
                    $r['half_days'],
                    $r['total_hours'],
                ]);
            }
        }
 
        fclose($out);
 
    }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
}
 
/* =========================================================
 | HELPERS
 ========================================================= */
 
/** 93784 => "26:03:04" (works above 24 hours, unlike gmdate) */
private function formatSeconds(int $seconds): string
{
    $seconds = max($seconds, 0);
 
    return sprintf('%02d:%02d:%02d', intdiv($seconds, 3600), intdiv($seconds % 3600, 60), $seconds % 60);
}
 
private function formatTime($value): string
{
    if (empty($value)) {
        return '';
    }
 
    try {
        return Carbon::parse($value)->format('h:i A');
    } catch (\Exception $e) {
        return '';
    }
}
 
private function formatDate($value): string
{
    if (empty($value)) {
        return '';
    }
 
    try {
        return Carbon::parse($value)->format('d-m-Y');
    } catch (\Exception $e) {
        return '';
    }
}

public function employee_attandance($id, Request $request)
{
    $token = session('token');
 
    if (!$token) {
        return redirect()->route('admin.login')->with('error', 'Please login first.');
    }
 
    try {
 
        /* -----------------------------------------------------
         | 1. FILTERS
         ----------------------------------------------------- */
        $month  = min(max((int) $request->query('month', now()->month), 1), 12);
        $year   = (int) $request->query('year', now()->year) ?: now()->year;
        $status = trim(strtolower($request->query('status', '')));
 
        $statusGroups = [
            'half_day' => ['HALF_DAY', '1ST_HALF_DAY', '2ND_HALF_DAY'],
        ];
 
        $wantedStatuses = $status !== ''
            ? ($statusGroups[$status] ?? [strtoupper($status)])
            : [];
 
        /* -----------------------------------------------------
         | 2. FETCH + THIS EMPLOYEE'S EVENING/NIGHT RECORDS
         ----------------------------------------------------- */
        $response = Http::withToken($token)
            ->get(config('services.api.base_url') . '/api/attendance');
 
        if ($response->failed()) {
            return back()->with('error', 'Failed to fetch attendance data.');
        }
 
        $allRecords = collect($response->json())
            ->filter(function ($a) use ($id) {
                return isset($a['employee_id'])
                    && (string) $a['employee_id'] === (string) $id
                    && !empty($a['date'])
                    && in_array((int) ($a['shift']['id'] ?? 0), [2, 3], true);
            })
            ->values();
 
        /* -----------------------------------------------------
         | 3. EMPLOYEE PROFILE (from ALL records, not the filtered ones)
         ----------------------------------------------------- */
        $latest = $allRecords
            ->sortByDesc(fn ($a) => strtotime($a['date']))
            ->first();
 
        $employee = $latest ? [
            'employee_id'   => $latest['employee_id']   ?? $id,
            'employee_name' => $latest['employee_name'] ?? null,
            'employee_code' => $latest['employee_code'] ?? null,
            'company_name'  => $latest['company_name']  ?? null,
            'shift'         => $latest['shift']         ?? null,
        ] : null;
 
        /* -----------------------------------------------------
         | 4. DE-DUPLICATE (one record per date) + MONTH/YEAR
         ----------------------------------------------------- */
        $period = $allRecords
            ->filter(function ($a) use ($month, $year) {
                $d = Carbon::parse($a['date']);
 
                return $d->month === $month && $d->year === $year;
            })
            ->groupBy(fn ($a) => Carbon::parse($a['date'])->format('Y-m-d'))
            ->map(function ($group) {
                return $group->sortByDesc(function ($a) {
                    $completeness = (!empty($a['check_in']) ? 1 : 0) + (!empty($a['check_out']) ? 1 : 0);
                    $checkInTime  = !empty($a['check_in']) ? strtotime($a['check_in']) : 0;
 
                    return $completeness * 10000000000 + $checkInTime;
                })->first();
            })
            ->values();
 
        /* -----------------------------------------------------
         | 5. SUMMARY + STATUS COUNTS (before status filter)
         ----------------------------------------------------- */
        $statusCounts = $period
            ->groupBy(fn ($a) => strtoupper($a['status'] ?? 'UNKNOWN'))
            ->map->count()
            ->all();
 
        $summary = $this->buildAttendanceSummary($period, $statusCounts);
 
        $presentCount = $summary['present'] + $summary['late'];
 
        /* -----------------------------------------------------
         | 6. STATUS FILTER
         ----------------------------------------------------- */
        $records = $period;
 
        if (!empty($wantedStatuses)) {
            $records = $records->filter(
                fn ($a) => in_array(strtoupper($a['status'] ?? ''), $wantedStatuses, true)
            )->values();
        }
 
        /* -----------------------------------------------------
         | 7. SORT (newest date first) + DISPLAY VALUES
         ----------------------------------------------------- */
        $records = $records
            ->sortByDesc(fn ($a) => strtotime($a['date'] . ' ' . ($a['check_in'] ?? '00:00:00')))
            ->values()
            ->map(function ($a) {
                $a['display_date']      = $this->formatDate($a['date'] ?? null);
                $a['display_weekday']   = Carbon::parse($a['date'])->format('l');
                $a['display_check_in']  = $this->formatTime($a['check_in'] ?? null);
                $a['display_check_out'] = $this->formatTime($a['check_out'] ?? null);
                $a['display_hours']     = $a['total_hours']
                    ?? $this->formatSeconds((int) ($a['duration_seconds'] ?? 0));
 
                return $a;
            });
 
        /* -----------------------------------------------------
         | 8. CSV EXPORT (filtered month)
         ----------------------------------------------------- */
        if ($request->query('export') === 'csv') {
            return $this->exportEmployeeAttendanceCsv($records, $employee, $month, $year);
        }
 
        return view('nightshift.attendance.employee_attendance', [
            'attendances'  => $records,
            'employee'     => $employee,
            'summary'      => $summary,
            'statusCounts' => $statusCounts,
            'presentCount' => $presentCount,
            'month'        => $month,
            'year'         => $year,
            'status'       => $status,
        ]);
 
    } catch (\Exception $e) {
        \Log::error('Night Employee Attendance Error: ' . $e->getMessage());
 
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}
 
/* =========================================================
 | SUMMARY
 ========================================================= */
private function buildAttendanceSummary(Collection $records, array $statusCounts): array
{
    $count = fn (string ...$keys) => array_sum(array_map(fn ($k) => $statusCounts[$k] ?? 0, $keys));
 
    $present   = $count('PRESENT');
    $late      = $count('LATE', 'LATE_EARLY_OUT');
    $absent    = $count('ABSENT');
    $onLeave   = $count('ON_LEAVE', 'SHORT_LEAVE');
    $halfDays  = $count('HALF_DAY', '1ST_HALF_DAY', '2ND_HALF_DAY');
    $earlyOut  = $count('EARLY_OUT');
    $holidays  = $count('HOLIDAY', 'WEEK_OFF');
 
    // Days the employee was actually expected to work (holidays / week-offs excluded)
    $workingDays = max($records->count() - $holidays, 0);
 
    // Half days count as 0.5 of a worked day
    $attended = $present + $late + $earlyOut + ($halfDays * 0.5);
 
    $totalSeconds = (int) $records->sum(fn ($a) => $a['duration_seconds'] ?? 0);
    $workedDays   = $records->filter(fn ($a) => ($a['duration_seconds'] ?? 0) > 0)->count();
 
    return [
        'present'         => $present,
        'late'            => $late,
        'absent'          => $absent,
        'on_leave'        => $onLeave,
        'half_days'       => $halfDays,
        'early_out'       => $earlyOut,
        'holidays'        => $holidays,
        'days_marked'     => $records->count(),
        'working_days'    => $workingDays,
        'attendance_rate' => $workingDays > 0 ? (int) round(($attended / $workingDays) * 100) : 0,
        'total_seconds'   => $totalSeconds,
        'total_hours'     => $this->formatSeconds($totalSeconds),
        'avg_hours'       => $workedDays > 0 ? $this->formatSeconds((int) round($totalSeconds / $workedDays)) : '00:00:00',
    ];
}
 
/* =========================================================
 | CSV EXPORT
 ========================================================= */
private function exportEmployeeAttendanceCsv(Collection $records, ?array $employee, int $month, int $year)
{
    $code     = $employee['employee_code'] ?? 'employee';
    $filename = sprintf('attendance_%s_%d-%02d.csv', $code, $year, $month);
 
    return response()->streamDownload(function () use ($records, $employee) {
 
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
 
        fputcsv($out, ['Employee', $employee['employee_name'] ?? '', 'Code', $employee['employee_code'] ?? '']);
        fputcsv($out, []);
        fputcsv($out, ['#', 'Date', 'Day', 'Shift', 'Punch In', 'Punch Out', 'Total Hours', 'Source', 'Status']);
 
        foreach ($records as $i => $a) {
            fputcsv($out, [
                $i + 1,
                $a['display_date'] ?? '',
                $a['display_weekday'] ?? '',
                $a['shift']['shift_name'] ?? '',
                $a['display_check_in'] ?? '',
                $a['display_check_out'] ?? '',
                $a['display_hours'] ?? '',
                $a['source'] ?? '',
                ucwords(strtolower(str_replace('_', ' ', $a['status'] ?? ''))),
            ]);
        }
 
        fclose($out);
 
    }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
}

    public function list_leaves() {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error','Please login first.');
        }

        try {
            $response = Http::withToken($token)
    ->get(config('services.api.base_url') . '/api/leave-requests');
            if ($response->status() === 401) {
                return redirect()->route('admin.login')->with('error','Unauthorized. Please login again.');
            }

            $leaves = $response->json();
            $leaves = is_array($leaves)? $leaves: [$leaves];

            $employeeResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/employees', [
        'page'  => 1,
        'limit' => 200,
    ]);
            $employeeData = $employeeResponse->json();
            $employees = $employeeData['data'] ?? [];

            $shiftEmployeeIds = collect($employees)->filter(function ($emp) {
                return in_array(
                    (int) ($emp['shift_id'] ?? 0),
                    [2, 3]
                );
            })->pluck('id')->map(fn($id) => (int) $id)->toArray();

            $pendingLeaves = collect($leaves)->filter(function ($leave) {
                    return strtoupper($leave['status'] ?? '') === 'PENDING';
            })->filter(function ($leave) use ($shiftEmployeeIds) {
                return in_array(
                    (int) ($leave['employee_id'] ?? 0),
                    $shiftEmployeeIds
                );
            })->map(function ($leave) use ($employees) {
                $employee = collect($employees)->firstWhere(
                        'id',
                        $leave['employee_id']
                    );
                $leave['employee_name'] =trim(($employee['first_name'] ?? '') .' ' .($employee['last_name'] ?? ''));
                $leave['shift_id'] =$employee['shift_id'] ?? null;
                    return $leave;
            })->sortByDesc(function ($leave) {
                return \Carbon\Carbon::parse(
                    $leave['requested_at'] ?? now()
                );
            })->values();

            $totalPending = $pendingLeaves->count();

            return view(
                'nightshift.leaves.pending_leaves',
                [
                    'leaves'       => $pendingLeaves,
                    'totalPending' => $totalPending,
                ]
            );

        } catch (\Exception $e) {

            \Log::error(
                'Night Leave Error: ' .
                $e->getMessage()
            );

            return back()->with(
                'error',
                'Something went wrong.'
            );
        }
    }

    public function leaves_details($id)
    {
        $token = session('token');
        if (!$token) {

            return redirect()
                ->route('admin.login')
                ->with('error', 'Please login first.');
        }

        try {
$response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept'        => 'application/json',
    ])->get(config('services.api.base_url') . "/api/leave-requests/{$id}");
            if ($response->status() === 401) {
                return redirect()
                    ->route('admin.login')
                    ->with('error', 'Unauthorized. Please login again.');
            }
            if ($response->failed()) {

                return back()->with(
                    'error',
                    'Failed to fetch leave details.'
                );
            }
            $responseData = $response->json();

            $data = $responseData['data'] ?? $responseData;

            $formattedData = [

                'employee' => $data['employee'] ?? [
                    'name'        => $data['employee_name'] ?? 'N/A',
                    'code'        => $data['employee_code'] ?? 'N/A',
                    'department'  => $data['department_name'] ?? 'N/A',
                    'designation' => $data['designation'] ?? 'N/A',
                    'email'       => $data['email'] ?? 'N/A',
                    'phone'       => $data['phone'] ?? 'N/A',
                ],

                'leave_request' => $data['leave_request'] ?? [
                    'id'              => $data['id'] ?? 0,
                    'leave_type_name' => $data['leave_type_name'] ?? 'N/A',
                    'start_date'      => $data['start_date'] ?? null,
                    'end_date'        => $data['end_date'] ?? null,
                    'requested_at'    => $data['requested_at'] ?? null,
                    'reason'          => $data['reason'] ?? 'N/A',
                    'status'          => $data['status'] ?? 'pending',
                ],

                'balances' => $data['balances'] ?? [],

                'history' => $data['history'] ?? [],
            ];

            return view(
                'nightshift.leaves.view_leave_detail',
                [
                    'data' => $formattedData
                ]
            );

        } catch (\Exception $e) {

            \Log::error(
                'Leave Detail Error: ' .
                $e->getMessage()
            );

            return back()->with(
                'error',
                'Something went wrong: ' .
                $e->getMessage()
            );
        }
    }

    public function show_announcement() {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }

        try {
            $response = Http::withToken($token)
    ->get(config('services.api.base_url') . '/api/announcements');
            if ($response->failed()) {
                return back()->with('error','Failed to fetch announcements.');
            }
            $announcements = $response->json();
            $announcements = is_array($announcements)? $announcements: [$announcements];
            return view(
                'nightshift.announcement.list_announcement',
                compact('announcements')
            );
        } catch (\Exception $e) {
            \Log::error('Announcement Error: ' . $e->getMessage());
            return back()->with(
                'error',
                'Something went wrong.'
            );
        }
    }

    public function list_policy(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }
        try {
            $response = Http::withToken($token)
    ->get(config('services.api.base_url') . '/api/company-policy');
            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to fetch company policies.');
            }
            $policies = $response->json();
            return view(
                'nightshift.company_policy.list_policy',
                compact('policies')
            );
        } catch (\Exception $e) {
            \Log::error('Announcement Error: ' . $e->getMessage());
            return back()->with(
                'error',
                'Something went wrong.'
            );
        }    
    }

    public function company_list() {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error','Please login to access company details.');
        }

        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/companies');
            if ($response->failed()) {
                return redirect()->back()->with('error','Failed to fetch companies.');
            }

            $companies = $response->json();

            if (isset($companies['data'])) {
                $companies = $companies['data'];
            }

            return view(
                'nightshift.company.company_list',compact('companies')
            );

        } catch (\Exception $e) {
            \Log::error(
                'Company List Error: ' .
                $e->getMessage()
            );
            return redirect()->back()->with('error','Something went wrong.');
        }
    }

    public function department_list() {
        $token = session('token');
        if (!$token) {

            return redirect()->route('admin.login')->with('error','Please login to access this page.');
        }

        try {
            $departmentsResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/departments');
            if ($departmentsResponse->failed()) {
                $error =$departmentsResponse->json('message')?? 'Failed to fetch departments.';
                return redirect()->back()->with('error', $error);
            }

            $departments = collect(
                $departmentsResponse->json()
            );

            $companiesResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/companies');

            if ($companiesResponse->failed()) {
                $error =$companiesResponse->json('message')?? 'Failed to fetch companies.';
                return redirect()->back()->with('error', $error);
            }

            $companies = collect(
                $companiesResponse->json()
            );

            $departments = $departments->map(function ($dept) use ($companies) {
                $company = $companies->firstWhere('id',$dept['company_id']);
                $dept['company_name'] =$company['name'] ?? 'N/A';
                return $dept;
            });

            return view('nightshift.department.department_list',['departments' => $departments]);

        } catch (\Exception $e) {
            \Log::error(
                'Department Error: ' .
                $e->getMessage()
            );
            return redirect()->back()->with('error','Something went wrong: ' .$e->getMessage());
        }
    }

    public function holidays_list(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error','Please login to access holidays.');
        }

        try {

            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/holidays');
            if ($response->failed()) {
                return redirect()->route('nightshift.dashboard')->with('error','Failed to fetch holidays.');
            }
            $holidays = $response->json();

            if (isset($holidays['data'])) {
                $holidays = $holidays['data'];
            }

            usort($holidays, function ($a, $b) {
                $monthDayA = date('md',
                    strtotime($a['date'])
                );

                $monthDayB = date(
                    'md',
                    strtotime($b['date'])
                );

                return $monthDayA <=> $monthDayB;
            });

            return view('nightshift.holidays.holidays_list',compact('holidays'));
        } catch (\Exception $e) {

            \Log::error('Holiday Fetch Error: ' .$e->getMessage());

            return redirect()->route('nightshift.dashboard')->with('error','Error fetching holidays: ' .$e->getMessage()
            );
        }
    }
}
