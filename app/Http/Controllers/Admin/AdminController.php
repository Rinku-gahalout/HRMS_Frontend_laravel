<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    public function login()
    {
        return view('login');
    } 

    public function authenticate(Request $request)
    {
        $request->validate([
            'employee_code' => 'required|string',
            'password' => 'required',
        ]);

        try {

            $response = Http::post(
    config('services.api.base_url') . '/api/auth/login', [
                'username' => $request->employee_code,
                'password' => $request->password,
                'device_type' => 'WEB',
                'device_name' => 'Browser',
            ]);

            if ($response->successful()) {

                $data = $response->json();

                $user = $data['user'];

                session([
                    'token' => $data['session']['token'],
                    'refresh_token' => $data['session']['refreshToken'],

                    'user' => [
                        'id' => $user['id'],
                        'employee_id' => $user['employee_id'],
                        'employee_code' => $user['employee_code'],
                        'full_name' => $user['full_name'],
                        'username' => $user['username'],
                        'role' => strtolower($user['role']),
                        'email' => $user['email'],
                    ]
                ]);

                $role = strtolower($user['role']);

                // Admin / HR
                if (in_array($role, ['admin', 'hr', 'team-leader'])) {
                    return redirect()->route('admin.dashboard');
                }

                // Night Manager
                if ($role === 'night-manager') {
                    return redirect()->route('nightshift.dashboard');
                }

                return redirect()->route('admin.login')
                    ->with('error', 'Unauthorized role.');
            }

            return back()->with(
                'error',
                $response->json('message') ?? 'Invalid credentials.'
            );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Unable to login. Please try again.'
            );
        }
    }

    public function logout(Request $request){
        $request->session()->flush();
        $request->session()->invalidate();
        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }
}
