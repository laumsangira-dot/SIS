<div>
    <x-slot name="header">
        Course List
    </x-slot>

    <div class="mb-6 flex justify-between items-center">
        <div class="w-1/3">
            <x-input wire:model.live="search" placeholder="Search courses by code or name..." />
        </div>
        <a href="{{ route('admin.courses.create') }}" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-md text-sm font-semibold flex items-center justify-center">Add Course</a>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl">
            <p class="text-sm text-green-700">{{ session('message') }}</p>
        </div>
    @endif

    <x-card>
        <x-table>
            <x-slot name="header">
                <tr>
                    <th class="px-6 py-3 font-medium text-left">Course Code</th>
                    <th class="px-6 py-3 font-medium text-left">Course Name</th>
                    <th class="px-6 py-3 font-medium text-left">Credits</th>
                    <th class="px-6 py-3 font-medium text-left">Department</th>
                    <th class="px-6 py-3 font-medium text-left">Lecturer</th>
                    <th class="px-6 py-3 font-medium text-right">Actions</th>
                </tr>
            </x-slot>
            
            @forelse ($courses as $course)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="font-mono text-primary font-medium">{{ $course->code }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-navy">{{ $course->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $course->credits }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $course->department?->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $course->lecturer?->full_name ?? $course->lecturer?->name ?? 'Unassigned' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium font-sans">
                        <a href="{{ route('admin.courses.edit', $course->id) }}" class="text-primary hover:text-primary-dark mr-3">Edit</a>
                        <button wire:click="deleteCourse({{ $course->id }})" wire:confirm="Are you sure you want to delete this course?" class="text-red-600 hover:text-red-900">Delete</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-500 text-sm">
                        No courses found.
                    </td>
                </tr>
            @endforelse
        </x-table>
        
        <div class="mt-4">
            {{ $courses->links() }}
        </div>
    </x-card>
</div>
