<div>
    <x-slot name="header">
        Student Profile
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            <x-card class="text-center">
                <div class="w-24 h-24 bg-gray-200 rounded-full mx-auto mb-4 flex items-center justify-center text-3xl font-heading text-gray-500">
                    JS
                </div>
                <h2 class="text-xl font-heading font-bold text-navy">Jane Smith</h2>
                <p class="text-gray-500 mb-4">ATC-2023-001</p>
                <x-badge variant="success" class="mb-4">Enrolled</x-badge>
                
                <div class="border-t border-border pt-4 mt-2 text-left space-y-3">
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Email</span>
                        <p class="text-sm text-navy">jane.smith@student.atc.edu</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Phone</span>
                        <p class="text-sm text-navy">+255 123 456 789</p>
                    </div>
                </div>
            </x-card>
        </div>
        
        <div class="md:col-span-2 space-y-6">
            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-heading font-medium text-navy">Academic Details</h3>
                </x-slot>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Program</span>
                        <p class="text-sm text-navy font-medium">BSc Computer Science</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Admission Year</span>
                        <p class="text-sm text-navy font-medium">2023</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Current Year</span>
                        <p class="text-sm text-navy font-medium">Year 2</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">GPA</span>
                        <p class="text-sm text-navy font-medium">3.8 / 5.0</p>
                    </div>
                </div>
            </x-card>

            <x-card>
                <x-slot name="header">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-heading font-medium text-navy">Enrolled Courses</h3>
                        <x-button variant="ghost" class="text-sm py-1">View All</x-button>
                    </div>
                </x-slot>
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-3 border-b border-gray-100 last:border-0 last:pb-0">
                        <div>
                            <p class="font-medium text-navy">Software Engineering</p>
                            <p class="text-xs text-gray-500 font-mono">CS301</p>
                        </div>
                        <x-badge variant="primary">3 Credits</x-badge>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-gray-100 last:border-0 last:pb-0">
                        <div>
                            <p class="font-medium text-navy">Database Systems</p>
                            <p class="text-xs text-gray-500 font-mono">CS302</p>
                        </div>
                        <x-badge variant="primary">4 Credits</x-badge>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</div>
