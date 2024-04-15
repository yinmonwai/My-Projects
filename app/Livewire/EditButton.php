<?php

namespace App\Livewire;

use Livewire\Component;

class EditButton extends Component
{
    public function openSidebar()
    {
        $this->dispatch('openSidebar')->to(SideBar::class);
    }

    public function render()
    {
        return view('livewire.edit-button');
    }
}
