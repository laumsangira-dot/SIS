<div>
    <x-slot name="header">
        My Courses
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
        <x-card>
            <div class="mb-4">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-xs font-mono font-medium text-primary bg-primary-light px-2 py-1 rounded">{{ $course->code }}</span>
                    @if($course->pivot->enrollment_status === 'approved')
                        <x-badge variant="success">Approved</x-badge>
                    @elseif($course->pivot->enrollment_status === 'pending')
                        <x-badge variant="warning">Pending</x-badge>
                    @else
                        <x-badge variant="danger">Rejected</x-badge>
                    @endif
                </div>
                <h3 class="text-lg font-heading font-medium text-navy mt-3">{{ $course->name }}</h3>
                <p class="text-sm text-gray-500 mt-1">Lecturer: {{ $course->lecturer?->full_name ?? 'TBA' }}</p>
            </div>
            
            <div class="space-y-3 border-t border-border pt-4">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Credits</span>
                    <span class="font-medium text-navy">{{ $course->credits }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Semester</span>
                    <span class="font-medium text-navy">Sem {{ $course->semester }}</span>
                </div>
                @if($course->pivot->notes && $course->pivot->enrollment_status === 'rejected')
                    <div class="text-xs text-red-600 bg-red-50 p-2 rounded mt-2">
                        Reason: {{ $course->pivot->notes }}
                    </div>
                @endif
            </div>
        </x-card>
        @empty
        <div class="col-span-full py-12 text-center text-gray-500 bg-white border border-border rounded-xl">
            <h3 class="text-lg font-medium text-navy mb-2">No Courses Found</h3>
            <p>You haven't enrolled in any courses yet.</p>
            <a href="{{ route('student.enrollment.manage') }}" class="inline-block mt-4 text-primary hover:text-primary-dark font-medium">Browse Courses →</a>
        </div>
        @endforelse
    </div>
</div>
