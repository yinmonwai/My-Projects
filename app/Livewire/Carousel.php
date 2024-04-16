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
        // dd($items->toArray());
        return $items;
    }

    public function render()
    {
        return view('livewire.carousel');
    }
}
