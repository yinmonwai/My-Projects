<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;
use App\Models\BannerSection;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Storage;

class SideBar extends Component
{
    use WithFileUploads;

    #[Validate(['photos.*' => 'image|max:2048'])]
    public $photos = [];
    public $bannerInformation = [];
    public $sidebarStatus = false;

    #[Computed]
    public function carouselItems()
    {
        $items = BannerSection::get();
        return $items;
    }

    public function choosePhoto()
    {
    }

    public function updateBanner()
    {
        foreach ($this->photos as $key => $photo) {
            $bannerSection = BannerSection::where('id', $key)->first();
            $oldFilename = $bannerSection->banner_image_path;
            $fileName = uniqid() . $photo->hashName();

            if (Storage::exists('public/' . $oldFilename)) {
                Storage::delete('public/' . $oldFilename);
            } 

            $photo->storeAs('public/bannerImages', $fileName);
            BannerSection::where('id', $key)->update([
                'banner_image_path' => 'bannerImages/' . $fileName,
            ]);
        }

        foreach ($this->bannerInformation as $key => $value) {
            BannerSection::where('id', $key)->update([
                'banner_description' => $value
            ]);
        }

        $this->reset('photos');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function closeSidebar() {
        $this->sidebarStatus = false;
    }

    #[On('openSidebar')]
    public function getOpenSidebar () {
        // dd('true');
        $this->sidebarStatus = true;
    }

    public function mount()
    {
        $carouselItems = $this->carouselItems();
        foreach ($carouselItems as $key => $item) {
            $this->bannerInformation[$item->id] = $item->banner_description;
        }
    }

    public function render()
    {
        return view('livewire.side-bar');
    }
}
