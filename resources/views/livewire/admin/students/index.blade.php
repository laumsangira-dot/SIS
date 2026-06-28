<div>
    <x-slot name="header">Student Directory</x-slot>

    {{-- Page Title + Subtitle --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">Student Directory</h2>
        <p class="text-gray-500 mt-1 text-sm">Manage and view enrolled students across all programs.</p>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl">
            <p class="text-sm text-green-700">{{ session('message') }}</p>
        </div>
    @endif

    {{-- ── Filters + Actions Bar ── --}}
    <div class="mb-5 flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
        {{-- Left: Filters --}}
        <div class="flex flex-col sm:flex-row gap-2 flex-1 w-full sm:w-auto">
            {{-- Search --}}
            <div class="relative flex-1 min-w-0 sm:max-w-xs">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input wire:model.live="search" type="search" placeholder="Search by name, ID or email…"
                    class="w-full pl-9 pr-4 py-2 rounded-md border border-border text-sm text-navy placeholder-gray-400 bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
            </div>

            {{-- Department Filter --}}
            <select wire:model.live="department_id"
                class="rounded-md border border-border px-3 py-2 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                <option value="">All Departments</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
            </select>

            {{-- Status Filter --}}
            <select wire:model.live="status"
                class="rounded-md border border-border px-3 py-2 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                <option value="">All Statuses</option>
                <option value="active">Active</option>
                <option value="enrolled">Enrolled</option>
                <option value="suspended">Suspended</option>
                <option value="graduated">Graduated</option>
                <option value="withdrawn">Withdrawn</option>
            </select>
        </div>

        {{-- Right: Actions --}}
        <div class="flex gap-2 shrink-0">
            {{-- Export CSV --}}
            <button wire:click="exportCsv"
                class="flex items-center gap-1.5 px-3 py-2 rounded-md border border-border bg-white text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-navy transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Export CSV
            </button>

            {{-- Register Student --}}
            <a href="{{ route('admin.students.create') }}"
                class="flex items-center gap-1.5 px-4 py-2 rounded-md bg-primary text-white text-sm font-semibold hover:bg-primary-dark transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Student Info</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Department / Program</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Year</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">GPA
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @php
                        $statusMap = [
                            'enrolled' => 'bg-green-50 text-green-700',
                            'active' => 'bg-green-50 text-green-700',
                            'suspended' => 'bg-red-50 text-red-700',
                            'graduated' => 'bg-blue-50 text-primary',
                            'withdrawn' => 'bg-gray-100 text-gray-500',
                        ];
                    @endphp
                    @forelse ($students as $s)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                        <span
                                            class="text-primary text-xs font-semibold">{{ strtoupper(substr($s->first_name, 0, 2)) }}</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-navy leading-tight">{{ $s->full_name }}</p>
                                        <p class="text-xs text-gray-400 font-mono leading-tight">
                                            {{ $s->student_id_number ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600 text-sm">
                                {{ $s->program?->name ?? ($s->department?->name ?? 'N/A') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-navy text-sm font-medium">
                                Year {{ $s->current_year ?? 1 }}, Sem {{ $s->current_semester ?? 1 }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="text-sm font-semibold {{ $s->gpa >= 3.5 ? 'text-green-600' : ($s->gpa >= 2.0 ? 'text-amber-600' : 'text-red-500') }}">
                                    {{ $s->gpa > 0 ? number_format($s->gpa, 2) : '—' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusMap[$s->status] ?? 'bg-gray-100 text-gray-500' }} capitalize">
                                    {{ $s->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('admin.students.show', $s->id) }}"
                                    class="text-primary hover:text-primary-dark mr-3">View</a>
                                <a href="{{ route('admin.students.edit', $s->id) }}"
                                    class="text-gray-500 hover:text-navy mr-3">Edit</a>
                                <button wire:click="deleteStudent({{ $s->id }})"
                                    wire:confirm="Are you sure you want to delete this student?"
                                    class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500 text-sm">
                                No students found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-border bg-gray-50">
            {{ $students->links() }}
        </div>
    </div>
</div>
