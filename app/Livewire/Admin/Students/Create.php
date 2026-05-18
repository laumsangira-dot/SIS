<?php

namespace App\Livewire\Admin\Students;

use Livewire\Component;

class Create extends Component
{
    public function render()
    {
        return view('livewire.admin.students.create')->layout('components.layouts.app');
    }
}
