<?php

namespace App\Livewire\Admin\Students;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.students.index')->layout('components.layouts.app');
    }
}
