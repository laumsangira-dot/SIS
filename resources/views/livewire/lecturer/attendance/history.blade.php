<div>
    <x-slot name="header">
        Attendance History
    </x-slot>

    <div class="mb-6 flex gap-4">
        <select wire:model.live="course_id" class="rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 w-1/4">
            <option value="">Select Course</option>
            @foreach($courses as $c)
                <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
            @endforeach
        </select>
    </div>

    @if($course_id)
        <x-card>
            <x-table>
                <x-slot name="header">
                    <tr>
                        <th class="px-6 py-3 font-medium">Date</th>
                        <th class="px-6 py-3 font-medium">Total Enrolled</th>
                        <th class="px-6 py-3 font-medium">Present</th>
                        <th class="px-6 py-3 font-medium">Absent</th>
                        <th class="px-6 py-3 font-medium text-right">Actions</th>
                    </tr>
                </x-slot>
                
                @forelse($sessions as $session)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-navy">{{ \Carbon\Carbon::parse($session->date)->format('M d, Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $session->total }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-success font-medium">{{ $session->present }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-danger font-medium">{{ $session->absent }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('lecturer.attendance.mark', ['course_id' => $course_id, 'date' => $session->date]) }}" class="text-primary hover:text-primary-dark">Edit Record</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                        No attendance history found for this course.
                    </td>
                </tr>
                @endforelse
            </x-table>
            <div class="p-4 border-t border-border">
                {{ $sessions->links() }}
            </div>
        </x-card>
    @else
        <div class="bg-gray-50 border border-border rounded-lg p-10 text-center text-gray-500">
            Please select a course to view its attendance history.
        </div>
    @endif
</div>
