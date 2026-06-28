<div>
    <x-slot name="header">My Courses</x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">My Courses</h2>
            <p class="text-gray-500 mt-1 text-sm">All courses assigned to you this semester.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($courses as $course)
        <div class="bg-white border border-border rounded-[10px] shadow-sm hover:shadow-md transition-shadow overflow-hidden">
            {{-- Card Header --}}
            <div class="px-5 pt-5 pb-4">
                <div class="flex items-start justify-between mb-3">
                    <span class="text-xs font-mono font-semibold px-2.5 py-1 rounded-md border bg-blue-50 text-primary border-blue-100">{{ $course->code }}</span>
                    <span class="text-xs text-gray-400 bg-gray-50 px-2 py-1 rounded-md">Sem {{ $course->semester }}</span>
                </div>
                <h3 class="text-base font-semibold font-heading text-navy mb-1 leading-tight">{{ $course->name }}</h3>
                <p class="text-xs text-gray-500">{{ $course->department?->name ?? 'No Department' }} · Year {{ $course->year_of_study }}</p>
            </div>

            {{-- Stats --}}
            <div class="px-5 py-3 border-t border-border grid grid-cols-2 gap-4 bg-gray-50">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Students</p>
                    <p class="text-lg font-semibold text-navy">{{ $course->enrolledStudents->count() }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Avg Attendance</p>
                    <p class="text-lg font-semibold {{ $course->attendance_rate >= 75 ? 'text-green-600' : 'text-amber-600' }}">{{ $course->attendance_rate }}%</p>
                </div>
            </div>

            {{-- Attendance Progress --}}
            <div class="px-5 py-3 bg-gray-50">
                <div class="w-full bg-gray-200 rounded-full h-1.5">
                    <div class="h-1.5 rounded-full {{ $course->attendance_rate >= 75 ? 'bg-green-500' : 'bg-amber-500' }}" style="width: {{ $course->attendance_rate }}%"></div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="px-5 py-4 border-t border-border flex gap-2">
                <a href="{{ route('lecturer.grades.entry', ['course_id' => $course->id]) }}"
                   class="flex-1 text-center text-xs font-semibold py-2 rounded-md bg-primary text-white hover:bg-primary-dark transition-colors">
                    Grade Entry
                </a>
                <a href="{{ route('lecturer.attendance.mark', ['course_id' => $course->id]) }}"
                   class="flex-1 text-center text-xs font-semibold py-2 rounded-md border border-border text-gray-600 bg-white hover:bg-gray-50 transition-colors">
                    Attendance
                </a>
            </div>
        </div>
        @empty
            <div class="col-span-full py-10 text-center text-gray-500">
                You are not currently assigned to any courses.
            </div>
        @endforelse
    </div>
</div>
