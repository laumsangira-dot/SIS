<div>
    <x-slot name="header">Mark Attendance</x-slot>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">Mark Attendance</h2>
            <p class="text-gray-500 mt-1 text-sm">Record student attendance for today's class sessions.</p>
        </div>
        @if (session()->has('message'))
            <div class="px-4 py-2 bg-green-50 text-green-700 rounded-md text-sm border border-green-100">
                {{ session('message') }}
            </div>
        @endif
    </div>

    {{-- Filter Panel --}}
    <div class="bg-white border border-border rounded-[10px] shadow-sm p-5 mb-5">
        <div class="flex flex-col sm:flex-row gap-4 items-end">
            <div class="flex-1 space-y-1.5">
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Course</label>
                <select wire:model.live="course_id"
                    class="w-full rounded-md border border-border px-3 py-2.5 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                    <option value="">— Select Course —</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->code }} – {{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5 w-48">
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</label>
                <input wire:model.live="date" type="date"
                    class="w-full rounded-md border border-border px-3 py-2.5 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
            </div>
        </div>
    </div>

    {{-- Attendance Table --}}
    @if($course_id)
    <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
        {{-- Table Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-border bg-gray-50">
            <div>
                @php $selectedCourse = $courses->firstWhere('id', $course_id); @endphp
                <h3 class="font-semibold text-navy font-heading text-sm">{{ $selectedCourse->code }} – {{ $selectedCourse->name }}</h3>
                <p class="text-xs text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($date)->format('l, d M Y') }} · {{ count($students) }} students</p>
            </div>
            <div class="flex gap-2">
                <button wire:click="$set('attendance', {{ json_encode(array_fill_keys($students->pluck('id')->toArray(), 'present')) }})" 
                    class="px-3 py-1.5 text-xs font-semibold rounded-md border border-green-200 bg-green-50 text-green-700 hover:bg-green-100 transition-colors">
                    ✓ All Present
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border text-gray-500">
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Student Info</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($students as $student)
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
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" wire:model="attendance.{{ $student->id }}" value="present" 
                                        class="text-green-600 focus:ring-green-500 w-4 h-4 cursor-pointer">
                                    <span class="text-sm font-medium text-gray-600 group-hover:text-green-700 transition-colors">Present</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" wire:model="attendance.{{ $student->id }}" value="absent" 
                                        class="text-red-500 focus:ring-red-400 w-4 h-4 cursor-pointer">
                                    <span class="text-sm font-medium text-gray-600 group-hover:text-red-600 transition-colors">Absent</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" wire:model="attendance.{{ $student->id }}" value="late" 
                                        class="text-amber-500 focus:ring-amber-400 w-4 h-4 cursor-pointer">
                                    <span class="text-sm font-medium text-gray-600 group-hover:text-amber-600 transition-colors">Late</span>
                                </label>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div class="px-6 py-4 border-t border-border bg-gray-50 flex justify-end">
            <button wire:click="saveAttendance" class="px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-md hover:bg-primary-dark transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Save Attendance
            </button>
        </div>
    </div>
    @else
    <div class="flex flex-col items-center justify-center py-20 bg-white border border-dashed border-border rounded-[10px]">
        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <h3 class="text-navy font-semibold">No Course Selected</h3>
        <p class="text-gray-500 text-sm mt-1">Please select a course to start marking attendance.</p>
    </div>
    @endif
</div>
