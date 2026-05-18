<div>
    <x-slot name="header">My Courses</x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">My Courses</h2>
            <p class="text-gray-500 mt-1 text-sm">All courses assigned to you this semester.</p>
        </div>
        <div class="flex items-center gap-2">
            <select class="rounded-md border border-border px-3 py-2 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                <option>Semester 1 – 2024</option>
                <option>Semester 2 – 2023</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @php
            $courses = [
                ['code'=>'CS301','title'=>'Software Engineering','dept'=>'BSc Computer Science','year'=>'Year 3','students'=>42,'attendance'=>94,'sem'=>'Sem 1','color'=>'bg-blue-50 text-primary border-blue-100'],
                ['code'=>'CS302','title'=>'Database Systems',     'dept'=>'BSc Computer Science','year'=>'Year 3','students'=>38,'attendance'=>91,'sem'=>'Sem 1','color'=>'bg-indigo-50 text-indigo-600 border-indigo-100'],
                ['code'=>'CS201','title'=>'Data Structures',      'dept'=>'BSc Computer Science','year'=>'Year 2','students'=>55,'attendance'=>88,'sem'=>'Sem 1','color'=>'bg-emerald-50 text-emerald-600 border-emerald-100'],
                ['code'=>'IT401','title'=>'Network Administration','dept'=>'Diploma ICT',         'year'=>'Year 4','students'=>21,'attendance'=>96,'sem'=>'Sem 1','color'=>'bg-amber-50 text-amber-600 border-amber-100'],
            ];
        @endphp
        @foreach($courses as $course)
        <div class="bg-white border border-border rounded-[10px] shadow-sm hover:shadow-md transition-shadow overflow-hidden">
            {{-- Card Header --}}
            <div class="px-5 pt-5 pb-4">
                <div class="flex items-start justify-between mb-3">
                    <span class="text-xs font-mono font-semibold px-2.5 py-1 rounded-md border {{ $course['color'] }}">{{ $course['code'] }}</span>
                    <span class="text-xs text-gray-400 bg-gray-50 px-2 py-1 rounded-md">{{ $course['sem'] }}</span>
                </div>
                <h3 class="text-base font-semibold font-heading text-navy mb-1 leading-tight">{{ $course['title'] }}</h3>
                <p class="text-xs text-gray-500">{{ $course['dept'] }} · {{ $course['year'] }}</p>
            </div>

            {{-- Stats --}}
            <div class="px-5 py-3 border-t border-border grid grid-cols-2 gap-4 bg-gray-50">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Students</p>
                    <p class="text-lg font-semibold text-navy">{{ $course['students'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Avg Attendance</p>
                    <p class="text-lg font-semibold {{ $course['attendance'] >= 90 ? 'text-green-600' : 'text-amber-600' }}">{{ $course['attendance'] }}%</p>
                </div>
            </div>

            {{-- Attendance Progress --}}
            <div class="px-5 py-3 bg-gray-50">
                <div class="w-full bg-gray-200 rounded-full h-1.5">
                    <div class="h-1.5 rounded-full {{ $course['attendance'] >= 90 ? 'bg-green-500' : 'bg-amber-500' }}" style="width: {{ $course['attendance'] }}%"></div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="px-5 py-4 border-t border-border flex gap-2">
                <a href="{{ route('lecturer.grades.entry') }}"
                   class="flex-1 text-center text-xs font-semibold py-2 rounded-md bg-primary text-white hover:bg-primary-dark transition-colors">
                    Grade Entry
                </a>
                <a href="{{ route('lecturer.attendance.mark') }}"
                   class="flex-1 text-center text-xs font-semibold py-2 rounded-md border border-border text-gray-600 bg-white hover:bg-gray-50 transition-colors">
                    Attendance
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
