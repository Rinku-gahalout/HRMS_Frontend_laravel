<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EmployeeSalaryController extends Controller
{
    public function list_employee_salary(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access employee salaries.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/salaries');
            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to fetch employee salary data.');
            }
            $salaries = $response->json();
            return view('admin.employee_salary.list_employees_salary', compact('salaries'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function employee_salary_create(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access employee salaries.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/employees?limit=5000');
            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to fetch employee data.');
            }
            $employees = $response->json()['data'] ?? [];
            return view('admin.employee_salary.employee_salary_create', compact('employees'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function employee_salary_store(Request $request){
        $request->validate([
            'employee_id' => 'required|integer',
            'salary' => 'required|numeric|min:0',
        ]);
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access employee salaries.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->post(config('services.api.base_url') . '/api/salaries', [
                'employee_id' => $request->employee_id,
                'salary' => $request->salary,
            ]);
            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to create employee salary record.');
            }
            return redirect()->route('employee.salary')->with('success', 'Employee salary added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function employee_salary_edit($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access employee salaries.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . "/api/salaries/{$id}");
            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to fetch employee salary data.');
            }
            $salary = $response->json();
            return view('admin.employee_salary.edit_employee_salary', compact('salary'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function employee_salary_update(Request $request, $id){
        $request->validate([
            'employee_id' => 'required|integer',
            'salary' => 'required|numeric|min:0',
        ]);
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to update employee salaries.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->put(config('services.api.base_url') . "/api/salaries/{$id}", [
                'employee_id' => $request->employee_id,
                'salary' => $request->salary,
            ]);
            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to update employee salary.');
            }
            return redirect()->route('employee.salary')->with('success', 'Salary updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function employee_salary_delete($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to delete employee salaries.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->delete(config('services.api.base_url') . "/api/salaries/{$id}");
            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to delete employee salary.');
            }
            return redirect()->route('employee.salary')->with('success', 'Employee salary deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}
