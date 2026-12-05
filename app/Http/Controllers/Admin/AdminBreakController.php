<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminBreakController extends Controller
{
    private const TYPE_LABELS = [
        'short' => 'Short break',
        'tea'   => 'Tea break',
        'snack' => 'Snack break',
        'lunch' => 'Lunch break',
    ];

    /**
     * GET /employees/break
     * Optional query params: ?date=YYYY-MM-DD  ?employee_id=12
     */
    public function list_employees_breaks(Request $request)
    {
        $token = session('token');
        if (!$token) {
            return redirect()->route('admin.login')->with('error', 'Please login to access employee breaks.');
        }

        // ---- filters ----
        $date = $request->query('date');
        if (!$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = null;
        }

        $employeeId = (int) $request->query('employee_id') ?: null;

        $query = array_filter([
            'date'        => $date,
            'employee_id' => $employeeId,
        ]);

        $breaks = [];
        $error  = null;

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept'        => 'application/json',
            ])->timeout(15)->get(config('services.api.base_url') . '/api/breaks/all', $query);

            if ($response->status() === 401) {
                return redirect()->route('admin.login')->with('error', 'Session expired. Please login again.');
            }

            if ($response->failed()) {
                $error = $response->json('message') ?? 'Failed to fetch employee breaks.';
            } else {
                $breaks = $response->json('breaks') ?? [];
            }
        } catch (\Exception $e) {
            $error = 'Something went wrong: ' . $e->getMessage();
        }

        // ---- shape the data for the view ----
        $tz = config('app.timezone', 'Asia/Kolkata');

        $breaks = array_map(function ($b) use ($tz) {
            $minutes = (int) ($b['minutes'] ?? 0);
            $allowed = (int) ($b['break_time'] ?? 0);
            $type    = strtolower((string) ($b['break_type'] ?? ''));
            $over    = $allowed > 0 ? max(0, $minutes - $allowed) : 0;

            $b['employee_name'] = trim($b['employee_name'] ?? '') ?: 'Employee #' . ($b['employee_id'] ?? '?');

            // type + allowed time
            $b['break_type_label'] = self::TYPE_LABELS[$type] ?? ($type !== '' ? ucfirst($type) . ' break' : '-');
            $b['allowed_minutes']  = $allowed;
            $b['allowed_label']    = $allowed > 0 ? $this->formatMinutes($allowed) : '-';

            // dates / times  (end_label is null while the break is still running)
            $b['date_label']  = $this->formatDate($b['date'] ?? null, $tz);
            $b['start_label'] = $this->formatTime($b['break_start'] ?? null, $tz);
            $b['end_label']   = !empty($b['break_end']) ? $this->formatTime($b['break_end'], $tz) : null;

            // duration + over-limit info
            $b['minutes']        = $minutes;
            $b['duration_label'] = $this->formatMinutes($minutes);
            $b['is_running']     = ($b['status'] ?? '') === 'active';
            $b['is_over']        = $over > 0;
            $b['over_minutes']   = $over;
            $b['over_label']     = '+' . $this->formatMinutes($over) . ' over';

            // notifications
            $b['notifications'] = array_map(function ($n) use ($tz) {
                $n['time_label'] = $this->formatTime($n['created_at'] ?? null, $tz);
                return $n;
            }, $b['notifications'] ?? []);

            return $b;
        }, $breaks);

        // ---- summary tiles ----
        $summary = [
            'total'     => count($breaks),
            'active'    => count(array_filter($breaks, fn ($b) => $b['is_running'])),
            'over'      => count(array_filter($breaks, fn ($b) => $b['is_over'])),
            'minutes'   => array_sum(array_column($breaks, 'minutes')),
            'employees' => count(array_unique(array_column($breaks, 'employee_id'))),
        ];
        $summary['minutes_label'] = $this->formatMinutes($summary['minutes']);

        return view('admin.breaks.employee_breaks_list', [
            'breaks'  => $breaks,
            'summary' => $summary,
            'date'    => $date ?: Carbon::now($tz)->toDateString(),
            'isToday' => !$date,
            'error'   => $error,
        ]);
    }

    /* =========================
       Helpers
    ========================= */

    private function formatTime($value, string $tz): string
    {
        if (!$value) {
            return '-';
        }

        try {
            return Carbon::parse($value)->timezone($tz)->format('h:i A');
        } catch (\Exception $e) {
            return '-';
        }
    }

    private function formatDate($value, string $tz): string
    {
        if (!$value) {
            return '-';
        }

        try {
            return Carbon::parse($value)->timezone($tz)->format('d M Y');
        } catch (\Exception $e) {
            return '-';
        }
    }

    private function formatMinutes(int $minutes): string
    {
        if ($minutes >= 60) {
            return floor($minutes / 60) . 'h ' . str_pad((string) ($minutes % 60), 2, '0', STR_PAD_LEFT) . 'm';
        }

        return $minutes . ' min';
    }
}