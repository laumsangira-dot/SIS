<div>
    <x-slot name="header">Lecturer Dashboard</x-slot>

    {{-- Welcome --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">
            Good morning, {{ auth()->user()?->name ?? 'Dr. Lecturer' }}
        </h2>
        <p class="text-gray-500 mt-1 text-sm">Here's your teaching overview for today.</p>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <div class="bg-white border border-border rounded-[10px] p-5 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">My Courses</p>
                    <p class="text-3xl font-bold font-heading text-navy">{{ $courseCount }}</p>
                    <p class="text-xs text-gray-400 mt-2">Active this semester</p>
                </div>
                <div class="p-3 bg-blue-50 rounded-lg">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white border border-border rounded-[10px] p-5 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Students</p>
                    <p class="text-3xl font-bold font-heading text-navy">{{ $studentCount }}</p>
                    <p class="text-xs text-green-600 mt-2">Across all courses</p>
                </div>
                <div class="p-3 bg-emerald-50 rounded-lg">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white border border-border rounded-[10px] p-5 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Pending Grades</p>
                    <p class="text-3xl font-bold font-heading text-navy">{{ $pendingGradesCount }}</p>
                    <p class="text-xs text-amber-600 mt-2">Needs attention</p>
                </div>
                <div class="p-3 bg-amber-50 rounded-lg">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Main Row ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Today's Schedule --}}
        <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-border">
                <h3 class="font-semibold text-navy font-heading">Today's Schedule</h3>
                <span class="text-xs text-gray-400">{{ now()->format('l, d M Y') }}</span>
            </div>
            <div class="p-6 space-y-4">
                @forelse($todaySchedule as $cls)
                <div class="flex gap-4 {{ !$cls['active'] ? 'opacity-50' : '' }}">
                    <div class="w-px bg-{{ $cls['active'] ? 'primary' : 'gray-300' }} rounded-full mx-2 self-stretch" style="width:4px; min-height: 56px; background: {{ $cls['active'] ? '#1d4ed8' : '#d1d5db' }}"></div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <p class="text-xs font-medium text-gray-400">{{ $cls['time'] }}</p>
                            <span class="text-xs px-2 py-0.5 rounded-full {{ $cls['type'] === 'Lecture' ? 'bg-blue-50 text-primary' : 'bg-emerald-50 text-emerald-700' }}">{{ $cls['type'] }}</span>
                        </div>
                        <p class="font-medium text-navy text-sm leading-tight">{{ $cls['course'] }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            <span class="font-mono">{{ $cls['code'] }}</span> · {{ $cls['room'] }}
                        </p>
                    </div>
                </div>
                @empty
                <div class="text-center py-10 text-gray-400 text-sm italic">
                    No classes scheduled for today.
                </div>
                @endforelse
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-border">
                <h3 class="font-semibold text-navy font-heading">Quick Actions</h3>
                <p class="text-xs text-gray-500 mt-0.5">Common tasks at your fingertips</p>
            </div>
            <div class="p-6 grid grid-cols-2 gap-4">
                @php
                    $actions = [
                        ['label'=>'Mark Attendance','route'=>'lecturer.attendance.mark','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4','color'=>'text-primary bg-blue-50 border-blue-100'],
                        ['label'=>'Enter Grades','route'=>'lecturer.grades.entry','icon'=>'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z','color'=>'text-emerald-600 bg-emerald-50 border-emerald-100'],
                        ['label'=>'My Courses','route'=>'lecturer.courses.index','icon'=>'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z','color'=>'text-indigo-600 bg-indigo-50 border-indigo-100'],
                        ['label'=>'My Students','route'=>'lecturer.students.index','icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z','color'=>'text-amber-600 bg-amber-50 border-amber-100'],
                    ];
                @endphp
                @foreach($actions as $a)
                <a href="{{ route($a['route']) }}"
                   class="flex flex-col items-center gap-3 p-4 rounded-lg border {{ $a['color'] }} hover:shadow-sm transition-all group text-center">
                    <div class="p-2.5 rounded-lg {{ $a['color'] }} group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $a['icon'] }}"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-navy leading-tight">{{ $a['label'] }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
