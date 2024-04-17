<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class EditSidebar extends Component
{
    public $sidebarStatus = false;
    public $carouselId;

    #[On('testing')]
    public function getCarousel() {
        dd('hello');
    }

    public function render()
    {
        return view('livewire.edit-sidebar');
    }
}
