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

    public function mount()
    {
        $this->studentCount = User::whereHas('role', function($q) {
            $q->where('name', 'Student');
        })->count();

        $this->courseCount = Course::count();

        $this->lecturerCount = User::whereHas('role', function($q) {
            $q->where('name', 'Lecturer');
        })->count();

        $this->departmentCount = Department::count();

        $this->recentStudents = User::whereHas('role', function($q) {
            $q->where('name', 'Student');
        })->latest()->take(5)->get();
    }

    public function render()
    {
        return view('livewire.admin.dashboard')->layout('components.layouts.app');
    }
}
