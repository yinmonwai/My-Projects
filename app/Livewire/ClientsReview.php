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
    public $clientName = '';
    public $companyName = '';
    public $clientPositions = '';
    public $review = '';
    public $rating;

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
        $this->clientName = $this->clientReviewItem()->client_name;
        $this->companyName = $this->clientReviewItem()->client_company_name;
        $this->clientPositions = $this->clientReviewItem()->client_positions;
        $this->review = $this->clientReviewItem()->client_review;
        $this->rating = $this->clientReviewItem()->client_ratings;
    }

    public function closeModal()
    {
        $this->clientReviewStatus = false;
    }

    public function choosePhoto()
    {
    }

    public function save()
    {
        $newPhoto = $this->images;
        $oldPhoto = $this->clientReviewItem()->client_image_path;
        $imagePath = 'clientsReview';
        $acceptModal = $this->clientReviewItem();
        $columnName = 'client_image_path';
        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        
        $acceptModal->update([
            'client_name' => $this->clientName,
            'client_company_name' => $this->companyName,
            'client_positions' => $this->clientPositions,
            'client_review' => $this->review,
            'client_ratings' => $this->rating,
        ]);

        $this->reset('images');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function render()
    {
        return view('livewire.clients-review')->layout('components.layouts.app');
    }
}
