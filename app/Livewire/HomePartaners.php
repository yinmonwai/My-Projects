<?php

namespace App\Livewire;

use App\Models\HomePartaner;
use Livewire\Attributes\Computed;
use Livewire\Component;

class HomePartaners extends Component
{
    #[Computed]
    public function homePartaners() {
        $homePartaners = HomePartaner::get();
        return $homePartaners;
    }

    public function render()
    {
        return view('livewire.home-partaners');
    }
}
