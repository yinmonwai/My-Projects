<?php

namespace App\Livewire;

use App\Models\HomeFreequote as ModelsHomeFreequote;
use Livewire\Component;

class HomeFreequote extends Component
{
    public function homeFreequote() {
        $freequote = ModelsHomeFreequote::first();
        return $freequote;
    }

    public function render()
    {
        return view('livewire.home-freequote');
    }
}
