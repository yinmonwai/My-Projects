<?php

namespace App\Livewire;

use App\Models\HomeCompanyObjective;
use App\Models\HomePageIntroduction;
use App\UpateImages;
use App\UpdateImage;
use App\UpdateImages;
use App\UpdateText;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class HomeIntroduction extends Component
{
    use WithFileUploads;
    use UpdateImage;
    use UpdateText;

    public $homeIntroSectionStatus = false;
    public $homeCompanySectionStatus = false;
    public $introMainImage;
    public $titleStatus = false;
    public $desStatus = false;
    public $title = '';
    public $description = '';
    public $homeObjectiveId;
    public $companyImg;
    public $companyObjectiveStatus = false;
    public $companyObjective = '';

    #[Computed]
    public function homepageIntroduction()
    {
        $intro = HomePageIntroduction::first();
        return $intro;
    }

    #[Computed]
    public function homepageObjective()
    {
        $obj = HomeCompanyObjective::get();
        return $obj;
    }

    #[Computed]
    public function companyObjectivesItem() {
        $obj = HomeCompanyObjective::findOrFail($this->homeObjectiveId);
        return $obj;
    }

    public function openModal()
    {
        $this->homeIntroSectionStatus = true;
    }

    public function closeModal()
    {
        $this->homeIntroSectionStatus = false;
    }

    public function choosePhoto()
    {
    }

    public function uploadImage()
    {
        $newPhoto = $this->introMainImage;
        $oldPhoto = $this->homepageIntroduction()->intro_main_image_path;
        $imagePath = 'companyIntroImages';
        $acceptModal = $this->homepageIntroduction();
        $columnName = 'intro_main_image_path';
        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $this->reset('introMainImage');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function openTitleStatus()
    {
        $this->titleStatus = true;
    }

    public function updateTitle()
    {
        $updateText = $this->title;
        $acceptModal = $this->homepageIntroduction();
        $columnName = 'intro_title';
        $this->updateText($updateText, $acceptModal, $columnName);
        $this->titleStatus = false;
    }

    public function openDes()
    {
        $this->desStatus = true;
    }

    public function updateDescription()
    {
        $updateText = $this->description;
        $acceptModal = $this->homepageIntroduction();
        $columnName = 'intro_description';
        $this->updateText($updateText, $acceptModal, $columnName);
        $this->desStatus = false;
    }

    public function uploadObjImg($id) {
        $this->homeCompanySectionStatus = true;
        $this->homeObjectiveId  = $id;
    }

    public function closeCompanyObjModal() {
        $this->homeCompanySectionStatus = false;
    }

    public function uploadObjectiveImg() {
        $newPhoto = $this->companyImg;
        $oldPhoto = $this->companyObjectivesItem()->company_obj_image_path;
        $imagePath = 'companyIntroImages';
        $acceptModal = $this->companyObjectivesItem();
        $columnName = 'company_obj_image_path';
        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $this->reset('companyImg');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function editCompanyObjective($id) {
        $this->companyObjectiveStatus = true;
        $this->homeObjectiveId  = $id;
        $this->companyObjective = $this->companyObjectivesItem()->company_objective;
    }

    public function updateCompanyObjective() {
        $updateText = $this->companyObjective;
        $acceptModal = $this->companyObjectivesItem();
        $columnName = 'company_objective';
        $this->updateText($updateText, $acceptModal, $columnName);
        $this->companyObjectiveStatus = false;
    }

    public function mount()
    {
        $this->title = $this->homepageIntroduction()->intro_title;
        $this->description = $this->homepageIntroduction()->intro_description;
    }

    public function render()
    {
        return view('livewire.home-introduction');
    }
}
