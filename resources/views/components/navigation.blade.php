@php
    $user = auth()->user();
    $roleName = strtolower($user?->role?->name ?? 'admin');
    $role = $roleName;

    // Build role-specific nav items
    $navGroups = match ($role) {
        'admin' => [
            'main' => [
                ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard'],
                ['label' => 'Students', 'icon' => 'group', 'route' => 'admin.students.index'],
                ['label' => 'Lecturers', 'icon' => 'person_book', 'route' => 'admin.lecturers.index'],
                ['label' => 'Courses', 'icon' => 'school', 'route' => 'admin.courses.index'],
                ['label' => 'Enrollment', 'icon' => 'how_to_reg', 'route' => 'admin.enrollment.index'],
                ['label' => 'Attendance', 'icon' => 'event_available', 'route' => 'admin.attendance.index'],
                ['label' => 'Grades', 'icon' => 'grade', 'route' => 'admin.grades.index'],
                ['label' => 'Reports', 'icon' => 'assessment', 'route' => 'admin.reports.index'],
                ['label' => 'Users', 'icon' => 'manage_accounts', 'route' => 'admin.users.index'],
            ],
            'bottom' => [['label' => 'Settings', 'icon' => 'settings', 'route' => 'admin.settings.index']],
        ],
        'lecturer' => [
            'main' => [
                ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'lecturer.dashboard'],
                ['label' => 'My Courses', 'icon' => 'school', 'route' => 'lecturer.courses.index'],
                ['label' => 'Attendance', 'icon' => 'event_available', 'route' => 'lecturer.attendance.mark'],
                ['label' => 'Grade Entry', 'icon' => 'grade', 'route' => 'lecturer.grades.entry'],
                ['label' => 'My Students', 'icon' => 'group', 'route' => 'lecturer.students.index'],
            ],
            'bottom' => [],
        ],
        'student' => [
            'main' => [
                ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'student.dashboard'],
                ['label' => 'My Courses', 'icon' => 'school', 'route' => 'student.courses.index'],
                ['label' => 'My Results', 'icon' => 'grade', 'route' => 'student.grades.results'],
                ['label' => 'Attendance', 'icon' => 'event_available', 'route' => 'student.attendance.index'],
                ['label' => 'Profile', 'icon' => 'person', 'route' => 'student.profile.index'],
            ],
            'bottom' => [],
        ],
        default => ['main' => [], 'bottom' => []],
    };

    $portalLabel = match ($role) {
        'admin' => 'Management Portal',
        'lecturer' => 'Lecturer Portal',
        'student' => 'Student Portal',
        default => 'Portal',
    };
@endphp

@php
    // Helper to render a Material Symbols icon name as an SVG via Heroicons fallback
    $icons = [
        'dashboard' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
        'group' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>',
        'person_book' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>',
        'school' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z"/>',
        'how_to_reg' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
        'event_available' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>',
        'grade' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>',
        'assessment' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
        'manage_accounts' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
        'settings' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
        'logout' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>',
        'person' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
    ];
@endphp

<aside id="sidebar"
    class="hidden md:flex flex-col w-[260px] bg-[#0f172a] text-gray-400 shrink-0 h-screen overflow-y-auto border-r border-[#1e293b] shadow-xl relative z-20 transition-all duration-300">

    {{-- Decorative Background Elements --}}
    <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute top-0 left-[-20%] w-[150%] h-64 bg-blue-600/10 rounded-full blur-[80px]"></div>
    </div>

    <div class="relative z-10 flex flex-col h-full">
        {{-- Logo / Brand --}}
        <div class="h-20 flex items-center px-6 shrink-0 border-b border-white/5">
            <div class="flex items-center gap-4">
                <div
                    class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20 shrink-0">
                    <span class="text-white text-sm font-bold font-heading">ATC</span>
                </div>
                <div>
                    <p class="text-white text-base font-bold font-heading leading-tight tracking-wide">ATC SIS</p>
                    <p class="text-blue-300 text-[10px] leading-tight tracking-wider uppercase font-semibold mt-0.5">
                        {{ $portalLabel }}</p>
                </div>
            </div>
        </div>

        {{-- User Info Profile Card (Moved to top) --}}
        @auth
            <div class="px-5 mt-6 mb-2">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex items-center gap-4 backdrop-blur-md">
                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-600 to-purple-600 flex items-center justify-center text-white text-sm font-bold shadow-inner shrink-0 ring-2 ring-white/10">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-gray-100 text-sm font-bold leading-tight truncate font-heading">
                            {{ auth()->user()->name }}</p>
                        <p class="text-blue-400/80 text-xs font-medium capitalize mt-0.5">
                            {{ auth()->user()->role?->name ?? 'Admin' }}</p>
                    </div>
                </div>
            </div>
        @endauth

        {{-- Main Navigation --}}
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">
            <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-widest mb-3">Menu</p>
            @php $currentRoute = request()->routeIs('*') ? request()->route()?->getName() ?? '' : ''; @endphp
            @foreach ($navGroups['main'] as $item)
                @php
                    $isActive = request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*');
                    $linkClass = $isActive
                        ? 'relative flex items-center gap-3 px-3 py-3 rounded-xl bg-blue-600/10 text-blue-400 font-semibold text-sm transition-all duration-200 overflow-hidden group'
                        : 'relative flex items-center gap-3 px-3 py-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-gray-200 font-medium text-sm transition-all duration-200 group';
                    $route = route($item['route']);
                @endphp
                <a href="{{ $route }}" class="{{ $linkClass }}">
                    @if ($isActive)
                        <div
                            class="absolute left-0 top-1/2 -translate-y-1/2 w-1.5 h-8 bg-blue-500 rounded-r-full shadow-[0_0_10px_rgba(59,130,246,0.8)]">
                        </div>
                    @endif
                    <svg class="w-5 h-5 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ $isActive ? 'text-blue-400' : 'text-gray-500 group-hover:text-gray-300' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $icons[$item['icon']] ?? $icons['dashboard'] !!}
                    </svg>
                    <span class="ml-1 tracking-wide">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        {{-- Bottom Section: Settings + Logout --}}
        <div class="px-4 py-6 border-t border-white/5 space-y-1 bg-black/10">
            @foreach ($navGroups['bottom'] as $item)
                @php
                    $isActive = request()->routeIs($item['route']);
                    $linkClass = $isActive
                        ? 'flex items-center gap-3 px-3 py-3 rounded-xl bg-blue-600/10 text-blue-400 font-semibold text-sm transition-all group'
                        : 'flex items-center gap-3 px-3 py-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-gray-200 font-medium text-sm transition-all group';
                @endphp
                <a href="{{ route($item['route']) }}" class="{{ $linkClass }}">
                    <svg class="w-5 h-5 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ $isActive ? 'text-blue-400' : 'text-gray-500 group-hover:text-gray-300' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $icons[$item['icon']] ?? $icons['settings'] !!}
                    </svg>
                    <span class="ml-1 tracking-wide">{{ $item['label'] }}</span>
                </a>
            @endforeach

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-3 rounded-xl text-gray-400 hover:bg-red-500/10 hover:text-red-400 font-medium text-sm transition-all group">
                    <svg class="w-5 h-5 shrink-0 text-gray-500 group-hover:text-red-400 transition-transform duration-200 group-hover:scale-110"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $icons['logout'] !!}
                    </svg>
                    <span class="ml-1 tracking-wide">Logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- Mobile Sidebar Overlay --}}
<div id="mobile-overlay" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-40 hidden md:hidden transition-opacity"
    onclick="document.getElementById('mobile-sidebar').classList.add('-translate-x-full'); this.classList.add('hidden')">
</div>

{{-- Mobile Sidebar --}}
<aside id="mobile-sidebar"
    class="fixed top-0 left-0 h-full w-[280px] bg-[#0f172a] text-gray-400 z-50 flex flex-col transform -translate-x-full transition-transform duration-300 ease-in-out md:hidden shadow-2xl">
    <div class="h-20 flex items-center px-6 shrink-0 border-b border-white/5 bg-black/10">
        <div class="flex items-center gap-4">
            <div
                class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg">
                <span class="text-white text-sm font-bold font-heading">ATC</span>
            </div>
            <div>
                <p class="text-white text-base font-bold font-heading leading-tight tracking-wide">ATC SIS</p>
                <p class="text-blue-300 text-[10px] leading-tight tracking-wider uppercase font-semibold mt-0.5">
                    {{ $portalLabel }}</p>
            </div>
        </div>
    </div>

    @auth
        <div class="px-5 py-5 border-b border-white/5 bg-white/5">
            <div class="flex items-center gap-4">
                <div
                    class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-600 to-purple-600 flex items-center justify-center text-white text-sm font-bold shadow-inner ring-2 ring-white/10 shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-gray-100 text-sm font-bold leading-tight truncate font-heading">
                        {{ auth()->user()->name }}</p>
                    <p class="text-blue-400/80 text-xs font-medium capitalize mt-0.5">
                        {{ auth()->user()->role?->name ?? 'Admin' }}</p>
                </div>
            </div>
        </div>
    @endauth

    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
        <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-widest mb-3">Menu</p>
        @foreach ($navGroups['main'] as $item)
            @php
                $isActive = request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*');
                $linkClass = $isActive
                    ? 'relative flex items-center gap-3 px-3 py-3 rounded-xl bg-blue-600/10 text-blue-400 font-semibold text-sm transition-all group'
                    : 'relative flex items-center gap-3 px-3 py-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-gray-200 font-medium text-sm transition-all group';
            @endphp
            <a href="{{ route($item['route']) }}" class="{{ $linkClass }}">
                @if ($isActive)
                    <div
                        class="absolute left-0 top-1/2 -translate-y-1/2 w-1.5 h-8 bg-blue-500 rounded-r-full shadow-[0_0_10px_rgba(59,130,246,0.8)]">
                    </div>
                @endif
                <svg class="w-5 h-5 shrink-0 {{ $isActive ? 'text-blue-400' : 'text-gray-500 group-hover:text-gray-300' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $icons[$item['icon']] ?? $icons['dashboard'] !!}
                </svg>
                <span class="ml-1 tracking-wide">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="px-4 py-6 border-t border-white/5">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-3 px-3 py-3 rounded-xl text-gray-400 hover:bg-red-500/10 hover:text-red-400 font-medium text-sm transition-all">
                <svg class="w-5 h-5 shrink-0 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $icons['logout'] !!}
                </svg>
                <span class="ml-1 tracking-wide">Logout</span>
            </button>
        </form>
    </div>
</aside>
