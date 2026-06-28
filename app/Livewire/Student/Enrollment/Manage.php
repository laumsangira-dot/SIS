<?php

namespace App\Livewire\Student\Enrollment;

use App\Models\Course;
use App\Services\EnrollmentService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Manage extends Component
{
    public $search = '';
    public $selectedCourses = []; // temporary selection before submitting

    public function getAvailableCoursesProperty()
    {
        $student = Auth::user();

        // Get courses the student is already enrolled in or pending
        $enrolledCourseIds = $student->courses()->pluck('courses.id')->toArray();

        $query = Course::whereNotIn('id', $enrolledCourseIds);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('code', 'like', '%' . $this->search . '%');
            });
        }

        // Optionally, restrict to student's program/department
        if ($student->program_id) {
            $query->where(function ($q) use ($student) {
                $q->where('program_id', $student->program_id)
                  ->orWhereNull('program_id');
            });
        }

        return $query->with('lecturer')->get();
    }

    public function getMySelectionProperty()
    {
        $student = Auth::user();
        
        // Currently enrolled/pending
        $myCourses = $student->courses()->withPivot('enrollment_status')->get();

        return $myCourses;
    }

    public function toggleSelection($courseId)
    {
        if (in_array($courseId, $this->selectedCourses)) {
            $this->selectedCourses = array_diff($this->selectedCourses, [$courseId]);
        } else {
            $this->selectedCourses[] = $courseId;
        }
    }

    public function requestEnrollment()
    {
        if (empty($this->selectedCourses)) {
            session()->flash('error', 'Please select at least one course.');
            return;
        }

        $student = Auth::user();
        $successCount = 0;

        foreach ($this->selectedCourses as $courseId) {
            $course = Course::find($courseId);
            if ($course && EnrollmentService::requestEnrollment($student, $course)) {
                $successCount++;
            }
        }

        if ($successCount > 0) {
            session()->flash('message', "Successfully requested enrollment for $successCount course(s). Pending admin approval.");
            $this->selectedCourses = [];
        } else {
            session()->flash('error', 'Could not request enrollment for the selected courses.');
        }
    }

    public function render()
    {
        return view('livewire.student.enrollment.manage', [
            'availableCourses' => $this->availableCourses,
            'mySelection'      => $this->mySelection,
        ])->layout('components.layouts.app');
    }
}
