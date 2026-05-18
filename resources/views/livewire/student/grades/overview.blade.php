<div>
    <x-slot name="header">
        Results Overview
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-card>
            <x-slot name="header">
                <h3 class="font-medium text-navy">GPA Progression</h3>
            </x-slot>
            <div class="h-64 flex items-center justify-center bg-gray-50">
                <p class="text-gray-500">[Chart: Line Chart of GPA over Semesters]</p>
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
                        <span class="text-primary font-medium">48 / 120</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-primary h-2 rounded-full" style="width: 40%"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-8">
                    <div class="p-4 border border-border rounded-lg text-center bg-gray-50">
                        <p class="text-xs text-gray-500 uppercase">Core Credits</p>
                        <p class="text-xl font-bold text-navy mt-1">36</p>
                    </div>
                    <div class="p-4 border border-border rounded-lg text-center bg-gray-50">
                        <p class="text-xs text-gray-500 uppercase">Elective Credits</p>
                        <p class="text-xl font-bold text-navy mt-1">12</p>
                    </div>
                </div>
            </div>
        </x-card>
    </div>
</div>
