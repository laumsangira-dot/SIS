<div>
    <x-slot name="header">Student Dashboard</x-slot>

    {{-- Welcome --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold font-heading text-navy tracking-tight">
                Welcome back, {{ auth()->user()?->name ?? 'Jane Doe' }} 👋
            </h2>
            <p class="text-gray-500 mt-2 text-sm max-w-xl leading-relaxed">Here's your academic overview for the current semester. Stay on track and keep up the great work!</p>
        </div>
        <div class="bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3">
            <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
            <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Fall Semester Active</span>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

        {{-- GPA --}}
        <div class="col-span-2 sm:col-span-1 bg-gradient-to-br from-blue-600 to-indigo-700 text-white rounded-2xl p-6 shadow-lg shadow-blue-500/20 relative overflow-hidden">
            {{-- Decorative bg --}}
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
            
            <p class="text-blue-100 text-xs font-semibold uppercase tracking-wider mb-3">Current GPA</p>
            <p class="text-5xl font-bold font-heading drop-shadow-sm">{{ $gpa }}</p>
            <div class="mt-4 flex items-center gap-3">
                <div class="flex-1 bg-black/20 rounded-full h-2 overflow-hidden shadow-inner">
                    <div class="h-full bg-gradient-to-r from-blue-200 to-white rounded-full relative" style="width: {{ ($gpa / 4) * 100 }}%">
                        <div class="absolute inset-0 bg-white/50 w-full h-full animate-[pulse_2s_ease-in-out_infinite]"></div>
                    </div>
                </div>
                <span class="text-white text-xs font-medium bg-black/20 px-2 py-0.5 rounded-md">/ 4.0</span>
            </div>
            <p class="text-blue-200 text-xs mt-3 font-medium">Target: 4.0</p>
        </div>

        {{-- Enrolled Credits --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 text-indigo-50 transition-colors group-hover:text-indigo-100">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z"/></svg>
            </div>
            <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2 relative z-10">Enrolled Credits</p>
            <p class="text-4xl font-bold font-heading text-navy relative z-10">{{ $enrolledCredits }}</p>
            <div class="mt-4 inline-flex items-center gap-1.5 px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-lg text-xs font-semibold relative z-10">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                {{ $enrolledCredits / 3 }} active courses
            </div>
        </div>

        {{-- Attendance --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 {{ $attendanceRate >= 75 ? 'text-green-50 group-hover:text-green-100' : 'text-red-50 group-hover:text-red-100' }} transition-colors">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2 relative z-10">Attendance Rate</p>
            <p class="text-4xl font-bold font-heading {{ $attendanceRate >= 75 ? 'text-green-600' : 'text-red-500' }} relative z-10">{{ $attendanceRate }}%</p>
            <div class="mt-4 inline-flex items-center gap-1.5 px-2.5 py-1 {{ $attendanceRate >= 75 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }} rounded-lg text-xs font-semibold relative z-10">
                @if($attendanceRate >= 75)
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                    Good standing
                @else
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                    Needs improvement
                @endif
            </div>
        </div>

        {{-- Upcoming Assignments --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 text-amber-50 transition-colors group-hover:text-amber-100">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
            </div>
            <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2 relative z-10">Assessments</p>
            <p class="text-4xl font-bold font-heading text-amber-600 relative z-10">{{ count($recentGrades) }}</p>
            <div class="mt-4 inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 text-amber-700 rounded-lg text-xs font-semibold relative z-10">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Completed
            </div>
        </div>
    </div>

    {{-- ── Main Row ── --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

        {{-- My Schedule --}}
        <div class="xl:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-navy font-heading">My Schedule</h3>
                <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-lg border border-gray-100 shadow-sm">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="text-xs font-semibold text-gray-600 uppercase">{{ now()->format('l, d M') }}</span>
                </div>
            </div>

            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 relative">
                {{-- Timeline vertical line --}}
                @if(count($todaySchedule) > 0)
                    <div class="absolute left-[54px] top-8 bottom-8 w-px bg-gray-100"></div>
                @endif

                <div class="space-y-8 relative z-10">
                    @forelse($todaySchedule as $index => $cls)
                    <div class="flex gap-6 group {{ !$cls['active'] ? 'opacity-60' : '' }}">
                        {{-- Time Box --}}
                        <div class="w-16 shrink-0 text-right pt-1">
                            <p class="text-sm font-bold {{ $cls['active'] ? 'text-blue-600' : 'text-gray-500' }}">{{ explode(' - ', $cls['time'])[0] }}</p>
                            <p class="text-[10px] text-gray-400 font-medium uppercase mt-0.5">{{ explode(' - ', $cls['time'])[1] ?? '' }}</p>
                        </div>
                        
                        {{-- Timeline Dot --}}
                        <div class="relative shrink-0 mt-2">
                            <div class="w-3 h-3 rounded-full {{ $cls['active'] ? 'bg-blue-600 ring-4 ring-blue-50' : 'bg-gray-200 border-2 border-white' }} shadow-sm z-10 relative"></div>
                            @if($cls['active'])
                                <div class="absolute inset-0 rounded-full bg-blue-600 animate-ping opacity-20"></div>
                            @endif
                        </div>
                        
                        {{-- Content Card --}}
                        <div class="flex-1 bg-gray-50 group-hover:bg-blue-50/50 transition-colors border border-gray-100 rounded-xl p-4 -mt-2">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-md {{ $cls['type'] === 'Lecture' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $cls['type'] }}
                                </span>
                                @if($cls['active'])
                                    <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded text-red-600 flex items-center gap-1">
                                        <div class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></div>
                                        Happening Now
                                    </span>
                                @endif
                            </div>
                            <p class="font-bold text-navy text-base">{{ $cls['course'] }}</p>
                            
                            <div class="flex flex-wrap items-center gap-4 mt-3 text-xs text-gray-500 font-medium">
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $cls['room'] }}
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    {{ $cls['lecturer'] }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12 px-4">
                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <p class="text-gray-500 font-medium">No classes scheduled for today.</p>
                        <p class="text-sm text-gray-400 mt-1">Enjoy your free time!</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right column --}}
        <div class="space-y-8">

            {{-- Recent Grades --}}
            <div>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-navy font-heading">Recent Grades</h3>
                    <a href="{{ route('student.grades.results') }}" class="text-sm text-blue-600 hover:text-blue-800 font-semibold transition-colors flex items-center gap-1">
                        View all 
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
                    <div class="divide-y divide-gray-100">
                        @forelse($recentGrades as $g)
                        <div class="flex items-center justify-between p-5 hover:bg-gray-50 transition-colors group">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 shrink-0 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-navy leading-tight mb-1">{{ $g['title'] }}</p>
                                    <p class="text-xs font-medium text-gray-500 leading-tight">{{ $g['course'] }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center justify-center min-w-[3rem] px-2.5 py-1.5 rounded-lg text-xs font-bold {{ $g['badge'] }} shadow-sm">
                                {{ $g['score'] }}%
                            </span>
                        </div>
                        @empty
                        <div class="p-8 text-center">
                            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="text-gray-500 font-medium text-sm">No grades recorded yet.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Quick Links Grid --}}
            <div>
                <h3 class="text-xl font-bold text-navy font-heading mb-6">Quick Access</h3>
                <div class="grid grid-cols-2 gap-4">
                    @php
                        $links = [
                            ['label'=>'My Results', 'route'=>'student.grades.results', 'icon'=>'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', 'color'=>'text-blue-600', 'bg'=>'bg-blue-50', 'hover'=>'hover:bg-blue-600 hover:text-white', 'border'=>'border-blue-100'],
                            ['label'=>'Attendance', 'route'=>'student.attendance.index', 'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color'=>'text-emerald-600', 'bg'=>'bg-emerald-50', 'hover'=>'hover:bg-emerald-600 hover:text-white', 'border'=>'border-emerald-100'],
                            ['label'=>'My Courses', 'route'=>'student.courses.index', 'icon'=>'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z', 'color'=>'text-indigo-600', 'bg'=>'bg-indigo-50', 'hover'=>'hover:bg-indigo-600 hover:text-white', 'border'=>'border-indigo-100'],
                            ['label'=>'Profile', 'route'=>'student.profile.index', 'icon'=>'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'color'=>'text-amber-600', 'bg'=>'bg-amber-50', 'hover'=>'hover:bg-amber-600 hover:text-white', 'border'=>'border-amber-100'],
                        ];
                    @endphp
                    @foreach($links as $l)
                    <a href="{{ route($l['route']) }}"
                       class="flex flex-col items-center justify-center gap-3 p-5 rounded-2xl {{ $l['bg'] }} {{ $l['color'] }} border {{ $l['border'] }} {{ $l['hover'] }} transition-all duration-300 group shadow-sm hover:shadow-md hover:-translate-y-1">
                        <div class="p-3 bg-white/80 rounded-xl group-hover:bg-white/20 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $l['icon'] }}"/>
                            </svg>
                        </div>
                        <span class="text-sm font-bold tracking-wide">{{ $l['label'] }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
