<?php

namespace App\Livewire;

use App\Models\HomeCompanyObjective;
use App\Models\HomePageIntroduction;
use App\UpateImages;
use App\UpdateImage;
use App\UpdateImages;
use App\UpdateText;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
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
    public $title = '';
    public $description = '';
    public $homeObjectiveId;
    public $companyImg;
    public $companyObjective = '';
    public $homeIntroTextStatus = false;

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

    public function ImageSave()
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

    public function openTextModal() {
        $this->homeIntroTextStatus = true;
    }

    public function closeTextModal() {
        $this->homeIntroTextStatus = false;
    }

    public function save () {
        $this->homepageIntroduction()->update([
            'intro_title' => $this->title,
            'intro_description' => $this->description,
        ]);
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function openObjModal($id) {
        $this->homeCompanySectionStatus = true;
        $this->homeObjectiveId  = $id;
        $this->companyObjective = $this->companyObjectivesItem()->company_objective;
    }

    public function closeCompanyObjModal()
    {
        $this->homeCompanySectionStatus = false;
    }

    public function saveCompanyObj()
    {
        $newPhoto = $this->companyImg;
        $oldPhoto = $this->companyObjectivesItem()->company_obj_image_path;
        $imagePath = 'companyIntroImages';
        $acceptModal = $this->companyObjectivesItem();
        $columnName = 'company_obj_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $acceptModal->update([
            'company_objective' => $this->companyObjective
        ]);

        $this->reset('companyImg');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function mount()
    {
        $this->title = $this->homepageIntroduction()?->intro_title;
        $this->description = $this->homepageIntroduction()?->intro_description;
    }

    public function render()
    {
        return view('livewire.home-introduction');
    }
}
