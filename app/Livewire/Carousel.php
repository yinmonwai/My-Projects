<?php

namespace App\Livewire;

use App\Models\BannerSection;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Carousel extends Component
{
    use WithFileUploads;
    use UpdateImage;

    public $buttonLabel = "Learn More";
    public $carouselStatus = false;
    public $id;
    public $images;

    #[Computed]
    public function carouselItems()
    {
        $items = BannerSection::get();
        return $items;
    }

       #[Computed]
    public function carouselItem()
    {
        $items = BannerSection::findOrFail($this->id);
        return $items;
    }

    public function openModal($id) {
        $this->id = $id;
        $this->carouselStatus = true;
    }

    public function uploadImage() {
        $newPhoto = $this->images;
        $oldPhoto = $this->carouselItem()->banner_image_path;
        $imagePath = 'bannerImages';
        $acceptModal = $this->carouselItem();
        $columnName = 'banner_image_path';
        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $this->reset('images');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function choosePhoto() {

    }

    public function closeModal() {
        $this->carouselStatus = false;
    }

    public function render()
    {
        return view('livewire.carousel');
    }
}
