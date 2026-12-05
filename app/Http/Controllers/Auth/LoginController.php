<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LoginController extends Controller
{
    // Show login page
    public function showLoginForm()
    {
        return view('frontend.auth.login');
    }

    // Handle login form submission
public function loginEmployee(Request $request)
{
    $request->validate([
        'employee_code' => 'required',
        'password'      => 'required'
    ]);

    try {

        $response = Http::post(
            config('services.api.base_url') . '/api/auth/employee/login',
            [
                'employee_code' => $request->employee_code,
                'password'      => $request->password,
                'device_type'   => 'WEB',
                'device_name'   => $request->header('User-Agent')
            ]
        );

        if (!$response->successful()) {
            return back()->withErrors([
                'email' => $response->json()['message'] ?? 'Invalid credentials'
            ]);
        }

        $data = $response->json();

        $token        = $data['session']['token'];
        $employeeId   = $data['user']['employee_id'];
        $employeeCode = $data['user']['employee_code'];

        // Fetch employees list
        $employeesResponse = Http::withToken($token)
            ->get(config('services.api.base_url') . '/api/employees', [
                'page'  => 1,
                'limit' => 500
            ]);

        $designation = null;
        $lastName    = null;
        $firstName   = null;
        $shiftId     = null;

        if ($employeesResponse->successful()) {

            $employees = $employeesResponse->json('data', []);

            $employee = collect($employees)
                ->firstWhere('employee_code', $employeeCode);

            if ($employee) {

                $firstName   = $employee['first_name'] ?? '';
                $lastName    = $employee['last_name'] ?? '';
                $designation = $employee['designation'] ?? null;
                $shiftId     = $employee['shift_id'] ?? null;

                // Create proper full name
                $data['user']['full_name'] = trim(
                    $firstName . ' ' . $lastName
                );
            }
        }

        session([
            'token'         => $token,
            'employee_id'   => $employeeId,
            'employee_code' => $employeeCode,
            'designation'   => $designation,
            'last_name'     => $lastName,
            'shift_id'      => $shiftId,
            'device_name'   => $data['user']['device_name'],
            'user'          => $data['user']
        ]);

        return redirect()->route('index.page');

    } catch (\Exception $e) {

        return back()->withErrors([
            'email' => 'Server error: ' . $e->getMessage()
        ]);
    }
}

    public function logout() {
        session()->flush();
        return redirect()->route('login')->with('success', 'Logged out successfully');
    }
  
  public function changeemployeepassword(){
        return view('frontend.changepassword');
    }

    public function changePassword(Request $request)
{
    try {

        // =========================
        // Validation
        // =========================

        $request->validate([
            'old_password'     => 'required',
            'new_password'     => 'required|min:8',
            'confirm_password' => 'required|same:new_password',
        ]);

        // =========================
        // Session Data
        // =========================

        $token = session('token');
        $user  = session('user');

        if (!$token || !$user) {

            return redirect()
                ->route('login')
                ->with('error', 'Session expired');
        }

        // Employee Code
        $employeeCode = $user['employee_code'];

        // =========================
        // API Payload
        // =========================

        $payload = [
            'employee_code' => $employeeCode,
            'old_password'  => $request->old_password,
            'new_password'  => $request->new_password,
        ];

        // Check payload
        // dd($payload);

        // =========================
        // Change Password API
        // =========================

        $response = Http::withToken($token)
            ->asJson()
            ->post(
                config('services.api.base_url') .
                '/api/employees/change-password',
                $payload
            );

        // =========================
        // API Response
        // =========================

        $data = $response->json();

        // Debug response

        if ($response->successful()) {

            return redirect()
                ->route(
                    'employee.show',
                    ['id' => $employeeCode]
                )
                ->with(
                    'success',
                    $data['message']
                    ?? 'Password changed successfully'
                );
        }

        return back()->with(
            'error',
            $data['message']
            ?? 'Password change failed'
        );

    } catch (\Exception $e) {

        dd($e->getMessage());

        return back()->with(
            'error',
            'Server Error: ' . $e->getMessage()
        );
    }
}
} 