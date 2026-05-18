<?php

namespace App\Livewire\Lecturer\Attendance;

use Livewire\Component;

class History extends Component
{
    public function render()
    {
        return view('livewire.lecturer.attendance.history')->layout('components.layouts.app');
    }
}
