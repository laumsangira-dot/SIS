<?php

namespace App\Livewire\Admin\Students;

use Livewire\Component;

use App\Models\User;
use App\Services\GradeService;

class Show extends Component
{
    public $student;
    public $gpa;
    public $enrolledCourses;

    public function mount($id)
    {
        $this->student = User::students()
            ->with(['department', 'program', 'assessments.course', 'enrolledCourses'])
            ->findOrFail($id);

        $this->gpa = GradeService::getCumulativeGPA($this->student);
        $this->enrolledCourses = $this->student->enrolledCourses;
    }

    public function render()
    {
        return view('livewire.admin.students.show')->layout('components.layouts.app');
    }
}
