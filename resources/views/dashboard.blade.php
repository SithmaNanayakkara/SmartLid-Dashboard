<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-extrabold text-3xl text-transparent bg-clip-text bg-gradient-to-r from-slate-800 to-slate-600 leading-tight tracking-tight">
                    {{ __('Dashboard Overview') }}
                </h2>
                <p class="mt-2 text-sm text-slate-500 font-medium">Monitor workforce safety and system metrics in real-time.</p>
            </div>
            <div class="hidden sm:flex items-center gap-3 px-4 py-2 bg-white rounded-full shadow-sm border border-slate-100">
                <span class="flex h-3 w-3 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                </span>
                <span class="text-sm font-bold text-slate-700">System Operational</span>
            </div>
        </div>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <div class="py-10 min-h-screen bg-[#f8fafc] bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-slate-100 via-slate-50 to-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">

                <a href="{{ route('workers.index') }}" 
                   class="group relative flex flex-col justify-between rounded-2xl bg-white p-6 shadow-lg shadow-slate-200/50 hover:shadow-blue-500/20 hover:-translate-y-1 transition-all duration-300 border border-slate-100">
                    <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                        <svg class="w-24 h-24 text-blue-600 transform rotate-12" fill="currentColor" viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    </div>
                    <div class="flex items-start justify-between mb-6 z-10">
                        <div class="rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-400 p-3.5 text-white shadow-md shadow-blue-500/30">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div class="flex items-center text-xs font-bold uppercase tracking-wider text-slate-400 group-hover:text-blue-600 transition-colors bg-slate-50 px-2 py-1 rounded-md">
                            Manage <svg class="w-3 h-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </div>
                    </div>
                    <div class="z-10">
                        <h3 class="text-xl font-bold text-slate-800 group-hover:text-blue-600 transition-colors">Workers Directory</h3>
                        <p class="mt-2 text-sm text-slate-500 font-medium leading-relaxed">Personnel profiles & blockchain identity verification.</p>
                    </div>
                </a>

                <a href="{{ route('helmets.index') }}"
                   class="group relative flex flex-col justify-between rounded-2xl bg-white p-6 shadow-lg shadow-slate-200/50 hover:shadow-emerald-500/20 hover:-translate-y-1 transition-all duration-300 border border-slate-100">
                    <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                        <svg class="w-24 h-24 text-emerald-600 transform -rotate-12" fill="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    </div>
                    <div class="flex items-start justify-between mb-6 z-10">
                        <div class="rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-400 p-3.5 text-white shadow-md shadow-emerald-500/30">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div class="flex items-center text-xs font-bold uppercase tracking-wider text-slate-400 group-hover:text-emerald-600 transition-colors bg-slate-50 px-2 py-1 rounded-md">
                            Assets <svg class="w-3 h-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </div>
                    </div>
                    <div class="z-10">
                        <h3 class="text-xl font-bold text-slate-800 group-hover:text-emerald-600 transition-colors">Smart Helmets</h3>
                        <p class="mt-2 text-sm text-slate-500 font-medium leading-relaxed">Equipment tracking & real-time IoT connectivity.</p>
                    </div>
                </a>

                <a href="{{ route('alarm') }}"
                   class="group relative flex flex-col justify-between rounded-2xl bg-white p-6 shadow-lg shadow-slate-200/50 hover:shadow-violet-500/20 hover:-translate-y-1 transition-all duration-300 border border-slate-100">
                    <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                         <svg class="w-24 h-24 text-violet-600 transform rotate-6" fill="currentColor" viewBox="0 0 24 24"><path d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                    </div>
                    <div class="flex items-start justify-between mb-6 z-10">
                        <div class="rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-500 p-3.5 text-white shadow-md shadow-violet-500/30">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="flex items-center text-xs font-bold uppercase tracking-wider text-slate-400 group-hover:text-violet-600 transition-colors bg-slate-50 px-2 py-1 rounded-md">
                            Live Feed <svg class="w-3 h-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </div>
                    </div>
                    <div class="z-10">
                        <h3 class="text-xl font-bold text-slate-800 group-hover:text-violet-600 transition-colors">Fatigue Monitoring</h3>
                        <p class="mt-2 text-sm text-slate-500 font-medium leading-relaxed">AI-powered analysis of camera feeds & alerts.</p>
                    </div>
                </a>

            </div>

            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 overflow-hidden border border-slate-100">
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-white">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-1 bg-red-500 rounded-full"></div>
                        <h3 class="text-lg font-bold text-slate-800 tracking-tight">Safety Alert Log</h3>
                        <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-bold text-red-600 ring-1 ring-inset ring-red-600/10 animate-pulse">
                            Live
                        </span>
                    </div>
                    <button onclick="fetchFalls()" class="group flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400 group-hover:text-blue-500 group-hover:rotate-180 transition-all duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Refresh
                    </button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold tracking-wider">
                                <th class="px-6 py-4 w-24">Log ID</th>
                                <th class="px-6 py-4">Status / Type</th>
                                <th class="px-6 py-4">Timestamp</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="falls-table-body" class="divide-y divide-slate-100 text-sm">
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400 italic">
                                    <div class="flex flex-col items-center gap-2">
                                        <svg class="animate-spin h-6 w-6 text-slate-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Connecting to stream...
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="bg-slate-50/50 px-6 py-3 border-t border-slate-200 text-xs font-medium text-slate-400 flex justify-end">
                   <span class="flex items-center gap-2">
                       <span class="block h-2 w-2 rounded-full bg-slate-300 animate-pulse"></span>
                       Auto-sync active (5s)
                   </span>
                </div>
            </div>

        </div>
    </div>

    <script>
    async function fetchFalls() {
        try {
            const res = await fetch('/falls');
            const falls = await res.json();

            const tbody = document.getElementById('falls-table-body');
            tbody.innerHTML = '';
            
            if(falls.length === 0) {
                 tbody.innerHTML = `<tr><td colspan="4" class="px-6 py-12 text-center text-slate-400">No alerts recorded in current session.</td></tr>`;
                 return;
            }

            falls.forEach((fall, index) => {
                const isFall = fall.status && fall.status.toLowerCase().includes('fall');
                
                // Enhanced Badge Logic
                const statusBadge = isFall 
                    ? `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-red-50 to-red-100 text-red-700 border border-red-200 shadow-sm">
                          <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                          </span>
                          CRITICAL: ${fall.status}
                        </span>`
                    : `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white text-emerald-700 border border-emerald-200 shadow-sm">
                          <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                          ${fall.status}
                        </span>`;

                // Enhanced Row Logic
                const rowClass = isFall 
                    ? 'bg-red-50/60 hover:bg-red-50 transition-colors' 
                    : 'bg-white hover:bg-slate-50 transition-colors';
                
                const textClass = isFall ? 'text-red-800 font-semibold' : 'text-slate-600';

                tbody.innerHTML += `
                    <tr class="group border-b border-slate-100 last:border-0 ${rowClass}">
                        <td class="px-6 py-4 font-mono text-xs text-slate-400 group-hover:text-slate-600">#${String(index+1).padStart(4, '0')}</td>
                        <td class="px-6 py-4">
                            ${statusBadge}
                        </td>
                        <td class="px-6 py-4 ${textClass} text-xs">
                             <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>${new Date(fall.time).toLocaleDateString()}</span>
                                <span class="font-bold opacity-70">${new Date(fall.time).toLocaleTimeString()}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                             <button class="px-3 py-1.5 text-xs font-bold text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">View Report</button>
                        </td>
                    </tr>
                `;
            });
        } catch (error) {
            console.error("Error loading falls:", error);
            document.getElementById('falls-table-body').innerHTML = `<tr><td colspan="4" class="px-6 py-4 text-center text-red-500 text-sm font-bold bg-red-50">⚠️ Connection Error - Retrying...</td></tr>`;
        }
    }

    fetchFalls();
    setInterval(fetchFalls, 5000);
    </script>

</x-app-layout>