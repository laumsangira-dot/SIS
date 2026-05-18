<div>
    <x-slot name="header">User Management</x-slot>

    <div class="mb-6">
        <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">User Management</h2>
        <p class="text-gray-500 mt-1 text-sm">Manage system accounts, roles, and access permissions.</p>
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
                <option value="">All Roles</option>
                <option value="admin">Administrator</option>
                <option value="lecturer">Lecturer</option>
                <option value="student">Student</option>
            </select>
        </div>
        <button class="flex items-center gap-1.5 px-4 py-2 rounded-md bg-primary text-white text-sm font-semibold hover:bg-primary-dark transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add New User
        </button>
    </div>

    <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-border">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Last Login</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @php
                        $users = [
                            ['name'=>'Admin User',    'email'=>'admin@atc.edu',         'role'=>'admin',    'status'=>'active', 'last'=>'2 hours ago'],
                            ['name'=>'Dr. John Doe',  'email'=>'john.doe@atc.edu',       'role'=>'lecturer', 'status'=>'active', 'last'=>'1 day ago'],
                            ['name'=>'Prof. Mary K.', 'email'=>'mary.kimani@atc.edu',    'role'=>'lecturer', 'status'=>'active', 'last'=>'3 hours ago'],
                            ['name'=>'Jane Doe',      'email'=>'jane.doe@students.atc',  'role'=>'student',  'status'=>'active', 'last'=>'Today'],
                            ['name'=>'Old User',      'email'=>'old.user@atc.edu',        'role'=>'lecturer', 'status'=>'inactive','last'=>'30 days ago'],
                        ];
                        $roleBadge = [
                            'admin'    => 'bg-purple-50 text-purple-700',
                            'lecturer' => 'bg-blue-50 text-primary',
                            'student'  => 'bg-emerald-50 text-emerald-700',
                        ];
                        $roleLabel = ['admin'=>'Administrator','lecturer'=>'Lecturer','student'=>'Student'];
                    @endphp
                    @foreach($users as $u)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                    <span class="text-primary text-xs font-semibold">{{ strtoupper(substr($u['name'], 0, 2)) }}</span>
                                </div>
                                <p class="font-medium text-navy leading-tight">{{ $u['name'] }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 text-sm">{{ $u['email'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $roleBadge[$u['role']] ?? 'bg-gray-100 text-gray-500' }}">
                                {{ $roleLabel[$u['role']] ?? $u['role'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $u['status'] === 'active' ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-400' }} capitalize">
                                {{ ucfirst($u['status']) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-400 text-xs">{{ $u['last'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <a href="#" class="text-primary hover:text-primary-dark text-sm font-medium mr-3">Edit</a>
                            <button class="text-red-500 hover:text-red-700 text-sm font-medium">
                                {{ $u['status'] === 'active' ? 'Deactivate' : 'Activate' }}
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-border flex items-center justify-between bg-gray-50">
            <p class="text-xs text-gray-500">Showing <span class="font-medium text-navy">1–5</span> of <span class="font-medium text-navy">5,157</span> users</p>
            <div class="flex items-center gap-1">
                <button class="px-3 py-1.5 rounded-md border border-border text-xs text-gray-500 bg-white disabled:opacity-40" disabled>← Prev</button>
                <button class="px-3 py-1.5 rounded-md bg-primary text-white text-xs font-medium">1</button>
                <button class="px-3 py-1.5 rounded-md border border-border text-xs text-gray-500 bg-white hover:bg-gray-100">2</button>
                <button class="px-3 py-1.5 rounded-md border border-border text-xs text-gray-500 bg-white hover:bg-gray-100">Next →</button>
            </div>
        </div>
    </div>
</div>
