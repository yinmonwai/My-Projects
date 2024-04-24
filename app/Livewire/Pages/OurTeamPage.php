<?php

namespace App\Livewire\Pages;

use App\Livewire\SuccessAlert;
use App\Models\OurTeam;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class OurTeamPage extends Component
{
    use WithFileUploads;
    use UpdateImage;
    public $updateImageStatus = false;
    public $updateOurTeamIntroStatus = false;
    public $createImages;
    public $ceoImages;
    public $ceoName = '';
    public $ceoDescription = '';
    public $quote = '';

    #[Computed]
    public function ourTeam() {
        $ourTeam = OurTeam::first();
        return $ourTeam;
    }

    public function ourTeamModal() {
        $this->updateImageStatus = true;
    }

    public function closeOurTeamModal() {
        $this->updateImageStatus = false;
    }

    public function choosePhoto() {

    }

    public function updateImage() {
        $newPhoto = $this->createImages;
        $oldPhoto = $this->ourTeam()->main_image_path;
        $imagePath = 'ourTeamImages';
        $acceptModal = $this->ourTeam();
        $columnName = 'main_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function updateOurTeamIntroModal() {
        $this->updateOurTeamIntroStatus = true;
        $this->ceoName = $this->ourTeam()->ceo_name;
        $this->ceoDescription = $this->ourTeam()->ceo_description;
        $this->quote = $this->ourTeam()->quote;
    }

    public function closeUpdateOurTeamIntroModal() {
        $this->updateOurTeamIntroStatus = false;
    }

    public function updateCeoDetail() {
        $newPhoto = $this->ceoImages;
        $oldPhoto = $this->ourTeam()->ceo_image_path;
        $imagePath = 'ourTeamImages';
        $acceptModal = $this->ourTeam();
        $columnName = 'ceo_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $this->ourTeam()->update([
            'ceo_name' => $this->ceoName,
            'ceo_description' => $this->ceoDescription,
            'quote' => $this->quote,
        ]);

        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function render()
    {
        return view('livewire.pages.our-team-page')->layout('components.layouts.app');
    }
}
