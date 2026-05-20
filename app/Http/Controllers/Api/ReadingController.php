<?php

namespace App\Http\Controllers\Api;

use App\Events\ReadingCreated;
use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\Device;
use App\Models\Reading;
use Illuminate\Http\Request;

class ReadingController extends Controller
{
public function store(Request $request)
{
    $device = Device::where('kode_device', $request->kode_device)->first();

    if (!$device) {
        return response()->json(['error' => 'Device tidak ditemukan'], 404);
    }

    $status = 'normal';

    // Detak jantung
    if ($request->heart_rate > 100 || $request->heart_rate < 60) {
        $status = 'warning';
    }

    // Suhu tubuh
    if ($request->temperature > 38) {
        $status = 'warning';
    }

    // Gas (MQ-135)
    if ($request->air_quality > 2500) {
        $status = 'danger';
    }

 $reading = Reading::create([
    'device_id' => $device->id,
    'heart_rate' => $request->heart_rate,
    'temperature' => $request->temperature,
    'air_quality' => $request->air_quality,
    'status' => $status,
]);

broadcast(new ReadingCreated($reading));

return response()->json([
    'success' => true,
    'data' => $reading
], 200);
}
public function latest()
{
    $data = Reading::latest()->first();

    if (!$data) {
        return response()->json([
            'message' => 'Belum ada data'
        ]);
    }

    return response()->json($data);
}
}
