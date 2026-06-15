<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alert;
use App\Models\Worker;

class AlertController extends Controller
{
    // Show all alerts in the dashboard
public function index()
{
    $alerts = Alert::latest()->paginate(10); // fetch alerts from DB
    return view('admin.alerts.index', compact('alerts'));
}
    // Store alert from Python (API endpoint)
    public function store(Request $request)
    {
        $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'type'      => 'required|string',
            'score'     => 'nullable|numeric',
            'details'   => 'nullable|string'
        ]);

        $alert = Alert::create([
            'worker_id' => $request->worker_id,
            'type'      => $request->type,
            'score'     => $request->score ?? 0,
            'details'   => $request->details ?? null,
        ]);

        return response()->json(['message' => 'Alert recorded', 'alert' => $alert], 201);
    }

    // Optional: delete alert
    public function destroy(Alert $alert)
    {
        $alert->delete();
        return redirect()->route('alerts.index')->with('ok', 'Alert deleted');
    }
}
