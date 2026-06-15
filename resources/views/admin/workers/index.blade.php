<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Workers') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('workers.create') }}" class="bg-blue-500 text-black px-9 py- rounded mb-4 inline-block">Add Worker</a>

                <table class="min-w-full border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 border">ID</th>
                            <th class="px-4 py-2 border">Name</th>
                            <th class="px-4 py-2 border">Employee ID</th>
                            <th class="px-4 py-2 border">Certified</th>
                            <th class="px-4 py-2 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($workers as $worker)
                        <tr>
                            <td class="px-4 py-2 border">{{ $worker->id }}</td>
                            <td class="px-4 py-2 border">{{ $worker->name }}</td>
                            <td class="px-4 py-2 border">{{ $worker->employee_id }}</td>
                            <td class="px-4 py-2 border">
                                @if(isset($worker->isCertified) && $worker->isCertified)
                                    ✅
                                @else
                                    ❌
                                @endif
                            </td>
                            <td class="px-4 py-2 border">
                                <a href="{{ route('workers.show', $worker) }}" class="text-blue-600">View</a> |
                                <a href="{{ route('workers.edit', $worker) }}" class="text-green-600">Edit</a> |
                                <form action="{{ route('workers.destroy', $worker) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600" onclick="return confirm('Delete this worker?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $workers->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
