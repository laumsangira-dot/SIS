<div>
    <x-slot name="header">
        My Attendance Record
    </x-slot>

    <div class="mb-6">
        <select class="rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 w-64">
            <option value="">All Enrolled Courses</option>
            <option value="1">CS301 - Software Engineering</option>
            <option value="2">CS302 - Database Systems</option>
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <x-card>
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full border-4 border-success flex items-center justify-center">
                    <span class="text-xl font-heading font-bold text-navy">96%</span>
                </div>
                <div>
                    <h3 class="font-medium text-navy">Overall Attendance</h3>
                    <p class="text-sm text-gray-500">You are in good standing. Minimum required is 75%.</p>
                </div>
            </div>
        </x-card>

        <x-card>
            <div class="grid grid-cols-2 gap-4 text-center">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Present</p>
                    <p class="text-2xl font-bold text-success">42</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase">Absent</p>
                    <p class="text-2xl font-bold text-danger">2</p>
                </div>
            </div>
        </x-card>
    </div>

    <x-card>
        <x-table>
            <x-slot name="header">
                <tr>
                    <th class="px-6 py-3 font-medium">Date</th>
                    <th class="px-6 py-3 font-medium">Course</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium">Remarks</th>
                </tr>
            </x-slot>
            
            @for($i=1; $i<=5; $i++)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-navy">Oct {{ 10 + $i }}, 2023</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="font-medium text-navy">Software Engineering</div>
                    <div class="text-xs text-gray-500 font-mono">CS301</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($i == 3)
                        <x-badge variant="danger">Absent</x-badge>
                    @else
                        <x-badge variant="success">Present</x-badge>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-500 text-sm">
                    @if($i == 3)
                        Medical leave (Approved)
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endfor
        </x-table>
    </x-card>
</div>
