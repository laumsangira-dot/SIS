<div>
    <x-slot name="header">
        Student Performance
    </x-slot>

    <div class="mb-6 flex gap-4">
        <select wire:model="course_id" class="rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 w-1/4">
            <option value="">Select Course</option>
            <option value="1">CS301 - Software Engineering</option>
        </select>
    </div>

    <x-card>
        <div class="h-80 flex items-center justify-center bg-gray-50 border-b border-border">
            <p class="text-gray-500">[Chart: Performance Distribution Curve]</p>
        </div>
        <div class="p-6">
            <h3 class="text-lg font-heading font-medium text-navy mb-4">Top Performers</h3>
            <div class="space-y-3">
                @for($i=1; $i<=3; $i++)
                <div class="flex justify-between items-center border-b border-gray-100 pb-3 last:border-0">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary-light flex items-center justify-center text-primary-dark font-medium text-sm">S{{ $i }}</div>
                        <span class="font-medium text-navy">Student {{ $i }}</span>
                    </div>
                    <div class="font-medium text-success">{{ 95 - $i }}%</div>
                </div>
                @endfor
            </div>
        </div>
    </x-card>
</div>
