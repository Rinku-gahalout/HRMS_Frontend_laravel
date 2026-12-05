<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class IndexPageController extends Controller
{
public function index()
{
    $employeeId = session('employee_id');
    $token = session('token');

    try {

        $attendanceResponse = Http::withToken($token)
            ->get(config('services.api.base_url') . "/api/attendance/employee/{$employeeId}");

        $leaveResponse = Http::withToken($token)
            ->get(config('services.api.base_url') . "/api/leave-requests/employee/{$employeeId}");

        $attendanceData = [];
        $leaveData = [];
        $todayAttendance = null;

        // Attendance Card Data
        $presentDays = 0;
        $totalDaysInMonth = now()->daysInMonth;

        if ($attendanceResponse->successful()) {

            $attendanceData = $attendanceResponse->json();

            // Prefer a still-open record (checked in, not yet checked out) —
            // but only if it's recent (today or yesterday). This covers
            // night-shift employees who checked in yesterday and haven't
            // punched out yet, while ignoring stale/abandoned open records
            // from further back, so flexible/morning/evening shift
            // employees still get a clean "Punch In" state each day.
            $today = now()->startOfDay();
            $yesterday = $today->copy()->subDay();

            $todayAttendance = collect($attendanceData)
                ->filter(function ($attendance) use ($today, $yesterday) {

                    if (empty($attendance['check_in']) || !empty($attendance['check_out'])) {
                        return false;
                    }

                    $checkInDate = \Carbon\Carbon::parse($attendance['check_in'])->startOfDay();

                    return $checkInDate->equalTo($today) || $checkInDate->equalTo($yesterday);
                })
                ->sortByDesc('date')
                ->first();

            if (!$todayAttendance) {
                $todayAttendance = collect($attendanceData)
                    ->firstWhere('date', now()->format('Y-m-d'));
            }

            $currentMonth = now()->month;
            $currentYear = now()->year;

            $presentDays = collect($attendanceData)
                ->filter(function ($attendance) use ($currentMonth, $currentYear) {
                    $date = \Carbon\Carbon::parse($attendance['date']);
                    return $date->month == $currentMonth
                        && $date->year == $currentYear
                        && in_array(
                            strtoupper($attendance['status']),
                            [
                                'PRESENT',
                                'EARLY_OUT',
                                'LATE',
                                'LATE_EARLY_OUT',
                                '1ST_HALF_DAY',
                                '2ND_HALF_DAY'
                            ]
                        );
                })
                ->count();
        }

        $currentMonthLeaves = 0;

        if ($leaveResponse->successful()) {
            $leaveData = $leaveResponse->json();

            if (!empty($leaveData['data']['leave_requests'])) {

                $currentMonthLeaves = collect($leaveData['data']['leave_requests'])
                    ->filter(function ($leave) {
                        $date = \Carbon\Carbon::parse($leave['start_date']);

                        return $date->month == now()->month
                            && $date->year == now()->year
                            && strtoupper($leave['status']) === 'APPROVED';
                    })
                    ->sum('leave_duration_days');
            }
        }

        return view(
            'frontend.index',
            compact(
                'attendanceData',
                'leaveData',
                'todayAttendance',
                'presentDays',
                'totalDaysInMonth',
                'currentMonthLeaves'
            )
        );

    } catch (\Exception $e) {

        return view('frontend.index')->withErrors([
            'error' => 'Server error: ' . $e->getMessage()
        ]);
    }
}

public function leave()
{
    $employeeId = session('employee_id');
    $token = session('token');
 
    try {
        $leaveData = [];
        $presentDays = 0;
        $totalDaysInMonth = now()->daysInMonth;
        $currentMonthLeaves = 0;
 
        // Attendance (for cards)
        $attendanceResponse = Http::withToken($token)
            ->get(config('services.api.base_url') . "/api/attendance/employee/{$employeeId}");
 
        if ($attendanceResponse->successful()) {
            $attendanceData = $attendanceResponse->json();
            $currentMonth = now()->month;
            $currentYear = now()->year;
 
            $presentDays = collect($attendanceData)
                ->filter(function ($attendance) use ($currentMonth, $currentYear) {
                    $date = \Carbon\Carbon::parse($attendance['date']);
                    return $date->month == $currentMonth
                        && $date->year == $currentYear
                        && in_array(
                            strtoupper($attendance['status']),
                            [
                                'PRESENT', 'EARLY_OUT', 'LATE',
                                'LATE_EARLY_OUT', '1ST_HALF_DAY', '2ND_HALF_DAY',
                                'SHORT_LEAVE', // NEW: short leave counts as attended
                            ]
                        );
                })
                ->count();
        }
 
        // Leaves
        $response = Http::withToken($token)
            ->get(config('services.api.base_url') . "/api/leave-requests/employee/{$employeeId}");
 
        if ($response->successful()) {
            $leaveData = $response->json();
 
            if (!empty($leaveData['data']['leave_requests'])) {
                $currentMonthLeaves = collect($leaveData['data']['leave_requests'])
                    ->filter(function ($leave) {
                        $date = \Carbon\Carbon::parse($leave['start_date']);
                        return $date->month == now()->month
                            && $date->year == now()->year
                            && strtoupper($leave['status']) === 'APPROVED';
                    })
                    ->sum('leave_duration_days');
            }
        }
 
        return view(
            'frontend.leave',
            compact('leaveData', 'presentDays', 'totalDaysInMonth', 'currentMonthLeaves')
        );
 
    } catch (\Exception $e) {
        return view('frontend.leave')->withErrors([
            'error' => 'Server error: ' . $e->getMessage()
        ]);
    }
}

public function upcoming_events()
{
    $token = session('token');
    $shiftId = session('shift_id');
    $employeeId = session('employee_id');

    if (!$token) {
        return redirect()->route('login');
    }

    try {

        // Attendance Card Data
        $presentDays = 0;
        $totalDaysInMonth = now()->daysInMonth;

        $attendanceResponse = Http::withToken($token)
            ->get(config('services.api.base_url') . "/api/attendance/employee/{$employeeId}");

        if ($attendanceResponse->successful()) {

            $attendanceData = $attendanceResponse->json();

            $currentMonth = now()->month;
            $currentYear = now()->year;

            $presentDays = collect($attendanceData)
                ->filter(function ($attendance) use ($currentMonth, $currentYear) {

                    $date = \Carbon\Carbon::parse($attendance['date']);

                    return $date->month == $currentMonth
                        && $date->year == $currentYear
                        && in_array(
                            strtoupper($attendance['status']),
                            [
                                'PRESENT',
                                'EARLY_OUT',
                                'LATE',
                                'LATE_EARLY_OUT',
                                '1ST_HALF_DAY',
                                '2ND_HALF_DAY'
                            ]
                        );
                })
                ->count();
        }

        // Leaves Card Data
        $currentMonthLeaves = 0;

        $leaveResponse = Http::withToken($token)
            ->get(config('services.api.base_url') . "/api/leave-requests/employee/{$employeeId}");

        if ($leaveResponse->successful()) {

            $leaveData = $leaveResponse->json();

            if (!empty($leaveData['data']['leave_requests'])) {

                $currentMonthLeaves = collect($leaveData['data']['leave_requests'])
                    ->filter(function ($leave) {
                        $date = \Carbon\Carbon::parse($leave['start_date']);

                        return $date->month == now()->month
                            && $date->year == now()->year
                            && strtoupper($leave['status']) === 'APPROVED';
                    })
                    ->sum('leave_duration_days');
            }
        }

        $celebrations = [
            'data' => []
        ];

        $response = Http::withToken($token)
            ->get(config('services.api.base_url') . '/api/celebrations');

        if ($response->successful()) {

            $responseData = $response->json();
            $allCelebrations = $responseData['data'] ?? [];

            $employeeResponse = Http::withToken($token)
                ->get(config('services.api.base_url') . '/api/employees', [
                    'limit' => 500
                ]);

            $shiftEmployeeIds = [];

            if ($employeeResponse->successful()) {

                $employees = $employeeResponse->json()['data'] ?? [];

                $shiftEmployeeIds = collect($employees)
                    ->filter(function ($employee) use ($shiftId) {
                        return isset($employee['shift_id'])
                            && $employee['shift_id'] == $shiftId;
                    })
                    ->pluck('id')
                    ->toArray();
            }

$filteredCelebrations = collect($allCelebrations)
    ->filter(function ($event) use ($shiftEmployeeIds, $shiftId) {

        if (($event['type'] ?? '') === 'HOLIDAY') {
            return true;
        }

        // If the logged-in user has no shift assigned, don't restrict by shift
        if (empty($shiftId)) {
            return true;
        }

        if (!isset($event['employee']['id'])) {
            return false;
        }

        return in_array($event['employee']['id'], $shiftEmployeeIds);
    })
    ->map(function ($event) {

        if (isset($event['employee']['name'])) {
            // Remove "null" from employee name
            $event['employee']['name'] = trim(
                str_ireplace('null', '', $event['employee']['name'])
            );
        }

        if (isset($event['message'])) {
            // Remove "null" from message
            $event['message'] = trim(
                preg_replace('/\s*null\b/i', '', $event['message'])
            );
        }

        return $event;
    })
    ->values()
    ->toArray();

            $celebrations = [
                'success' => true,
                'total'   => count($filteredCelebrations),
                'data'    => $filteredCelebrations
            ];
        }
        return view(
            'frontend.upcoming-events',
            compact(
                'celebrations',
                'presentDays',
                'totalDaysInMonth',
                'currentMonthLeaves'
            )
        );

    } catch (\Exception $e) {

        return view(
            'frontend.upcoming-events',
            [
                'celebrations' => ['data' => []],
                'presentDays' => 0,
                'totalDaysInMonth' => now()->daysInMonth,
                'currentMonthLeaves' => 0
            ]
        )->withErrors([
            'error' => 'Server error: ' . $e->getMessage()
        ]);
    }
}

    public function policy() {
        $token = session('token');

        try {
$response = Http::withToken($token)
    ->get(config('services.api.base_url') . '/api/company-policy');

            $policies = [];

            if ($response->successful()) {
                $policies = $response->json();
            }

            return view('frontend.policy', compact('policies'));

        } catch (\Exception $e) {
            return view('frontend.policy')->withErrors([
                'error' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }

public function team_members()
{
    $token = session('token');
    $shiftId = session('shift_id');
    $employeeCode = session('employee_code');

    try {

        $allEmployees = [];
        $page = 1;
        $totalPages = 1;

        do {

            $response = Http::withToken($token)
                ->get(config('services.api.base_url') . '/api/employees', [
                    'page' => $page,
                    'limit' => 100
                ]);

            if ($response->successful()) {

                $responseData = $response->json();

                $allEmployees = array_merge(
                    $allEmployees,
                    $responseData['data'] ?? []
                );

                $totalPages = $responseData['pagination']['totalPages'] ?? 1;

                $page++;

            } else {
                break;
            }

        } while ($page <= $totalPages);

        // Show only same-shift employees
        $employees = collect($allEmployees)
            ->filter(function ($employee) use ($shiftId, $employeeCode) {

                return isset($employee['shift_id'])
                    && $employee['shift_id'] == $shiftId
                    && $employee['employee_code'] != $employeeCode; // hide logged-in user

            })
            ->values()
            ->toArray();

        return view('frontend.team_member', [
            'employees' => $employees
        ]);

    } catch (\Exception $e) {

        return view('frontend.team_member')->withErrors([
            'error' => 'Server error: ' . $e->getMessage()
        ]);
    }
}

public function holidays()
{
    $token = session('token');

    try {
$response = Http::withToken($token)
    ->get(config('services.api.base_url') . '/api/holidays');

        $groupedHolidays = [];

        if ($response->successful()) {
            $holidays = $response->json();

            foreach ($holidays as $holiday) {
                $date = Carbon::parse($holiday['date']);

                $month = $date->format('F'); // January, February
                $formattedDate = $date->format('d M Y');
                $day = $date->format('l');

                $groupedHolidays[$month][] = [
                    'date' => $formattedDate,
                    'day' => $day,
                    'name' => $holiday['name']
                ];
            }
        }

        return view('frontend.holidays', compact('groupedHolidays'));

    } catch (\Exception $e) {
        return view('frontend.holidays')->withErrors([
            'error' => 'Server error: ' . $e->getMessage()
        ]);
    }
}

public function punch(Request $request)
{
    $user       = session('user');
    $token      = session('token');
    $deviceName = session('device_name') ?? '';

    // Auto-detect source from device_name (User-Agent)
    $source = $this->detectSource($deviceName);

    $type = $request->type === 'out' ? 'out' : 'in';

    // Default to today; override below only if a genuinely recent open
    // record exists (night-shift punch-out crossing midnight). Stale
    // records older than yesterday are ignored so punch-in always works.
    $attendanceDate = now()->format('Y-m-d');

    if ($type === 'out') {

        $attendanceResponse = Http::withToken($token)
            ->get(config('services.api.base_url') . "/api/attendance/employee/{$user['employee_id']}");

        if ($attendanceResponse->successful()) {

            $today = now()->startOfDay();
            $yesterday = $today->copy()->subDay();

            $openAttendance = collect($attendanceResponse->json())
                ->filter(function ($attendance) use ($today, $yesterday) {

                    if (empty($attendance['check_in']) || !empty($attendance['check_out'])) {
                        return false;
                    }

                    $checkInDate = \Carbon\Carbon::parse($attendance['check_in'])->startOfDay();

                    return $checkInDate->equalTo($today) || $checkInDate->equalTo($yesterday);
                })
                ->sortByDesc('date')
                ->first();

            if ($openAttendance) {
                $attendanceDate = $openAttendance['date'];
            }
        }
    }

    // Build exact payload — includes explicit "type" so the
    // Node API knows the real intent instead of guessing from DB state
    $payload = [
        "employee_id" => $user['employee_id'],
        "company_id"  => $user['company_id'],
        "date"        => $attendanceDate,
        "type"        => $type,
        "source"      => $source,
        "status"      => "PRESENT",
    ];

    if ($type === 'out') {
        $payload['check_out'] = now()->format('Y-m-d H:i:s');
    } else {
        $payload['check_in'] = now()->format('Y-m-d H:i:s');
    }

    // Send to Node API
    $response = Http::withToken($token)
        ->post(config('services.api.base_url') . '/api/attendance', $payload);

    if ($response->successful()) {
        return back()->with('success', 'Attendance sent successfully');
    }

    return back()->withErrors([
        'error' => $response->json()['message'] ?? 'API failed',
    ]);
}

// ✅ Detect source from User-Agent string
private function detectSource(string $userAgent): string
{
    $ua = strtolower($userAgent);

    if (str_contains($ua, 'android')) {
        return 'MOBILE';
    }

    if (
        str_contains($ua, 'iphone') ||
        str_contains($ua, 'ipad')
    ) {
        return 'MOBILE';
    }

    if (
        str_contains($ua, 'windows') ||
        str_contains($ua, 'macintosh') ||
        str_contains($ua, 'linux') ||
        str_contains($ua, 'x11')
    ) {
        return 'WEB';
    }

    return 'WEB'; // default fallback
}

public function leave_apply(Request $request)
{
    $token = session('token');
    $user = session('user');
 
    if (!$token || !$user) {
        return redirect()->route('login')
            ->with('error', 'Session expired');
    }
 
    $request->validate([
        'leave_type_id' => 'required',
        'start_date'    => 'required|date',
        'end_date'      => 'required|date',
        'leave_mode'    => 'required',
        'reason'        => 'required'
    ]);
 
    $startDate = \Carbon\Carbon::parse($request->start_date);
    $endDate   = \Carbon\Carbon::parse($request->end_date);
 
    /*
    |--------------------------------------------------------------------------
    | Validations
    |--------------------------------------------------------------------------
    */
 
    // End date must not be before start date
    if ($endDate->lt($startDate)) {
        return back()->with(
            'error',
            'End Date cannot be earlier than Start Date.'
        );
    }
 
    // First Half / Second Half / Early Out / Short Leave => Same day only
    if (
        in_array($request->leave_mode, [
            'first_half',
            'second_half',
            'early_out',
            'short_leave', // NEW
        ])
        &&
        !$startDate->equalTo($endDate)
    ) {
        return back()->with(
            'error',
            'First Half, Second Half, Early Out and Short Leave can only be applied for one day.'
        );
    }
 
    // Full Day + Half Day / Early Out => Minimum 2 dates
    if (
        in_array($request->leave_mode, [
            'full_day_first_half',
            'full_day_second_half',
            'full_day_early_out'
        ])
        &&
        $startDate->equalTo($endDate)
    ) {
        return back()->with(
            'error',
            'Full Day + Half Day / Early Out requires at least 2 dates.'
        );
    }
 
    /*
    |--------------------------------------------------------------------------
    | Leave Duration Type Mapping
    |--------------------------------------------------------------------------
    */
 
    switch ($request->leave_mode) {
        case 'full_day':
            $leaveDurationType = 'FULL_DAY';
            break;
        case 'first_half':
            $leaveDurationType = 'FIRST_HALF';
            break;
        case 'second_half':
            $leaveDurationType = 'SECOND_HALF';
            break;
        case 'early_out':
            $leaveDurationType = 'QUARTER_DAY';
            break;
        case 'short_leave': // NEW
            $leaveDurationType = 'SHORT_LEAVE';
            break;
        case 'full_day_first_half':
            $leaveDurationType = 'FULL_DAY_FIRST_HALF';
            break;
        case 'full_day_second_half':
            $leaveDurationType = 'FULL_DAY_SECOND_HALF';
            break;
        case 'full_day_early_out':
            $leaveDurationType = 'FULL_DAY_QUARTER';
            break;
        default:
            $leaveDurationType = 'FULL_DAY';
    }
 
    $payload = [
        'employee_id'         => (int) $user['employee_id'],
        'company_id'          => (int) $user['company_id'],
        'leave_type_id'       => (int) $request->leave_type_id,
        'start_date'          => $request->start_date,
        'end_date'            => $request->end_date,
        'reason'              => $request->reason,
        'leave_duration_type' => $leaveDurationType,
    ];
 
    $response = Http::withToken($token)
        ->post(
            config('services.api.base_url') . '/api/leave-requests',
            $payload
        );
 
    if ($response->successful()) {
        return redirect()
            ->route('leave.page')
            ->with('success', 'Leave applied successfully');
    }
 
    return back()->with(
        'error',
        $response->json()['message']
            ?? 'Failed to apply leave'
    );
}
}
