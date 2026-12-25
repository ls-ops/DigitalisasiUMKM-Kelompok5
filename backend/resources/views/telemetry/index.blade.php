<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digitalisasi UMKM — Input Data</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f4f6f8; color: #1f2937; margin: 0; padding: 24px; }
        .container { max-width: 960px; margin: 0 auto; display: grid; gap: 20px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px; }
        h1 { margin: 0 0 6px; font-size: 1.4rem; }
        h2 { margin: 0 0 14px; font-size: 1.1rem; }
        .muted { color: #6b7280; font-size: 0.9rem; margin: 0 0 16px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }
        label { display: block; font-weight: 600; font-size: 0.88rem; margin-bottom: 6px; }
        input, select, textarea { width: 100%; padding: 9px 11px; border: 1px solid #d1d5db; border-radius: 6px; font: inherit; }
        textarea { min-height: 76px; resize: vertical; }
        .full { grid-column: 1 / -1; }
        button { margin-top: 14px; padding: 10px 18px; background: #0f766e; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
        button:hover { background: #0d5e58; }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; }
        .error { color: #b91c1c; font-size: 0.82rem; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        th { background: #f9fafb; font-weight: 600; }
        code { background: #f3f4f6; padding: 2px 5px; border-radius: 4px; font-size: 0.82rem; word-break: break-all; }
        .table-wrap { overflow-x: auto; }
        .pager { display: flex; justify-content: space-between; align-items: center; margin-top: 14px; font-size: 0.88rem; }
        .pager a { color: #0f766e; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>WIJEL</h1>

            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('telemetry.store') }}">
                @csrf
                <div class="grid">
                    <div>
                        <label for="device_id">ID Perangkat / Sumber</label>
                        <input id="device_id" name="device_id" type="text" value="{{ old('device_id', 'web-admin-01') }}" required maxlength="100">
                        @error('device_id') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="category">Kategori</label>
                        <select id="category" name="category" required>
                            <option value="penyimpanan" @selected(old('category', 'penyimpanan') === 'penyimpanan')>Kondisi Penyimpanan</option>
                            <option value="stok" @selected(old('category') === 'stok')>Pencatatan Stok</option>
                            <option value="transaksi" @selected(old('category') === 'transaksi')>Transaksi</option>
                            <option value="lainnya" @selected(old('category') === 'lainnya')>Lainnya</option>
                        </select>
                        @error('category') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="status">Status</label>
                        <input id="status" name="status" type="text" value="{{ old('status', 'ok') }}" placeholder="contoh: ok, masuk, keluar, normal" required maxlength="50">
                        @error('status') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="value">Nilai</label>
                        <input id="value" name="value" type="number" step="any" value="{{ old('value') }}">
                        @error('value') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="full">
                        <label for="notes">Catatan (opsional)</label>
                        <textarea id="notes" name="notes" maxlength="500" placeholder="Keterangan tambahan...">{{ old('notes') }}</textarea>
                        @error('notes') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <button type="submit">Simpan ke Database</button>
            </form>
        </div>

        <div class="card">
            <h2>Riwayat Data Tersimpan ({{ $records->total() }})</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Device ID</th>
                            <th>Payload (JSON)</th>
                            <th>Waktu Diterima (WIB)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $record)
                            <tr>
                                <td>{{ $record->id }}</td>
                                <td>{{ $record->device_id ?? '-' }}</td>
                                <td><code>{{ json_encode($record->payload, JSON_UNESCAPED_UNICODE) }}</code></td>
                                <td>{{ $record->received_at?->timezone('Asia/Jakarta')->format('Y-m-d H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="muted">Belum ada data di database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($records->hasPages())
                <div class="pager">
                    <div>
                        @if ($records->onFirstPage())
                            <span class="muted">Sebelumnya</span>
                        @else
                            <a href="{{ $records->previousPageUrl() }}">Sebelumnya</a>
                        @endif
                    </div>
                    <span>Halaman {{ $records->currentPage() }} dari {{ $records->lastPage() }}</span>
                    <div>
                        @if ($records->hasMorePages())
                            <a href="{{ $records->nextPageUrl() }}">Berikutnya</a>
                        @else
                            <span class="muted">Berikutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
