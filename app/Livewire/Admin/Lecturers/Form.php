<?php

namespace App\Livewire\Admin\Lecturers;

use Livewire\Component;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;

class Form extends Component
{
    public $lecturerId;
    public $isEdit = false;

    public $first_name;
    public $last_name;
    public $email;
    public $phone;
    public $department_id;

    public function mount($id = null)
    {
        if ($id) {
            $this->isEdit = true;
            $this->lecturerId = $id;
            $lecturer = User::lecturers()->findOrFail($id);

            $this->first_name = $lecturer->first_name;
            $this->last_name = $lecturer->last_name;
            $this->email = $lecturer->email;
            $this->phone = $lecturer->phone;
            $this->department_id = $lecturer->department_id;
        }
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . ($this->lecturerId ?? 'NULL'),
            'phone' => 'nullable|string|max:20',
            'department_id' => 'required|exists:departments,id',
        ];
    }

    public function save()
    {
        $this->validate();

        $lecturerRole = Role::where('name', 'Lecturer')->firstOrFail();

        if ($this->isEdit) {
            $lecturer = User::lecturers()->findOrFail($this->lecturerId);
            $lecturer->update([
                'department_id' => $this->department_id,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'name' => trim("{$this->first_name} {$this->last_name}"),
                'email' => $this->email,
                'phone' => $this->phone,
            ]);

            session()->flash('message', 'Lecturer profile updated successfully.');
        } else {
            $latest = User::lecturers()
                ->where('staff_id_number', 'like', 'ATC-STAFF-%')
                ->orderBy('staff_id_number', 'desc')
                ->first();

            $nextNum = 1;
            if ($latest && preg_match('/-(\d+)$/', $latest->staff_id_number, $matches)) {
                $nextNum = ((int) $matches[1]) + 1;
            }
            $staffIdNumber = "ATC-STAFF-" . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

            $tempPassword = strtolower($staffIdNumber) . '@atc';

            User::create([
                'role_id' => $lecturerRole->id,
                'department_id' => $this->department_id,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'name' => trim("{$this->first_name} {$this->last_name}"),
                'email' => $this->email,
                'phone' => $this->phone,
                'staff_id_number' => $staffIdNumber,
                'status' => 'active',
                'password' => bcrypt($tempPassword),
            ]);

            session()->flash('message', "Lecturer registered successfully! Staff ID: {$staffIdNumber}. Temporary password: {$tempPassword}");
        }

        return redirect()->route('admin.lecturers.index');
    }

    public function render()
    {
        $departments = Department::orderBy('name')->get();
        return view('livewire.admin.lecturers.form', [
            'departments' => $departments
        ])->layout('components.layouts.app');
    }
}
