<?php

namespace App\Livewire\Auth;

use Livewire\Component;

class ForgotPassword extends Component
{
    public $email;
    public $message;

    public function sendResetLink()
    {
        $this->validate([
            'email' => 'required|email',
        ]);

        $this->message = 'Password reset via email is disabled. Please contact the system administrator to reset your password.';
    }

    public function render()
    {
        return view('livewire.auth.forgot-password')->layout('components.layouts.auth');
    }
}
