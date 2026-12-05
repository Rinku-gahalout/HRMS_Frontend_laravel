<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;

class EmployeController extends Controller
{
    public function show($id){
        try {
            // ✅ Get JWT token from session
            $token = session('token');

            if (!$token) {
                return redirect()->route('login');
            }

            // ✅ OPTIONAL SECURITY (prevent accessing other profiles)
            $user = session('user');
            if ($user && $user['employee_code'] !== $id) {
                abort(403, 'Unauthorized access');
            }

            // ✅ Call Node API (employee_code or id supported)
            $response = Http::withToken($token)->get(config('services.api.base_url') . '/api/employees/' . $id);

            if ($response->failed()) {
                abort(404, 'Employee not found');
            }

            $employe = $response->json(); // Debugging line to inspect the employee data
            return view('frontend.employe-profile', compact('employe'));

        } catch (\Exception $e) {
            return abort(500, 'Server Error: ' . $e->getMessage());
        }
    }
  
public function uploadProfile(Request $request, $employeeCode)
{
    try {

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $destination = base_path('../public_html/uploads/profile');

        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        $filename = $employeeCode . '.png';

        $request->file('image')->move($destination, $filename);

        return response()->json([
            'success' => true,
            'image' => asset('uploads/profile/' . $filename)
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);

    }
}

public function updateProfile(Request $request, $id)
{
    $token = session('token');
    if (!$token) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }

    $section = $request->input('section');
    $data    = [];

    if ($section === 'personal') {
        $data = [
            'father_name'            => $request->father_name,
            'mother_name'            => $request->mother_name,
            'date_of_birth'          => $request->date_of_birth ?: null,
            'alternate_phone_number' => $request->alternate_phone_number,
        ];
    }

    elseif ($section === 'professional') {
        $data = [
            'email'          => $request->email,
            'phone'          => $request->phone,
            'date_of_joining'=> $request->date_of_joining ?: null,
            'designation'    => $request->designation,
        ];
    }

    elseif ($section === 'address') {
        $data = [
            'current_address'   => $request->current_address,
            'permanent_address' => $request->permanent_address,
        ];
    }

    elseif ($section === 'bank') {
        $data = [
            'bank_details' => $request->bank_details ?? [],
        ];
    }

    else {
        return response()->json(['success' => false, 'message' => 'Unknown section'], 400);
    }

    try {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept'        => 'application/json',
        ])->put(config('services.api.base_url') . "/api/employees/{$id}", $data);

        if ($response->successful()) {
            return response()->json(['success' => true, 'message' => 'Updated successfully']);
        }

        $msg = $response->json()['message'] ?? 'Update failed';
        return response()->json(['success' => false, 'message' => $msg], $response->status());

    } catch (\Exception $e) {
        \Log::error('Profile update error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Server error'], 500);
    }
}

public function uploadDocument(Request $request)
{
    $request->validate([
        'document_section' => 'required|string',
        'document_type'  => 'required|string',
        'document_label' => 'required|string',
        'document_file'  => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        'employee_id'    => 'required',
        'employee_code'  => 'required|string',
    ]);

    try {
        $file          = $request->file('document_file');
        $employeeCode  = $request->employee_code;
        $docSection    = preg_replace('/[^A-Za-z0-9_-]+/', '-', trim($request->document_section));
        $docLabel      = preg_replace('/[^A-Za-z0-9_-]+/', '-', trim($request->document_label));
        $docSection    = trim($docSection, '-') ?: 'documents';
        $docLabel      = trim($docLabel, '-') ?: 'document';

        // Build filename: EMPCODE_section_label_1719123456.pdf
        $extension = $file->getClientOriginalExtension();
        $filename  = $employeeCode . '_' . $docSection . '_' . $docLabel . '_' . time() . '.' . $extension;

        // Save to public_html/uploads/documents/
        $uploadPath = base_path('../public_html/uploads/documents/' . $employeeCode);
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $file->move($uploadPath, $filename);

        $publicUrl = asset('uploads/documents/' . $employeeCode . '/' . $filename);

        return response()->json([
            'success' => true,
            'message' => 'Document uploaded successfully.',
            'file'    => $publicUrl,
        ]);

    } catch (\Exception $e) {
        \Log::error('Document upload error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Upload failed: ' . $e->getMessage(),
        ], 500);
    }
}
}
