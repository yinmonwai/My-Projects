<?php

namespace App\Livewire;

use App\Models\HomeFreequote as ModelsHomeFreequote;
use App\UpdateText;
use Livewire\Component;

class HomeFreequote extends Component
{
    use UpdateText;

    public $descriptionStatus = false;
    public $id;
    public $description = '';
    public $freequoteModalStatus = false;

    public function homeFreequote() {
        $freequote = ModelsHomeFreequote::first();
        return $freequote;
    }

    public function openEditModeDes($id) {
        $this->id = $id;
        $this->descriptionStatus = true;
        $this->description = $this->homeFreequote()->free_quote_description;
    }

    public function updateDescription() {
         $updateText = $this->description;
        $acceptModal = $this->homeFreequote();
        $columnName = 'free_quote_description';
        $this->updateText($updateText, $acceptModal, $columnName);
        $this->descriptionStatus = false;
    }

    public function openModal() {
        dd(true);
        $this->freequoteModalStatus = true;
    }

    public function render()
    {
        return view('livewire.home-freequote');
    }
}
