<?php

namespace App\Livewire\Admin\Lecturers;

use Livewire\Component;

use App\Models\User;
use App\Models\Department;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $department_id = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'department_id' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingDepartmentId()
    {
        $this->resetPage();
    }

    public function deleteLecturer($id)
    {
        $lecturer = User::lecturers()->findOrFail($id);
        \App\Models\Course::where('lecturer_id', $lecturer->id)->update(['lecturer_id' => null]);
        $lecturer->delete();

        session()->flash('message', 'Lecturer deleted successfully.');
    }

    public function render()
    {
        $query = User::lecturers()->with(['department', 'courses']);

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('first_name', 'like', '%' . $this->search . '%')
                  ->orWhere('last_name', 'like', '%' . $this->search . '%')
                  ->orWhere('staff_id_number', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        if (!empty($this->department_id)) {
            $query->where('department_id', $this->department_id);
        }

        $lecturers = $query->paginate(10);
        $departments = Department::orderBy('name')->get();

        return view('livewire.admin.lecturers.index', [
            'lecturers' => $lecturers,
            'departments' => $departments
        ])->layout('components.layouts.app');
    }
}
