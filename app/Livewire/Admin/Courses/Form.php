<?php

namespace App\Livewire\Admin\Courses;

use Livewire\Component;

class Form extends Component
{
    public function render()
    {
        return view('livewire.admin.courses.form')->layout('components.layouts.app');
    }
}
