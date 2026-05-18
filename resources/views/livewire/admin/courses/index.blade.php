<div>
    <x-slot name="header">
        Course List
    </x-slot>

    <div class="mb-6 flex justify-between items-center">
        <div class="w-1/3">
            <x-input wire:model.live="search" placeholder="Search courses by code or name..." />
        </div>
        <x-button>Add Course</x-button>
    </div>

    <x-card>
        <x-table>
            <x-slot name="header">
                <tr>
                    <th class="px-6 py-3 font-medium">Course Code</th>
                    <th class="px-6 py-3 font-medium">Course Name</th>
                    <th class="px-6 py-3 font-medium">Credits</th>
                    <th class="px-6 py-3 font-medium">Department</th>
                    <th class="px-6 py-3 font-medium text-right">Actions</th>
                </tr>
            </x-slot>
            
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-mono text-primary font-medium">CS301</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="font-medium text-navy">Software Engineering</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-500">3</td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-500">Computer Science</td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <button class="text-primary hover:text-primary-dark">Edit</button>
                </td>
            </tr>
        </x-table>
    </x-card>
</div>
