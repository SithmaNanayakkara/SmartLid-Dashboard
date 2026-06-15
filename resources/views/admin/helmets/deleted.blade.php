@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Deleted Helmets</h2>
    <a href="{{ route('helmets.index') }}" class="btn btn-primary">Back to Helmets</a>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Helmet Code</th>
                <th>Worker</th>
                <th>Status</th>
                <th>Deleted At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($deletedHelmets as $helmet)
            <tr>
                <td>{{ $helmet->helmet_code }}</td>
                <td>{{ $helmet->worker->name ?? 'N/A' }}</td>
                <td>{{ $helmet->status }}</td>
                <td>{{ $helmet->deleted_at }}</td>
                <td>
                    <form action="{{ route('helmets.restore', $helmet->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Restore</button>
                    </form>
                    <form action="{{ route('helmets.forceDelete', $helmet->id) }}" method="POST" style="display:inline-block;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete Permanently</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
