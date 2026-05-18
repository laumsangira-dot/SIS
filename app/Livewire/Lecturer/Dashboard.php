<?php

namespace App\Livewire\Lecturer;

use App\Models\Course;
use App\Models\Attendance;
use App\Models\Assessment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public $courseCount;
    public $studentCount;
    public $pendingGradesCount;
    public $todaySchedule = [];

    public function mount()
    {
        $user = Auth::user();
        
        $this->courseCount = Course::where('lecturer_id', $user->id)->count();
        
        $this->studentCount = Course::where('lecturer_id', $user->id)
            ->withCount('students')
            ->get()
            ->sum('students_count');

        // Logic for pending grades: Courses where no final assessments are entered for the current semester
        // For simplicity, we'll just show a count of assigned courses.
        $this->pendingGradesCount = $this->courseCount; 

        // Mock schedule for now as we don't have a timetable table yet
        $this->todaySchedule = [
            ['time'=>'08:00 AM','course'=>'Software Engineering','code'=>'CS301','room'=>'Room 402','type'=>'Lecture','active'=>true],
            ['time'=>'10:30 AM','course'=>'Database Systems','code'=>'CS302','room'=>'Lab 2','type'=>'Practical','active'=>false],
        ];
    }

    public function render()
    {
        return view('livewire.lecturer.dashboard')->layout('components.layouts.app');
    }
}
