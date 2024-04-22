<?php

namespace App\Livewire;

use Livewire\Component;

class SaveButton extends Component
{
    public function save() {
        $this->dispatch('save');
    }

    public function render()
    {
        return view('livewire.save-button');
    }
}
