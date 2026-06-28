<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\Department;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public $studentCount;
    public $courseCount;
    public $lecturerCount;
    public $departmentCount;
    public $recentStudents;
    public $pendingEnrollmentCount;

    public function mount()
    {
        $this->studentCount = User::students()->count();

        $this->courseCount = Course::count();

        $this->lecturerCount = User::lecturers()->count();

        $this->departmentCount = Department::count();

        $this->recentStudents = User::students()->latest()->take(5)->get();

        $this->pendingEnrollmentCount = \Illuminate\Support\Facades\DB::table('course_user')
            ->where('enrollment_status', 'pending')
            ->count();
    }

    public function render()
    {
        return view('livewire.admin.dashboard')->layout('components.layouts.app');
    }
}
