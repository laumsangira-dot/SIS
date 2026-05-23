<?php

namespace App\Livewire\Student\Courses;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Status extends Component
{
    public function getCoursesProperty()
    {
        $student = Auth::user();
        return $student->courses()
            ->with('lecturer')
            ->withPivot('enrollment_status', 'approved_at', 'notes')
            ->get();
    }

    public function render()
    {
        return view('livewire.student.courses.status', [
            'courses' => $this->courses,
        ])->layout('components.layouts.app');
    }
}
