<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AnnouncementController extends Controller
{

    public function list_announcement() {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }
        try {
            $response = Http::withToken($token)
    ->get(config('services.api.base_url') . '/api/announcements');
            if ($response->failed()) {
                return redirect()->route('admin.login')->with('error', 'Failed to fetch announcements data.');
            }
            $announcements = $response->json();
            return view('admin.announcement.list_announcement', compact('announcements'));
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function post_announcement(Request $request){
                $token = session('token');

        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please log in to continue.');
        }

        try {
            $companyResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token
    ])->get(config('services.api.base_url') . '/api/companies');
            if ($companyResponse->failed()) {
                return redirect()->route('admin.login')->with('error', 'Unable to fetch company data.');
            }
            $companies = $companyResponse->json()['data'] ?? $companyResponse->json();

            return view('admin.announcement.create_announcement', [
                'companies' => $companies,
            ]);

        } catch (\Exception $e) {
            return back()->with('error', 'Server error: ' . $e->getMessage());
        }
    }

    public function store_announcement(Request $request){
        $request->validate([
            'company_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'announcement_type' => 'nullable|string',
            'priority' => 'nullable|string',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date',
            'is_active' => 'nullable',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,gif|max:2048',
        ]);
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }
        $publishedBy = session('user')['full_name'] ?? 'Unknown';
        $payload = [
            'company_id' => (int) $request->input('company_id'),
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'announcement_type' => $request->input('announcement_type') ?? 'GENERAL',
            'priority' => $request->input('priority') ?? 'MEDIUM',
            'published_by' => $publishedBy,
            'published_at' => now()->toDateTimeString(),
            'valid_from' => $request->input('valid_from') ?: null,
            'valid_until' => $request->input('valid_until') ?: null,
            'is_active' => $request->has('is_active') ? true : false,
        ];
        try {
            $http = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ]);
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $http = $http->attach('image',fopen($file->getRealPath(), 'r'),$file->getClientOriginalName()
                );
            }
            $response = $http->post(
    config('services.api.base_url') . '/api/announcements',
    $payload
);
            if ($response->failed()) {
                $error = $response->json('message') ?? 'Failed to create announcement.';
                return redirect()->back()->with('error', $error)->withInput();
            }
            return redirect()->route('list.announcement')->with('success', 'Announcement created successfully!');
        }catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit_announcement($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }

        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . "/api/announcements/{$id}");
            if ($response->failed()) {
                return redirect()->route('admin.login')->with('error', 'Failed to fetch announcement data.');
            }

            $announcement = $response->json();
            $companies = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/companies')->json();
            return view('admin.announcement.edit_announcement', compact('announcement', 'companies'));
        } catch (\Exception $e) {
            return redirect()->route('list.announcement')->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function update_announcement(Request $request, $id){
        $request->validate([
            'company_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'announcement_type' => 'nullable|string',
            'priority' => 'nullable|string',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date',
            'is_active' => 'nullable',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,gif|max:2048',
        ]);
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }

        try {
            $http = Http::withHeaders(['Authorization' => 'Bearer ' . $token,'Accept' => 'application/json',])->asMultipart();

            $fields = [
                'company_id' => (string) $request->company_id,
                'title' => $request->title,
                'content' => $request->content,
                'announcement_type' => $request->announcement_type ?? 'GENERAL',
                'priority' => $request->priority ?? 'MEDIUM',
                'valid_from' => $request->valid_from ?? '',
                'valid_until' => $request->valid_until ?? '',
                'is_active' => $request->has('is_active') ? '1' : '0',
            ];

            foreach ($fields as $key => $value) {
                $http = $http->attach($key, $value);
            }

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $http = $http->attach('image',fopen($file->getRealPath(), 'r'),$file->getClientOriginalName());
            }

           $response = $http->put(
    config('services.api.base_url') . "/api/announcements/{$id}"
);
 
            if ($response->failed()) {
                $error = $response->json('message') ?? 'Failed to update announcement.';
                return redirect()->back()->with('error', $error)->withInput();
            }

            return redirect()->route('list.announcement')->with('success', 'Announcement updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function delete_announcement($id){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->delete(config('services.api.base_url') . "/api/announcements/{$id}");
            if ($response->failed()) {
                $error = $response->json('message') ?? 'Failed to delete announcement.';
                return redirect()->back()->with('error', $error);
            }
            return redirect()->route('list.announcement')->with('success', 'Announcement deleted successfully!');
            } catch (\Exception $e) {
            return redirect()->route('admin.login')->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
