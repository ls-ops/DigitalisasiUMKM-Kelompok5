<?php

namespace App\Http\Controllers;

use App\Models\TelemetryRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TelemetryController extends Controller
{
    public function index(): JsonResponse
    {
        $records = TelemetryRecord::latest('received_at')->paginate(50);

        return response()->json([
            'count' => $records->total(),
            'telemetry' => $records->items(),
            'pagination' => [
                'current_page' => $records->currentPage(),
                'last_page' => $records->lastPage(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $raw = $request->getContent();
        if (strlen($raw) > 32 * 1024) {
            return response()->json(['error' => 'Payload exceeds 32kb limit.'], 413);
        }

        $decoded = json_decode($raw);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json(['error' => 'Request body contains invalid JSON.'], 400);
        }

        if (! ($decoded instanceof \stdClass)) {
            return response()->json(['error' => 'Request body must be a JSON object.'], 400);
        }

        $payload = json_decode($raw, true);

        $record = TelemetryRecord::create([
            'device_id' => isset($payload['device_id']) && is_string($payload['device_id'])
                ? $payload['device_id']
                : null,
            'payload' => $payload,
            'received_at' => now(),
        ]);

        return response()->json([
            'telemetry' => [
                ...$record->payload,
                'id' => $record->id,
                'receivedAt' => $record->received_at->toISOString(),
            ],
        ], 201);
    }
}
