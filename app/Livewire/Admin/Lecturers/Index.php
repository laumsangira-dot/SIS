<?php

namespace App\Livewire\Admin\Lecturers;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.lecturers.index')->layout('components.layouts.app');
    }
}
