<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\{Alert, Image, Worker, Helmet};
use Illuminate\Support\Facades\Storage;

class IngestController extends Controller
{
    public function alert(Request $r)
    {
        $data = $r->validate([
            'worker_employee_id' => 'nullable|string',
            'helmet_code'        => 'nullable|string',
            'type'               => 'required|string',
            'severity'           => 'nullable|string',
            'occurred_at'        => 'nullable|date',
        ]);

        $worker = null; $helmet = null;

        if (!empty($data['worker_employee_id'])) {
            $worker = Worker::where('employee_id', $data['worker_employee_id'])->first();
        }
        if (!empty($data['helmet_code'])) {
            $helmet = Helmet::where('helmet_code', $data['helmet_code'])->first();
        }

        $alert = Alert::create([
            'worker_id' => $worker?->id,
            'helmet_id' => $helmet?->id,
            'type'      => $data['type'],
            'severity'  => $data['severity'] ?? 'info',
            'occurred_at' => !empty($data['occurred_at']) ? $data['occurred_at'] : now(),
            'status'    => 'unseen',
        ]);

        return response()->json(['ok'=>true,'id'=>$alert->id]);
    }

    public function image(Request $r)
    {
        $data = $r->validate([
            'worker_employee_id' => 'nullable|string',
            'helmet_code'        => 'nullable|string',
            'alert_type'         => 'nullable|string',
            'image'              => 'required|image|mimes:jpg,jpeg,png',
        ]);

        $worker = null; $helmet = null;
        if (!empty($data['worker_employee_id'])) {
            $worker = Worker::where('employee_id', $data['worker_employee_id'])->first();
        }
        if (!empty($data['helmet_code'])) {
            $helmet = Helmet::where('helmet_code', $data['helmet_code'])->first();
        }

        $path = $r->file('image')->store('images','public');

        $img = Image::create([
            'worker_id'  => $worker?->id,
            'helmet_id'  => $helmet?->id,
            'image_path' => $path,
            'alert_type' => $data['alert_type'] ?? null,
        ]);

        return response()->json(['ok'=>true,'id'=>$img->id,'path'=>$path]);
    }
}
