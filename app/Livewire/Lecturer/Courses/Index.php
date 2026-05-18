<?php

namespace App\Livewire\Lecturer\Courses;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.lecturer.courses.index')->layout('components.layouts.app');
    }
}
