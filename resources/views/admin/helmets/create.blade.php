@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Helmet</h2>
<form action="{{ route('admin.helmets.store') }}" method="POST">
    @csrf

    <div>
        <label for="helmet_code">Helmet Code</label>
        <input type="text" name="helmet_code" required>
    </div>

    <div>
        <label for="worker_id">Assign Worker</label>
        <select name="worker_id" required>
            <option value="">-- Select Worker --</option>
            @foreach($workers as $worker)
                <option value="{{ $worker->id }}">{{ $worker->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="status">Status</label>
        <select name="status">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>

    <button type="submit">Save</button>
</form>

</div>
@endsection
