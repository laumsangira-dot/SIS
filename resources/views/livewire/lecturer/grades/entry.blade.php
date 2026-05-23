<div>
    <x-slot name="header">Grade Entry</x-slot>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">Grade Entry</h2>
            <p class="text-gray-500 mt-1 text-sm">Enter and publish student assessment scores.</p>
        </div>
        @if (session()->has('message'))
            <div class="px-4 py-2 bg-green-50 text-green-700 rounded-md text-sm border border-green-100">
                {{ session('message') }}
            </div>
        @endif
    </div>

    {{-- ── Filter Bar ── --}}
    <div class="bg-white border border-border rounded-[10px] shadow-sm p-5 mb-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Course</label>
                <select wire:model.live="course_id"
                    class="w-full rounded-md border border-border px-3 py-2.5 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                    <option value="">— Select Course —</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->code }} – {{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Academic Year</label>
                <input type="text" wire:model="academic_year" readonly
                    class="w-full rounded-md border border-border px-3 py-2.5 text-sm text-navy bg-gray-50 focus:outline-none">
            </div>
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Semester</label>
                <select wire:model="semester"
                    class="w-full rounded-md border border-border px-3 py-2.5 text-sm text-navy bg-white focus:outline-none">
                    <option value="1">Semester 1</option>
                    <option value="2">Semester 2</option>
                </select>
            </div>
        </div>
    </div>

    {{-- ── Grade Table ── --}}
    @if($course_id)
    <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
        {{-- Table Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-border bg-gray-50">
            <div>
                @php $selectedCourse = $courses->firstWhere('id', $course_id); @endphp
                <h3 class="font-semibold text-navy font-heading text-sm">{{ $selectedCourse->code }} – {{ $selectedCourse->name }}</h3>
                <p class="text-xs text-gray-500 mt-0.5">Final Results Entry · {{ count($students) }} students</p>
            </div>
            <div class="flex gap-2">
                <button class="px-3 py-1.5 text-xs font-medium rounded-md border border-border bg-white text-gray-600 hover:bg-gray-50 transition-colors">
                    Import CSV
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border text-gray-500">
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Student Info</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider w-32">CA (40)</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider w-32">Exam (60)</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider w-24">Total</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider w-24">Grade</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($students as $student)
                    @php 
                        $ca = (float) ($scores[$student->id]['ca'] ?? 0);
                        $exam = (float) ($scores[$student->id]['exam'] ?? 0);
                        $total = $ca + $exam;
                        $grade = \App\Models\Assessment::calculateGrade($total);
                        $gradeColor = match($grade) {
                            'A' => 'bg-green-50 text-green-700 border-green-100',
                            'B' => 'bg-blue-50 text-blue-700 border-blue-100',
                            'C' => 'bg-amber-50 text-amber-700 border-amber-100',
                            'D' => 'bg-orange-50 text-orange-700 border-orange-100',
                            'F' => 'bg-red-50 text-red-700 border-red-100',
                            default => 'bg-gray-50 text-gray-700 border-gray-100',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                    <span class="text-primary text-xs font-semibold">{{ strtoupper(substr($student->name, 0, 2)) }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-navy leading-tight">{{ $student->name }}</p>
                                    <p class="text-xs text-gray-400 font-mono leading-tight">{{ $student->student_id_number }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <input type="number" step="0.1" min="0" max="40" wire:model.live="scores.{{ $student->id }}.ca"
                                class="w-20 rounded-md border border-border px-2 py-1.5 text-sm text-navy text-center focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <input type="number" step="0.1" min="0" max="60" wire:model.live="scores.{{ $student->id }}.exam"
                                class="w-20 rounded-md border border-border px-2 py-1.5 text-sm text-navy text-center focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center font-bold text-navy">
                            {{ number_format($total, 1) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $gradeColor }}">{{ $grade }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div class="px-6 py-4 border-t border-border bg-gray-50 flex items-center justify-between">
            <div class="flex items-center gap-2 text-xs text-amber-700 bg-amber-50 border border-amber-100 px-3 py-2 rounded-md">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                Ensure scores are valid: CA (max 40) and Exam (max 60).
            </div>
            <button wire:click="saveGrades" class="px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-md hover:bg-primary-dark transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Publish Grades
            </button>
        </div>
    </div>
    @else
    <div class="flex flex-col items-center justify-center py-20 bg-white border border-dashed border-border rounded-[10px]">
        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>
        <h3 class="text-navy font-semibold">No Course Selected</h3>
        <p class="text-gray-500 text-sm mt-1">Please select a course from the dropdown to start entering grades.</p>
    </div>
    @endif
</div>
