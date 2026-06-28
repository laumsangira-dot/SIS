<?php

namespace App\Livewire\Admin\Reports;

use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Department;
use App\Models\User;
use App\Services\GradeService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    public $academic_year;
    public $semester = '';
    public $department_id = '';

    public function mount()
    {
        $this->academic_year = now()->year . '/' . (now()->year + 1);
    }

    public function getDepartmentsProperty()
    {
        return Department::orderBy('name')->get();
    }

    public function getSummaryProperty()
    {
        $studentCount = User::students()->count();

        $assessmentQuery = Assessment::query();
        if ($this->academic_year) {
            $assessmentQuery->where('academic_year', $this->academic_year);
        }
        if ($this->semester) {
            $assessmentQuery->where('semester', $this->semester);
        }

        $assessments = $assessmentQuery->with('course')->get();
        $avgGpa = 0;

        if ($assessments->isNotEmpty()) {
            $avgGpa = GradeService::calculateGPA($assessments);
        }

        $attendanceQuery = Attendance::query();
        $total = $attendanceQuery->count();
        $present = (clone $attendanceQuery)->where('status', 'present')->count();
        $attendanceRate = $total > 0 ? round(($present / $total) * 100, 1) : 0;

        $lecturerCount = User::lecturers()->count();
        $courseCount   = Course::count();

        return compact('studentCount', 'avgGpa', 'attendanceRate', 'lecturerCount', 'courseCount');
    }

    public function downloadReport(string $type)
    {
        // Delegate to backend PDF/CSV generation
        $params = http_build_query([
            'type'          => $type,
            'academic_year' => $this->academic_year,
            'semester'      => $this->semester,
            'department_id' => $this->department_id,
        ]);

        return redirect('/admin/reports/download?' . $params);
    }

    public function render()
    {
        return view('livewire.admin.reports.index', [
            'departments' => $this->departments,
            'summary'     => $this->summary,
        ])->layout('components.layouts.app');
    }
}
