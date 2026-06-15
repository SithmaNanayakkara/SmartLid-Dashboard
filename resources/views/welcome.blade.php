<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmartLid - Intelligent Safety</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen relative flex items-center justify-center overflow-hidden bg-slate-900">
    
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-slate-900/80 bg-gradient-to-br from-slate-900 via-slate-900/90 to-blue-900/40 backdrop-blur-sm"></div>
        <img src="{{ asset('images/background2.jpg') }}" alt="Background" class="w-full h-full object-cover opacity-50 mix-blend-overlay">
    </div>

    <!-- Top Navigation -->
    <nav class="absolute top-0 right-0 z-20 p-6">
        <div class="flex items-center gap-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="group flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 text-white text-sm font-medium border border-white/10 hover:bg-white/20 hover:border-white/30 transition-all backdrop-blur-md">
                        Dashboard
                        <svg class="w-4 h-4 text-white/70 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-200 hover:text-white transition-colors px-3 py-2">
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-blue-600 text-white text-sm font-medium hover:bg-blue-500 shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5">
                            Get Started
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <!-- Main Content Card -->
    <div class="relative z-10 w-full max-w-5xl mx-4 bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[600px]">
        
        <!-- Left Side: Content -->
        <div class="w-full md:w-1/2 p-12 md:p-16 flex flex-col justify-center bg-white relative">
            <!-- Decorative Pattern -->
            <div class="absolute top-0 left-0 w-24 h-24 bg-gradient-to-br from-blue-50 to-transparent rounded-br-full opacity-50"></div>

            <div class="relative">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-bold uppercase tracking-wide mb-6">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                    Next Gen Safety
                </div>

                <h1 class="text-4xl md:text-5xl font-bold text-slate-900 leading-tight tracking-tight mb-4">
                    Welcome to <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">SmartLid</span>
                </h1>
                
                <p class="text-lg text-slate-500 mb-8 leading-relaxed max-w-md">
                    "Building smarter. Working safer. Powered by Smart Lid." <br>
                    <span class="text-sm text-slate-400 mt-2 block">Real-time IoT monitoring for the modern workforce.</span>
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-8 py-3.5 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800 transition-all hover:shadow-lg transform hover:-translate-y-0.5">
                        Create Account
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-8 py-3.5 rounded-xl bg-slate-50 text-slate-700 font-semibold border border-slate-200 hover:bg-slate-100 hover:border-slate-300 transition-all">
                        Sign In
                    </a>
                </div>
            </div>

            <!-- Footer micro-copy -->
            <div class="mt-12 pt-8 border-t border-slate-100 flex items-center gap-4 text-sm text-slate-400">
                <div class="flex -space-x-2">
                    <div class="w-8 h-8 rounded-full bg-slate-200 border-2 border-white flex items-center justify-center text-xs font-bold text-slate-500">A</div>
                    <div class="w-8 h-8 rounded-full bg-slate-300 border-2 border-white flex items-center justify-center text-xs font-bold text-slate-600">B</div>
                    <div class="w-8 h-8 rounded-full bg-slate-400 border-2 border-white flex items-center justify-center text-xs font-bold text-slate-700">C</div>
                </div>
                <p>Trusted by industry leaders</p>
            </div>
        </div>

        <!-- Right Side: Image (Full Bleed) -->
        <div class="w-full md:w-1/2 relative bg-slate-100">
            <!-- Image Overlay for text contrast if needed, or just aesthetic tint -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/20 to-transparent mix-blend-multiply pointer-events-none"></div>
            
            <img src="{{ asset('images/4.jpg') }}" alt="Smart Helmet Technology" class="absolute inset-0 w-full h-full object-cover">
            
            <!-- Floating Feature Card (Optional visual interest) -->
            <div class="absolute bottom-8 left-8 right-8 bg-white/95 backdrop-blur-sm p-4 rounded-xl shadow-lg border border-white/20 hidden md:block">
                <div class="flex items-center gap-4">
                    <div class="p-3 rounded-lg bg-green-50 text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 font-bold uppercase tracking-wider">System Status</p>
                        <p class="text-sm font-semibold text-slate-900">Active Monitoring Enabled</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>