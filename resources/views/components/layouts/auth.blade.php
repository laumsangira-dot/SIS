<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'ATC SIS') }} – Sign In</title>
        <meta name="description" content="Sign in to the Arusha Technical College Student Information System">
        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased min-h-screen flex bg-gray-50">

        {{-- ── Left Panel: Rich Academic Branding ── --}}
        <div class="hidden lg:flex lg:w-1/2 bg-[#0f172a] flex-col justify-between p-16 relative overflow-hidden">
            {{-- Background Image with Students --}}
            <div class="absolute inset-0 z-0">
                {{-- Student Background Image --}}
                <img src="{{ asset('background.jpg') }}" alt="Students" class="absolute inset-0 w-full h-full object-cover opacity-40 mix-blend-luminosity">
                
                {{-- Overlays to ensure text readability --}}
                <div class="absolute inset-0 bg-[#0f172a]/70"></div>
                
                {{-- Decorative glowing blobs --}}
                <div class="absolute top-[-20%] left-[-10%] w-[70%] h-[70%] bg-blue-600 rounded-full mix-blend-screen filter blur-[120px] opacity-30"></div>
                <div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[60%] bg-indigo-600 rounded-full mix-blend-screen filter blur-[100px] opacity-40"></div>
                
                {{-- Gradient fade --}}
                <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a] via-[#0f172a]/50 to-transparent"></div>
            </div>

            {{-- Top: Logo --}}
            <div class="relative z-10 flex items-center gap-4">
                <div class="w-12 h-12 bg-white/10 backdrop-blur-md border border-white/20 rounded-xl flex items-center justify-center shadow-2xl">
                    <span class="text-white text-lg font-bold font-heading tracking-wider">ATC</span>
                </div>
                <div>
                    <h1 class="text-white text-2xl font-bold font-heading tracking-tight drop-shadow-md">Student Information System</h1>
                    <p class="text-blue-200 text-sm font-medium">Arusha Technical College</p>
                </div>
            </div>

            {{-- Middle: Hero Content --}}
            <div class="relative z-10 my-auto py-12">
                <h2 class="text-white text-5xl font-bold font-heading leading-[1.15] mb-6 drop-shadow-lg">
                    Empowering the<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-white">next generation</span><br>
                    of innovators.
                </h2>
                <p class="text-gray-200 text-lg leading-relaxed max-w-lg mb-10 drop-shadow">
                    A unified, state-of-the-art platform seamlessly connecting students, faculty, and administration to foster academic excellence.
                </p>

                {{-- Feature Pills --}}
                <div class="flex flex-wrap gap-3">
                    <div class="px-4 py-2 rounded-full bg-black/30 border border-white/10 backdrop-blur-md flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-green-400 shadow-[0_0_8px_rgba(74,222,128,0.8)]"></div>
                        <span class="text-white text-sm font-medium">Real-time Analytics</span>
                    </div>
                    <div class="px-4 py-2 rounded-full bg-black/30 border border-white/10 backdrop-blur-md flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-blue-400 shadow-[0_0_8px_rgba(96,165,250,0.8)]"></div>
                        <span class="text-white text-sm font-medium">Secure Access</span>
                    </div>
                    <div class="px-4 py-2 rounded-full bg-black/30 border border-white/10 backdrop-blur-md flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-purple-400 shadow-[0_0_8px_rgba(192,132,252,0.8)]"></div>
                        <span class="text-white text-sm font-medium">Cloud Synced</span>
                    </div>
                </div>
            </div>

            {{-- Bottom: Footer/Credits --}}
            <div class="relative z-10 flex items-center justify-between border-t border-white/10 pt-8 mt-12">
                <p class="text-gray-300 text-sm">© {{ date('Y') }} Arusha Technical College.</p>
                <div class="flex gap-4 text-gray-300">
                    <a href="#" class="hover:text-white transition-colors text-sm font-medium">Help Center</a>
                    <a href="#" class="hover:text-white transition-colors text-sm font-medium">Privacy Policy</a>
                </div>
            </div>
        </div>

        {{-- ── Right Panel: Auth Form Container ── --}}
        <div class="flex-1 flex flex-col justify-center bg-gray-50 relative">
            {{-- Decorative top blob for mobile --}}
            <div class="absolute top-0 w-full h-64 bg-blue-600/5 rounded-b-[100px] lg:hidden -z-10"></div>
            
            <div class="w-full max-w-[440px] mx-auto px-6 sm:px-12 py-12 lg:py-0">
                {{-- Mobile Logo --}}
                <div class="flex items-center justify-center gap-3 mb-10 lg:hidden">
                    <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-600/30">
                        <span class="text-white text-lg font-bold font-heading">ATC</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-gray-900 text-xl font-bold font-heading leading-tight">ATC SIS</span>
                        <span class="text-gray-500 text-xs font-medium">Arusha Technical College</span>
                    </div>
                </div>

                {{-- Slot for Login Form --}}
                <div class="bg-white p-8 sm:p-10 rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100">
                    {{ $slot }}
                </div>
            </div>
        </div>

        @livewireScripts
    </body>
</html>
