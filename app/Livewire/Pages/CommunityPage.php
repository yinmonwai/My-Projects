<?php

namespace App\Livewire\Pages;

use App\Livewire\SuccessAlert;
use App\Models\Community;
use App\Models\CommunityGallery;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class CommunityPage extends Component
{
    use WithFileUploads;
    use UpdateImage;

    public $communityImageStatus = false;
    public $createImages;
    public $updateCommunityIntroStatus = false;
    public $introImages;
    public $communityTitle = '';
    public $communityDesc = '';
    public $communityGalleryStatus = false;
    public $createGalleryImages;
    public $id;
    public $communityGalleryUpdateStatus = false;
    public $updateGalleryImage;

    #[Computed]
    public function community()
    {
        $community = Community::first();
        return $community;
    }

    #[Computed]
    public function communityGalleries()
    {
        $gallery = CommunityGallery::get();
        return $gallery;
    }

    #[Computed]
    public function communityGalleryItem()
    {
        $gallery = CommunityGallery::findOrFail($this->id);
        return $gallery;
    }

    public function updateMainImageModal()
    {
        $this->communityImageStatus = true;
    }

    public function closeUpdateMainImageModal()
    {
        $this->communityImageStatus = false;
    }

    public function choosePhoto()
    {
    }

    public function updateImage()
    {
        $newPhoto = $this->createImages;
        $oldPhoto = $this->community()->main_image_path;
        $imagePath = 'communityImages';
        $acceptModal = $this->community();
        $columnName = 'main_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $this->reset('createImages');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function updateCommunityIntroModal()
    {
        $this->updateCommunityIntroStatus = true;
        $this->communityTitle = $this->community()->community_title;
        $this->communityDesc = $this->community()->community_description;
    }

    public function closeCommunityIntroModal()
    {
        $this->updateCommunityIntroStatus = false;
    }

    public function updateCommunityIntro()
    {
        $newPhoto = $this->introImages;
        $oldPhoto = $this->community()->intro_image_path;
        $imagePath = 'communityImages';
        $acceptModal = $this->community();
        $columnName = 'intro_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $this->community()->update([
            'community_title' => $this->communityTitle,
            'community_description' => $this->communityDesc,
        ]);
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function createCommunityGalleryModal()
    {
        $this->communityGalleryStatus = true;
    }

    public function closeCreateCommunityGallery()
    {
        $this->communityGalleryStatus = false;
    }

    public function createGallery()
    {
        if (isset($this->createGalleryImages)) {
            $hashName = uniqid() . $this->createGalleryImages->hashName();
            $this->createGalleryImages->storeAs('public/communityGallery', $hashName);
        }

        CommunityGallery::create([
            'community_gallery_image_path'  => 'communityGallery/' . $hashName,
        ]);
        $this->reset('createGalleryImages');
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function updateCommunityGalleryModal($id) {
        $this->id = $id;
        $this->communityGalleryUpdateStatus = true;
    }

    public function closeCommunityGalleryModal() {
        $this->communityGalleryUpdateStatus = false;
    }

    public function updateGallery() {
        $newPhoto = $this->updateGalleryImage;
        $oldPhoto = $this->communityGalleryItem()->community_gallery_image_path;
        $imagePath = 'communityGallery';
        $acceptModal = $this->communityGalleryItem();
        $columnName = 'community_gallery_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $this->reset('createImages');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function deleteGalleryImage($id) {
        $this->id = $id;
        $this->communityGalleryItem()->delete();
    }

    public function render()
    {
        return view('livewire.pages.community-page');
    }
}
