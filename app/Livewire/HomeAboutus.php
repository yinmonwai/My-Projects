<?php

namespace App\Livewire;

use App\Models\HomeAboutus as ModelsHomeAboutus;
use Livewire\Attributes\Computed;
use Livewire\Component;

class HomeAboutus extends Component
{
    public $iconsClass = [
        'fa-solid fa-user ',
        'fa-solid fa-bullseye',
        'fa-solid fa-chart-line'
    ];

    #[Computed]
    public function homeAboutus () {
        $homeAboutus = ModelsHomeAboutus::get();
        return $homeAboutus;
    }

    public function render()
    {
        return view('livewire.home-aboutus');
    }
}
