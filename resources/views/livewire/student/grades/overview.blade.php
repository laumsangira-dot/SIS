<div>
    <x-slot name="header">
        Results Overview
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-card>
            <x-slot name="header">
                <h3 class="font-medium text-navy">GPA Progression</h3>
            </x-slot>
            <div class="p-4 space-y-3">
                @forelse($progression as $period => $gpa)
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-600">{{ $period }}</span>
                    <div class="flex items-center gap-3">
                        <div class="w-32 bg-gray-100 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full bg-primary" style="width: {{ ($gpa / 4.0) * 100 }}%"></div>
                        </div>
                        <span class="text-sm font-bold text-navy w-8 text-right">{{ number_format($gpa, 2) }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center text-gray-500 py-6 text-sm">No progression data available.</div>
                @endforelse
            </div>
        </x-card>

        <x-card>
            <x-slot name="header">
                <h3 class="font-medium text-navy">Credit Accumulation</h3>
            </x-slot>
            <div class="space-y-4 p-4">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium text-navy">Completed Credits</span>
                        <span class="text-primary font-medium">{{ $creditAccumulation['completed'] }} / {{ $creditAccumulation['required'] }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-primary h-2 rounded-full" style="width: {{ $creditAccumulation['pct'] }}%"></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 mt-8">
                    <div class="p-4 border border-border rounded-lg text-center bg-gray-50">
                        <p class="text-xs text-gray-500 uppercase">Total Completed Credits</p>
                        <p class="text-3xl font-bold text-navy mt-1">{{ $creditAccumulation['completed'] }}</p>
                    </div>
                </div>
            </div>
        </x-card>
    </div>
</div>
