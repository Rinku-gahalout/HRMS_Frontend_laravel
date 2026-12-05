<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class HolidaysController extends Controller
{
    public function list_holidays(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access holidays.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/holidays');
            if ($response->failed()) {
                return redirect()->route('admin.dashboard')->with('error', 'Failed to fetch holidays.');
            }
            $holidays = $response->json();
            if (isset($holidays['data'])) {
                $holidays = $holidays['data'];
            }
            usort($holidays, function ($a, $b) {
                $monthDayA = date('md', strtotime($a['date']));
                $monthDayB = date('md', strtotime($b['date']));
                return $monthDayA <=> $monthDayB;
            });
            return view('admin.holidays.holidays_list', compact('holidays'));
        } catch (\Exception $e) {
            \Log::error('Holiday Fetch Error: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')->with('error', 'Error fetching holidays: ' . $e->getMessage());
        }
    }

    public function create_holidays(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access this page.');
        }
        return view('admin.holidays.add_holidays');
    }

    public function store_holidays(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'holiday_type' => 'required|string',
            'applicable_to' => 'required|string',
            'description' => 'nullable|string',
        ]);
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to add a holiday.');
        }

        try {
            $payload = [
                'name' => $request->name,
                'date' => $request->date,
                'holiday_type' => strtoupper($request->holiday_type),
                'applicable_to' => strtoupper($request->applicable_to),
                'description' => $request->description,
            ];
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->post(config('services.api.base_url') . '/api/holidays', $payload);
            if ($response->successful()) {
                return redirect()->route('holidays.list')->with('success', 'Holiday added successfully!');
            } else {
                $errorMessage = $response->json('message') ?? 'Failed to add holiday.';
                return redirect()->back()->withInput()->with('error', $errorMessage);
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    

    public function edit_holidays($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to continue.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . "/api/holidays/{$id}");
            if ($response->failed()) {
                return redirect()->route('holidays.list')->with('error', 'Failed to fetch holiday details.');
            }
            $holiday = $response->json();
            return view('admin.holidays.edit_holidays', compact('holiday'));
        } catch (\Exception $e) {
            \Log::error('Holiday Fetch Error: ' . $e->getMessage());
            return redirect()->route('holidays.list')->with('error', 'Error fetching holiday: ' . $e->getMessage());
        }
    }

    public function update_holidays(Request $request, $id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to continue.');
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'holiday_type' => 'required|string',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->put(config('services.api.base_url') . "/api/holidays/{$id}", $validated);
            if ($response->successful()) {
                return redirect()->route('holidays.list')->with('success', 'Holiday updated successfully.');
            }
            return redirect()->route('holidays.edit', $id)->with('error', 'Failed to update holiday.');
        } catch (\Exception $e) {
            \Log::error('Holiday Update Error: ' . $e->getMessage());
            return redirect()->route('holidays.edit', $id)->with('error', 'Error updating holiday: ' . $e->getMessage());
        }
    }

    public function delete_holidays($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to continue');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->delete(config('services.api.base_url') . "/api/holidays/{$id}");
            if ($response->successful()) {
                return redirect()->route('holidays.list')->with('success', 'Holiday deleted successfully.');
            }
            return redirect()->route('holidays.list')->with('error', 'Failed to delete holiday.');
        } catch (\Exception $e) {
            \Log::error('Holiday Delete Error: ' . $e->getMessage());
            return redirect()->route('holidays.list')->with('error', 'Error deleting holiday: ' . $e->getMessage());
        }
    }
  
  public function admin_upcoming_events()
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
        'admin.celebration.admin_upcoming-events', 
        compact( 
            'celebrations', 
            'presentDays', 
            'totalDaysInMonth', 
            'currentMonthLeaves' 
        ) 
    ); 

} catch (\Exception $e) { 

    return view( 
        'admin.celebration.admin_upcoming-events', 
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
}