<?php

namespace App\Livewire\Pages;

use App\Livewire\SuccessAlert;
use App\Models\Aboutus;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class AboutusPage extends Component
{
    use WithFileUploads;
    use UpdateImage;

    public $aboutusMainImageUpdateStatus = false;
    public $updateHistoryStatus = false;
    public $createImages;
    public $historyImages;
    public $companyHistory = '';
    public $title1 = '';
    public $des1 = '';
    public $title2 = '';
    public $des2 = '';
    public $title3 = '';
    public $des3 = '';
    public $mission1Status = false;
    public $mission2Status = false;
    public $mission3Status = false;

    #[Computed]
    public function aboutus()
    {
        $aboutusData = Aboutus::first();
        return $aboutusData;
    }

    public function choosePhoto()
    {
    }

    public function updateImageModal()
    {
        $this->aboutusMainImageUpdateStatus = true;
    }

    public function closeUpdateImageModal()
    {
        $this->aboutusMainImageUpdateStatus = false;
    }

    public function updateImage()
    {
        $newPhoto = $this->createImages;
        $oldPhoto = $this->aboutus()->main_image_path;
        $imagePath = 'aboutusImages';
        $acceptModal = $this->aboutus();
        $columnName = 'main_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $this->reset('createImages');
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }


    public function updateHistoryModal() {
        $this->updateHistoryStatus = true;
    }

    public function closeUpdateHistoryModal() {
        $this->updateHistoryStatus = false;
    }

    public function updateCompanyHistory() {
        $newPhoto = $this->historyImages;
        $oldPhoto = $this->aboutus()->intro_image_path;
        $imagePath = 'aboutusImages';
        $acceptModal = $this->aboutus();
        $columnName = 'intro_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $this->aboutus()->update([
            'company_history_description' => $this->companyHistory,
        ]);

        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function firstMissionModal() {
        $this->mission1Status = true;
        $this->title1 = $this->aboutus()->title_1;
        $this->des1 = $this->aboutus()->description_1;
    }

    public function closeFirstMissionModal() {
        $this->mission1Status = false;
    }

    public function mission1Save() {
        $this->aboutus()->update([
            'title_1'       => $this->title1,
            'description_1' => $this->des1,
        ]);
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function secondMissionModal()
    {
        $this->mission2Status = true;
        $this->title2 = $this->aboutus()->title_2;
        $this->des2 = $this->aboutus()->description_2;
    }

    public function closeSecondMissionModal()
    {
        $this->mission2Status = false;
    }

    public function mission2Save()
    {
        $this->aboutus()->update([
            'title_2'       => $this->title2,
            'description_2' => $this->des2,
        ]);
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function thirdMissionModal()
    {
        $this->mission3Status = true;
        $this->title3 = $this->aboutus()->title_3;
        $this->des3 = $this->aboutus()->description_3;
    }

    public function closeThirdMissionModal()
    {
        $this->mission3Status = false;
    }

    public function mission3Save()
    {
        $this->aboutus()->update([
            'title_3'       => $this->title3,
            'description_3' => $this->des3,
        ]);
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function render()
    {
        return view('livewire.pages.aboutus-page')->layout('components.layouts.app');
    }
}
