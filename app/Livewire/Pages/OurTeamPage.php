<?php

namespace App\Livewire\Pages;

use App\Livewire\SuccessAlert;
use App\Models\OurTeam;
use App\Models\OurTeamMember;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class OurTeamPage extends Component
{
    use WithFileUploads;
    use UpdateImage;
    use WithPagination, WithoutUrlPagination;

    public $updateImageStatus = false;
    public $updateOurTeamIntroStatus = false;
    public $createImages;
    public $ceoImages;
    public $ceoName = '';
    public $ceoDescription = '';
    public $quote = '';
    public $createTeamMemberStatus = false;
    #[Validate('required')]
    public $createTeamMemberImages;
    #[Validate('required')]
    public $teamMemberName = '';
    #[Validate('required')]
    public $teamMemberPositions = '';
    #[Validate('required')]
    public $teamMemberPhone = '';
    #[Validate('required')]
    public $teamMemberMail = '';
    #[Validate('required')]
    public $teamMemberDesc = '';

    #[Computed]
    public function ourTeam() {
        $ourTeam = OurTeam::first();
        return $ourTeam;
    }

    #[Computed]
    public function ourTeamMembers() {
        $members = OurTeamMember::simplePaginate(6, pageName: 'ourteam-member-page');
        return $members;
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

    public function createTeamMemberModal() {
        $this->createTeamMemberStatus = true;
    }

    public function closeCreateTeamMemberModal() {
        $this->createTeamMemberStatus = false;
    }

    public function createTeamMemberImage() {
        $this->validate();

        if (isset($this->createTeamMemberImages)) {
            $hashName = uniqid() . $this->createTeamMemberImages->hashName();
            $this->createTeamMemberImages->storeAs('public/teamMember', $hashName);
        }

        OurTeamMember::create([
            'team_member_image_path' => 'teamMember/' . $hashName,
            'team_member_name' => $this->teamMemberName,
            'team_member_positions' => $this->teamMemberPositions,
            'team_member_description' => $this->teamMemberDesc,
            'team_member_phone' => $this->teamMemberPhone,
            'team_member_mail' => $this->teamMemberMail,
        ]);

        $this->reset('createTeamMemberImages', 'teamMemberName', 'teamMemberPositions', 'teamMemberDesc', 'teamMemberPhone', 'teamMemberMail');

        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function render()
    {
        // dd('our team page');
        return view('livewire.pages.our-team-page')->layout('components.layouts.app');
    }
}
