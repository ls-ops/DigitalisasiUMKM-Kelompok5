<?php

namespace App\Http\Controllers;

use App\Models\TelemetryRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TelemetryWebController extends Controller
{
    public function index(): View
    {
        $records = TelemetryRecord::latest('received_at')->paginate(20);

        return view('telemetry.index', compact('records'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'device_id' => ['required', 'string', 'max:100'],
            'category' => ['required', 'in:penyimpanan,stok,transaksi,lainnya'],
            'status' => ['required', 'string', 'max:50'],
            'value' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payload = [
            'device_id' => $validated['device_id'],
            'category' => $validated['category'],
            'status' => $validated['status'],
            'source' => 'web',
        ];

        if ($validated['value'] !== null) {
            $payload['value'] = (float) $validated['value'];
        }

        if ($validated['notes'] !== null) {
            $payload['notes'] = $validated['notes'];
        }

        TelemetryRecord::create([
            'device_id' => $validated['device_id'],
            'payload' => $payload,
            'received_at' => now(),
        ]);

        return redirect()
            ->route('telemetry.index')
            ->with('success', 'Data berhasil disimpan ke database.');
    }
}
