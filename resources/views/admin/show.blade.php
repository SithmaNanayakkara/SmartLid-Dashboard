<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Worker: {{ $worker->name }}</h2></x-slot>

  <div class="grid md:grid-cols-2 gap-4">
    <div class="bg-white p-4 rounded shadow">
      <div><b>Employee ID:</b> {{ $worker->employee_id }}</div>
      <div><b>Email:</b> {{ $worker->email ?? '—' }}</div>
      <div><b>Phone:</b> {{ $worker->phone ?? '—' }}</div>
    </div>

    <div class="bg-white p-4 rounded shadow">
      <h3 class="font-semibold mb-2">Blockchain Certification</h3>
      @if ($isCertified)
        <div class="text-green-600 font-bold">Verified ✅</div>
        <div>Valid until: {{ \Carbon\Carbon::createFromTimestamp($onchain['validUntil'])->toDateString() }}</div>
      @else
        <div class="text-red-600 font-bold">Not Verified / Expired / Revoked ❌</div>
      @endif
      <div class="text-xs text-gray-500 mt-2">WorkerKey: {{ $workerKeyHex }}</div>
      <div class="text-xs break-all">DataHash: {{ $onchain['dataHash'] ?? '—' }}</div>
      <div class="text-xs">Issuer: {{ $onchain['issuer'] ?? '—' }}</div>
    </div>
  </div>

  <div class="bg-white p-4 rounded shadow mt-6">
    <h3 class="font-semibold mb-2">Recent Alerts</h3>
    <ul class="list-disc ml-6">
      @foreach($worker->alerts()->latest('occurred_at')->take(10)->get() as $a)
        <li>{{ $a->occurred_at->toDayDateTimeString() }} — {{ $a->type }} ({{ $a->status }})</li>
      @endforeach
    </ul>
  </div>
</x-app-layout>
