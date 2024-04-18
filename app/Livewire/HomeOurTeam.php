<?php

namespace App\Livewire;

use App\Models\HomeOurTeam as ModelsHomeOurTeam;
use App\UpateImages;
use App\UpdateImage;
use App\UpdateImages;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class HomeOurTeam extends Component
{
    use WithFileUploads;
    use UpdateImage;

    public $id;
    public $images;
    public $ourTeamStatus = false;
    public $ourTeamDesStatus = false;
    public $description = '';

    #[Computed]
    public function homeOurTeam() {
        $homeOurTeam = ModelsHomeOurTeam::get();
        return $homeOurTeam;
    }

    #[Computed]
    public function ourteamItem() {
        $homeOurteam = ModelsHomeOurTeam::findOrFail($this->id);
        return $homeOurteam;
    }

    public function openModal($id) {
        $this->id = $id;
        $this->ourTeamStatus = true;
    }

    public function closeModal() {
        $this->ourTeamStatus = false;
    }

    public function choosePhoto() {

    }

    public function uploadImage() {
        $newPhoto = $this->images;
        $oldPhoto = $this->ourteamItem()->our_team_img_path;
        $imagePath = 'ourTeamImages';
        $acceptModal = $this->ourteamItem();
        $columnName = 'our_team_img_path';
        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $this->reset('images');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function openEditModeDes() {
        $this->ourTeamDesStatus = true;
        $this->description = $this->homeOurTeam()[0]->our_team_description;
    }

    public function updateDes() {
        ModelsHomeOurTeam::query()->update([
            'our_team_description' => $this->description,
        ]);
        $this->ourTeamDesStatus = false;
    }

    public function render()
    {
        return view('livewire.home-our-team')->layout('components.layouts.app');
    }
}
