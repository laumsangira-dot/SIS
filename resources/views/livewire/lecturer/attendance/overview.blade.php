<div>
    <x-slot name="header">
        Attendance Overview
    </x-slot>

    <div class="mb-6">
        <select wire:model.live="course_id" class="rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 w-1/4">
            <option value="">All My Courses</option>
            @foreach($courses as $c)
                <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <x-card>
            <x-slot name="header">
                <h3 class="font-medium text-navy">Overall Attendance</h3>
            </x-slot>
            <div class="flex flex-col items-center justify-center py-8">
                <div class="text-5xl font-bold font-heading text-navy mb-2">{{ $stats['present_pct'] }}%</div>
                <p class="text-sm text-gray-500">Average Attendance Rate</p>
                <div class="mt-6 flex gap-6 text-center">
                    <div>
                        <div class="text-xl font-semibold text-green-600">{{ $stats['present'] }}</div>
                        <div class="text-xs text-gray-400 uppercase">Present Sessions</div>
                    </div>
                    <div>
                        <div class="text-xl font-semibold text-red-500">{{ $stats['absent'] }}</div>
                        <div class="text-xs text-gray-400 uppercase">Absent Sessions</div>
                    </div>
                </div>
            </div>
        </x-card>

        <x-card>
            <x-slot name="header">
                <h3 class="font-medium text-navy">Students Below Minimum (75%)</h3>
            </x-slot>
            <div class="space-y-4 p-2">
                @forelse($atRiskStudents as $record)
                <div class="flex justify-between items-center border-b border-gray-100 pb-3 last:border-0">
                    <div>
                        <span class="font-medium text-navy block">{{ $record['user']->full_name }}</span>
                        <span class="text-xs text-gray-500 font-mono">{{ $record['user']->student_id_number }}</span>
                    </div>
                    <x-badge variant="danger">{{ $record['pct'] }}%</x-badge>
                </div>
                @empty
                <div class="text-center py-6 text-gray-500 text-sm">
                    No students currently at risk.
                </div>
                @endforelse
            </div>
        </x-card>
    </div>
</div>
