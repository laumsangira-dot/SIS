<?php

namespace App\Livewire\Admin\Students;

use Livewire\Component;

use App\Models\User;
use App\Models\Role;
use App\Models\Program;

class Create extends Component
{
    public $first_name;
    public $middle_name;
    public $last_name;
    public $email;
    public $phone;
    public $dob;
    public $program_id;
    public $admission_year;

    public function mount()
    {
        $this->admission_year = now()->year;
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'dob' => 'required|date',
            'program_id' => 'required|exists:programs,id',
            'admission_year' => 'required|integer|min:2000|max:' . (now()->year + 1),
        ];
    }

    public function save()
    {
        $this->validate();

        $studentRole = Role::where('name', 'Student')->firstOrFail();
        $program = Program::findOrFail($this->program_id);

        $yearCode = $this->admission_year;
        $latest = User::students()
            ->where('student_id_number', 'like', "ATC-{$yearCode}-%")
            ->orderBy('student_id_number', 'desc')
            ->first();

        $nextNum = 1;
        if ($latest && preg_match('/-(\d+)$/', $latest->student_id_number, $matches)) {
            $nextNum = ((int) $matches[1]) + 1;
        }
        $studentIdNumber = "ATC-{$yearCode}-" . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        $tempPassword = strtolower($studentIdNumber) . '@atc';

        User::create([
            'role_id' => $studentRole->id,
            'department_id' => $program->department_id,
            'program_id' => $this->program_id,
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'name' => trim("{$this->first_name} " . ($this->middle_name ? "{$this->middle_name} " : "") . $this->last_name),
            'email' => $this->email,
            'phone' => $this->phone,
            'dob' => $this->dob,
            'student_id_number' => $studentIdNumber,
            'admission_year' => $this->admission_year,
            'current_year' => 1,
            'current_semester' => 1,
            'status' => 'active',
            'password' => bcrypt($tempPassword),
        ]);

        session()->flash('message', "Student registered successfully! Student ID: {$studentIdNumber}. Temporary password: {$tempPassword}");

        return redirect()->route('admin.students.index');
    }

    public function render()
    {
        $programs = Program::orderBy('name')->get();
        return view('livewire.admin.students.create', [
            'programs' => $programs
        ])->layout('components.layouts.app');
    }
}
