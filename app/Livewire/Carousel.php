<?php

namespace App\Livewire;

use App\Models\BannerSection;
use App\UpdateImage;
use App\UpdateText;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Carousel extends Component
{
    use WithFileUploads;
    use UpdateImage;
    use UpdateText;

    public $buttonLabel = "Learn More";
    public $carouselUpdateStatus = false;
    public $carouselCreateStatus = false;
    public $id;
    public $images;
    public $bannerDescription = '';
    public $createImages;
    public $createBannerDescription = '';
    
    public $showDeleteModal = false;
    public $deleteBannerId;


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

    public function openModal($id)
    {
        $this->id = $id;
        $this->carouselUpdateStatus = true;
        $this->bannerDescription = $this->carouselItem()->banner_description;
    }

    public function update()
    {
        $newPhoto = $this->images;
        $oldPhoto = $this->carouselItem()->banner_image_path;
        $imagePath = 'bannerImages';
        $acceptModal = $this->carouselItem();
        $columnName = 'banner_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $acceptModal->update([
            'banner_description' => $this->bannerDescription,
        ]);

        redirect()->route('page@home');
    }

    public function choosePhoto()
    {
    }

    public function closeModal()
    {
        $this->carouselUpdateStatus = false;
    }

    public function createBanner() {
        $this->carouselCreateStatus = true;
    }

    public function closeCreateModal() {
        $this->carouselCreateStatus = false;
    }

    public function save() {
        if ($this->createImages) {
            $this->createImages = Storage::disk('public')->put('bannerImages', $this->createImages);
        }

        BannerSection::create([
            'banner_image_path'  => $this->createImages,
            'banner_description' => $this->createBannerDescription,
        ]);
        redirect()->route('page@home');
    }
    public function deleteBanner($id) {
        BannerSection::findOrFail($id)->delete();
        redirect()->route('page@home');
    }
    public function render()
    {
        return view('livewire.carousel')->layout('components.layouts0.app');
    }
}
