<?php

namespace App\Livewire;

use App\Models\HomePageIntroduction;
use App\UpdateImage;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Models\BannerSection;
use App\Models\HomeCompanyObjective;
use App\UpateImages;
use App\UpdateImages;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Storage;

class SideBar extends Component
{
    use WithFileUploads;
    use UpdateImage;

    #[Validate(['photos.*' => 'image|max:2048'])]
    public $photos = [];
    public $bannerInformation = [];
    public $sidebarStatus = false;
    #[Validate(['introMainPhoto' => 'image|max:2048'])]
    public $introMainPhoto;
    public $introTitle = '';
    public $introDescription = '';
    #[Validate(['objectivePhotos.*' => 'image|max:2048'])]
    public $objectivePhotos = [];
    public $objectivesDes = [];

    #[Computed]
    public function carouselItems()
    {
        $items = BannerSection::get();
        return $items;
    }

    #[Computed]
    public function homeIntro()
    {
        $intro = HomePageIntroduction::first();
        return $intro;
    }

    #[Computed]
    public function companyObjective()
    {
        $obj = HomeCompanyObjective::get();
        return $obj;
    }

    public function choosePhoto()
    {
    }

    // update banner
    public function updateBanner()
    {
        foreach ($this->photos as $key => $photo) {
            $bannerSection = BannerSection::where('id', $key)->first();
            $oldFilename = $bannerSection->banner_image_path;
            $imagePath = 'bannerImages';
            $columnName = 'banner_image_path';

            $this->updateMultiImage($photo, $oldFilename, $imagePath, $bannerSection, $columnName);
        }

        foreach ($this->bannerInformation as $key => $value) {
            BannerSection::where('id', $key)->update([
                'banner_description' => $value
            ]);
        }

        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function closeSidebar()
    {
        $this->sidebarStatus = false;
    }

    #[On('openSidebar')]
    public function getOpenSidebar()
    {
        $this->sidebarStatus = true;
    }

    // update intro main image
    public function chooseIntroMainImage()
    {
    }

    public function updateIntro()
    {
        $homePageIntro = HomePageIntroduction::first();
        $oldFilename = $homePageIntro->intro_main_image_path;
        $imagePath = 'companyIntroImages';
        $columnName = 'intro_main_image_path';

        $this->updateSingleImage($this->introMainPhoto, $oldFilename, $imagePath, $homePageIntro, $columnName);

        $homePageIntro->update([
            'intro_title' => $this->introTitle,
            'intro_description' => $this->introDescription,
        ]);

        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    // update company objective
    public function chooseObjectivePhoto()
    {
    }

    public function updateObjective()
    {
        foreach ($this->objectivePhotos as $key => $photo) {
            $objectivePhotos = HomeCompanyObjective::where('id', $key)->first();
            $oldFilename = $objectivePhotos->company_obj_image_path;
            $imagePath = 'companyIntroImages';
            $columnName = 'company_obj_image_path';

            $this->updateMultiImage($photo, $oldFilename, $imagePath, $objectivePhotos, $columnName);
        }

        foreach ($this->objectivesDes as $key => $value) {
            HomeCompanyObjective::where('id', $key)->update([
                'company_objective' => $value
            ]);
        }
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function mount()
    {
        $carouselItems = $this->carouselItems();
        $homePageIntro = $this->homeIntro();
        $companyObjective = $this->companyObjective();

        foreach ($carouselItems as $key => $item) {

            $this->bannerInformation[$item->id] = $item->banner_description;
        }

        $this->introTitle = $homePageIntro?->intro_title;
        $this->introDescription = $homePageIntro?->intro_description;

        foreach ($companyObjective as $key => $item) {
            $this->objectivesDes[$item->id] = $item->company_objective;
        }
    }

    public function render()
    {
        return view('livewire.side-bar');
    }
}
