<?php

namespace App\Livewire\Lecturer\Attendance;

use Livewire\Component;

class Overview extends Component
{
    public function render()
    {
        return view('livewire.lecturer.attendance.overview')->layout('components.layouts.app');
    }
}
