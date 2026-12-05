<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BreakController extends Controller
{
    /**
     * Base URL of the Node API, e.g. http://localhost:3000
     * config/services.php  =>  'api' => ['base_url' => env('API_BASE_URL')]
     */
    protected function apiBase(): string
    {
        return rtrim((string) config('services.api.base_url'), '/');
    }

    protected function token()
    {
        return session('token');
    }

    /**
     * Sends a request to the Node API (/api/breaks/...) and returns its
     * JSON + status code unchanged, so the frontend can read the same
     * messages the Node API produces (e.g. 409 "You are already on a break.").
     */
    protected function forward(
    string $method,
    string $path,
    array $query = [],
    array $body = []
): JsonResponse {
    $token = $this->token();

    if (!$token) {
        return response()->json([
            'message' => 'Session expired. Please log in again.',
        ], 401);
    }

    $url = $this->apiBase() . '/api/breaks' . $path;

    if (!empty($query)) {
        $url .= '?' . http_build_query($query);
    }

    try {
        $client = Http::withToken($token)
            ->acceptJson()
            ->timeout(10);

        $response = strtoupper($method) === 'GET'
            ? $client->get($url)
            : $client->post($url, $body);

    } catch (ConnectionException $e) {
        return response()->json([
            'message' => 'Cannot reach the server. Please try again.',
        ], 503);
    }

    $data = $response->json();

    if (!is_array($data)) {
        $data = [
            'message' => $response->successful()
                ? 'OK'
                : 'Unexpected response from server.'
        ];
    }

    return response()->json($data, $response->status());
}
    /**
     * POST /break/start
     * Employee clicks "Start Break" -> Node creates the break row and the
     * first notification instantly.
     */
public function start(Request $request): JsonResponse
{
    $request->validate([
        'break_type' => ['required', 'string', 'max:50'],
        'break_time' => ['required', 'integer', 'min:1'],
    ]);

    return $this->forward(
        'POST',
        '/start',
        [],
        [
    'break_type' => $request->input('break_type'),
    'break_time' => $request->input('break_time'),
]
    );
}

    /**
     * POST /break/pause
     * Employee clicks "End Break" -> Node ends the active break.
     */
    public function pause(Request $request): JsonResponse
    {
        return $this->forward('POST', '/pause');
    }

    /**
     * GET /break/status
     * Returns on_break, active_break and today's break history.
     */
    public function status(Request $request): JsonResponse
    {
        return $this->forward('GET', '/status');
    }

    /**
     * GET /break/notifications
     * Unread break notifications for this employee
     * ("Break started.", "You have been on break for 5 minutes.", ...).
     */
    public function notifications(Request $request): JsonResponse
    {
        return $this->forward('GET', '/notifications', ['scope' => 'employee']);
    }

    /**
     * POST /break/notifications/{id}/read
     * Marks one notification as read for this employee.
     */
    public function markRead(Request $request, $id): JsonResponse
    {
        $id = (int) $id;

        if ($id <= 0) {
            return response()->json(['message' => 'Invalid notification id.'], 422);
        }

        return $this->forward('POST', "/notifications/{$id}/read", ['scope' => 'employee']);
    }
}