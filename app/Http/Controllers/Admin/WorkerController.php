<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Worker;
use App\Services\CertChain;
use kornrunner\Keccak;

class WorkerController extends Controller
{
    protected $chain;

    public function __construct(CertChain $chain)
    {
        $this->chain = $chain; // inject your service
    }

public function index(Request $request)
{
    $workers = Worker::latest()->paginate(10);

    $editWorker = null;
    if ($request->has('edit')) {
        $editWorker = Worker::find($request->edit);
    }

    return view('admin.workers.index', compact('workers', 'editWorker'));
}


    public function create() {
        return view('admin.workers.create');
    }

    public function store(Request $r) {
        $data = $r->validate([
            'name'=>'required',
            'employee_id'=>'required|unique:workers',
            'email'=>'nullable|email',
            'phone'=>'nullable'
        ]);
        Worker::create($data);
        return redirect()->route('workers.index')->with('ok','Worker created');
    }

    public function show(Worker $worker)
    {
        // Derive workerKey = keccak256(employee_id) -> 0x...
        $workerKeyHex = '0x' . Keccak::hash($worker->employee_id, 256);

        // Use dummy CertChain service
        $onchain = $this->chain->getCertification($workerKeyHex);

        $isCertified = $onchain && $onchain['exists'] && !$onchain['revoked'] && $onchain['validUntil'] >= time();

        return view('admin.workers.show', compact('worker','onchain','isCertified','workerKeyHex'));
    }

public function edit(Worker $worker)
{
    // Redirect to the index page with the worker ID for inline editing
    return redirect()->route('workers.index', ['edit' => $worker->id]);
}
    public function update(Request $r, Worker $worker) {
        $data = $r->validate([
            'name'=>'required',
            'employee_id'=>"required|unique:workers,employee_id,{$worker->id}",
            'email'=>'nullable|email',
            'phone'=>'nullable'
        ]);
        $worker->update($data);
        return redirect()->route('workers.show',$worker)->with('ok','Worker updated');
    }

    public function destroy(Worker $worker) {
        $worker->delete();
        return redirect()->route('workers.index')->with('ok','Deleted');
    }
}
/********/