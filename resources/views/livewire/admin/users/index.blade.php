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
            <select wire:model.live="role_id" class="rounded-md border border-border px-3 py-2 text-sm text-navy bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                <option value="">All Roles</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="flex items-center gap-1.5 px-4 py-2 rounded-md bg-primary text-white text-sm font-semibold hover:bg-primary-dark transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add New User
        </button>
    </div>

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

    <div class="bg-white border border-border rounded-[10px] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-border">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Joined</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @php
                        $roleBadge = [
                            'Admin'    => 'bg-purple-50 text-purple-700',
                            'Lecturer' => 'bg-blue-50 text-primary',
                            'Student'  => 'bg-emerald-50 text-emerald-700',
                        ];
                    @endphp
                    @forelse ($users as $u)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                    <span class="text-primary text-xs font-semibold">{{ strtoupper(substr($u->name ?? $u->first_name ?? 'U', 0, 2)) }}</span>
                                </div>
                                <p class="font-medium text-navy leading-tight">{{ $u->full_name ?? $u->name }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 text-sm">{{ $u->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php $roleName = $u->role?->name ?? 'Unknown'; @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $roleBadge[$roleName] ?? 'bg-gray-100 text-gray-500' }}">
                                {{ $roleName }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $u->status === 'suspended' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }} capitalize">
                                {{ $u->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-400 text-xs">{{ $u->created_at->diffForHumans() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                            <button wire:click="resetPassword({{ $u->id }})" wire:confirm="Reset password for {{ $u->name }}? A temporary password will be set." class="text-amber-600 hover:text-amber-800">Reset Pwd</button>
                            <button wire:click="toggleStatus({{ $u->id }})" class="{{ $u->status === 'suspended' ? 'text-green-600 hover:text-green-800' : 'text-red-500 hover:text-red-700' }}">
                                {{ $u->status === 'suspended' ? 'Activate' : 'Suspend' }}
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-500 text-sm">
                            No users found matching your criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
            </div>
        </div>
    </div>
</div>
