<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class PayrollSlipController extends Controller
{
    public function list_employee_payslip(){
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access payroll details.');
        }
        try {
            $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/payrolls');
            if ($response->failed()) {
                return redirect()->route('admin.login')->with('error', 'Failed to fetch payroll data.');
            }
            $payrolls = collect($response->json());
            $now = \Carbon\Carbon::now(config('app.timezone'));
            $previousMonth = $now->copy()->subMonthNoOverflow()->month;
            $previousYear = $now->copy()->subMonthNoOverflow()->year;
            $filteredPayrolls = $payrolls->filter(function ($p) use ($previousMonth, $previousYear) {
                if (empty($p['payroll_month'])) return false;
                try {
                    $date = \Carbon\Carbon::parse($p['payroll_month'])->setTimezone(config('app.timezone'));
                    return $date->year === $previousYear && $date->month === $previousMonth;
                } catch (\Exception $e) {
                    return false;
                }
            })->map(function ($p) {
                $p['employee_name'] = trim(($p['first_name'] ?? '') . ' ' . ($p['last_name'] ?? ''));
                return $p;
            })->values();
            return view('admin.payroll_slip.list_employee_payslip', [
                'payrolls' => $filteredPayrolls,
                'month' => $previousMonth,
                'year' => $previousYear,
            ]);
        }catch (\Exception $e) {
            return redirect()->route('admin.login')->with('error', 'Error fetching payrolls: ' . $e->getMessage());
        }
    }

// AJAX Filter method
    public function filter_employee_payslip(Request $request)
{
    $token = session('token');
    if (!$token) return response()->json(['error' => 'Unauthorized'], 401);

    try {
$response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ])->get(config('services.api.base_url') . '/api/payrolls');

        $payrolls = collect($response->json())->map(function ($p) {
            $p['employee_name'] = trim(($p['first_name'] ?? '') . ' ' . ($p['last_name'] ?? ''));
            return $p;
        });

        $month = (int) $request->month ?: now()->month;
        $year = (int) $request->year ?: now()->year;

        $filteredPayrolls = $payrolls->filter(function ($p) use ($month, $year) {
            if (empty($p['payroll_month'])) return false;
            try {
                $date = Carbon::parse($p['payroll_month'])->setTimezone(config('app.timezone'));
                return $date->year === $year && $date->month === $month;
            } catch (\Exception $e) {
                return false;
            }
        })->values();

        return response()->json($filteredPayrolls);

    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


}
