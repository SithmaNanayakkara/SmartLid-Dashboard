<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Helmet;
use App\Models\Worker;
use Illuminate\Http\Request;

class HelmetController extends Controller
{
    public function index()
    {
        $helmets = Helmet::with('worker')->get();
        $workers = Worker::all();
        return view('admin.helmets.index', compact('helmets', 'workers'));
    }

    public function create()
    {
        $workers = Worker::all();
        return view('admin.helmets.create', compact('workers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'helmet_code' => 'required|unique:helmets',
            'worker_id' => 'required|exists:workers,id',
            'status' => 'required',
            'battery_level' => 'nullable|integer|min:0|max:100',
            'last_activity' => 'nullable|date',
        ]);

        Helmet::create($request->all());
        return redirect()->route('helmets.index')->with('success', 'Helmet added successfully!');
    }

    public function edit($id)
    {
        $helmet = Helmet::findOrFail($id);
        $workers = Worker::all();
        return view('admin.helmets.edit', compact('helmet','workers'));
    }

    public function update(Request $request, $id)
    {
        $helmet = Helmet::findOrFail($id);

        $request->validate([
            'helmet_code' => 'required|unique:helmets,helmet_code,'.$helmet->id,
            'worker_id' => 'required|exists:workers,id',
            'status' => 'required',
            'battery_level' => 'nullable|integer|min:0|max:100',
            'last_activity' => 'nullable|date',
        ]);

        $helmet->update($request->all());
        return redirect()->route('helmets.index')->with('success', 'Helmet updated successfully!');
    }

    public function destroy($id)
    {
        $helmet = Helmet::findOrFail($id);
        $helmet->delete();
        return redirect()->route('helmets.index')->with('success', 'Helmet moved to trash!');
    }

    // Show deleted helmets
    public function deleted()
    {
        $deletedHelmets = Helmet::onlyTrashed()->get();
        return view('admin.helmets.deleted', compact('deletedHelmets'));
    }

    // Restore deleted helmet
    public function restore($id)
    {
        $helmet = Helmet::onlyTrashed()->findOrFail($id);
        $helmet->restore();
        return redirect()->route('helmets.deleted')->with('success', 'Helmet restored successfully!');
    }

    // Permanently delete helmet
    public function forceDelete($id)
    {
        $helmet = Helmet::onlyTrashed()->findOrFail($id);
        $helmet->forceDelete();
        return redirect()->route('helmets.deleted')->with('success', 'Helmet permanently deleted!');
    }
}
