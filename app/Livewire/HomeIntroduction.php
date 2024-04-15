<?php

namespace App\Livewire;

use App\Models\HomeCompanyObjective;
use App\Models\HomePageIntroduction;
use Livewire\Attributes\Computed;
use Livewire\Component;

class HomeIntroduction extends Component
{
    #[Computed]
    public function homepageIntroduction () {
        $intro = HomePageIntroduction::first();
        return $intro;
    }

    #[Computed]
    public function homepageObjective () {
        $obj = HomeCompanyObjective::get();
        return $obj;
    }

    public function render()
    {
        return view('livewire.home-introduction');
    }
}
