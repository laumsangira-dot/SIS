<div>
    <x-slot name="header">
        Add / Edit Lecturer
    </x-slot>

    <x-card class="max-w-3xl mx-auto">
        <form wire:submit="save" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-input wire:model="first_name" label="First Name" required />
                <x-input wire:model="last_name" label="Last Name" required />
                
                <x-input wire:model="email" type="email" label="Email Address" required />
                <x-input wire:model="phone" label="Phone Number" />
                
                <div class="w-full">
                    <label class="block text-sm font-medium text-navy mb-1">Department</label>
                    <select wire:model="department_id" class="w-full rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 bg-white">
                        <option value="">Select Department</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-border pt-6 mt-6">
                <a href="{{ route('admin.lecturers.index') }}" class="px-4 py-2 border border-border rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 bg-white flex items-center justify-center">Cancel</a>
                <x-button type="submit">Save Lecturer</x-button>
            </div>
        </form>
    </x-card>
</div>
