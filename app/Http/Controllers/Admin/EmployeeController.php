<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class EmployeeController extends Controller
{

public function list_employee(Request $request){
    $token = session('token');
    if (!$token) {
        return redirect()->route('admin.login')->with('error', 'Please login to access employees.');
    }

    $page   = (int) $request->query('page', 1);
    $search = trim($request->query('search', ''));
    $limit  = 10;

    try {
        if (!empty($search)) {
            // SEARCH MODE: pull a large batch from API, filter locally, paginate manually
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token
            ])->get(config('services.api.base_url') . '/api/employees', [
                'page'  => 1,
                'limit' => 1000, // large enough to cover all employees; adjust if you have more
            ]);

            $data = $response->json();

            if (isset($data['error']) && $data['error'] === 'jwt expired') {
                session()->forget('token');
                return redirect()->route('admin.login')->with('error', 'Session expired. Please login again.');
            }

            $allEmployees = $response->successful() ? ($data['data'] ?? []) : [];

            // Filter by name, email, employee_code, designation
            $searchLower = strtolower($search);
            $filtered = array_values(array_filter($allEmployees, function ($emp) use ($searchLower) {
                $haystack = strtolower(
                    ($emp['first_name'] ?? '') . ' ' .
                    ($emp['last_name'] ?? '') . ' ' .
                    ($emp['email'] ?? '') . ' ' .
                    ($emp['employee_code'] ?? '') . ' ' .
                    ($emp['designation'] ?? '')
                );
                return str_contains($haystack, $searchLower);
            }));

            $total = count($filtered);
            $totalPages = max((int) ceil($total / $limit), 1);
            $page = min($page, $totalPages);

            $offset = ($page - 1) * $limit;
            $employees = array_slice($filtered, $offset, $limit);

            $pagination = [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'totalPages' => $totalPages,
            ];

        } else {
            // NORMAL MODE: use API pagination as before
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token
            ])->get(config('services.api.base_url') . '/api/employees', [
                'page' => $page,
                'limit' => $limit,
            ]);

            $data = $response->json();

            if (isset($data['error']) && $data['error'] === 'jwt expired') {
                session()->forget('token');
                return redirect()->route('admin.login')->with('error', 'Session expired. Please login again.');
            }

            if ($response->successful()) {
                $employees = $data['data'] ?? [];
                $pagination = $data['pagination'] ?? [
                    'total' => count($employees),
                    'page' => $page,
                    'limit' => $limit,
                    'totalPages' => 1
                ];
            } else {
                $employees = [];
                $pagination = ['total' => 0, 'page' => 1, 'limit' => $limit, 'totalPages' => 1];
            }
        }

        return view('admin.employee.list_employee', compact('employees', 'pagination', 'search'));

    } catch (\Exception $e) {
        \Log::error('Error fetching employees: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Failed to fetch employees. Please try again.');
    }
}
  
  public function past_employees(Request $request)
    {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access past employees.');
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ])->get(config('services.api.base_url') . '/api/employees', [
                'page' => 1,
                'limit' => 200,
            ]);

            if ($response->failed()) {
                return back()->with('error', 'Failed to fetch past employees.');
            }

            $data = $response->json();
            $employees = collect($data['data'] ?? [])->filter(function ($emp) {
                $status = strtolower($emp['status'] ?? 'active');
                return $status === 'inactive';
            })->values()->all();

            return view('admin.employee.past_employees', compact('employees'));
        } catch (\Exception $e) {
            \Log::error('Past employees error: ' . $e->getMessage());
            return back()->with('error', 'Failed to load past employees.');
        }
    }

    public function create_employee(Request $request) {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please log in to continue.');
        }

        try {
            // Companies
            $companyResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token
    ])->get(config('services.api.base_url') . '/api/companies');
            if ($companyResponse->failed()) {
                return back()->with('error', 'Unable to fetch company data.');
            }
            $companies = $companyResponse->json()['data']?? $companyResponse->json();

            // Departments
            $departmentResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token
    ])->get(config('services.api.base_url') . '/api/departments');
            $departments = $departmentResponse->ok()? $departmentResponse->json()['data']?? $departmentResponse->json(): [];

            // Shifts
            $shiftResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token
    ])->get(config('services.api.base_url') . '/api/shifts');
            $shifts = $shiftResponse->ok()? $shiftResponse->json()['data']?? $shiftResponse->json(): [];

            return view('admin.employee.create_employee', [
                'companies' => $companies,
                'departments' => $departments,
                'shifts' => $shifts,
            ]);

        } catch (\Exception $e) {

            return back()->with('error', 'Server error: ' . $e->getMessage());
        }
    }

    public function store_employee(Request $request){
        $request->validate([
            'company_id' => 'required|integer',
            'employee_code' => 'required|string',
            'first_name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'department_id' => 'required|integer',
            'status' => 'required|string',
            'shift_id' => 'required|integer',
            'role' => 'required|in:Admin,HR,Team-Leader,Employee,Night-Manager',
        ]);
        try {
            $payload = [
                'company_id' => $request->company_id,
                'employee_code' => $request->employee_code,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => $request->password,
                'phone' => $request->primary_phone,
                'department_id' => $request->department_id,
                'designation' => $request->designation ?? null,
                'date_of_joining' => $request->joining_date ?? null,
                'date_of_birth' => $request->date_of_birth ?? null,
                'status' => strtoupper($request->status),
                'shift_id' => $request->shift_id,
                'role' => $request->role,
                'father_name' => $request->father_name ?? null,
                'mother_name' => $request->mother_name ?? null,
                'alternate_phone' => $request->alternate_phone ?? null,
                'current_address' => $request->current_address ?? null,
                'permanent_address' => $request->permanent_address ?? null,
                'last_working_day' => $request->last_working_day ?? null,
                'bank_details' => [],
            ];

if ($request->bank_name) {
    foreach ($request->bank_name as $key => $bank) {
        $payload['bank_details'][] = [
            'bank_name'      => $bank,
            'ifsc_code'      => $request->ifsc_code[$key]      ?? null,
            'account_number' => $request->account_number[$key] ?? null,
            'aadhaar_number' => $request->aadhaar_number[$key] ?? null,
            'pan_number'     => $request->pan_number[$key]     ?? null, 
        ];
    }
}

            $token = session('token');
$response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->post(config('services.api.base_url') . '/api/employees', $payload);
            if($response->successful()){
                return redirect()->route('employee')->with('success', 'Employee created successfully.');
            } else {
                $errorMsg = $response->json()['message'] ?? 'Failed to create employee';
                return redirect()->back()->with('error', $errorMsg)->withInput();
            }
        } catch (\Exception $e) {
            \Log::error('Error creating employee: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred.')->withInput();
        }
    }

    public function employee_detail($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access employee details.');
        }
        try {
$response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json'
    ])->get(config('services.api.base_url') . "/api/employees/{$id}");

            if ($response->failed()) {
                return redirect()->back()->with('error', 'Employee not found.');
            }
            $employee = $response->json();
            return view('admin.employee.detail_page', compact('employee'));
        } catch (\Exception $e) {
            \Log::error('Error fetching employee details: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to fetch employee details. Please try again.');
        }
    }

public function employee_edit(Request $request, $id)
{
    $token = session('token');

    if (!$token) {
        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login to access employee for Edit.');
    }

    try {

        /**
         * ✅ FETCH EMPLOYEE
         */
$employeeResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json'
    ])->get(config('services.api.base_url') . "/api/employees/{$id}");

        if ($employeeResponse->failed()) {

            return redirect()
                ->back()
                ->with('error', 'Employee not found.');
        }

        $employee = $employeeResponse->json();

        /**
         * ✅ META JSON
         */
        if (
            isset($employee['meta']) &&
            is_string($employee['meta'])
        ) {

            $employee['meta'] =
                json_decode($employee['meta'], true);
        }

        /**
         * ✅ FETCH COMPANIES
         */
$companiesResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json'
    ])->get(config('services.api.base_url') . '/api/companies');

        $companies =
            $companiesResponse->ok()
            ? $companiesResponse->json()
            : [];

        /**
         * ✅ FETCH DEPARTMENTS
         */
$departmentsResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json'
    ])->get(config('services.api.base_url') . '/api/departments');

        $departments =
            $departmentsResponse->ok()
            ? $departmentsResponse->json()
            : [];

        /**
         * ✅ FETCH SHIFTS
         */
$shiftsResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json'
    ])->get(config('services.api.base_url') . '/api/shifts');

        $shifts =
            $shiftsResponse->ok()
            ? $shiftsResponse->json()
            : [];

        return view(
            'admin.employee.edit_employee',
            compact(
                'employee',
                'companies',
                'departments',
                'shifts'
            )
        );

    } catch (\Exception $e) {

        \Log::error(
            'Error fetching employee details: '
            . $e->getMessage()
        );

        return redirect()
            ->back()
            ->with(
                'error',
                'Failed to fetch employee details. Please try again.'
            );
    }
}

    // ✅ Full corrected employee_update() method

public function employee_update(Request $request, $id) {
    $token = session('token');
    if (!$token) {
        return redirect()->route('admin.login')->with('error', 'Please login to update employee.');
    }

    $request->validate([
        'company_id'    => 'required|integer',
        'employee_code' => 'required|string|max:255',
        'first_name'    => 'required|string|max:255',
        'email'         => 'required|email|max:255',
        'department_id' => 'required|integer',
        'status'        => 'required|string|in:active,inactive,notice-period',
        'shift_id'      => 'required|integer',
    ]);

    try {
        $data = [
            'company_id'      => $request->company_id,
            'employee_code'   => $request->employee_code,
            'first_name'      => $request->first_name,
            'last_name'       => $request->last_name,
            'email'           => $request->email,
            'phone'           => $request->phone,
            'department_id'   => $request->department_id,
            'designation'     => $request->designation,
            'date_of_joining' => $request->date_of_joining,
            'date_of_birth'   => $request->date_of_birth,
            'status'          => strtoupper($request->status),
            'shift_id'        => $request->shift_id,
            // More info
            'father_name'            => $request->father_name,
            'mother_name'            => $request->mother_name,
            'alternate_phone_number' => $request->alternate_phone_number,
            'current_address'        => $request->current_address,
            'permanent_address'      => $request->permanent_address,
            'last_working_day'       => $request->last_working_day,
            // Bank details
            'bank_details' => [],
        ];

        // ✅ Skip blank bank rows — prevents inserting empty records
        if ($request->bank_name) {
            foreach ($request->bank_name as $key => $bank) {
                if (!empty(trim($bank ?? ''))) {
                    $data['bank_details'][] = [
                        'bank_name'      => $bank,
                        'ifsc_code'      => $request->ifsc_code[$key]      ?? null,
                        'account_number' => $request->account_number[$key] ?? null,
                        'aadhaar_number' => $request->aadhaar_number[$key] ?? null,
                        'pan_number'     => $request->pan_number[$key]     ?? null,
                    ];
                }
            }
        }

        // ✅ Use config URL — not hardcoded localhost
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept'        => 'application/json',
        ])->put(config('services.api.base_url') . "/api/employees/{$id}", $data);

        if ($response->successful()) {
            return redirect()->route('employee')->with('success', 'Employee updated successfully.');
        } elseif ($response->status() === 404) {
            return redirect()->back()->with('error', 'Employee not found.');
        } else {
            $errorMsg = $response->json()['message'] ?? 'Unknown error from API';
            return redirect()->back()->with('error', 'Failed to update employee: ' . $errorMsg);
        }

    } catch (\Exception $e) {
        \Log::error('Employee API update error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Failed to update employee. Please try again.');
    }
}

    public function employee_delete($id)
    {
        $token = session('token'); // Retrieve your API token
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to delete employee.');
        }

        try {
            // Call Node.js API with Bearer token
$response = Http::withToken($token)
                ->delete(config('services.api.base_url') . "/api/employees/{$id}");

            if ($response->successful()) {
                return redirect()->back()->with('success', 'Employee deleted successfully.');
            } else {
                return redirect()->back()->with('error', 'Failed to delete employee. ' . $response->body());
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
  
  public function showResetPassword($id)
{
    $token = session('token');

    if (!$token) {
        return redirect()->route('admin.login')->with('error', 'Session expired');
    }

    $response = Http::withToken($token)
        ->get(config('services.api.base_url') . "/api/employees/{$id}");

    if (!$response->successful()) {
        return back()->with('error', 'Employee not found');
    }

    $employee = $response->json()['data'] ?? $response->json();

    return view('admin.employee.resetpassword', compact('employee'));
}

public function resetPassword(Request $request, $id)
{
    try {
        // =========================
        // Validation — Laravel side only, no old_password
        // =========================
        $request->validate([
            'new_password'     => 'required|min:8',
            'confirm_password' => 'required|same:new_password',
        ]);

        $token = session('token');

        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Session expired');
        }

        // =========================
        // Admin Reset Password API — only new_password sent, no old_password
        // =========================
        $response = Http::withToken($token)
            ->asJson()
            ->post(
                config('services.api.base_url') . "/api/employees/{$id}/admin-reset-password",
                [
                    'new_password' => $request->new_password,
                ]
            );

        $data = $response->json();

        if ($response->successful()) {
            return redirect()
                ->route('employee', $id)
                ->with('success', $data['message'] ?? 'Password reset successfully. Employee has been notified.');
        }

        return back()->with('error', $data['message'] ?? 'Password reset failed');

    } catch (\Exception $e) {
        return back()->with('error', 'Server Error: ' . $e->getMessage());
    }
}
}
