<div>
    <x-slot name="header">Lecturer Management</x-slot>

    <div class="mb-6">
        <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">Lecturer Directory</h2>
        <p class="text-gray-500 mt-1 text-sm">Manage lecturers, their departments, and course assignments.</p>
    </div>

    {{-- Filters + Actions --}}
    <div class="mb-5 flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
        <div class="flex gap-2 flex-1">
            <div class="relative flex-1 sm:max-w-xs">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input wire:model.live="search" type="search" placeholder="Search by name or email…"
                    class="w-full pl-9 pr-4 py-2 rounded-md border border-border text-sm text-navy placeholder-gray-400 bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
            </div>
            <select class="rounded-md border border-border px-3 py-2 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                <option value="">All Departments</option>
                <option>Computer Science</option>
                <option>Mechanical Engineering</option>
                <option>Electrical Engineering</option>
            </select>
        </div>
        <button class="flex items-center gap-1.5 px-4 py-2 rounded-md bg-primary text-white text-sm font-semibold hover:bg-primary-dark transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Lecturer
        </button>
    </div>

    <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-border">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Lecturer Info</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Courses</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @php
                        $lecturers = [
                            ['name'=>'Dr. John Doe',    'email'=>'john.doe@atc.edu',    'dept'=>'Computer Science',    'courses'=>3,'status'=>'active'],
                            ['name'=>'Prof. Mary Kimani','email'=>'mary.kimani@atc.edu', 'dept'=>'Electrical Eng.',     'courses'=>4,'status'=>'active'],
                            ['name'=>'Dr. Ali Hassan',  'email'=>'ali.hassan@atc.edu',  'dept'=>'Mechanical Eng.',     'courses'=>2,'status'=>'active'],
                            ['name'=>'Ms. Ruth Nyamwi', 'email'=>'ruth.nyamwi@atc.edu', 'dept'=>'Information Tech.',   'courses'=>3,'status'=>'inactive'],
                        ];
                    @endphp
                    @foreach($lecturers as $l)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center shrink-0">
                                    <span class="text-indigo-600 text-sm font-semibold">{{ strtoupper(substr($l['name'], 0, 2)) }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-navy leading-tight">{{ $l['name'] }}</p>
                                    <p class="text-xs text-gray-400 leading-tight">{{ $l['email'] }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-600 text-sm">{{ $l['dept'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-navy font-semibold">{{ $l['courses'] }}</span>
                            <span class="text-gray-400 text-xs ml-1">courses</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $l['status'] === 'active' ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }} capitalize">
                                {{ ucfirst($l['status']) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <a href="#" class="text-primary hover:text-primary-dark text-sm font-medium mr-3">View</a>
                            <a href="#" class="text-gray-500 hover:text-navy text-sm font-medium">Edit</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-border flex items-center justify-between bg-gray-50">
            <p class="text-xs text-gray-500">Showing <span class="font-medium text-navy">1–4</span> of <span class="font-medium text-navy">318</span> lecturers</p>
            <div class="flex items-center gap-1">
                <button class="px-3 py-1.5 rounded-md border border-border text-xs text-gray-500 bg-white hover:bg-gray-100 disabled:opacity-40" disabled>← Prev</button>
                <button class="px-3 py-1.5 rounded-md bg-primary text-white text-xs font-medium">1</button>
                <button class="px-3 py-1.5 rounded-md border border-border text-xs text-gray-500 bg-white hover:bg-gray-100">2</button>
                <button class="px-3 py-1.5 rounded-md border border-border text-xs text-gray-500 bg-white hover:bg-gray-100">Next →</button>
            </div>
        </div>
    </div>
</div>
