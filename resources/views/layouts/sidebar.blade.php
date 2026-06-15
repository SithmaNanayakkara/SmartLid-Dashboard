<!-- resources/views/layouts/sidebar.blade.php -->
<div class="h-screen w-64 bg-gray-900 text-white fixed">
    <div class="p-4 text-xl font-bold border-b border-gray-700">
        My App
    </div>

    <nav class="mt-4 space-y-2">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="block px-4 py-2 hover:bg-gray-700 rounded">📊 Dashboard</a>

        <!-- Workers -->
        <div x-data="{ open: false }" class="px-4">
            <button @click="open = !open" 
                class="w-full text-left py-2 flex justify-between items-center hover:bg-gray-700 rounded">
                👷 Workers
                <span x-text="open ? '-' : '+'"></span>
            </button>
            <div x-show="open" class="ml-4 mt-2 space-y-1">
                <a href="{{ route('workers.create') }}" class="block px-2 py-1 hover:bg-gray-700 rounded">➕ Add New Worker</a>
                <a href="{{ route('workers.index') }}" class="block px-2 py-1 hover:bg-gray-700 rounded">📋 Worker Details</a>
             
            </div>
        </div>

        <!-- Helmets -->
        <div x-data="{ open: false }" class="px-4">
            <button @click="open = !open" 
                class="w-full text-left py-2 flex justify-between items-center hover:bg-gray-700 rounded">
                ⛑ Helmets
                <span x-text="open ? '-' : '+'"></span>
            </button>
            <div x-show="open" class="ml-4 mt-2 space-y-1">
                <a href="{{ route('helmets.create') }}" class="block px-2 py-1 hover:bg-gray-700 rounded">➕ Add New Helmet</a>
                <a href="{{ route('helmets.index') }}" class="block px-2 py-1 hover:bg-gray-700 rounded">📋 Helmet Details</a>
               
            </div>
        </div>
    </nav>
</div>
