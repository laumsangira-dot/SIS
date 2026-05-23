<div>
    <x-slot name="header">
        Enrollment Management
    </x-slot>

    <x-card class="mb-6 border-primary-light bg-primary-light/10">
        <div class="p-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h3 class="text-lg font-heading font-semibold text-primary-dark">Course Registration</h3>
                <p class="text-sm text-gray-600 mt-1">Please select your courses for the upcoming semester.</p>
            </div>
        </div>
    </x-card>

    @if (session()->has('message'))
        <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl">
            <p class="text-sm text-green-700">{{ session('message') }}</p>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl">
            <p class="text-sm text-red-700">{{ session('error') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <x-slot name="header">
                    <div class="flex justify-between items-center">
                        <h3 class="font-medium text-navy">Available Courses</h3>
                        <x-input wire:model.live="search" placeholder="Search courses..." class="w-64 py-1.5 text-sm" />
                    </div>
                </x-slot>
                
                <div class="space-y-0 divide-y divide-border">
                    @forelse($availableCourses as $course)
                    <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div class="flex items-start gap-4">
                            <input type="checkbox" wire:click="toggleSelection({{ $course->id }})" 
                                {{ in_array($course->id, $selectedCourses) ? 'checked' : '' }}
                                class="mt-1 rounded border-gray-300 text-primary focus:ring-primary w-5 h-5">
                            <div>
                                <h4 class="font-medium text-navy">{{ $course->name }}</h4>
                                <p class="text-sm text-gray-500 font-mono mt-0.5">{{ $course->code }} • {{ $course->credits }} Credits</p>
                                <p class="text-xs text-gray-400 mt-1">Lecturer: {{ $course->lecturer?->full_name ?? 'TBA' }}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center text-gray-500 text-sm">
                        No courses available to enroll at this time.
                    </div>
                    @endforelse
                </div>
            </x-card>
        </div>
        
        <div>
            <x-card>
                <x-slot name="header">
                    <h3 class="font-medium text-navy">My Enrollments & Requests</h3>
                </x-slot>
                <div class="space-y-4 p-2">
                    @forelse($mySelection as $myCourse)
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="text-xs font-semibold uppercase {{ $myCourse->pivot->enrollment_status === 'approved' ? 'text-green-600' : ($myCourse->pivot->enrollment_status === 'rejected' ? 'text-red-600' : 'text-amber-600') }} mb-1 block">
                                    {{ $myCourse->pivot->enrollment_status }}
                                </span>
                                <h4 class="font-medium text-sm text-navy">{{ $myCourse->name }}</h4>
                            </div>
                            <span class="text-xs font-medium bg-white px-2 py-1 rounded border border-gray-200">{{ $myCourse->credits }} Cr</span>
                        </div>
                    </div>
                    @empty
                    <div class="text-sm text-gray-500 text-center py-4">You have no enrolled or pending courses yet.</div>
                    @endforelse
                    
                    @if(count($selectedCourses) > 0)
                    <div class="border-t border-border pt-4 mt-4">
                        <x-button wire:click="requestEnrollment" class="w-full justify-center">Request Selected Courses ({{ count($selectedCourses) }})</x-button>
                    </div>
                    @endif
                </div>
            </x-card>
        </div>
    </div>
</div>
