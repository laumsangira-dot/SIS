<?php

namespace App\Livewire\Lecturer\Grades;

use App\Models\Course;
use App\Models\User;
use App\Models\Assessment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Entry extends Component
{
    public $course_id;
    public $students = [];
    public $scores = []; // [student_id => ['ca' => x, 'exam' => y]]
    public $academic_year;
    public $semester;

    public function mount()
    {
        $this->academic_year = date('Y') . '/' . (date('Y') + 1);
        $this->semester = 1;
    }

    public function getCoursesProperty()
    {
        return Course::where('lecturer_id', Auth::id())->get();
    }

    public function loadStudents()
    {
        if (!$this->course_id) return;

        $course = Course::find($this->course_id);
        if (!$course) return;

        // Get students enrolled in this course
        $this->students = $course->students()->get();

        // Load existing assessments if any
        $assessments = Assessment::where('course_id', $this->course_id)
            ->where('academic_year', $this->academic_year)
            ->where('semester', $this->semester)
            ->get()
            ->keyBy('user_id');

        foreach ($this->students as $student) {
            $assessment = $assessments->get($student->id);
            $this->scores[$student->id] = [
                'ca' => $assessment ? $assessment->ca_score : 0,
                'exam' => $assessment ? $assessment->exam_score : 0,
            ];
        }
    }

    public function updatedCourseId()
    {
        $this->loadStudents();
    }

    public function saveGrades()
    {
        $this->validate([
            'scores.*.ca' => 'numeric|min:0|max:40',
            'scores.*.exam' => 'numeric|min:0|max:60',
        ]);

        foreach ($this->scores as $studentId => $data) {
            $total = (float) ($data['ca'] ?? 0) + (float) ($data['exam'] ?? 0);
            $grade = Assessment::calculateGrade($total);

            Assessment::updateOrCreate(
                [
                    'course_id' => $this->course_id,
                    'user_id' => $studentId,
                    'academic_year' => $this->academic_year,
                    'semester' => $this->semester,
                ],
                [
                    'ca_score' => $data['ca'],
                    'exam_score' => $data['exam'],
                    'grade' => $grade,
                    'recorded_by' => Auth::id(),
                    'type' => 'Final', // Combining CA and Exam as per SDD results entry
                ]
            );
        }

        session()->flash('message', 'Grades published successfully.');
    }

    public function render()
    {
        return view('livewire.lecturer.grades.entry', [
            'courses' => $this->courses
        ])->layout('components.layouts.app');
    }
}
