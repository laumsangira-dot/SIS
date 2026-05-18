<div>
    <x-slot name="header">
        My Courses
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @for($i=1; $i<=4; $i++)
        <x-card>
            <div class="mb-4">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-xs font-mono font-medium text-primary bg-primary-light px-2 py-1 rounded">CS30{{ $i }}</span>
                    <x-badge variant="success">Active</x-badge>
                </div>
                <h3 class="text-lg font-heading font-medium text-navy mt-3">Course Title {{ $i }}</h3>
                <p class="text-sm text-gray-500 mt-1">Prof. Lecturer Name</p>
            </div>
            
            <div class="space-y-3 border-t border-border pt-4 mb-4">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Credits</span>
                    <span class="font-medium text-navy">3</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Schedule</span>
                    <span class="font-medium text-navy">Mon, Wed 10:00 AM</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Room</span>
                    <span class="font-medium text-navy">Hall 4</span>
                </div>
            </div>

            <x-button variant="secondary" class="w-full justify-center">View Materials</x-button>
        </x-card>
        @endfor
    </div>
</div>
