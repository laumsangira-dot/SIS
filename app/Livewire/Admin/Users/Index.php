<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;

use App\Models\User;
use App\Models\Role;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $role_id = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'role_id' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRoleId()
    {
        $this->resetPage();
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            session()->flash('error', 'You cannot deactivate your own account.');
            return;
        }

        if ($user->status === 'suspended') {
            $user->status = $user->isStudent() ? 'enrolled' : 'active';
        } else {
            $user->status = 'suspended';
        }

        $user->save();
        session()->flash('message', 'User status updated successfully.');
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        $tempPassword = 'password123';
        
        $user->password = bcrypt($tempPassword);
        $user->save();

        session()->flash('message', "Password reset successfully for {$user->name}! Temporary password: {$tempPassword}");
    }

    public function render()
    {
        $query = User::with('role');

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('student_id_number', 'like', '%' . $this->search . '%')
                  ->orWhere('staff_id_number', 'like', '%' . $this->search . '%');
            });
        }

        if (!empty($this->role_id)) {
            $query->where('role_id', $this->role_id);
        }

        $users = $query->paginate(10);
        $roles = Role::all();

        return view('livewire.admin.users.index', [
            'users' => $users,
            'roles' => $roles,
        ])->layout('components.layouts.app');
    }
}
