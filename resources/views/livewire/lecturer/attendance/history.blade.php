<div>
    <x-slot name="header">
        Attendance History
    </x-slot>

    <div class="mb-6 flex gap-4">
        <select wire:model="course_id" class="rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 w-1/4">
            <option value="">Select Course</option>
            <option value="1">CS301 - Software Engineering</option>
        </select>
    </div>

    <x-card>
        <x-table>
            <x-slot name="header">
                <tr>
                    <th class="px-6 py-3 font-medium">Date</th>
                    <th class="px-6 py-3 font-medium">Topic/Session</th>
                    <th class="px-6 py-3 font-medium">Present</th>
                    <th class="px-6 py-3 font-medium">Absent</th>
                    <th class="px-6 py-3 font-medium text-right">Actions</th>
                </tr>
            </x-slot>
            
            @for($i=1; $i<=5; $i++)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-navy">Oct {{ 10 + $i }}, 2023</td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-500">Lecture {{ $i }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-success font-medium">38</td>
                <td class="px-6 py-4 whitespace-nowrap text-danger font-medium">4</td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <button class="text-primary hover:text-primary-dark">Edit Record</button>
                </td>
            </tr>
            @endfor
        </x-table>
    </x-card>
</div>
