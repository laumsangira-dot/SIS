<?php

namespace App\Livewire\Admin\Courses;

use Livewire\Component;

use App\Models\Course;
use App\Models\Department;
use App\Models\Program;
use App\Models\User;

class Form extends Component
{
    public $courseId;
    public $isEdit = false;

    public $code;
    public $name;
    public $credits;
    public $department_id;
    public $program_id;
    public $lecturer_id;
    public $semester = 1;
    public $year_of_study = 1;
    public $description;

    public function mount($id = null)
    {
        if ($id) {
            $this->isEdit = true;
            $this->courseId = $id;
            $course = Course::findOrFail($id);

            $this->code = $course->code;
            $this->name = $course->name;
            $this->credits = $course->credits;
            $this->department_id = $course->department_id;
            $this->program_id = $course->program_id;
            $this->lecturer_id = $course->lecturer_id;
            $this->semester = $course->semester;
            $this->year_of_study = $course->year_of_study;
            $this->description = $course->description;
        }
    }

    public function rules()
    {
        return [
            'code' => 'required|string|max:20|unique:courses,code,' . ($this->courseId ?? 'NULL'),
            'name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1|max:10',
            'department_id' => 'required|exists:departments,id',
            'program_id' => 'required|exists:programs,id',
            'lecturer_id' => 'nullable|exists:users,id',
            'semester' => 'required|integer|min:1|max:2',
            'year_of_study' => 'required|integer|min:1|max:6',
            'description' => 'nullable|string|max:1000',
        ];
    }

    public function save()
    {
        $this->validate();

        $data = [
            'code' => $this->code,
            'name' => $this->name,
            'credits' => $this->credits,
            'department_id' => $this->department_id,
            'program_id' => $this->program_id,
            'lecturer_id' => $this->lecturer_id ?: null,
            'semester' => $this->semester,
            'year_of_study' => $this->year_of_study,
            'description' => $this->description,
        ];

        if ($this->isEdit) {
            $course = Course::findOrFail($this->courseId);
            
            if ($course->lecturer_id !== $this->lecturer_id) {
                if ($course->lecturer_id) {
                    $course->users()->detach($course->lecturer_id);
                }
                if ($this->lecturer_id) {
                    $course->users()->attach($this->lecturer_id, [
                        'role' => 'lecturer',
                        'semester' => $this->semester,
                        'academic_year' => $course->academic_year ?? (now()->year . '/' . (now()->year + 1)),
                        'enrollment_status' => 'approved',
                    ]);
                }
            }

            $course->update($data);
            session()->flash('message', 'Course updated successfully.');
        } else {
            $course = Course::create($data);
            
            if ($this->lecturer_id) {
                $course->users()->attach($this->lecturer_id, [
                    'role' => 'lecturer',
                    'semester' => $this->semester,
                    'academic_year' => now()->year . '/' . (now()->year + 1),
                    'enrollment_status' => 'approved',
                ]);
            }

            session()->flash('message', 'Course created successfully.');
        }

        return redirect()->route('admin.courses.index');
    }

    public function render()
    {
        $departments = Department::orderBy('name')->get();
        $programs = Program::orderBy('name')->get();
        $lecturers = User::lecturers()->get();

        return view('livewire.admin.courses.form', [
            'departments' => $departments,
            'programs' => $programs,
            'lecturers' => $lecturers,
        ])->layout('components.layouts.app');
    }
}
