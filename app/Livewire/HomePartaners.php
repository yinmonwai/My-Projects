<?php

namespace App\Livewire;

use App\Models\HomePartaner;
use App\UpateImages;
use App\UpdateImage;
use App\UpdateImages;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class HomePartaners extends Component
{
    use WithFileUploads;
    use UpdateImage;

    public $partanersStatus = false;
    public $id;
    public $images;

    #[Computed]
    public function homePartaners() {
        $homePartaners = HomePartaner::get();
        return $homePartaners;
    }

    #[Computed]
    public function homePartanersItem() {
        $homePartaner = HomePartaner::findOrFail($this->id);
        return $homePartaner;
    }

    public function openModal($id) {
        $this->id = $id;
        $this->partanersStatus = true;
    }

    public function closeModal() {
        $this->partanersStatus = false;
    }

    public function uploadImage() {
        $newPhoto = $this->images;
        $oldPhoto = $this->homePartanersItem()->partaners_image_path;
        $imagePath = 'logoImages';
        $acceptModal = $this->homePartanersItem();
        $columnName = 'partaners_image_path';
        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $this->reset('images');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function choosePhoto() {

    }

    public function render()
    {
        return view('livewire.home-partaners');
    }
}
