<div>
    <x-slot name="header">
        Student Registration
    </x-slot>

    <x-card class="max-w-4xl mx-auto">
        <form wire:submit="save" class="space-y-8">
            <!-- Personal Info -->
            <div>
                <h3 class="text-lg font-heading font-medium text-navy mb-4 border-b border-border pb-2">Personal Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <x-input wire:model="first_name" label="First Name" required />
                    <x-input wire:model="middle_name" label="Middle Name" />
                    <x-input wire:model="last_name" label="Last Name" required />
                    
                    <x-input wire:model="email" type="email" label="Email Address" required />
                    <x-input wire:model="phone" label="Phone Number" />
                    <x-input wire:model="dob" type="date" label="Date of Birth" required />
                </div>
            </div>

            <!-- Academic Info -->
            <div>
                <h3 class="text-lg font-heading font-medium text-navy mb-4 border-b border-border pb-2">Academic Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="w-full">
                        <label class="block text-sm font-medium text-navy mb-1">Program</label>
                        <select wire:model="program_id" class="w-full rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 bg-white">
                            <option value="">Select Program</option>
                            @foreach ($programs as $prog)
                                <option value="{{ $prog->id }}">{{ $prog->name }}</option>
                            @endforeach
                        </select>
                        @error('program_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <x-input wire:model="admission_year" type="number" label="Admission Year" required />
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-border pt-6 mt-6">
                <a href="{{ route('admin.students.index') }}" class="px-4 py-2 border border-border rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 bg-white flex items-center justify-center">Cancel</a>
                <x-button type="submit">Register Student</x-button>
            </div>
        </form>
    </x-card>
</div>
