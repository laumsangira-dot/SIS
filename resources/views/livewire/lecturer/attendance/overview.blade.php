<div>
    <x-slot name="header">
        Attendance Overview
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <x-card>
            <x-slot name="header">
                <h3 class="font-medium text-navy">Overall Attendance Trend</h3>
            </x-slot>
            <div class="h-64 flex items-center justify-center bg-gray-50">
                <p class="text-gray-500">[Chart: Weekly Attendance %]</p>
            </div>
        </x-card>

        <x-card>
            <x-slot name="header">
                <h3 class="font-medium text-navy">Students Below Minimum (75%)</h3>
            </x-slot>
            <div class="space-y-4 p-2">
                @for($i=1; $i<=2; $i++)
                <div class="flex justify-between items-center border-b border-gray-100 pb-3 last:border-0">
                    <div>
                        <span class="font-medium text-navy block">Student At-Risk {{ $i }}</span>
                        <span class="text-xs text-gray-500 font-mono">ATC-2023-1{{ $i }}</span>
                    </div>
                    <x-badge variant="danger">{{ 68 + $i }}%</x-badge>
                </div>
                @endfor
            </div>
        </x-card>
    </div>
</div>
