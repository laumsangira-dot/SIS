<div>
    <x-slot name="header">
        Student Performance
    </x-slot>

    <div class="mb-6 flex gap-4">
        <select wire:model.live="course_id" class="rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 w-1/4">
            <option value="">Select Course</option>
            @foreach($courses as $c)
                <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
            @endforeach
        </select>
    </div>

    @if($course_id && count($students) > 0)
        @if($stats)
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white border border-border rounded-lg p-4 text-center shadow-sm">
                <p class="text-xs text-gray-500 uppercase">Average Score</p>
                <p class="text-2xl font-bold text-navy mt-1">{{ $stats['avg'] ?? '-' }}</p>
            </div>
            <div class="bg-white border border-border rounded-lg p-4 text-center shadow-sm">
                <p class="text-xs text-gray-500 uppercase">Highest Score</p>
                <p class="text-2xl font-bold text-success mt-1">{{ $stats['max'] ?? '-' }}</p>
            </div>
            <div class="bg-white border border-border rounded-lg p-4 text-center shadow-sm">
                <p class="text-xs text-gray-500 uppercase">Lowest Score</p>
                <p class="text-2xl font-bold text-danger mt-1">{{ $stats['min'] ?? '-' }}</p>
            </div>
            <div class="bg-white border border-border rounded-lg p-4 text-center shadow-sm">
                <p class="text-xs text-gray-500 uppercase">Pass Rate</p>
                <p class="text-2xl font-bold text-primary mt-1">
                    {{ $stats['total'] > 0 ? round(($stats['pass'] / $stats['total']) * 100) : 0 }}%
                </p>
            </div>
        </div>
        @else
        <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-lg text-sm text-amber-700">
            No grades have been entered for this course yet. Stats will appear once grades are recorded.
        </div>
        @endif

        <x-card>
            <div class="p-6">
                <h3 class="text-lg font-heading font-medium text-navy mb-4">Class Roster & Results</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b border-border bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-4 py-3">Student</th>
                                <th class="px-4 py-3">ID Number</th>
                                <th class="px-4 py-3 text-right">CA (40)</th>
                                <th class="px-4 py-3 text-right">Exam (60)</th>
                                <th class="px-4 py-3 text-right">Total</th>
                                <th class="px-4 py-3">Grade</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach($students as $s)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-navy">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary text-xs font-bold shrink-0">
                                            {{ substr($s['name'], 0, 2) }}
                                        </div>
                                        {{ $s['name'] }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-gray-500 font-mono">{{ $s['id_no'] }}</td>
                                <td class="px-4 py-3 text-right">{{ $s['ca'] ?? '-' }}</td>
                                <td class="px-4 py-3 text-right">{{ $s['exam'] ?? '-' }}</td>
                                <td class="px-4 py-3 text-right font-bold {{ $s['total'] >= 50 ? 'text-success' : 'text-danger' }}">{{ $s['total'] ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @if($s['grade'])
                                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-bold {{ $s['total'] >= 50 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">{{ $s['grade'] }}</span>
                                    @else
                                        <span class="text-gray-400 italic text-xs">Not graded</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </x-card>
    @elseif($course_id)
        <div class="bg-gray-50 border border-border rounded-lg p-10 text-center text-gray-500">
            No students are currently enrolled in this course.
        </div>
    @else
        <div class="bg-gray-50 border border-border rounded-lg p-10 text-center text-gray-500">
            Please select a course to view performance analytics.
        </div>
    @endif
</div>
