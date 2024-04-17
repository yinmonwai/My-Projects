<?php

namespace App\Livewire;

use App\Models\BannerSection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Carousel extends Component
{
    public $buttonLabel = "Learn More";

    #[Computed]
    public function carouselItems()
    {
        $items = BannerSection::get();
        return $items;
    }

    public function carouselItem($id) {
        $this->dispatch('testing');
    }


    public function render()
    {
        return view('livewire.carousel');
    }
}
