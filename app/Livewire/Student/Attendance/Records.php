<?php

namespace App\Livewire\Student\Attendance;

use Livewire\Component;

class Records extends Component
{
    public function render()
    {
        return view('livewire.student.attendance.records')->layout('components.layouts.app');
    }
}
