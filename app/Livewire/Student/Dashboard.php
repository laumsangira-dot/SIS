<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\Assessment;
use App\Models\Attendance;
use App\Services\GradeService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public $gpa;
    public $enrolledCredits;
    public $attendanceRate;
    public $recentGrades = [];

    public function mount()
    {
        $user = Auth::user();
        
        $assessments = Assessment::where('user_id', $user->id)->with('course')->get();
        
        $this->gpa = GradeService::getCumulativeGPA($user);

        $courses = $user->courses()->wherePivot('enrollment_status', 'approved')->get();
        $this->enrolledCredits = $courses->sum('credits');

        $totalSessions = Attendance::where('user_id', $user->id)->count();
        $presentSessions = Attendance::where('user_id', $user->id)->where('status', 'present')->count();
        $this->attendanceRate = $totalSessions > 0 ? round(($presentSessions / $totalSessions) * 100) : 0;

        $this->recentGrades = $assessments->sortByDesc('created_at')->take(3)->map(function($a) {
            return [
                'title' => 'Final Grade',
                'course' => $a->course->name ?? 'Course',
                'score' => $a->total_score,
                'badge' => $a->total_score >= 50 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700'
            ];
        })->toArray();
    }

    public function render()
    {
        return view('livewire.student.dashboard')->layout('components.layouts.app');
    }
}
