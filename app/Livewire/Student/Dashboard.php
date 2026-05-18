<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\Assessment;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public $gpa;
    public $enrolledCredits;
    public $attendanceRate;
    public $recentGrades = [];
    public $todaySchedule = [];

    public function mount()
    {
        $user = Auth::user();
        
        // Fetch student's assessments
        $assessments = Assessment::where('user_id', $user->id)->get();
        
        // Calculate GPA (Simple version: (GradePoints * Credits) / TotalCredits)
        // For now, let's just use a hardcoded logic based on scores if credits aren't fully set
        $totalPoints = 0;
        $totalCourses = $assessments->count();
        foreach($assessments as $assessment) {
            $score = $assessment->total_score;
            if($score >= 75) $totalPoints += 4.0;
            elseif($score >= 65) $totalPoints += 3.0;
            elseif($score >= 50) $totalPoints += 2.0;
            elseif($score >= 40) $totalPoints += 1.0;
        }
        $this->gpa = $totalCourses > 0 ? number_format($totalPoints / $totalCourses, 1) : '0.0';

        // Enrolled courses
        $courses = $user->courses()->get();
        $this->enrolledCredits = $courses->count() * 3; // Assuming 3 credits per course

        // Attendance Rate
        $totalSessions = Attendance::where('user_id', $user->id)->count();
        $presentSessions = Attendance::where('user_id', $user->id)->where('status', 'present')->count();
        $this->attendanceRate = $totalSessions > 0 ? round(($presentSessions / $totalSessions) * 100) : 0;

        // Recent Grades
        $this->recentGrades = $assessments->take(3)->map(function($a) {
            return [
                'title' => 'Final Grade',
                'course' => $a->course->name,
                'score' => $a->total_score,
                'badge' => $a->total_score >= 50 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700'
            ];
        })->toArray();

        // Mock schedule
        $this->todaySchedule = [
            ['time'=>'09:00 AM','course'=>'Software Engineering','room'=>'Room 402','lecturer'=>'Prof. J. Smith','type'=>'Lecture','active'=>true],
        ];
    }

    public function render()
    {
        return view('livewire.student.dashboard')->layout('components.layouts.app');
    }
}
