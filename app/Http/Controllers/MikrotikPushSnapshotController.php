<?php

namespace App\Http\Controllers;

use App\Models\MikrotikDevice;
use App\Services\MikrotikPushSnapshotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class MikrotikPushSnapshotController extends Controller
{
    public function store(Request $request, MikrotikDevice $mikrotikDevice, MikrotikPushSnapshotService $snapshots): JsonResponse
    {
        if (! $mikrotikDevice->push_enabled) {
            return response()->json([
                'message' => 'Push monitoring is disabled for this device.',
            ], 403);
        }

        $token = $this->requestToken($request);

        if ($token === null || $mikrotikDevice->push_token_hash === null || ! Hash::check($token, $mikrotikDevice->push_token_hash)) {
            return response()->json([
                'message' => 'Unauthorized.',
            ], 401);
        }

        $payload = $this->jsonPayload($request);

        if ($payload === null) {
            return response()->json([
                'message' => 'Malformed JSON payload.',
            ], 422);
        }

        if (strlen($request->getContent()) > 262144) {
            return response()->json([
                'message' => 'Snapshot payload is too large.',
            ], 413);
        }

        $validator = Validator::make($payload, [
            'identity' => ['nullable', 'string', 'max:255'],
            'routeros_version' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'uptime' => ['nullable', 'string', 'max:255'],
            'cpu_load' => ['nullable', 'integer', 'min:0', 'max:100'],
            'free_memory' => ['nullable', 'integer', 'min:0'],
            'total_memory' => ['nullable', 'integer', 'min:0'],
            'interfaces' => ['nullable', 'array'],
            'bridge_hosts' => ['nullable', 'array'],
            'arp_entries' => ['nullable', 'array'],
            'dhcp_leases' => ['nullable', 'array'],
            'captured_at' => ['nullable', 'date'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Snapshot payload validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $snapshot = $snapshots->ingest($mikrotikDevice, $validator->validated() + array_diff_key($payload, $validator->validated()), $request->ip());

        return response()->json([
            'ok' => true,
            'snapshot_id' => $snapshot->id,
            'observations_touched' => $snapshot->observations_touched,
            'received_at' => $snapshot->received_at?->toISOString(),
        ]);
    }

    private function requestToken(Request $request): ?string
    {
        $token = $request->bearerToken() ?: $request->header('X-Macho-Push-Token');

        return is_string($token) && trim($token) !== '' ? trim($token) : null;
    }

    private function jsonPayload(Request $request): ?array
    {
        $decoded = json_decode($request->getContent(), true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded) || array_is_list($decoded)) {
            return null;
        }

        return $decoded;
    }
}
