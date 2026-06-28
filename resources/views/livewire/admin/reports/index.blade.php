<div>
    <x-slot name="header">Reports</x-slot>

    <div class="mb-8">
        <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">Report Generation</h2>
        <p class="text-gray-500 mt-1 text-sm">Generate and download academic and administrative reports.</p>
    </div>

    {{-- Filters --}}
    <div class="bg-white border border-border rounded-[10px] shadow-sm p-5 mb-6">
        <div class="flex flex-col sm:flex-row gap-3 items-end">
            <div class="flex-1 space-y-1.5">
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Academic Year</label>
                <select wire:model.live="academic_year" class="w-full rounded-md border border-border px-3 py-2.5 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="">All Years</option>
                    <option value="2024/2025">2024/2025</option>
                    <option value="2023/2024">2023/2024</option>
                    <option value="2022/2023">2022/2023</option>
                </select>
            </div>
            <div class="flex-1 space-y-1.5">
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Semester</label>
                <select wire:model.live="semester" class="w-full rounded-md border border-border px-3 py-2.5 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="">All Semesters</option>
                    <option value="1">Semester 1</option>
                    <option value="2">Semester 2</option>
                </select>
            </div>
            <div class="flex-1 space-y-1.5">
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Department</label>
                <select wire:model.live="department_id" class="w-full rounded-md border border-border px-3 py-2.5 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Report Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @php
            $reports = [
                [
                    'type'    => 'student_enrollment',
                    'title'   => 'Student Enrollment Report',
                    'desc'    => 'Comprehensive list of all students enrolled in the current academic year, broken down by program and year of study.',
                    'icon'    => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
                    'color'   => 'bg-blue-50 text-primary',
                    'formats' => ['PDF', 'CSV'],
                    'count'   => number_format($summary['studentCount']) . ' students',
                ],
                [
                    'type'    => 'academic_performance',
                    'title'   => 'Academic Performance',
                    'desc'    => 'Overview of student grades, GPA distribution, and academic standing across all departments and courses.',
                    'icon'    => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z',
                    'color'   => 'bg-emerald-50 text-emerald-600',
                    'formats' => ['PDF', 'CSV'],
                    'count'   => 'Avg GPA: ' . number_format($summary['avgGpa'], 2),
                ],
                [
                    'type'    => 'attendance_summary',
                    'title'   => 'Attendance Summary',
                    'desc'    => 'Summary of average attendance rates per course, lecturer, and department for the selected period.',
                    'icon'    => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
                    'color'   => 'bg-amber-50 text-amber-600',
                    'formats' => ['PDF'],
                    'count'   => 'Avg: ' . $summary['attendanceRate'] . '%',
                ],
                [
                    'type'    => 'lecturer_workload',
                    'title'   => 'Lecturer Workload',
                    'desc'    => 'Contact hours, number of courses, and student load per lecturer across all departments.',
                    'icon'    => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
                    'color'   => 'bg-indigo-50 text-indigo-600',
                    'formats' => ['PDF', 'CSV'],
                    'count'   => number_format($summary['lecturerCount']) . ' lecturers',
                ],
                [
                    'type'    => 'course_completion',
                    'title'   => 'Course Completion',
                    'desc'    => 'Status of course content delivery and syllabus completion rate across all active courses.',
                    'icon'    => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                    'color'   => 'bg-purple-50 text-purple-600',
                    'formats' => ['PDF'],
                    'count'   => number_format($summary['courseCount']) . ' courses',
                ],
            ];
        @endphp
        @foreach($reports as $report)
        <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden hover:shadow-md transition-shadow flex flex-col">
            <div class="p-5 flex-1">
                {{-- Icon + Title --}}
                <div class="flex items-start gap-4 mb-4">
                    <div class="p-3 rounded-xl {{ $report['color'] }} shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $report['icon'] }}"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-navy font-heading leading-tight">{{ $report['title'] }}</h3>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $report['count'] }}</p>
                    </div>
                </div>
                <p class="text-xs text-gray-500 leading-relaxed">{{ $report['desc'] }}</p>
            </div>

            {{-- Footer: Format Buttons --}}
            <div class="px-5 py-4 border-t border-border bg-gray-50 flex items-center justify-between">
                <div class="flex gap-1.5 flex-wrap">
                    @foreach($report['formats'] as $fmt)
                    <span class="text-xs px-2 py-0.5 rounded-md bg-gray-100 text-gray-500 font-medium">{{ $fmt }}</span>
                    @endforeach
                </div>
                <button wire:click="downloadReport('{{ $report['type'] }}')" class="px-4 py-1.5 bg-primary text-white text-xs font-semibold rounded-md hover:bg-primary-dark transition-colors flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Generate
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>
