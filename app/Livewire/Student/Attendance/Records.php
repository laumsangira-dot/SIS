<?php

namespace App\Livewire\Student\Attendance;

use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Records extends Component
{
    use WithPagination;

    public $course_id = '';

    public function getEnrolledCoursesProperty()
    {
        return Auth::user()->courses()->wherePivot('enrollment_status', 'approved')->get();
    }

    public function updatedCourseId()
    {
        $this->resetPage();
    }

    public function getStatsProperty()
    {
        $query = Attendance::where('user_id', Auth::id());
        
        if ($this->course_id) {
            $query->where('course_id', $this->course_id);
        }

        $total   = $query->count();
        $present = (clone $query)->where('status', 'present')->count();
        $absent  = (clone $query)->where('status', 'absent')->count();

        return [
            'total'   => $total,
            'present' => $present,
            'absent'  => $absent,
            'pct'     => $total > 0 ? round(($present / $total) * 100) : 0,
        ];
    }

    public function getRecordsProperty()
    {
        $query = Attendance::where('user_id', Auth::id())
            ->with('course');

        if ($this->course_id) {
            $query->where('course_id', $this->course_id);
        }

        return $query->orderByDesc('date')->paginate(15);
    }

    public function render()
    {
        return view('livewire.student.attendance.records', [
            'enrolledCourses' => $this->enrolledCourses,
            'stats'           => $this->stats,
            'records'         => $this->records,
        ])->layout('components.layouts.app');
    }
}
