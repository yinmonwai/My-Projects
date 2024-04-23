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

    public $partanersUpdateStatus = false;
    public $partanersCreateStatus = false;
    public $id;
    public $images = [];
    public $createImages;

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

    public function openModal() {
        $this->partanersUpdateStatus = true;
    }

    public function closeModal() {
        $this->partanersUpdateStatus = false;
    }

    public function update() {
        foreach ($this->images as $id => $image) {
            $this->id = $id;
            $newPhoto = $image;
            $oldPhoto = $this->homePartanersItem()->partaners_image_path;
            $imagePath = 'logoImages';
            $acceptModal = $this->homePartanersItem();
            $columnName = 'partaners_image_path';
            $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        }
        $this->reset('images');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function choosePhoto() {

    }

    public function createPartaners() {
        $this->partanersCreateStatus = true;
    }

    public function closeCreateModal() {
        $this->partanersCreateStatus = false;
    }

    public function save() {
        if (isset($this->createImages)) {
            $hashName = uniqid() . $this->createImages->hashName();
            $this->createImages->storeAs('public/logoImages', $hashName);
        }
        HomePartaner::create([
            'partaners_image_path' => 'logoImages/' . $hashName
        ]);
        $this->reset('createImages');
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function deletePartaners($id) {
        HomePartaner::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.home-partaners');
    }
}
