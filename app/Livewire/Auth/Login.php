<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    public function login()
    {
        $credentials = $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $this->remember)) {
            session()->regenerate();

            $user = Auth::user();
            $role = $user->role ? $user->role->name : null;

            if ($role === 'Admin') {
                return redirect()->intended(route('admin.dashboard'));
            } elseif ($role === 'Lecturer') {
                return redirect()->intended(route('lecturer.dashboard'));
            } elseif ($role === 'Student') {
                return redirect()->intended(route('student.dashboard'));
            }

            return redirect()->intended('/');
        }

        $this->addError('email', 'The provided credentials do not match our records.');
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('components.layouts.auth');
    }
}
