<?php

namespace App\Livewire\Admin\Students;

use Livewire\Component;

use App\Models\User;
use App\Models\Program;

class Edit extends Component
{
    public $studentId;
    public $first_name;
    public $middle_name;
    public $last_name;
    public $email;
    public $phone;
    public $dob;
    public $program_id;
    public $admission_year;
    public $current_year;
    public $current_semester;
    public $status;

    public function mount($id)
    {
        $this->studentId = $id;
        $student = User::students()->findOrFail($id);

        $this->first_name = $student->first_name;
        $this->middle_name = $student->middle_name;
        $this->last_name = $student->last_name;
        $this->email = $student->email;
        $this->phone = $student->phone;
        $this->dob = $student->dob;
        $this->program_id = $student->program_id;
        $this->admission_year = $student->admission_year;
        $this->current_year = $student->current_year;
        $this->current_semester = $student->current_semester;
        $this->status = $student->status;
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->studentId,
            'phone' => 'nullable|string|max:20',
            'dob' => 'required|date',
            'program_id' => 'required|exists:programs,id',
            'admission_year' => 'required|integer|min:2000|max:' . (now()->year + 1),
            'current_year' => 'required|integer|min:1|max:6',
            'current_semester' => 'required|integer|min:1|max:2',
            'status' => 'required|in:active,enrolled,suspended,graduated,withdrawn',
        ];
    }

    public function update()
    {
        $this->validate();

        $student = User::students()->findOrFail($this->studentId);
        $program = Program::findOrFail($this->program_id);

        $student->update([
            'department_id' => $program->department_id,
            'program_id' => $this->program_id,
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'name' => trim("{$this->first_name} " . ($this->middle_name ? "{$this->middle_name} " : "") . $this->last_name),
            'email' => $this->email,
            'phone' => $this->phone,
            'dob' => $this->dob,
            'admission_year' => $this->admission_year,
            'current_year' => $this->current_year,
            'current_semester' => $this->current_semester,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Student profile updated successfully.');

        return redirect()->route('admin.students.index');
    }

    public function render()
    {
        $programs = Program::orderBy('name')->get();
        return view('livewire.admin.students.edit', [
            'programs' => $programs,
        ])->layout('components.layouts.app');
    }
}
