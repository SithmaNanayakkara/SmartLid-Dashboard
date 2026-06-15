<!DOCTYPE html>
<html>
<head>
    <title>Supervisor Dashboard</title>
    <!-- Keep the refresh as requested -->
    <meta http-equiv="refresh" content="2"> 
    
    <!-- Modern Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #FDFBF7; /* Cream background from reference */
            color: #1a1a1a;
        }
        
        /* Smooth fade for refresh */
        .fade-in { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0.9; } to { opacity: 1; } }

        /* Status Animations */
        @keyframes pulse-danger {
            0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
            50% { box-shadow: 0 0 0 20px rgba(239, 68, 68, 0); }
        }
        .animate-danger { animation: pulse-danger 1.5s infinite; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden fade-in">

    <!-- Decorative Background Blob (Reference Style) -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-orange-200/40 rounded-full blur-[100px] -z-10 translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-blue-200/40 rounded-full blur-[100px] -z-10 -translate-x-1/2 translate-y-1/2"></div>

    <div class="max-w-5xl w-full">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Construction Monitor</h1>
                <p class="text-slate-500 font-medium mt-1">Real-time Site Safety Telemetry</p>
            </div>
            <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm border border-slate-200">
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                </span>
                <span class="text-sm font-semibold text-slate-600">Live Feed</span>
            </div>
        </div>

        @if($data)
            <!-- Bento Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

                <!-- 1. Main Status Card (Spans 8 columns) -->
                <div class="md:col-span-8 relative overflow-hidden rounded-[2.5rem] p-10 flex flex-col justify-between min-h-[300px] transition-all duration-300 {{ $data->status != 'Safe' ? 'bg-red-600 text-white animate-danger' : 'bg-[#1E293B] text-white' }}">
                    
                    <!-- Background Decoration -->
                    <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>

                    <div class="relative z-10 flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium opacity-80 uppercase tracking-widest mb-2">Current Status</p>
                            <h2 class="text-6xl font-black tracking-tighter">
                                {{ $data->status }}
                            </h2>
                        </div>
                        <!-- Status Icon -->
                        <div class="p-4 rounded-full {{ $data->status != 'Safe' ? 'bg-white/20' : 'bg-emerald-500/20 text-emerald-400' }}">
                            @if($data->status != 'Safe')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @endif
                        </div>
                    </div>

                    @if($data->status != 'Safe')
                        <div class="relative z-10 mt-4 p-4 bg-white/10 backdrop-blur-md rounded-xl border border-white/20">
                            <h3 class="font-bold text-xl flex items-center gap-2">
                                <span class="animate-pulse">🚨</span> EVACUATE IMMEDIATELY
                            </h3>
                            <p class="text-white/80 text-sm mt-1">Hazard detected in Sector 4. Alarm system active.</p>
                        </div>
                    @else
                        <div class="relative z-10 mt-4">
                            <p class="text-slate-400 text-lg">Site operations are running normally. No hazards detected.</p>
                        </div>
                    @endif
                </div>

                <!-- 2. Metrics Column (Spans 4 columns) -->
                <div class="md:col-span-4 flex flex-col gap-6">
                    
                    <!-- G-Force Card -->
                    <div class="flex-1 bg-white rounded-[2rem] p-6 shadow-xl shadow-slate-200/50 border border-slate-100 flex items-center gap-6">
                        <div class="h-16 w-16 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-slate-500 text-sm font-semibold uppercase">Impact / G-Force</p>
                            <p class="text-3xl font-bold text-slate-800">{{ $data->g_force }} <span class="text-lg text-slate-400 font-normal">g</span></p>
                        </div>
                    </div>

                    <!-- Temperature Card -->
                    <div class="flex-1 bg-white rounded-[2rem] p-6 shadow-xl shadow-slate-200/50 border border-slate-100 flex items-center gap-6">
                        <div class="h-16 w-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-slate-500 text-sm font-semibold uppercase">Temperature</p>
                            <p class="text-3xl font-bold text-slate-800">{{ $data->temperature }} <span class="text-lg text-slate-400 font-normal">°C</span></p>
                        </div>
                    </div>

                </div>

                <!-- 3. Bottom Controls Bar (Spans Full Width) -->
                <div class="md:col-span-12 bg-white rounded-[2rem] p-6 shadow-lg border border-slate-100 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 font-bold uppercase">Last Sync</p>
                            <p class="text-slate-700 font-mono">{{ $data->created_at }}</p>
                        </div>
                    </div>

                    <!-- Sound Toggle Button (Styled as a large pill) -->
                    <button id="toggleBtn" onclick="toggleSound()" class="group relative inline-flex items-center gap-3 px-8 py-4 rounded-full font-bold transition-all duration-300 bg-slate-100 text-slate-600 hover:bg-slate-200">
                        <!-- Icon changes via JS -->
                        <span id="btnIcon">🔊</span>
                        <span id="btnText">Checking...</span>
                    </button>
                </div>

            </div>

            <input type="hidden" id="currentStatus" value="{{ $data->status }}">
            
            <audio id="siren" loop>
                <source src="{{ asset('alarm.mp3.mp3') }}" type="audio/mpeg">
            </audio>

        @else
            <!-- Loading State -->
            <div class="flex flex-col items-center justify-center h-96 w-full text-slate-400">
                <svg class="animate-spin h-10 w-10 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p>Establishing Connection to Sensors...</p>
            </div>
        @endif
    </div>

    <!-- Original Backend Logic (Preserved) -->
    <script>
        // 1. Get Elements
        var status = document.getElementById('currentStatus') ? document.getElementById('currentStatus').value : 'Safe';
        var audio = document.getElementById('siren');
        var btn = document.getElementById('toggleBtn');
        var btnText = document.getElementById('btnText');
        var btnIcon = document.getElementById('btnIcon');

        // 2. Load "Sound Enabled" setting from memory (Default is ON)
        var soundEnabled = localStorage.getItem('sound_enabled');
        if (soundEnabled === null) {
            soundEnabled = 'true'; // Default to ON
        }

        // 3. Update Button Appearance based on setting
        updateButton();

        // 4. Play Logic
        if (status !== 'Safe' && soundEnabled === 'true') {
            if(audio) {
                var playPromise = audio.play();
                if (playPromise !== undefined) {
                    playPromise.catch(error => {
                        console.log("Click page to allow audio.");
                    });
                }
            }
        }

        // --- FUNCTIONS ---

        function toggleSound() {
            if (soundEnabled === 'true') {
                soundEnabled = 'false';
                if(audio) { audio.pause(); audio.currentTime = 0; } // Stop sound instantly
            } else {
                soundEnabled = 'true';
                if(status !== 'Safe' && audio) audio.play(); // Start sound instantly if danger
            }
            
            // Save setting to browser memory
            localStorage.setItem('sound_enabled', soundEnabled);
            updateButton();
        }

        function updateButton() {
            if(btn) {
                // Tailwind classes for Active/Inactive states
                if (soundEnabled === 'true') {
                    btnText.innerText = "Sound Enabled";
                    btnIcon.innerText = "🔊";
                    btn.className = "group relative inline-flex items-center gap-3 px-8 py-3 rounded-full font-bold transition-all duration-300 bg-slate-900 text-white hover:shadow-lg hover:-translate-y-1";
                } else {
                    btnText.innerText = "Sound Muted";
                    btnIcon.innerText = "🔇";
                    btn.className = "group relative inline-flex items-center gap-3 px-8 py-3 rounded-full font-bold transition-all duration-300 bg-slate-200 text-slate-500 hover:bg-slate-300";
                }
            }
        }
    </script>
</body>
</html>