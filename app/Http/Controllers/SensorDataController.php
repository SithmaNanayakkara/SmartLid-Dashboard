<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SensorDataController extends Controller
{
    // API to receive data from Raspberry Pi
    public function store(Request $request)
    {
        // Validate incoming data
        $validated = $request->validate([
            'g_force' => 'required|numeric',
            'temperature' => 'nullable|numeric',
            'status' => 'required|string',
        ]);

        // Insert into Database
        DB::table('sensor_data')->insert([
            'worker_id' => 'W001',
            'g_force' => $validated['g_force'],
            'temperature' => $validated['temperature'],
            'status' => $validated['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Data received successfully'], 201);
    }

    // View for the Dashboard
    public function index()
    {
        // Get the latest reading
        $latest = DB::table('sensor_data')->latest()->first();
        return view('alarm', ['data' => $latest]);
    }
}