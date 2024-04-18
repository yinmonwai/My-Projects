<?php

namespace App\Livewire;

use App\Models\ClientsReview as ModelsClientsReview;
use App\UpateImages;
use App\UpdateImage;
use App\UpdateImages;
use App\UpdateText;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class ClientsReview extends Component
{
    use WithFileUploads;
    use UpdateText;
    use UpdateImage;

    public $clientReviewStatus = false;
    public $id;
    public $images;
    public $clientnameStatus = false;
    public $companynameStatus = false;
    public $clientPositionStatus = false;
    public $clientName = '';
    public $companyName = '';
    public $clientPositions = '';
    public $reviewStatus = false;
    public $review = '';

    #[Computed]
    public function clientsReview()
    {
        $clientsReview = ModelsClientsReview::get();
        return $clientsReview;
    }

    #[Computed]
    public function clientReviewItem()
    {
        $clientsReview = ModelsClientsReview::findOrFail($this->id);
        return $clientsReview;
    }

    public function openModal($id)
    {
        $this->id = $id;
        $this->clientReviewStatus = true;
    }

    public function closeModal()
    {
        $this->clientReviewStatus = false;
    }

    public function choosePhoto()
    {
    }

    public function uploadImage()
    {
        $newPhoto = $this->images;
        $oldPhoto = $this->clientReviewItem()->client_image_path;
        $imagePath = 'clientsReview';
        $acceptModal = $this->clientReviewItem();
        $columnName = 'client_image_path';
        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $this->reset('images');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function openEditClientname($id)
    {
        $this->id = $id;
        $this->clientnameStatus = true;
        $this->companynameStatus = false;
        $this->clientPositionStatus = false;
        $this->clientName = $this->clientReviewItem()->client_name;
    }

    public function updateClientname()
    {
        $updateText = $this->clientName;
        $acceptModal = $this->clientReviewItem();
        $columnName = 'client_name';
        $this->updateText($updateText, $acceptModal, $columnName);
        $this->clientnameStatus = false;
    }

    public function openEditCompanyname($id)
    {
        $this->id = $id;
        $this->companynameStatus = true;
        $this->clientnameStatus = false;
        $this->clientPositionStatus = false;
        $this->companyName = $this->clientReviewItem()->client_company_name;
    }

    public function updateCompanyname()
    {
        $updateText = $this->companyName;
        $acceptModal = $this->clientReviewItem();
        $columnName = 'client_company_name';
        $this->updateText($updateText, $acceptModal, $columnName);
        $this->companynameStatus = false;
    }

    public function openEditClientpositions($id)
    {
        $this->id = $id;
        $this->clientPositionStatus = true;
        $this->companynameStatus = false;
        $this->clientnameStatus = false;
        $this->clientPositions = $this->clientReviewItem()->client_positions;
    }

    public function updateClientPositions()
    {
        $updateText = $this->clientPositions;
        $acceptModal = $this->clientReviewItem();
        $columnName = 'client_positions';
        $this->updateText($updateText, $acceptModal, $columnName);
        $this->clientPositionStatus = false;
    }

    public function openClientReview($id)
    {
        $this->id = $id;
        $this->reviewStatus = true;
        $this->review = $this->clientReviewItem()->client_review;
    }

    public function updateClientReview()
    {
        $updateText = $this->review;
        $acceptModal = $this->clientReviewItem();
        $columnName = 'client_review';
        $this->updateText($updateText, $acceptModal, $columnName);
        $this->reviewStatus = false;
    }

    public function render()
    {
        return view('livewire.clients-review')->layout('components.layouts.app');
    }
}
