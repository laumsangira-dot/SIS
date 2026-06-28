<div>
    <x-slot name="header">
        Add / Edit Course
    </x-slot>

    <x-card class="max-w-3xl mx-auto">
        <form wire:submit="save" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-input wire:model="code" label="Course Code" placeholder="e.g. CS101" required />
                <x-input wire:model="name" label="Course Name" required />
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <x-input wire:model="credits" type="number" label="Credits" required />
                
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

                <div class="w-full">
                    <label class="block text-sm font-medium text-navy mb-1">Program Eligibility</label>
                    <select wire:model="program_id" class="w-full rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 bg-white">
                        <option value="">Select Program</option>
                        @foreach ($programs as $prog)
                            <option value="{{ $prog->id }}">{{ $prog->name }}</option>
                        @endforeach
                    </select>
                    @error('program_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="w-full">
                    <label class="block text-sm font-medium text-navy mb-1">Assigned Lecturer</label>
                    <select wire:model="lecturer_id" class="w-full rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 bg-white">
                        <option value="">Unassigned</option>
                        @foreach ($lecturers as $lect)
                            <option value="{{ $lect->id }}">{{ $lect->full_name }}</option>
                        @endforeach
                    </select>
                    @error('lecturer_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="w-full">
                    <label class="block text-sm font-medium text-navy mb-1">Study Year</label>
                    <select wire:model="year_of_study" class="w-full rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 bg-white">
                        <option value="1">Year 1</option>
                        <option value="2">Year 2</option>
                        <option value="3">Year 3</option>
                        <option value="4">Year 4</option>
                        <option value="5">Year 5</option>
                        <option value="6">Year 6</option>
                    </select>
                    @error('year_of_study') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="w-full">
                    <label class="block text-sm font-medium text-navy mb-1">Semester</label>
                    <select wire:model="semester" class="w-full rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 bg-white">
                        <option value="1">Semester 1</option>
                        <option value="2">Semester 2</option>
                    </select>
                    @error('semester') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-navy mb-1">Description</label>
                <textarea wire:model="description" rows="4" class="w-full rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 bg-white"></textarea>
                @error('description') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="flex justify-end gap-3 border-t border-border pt-6 mt-6">
                <a href="{{ route('admin.courses.index') }}" class="px-4 py-2 border border-border rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 bg-white flex items-center justify-center">Cancel</a>
                <x-button type="submit">Save Course</x-button>
            </div>
        </form>
    </x-card>
</div>
