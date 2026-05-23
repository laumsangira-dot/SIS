<?php

namespace App\Livewire\Lecturer\Students;

use App\Models\Course;
use App\Models\Assessment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Performance extends Component
{
    public $course_id = '';

    public function getCoursesProperty()
    {
        return Course::where('lecturer_id', Auth::id())->get();
    }

    public function getStudentsProperty()
    {
        if (!$this->course_id) return collect();

        $course = Course::with('enrolledStudents')->find($this->course_id);
        if (!$course) return collect();

        return $course->enrolledStudents->map(function ($student) {
            $assessment = Assessment::where('course_id', $this->course_id)
                ->where('user_id', $student->id)
                ->latest()
                ->first();

            $total = $assessment ? ($assessment->ca_score + $assessment->exam_score) : null;
            $grade = $assessment ? $assessment->grade : null;

            return [
                'id'    => $student->id,
                'name'  => $student->full_name,
                'id_no' => $student->student_id_number,
                'ca'    => $assessment?->ca_score,
                'exam'  => $assessment?->exam_score,
                'total' => $total,
                'grade' => $grade,
            ];
        })->sortByDesc('total')->values();
    }

    public function getStatsProperty()
    {
        if (!$this->course_id) return null;

        $assessments = Assessment::where('course_id', $this->course_id)->get();
        if ($assessments->isEmpty()) return null;

        $totals = $assessments->map(fn($a) => $a->ca_score + $a->exam_score);

        return [
            'avg'    => round($totals->avg(), 1),
            'max'    => $totals->max(),
            'min'    => $totals->min(),
            'pass'   => $assessments->filter(fn($a) => ($a->ca_score + $a->exam_score) >= 50)->count(),
            'total'  => $assessments->count(),
        ];
    }

    public function render()
    {
        return view('livewire.lecturer.students.performance', [
            'courses'  => $this->courses,
            'students' => $this->students,
            'stats'    => $this->stats,
        ])->layout('components.layouts.app');
    }
}
