<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'workers' => \App\Models\Worker::count(),
            'helmets' => \App\Models\Helmet::count(),
            'alerts_today' => \App\Models\Alert::whereDate('occurred_at', today())->count(),
            'images_total' => \App\Models\Image::count(),
        ];
        $recentAlerts = \App\Models\Alert::latest('occurred_at')->take(10)->get();
        return view('admin.dashboard', compact('stats','recentAlerts'));
    }
}