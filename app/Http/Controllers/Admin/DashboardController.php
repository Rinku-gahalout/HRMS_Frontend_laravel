<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function admin_dashboard(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }
        try {


            // Fetch Employees (existing)
        
            $firstResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/employees', [
        'page' => 1,
        'limit' => 10,
    ]);
            $firstData = $firstResponse->json();
            $pagination = $firstData['pagination'] ?? null;
            $totalEmployees = $pagination['total'] ?? 0;
            $totalPages = $pagination['totalPages'] ?? 1;
            $lastResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/employees', [
        'page' => $totalPages,
        'limit' => 10,
    ]);
            $lastData = $lastResponse->json();
            $employees = $lastData['data'] ?? [];
            $latestEmployees = collect($employees)
                ->sortByDesc(fn($emp) => Carbon::parse($emp['created_at'] ?? $emp['date_of_joining'] ?? now()))->take(5)->values()->all();


            // Fetch Attendance (existing)

            $attendanceResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/attendance');
            $attendances = $attendanceResponse->json();
            $attendances = is_array($attendances) ? $attendances : [$attendances];
            $today = Carbon::today();
            $todayAttendance = collect($attendances)->filter(fn($record) => Carbon::parse($record['date'])->isSameDay($today));
            $presentEmployeesCount = $todayAttendance->where('status', 'PRESENT')->count();
            $statusesOfInterest = ['ON_LEAVE', 'HALF_DAY', 'ABSENT', 'LATE'];
            $filteredAttendance = $todayAttendance
                ->filter(fn($rec) => in_array(strtoupper($rec['status']), $statusesOfInterest))->values()->all();


            // Fetch Pending Leaves

            $leaveResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/leave-requests');
            $leaves = $leaveResponse->json();
            $leaves = is_array($leaves) ? $leaves : [$leaves];
            $pendingLeaves = collect($leaves)->filter(fn($leave) => strtoupper($leave['status']) === 'PENDING');
            $pendingLeavesCount = $pendingLeaves->count();
            $latestPendingLeaves = $pendingLeaves->sortByDesc(fn($leave) => Carbon::parse($leave['requested_at'] ?? now()))->take(5)->values()->all();


            // Fetch Announcements

            $announcementResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/announcements');
            $announcements = $announcementResponse->json();
            $announcements = is_array($announcements) ? $announcements : [$announcements];
            $totalAnnouncements = count($announcements);
            $latestAnnouncements = collect($announcements)
                ->sortByDesc(fn($ann) => Carbon::parse($ann['published_at'] ?? now()))->take(5)->values()->all();


            // Fetch Company Policies

            $policyResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/company-policy');
            $policies = $policyResponse->json();
            $policies = is_array($policies) ? $policies : [$policies];
            $totalPolicies = count($policies);
            $latestPolicies = collect($policies)
                ->sortByDesc(fn($policy) => Carbon::parse($policy['created_at'] ?? now()))->take(5)->values()->all();


            return view('admin.dashboard', compact('latestEmployees','totalEmployees','presentEmployeesCount','filteredAttendance','latestPendingLeaves','pendingLeavesCount','totalAnnouncements','latestAnnouncements','totalPolicies','latestPolicies'));
            } catch (\Exception $e) {
                \Log::error('Error fetching data: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
  
      public function password_change_form(){
        return view('admin.change_password.form');
    }

public function change_password(Request $request)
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
            'Accept' => 'application/json',
        ])->put(
            config('services.api.base_url') . '/api/auth/change-password',
            [
                'current_password' => $request->current_password,
                'new_password' => $request->new_password,
                'confirm_password' => $request->confirm_password,
            ]
        );

        $result = $response->json();

        if ($response->successful()) {

            return redirect()
                ->back()
                ->with(
                    'success',
                    $result['message'] ?? 'Password changed successfully'
                );
        }

        return redirect()
            ->back()
            ->with(
                'error',
                $result['message'] ?? 'Failed to change password'
            );

    } catch (\Exception $e) {

        return redirect()
            ->back()
            ->with(
                'error',
                $e->getMessage()
            );
    }
}
}
