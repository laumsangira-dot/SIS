<?php

namespace App\Livewire\Lecturer\Attendance;

use App\Models\Course;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class History extends Component
{
    use WithPagination;

    public $course_id = '';

    public function getCoursesProperty()
    {
        return Course::where('lecturer_id', Auth::id())->get();
    }

    public function updatedCourseId()
    {
        $this->resetPage();
    }

    /**
     * Returns a collection of distinct session dates with present/absent counts.
     */
    public function getSessionsProperty()
    {
        if (!$this->course_id) return collect();

        return Attendance::where('course_id', $this->course_id)
            ->selectRaw('date, COUNT(*) as total, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as present, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as absent', ['present', 'absent'])
            ->groupBy('date')
            ->orderByDesc('date')
            ->paginate(10);
    }

    public function render()
    {
        return view('livewire.lecturer.attendance.history', [
            'courses'  => $this->courses,
            'sessions' => $this->sessions,
        ])->layout('components.layouts.app');
    }
}
