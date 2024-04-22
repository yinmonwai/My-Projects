<?php

namespace App\Livewire;

use App\Models\HomeFreequote as ModelsHomeFreequote;
use App\UpdateImage;
use App\UpdateText;
use Livewire\Component;
use Livewire\WithFileUploads;

class HomeFreequote extends Component
{
    use WithFileUploads;
    use UpdateImage;

    public $id;
    public $description = '';
    public $images;
    public $freequoteModalStatus = false;

    public function homeFreequote() {
        $freequote = ModelsHomeFreequote::first();
        return $freequote;
    }

    public function openModal() {
        $this->freequoteModalStatus = true;
        $this->description = $this->homeFreequote()->free_quote_description;
    }

    public function closeModal() {
        $this->freequoteModalStatus = false;
    }

    public function choosePhoto() {

    }

    public function save() {
        $newPhoto = $this->images;
        $oldPhoto = $this->homeFreequote()->free_quote_image_path;
        $imagePath = 'freequotes';
        $acceptModal = $this->homeFreequote();
        $columnName = 'free_quote_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $acceptModal->update([
            'free_quote_description' => $this->description
        ]);

        $this->reset('images');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function render()
    {
        return view('livewire.home-freequote');
    }
}
