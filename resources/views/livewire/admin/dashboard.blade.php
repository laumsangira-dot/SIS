<div>
    <x-slot name="header">Dashboard</x-slot>

    {{-- ── Welcome Banner ── --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">Dashboard Overview</h2>
        <p class="text-gray-500 mt-1 text-sm">Welcome back, Admin. Here is what's happening today.</p>
    </div>

    {{-- ── Stat Cards Row ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        {{-- Total Students --}}
        <div class="bg-white border border-border rounded-[10px] p-5 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Students</p>
                    <p class="text-3xl font-bold font-heading text-navy">{{ number_format($studentCount) }}</p>
                    <p class="text-xs text-green-600 mt-2 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 11l5-5m0 0l5 5m-5-5v12" />
                        </svg>
                        Total enrollment
                    </p>
                </div>
                <div class="p-3 bg-blue-50 rounded-lg shrink-0">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Courses --}}
        <div class="bg-white border border-border rounded-[10px] p-5 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Courses</p>
                    <p class="text-3xl font-bold font-heading text-navy">{{ number_format($courseCount) }}</p>
                    <p class="text-xs text-blue-600 mt-2 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 11l5-5m0 0l5 5m-5-5v12" />
                        </svg>
                        {{ $departmentCount }} departments active
                    </p>
                </div>
                <div class="p-3 bg-indigo-50 rounded-lg shrink-0">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Active Lecturers --}}
        <div class="bg-white border border-border rounded-[10px] p-5 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Active Lecturers</p>
                    <p class="text-3xl font-bold font-heading text-navy">{{ number_format($lecturerCount) }}</p>
                    <p class="text-xs text-green-600 mt-2 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 11l5-5m0 0l5 5m-5-5v12" />
                        </svg>
                        Active faculty members
                    </p>
                </div>
                <div class="p-3 bg-emerald-50 rounded-lg shrink-0">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Pending Enrollments --}}
        <div class="bg-white border border-border rounded-[10px] p-5 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Pending Enrollments</p>
                    <p class="text-3xl font-bold font-heading text-navy">{{ number_format($pendingEnrollmentCount) }}</p>
                    <a href="{{ route('admin.enrollment.index') }}" class="text-xs text-amber-600 mt-2 hover:underline flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5l7 7-7 7" />
                        </svg>
                        Review pending requests
                    </a>
                </div>
                <div class="p-3 bg-amber-50 rounded-lg shrink-0">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Main Content Row ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Recent Registrations (2/3 width) --}}
        <div class="lg:col-span-2 bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-border">
                <h3 class="font-semibold text-navy font-heading">Recent Registrations</h3>
                <a href="{{ route('admin.students.index') }}"
                    class="text-xs text-primary hover:underline font-medium">View all →</a>
            </div>
            <div class="divide-y divide-border">
                @forelse($recentStudents as $student)
                    <div class="flex items-center justify-between px-6 py-3.5 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <span
                                    class="text-primary text-sm font-semibold">{{ strtoupper(substr($student->name, 0, 2)) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-navy leading-tight">{{ $student->name }}</p>
                                <p class="text-xs text-gray-500 font-mono leading-tight">
                                    {{ $student->student_id_number ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span
                                class="hidden sm:inline text-xs bg-blue-50 text-primary px-2 py-0.5 rounded-full font-medium">{{ $student->program?->name ?? 'Student' }}</span>
                            <span class="text-xs text-gray-400">{{ $student->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center text-gray-500 text-sm">
                        No recent registrations found.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Weekly Attendance (1/3 width) --}}
        <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-border">
                <h3 class="font-semibold text-navy font-heading">Weekly Attendance</h3>
                <p class="text-xs text-gray-500 mt-0.5">Average across all courses</p>
            </div>
            <div class="px-6 py-4">
                @php
                    $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
                    $rates = [94, 88, 92, 96, 89];
                @endphp
                <div class="space-y-3">
                    @foreach ($days as $i => $day)
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-gray-500 w-6 shrink-0">{{ $day }}</span>
                            <div class="flex-1 bg-gray-100 rounded-full h-2">
                                <div class="h-2 rounded-full bg-primary transition-all"
                                    style="width: {{ $rates[$i] }}%"></div>
                            </div>
                            <span
                                class="text-xs font-medium text-navy w-8 text-right shrink-0">{{ $rates[$i] }}%</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-5 pt-4 border-t border-border">
                    <p class="text-xs text-gray-500 mb-1">Overall Average</p>
                    <p class="text-2xl font-bold text-navy font-heading">91.8%</p>
                    <p class="text-xs text-green-600 mt-0.5">↑ Above 90% target</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ── System Actions ── --}}
    <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-border">
            <h3 class="font-semibold text-navy font-heading">System Actions</h3>
            <p class="text-xs text-gray-500 mt-0.5">Quick access to common administrative tasks</p>
        </div>
        <div class="p-6 grid grid-cols-2 sm:grid-cols-4 gap-4">
            @php
                $actions = [
                    [
                        'label' => 'Add Student',
                        'route' => 'admin.students.index',
                        'icon' =>
                            'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z',
                        'color' => 'text-primary bg-blue-50 border-blue-100',
                    ],
                    [
                        'label' => 'Add Course',
                        'route' => 'admin.courses.index',
                        'icon' =>
                            'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z',
                        'color' => 'text-indigo-600 bg-indigo-50 border-indigo-100',
                    ],
                    [
                        'label' => 'Generate Report',
                        'route' => 'admin.reports.index',
                        'icon' =>
                            'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                        'color' => 'text-amber-600 bg-amber-50 border-amber-100',
                    ],
                    [
                        'label' => 'Manage Users',
                        'route' => 'admin.users.index',
                        'icon' =>
                            'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
                        'color' => 'text-emerald-600 bg-emerald-50 border-emerald-100',
                    ],
                ];
            @endphp
            @foreach ($actions as $action)
                <a href="{{ route($action['route']) }}"
                    class="flex flex-col items-center gap-3 p-5 rounded-lg border {{ $action['color'] }} hover:shadow-sm transition-all group">
                    <div class="p-3 rounded-xl {{ $action['color'] }} group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="{{ $action['icon'] }}" />
                        </svg>
                    </div>
                    <span
                        class="text-sm font-medium text-navy text-center leading-tight">{{ $action['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
