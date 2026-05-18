<?php

namespace App\Livewire\Student\Grades;

use Livewire\Component;

class Results extends Component
{
    public function render()
    {
        return view('livewire.student.grades.results')->layout('components.layouts.app');
    }
}
