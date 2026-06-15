<x-app-layout>
    <div class="container mx-auto mt-10">
        <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg">
            <div class="bg-blue-600 text-white text-center py-4 rounded-t-lg">
                <h2 class="text-xl font-bold">➕ Add New Helmet</h2>
            </div>

            <div class="p-6">
                <form action="{{ route('helmets.store') }}" method="POST">
                    @csrf

                    {{-- Helmet Code --}}
                    <div class="mb-4">
                        <label for="helmet_code" class="block font-semibold mb-1">Helmet Code</label>
                        <input type="text" id="helmet_code" name="helmet_code" placeholder="Enter Helmet Code"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    {{-- Assign Worker --}}
                    <div class="mb-4">
                        <label for="worker_id" class="block font-semibold mb-1">Assign Worker</label>
                        <select id="worker_id" name="worker_id"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option disabled selected>-- Select Worker --</option>
                            @foreach($workers as $worker)
                                <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <label for="status" class="block font-semibold mb-1">Status</label>
                        <select id="status" name="status"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="active">✅ Active</option>
                            <option value="inactive">❌ Inactive</option>
                        </select>
                    </div>

                    {{-- Battery Level --}}
                    <div class="mb-4">
                        <label for="battery_level" class="block font-semibold mb-1">Battery Level (%)</label>
                        <input type="number" id="battery_level" name="battery_level" min="0" max="100"
                               placeholder="e.g., 85"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    {{-- Last Activity --}}
                    <div class="mb-6">
                        <label for="last_activity" class="block font-semibold mb-1">Last Activity</label>
                        <input type="datetime-local" id="last_activity" name="last_activity"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    {{-- Submit Button --}}
                    <div class="text-right">
                        <button type="submit"
                                class="bg-green-500 text-white px-6 py-2 rounded-md hover:bg-green-600 transition-colors">
                            💾 Add Helmet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
