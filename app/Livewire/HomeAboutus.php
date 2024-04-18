<?php

namespace App\Livewire;

use App\Models\HomeAboutus as ModelsHomeAboutus;
use App\UpdateText;
use Livewire\Attributes\Computed;
use Livewire\Component;

class HomeAboutus extends Component
{
    use UpdateText;

    public $titleStatus = false;
    public $title = '';
    public $id;
    public $desStatus = false;
    public $description = '';

    public $iconsClass = [
        'fa-solid fa-user ',
        'fa-solid fa-bullseye',
        'fa-solid fa-chart-line'
    ];

    #[Computed]
    public function homeAboutus()
    {
        $homeAboutus = ModelsHomeAboutus::get();
        return $homeAboutus;
    }

    #[Computed]
    public function aboutusItem()
    {
        $homeAboutus = ModelsHomeAboutus::findOrFail($this->id);
        return $homeAboutus;
    }

    public function updateTitle()
    {
        $updateText = $this->title;
        $acceptModal = $this->aboutusItem();
        $columnName = 'aboutus_title';
        $this->updateText($updateText, $acceptModal, $columnName);
        $this->titleStatus = false;
    }


    public function openEditModeTitle($id)
    {
        $this->titleStatus = true;
        $this->id = $id;
        $this->title = $this->aboutusItem()->aboutus_title;
    }

    public function openEditModeDes($id)
    {
        $this->desStatus = true;
        $this->id = $id;
        $this->description = $this->aboutusItem()->aboutus_descrption;
    }

    public function updateDes()
    {
        $updateText = $this->description;
        $acceptModal = $this->aboutusItem();
        $columnName = 'aboutus_descrption';
        $this->updateText($updateText, $acceptModal, $columnName);
        $this->desStatus = false;
    }

    public function mount()
    {
    }

    public function render()
    {
        return view('livewire.home-aboutus');
    }
}
