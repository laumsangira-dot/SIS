<div>
    <x-slot name="header">
        My Attendance Record
    </x-slot>

    <div class="mb-6">
        <select wire:model.live="course_id" class="rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 w-64">
            <option value="">All Enrolled Courses</option>
            @foreach($enrolledCourses as $course)
                <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <x-card>
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full border-4 {{ $stats['pct'] >= 75 ? 'border-success' : 'border-amber-500' }} flex items-center justify-center">
                    <span class="text-xl font-heading font-bold text-navy">{{ $stats['pct'] }}%</span>
                </div>
                <div>
                    <h3 class="font-medium text-navy">Overall Attendance</h3>
                    <p class="text-sm text-gray-500">
                        {{ $stats['pct'] >= 75 ? 'You are in good standing.' : 'Warning: Below 75% minimum.' }}
                    </p>
                </div>
            </div>
        </x-card>

        <x-card>
            <div class="grid grid-cols-2 gap-4 text-center">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Present</p>
                    <p class="text-2xl font-bold text-success">{{ $stats['present'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase">Absent</p>
                    <p class="text-2xl font-bold text-danger">{{ $stats['absent'] }}</p>
                </div>
            </div>
        </x-card>
    </div>

    <x-card>
        <x-table>
            <x-slot name="header">
                <tr>
                    <th class="px-6 py-3 font-medium">Date</th>
                    <th class="px-6 py-3 font-medium">Course</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium">Remarks</th>
                </tr>
            </x-slot>
            
            @forelse($records as $r)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-navy">{{ \Carbon\Carbon::parse($r->date)->format('M d, Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="font-medium text-navy">{{ $r->course->name }}</div>
                    <div class="text-xs text-gray-500 font-mono">{{ $r->course->code }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($r->status === 'present')
                        <x-badge variant="success">Present</x-badge>
                    @elseif($r->status === 'late')
                        <x-badge variant="warning">Late</x-badge>
                    @else
                        <x-badge variant="danger">Absent</x-badge>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-500 text-sm">
                    {{ $r->remarks ?: '-' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                    No attendance records found.
                </td>
            </tr>
            @endforelse
        </x-table>
        <div class="p-4 border-t border-border">
            {{ $records->links() }}
        </div>
    </x-card>
</div>
