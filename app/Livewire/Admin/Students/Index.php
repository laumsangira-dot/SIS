<?php

namespace App\Livewire\Admin\Students;

use Livewire\Component;

use App\Models\User;
use App\Models\Department;
use App\Services\GradeService;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $department_id = '';
    public $status = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'department_id' => ['except' => ''],
        'status' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingDepartmentId()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function deleteStudent($id)
    {
        $student = User::students()->findOrFail($id);
        $student->courses()->detach();
        $student->assessments()->delete();
        $student->attendances()->delete();
        $student->delete();

        session()->flash('message', 'Student deleted successfully.');
    }

    public function exportCsv()
    {
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=students.csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $students = User::students()->with(['department', 'program'])->get();

        $callback = function() use($students) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Email', 'Department', 'Program', 'Status']);

            foreach ($students as $student) {
                fputcsv($file, [
                    $student->student_id_number,
                    $student->full_name,
                    $student->email,
                    $student->department?->name ?? 'N/A',
                    $student->program?->name ?? 'N/A',
                    $student->status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function render()
    {
        $query = User::students()
            ->with(['department', 'program', 'assessments.course']);

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('first_name', 'like', '%' . $this->search . '%')
                  ->orWhere('last_name', 'like', '%' . $this->search . '%')
                  ->orWhere('middle_name', 'like', '%' . $this->search . '%')
                  ->orWhere('student_id_number', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        if (!empty($this->department_id)) {
            $query->where('department_id', $this->department_id);
        }

        if (!empty($this->status)) {
            $query->where('status', $this->status);
        }

        $students = $query->paginate(10);

        // Add GPA dynamically
        $students->getCollection()->transform(function ($student) {
            $student->gpa = GradeService::getCumulativeGPA($student);
            return $student;
        });

        $departments = Department::orderBy('name')->get();

        return view('livewire.admin.students.index', [
            'students' => $students,
            'departments' => $departments,
        ])->layout('components.layouts.app');
    }
}
