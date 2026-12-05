<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class LeaveController extends Controller
{
    // Approved leaves
    public function approved_leaves(Request $request){
    $token = session('token');
    if (!$token) {
        return redirect()->route('admin.login')
            ->with('error', 'Please login first.');
    }

    $response = Http::withToken($token)->get(config('services.api.base_url') . '/api/leave-requests');

    if ($response->status() === 401) {
        return redirect()->route('admin.login')
            ->with('error', 'Unauthorized. Please login again.');
    }

    $leaves = $response->json();

    // Get selected month safely
    $selectedMonth = (int) $request->get('month', Carbon::now()->month);
    if ($selectedMonth < 1 || $selectedMonth > 12) {
        $selectedMonth = Carbon::now()->month;
    }

    $search = trim($request->get('search', '')); // NEW

    $currentYear = Carbon::now()->year;

    // Filter APPROVED + selected month
    $approvedLeaves = collect($leaves)->filter(function ($leave) use ($selectedMonth, $currentYear) {
        $status = strtoupper($leave['status'] ?? '');
        if ($status !== 'APPROVED') {
            return false;
        }
        if (empty($leave['start_date'])) {
            return false;
        }
        $leaveDate = Carbon::parse($leave['start_date']);
        return $leaveDate->month == $selectedMonth &&
            $leaveDate->year == $currentYear;
    });

    // NEW: Filter by search term (employee name / company name)
    if (!empty($search)) {
        $searchLower = strtolower($search);
        $approvedLeaves = $approvedLeaves->filter(function ($leave) use ($searchLower) {
            $haystack = strtolower(
                ($leave['employee_name'] ?? '') . ' ' .
                ($leave['company_name'] ?? '')
            );
            return str_contains($haystack, $searchLower);
        });
    }

    $totalApproved = $approvedLeaves->count();
    $selectedMonthName = Carbon::createFromDate(
        Carbon::now()->year,
        $selectedMonth,
        1
    )->format('F');

    return view('admin.leaves.approved_leaves', [
        'leaves' => $approvedLeaves->values()->all(),
        'totalApproved' => $totalApproved,
        'selectedMonth' => $selectedMonth,
        'selectedMonthName' => $selectedMonthName,
        'search' => $search, // NEW - pass back to view
    ]);
}

    // Show a pending leaves
    public function pending_leaves(Request $request){   // NEW: add Request $request
    $token = session('token');
    if (!$token) {
        return redirect()->route('admin.login')->with('error', 'Please login first.');
    }

    $response = Http::withToken($token)->get(config('services.api.base_url') . '/api/leave-requests');

    if ($response->status() === 401) {
        return redirect()->route('admin.login')->with('error', 'Unauthorized. Please login again.');
    }

    $leaves = $response->json();

    $search = trim($request->get('search', '')); // NEW

    $pendingLeaves = collect($leaves)->filter(function ($leave) {
        return strtoupper($leave['status'] ?? '') === 'PENDING';
    });

    // NEW: Filter by search term
    if (!empty($search)) {
        $searchLower = strtolower($search);
        $pendingLeaves = $pendingLeaves->filter(function ($leave) use ($searchLower) {
            $haystack = strtolower(
                ($leave['employee_name'] ?? '') . ' ' .
                ($leave['company_name'] ?? '')
            );
            return str_contains($haystack, $searchLower);
        });
    }

    $totalPending = $pendingLeaves->count();
    $leaves = $pendingLeaves->values()->all();

    return view('admin.leaves.pending_leaves', compact('leaves', 'totalPending', 'search')); // pass search
}


public function all_employee_leaves()
{
    $token = session('token');

    if (!$token) {
        return redirect()->route('admin.login')
            ->with('error', 'Please login first.');
    }

    $response = Http::withToken($token)
        ->get(config('services.api.base_url') . '/api/leave-requests/employees');

    if ($response->status() === 401) {
        return redirect()->route('admin.login')
            ->with('error', 'Unauthorized. Please login again.');
    }

    if (!$response->successful()) {
        return back()->with('error', 'Unable to fetch employee leave data.');
    }

    $result = $response->json();

    // If your Node API returns:
    // { "success": true, "data": [...] }
    $leaves = collect($result['data'] ?? []);

    $totalLeaves = $leaves->count();
// dd($leaves,$totalLeaves);
    return view('admin.leaves.all_employee_leaves', [
        'leaves' => $leaves,
        'totalLeaves' => $totalLeaves,
    ]);
}

    // view employee leave details

    public function view_leave_detail($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }
        $response = Http::withToken($token)
    ->get(config('services.api.base_url') . "/api/leave-requests/{$id}");
        if ($response->status() === 401) {
            return redirect()->route('admin.login')->with('error', 'Unauthorized. Please login again.');
        }
        if (!$response->successful()) {
            return back()->with('error', 'Failed to fetch leave details.');
        }
        $data = $response->json();

        // dd($data);
        return view('admin.leaves.view_leave_detail', compact('data'));
    }

    
    // approvesd and reject the leave
    public function updateStatus(Request $request) {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }
        $leaveId = $request->leave_id;
        $status = strtoupper($request->status);
        $reason = $request->reason ?? null;
        if (!in_array($status, ['APPROVED', 'REJECTED'])) {
            return back()->with('error', 'Invalid leave status.');
        }
        if ($status === 'REJECTED' && !$reason) {
            return back()->with('error', 'Rejection reason is required.');
        }
        try {
            $leave = Http::withToken($token)
    ->get(config('services.api.base_url') . "/api/leave-requests/{$leaveId}");
            if ($leave->failed()) {
                return back()->with('error', 'Failed to fetch leave details.');
            }

            $leaveData = $leave->json()['leave_request'] ?? null;
            if (!$leaveData) {
                return back()->with('error', 'Leave request data not found.');
            }

            $leaveTypeId = $leaveData['leave_type_id'] ?? null;
            $leaveTypeName = $leaveData['leave_type_name'] ?? null;
            $leaveDurationDays = $leaveData['leave_duration_days'] ?? 0;
            $leaveDurationType = strtolower(trim($leaveData['leave_duration_type'] ?? ''));

            if (!$leaveTypeId || !$leaveTypeName) {
                return back()->with('error', 'Leave type information is missing.');
            }

            $decimalDuration = (float)$leaveDurationDays;
            if (strpos($leaveDurationType, '1st half') !== false || strpos($leaveDurationType, '2nd half') !== false) {
                $decimalDuration += 0.5;
            }

            $response = Http::withToken($token)
    ->put(config('services.api.base_url') . "/api/leave-requests/{$leaveId}/status", [
                'status' => $status,
                'reason' => $reason,
                'leave_type_id' => $leaveTypeId,
                'leave_type_name' => $leaveTypeName,
                'leave_duration' => $decimalDuration, 
            ]);
            if ($response->status() === 401) {
                return redirect()->route('admin.login')->with('error', 'Unauthorized. Please login again.');
            }

if ($response->failed()) {
    $errorMessage = $response->json('message') ?? 'Failed to update leave status.';
    return back()->with('error', $errorMessage);
}

if ($status === 'APPROVED') {
    return redirect()->route('approved.leaves')
        ->with('success', 'Leave approved successfully!');
}

return back()->with('success', 'Leave rejected successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Server error: ' . $e->getMessage());
        }
    }


    // edit employee leave balance

 public function edit_leaves($id)
    {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }
 
        $response = Http::withToken($token)
            ->get(config('services.api.base_url') . "/api/leave-requests/{$id}");
 
        if ($response->status() === 401) {
            return redirect()->route('admin.login')->with('error', 'Unauthorized. Please login again.');
        }
        if (!$response->successful()) {
            return back()->with('error', 'Failed to fetch leave details.');
        }
 
        $data = $response->json();
 
        return view('admin.leaves.edit_leaves', compact('data'));
    }

    // update employee leave balance
    public function update_leaves(Request $request, $id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }
        $balances = $request->input('balances', []);

        if (empty($balances)) {
            return back()->with('error', 'No balances to update.');
        }

        try {
            foreach ($balances as $balance) {
                $leaveTypeId = $balance['leave_type_id'] ?? null;
                $total = $balance['total'] ?? 0;
                $used = $balance['used'] ?? 0;
                $remaining = $balance['remaining'] ?? 0;

                \Log::info('Updating leave balance', [
                    'employee_id' => $id,
                    'leave_type_id' => $leaveTypeId,
                    'total' => $total,
                    'used' => $used,
                    'remaining' => $remaining,
                ]);

$response = Http::withToken($token)->put(
    config('services.api.base_url') . "/api/leave-requests/{$id}/update-balance",
    [
        'leave_type_id' => $leaveTypeId,
        'total' => $total,
        'used' => $used,
        'remaining' => $remaining,
    ]
);

                if ($response->failed()) {
                    $errorMessage = $response->json('message') ?? 'Failed to update leave balance.';
                    \Log::error('Leave balance update failed', [
                        'leave_type_id' => $leaveTypeId,
                        'response' => $response->body(),
                    ]);
                    return back()->with('error', "Error updating leave type ID {$leaveTypeId}: {$errorMessage}");
                }
            }
            return redirect()
                ->route('view.leave.details', ['id' => $id])
                ->with('success', 'Leave balances updated successfully!');

        } catch (\Exception $e) {
            \Log::error('Server error during leave update', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Server error: ' . $e->getMessage());
        }
    }


    // Show a single employee's full leave summary (balances + all leave requests)
public function employee_leave_detail($id)
{
    $token = session('token');

    if (!$token) {
        return redirect()->route('admin.login')
            ->with('error', 'Please login first.');
    }

    $response = Http::withToken($token)
        ->get(config('services.api.base_url') . "/api/leave-requests/employee/{$id}");

    if ($response->status() === 401) {
        return redirect()->route('admin.login')
            ->with('error', 'Unauthorized. Please login again.');
    }

    if (!$response->successful()) {
        return back()->with('error', 'Failed to fetch employee leave details.');
    }

    $result = $response->json();

    // Node API returns:
    // { success: true, data: { balance_leaves: [...], leave_requests: [...] } }
    $data = $result['data'] ?? [];

    return view('admin.leaves.employee_leave_detail', [
        'employeeId'    => $id,
        'balances'      => $data['balance_leaves'] ?? [],
        'leaveRequests' => $data['leave_requests'] ?? [],
    ]);
}

}