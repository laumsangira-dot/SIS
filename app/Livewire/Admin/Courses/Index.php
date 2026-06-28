<?php

namespace App\Livewire\Admin\Courses;

use Livewire\Component;

use App\Models\Course;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function deleteCourse($id)
    {
        $course = Course::findOrFail($id);
        $course->users()->detach();
        $course->assessments()->delete();
        $course->attendances()->delete();
        $course->delete();

        session()->flash('message', 'Course deleted successfully.');
    }

    public function render()
    {
        $query = Course::with(['department', 'lecturer']);

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('code', 'like', '%' . $this->search . '%');
            });
        }

        $courses = $query->paginate(10);

        return view('livewire.admin.courses.index', [
            'courses' => $courses,
        ])->layout('components.layouts.app');
    }
}
