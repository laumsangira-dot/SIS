<?php

namespace App\Livewire\Lecturer\Attendance;

use App\Models\Course;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Overview extends Component
{
    public $course_id = '';

    public function getCoursesProperty()
    {
        return Course::where('lecturer_id', Auth::id())->get();
    }

    public function getStatsProperty()
    {
        $query = Attendance::query();

        if ($this->course_id) {
            $query->where('course_id', $this->course_id);
        } else {
            $myCourseIds = Course::where('lecturer_id', Auth::id())->pluck('id');
            $query->whereIn('course_id', $myCourseIds);
        }

        $total = $query->count();
        $present = (clone $query)->where('status', 'present')->count();
        $absent  = (clone $query)->where('status', 'absent')->count();
        $late    = (clone $query)->where('status', 'late')->count();

        return [
            'total'        => $total,
            'present'      => $present,
            'absent'       => $absent,
            'late'         => $late,
            'present_pct'  => $total > 0 ? round(($present / $total) * 100) : 0,
        ];
    }

    /**
     * Students with attendance below 75% in the selected course(s).
     */
    public function getAtRiskStudentsProperty()
    {
        $myCourseIds = $this->course_id
            ? [$this->course_id]
            : Course::where('lecturer_id', Auth::id())->pluck('id')->toArray();

        $studentAttendance = Attendance::whereIn('course_id', $myCourseIds)
            ->selectRaw('user_id, COUNT(*) as total, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as present', ['present'])
            ->groupBy('user_id')
            ->get();

        return $studentAttendance->filter(function ($row) {
            return $row->total > 0 && ($row->present / $row->total) < 0.75;
        })->map(function ($row) {
            $user = \App\Models\User::find($row->user_id);
            $pct  = round(($row->present / $row->total) * 100);
            return ['user' => $user, 'pct' => $pct];
        })->values();
    }

    public function render()
    {
        return view('livewire.lecturer.attendance.overview', [
            'courses'         => $this->courses,
            'stats'           => $this->stats,
            'atRiskStudents'  => $this->atRiskStudents,
        ])->layout('components.layouts.app');
    }
}
