<?php

namespace App\Livewire\Admin\Lecturers;

use Livewire\Component;

class Form extends Component
{
    public function render()
    {
        return view('livewire.admin.lecturers.form')->layout('components.layouts.app');
    }
}
