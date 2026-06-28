<div>
    <x-slot name="header">My Profile</x-slot>

    <div class="mb-6">
        <h2 class="text-2xl font-bold font-heading text-navy tracking-tight">My Profile</h2>
        <p class="text-gray-500 mt-1 text-sm">View and manage your personal information and security settings.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Profile Info --}}
        <div class="lg:col-span-1 space-y-6">
            <x-card class="overflow-hidden">
                {{-- Cover Photo --}}
                <div class="h-32 w-full bg-gradient-to-r from-blue-500 to-indigo-600 relative">
                    <img src="{{ asset('background.jpg') }}" alt="Cover Image" class="w-full h-full object-cover opacity-40 mix-blend-overlay">
                </div>
                
                <div class="flex flex-col items-center text-center px-6 pb-6 -mt-12 relative z-10">
                    {{-- Avatar Image --}}
                    <div class="w-24 h-24 bg-white rounded-full p-1 shadow-md mb-4 relative">
                        <img src="{{ asset('student.jpg') }}" alt="{{ $user->full_name }}" class="w-full h-full rounded-full object-cover">
                        <div class="absolute bottom-1 right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-navy">{{ $user->full_name }}</h3>
                    <p class="text-gray-500 text-sm font-mono mt-1">{{ $user->student_id_number }}</p>
                    <span class="mt-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-100 shadow-sm">
                        {{ ucfirst($user->status ?? 'Active') }}
                    </span>
                </div>
                
                <div class="mt-6 pt-6 border-t border-border space-y-3">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Email</p>
                        <p class="text-sm font-medium text-navy">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Program</p>
                        <p class="text-sm font-medium text-navy">{{ $user->program->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Department</p>
                        <p class="text-sm font-medium text-navy">{{ $user->department->name ?? 'N/A' }}</p>
                    </div>
                </div>
            </x-card>
        </div>

        {{-- Update Forms --}}
        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <x-slot name="header">
                    <h3 class="font-medium text-navy">Update Contact Info</h3>
                </x-slot>
                
                @if(session()->has('profile_message'))
                    <div class="mb-4 text-sm text-green-600 bg-green-50 p-3 rounded-md">{{ session('profile_message') }}</div>
                @endif
                
                <form wire:submit.prevent="updateProfile" class="space-y-4">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                        <x-input id="phone" type="text" class="mt-1 block w-full md:w-1/2" wire:model="phone" />
                        @error('phone') <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <x-button type="submit">Save Changes</x-button>
                </form>
            </x-card>

            <x-card>
                <x-slot name="header">
                    <h3 class="font-medium text-navy">Change Password</h3>
                </x-slot>
                
                @if(session()->has('password_message'))
                    <div class="mb-4 text-sm text-green-600 bg-green-50 p-3 rounded-md">{{ session('password_message') }}</div>
                @endif
                
                <form wire:submit.prevent="updatePassword" class="space-y-4 max-w-md">
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password</label>
                        <x-input id="current_password" type="password" class="mt-1 block w-full" wire:model="current_password" />
                        @error('current_password') <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="new_password" class="block text-sm font-medium text-gray-700">New Password</label>
                        <x-input id="new_password" type="password" class="mt-1 block w-full" wire:model="new_password" />
                        @error('new_password') <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                        <x-input id="new_password_confirmation" type="password" class="mt-1 block w-full" wire:model="new_password_confirmation" />
                    </div>
                    <x-button type="submit">Update Password</x-button>
                </form>
            </x-card>
        </div>
    </div>
</div>
