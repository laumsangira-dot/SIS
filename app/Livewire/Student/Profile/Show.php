<?php

namespace App\Livewire\Student\Profile;

use Livewire\Component;

class Show extends Component
{
    public function render()
    {
        return view('livewire.student.profile.show')->layout('components.layouts.app');
    }
}
