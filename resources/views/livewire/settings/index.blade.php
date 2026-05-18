<div>
    <x-slot name="header">
        System Settings
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            <h3 class="text-lg font-medium text-navy">General Configuration</h3>
            <p class="text-sm text-gray-500 mt-1">Manage global settings for the student information system.</p>
        </div>
        
        <div class="md:col-span-2">
            <x-card>
                <form wire:submit="save" class="space-y-4">
                    <x-input wire:model="institution_name" label="Institution Name" />
                    
                    <x-input wire:model="contact_email" type="email" label="Contact Email" />
                    
                    <x-input wire:model="academic_year" label="Current Academic Year" />

                    <div class="flex items-center gap-2 pt-4">
                        <input type="checkbox" wire:model="maintenance_mode" id="maintenance_mode" class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
                        <label for="maintenance_mode" class="text-sm font-medium text-navy">Enable Maintenance Mode</label>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-border mt-4">
                        <x-button type="submit">Save Changes</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</div>
