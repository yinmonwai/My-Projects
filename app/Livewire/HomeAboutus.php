<?php

namespace App\Livewire;

use App\Models\HomeAboutus as ModelsHomeAboutus;
use App\UpdateText;
use Livewire\Attributes\Computed;
use Livewire\Component;

class HomeAboutus extends Component
{
    // use UpdateText;

    // public $id;
    // public $title = '';
    // public $description = '';
    // public $homeAboutusStatus = false;

    // public $iconsClass = [
    //     'fa-solid fa-user ',
    //     'fa-solid fa-bullseye',
    //     'fa-solid fa-chart-line'
    // ];

    // #[Computed]
    // public function homeAboutus()
    // {
    //     $homeAboutus = ModelsHomeAboutus::get();
    //     return $homeAboutus;
    // }

    // #[Computed]
    // public function aboutusItem()
    // {
    //     $homeAboutus = ModelsHomeAboutus::findOrFail($this->id);
    //     return $homeAboutus;
    // }

    // public function openModal($id) {
    //     $this->id = $id;
    //     $this->homeAboutusStatus = true;
    //     $this->title = $this->aboutusItem()->aboutus_title;
    //     $this->description = $this->aboutusItem()->aboutus_descrption;
    // }

    // public function closeModal() {
    //     $this->homeAboutusStatus = false;
    // }

    // public function save() {
    //     $this->aboutusItem()->update([
    //         'aboutus_title' => $this->title,
    //         'aboutus_descrption' => $this->description,
    //     ]);
    //     $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    // }

    public function render()
    {
        return view('livewire.home-aboutus');
    }
}
