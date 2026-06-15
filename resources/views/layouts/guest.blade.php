<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-900 text-slate-900">
        
        <div class="min-h-screen flex">
            
            <!-- Left Side: Content & Form -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 relative z-10 bg-slate-900">
                
                <!-- Background Decoration (Subtle Glows) -->
                <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
                    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-blue-600/20 rounded-full blur-[100px]"></div>
                    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-purple-600/20 rounded-full blur-[100px]"></div>
                </div>

                <div class="w-full max-w-md relative z-10">
                    <!-- Brand -->
                    <div class="mb-10 text-center">
                         <a href="/" class="inline-flex items-center gap-3 group">
                            <div class="p-3 bg-white/10 border border-white/20 rounded-xl backdrop-blur-md shadow-lg group-hover:bg-white/20 transition-all duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <span class="text-3xl font-bold text-white tracking-tight">SmartLid</span>
                         </a>
                    </div>

                    <!-- Form Card -->
                    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden ring-1 ring-white/10">
                        <div class="p-8 sm:p-10">
                            {{ $slot }}
                        </div>
                    </div>

                    <!-- Footer Links -->
                    <div class="mt-8 text-center">
                        <p class="text-slate-500 text-sm">&copy; {{ date('Y') }} SmartLid Systems.</p>
                        <div class="mt-4 flex justify-center gap-6 text-sm font-medium text-slate-400">
                            <a href="#" class="hover:text-white transition-colors">Privacy</a>
                            <a href="#" class="hover:text-white transition-colors">Terms</a>
                            <a href="#" class="hover:text-white transition-colors">Help</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Immersive Image -->
            <div class="hidden lg:block lg:w-1/2 relative bg-slate-800">
                <!-- Image -->
                <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2564&auto=format&fit=crop" 
                     alt="Background" 
                     class="absolute inset-0 w-full h-full object-cover opacity-60 mix-blend-overlay">
                
                <!-- Gradient Overlay for Mood -->
                <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-900/40 to-blue-900/30"></div>
                
                <!-- Content Overlay on Image -->
                <div class="absolute bottom-0 left-0 p-16 w-full text-white z-20">
                    <div class="max-w-md">
                        <h2 class="text-4xl font-bold mb-4 leading-tight">Next-Gen Safety Intelligence</h2>
                        <p class="text-lg text-slate-300 leading-relaxed">
                            Monitor, detect, and protect your workforce with real-time biometric data and blockchain verification.
                        </p>
                        
                        <div class="mt-8 flex items-center gap-4">
                            <div class="flex -space-x-3">
                                <img class="w-10 h-10 rounded-full border-2 border-slate-900" src="https://ui-avatars.com/api/?name=A+B&background=random" alt="User">
                                <img class="w-10 h-10 rounded-full border-2 border-slate-900" src="https://ui-avatars.com/api/?name=C+D&background=random" alt="User">
                                <img class="w-10 h-10 rounded-full border-2 border-slate-900" src="https://ui-avatars.com/api/?name=E+F&background=random" alt="User">
                            </div>
                            <span class="text-sm font-medium text-slate-300">Trusted by top industry leaders</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </body>
</html>