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
                    <select wire:model="department_id" class="w-full rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">Select Department</option>
                        <option value="1">Computer Science</option>
                        <option value="2">Information Technology</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-border pt-6 mt-6">
                <x-button variant="secondary" type="button">Cancel</x-button>
                <x-button type="submit">Save Lecturer</x-button>
            </div>
        </form>
    </x-card>
</div>
