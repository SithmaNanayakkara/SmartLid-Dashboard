@extends('layouts.app')

@section('content')
<h2>Alerts</h2>

@if($alerts->count())
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Severity</th>
                <th>Status</th>
                <th>Occurred At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alerts as $alert)
                <tr>
                    <td>{{ $alert->id }}</td>
                    <td>{{ $alert->type }}</td>
                    <td>{{ $alert->severity }}</td>
                    <td>{{ $alert->status }}</td>
                    <td>{{ $alert->occurred_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $alerts->links() }} <!-- pagination links -->
@else
    <p>No alerts found</p>
@endif

