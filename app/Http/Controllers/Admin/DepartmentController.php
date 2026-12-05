<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DepartmentController extends Controller
{
    public function department_list(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access this page.');
        }
        try {
            $departmentsResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/departments');
            if ($departmentsResponse->failed()) {
                $error = $departmentsResponse->json('message') ?? 'Failed to fetch departments.';
                return redirect()->back()->with('error', $error);
            }
            $departments = $departmentsResponse->json();

            // Fetch all companies (for mapping)
            $companiesResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/companies');
            if ($companiesResponse->failed()) {
                $error = $companiesResponse->json('message') ?? 'Failed to fetch companies.';
                return redirect()->back()->with('error', $error);
            }
            $companies = collect($companiesResponse->json());
            
            // Map company_id → company_name
            $departments = collect($departments)->map(function ($dept) use ($companies) {
                $company = $companies->firstWhere('id', $dept['company_id']);
                $dept['company_name'] = $company['name'] ?? 'N/A';
                return $dept;
            });

            return view('admin.department.department_list', ['departments' => $departments]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function create_department(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access this page.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/companies');
            if ($response->failed()) {
                $error = $response->json('message') ?? 'Failed to fetch companies.';
                return redirect()->back()->with('error', $error);
            }
            $companies = $response->json();
            return view('admin.department.create_department', compact('companies'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function store_department(Request $request){
        $request->validate([
            'company_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100',
        ]);

        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access this page.');
        }

        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->post(config('services.api.base_url') . '/api/departments', [
                'company_id' => $request->input('company_id'),
                'name' => $request->input('name'),
                'code' => $request->input('code'),
            ]);
            if ($response->failed()) {
                $error = $response->json('message') ?? 'Failed to create department.';
                return redirect()->back()->with('error', $error)->withInput();
            }

            return redirect()->route('department.list')->with('success', 'Department created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit_department($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access this page.');
        }
        try {
           $departmentResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . "/api/departments/{$id}");
            if ($departmentResponse->failed()) {
                $error = $departmentResponse->json('message') ?? 'Failed to fetch department details.';
                return redirect()->route('department.list')->with('error', $error);
            }
            $department = $departmentResponse->json();

            $companyResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/companies');
            if ($companyResponse->failed()) {
                $error = $companyResponse->json('message') ?? 'Failed to fetch companies.';
                return redirect()->route('department.list')->with('error', $error);
            }
            $companies = $companyResponse->json();
            return view('admin.department.edit_department', compact('department', 'companies'));
        } catch (\Exception $e) {
            return redirect()->route('department.list')->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function update_department(Request $request, $id){
        $request->validate([
            'company_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50',
        ]);
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access this page.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->put(config('services.api.base_url') . "/api/departments/{$id}", [
                'company_id' => $request->input('company_id'),
                'name' => $request->input('name'),
                'code' => $request->input('code'),
            ]);

            if ($response->failed()) {
                $error = $response->json('message') ?? 'Failed to update department.';
                return redirect()->back()->with('error', $error)->withInput();
            }

            return redirect()->route('department.list')->with('success', 'Department updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }


    public function delete_department($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access this page.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->delete(config('services.api.base_url') . "/api/departments/{$id}");
            if ($response->failed()) {
                $error = $response->json('message') ?? 'Failed to delete department.';
                return redirect()->back()->with('error', $error);
            }
            return redirect()->route('department.list')->with('success', 'Department deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

}
