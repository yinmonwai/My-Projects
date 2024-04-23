<?php

namespace App\Livewire\Pages;

use App\Livewire\SuccessAlert;
use App\Models\PartanersAndAssociations;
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

    #[Computed]
    public function partanersAndAssociates() {
        $partaners = PartanersAndAssociations::first();
        return $partaners;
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


    public function render()
    {
        return view('livewire.pages.partaners');
    }
}
