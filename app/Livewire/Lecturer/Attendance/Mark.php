<?php

namespace App\Livewire\Lecturer\Attendance;

use App\Models\Course;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Mark extends Component
{
    public $course_id;
    public $date;
    public $students = [];
    public $attendance = []; // [student_id => status]

    public function mount()
    {
        $this->date = date('Y-m-d');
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

        $this->students = $course->students()->get();

        // Load existing attendance for this date
        $existing = Attendance::where('course_id', $this->course_id)
            ->where('date', $this->date)
            ->get()
            ->keyBy('user_id');

        foreach ($this->students as $student) {
            $this->attendance[$student->id] = $existing->has($student->id) 
                ? $existing->get($student->id)->status 
                : 'present';
        }
    }

    public function updatedCourseId()
    {
        $this->loadStudents();
    }

    public function updatedDate()
    {
        $this->loadStudents();
    }

    public function saveAttendance()
    {
        if (!$this->course_id) return;

        foreach ($this->attendance as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'course_id' => $this->course_id,
                    'user_id' => $studentId,
                    'date' => $this->date,
                ],
                [
                    'status' => $status,
                    'recorded_by' => Auth::id(),
                ]
            );
        }

        session()->flash('message', 'Attendance recorded successfully.');
    }

    public function render()
    {
        return view('livewire.lecturer.attendance.mark', [
            'courses' => $this->courses
        ])->layout('components.layouts.app');
    }
}
