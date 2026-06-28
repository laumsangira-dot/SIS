<div>
    <x-slot name="header">
        Student Profile
    </x-slot>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">Student Profile</h2>
            <p class="text-gray-500 mt-1 text-sm">Detailed academic and personal profile for {{ $student->full_name }}.</p>
        </div>
        <a href="{{ route('admin.students.index') }}" class="px-4 py-2 border border-border rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 bg-white flex items-center justify-center">Back to List</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            <x-card class="text-center">
                <div class="w-24 h-24 bg-primary/10 rounded-full mx-auto mb-4 flex items-center justify-center text-3xl font-heading text-primary font-bold">
                    {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
                </div>
                <h2 class="text-xl font-heading font-bold text-navy">{{ $student->full_name }}</h2>
                <p class="text-gray-500 mb-4">{{ $student->student_id_number ?? 'N/A' }}</p>
                
                @php
                    $statusMap = [
                        'active' => 'success',
                        'enrolled' => 'success',
                        'suspended' => 'danger',
                        'graduated' => 'primary',
                        'withdrawn' => 'neutral',
                    ];
                @endphp
                <x-badge variant="{{ $statusMap[$student->status] ?? 'neutral' }}" class="mb-4 capitalize">{{ $student->status }}</x-badge>
                
                <div class="border-t border-border pt-4 mt-2 text-left space-y-3">
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Email Address</span>
                        <p class="text-sm text-navy truncate font-medium">{{ $student->email }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Phone Number</span>
                        <p class="text-sm text-navy font-medium">{{ $student->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Date of Birth</span>
                        <p class="text-sm text-navy font-medium">{{ $student->dob ? \Carbon\Carbon::parse($student->dob)->format('M d, Y') : 'N/A' }}</p>
                    </div>
                </div>
            </x-card>
        </div>
        
        <div class="md:col-span-2 space-y-6">
            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-heading font-medium text-navy">Academic Details</h3>
                </x-slot>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Program</span>
                        <p class="text-sm text-navy font-medium">{{ $student->program?->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Department</span>
                        <p class="text-sm text-navy font-medium">{{ $student->department?->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Admission Year</span>
                        <p class="text-sm text-navy font-medium">{{ $student->admission_year ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Academic Level</span>
                        <p class="text-sm text-navy font-medium">Year {{ $student->current_year ?? 1 }}, Semester {{ $student->current_semester ?? 1 }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Cumulative GPA</span>
                        <p class="text-sm text-navy font-bold text-lg {{ $gpa >= 3.5 ? 'text-green-600' : ($gpa >= 2.0 ? 'text-amber-600' : 'text-red-500') }}">
                            {{ $gpa > 0 ? number_format($gpa, 2) . ' / 4.00' : '—' }}
                        </p>
                    </div>
                </div>
            </x-card>

            <x-card>
                <x-slot name="header">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-heading font-medium text-navy">Enrolled Courses</h3>
                        <x-badge variant="neutral">{{ $enrolledCourses->count() }} Active</x-badge>
                    </div>
                </x-slot>
                <div class="space-y-4">
                    @forelse ($enrolledCourses as $course)
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100 last:border-0 last:pb-0">
                            <div>
                                <p class="font-medium text-navy">{{ $course->name }}</p>
                                <p class="text-xs text-gray-500 font-mono">{{ $course->code }}</p>
                            </div>
                            <x-badge variant="primary">{{ $course->credits }} Credits</x-badge>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-4">This student is not enrolled in any courses for the current semester.</p>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
</div>
