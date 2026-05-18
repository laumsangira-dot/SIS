<?php

namespace App\Livewire\Student\Grades;

use Livewire\Component;

class Overview extends Component
{
    public function render()
    {
        return view('livewire.student.grades.overview')->layout('components.layouts.app');
    }
}
