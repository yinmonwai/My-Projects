<?php

namespace App\Livewire;

use Livewire\Component;

class Button extends Component
{
    public $label;

    public function mount($label) {
        $this->label = $label;
    }

    public function render()
    {
        return view('livewire.button');
    }
}
