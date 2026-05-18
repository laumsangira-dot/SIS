<div>
    <x-slot name="header">
        My Profile
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <x-card class="text-center">
                <div class="w-32 h-32 bg-gray-200 rounded-full mx-auto mb-4 flex items-center justify-center text-4xl font-heading text-gray-500">
                    JS
                </div>
                <h2 class="text-xl font-heading font-bold text-navy">Jane Smith</h2>
                <p class="text-gray-500 mb-2 font-mono">ATC-2023-001</p>
                <x-badge variant="primary" class="mb-6">BSc Computer Science</x-badge>
                
                <div class="border-t border-border pt-6 text-left space-y-4">
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider block mb-1">Email Address</span>
                        <p class="text-sm font-medium text-navy">jane.smith@student.atc.edu</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider block mb-1">Phone Number</span>
                        <p class="text-sm font-medium text-navy">+255 123 456 789</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wider block mb-1">Date of Birth</span>
                        <p class="text-sm font-medium text-navy">15 May 2003</p>
                    </div>
                </div>
                
                <div class="mt-6 pt-6 border-t border-border">
                    <x-button variant="secondary" class="w-full">Edit Profile</x-button>
                </div>
            </x-card>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-heading font-medium text-navy">Academic Progress</h3>
                </x-slot>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div class="p-4 bg-gray-50 rounded-lg text-center">
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Admission Year</span>
                        <span class="text-lg font-medium text-navy mt-1 block">2023</span>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg text-center">
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Current Year</span>
                        <span class="text-lg font-medium text-navy mt-1 block">Year 2</span>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg text-center">
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Semester</span>
                        <span class="text-lg font-medium text-navy mt-1 block">Sem 1</span>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg text-center">
                        <span class="text-xs text-gray-500 uppercase tracking-wider block">Total Credits</span>
                        <span class="text-lg font-medium text-navy mt-1 block">48</span>
                    </div>
                </div>
            </x-card>

            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-heading font-medium text-navy">Security Settings</h3>
                </x-slot>
                <form class="space-y-4">
                    <x-input type="password" label="Current Password" />
                    <x-input type="password" label="New Password" />
                    <x-input type="password" label="Confirm New Password" />
                    <div class="flex justify-end pt-2">
                        <x-button>Update Password</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</div>
