<?php

namespace App\Livewire\Admin\Enrollment;

use App\Models\Course;
use App\Models\User;
use App\Services\EnrollmentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $status_filter = 'pending'; // default to pending

    public function updatedSearch()    { $this->resetPage(); }
    public function updatedStatusFilter() { $this->resetPage(); }

    public function getEnrollmentsProperty()
    {
        $query = DB::table('course_user')
            ->join('users', 'users.id', '=', 'course_user.user_id')
            ->join('courses', 'courses.id', '=', 'course_user.course_id')
            ->leftJoin('users as approver', 'approver.id', '=', 'course_user.approved_by')
            ->select([
                'course_user.user_id',
                'course_user.course_id',
                'course_user.enrollment_status',
                'course_user.notes',
                'course_user.approved_at',
                'course_user.created_at',
                'users.first_name', 'users.last_name', 'users.student_id_number',
                'courses.name as course_name', 'courses.code as course_code',
                DB::raw("approver.first_name || ' ' || approver.last_name as approved_by_name"),
            ])
            ->where('course_user.role', 'student');

        if ($this->status_filter) {
            $query->where('course_user.enrollment_status', $this->status_filter);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('users.first_name', 'like', '%' . $this->search . '%')
                  ->orWhere('users.last_name', 'like', '%' . $this->search . '%')
                  ->orWhere('users.student_id_number', 'like', '%' . $this->search . '%')
                  ->orWhere('courses.name', 'like', '%' . $this->search . '%')
                  ->orWhere('courses.code', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderByDesc('course_user.created_at')->paginate(15);
    }

    public function approve(int $userId, int $courseId)
    {
        $student = User::findOrFail($userId);
        $course  = Course::findOrFail($courseId);
        $admin   = Auth::user();

        $ok = EnrollmentService::approveEnrollment($student, $course, $admin);

        if ($ok) {
            session()->flash('message', "Enrollment approved: {$student->full_name} → {$course->code}");
        } else {
            session()->flash('error', 'Could not approve enrollment. It may no longer be pending.');
        }
    }

    public function reject(int $userId, int $courseId)
    {
        $student = User::findOrFail($userId);
        $course  = Course::findOrFail($courseId);
        $admin   = Auth::user();

        $ok = EnrollmentService::rejectEnrollment($student, $course, $admin);

        if ($ok) {
            session()->flash('message', "Enrollment rejected: {$student->full_name} → {$course->code}");
        } else {
            session()->flash('error', 'Could not reject enrollment. It may no longer be pending.');
        }
    }

    public function render()
    {
        return view('livewire.admin.enrollment.index', [
            'enrollments' => $this->enrollments,
        ])->layout('components.layouts.app');
    }
}
