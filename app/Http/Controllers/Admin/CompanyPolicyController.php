<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CompanyPolicyController extends Controller
{
    public function company_policy() {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access company policies.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/company-policy');
            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to fetch company policies.');
            }
            $policies = $response->json();
            return view('admin.company_policy.list_company_policy', compact('policies'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error fetching company policies: ' . $e->getMessage());
        }
    }

    public function Company_policy_create(){
        return view('admin.company_policy.company_policy_create');
    }

    public function company_policy_store(Request $request){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access company policies.');
        }
        try {
            $userFullName = session('user.full_name', 'Admin');
            $http = Http::withHeaders(['Authorization' => 'Bearer ' . $token,'Accept' => 'application/json',]);

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $http = $http->attach('attachment',file_get_contents($file->getRealPath()),$file->getClientOriginalName());
            }

            $response = $http->post(
    config('services.api.base_url') . '/api/company-policy', [
                'title' => $request->title,
                'category' => $request->category,
                'meta_description' => $request->meta_description,
                'add_by' => $userFullName,
            ]);
            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to create company policy.');
            }
            return redirect()->route('company.policy')->with('success', 'Company policy created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function company_policy_edit($id) {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access company policies.');
        }

        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . "/api/company-policy/{$id}");

            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to fetch company policy.');
            }
            $policy = $response->json();
            return view('admin.company_policy.company_policy_edit', compact('policy'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error fetching company policy: ' . $e->getMessage());
        }
    }

    public function company_policy_update(Request $request, $id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to update company policies.');
        }
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'meta_description' => 'required|string|max:500',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg|max:10240',
        ]);

        try {
            $userFullName = session('user.full_name', 'Admin');
            $http = Http::withHeaders(['Authorization' => 'Bearer ' . $token,'Accept' => 'application/json',]);

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $http = $http->attach('attachment',file_get_contents($file->getRealPath()),$file->getClientOriginalName());
            }
            $response = $http->put(
    config('services.api.base_url') . "/api/company-policy/{$id}", [
                'title' => $request->title,
                'category' => $request->category,
                'meta_description' => $request->meta_description,
                'add_by' => $userFullName,
            ]);
            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to update company policy.');
            }

            return redirect()->route('company.policy')->with('success', 'Company policy updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating company policy: ' . $e->getMessage());
        } 
    }

    // delete a company policy
    public function company_policy_delete($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to delete company policies.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->delete(config('services.api.base_url') . "/api/company-policy/{$id}");
            if ($response->failed()) {
                return redirect()->back()->with('error', 'Failed to delete company policy.');
            }
            return redirect()->route('company.policy')->with('success', 'Company policy deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error deleting company policy: ' . $e->getMessage());
        }
    }
}