<?php

namespace App\Livewire\Lecturer\Courses;

use App\Models\Course;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    public function getCoursesProperty()
    {
        $lecturerId = Auth::id();
        return Course::where('lecturer_id', $lecturerId)
            ->with(['department', 'enrolledStudents'])
            ->get()
            ->map(function (Course $course) {
                // Calculate average attendance for this course
                $totalRecords = Attendance::where('course_id', $course->id)->count();
                $presentRecords = Attendance::where('course_id', $course->id)
                    ->where('status', 'present')
                    ->count();
                $course->attendance_rate = $totalRecords > 0
                    ? round(($presentRecords / $totalRecords) * 100)
                    : 0;
                return $course;
            });
    }

    public function render()
    {
        return view('livewire.lecturer.courses.index', [
            'courses' => $this->courses,
        ])->layout('components.layouts.app');
    }
}
