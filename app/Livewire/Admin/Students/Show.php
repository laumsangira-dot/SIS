<?php

namespace App\Livewire\Admin\Students;

use Livewire\Component;

class Show extends Component
{
    public function render()
    {
        return view('livewire.admin.students.show')->layout('components.layouts.app');
    }
}
