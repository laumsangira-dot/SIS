<div>
    <x-slot name="header">
        Enrollment Management
    </x-slot>

    <x-card class="mb-6 border-primary-light bg-primary-light/10">
        <div class="p-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h3 class="text-lg font-heading font-semibold text-primary-dark">Semester 1 Registration is Open</h3>
                <p class="text-sm text-gray-600 mt-1">Please select your courses for the upcoming semester. Registration closes on Oct 30.</p>
            </div>
            <div class="shrink-0 text-right">
                <span class="block text-sm text-gray-500">Selected Credits</span>
                <span class="text-2xl font-bold text-navy">12 <span class="text-sm font-normal">/ 18 max</span></span>
            </div>
        </div>
    </x-card>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <x-slot name="header">
                    <div class="flex justify-between items-center">
                        <h3 class="font-medium text-navy">Available Courses</h3>
                        <x-input placeholder="Search courses..." class="w-64 py-1.5 text-sm" />
                    </div>
                </x-slot>
                
                <div class="space-y-0 divide-y divide-border">
                    @for($i=1; $i<=3; $i++)
                    <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div class="flex items-start gap-4">
                            <input type="checkbox" class="mt-1 rounded border-gray-300 text-primary focus:ring-primary w-5 h-5">
                            <div>
                                <h4 class="font-medium text-navy">Elective Course {{ $i }}</h4>
                                <p class="text-sm text-gray-500 font-mono mt-0.5">CS40{{ $i }} • 3 Credits</p>
                                <p class="text-xs text-gray-400 mt-1">Prof. Williams</p>
                            </div>
                        </div>
                        <x-button variant="secondary" class="text-xs py-1 px-3">Details</x-button>
                    </div>
                    @endfor
                </div>
            </x-card>
        </div>
        
        <div>
            <x-card>
                <x-slot name="header">
                    <h3 class="font-medium text-navy">My Selection</h3>
                </x-slot>
                <div class="space-y-4">
                    <!-- Core courses (pre-selected) -->
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="text-xs font-semibold uppercase text-primary mb-1 block">Core</span>
                                <h4 class="font-medium text-sm text-navy">Software Engineering</h4>
                            </div>
                            <span class="text-xs font-medium bg-white px-2 py-1 rounded border border-gray-200">3 Cr</span>
                        </div>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="text-xs font-semibold uppercase text-primary mb-1 block">Core</span>
                                <h4 class="font-medium text-sm text-navy">Database Systems</h4>
                            </div>
                            <span class="text-xs font-medium bg-white px-2 py-1 rounded border border-gray-200">4 Cr</span>
                        </div>
                    </div>
                    
                    <div class="border-t border-border pt-4 mt-4">
                        <x-button class="w-full justify-center">Confirm Enrollment</x-button>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</div>
