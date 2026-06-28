<?php

namespace App\Livewire\Lecturer;

use App\Models\Course;
use App\Models\Assessment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public $courseCount;
    public $studentCount;
    public $pendingGradesCount;

    public function mount()
    {
        $user = Auth::user();
        
        $this->courseCount = Course::where('lecturer_id', $user->id)->count();
        
        $this->studentCount = Course::where('lecturer_id', $user->id)
            ->withCount('students')
            ->get()
            ->sum('students_count');

        $this->pendingGradesCount = $this->courseCount; 
    }

    public function render()
    {
        return view('livewire.lecturer.dashboard')->layout('components.layouts.app');
    }
}
