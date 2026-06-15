@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Helmet</h2>
    <form action="{{ route('helmets.update', $helmet->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Helmet Code</label>
            <input type="text" name="helmet_code" value="{{ $helmet->helmet_code }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Assign Worker</label>
            <select name="worker_id" class="form-control">
                @foreach($workers as $worker)
                    <option value="{{ $worker->id }}" {{ $helmet->worker_id == $worker->id ? 'selected' : '' }}>
                        {{ $worker->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ $helmet->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $helmet->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="form-group">
            <label>Battery Level (%)</label>
            <input type="number" name="battery_level" value="{{ $helmet->battery_level }}" class="form-control" min="0" max="100">
        </div>
        <div class="form-group">
            <label>Last Activity</label>
            <input type="datetime-local" name="last_activity" value="{{ $helmet->last_activity }}" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Update Helmet</button>
    </form>
</div>
@endsection
