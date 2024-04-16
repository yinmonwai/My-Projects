<?php

namespace App\Livewire;

use App\Models\HomeOurTeam as ModelsHomeOurTeam;
use Livewire\Attributes\Computed;
use Livewire\Component;

class HomeOurTeam extends Component
{
    #[Computed]
    public function homeOurTeam() {
        $homeOurTeam = ModelsHomeOurTeam::get();
        return $homeOurTeam;
    }

    public function render()
    {
        return view('livewire.home-our-team')->layout('components.layouts.app');
    }
}
