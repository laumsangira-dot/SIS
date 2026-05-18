<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'ATC SIS') }} – {{ $header ?? 'Dashboard' }}</title>
        <meta name="description" content="Arusha Technical College Student Information System">
        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased bg-background flex min-h-screen overflow-hidden">

        <!-- Sidebar -->
        <x-navigation />

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden">

            <!-- ── Top Bar ── -->
            <header class="h-16 bg-white border-b border-border flex items-center justify-between px-6 shrink-0 shadow-sm">
                <div class="flex items-center gap-4">
                    <!-- Mobile Menu Button -->
                    <button id="hamburger-btn"
                        class="md:hidden text-gray-500 hover:text-navy transition-colors"
                        onclick="document.getElementById('mobile-sidebar').classList.toggle('-translate-x-full'); document.getElementById('mobile-overlay').classList.toggle('hidden')">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <!-- Page Title / Breadcrumb -->
                    <div>
                        <h1 class="text-base font-semibold text-navy font-heading leading-tight">{{ $header ?? 'Dashboard' }}</h1>
                        @if(isset($breadcrumb))
                            <p class="text-xs text-gray-400 leading-tight">{{ $breadcrumb }}</p>
                        @else
                            <p class="text-xs text-gray-400 leading-tight capitalize">
                                {{ ucfirst(auth()->user()?->role?->name ?? 'Admin') }} · Arusha Technical College
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Right: Notification Bell + User Avatar -->
                <div class="flex items-center gap-3">
                    <!-- Notification Bell -->
                    <button class="relative p-2 text-gray-400 hover:text-navy hover:bg-gray-100 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <!-- Notification badge -->
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white"></span>
                    </button>

                    <!-- Divider -->
                    <div class="w-px h-6 bg-border"></div>

                    <!-- User Info + Avatar -->
                    @auth
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-medium text-navy leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-400 capitalize leading-tight">{{ auth()->user()->role?->name ?? 'Administrator' }}</p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-white text-sm font-bold ring-2 ring-primary/20 shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                    </div>
                    @endauth
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-background p-6 md:p-8">
                <div class="max-w-[1280px] mx-auto w-full">
                    {{ $slot }}
                </div>
            </main>
        </div>

        @livewireScripts
    </body>
</html>
