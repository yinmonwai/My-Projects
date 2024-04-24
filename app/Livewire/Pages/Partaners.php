<?php

namespace App\Livewire\Pages;

use App\Livewire\SuccessAlert;
use App\Models\PartanersAndAssociations;
use App\Models\PartanersCompanyDetail;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class Partaners extends Component
{
    use WithFileUploads;
    use UpdateImage;

    public $updateImageStatus = false;
    public $createImages;
    public $updateDesStatus = false;
    public $description = '';
    public $createCompanyDetailStatus = false;
    public $createCompanyDetailImage;
    public $partanerCompanyName = '';
    public $partanerCompanyDesc = '';
    public $ceoName = '';
    public $partanerCeoDesc = '';
    public $updateCompanyDetailStatus = false;
    public $id;

    #[Computed]
    public function partanersAndAssociates() {
        $partaners = PartanersAndAssociations::first();
        return $partaners;
    }

    #[Computed]
    public function partanersCompanyDetail() {
        $detail = PartanersCompanyDetail::get();
        return $detail;
    }


    #[Computed]
    public function partanersCompanyDetailItem()
    {
        $detail = PartanersCompanyDetail::findOrFail($this->id);
        return $detail;
    }

    public function updateImageModal() {
        $this->updateImageStatus = true;
    }

    public function closeUpdateImageModal() {
        $this->updateImageStatus = false;
    }

    public function choosePhoto() {

    }

    public function updateImage() {
        $newPhoto = $this->createImages;
        $oldPhoto = $this->partanersAndAssociates()->main_image_path;
        $imagePath = 'partanersAndAssociates';
        $acceptModal = $this->partanersAndAssociates();
        $columnName = 'main_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $this->reset('createImages');
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function updateDesModal() {
        $this->updateDesStatus = true;
        $this->description = $this->partanersAndAssociates()->partaners_description;
    }

    public function closeUpdateDesModal() {
        $this->updateDesStatus = false;
    }

    public function updateDes() {
        $this->partanersAndAssociates()->update([
            'partaners_description' => $this->description
        ]);
        $this->reset('description');
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function createCompanyDetail() {
        $this->createCompanyDetailStatus = true;
    }

    public function closeCreateCompanyDetail() {
        $this->createCompanyDetailStatus = false;
    }

    public function createDetail() {
        if (isset($this->createCompanyDetailImage)) {
            $hashName = uniqid() . $this->createCompanyDetailImage->hashName();
            $this->createCompanyDetailImage->storeAs('public/partanersCompanyDetail', $hashName);
        }

        PartanersCompanyDetail::create([
            'ceo_image_path'  => 'partanersCompanyDetail/' . $hashName,
            'partaners_company_name' => $this->partanerCompanyName,
            'partaners_company_description' => $this->partanerCompanyDesc,
            'ceo_name' => $this->ceoName,
            'ceo_description' => $this->partanerCeoDesc,
        ]);
        $this->reset('createCompanyDetailImage', 'partanerCompanyName', 'partanerCompanyDesc', 'ceoName', 'partanerCeoDesc');
        $this->dispatch('createSuccess')->to(SuccessAlert::class);

    }

    public function updateDetailModal($id) {
        $this->id = $id;
        $this->updateCompanyDetailStatus = true;
        $this->partanerCompanyName = $this->partanersCompanyDetailItem()->partaners_company_name;
        $this->partanerCompanyDesc = $this->partanersCompanyDetailItem()->partaners_company_description;
        $this->ceoName = $this->partanersCompanyDetailItem()->ceo_name;
        $this->partanerCeoDesc = $this->partanersCompanyDetailItem()->ceo_description;
    }

    public function closeUpdateDetailModal() {
        $this->updateCompanyDetailStatus = false;
    }

    public function updateDetail() {
        $newPhoto = $this->createCompanyDetailImage;
        $oldPhoto = $this->partanersCompanyDetailItem()->main_image_path;
        $imagePath = 'partanersCompanyDetail';
        $acceptModal = $this->partanersCompanyDetailItem();
        $columnName = 'ceo_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $this->partanersCompanyDetailItem()->update([
            'partaners_company_name' => $this->partanerCompanyName,
            'partaners_company_description' => $this->partanerCompanyDesc,
            'ceo_name' => $this->ceoName,
            'ceo_description' => $this->partanerCeoDesc,
        ]);
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function deleteDetail($id) {
        $this->id = $id;
        $this->partanersCompanyDetailItem()->delete();
    }

    public function render()
    {
        return view('livewire.pages.partaners');
    }
}
