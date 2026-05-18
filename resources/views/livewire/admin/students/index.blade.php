<div>
    <x-slot name="header">Student Directory</x-slot>

    {{-- Page Title + Subtitle --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">Student Directory</h2>
        <p class="text-gray-500 mt-1 text-sm">Manage and view enrolled students across all programs.</p>
    </div>

    {{-- ── Filters + Actions Bar ── --}}
    <div class="mb-5 flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
        {{-- Left: Filters --}}
        <div class="flex flex-col sm:flex-row gap-2 flex-1 w-full sm:w-auto">
            {{-- Search --}}
            <div class="relative flex-1 min-w-0 sm:max-w-xs">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    wire:model.live="search"
                    type="search"
                    placeholder="Search by name, ID or email…"
                    class="w-full pl-9 pr-4 py-2 rounded-md border border-border text-sm text-navy placeholder-gray-400 bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
                >
            </div>

            {{-- Department Filter --}}
            <select wire:model="department_id"
                class="rounded-md border border-border px-3 py-2 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                <option value="">All Departments</option>
                <option value="1">Computer Science</option>
                <option value="2">Mechanical Engineering</option>
                <option value="3">Electrical Engineering</option>
                <option value="4">Civil Engineering</option>
                <option value="5">Information Technology</option>
            </select>

            {{-- Status Filter --}}
            <select wire:model="status"
                class="rounded-md border border-border px-3 py-2 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                <option value="">All Statuses</option>
                <option value="enrolled">Enrolled</option>
                <option value="suspended">Suspended</option>
                <option value="graduated">Graduated</option>
                <option value="withdrawn">Withdrawn</option>
            </select>
        </div>

        {{-- Right: Actions --}}
        <div class="flex gap-2 shrink-0">
            {{-- Export CSV --}}
            <button class="flex items-center gap-1.5 px-3 py-2 rounded-md border border-border bg-white text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-navy transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export CSV
            </button>

            {{-- Register Student --}}
            <a href="{{ route('admin.students.index') }}"
               class="flex items-center gap-1.5 px-4 py-2 rounded-md bg-primary text-white text-sm font-semibold hover:bg-primary-dark transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Register Student
            </a>
        </div>
    </div>

    {{-- ── Student Table ── --}}
    <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-border">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Student Info</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Year</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">GPA</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @php
                        $students = [
                            ['name'=>'Amina Salehe',   'id'=>'ATC-2024-001','dept'=>'BSc Computer Science',    'year'=>'Year 1','gpa'=>'3.8','status'=>'enrolled'],
                            ['name'=>'John Mwangi',    'id'=>'ATC-2023-042','dept'=>'BEng Mechanical',         'year'=>'Year 2','gpa'=>'3.5','status'=>'enrolled'],
                            ['name'=>'Grace Kimaro',   'id'=>'ATC-2023-019','dept'=>'BSc Electrical Eng.',     'year'=>'Year 2','gpa'=>'3.9','status'=>'enrolled'],
                            ['name'=>'David Oloo',     'id'=>'ATC-2022-088','dept'=>'Diploma ICT',             'year'=>'Year 3','gpa'=>'2.9','status'=>'suspended'],
                            ['name'=>'Fatuma Hassan',  'id'=>'ATC-2022-055','dept'=>'BSc Civil Eng.',          'year'=>'Year 3','gpa'=>'3.7','status'=>'enrolled'],
                            ['name'=>'Ali Mdoe',       'id'=>'ATC-2024-013','dept'=>'BSc Computer Science',   'year'=>'Year 1','gpa'=>'—','status'=>'enrolled'],
                        ];
                        $statusMap = [
                            'enrolled'  => 'bg-green-50 text-green-700',
                            'suspended' => 'bg-red-50 text-red-700',
                            'graduated' => 'bg-blue-50 text-primary',
                            'withdrawn' => 'bg-gray-100 text-gray-500',
                        ];
                    @endphp
                    @foreach($students as $s)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                    <span class="text-primary text-xs font-semibold">{{ strtoupper(substr($s['name'], 0, 2)) }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-navy leading-tight">{{ $s['name'] }}</p>
                                    <p class="text-xs text-gray-400 font-mono leading-tight">{{ $s['id'] }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-600 text-sm">{{ $s['dept'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-navy text-sm font-medium">{{ $s['year'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-semibold {{ $s['gpa'] !== '—' && (float)$s['gpa'] >= 3.5 ? 'text-green-600' : ($s['gpa'] !== '—' ? 'text-amber-600' : 'text-gray-400') }}">
                                {{ $s['gpa'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusMap[$s['status']] ?? 'bg-gray-100 text-gray-500' }} capitalize">
                                {{ ucfirst($s['status']) }}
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

        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-border flex items-center justify-between bg-gray-50">
            <p class="text-xs text-gray-500">Showing <span class="font-medium text-navy">1–6</span> of <span class="font-medium text-navy">4,821</span> students</p>
            <div class="flex items-center gap-1">
                <button class="px-3 py-1.5 rounded-md border border-border text-xs text-gray-500 bg-white hover:bg-gray-100 disabled:opacity-40 transition-colors" disabled>← Prev</button>
                <button class="px-3 py-1.5 rounded-md bg-primary text-white text-xs font-medium">1</button>
                <button class="px-3 py-1.5 rounded-md border border-border text-xs text-gray-500 bg-white hover:bg-gray-100 transition-colors">2</button>
                <button class="px-3 py-1.5 rounded-md border border-border text-xs text-gray-500 bg-white hover:bg-gray-100 transition-colors">3</button>
                <span class="px-1 text-gray-400 text-xs">…</span>
                <button class="px-3 py-1.5 rounded-md border border-border text-xs text-gray-500 bg-white hover:bg-gray-100 transition-colors">Next →</button>
            </div>
        </div>
    </div>
</div>
