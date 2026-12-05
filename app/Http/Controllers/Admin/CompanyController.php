<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CompanyController extends Controller
{
    public function company_list(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access company details.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/companies');
            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to fetch companies.');
            }
            $companies = $response->json();
            if (isset($companies['data'])) {
                $companies = $companies['data'];
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
        return view('admin.company.company_list', compact('companies'));
    }

    public function company_create(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access this page.');
        }
        return view('admin.company.create_company');
    }

    public function company_store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50',
            'address' => 'required|string|max:500',
            'established' => 'required|integer|min:1900|max:' . date('Y'),
        ]);
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access this page.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->post(config('services.api.base_url') . '/api/companies', [
                'name' => $request->input('name'),
                'code' => $request->input('code'),
                'address' => $request->input('address'),
                'established' => $request->input('established'), // year as integer
            ]);
            if ($response->failed()) {
                $error = $response->json('message') ?? 'Failed to create company.';
                return redirect()->back()->with('error', $error)->withInput();
            }
            return redirect()->route('company.list')->with('success', 'Company created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function company_edit($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access this page.');
        }
        try {
$response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . "/api/companies/{$id}");

            if ($response->failed()) {
                $error = $response->json('message') ?? 'Failed to fetch company data.';
                return redirect()->back()->with('error', $error);
            }

            $company = $response->json();
            return view('admin.company.edit_company', compact('company'));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function company_update(Request $request, $id){
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50',
            'address' => 'required|string|max:500',
            'established' => 'required|integer|min:1900|max:' . date('Y'),
        ]);
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access this page.');
        }
        try {
$response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->put(config('services.api.base_url') . "/api/companies/{$id}", [
                'name' => $request->input('name'),
                'code' => $request->input('code'),
                'address' => $request->input('address'),
                'established' => $request->input('established'),
            ]);

            if ($response->failed()) {
                $error = $response->json('message') ?? 'Failed to update company.';
                return redirect()->back()->with('error', $error)->withInput();
            }

            return redirect()->route('company.list')->with('success', 'Company updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function company_delete($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access this page.');
        }

        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->delete(config('services.api.base_url') . "/api/companies/{$id}");
            if ($response->status() === 204) {
                return redirect()->route('company.list')->with('success', 'Company deleted successfully!');
            } elseif ($response->status() === 404) {
                return redirect()->route('company.list')->with('error', 'Company not found.');
            } else {
                $error = $response->json('message') ?? 'Failed to delete company.';
                return redirect()->route('company.list')->with('error', $error);
            }
        } catch (\Exception $e) {
            return redirect()->route('company.list')->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
} 
