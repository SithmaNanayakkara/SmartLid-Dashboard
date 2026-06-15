<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Fall;

class FallDetectionController extends Controller
{
   public function receiveAlert(Request $request)
{
    $data = $request->validate([
        'status' => 'required|string',
        'time'   => 'required|date',
    ]);

    Fall::create($data);

    Log::info('Fall detected: ', $data);

    return response()->json(['status' => 'success']);
}

    public function index()
    {
        return Fall::latest()->take(10)->get();
    }
    public function store(Request $request)
    {
        try {
            // Validate incoming data
            $request->validate([
                'status' => 'required|string',
                'time' => 'required|date',
            ]);

            // Save to database
            $fall = Fall::create([
                'status' => $request->status,
                'time' => $request->time,
            ]);

            return response()->json([
                'success' => true,
                'fall' => $fall
            ], 201);
        } catch (\Exception $e) {
            // Return error for debugging
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
