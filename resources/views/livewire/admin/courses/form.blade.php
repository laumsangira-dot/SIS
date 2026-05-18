<div>
    <x-slot name="header">
        Add / Edit Course
    </x-slot>

    <x-card class="max-w-2xl mx-auto">
        <form wire:submit="save" class="space-y-6">
            <x-input wire:model="course_code" label="Course Code" placeholder="e.g. CS101" required />
            <x-input wire:model="course_name" label="Course Name" required />
            
            <div class="grid grid-cols-2 gap-6">
                <x-input wire:model="credits" type="number" label="Credits" required />
                
                <div class="w-full">
                    <label class="block text-sm font-medium text-navy mb-1">Department</label>
                    <select wire:model="department_id" class="w-full rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">Select Department</option>
                        <option value="1">Computer Science</option>
                        <option value="2">Information Technology</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-navy mb-1">Description</label>
                <textarea wire:model="description" rows="4" class="w-full rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"></textarea>
            </div>

            <div class="flex justify-end gap-3 border-t border-border pt-6 mt-6">
                <x-button variant="secondary" type="button">Cancel</x-button>
                <x-button type="submit">Save Course</x-button>
            </div>
        </form>
    </x-card>
</div>
